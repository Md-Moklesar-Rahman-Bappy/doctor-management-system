<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Prescription - {{ $prescription->patient->patient_name ?? 'Patient' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 11px; color: #333; background: #fff; line-height: 1.5; }
        table { border-collapse: collapse; width: 100%; }
        td, th { padding: 0; margin: 0; }

        .header { background: linear-gradient(135deg, #1e3a5f 0%, #0f4c75 100%); padding: 25px 35px; color: #fff; }
        .doctor-name { font-size: 22px; font-weight: bold; margin-bottom: 4px; letter-spacing: 0.5px; }
        .doctor-degrees { font-size: 10px; color: #a8d4f0; margin-bottom: 8px; letter-spacing: 0.3px; }
        .doctor-details { font-size: 9px; color: #cce0f0; line-height: 1.8; }
        .rx-badge { text-align: center; border: 2px solid rgba(255,255,255,0.3); padding: 10px 15px; border-radius: 8px; background: rgba(255,255,255,0.1); }
        .rx-badge-icon { font-family: 'Times New Roman', serif; font-size: 28px; font-weight: bold; margin-bottom: 2px; }
        .rx-badge-label { font-size: 8px; text-transform: uppercase; letter-spacing: 2px; color: #a8d4f0; }

        .banner { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #cbd5e1; padding: 12px 35px; }
        .banner-title { font-size: 14px; font-weight: bold; color: #1e293b; letter-spacing: 0.5px; }
        .banner-date { font-size: 11px; color: #64748b; text-align: right; font-weight: 500; }
        .banner-rx { background: #0f4c75; color: #fff; width: 32px; height: 32px; text-align: center; line-height: 32px; font-family: 'Times New Roman', serif; font-weight: bold; font-size: 16px; border-radius: 4px; }

        .patient-section { padding: 20px 35px; border-bottom: 2px solid #e2e8f0; background: #fff; }
        .patient-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: bold; margin-bottom: 4px; }
        .patient-value { font-size: 13px; font-weight: bold; color: #1e293b; }

        .content { padding: 20px 35px; }
        .section { margin-bottom: 22px; }
        .section-header { border-bottom: 2px solid #0f4c75; padding-bottom: 8px; margin-bottom: 12px; }
        .section-icon { width: 24px; height: 24px; text-align: center; line-height: 24px; font-weight: bold; font-size: 12px; border-radius: 4px; }
        .icon-diagnosis { background: #fbbf24; color: #78350f; }
        .icon-medicine { background: #60a5fa; color: #1e3a5f; }
        .icon-test { background: #34d399; color: #065f46; }
        .section-title { font-size: 12px; font-weight: bold; color: #1e293b; text-transform: uppercase; padding-left: 8px; letter-spacing: 0.5px; }

        .badge-problem { background: #fef3c7; color: #92400e; padding: 4px 10px; display: inline-block; margin-right: 4px; margin-bottom: 4px; font-size: 10px; border-radius: 4px; font-weight: 600; }
        .badge-test { background: #d1fae5; color: #065f46; padding: 4px 10px; display: inline-block; margin-right: 4px; margin-bottom: 4px; font-size: 10px; border-radius: 4px; font-weight: 600; }

        .med-table { margin-top: 10px; }
        .med-table th { background: #1e3a5f; color: #fff; padding: 10px 12px; text-align: left; font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .med-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 11px; vertical-align: top; }
        .med-table tr:last-child td { border-bottom: none; }
        .med-name { font-weight: bold; color: #1e293b; margin-bottom: 2px; font-size: 12px; }
        .med-generic { font-size: 9px; color: #64748b; font-style: italic; }
        .med-strength { font-size: 9px; color: #94a3b8; margin-top: 2px; }
        .dosage-badge { background: #1e3a5f; color: #fff; padding: 4px 10px; font-size: 10px; font-weight: bold; font-family: 'Courier New', monospace; display: inline-block; border-radius: 4px; }
        .timing-badge { background: #fef3c7; color: #92400e; padding: 4px 10px; font-size: 9px; font-weight: bold; display: inline-block; border-radius: 4px; }
        .duration-badge { background: #d1fae5; color: #065f46; padding: 4px 10px; font-size: 9px; font-weight: bold; display: inline-block; border-radius: 4px; }

        .signature { padding: 40px 35px 15px; text-align: right; }
        .sig-line { border-top: 2px solid #1e3a5f; display: inline-block; padding-top: 8px; min-width: 200px; text-align: center; }
        .sig-name { font-weight: bold; font-size: 13px; color: #1e293b; }
        .sig-degrees { font-size: 9px; color: #64748b; margin-top: 2px; }
        .sig-license { font-size: 8px; color: #94a3b8; margin-top: 2px; }

        .footer { background: #f8fafc; border-top: 2px solid #e2e8f0; padding: 12px 35px; }
        .footer-text { font-size: 9px; color: #94a3b8; }
        .footer-id { font-size: 8px; color: #cbd5e1; text-align: right; font-family: monospace; }

        @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() { window.close(); };
        };
    </script>
</head>
<body>
    @php
        $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
        $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];
        $tests = is_array($prescription->tests) ? $prescription->tests : json_decode($prescription->tests, true) ?? [];
    @endphp

    <div class="header">
        <table><tr>
            <td width="75%" valign="top">
                <div class="doctor-name">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
                @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                    <div class="doctor-degrees">{{ implode(', ', $prescription->doctor->degrees) }}</div>
                @endif
                <div class="doctor-details">
                    @if($prescription->doctor->license)<div>License: {{ $prescription->doctor->license }}</div>@endif
                    @if($prescription->doctor->address)<div>{{ $prescription->doctor->address }}</div>@endif
                    @if($prescription->doctor->phone)<div>Tel: {{ $prescription->doctor->phone }}</div>@endif
                </div>
            </td>
            <td width="25%" valign="middle" align="center">
                <div class="rx-badge"><div class="rx-badge-icon">Rx</div><div class="rx-badge-label">Prescription</div></div>
            </td>
        </tr></table>
    </div>

    <div class="banner">
        <table><tr>
            <td width="70%">
                <table><tr>
                    <td width="32" valign="middle"><div class="banner-rx">Rx</div></td>
                    <td valign="middle" style="padding-left: 10px;"><span class="banner-title">Medical Prescription</span></td>
                </tr></table>
            </td>
            <td width="30%" align="right"><span class="banner-date">{{ $prescription->created_at->format('d M Y') }}</span></td>
        </tr></table>
    </div>

    <div class="patient-section">
        <table><tr>
            <td width="25%">
                <div class="patient-label">Patient Name</div>
                <div class="patient-value">{{ $prescription->patient->patient_name ?? 'N/A' }}</div>
            </td>
            <td width="25%">
                <div class="patient-label">Age</div>
                <div class="patient-value">{{ $prescription->patient->age ?? 'N/A' }} years</div>
            </td>
            <td width="25%">
                <div class="patient-label">Sex</div>
                <div class="patient-value">{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</div>
            </td>
            <td width="25%">
                @if($prescription->patient->unique_id)
                    <div class="patient-label">Patient ID</div>
                    <div class="patient-value">{{ $prescription->patient->unique_id }}</div>
                @endif
            </td>
        </tr></table>
    </div>

    <div class="content">
        @if(count($problems) > 0)
            <div class="section">
                <div class="section-header"><table><tr>
                    <td width="24" valign="middle"><div class="section-icon icon-diagnosis">D</div></td>
                    <td valign="middle"><div class="section-title">Diagnosis / Problems</div></td>
                </tr></table></div>
                <div>@foreach($problems as $problem)<span class="badge-problem">{{ $problem }}</span>@endforeach</div>
            </div>
        @endif

        @if(count($medicines) > 0)
            <div class="section">
                <div class="section-header"><table><tr>
                    <td width="24" valign="middle"><div class="section-icon icon-medicine">M</div></td>
                    <td valign="middle"><div class="section-title">Prescribed Medications</div></td>
                </tr></table></div>
                <table class="med-table">
                    <thead><tr>
                        <th width="35%">Medicine</th>
                        <th width="15%">Dosage</th>
                        <th width="20%">Timing</th>
                        <th width="20%">Duration</th>
                    </tr></thead>
                    <tbody>
                        @foreach($medicines as $medicine)
                            @php
                                $timing = $medicine['timing'] ?? 'after';
                                $timingLabel = $timing === 'before' ? 'Before Meal' : 'After Meal';
                                $duration = $medicine['duration'] ?? '';
                            @endphp
                            <tr>
                                <td>
                                    <div class="med-name">{{ $medicine['name'] ?? 'N/A' }}</div>
                                    @if(!empty($medicine['generic_name']))<div class="med-generic">{{ $medicine['generic_name'] }}</div>@endif
                                    @if(!empty($medicine['strength']))<div class="med-strength">{{ $medicine['strength'] }}</div>@endif
                                </td>
                                <td><span class="dosage-badge">{{ $medicine['dosage'] ?? 'N/A' }}</span></td>
                                <td><span class="timing-badge">{{ $timingLabel }}</span></td>
                                <td>@if($duration)<span class="duration-badge">{{ $duration }}</span>@else<span class="duration-badge">-</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if(count($tests) > 0)
            <div class="section">
                <div class="section-header"><table><tr>
                    <td width="24" valign="middle"><div class="section-icon icon-test">T</div></td>
                    <td valign="middle"><div class="section-title">Recommended Tests</div></td>
                </tr></table></div>
                <div>@foreach($tests as $test)<span class="badge-test">{{ $test }}</span>@endforeach</div>
            </div>
        @endif
    </div>

    <div class="signature">
        <div class="sig-line">
            <div class="sig-name">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
            @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                <div class="sig-degrees">{{ implode(', ', $prescription->doctor->degrees) }}</div>
            @endif
            @if($prescription->doctor->license)
                <div class="sig-license">License: {{ $prescription->doctor->license }}</div>
            @endif
        </div>
    </div>

    <div class="footer">
        <table><tr>
            <td width="60%"><span class="footer-text">This is a computer-generated prescription. Consult your doctor for clarifications.</span></td>
            <td width="40%" align="right"><span class="footer-id">#{{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }} | {{ $prescription->created_at->format('d M Y') }}</span></td>
        </tr></table>
    </div>
</body>
</html>
