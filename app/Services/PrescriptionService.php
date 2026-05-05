<?php

namespace App\Services;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionService
{
    public function createPrescription(Request $request, $doctorId): Prescription
    {
        $patientId = $request->patient_id;

        $medicinesInput = $request->medicines;
        if (is_string($medicinesInput)) {
            $medicinesInput = json_decode($medicinesInput, true);
        }
        $medicines = is_array($medicinesInput) ? $medicinesInput : [];

        $processedMedicines = [];
        foreach ($medicines as $med) {
            $processedMedicines[] = [
                'id' => $med['id'] ?? null,
                'name' => $med['name'] ?? '',
                'dosage' => $med['dosage'] ?? '',
                'timing' => $med['timing'] ?? 'after',
                'duration' => $med['duration'] ?? '',
                'strength' => $med['strength'] ?? '',
                'generic_name' => $med['generic_name'] ?? '',
            ];
        }

        $problem = $request->problem;
        if (is_string($problem)) {
            $problem = json_decode($problem, true);
        }

        $tests = $request->tests;
        if (is_string($tests)) {
            $tests = json_decode($tests, true);
        }

        return Prescription::create([
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
            'problem' => $problem,
            'tests' => $tests,
            'medicines' => ! empty($processedMedicines) ? $processedMedicines : null,
        ]);
    }

    public function updatePrescription(Request $request, Prescription $prescription): void
    {
        $medicinesInput = $request->input('medicines');
        if (is_string($medicinesInput)) {
            $medicinesInput = json_decode($medicinesInput, true);
        }
        $medicines = is_array($medicinesInput) ? $medicinesInput : [];

        \Log::info('Medicines input on update', ['type' => gettype($request->input('medicines')), 'data' => $medicines]);

        $processedMedicines = [];
        foreach ($medicines as $med) {
            $processedMedicines[] = [
                'id' => $med['id'] ?? null,
                'name' => $med['name'] ?? '',
                'dosage' => $med['dosage'] ?? '',
                'timing' => $med['timing'] ?? 'after',
                'duration' => $med['duration'] ?? '',
                'strength' => $med['strength'] ?? '',
                'generic_name' => $med['generic_name'] ?? '',
            ];
        }

        $problem = $request->problem;
        if (is_string($problem)) {
            $problem = json_decode($problem, true);
        }

        $tests = $request->tests;
        if (is_string($tests)) {
            $tests = json_decode($tests, true);
        }

        $prescription->update([
            'patient_id' => $request->patient_id ?? $prescription->patient_id,
            'doctor_id' => $request->doctor_id ?? $prescription->doctor_id,
            'problem' => $problem ?? $prescription->problem,
            'tests' => $tests ?? $prescription->tests,
            'medicines' => ! empty($processedMedicines) ? $processedMedicines : $prescription->medicines,
        ]);

        \Log::info('Prescription updated', ['id' => $prescription->id, 'medicines' => $prescription->medicines]);
    }

    public function getPatientPrescriptions($patientId)
    {
        return Prescription::with(['doctor'])
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
