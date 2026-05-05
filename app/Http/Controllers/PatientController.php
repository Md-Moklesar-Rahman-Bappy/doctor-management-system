<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Services\ExportService;
use App\Services\ImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientController extends Controller
{
    protected ImportService $importService;
    protected ExportService $exportService;

    public function __construct(ImportService $importService, ExportService $exportService)
    {
        $this->middleware('auth')->except(['autocomplete', 'getByUniqueId', 'template', 'export']);
        $this->importService = $importService;
        $this->exportService = $exportService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $perPage = $request->input('per_page', 25);
        $sortBy = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        $query = Patient::query();

        if ($search) {
            $query->where('unique_id', 'like', "%{$search}%")
                ->orWhere('patient_name', 'like', "%{$search}%");
        }

        $patients = $query->orderBy($sortBy, $direction)->paginate($perPage)->appends($request->except('page'));

        return view('patients.index', compact('patients', 'search'));
    }

    public function create(): View
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        Patient::create($request->validated() + [
            'user_id' => auth()->id(),
            'unique_id' => 'PAT-'.strtoupper(substr(md5(uniqid()), 0, 8)),
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient created successfully!');
    }

    public function show($id)
    {
        $patient = Patient::with('prescriptions', 'labTestReports')->findOrFail($id);

        // Authorization check - doctors can view any patient, patients can view their own profile
        $user = auth()->user();
        $doctor = \App\Models\Doctor::where('user_id', $user->id)->first();

        if ($patient->user_id !== $user->id && !$doctor) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'data' => $patient]);
        }

        return view('patients.show', compact('patient'));
    }

    public function edit($id): View
    {
        $patient = Patient::findOrFail($id);

        // Authorization check
        if ($patient->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, $id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);

        // Authorization check
        if ($patient->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $patient->update($request->validated());

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully!');
    }

    public function destroy($id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);

        // Authorization check
        if ($patient->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully!');
    }

    public function autocomplete(Request $request)
    {
        $term = $request->input('term', '');
        $patients = Patient::where('unique_id', 'like', "%{$term}%")
            ->orWhere('patient_name', 'like', "%{$term}%")
            ->limit(10)
            ->get();

        return response()->json(['success' => true, 'data' => $patients]);
    }

    public function getByUniqueId($uniqueId)
    {
        $patient = Patient::with('prescriptions', 'labTestReports')->where('unique_id', $uniqueId)->first();

        if (! $patient) {
            return response()->json(['success' => false, 'message' => 'Patient not found']);
        }

        return response()->json(['success' => true, 'data' => $patient]);
    }

    public function import(Request $request): RedirectResponse
    {
        $columnMap = [
            'patient_name' => 0,
            'age' => 1,
            'sex' => 2,
            'date' => 3,
        ];

        $transformers = [
            'sex' => function ($value) {
                return strtolower(trim($value)) === 'male' ? 'male' : (strtolower(trim($value)) === 'female' ? 'female' : 'other');
            },
        ];

        $totalImported = $this->importService->importFromFile(
            $request,
            new Patient,
            $columnMap,
            'file',
            ['patient_name'],
            $transformers
        );

        if ($totalImported === 0) {
            return redirect()->route('patients.index')->with('error', 'File is empty or could not be read.');
        }

        return redirect()->route('patients.index')->with('success', "{$totalImported} patients imported successfully!");
    }

    public function template(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="patient_template.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['patient_name', 'age', 'sex', 'date']);
            fputcsv($handle, ['John Doe', '30', 'male', '2026-05-01']);
            fclose($handle);
        }, 200, $headers);
    }

    public function export(Request $request): StreamedResponse
    {
        $search = $request->input('search', '');
        $query = Patient::query();

        if ($search) {
            $query->where('unique_id', 'like', "%{$search}%")
                ->orWhere('patient_name', 'like', "%{$search}%");
        }

        $columns = [
            'unique_id' => 'unique_id',
            'patient_name' => 'patient_name',
            'age' => 'age',
            'sex' => 'sex',
            'date' => 'date',
        ];

        return $this->exportService->exportToCsv($query, $columns, 'patients_export.csv');
    }
}
