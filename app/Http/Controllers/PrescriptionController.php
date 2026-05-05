<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Problem;
use App\Services\ExportService;
use App\Services\ImportService;
use App\Services\PrescriptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrescriptionController extends Controller
{
    protected PrescriptionService $prescriptionService;
    protected ImportService $importService;
    protected ExportService $exportService;

    public function __construct(PrescriptionService $prescriptionService, ImportService $importService, ExportService $exportService)
    {
        $this->middleware('auth')->except(['template', 'export']);
        $this->prescriptionService = $prescriptionService;
        $this->importService = $importService;
        $this->exportService = $exportService;
    }

    public function index(Request $request): View
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        $query = Prescription::with(['patient', 'doctor']);

        if ($doctor) {
            $query->where('doctor_id', $doctor->id);
        }

        $search = $request->input('search', '');
        $perPage = $request->input('per_page', 25);
        $sortBy = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('unique_id', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%");
            });
        }

        $prescriptions = $query->orderBy($sortBy, $direction)->paginate($perPage)->appends($request->except('page'));

        return view('prescriptions.index', compact('prescriptions', 'search', 'sortBy', 'direction'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        if (! $doctor) {
            return redirect()->route('doctors.create')->with('error', 'Please create your doctor profile first.');
        }

        $problems = Problem::orderBy('name')->paginate(50);
        $labTests = LabTest::orderBy('test')->paginate(50);

        $selectedPatientId = $request->get('patient_id');

        return view('prescriptions.create', compact('doctor', 'problems', 'labTests', 'selectedPatientId'));
    }

    public function store(StorePrescriptionRequest $request)
    {
        \Log::info('Store method called', ['data' => $request->all()]);

        try {
            \Log::info('Full request data', $request->all());

            $doctor = auth()->user()->doctor ?? null;
            $doctorId = $doctor ? $doctor->id : $request->doctor_id;

            \Log::info('Doctor ID', ['doctor_id' => $doctorId, 'user_id' => auth()->id()]);

            if (! $doctorId) {
                return response()->json(['success' => false, 'message' => 'Doctor profile not found'], 400);
            }

            if ($request->filled('new_patient_name')) {
                $userId = auth()->user()->id ?? null;
                $patient = Patient::create([
                    'patient_name' => $request->new_patient_name,
                    'age' => $request->new_patient_age,
                    'sex' => $request->new_patient_sex,
                    'date' => $request->new_patient_date,
                    'user_id' => $userId,
                ]);
                $request->merge(['patient_id' => $patient->id]);
            }

            $prescription = $this->prescriptionService->createPrescription($request, $doctorId);

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'prescription_id' => $prescription->id]);
            }

            return redirect()->route('prescriptions.index')->with('success', 'Prescription created successfully!');
        } catch (\Exception $e) {
            \Log::error('Prescription creation error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }

            return back()->with('error', 'Error creating prescription: '.$e->getMessage());
        }
    }

    public function show($id): View
    {
        $prescription = Prescription::with(['patient', 'doctor'])->findOrFail($id);

        return view('prescriptions.show', compact('prescription'));
    }

    public function edit($id): View
    {
        $prescription = Prescription::with(['patient', 'doctor'])->findOrFail($id);
        $user = auth()->user();

        $doctor = $user->doctor;
        $problems = Problem::orderBy('name')->paginate(50);
        $labTests = LabTest::orderBy('test')->paginate(50);

        return view('prescriptions.edit', compact('prescription', 'doctor', 'problems', 'labTests'));
    }

    public function update(UpdatePrescriptionRequest $request, $id): RedirectResponse
    {
        $prescription = Prescription::findOrFail($id);

        \Log::info('Updating prescription', ['id' => $id, 'request_data' => $request->all()]);

        $this->prescriptionService->updatePrescription($request, $prescription);

        return redirect()->route('prescriptions.show', $prescription->id)->with('success', 'Prescription updated successfully!');
    }

    public function destroy($id): RedirectResponse
    {
        $prescription = Prescription::findOrFail($id);

        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', 'Prescription deleted successfully!');
    }

    public function downloadPdf($id)
    {
        $prescription = Prescription::with(['patient', 'doctor'])->findOrFail($id);

        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'))
            ->setPaper('a4', 'portrait');

        $fileName = 'prescription_'.($prescription->patient->patient_name ?? 'patient').'_'.$prescription->created_at->format('Y-m-d').'.pdf';

        return $pdf->download($fileName);
    }

    public function printView($id)
    {
        $prescription = Prescription::with(['patient', 'doctor'])->findOrFail($id);

        return view('prescriptions.print', compact('prescription'));
    }

    public function getPatientPrescriptions($patientId)
    {
        $prescriptions = $this->prescriptionService->getPatientPrescriptions($patientId);

        return response()->json(['success' => true, 'data' => $prescriptions]);
    }

    public function import(Request $request): RedirectResponse
    {
        $columnMap = [
            'patient_id' => 0,
            'doctor_id' => 1,
            'problem' => 2,
            'tests' => 3,
            'medicines' => 4,
        ];

        $transformers = [
            'problem' => function ($value) {
                if (empty($value)) return json_encode([]);
                $items = array_map('trim', explode(',', $value));
                return json_encode(array_filter($items));
            },
            'tests' => function ($value) {
                if (empty($value)) return json_encode([]);
                $items = array_map('trim', explode(',', $value));
                return json_encode(array_filter($items));
            },
            'medicines' => function ($value) {
                if (empty($value)) return json_encode([]);
                $items = json_decode($value, true);
                if (is_array($items)) return $value;
                // Assume comma-separated medicine names
                $meds = array_map('trim', explode(',', $value));
                $formatted = array_map(function ($name) {
                    return ['name' => $name, 'dosage' => '', 'timing' => 'after', 'duration' => ''];
                }, array_filter($meds));
                return json_encode($formatted);
            },
        ];

        $totalImported = $this->importService->importFromFile(
            $request,
            new Prescription,
            $columnMap,
            'file',
            [],
            $transformers
        );

        if ($totalImported === 0) {
            return redirect()->route('prescriptions.index')->with('error', 'File is empty or could not be read.');
        }

        return redirect()->route('prescriptions.index')->with('success', "{$totalImported} prescriptions imported successfully!");
    }

    public function template(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="prescription_template.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['patient_id', 'doctor_id', 'problem', 'tests', 'medicines']);
            fputcsv($handle, ['1', '1', 'Fever,Cold', 'CBC,X-Ray', '[{"name":"Paracetamol","dosage":"1+0+1","timing":"after","duration":"3 days"}]']);
            fclose($handle);
        }, 200, $headers);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $doctor = $user->doctor;

        $query = Prescription::with(['patient', 'doctor']);

        if ($doctor) {
            $query->where('doctor_id', $doctor->id);
        }

        $search = $request->input('search', '');
        if ($search) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('unique_id', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%");
            });
        }

        return $this->exportService->exportToCsvWithCallback(
            $query,
            ['patient_name', 'patient_id', 'doctor_name', 'problem', 'tests', 'medicines', 'date'],
            function ($prescription) {
                $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
                $tests = is_array($prescription->tests) ? $prescription->tests : json_decode($prescription->tests, true) ?? [];
                $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];

                $medNames = array_map(function ($m) {
                    return is_array($m) ? ($m['name'] ?? 'N/A') : $m;
                }, $medicines);

                return [
                    $prescription->patient->patient_name ?? 'N/A',
                    $prescription->patient->unique_id ?? 'N/A',
                    $prescription->doctor->name ?? 'N/A',
                    implode(', ', $problems),
                    implode(', ', $tests),
                    implode(', ', $medNames),
                    $prescription->created_at->format('Y-m-d'),
                ];
            },
            'prescriptions_export.csv'
        );
    }
}
