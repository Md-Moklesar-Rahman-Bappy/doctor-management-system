<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription - {{ $prescription->patient->patient_name ?? 'Patient' }}</title>
    <link rel="stylesheet" href="{{ asset('build/assets/prescriptions.css') }}">
    @if(isset($autoPrint) && $autoPrint)
    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
    @endif
</head>
<body>
    <div class="prescription-container">
        <!-- Header with Doctor Info -->
        <div class="header">
            <div class="doctor-info">
                <h1>Dr. {{ $prescription->doctor->name ?? 'N/A' }}</h1>
                @if($prescription->doctor->degrees)
                    <div class="degrees">{{ implode(', ', $prescription->doctor->degrees ?? []) }}</div>
                @endif
                <div class="details">
                    @if($prescription->doctor->license)
                        <div>License #: {{ $prescription->doctor->license }}</div>
                    @endif
                    @if($prescription->doctor->email)
                        <div>Email: {{ $prescription->doctor->email }}</div>
                    @endif
                    @if($prescription->doctor->phone)
                        <div>Phone: {{ $prescription->doctor->phone }}</div>
                    @endif
                    @if($prescription->doctor->address)
                        <div>Address: {{ $prescription->doctor->address }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="prescription-title">PRESCRIPTION</div>

        <!-- Patient Information -->
        <div class="patient-section">
            <table>
                <tr>
                    <td class="label">Patient Name:</td>
                    <td><strong>{{ $prescription->patient->patient_name ?? 'N/A' }}</strong></td>
                    <td class="label">Age:</td>
                    <td>{{ $prescription->patient->age ?? 'N/A' }} years</td>
                </tr>
                <tr>
                    <td class="label">Sex:</td>
                    <td>{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</td>
                    <td class="label">Date:</td>
                    <td>{{ $prescription->created_at->format('d M Y') }}</td>
                </tr>
                @if($prescription->patient->unique_id)
                <tr>
                    <td class="label">Patient ID:</td>
                    <td colspan="3">{{ $prescription->patient->unique_id }}</td>
                </tr>
                @endif
            </table>
        </div>

        <!-- Rx Symbol -->
        <div class="rx-section">
            <div class="rx-symbol">Rx</div>

            <!-- Medicines Table -->
            @if($prescription->medicines)
                <table class="medicines-table">
                    <thead>
                        <tr>
                            <th style="width: 30%;">Medicine</th>
                            <th style="width: 20%;">Dosage</th>
                            <th style="width: 30%;">Timing</th>
                            <th style="width: 20%;">Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescription->medicines ?? [] as $medicine)
                            <tr>
                                <td>
                                    <strong>{{ $medicine['name'] ?? 'N/A' }}</strong><br>
                                    @if(isset($medicine['generic_name']) && $medicine['generic_name'])
                                        <small style="color: #666;">{{ $medicine['generic_name'] }}</small><br>
                                    @endif
                                    @if(isset($medicine['strength']) && $medicine['strength'])
                                        <small style="color: #666;">{{ $medicine['strength'] }}</small>
                                    @endif
                                </td>
                                <td>{{ $medicine['dosage'] ?? 'N/A' }}</td>
                                <td>
                                    @if(isset($medicine['time']['value']) && is_array($medicine['time']['value']))
                                        <div class="timing-badges">
                                            @foreach($medicine['time']['value'] as $time)
                                                <span class="timing-badge">{{ ucfirst($time) }}</span>
                                            @endforeach
                                        </div>
                                        @if(isset($medicine['time']['display']))
                                            <div style="font-size: 11px; color: #888; margin-top: 3px;">{{ $medicine['time']['display'] }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td>{{ $medicine['duration']['display'] ?? ($medicine['duration'] ?? 'N/A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Problems Section -->
        @if($prescription->problems)
            @php $problems = $prescription->problems ?? []; @endphp
            @if(count($problems) > 0)
                <div class="section">
                    <div class="section-title">Problems / Diagnosis</div>
                    <div class="badges">
                        @foreach($problems as $problem)
                            <span class="badge">{{ $problem }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

        <!-- Tests Section -->
        @if($prescription->tests)
            @php $tests = $prescription->tests ?? []; @endphp
            @if(count($tests) > 0)
                <div class="section">
                    <div class="section-title">Recommended Tests</div>
                    <div class="badges">
                        @foreach($tests as $test)
                            <span class="badge">{{ $test }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

        <!-- Doctor Signature -->
        <div class="signature-section">
            <div class="signature-line">
                <div class="signature-name">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
                @if($prescription->doctor->degrees)
                    <div class="signature-details">{{ implode(', ', $prescription->doctor->degrees ?? []) }}</div>
                @endif
                @if($prescription->doctor->license)
                    <div class="signature-details">License #: {{ $prescription->doctor->license }}</div>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>
                @if($prescription->doctor->phone)
                    Phone: {{ $prescription->doctor->phone }}
                @endif
            </div>
            <div>
                @if($prescription->doctor->email)
                    {{ $prescription->doctor->email }}
                @endif
            </div>
        </div>

        <!-- Prescription ID -->
        <div class="prescription-id">
            Prescription ID: #{{ $prescription->id }} | Generated on {{ now()->format('d M Y, h:i A') }}
        </div>
    </div>
</body>
</html>
