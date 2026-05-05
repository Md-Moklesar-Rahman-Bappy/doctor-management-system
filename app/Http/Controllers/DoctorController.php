<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\ExportService;
use App\Services\ImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DoctorController extends Controller
{
    protected ImportService $importService;
    protected ExportService $exportService;

    public function __construct(ImportService $importService, ExportService $exportService)
    {
        $this->middleware('auth')->except(['autocomplete', 'search', 'template', 'export']);
        $this->importService = $importService;
        $this->exportService = $exportService;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $perPage = $request->input('per_page', 25);
        $sortBy = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        $query = Doctor::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        }

        $doctors = $query->orderBy($sortBy, $direction)->paginate($perPage)->appends($request->except('page'));

        return view('doctors.index', compact('doctors', 'search', 'sortBy', 'direction'));
    }

    public function create(): View
    {
        return view('doctors.create');
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Filter out empty degrees and convert to JSON
        $degrees = isset($data['degrees']) ? array_filter($data['degrees']) : [];
        $data['degrees'] = !empty($degrees) ? json_encode(array_values($degrees)) : null;

        Doctor::create($data + ['user_id' => auth()->id(), 'email_verified' => false]);

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully!');
    }

    public function show($id): View
    {
        $doctor = Doctor::findOrFail($id);

        // Authorization check
        if ($doctor->user_id !== auth()->id() && auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized action.');
        }

        // Get recent prescriptions with patient info
        $prescriptions = $doctor->prescriptions()->with('patient')->latest()->take(10)->get();

        // Get unique patients for this doctor
        $patientIds = $doctor->prescriptions()->pluck('patient_id')->unique();
        $patients = Patient::whereIn('id', $patientIds)->get();

        return view('doctors.show', compact('doctor', 'prescriptions', 'patients'));
    }

    public function edit($id): View
    {
        $doctor = Doctor::findOrFail($id);

        // Authorization check
        if ($doctor->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('doctors.edit', compact('doctor'));
    }

    public function update(UpdateDoctorRequest $request, $id): RedirectResponse
    {
        $doctor = Doctor::findOrFail($id);

        // Authorization check
        if ($doctor->user_id !== auth()->id() && auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validated();

        // Filter out empty values and only update provided fields
        $updateData = [];
        foreach ($data as $key => $value) {
            if (!empty($value) && $key !== 'password') {
                $updateData[$key] = $value;
            }
        }

        // Handle degrees separately
        if (isset($data['degrees'])) {
            $degrees = array_filter($data['degrees']);
            $updateData['degrees'] = !empty($degrees) ? json_encode(array_values($degrees)) : null;
        }

        // Handle password separately
        if (!empty($data['password'])) {
            $doctor->user->update(['password' => bcrypt($data['password'])]);
        }

        $doctor->update($updateData);

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully!');
    }

    public function destroy($id): RedirectResponse
    {
        $doctor = Doctor::findOrFail($id);

        // Authorization check
        if ($doctor->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully!');
    }

    public function search(Request $request)
    {
        $term = $request->input('term', '');
        $doctors = Doctor::where('name', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->orWhere('phone', 'like', "%{$term}%")
            ->limit(10)
            ->get();

        return response()->json(['success' => true, 'data' => $doctors]);
    }

    public function autocomplete(Request $request)
    {
        $term = $request->input('term', '');
        $doctors = Doctor::where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $columnMap = [
            'name' => 0,
            'email' => 1,
            'phone' => 2,
            'license' => 3,
            'address' => 4,
        ];

        $transformers = [
            'degrees' => function ($value, $record) {
                return $value ? json_encode(array_map('trim', explode(',', $value))) : null;
            },
        ];

        $totalImported = $this->importService->importFromFile(
            $request,
            new Doctor,
            $columnMap,
            'file',
            ['name', 'email'],
            $transformers
        );

        if ($totalImported === 0) {
            return redirect()->route('doctors.index')->with('error', 'File is empty or could not be read.');
        }

        return redirect()->route('doctors.index')->with('success', "{$totalImported} doctors imported successfully!");
    }

    public function template(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="doctor_template.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'email', 'phone', 'license', 'address', 'degrees']);
            fputcsv($handle, ['Dr. John Doe', 'john@example.com', '1234567890', 'MED12345', '123 Main St', 'MBBS,MD']);
            fclose($handle);
        }, 200, $headers);
    }

    public function export(Request $request): StreamedResponse
    {
        $search = $request->input('search', '');
        $query = Doctor::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        }

        $columns = [
            'name' => 'name',
            'email' => 'email',
            'phone' => 'phone',
            'license' => 'license',
            'address' => 'address',
        ];

        return $this->exportService->exportToCsvWithCallback(
            $query,
            ['name', 'email', 'phone', 'license', 'address', 'degrees'],
            function ($doctor) {
                return [
                    $doctor->name,
                    $doctor->email,
                    $doctor->phone,
                    $doctor->license,
                    $doctor->address,
                    $doctor->degrees ? implode(',', $doctor->degrees) : '',
                ];
            },
            'doctors_export.csv'
        );
    }
}
