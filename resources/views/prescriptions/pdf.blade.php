<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Prescription - {{ $prescription->patient->patient_name ?? 'Patient' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 11px; color: #333; background: #fff; }
        table { border-collapse: collapse; width: 100%; }
        td, th { padding: 0; margin: 0; }

        .header { background: #0f4c75; padding: 20px 30px; color: #fff; }
        .doctor-name { font-size: 20px; font-weight: bold; margin-bottom: 3px; }
        .doctor-degrees { font-size: 10px; color: #d4e8f7; margin-bottom: 5px; }
        .doctor-details { font-size: 9px; color: #b8d4e8; line-height: 1.6; }
        .rx-badge { text-align: center; border: 1px solid #d4e8f7; padding: 8px 12px; }
        .rx-badge-icon { font-family: 'Times New Roman', serif; font-size: 22px; font-weight: bold; }
        .rx-badge-label { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; color: #d4e8f7; }

        .banner { background: #f0f4f8; border-bottom: 1px solid #d0d8e0; padding: 10px 30px; }
        .banner-title { font-size: 13px; font-weight: bold; color: #1a1a2e; }
        .banner-date { font-size: 10px; color: #666; text-align: right; }
        .banner-rx { background: #0f4c75; color: #fff; width: 28px; height: 28px; text-align: center; line-height: 28px; font-family: 'Times New Roman', serif; font-weight: bold; font-size: 15px; }

        .patient-section { padding: 15px 30px; border-bottom: 1px solid #e0e0e0; }
        .patient-label { font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; color: #666; font-weight: bold; margin-bottom: 2px; }
        .patient-value { font-size: 12px; font-weight: bold; color: #1a1a2e; }

        .content { padding: 15px 30px; }
        .section { margin-bottom: 18px; }
        .section-header { border-bottom: 2px solid #e0e0e0; padding-bottom: 6px; margin-bottom: 10px; }
        .section-icon { width: 22px; height: 22px; text-align: center; line-height: 22px; font-weight: bold; font-size: 11px; }
        .icon-diagnosis { background: #fef3c7; color: #92400e; }
        .icon-medicine { background: #dbeafe; color: #1e40af; }
        .icon-test { background: #d1fae5; color: #065f46; }
        .section-title { font-size: 11px; font-weight: bold; color: #1a1a2e; text-transform: uppercase; padding-left: 6px; }

        .badge-problem { background: #fef3c7; color: #92400e; padding: 3px 8px; display: inline-block; margin-right: 3px; margin-bottom: 3px; font-size: 10px; }
        .badge-test { background: #d1fae5; color: #065f46; padding: 3px 8px; display: inline-block; margin-right: 3px; margin-bottom: 3px; font-size: 10px; }

        .med-table th { background: #f1f5f9; color: #475569; padding: 7px 10px; text-align: left; font-size: 8px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .med-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; vertical-align: top; }
        .med-name { font-weight: bold; color: #1a1a2e; margin-bottom: 1px; }
        .med-generic { font-size: 9px; color: #666; font-style: italic; }
        .med-strength { font-size: 9px; color: #666; }
        .dosage-badge { background: #1a1a2e; color: #fff; padding: 2px 7px; font-size: 10px; font-weight: bold; font-family: 'Courier New', monospace; display: inline-block; }
        .timing-badge { background: #fef3c7; color: #92400e; padding: 2px 7px; font-size: 9px; font-weight: bold; display: inline-block; }
        .duration-badge { background: #d1fae5; color: #065f46; padding: 2px 7px; font-size: 9px; font-weight: bold; display: inline-block; }

        .signature { padding: 30px 30px 10px; text-align: right; }
        .sig-line { border-top: 2px solid #333; display: inline-block; padding-top: 6px; min-width: 180px; text-align: center; }
        .sig-name { font-weight: bold; font-size: 12px; color: #1a1a2e; }
        .sig-degrees { font-size: 9px; color: #666; margin-top: 1px; }
        .sig-license { font-size: 8px; color: #999; margin-top: 1px; }

        .footer { background: #f8f9fa; border-top: 1px solid #e0e0e0; padding: 10px 30px; }
        .footer-text { font-size: 8px; color: #999; }
        .footer-id { font-size: 7px; color: #bbb; text-align: right; font-family: monospace; }
    </style>
</head>
<body>
    @php
        $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
        $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];
        $tests = is_array($prescription->tests) ? $prescription->tests : json_decode($prescription->tests, true) ?? [];
    @endphp

    {{-- Header --}}
    <div class="header">
        <table>
            <tr>
                <td width="75%" valign="top">
                    <div class="doctor-name">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
                    @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                        <div class="doctor-degrees">{{ implode(', ', $prescription->doctor->degrees) }}</div>
                    @endif
                    <div class="doctor-details">
                        @if($prescription->doctor->license)License: {{ $prescription->doctor->license }}@endif
                        @if($prescription->doctor->address)<br>{{ $prescription->doctor->address }}@endif
                        @if($prescription->doctor->phone)<br>Tel: {{ $prescription->doctor->phone }}@endif
                    </div>
                </td>
                <td width="25%" valign="middle" align="center">
                    <div class="rx-badge">
                        <div class="rx-badge-icon">Rx</div>
                        <div class="rx-badge-label">Prescription</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Banner --}}
    <div class="banner">
        <table>
            <tr>
                <td width="70%">
                    <table>
                        <tr>
                            <td width="28" valign="middle"><div class="banner-rx">Rx</div></td>
                            <td valign="middle" style="padding-left: 8px;"><span class="banner-title">Medical Prescription</span></td>
                        </tr>
                    </table>
                </td>
                <td width="30%" align="right"><span class="banner-date">{{ $prescription->created_at->format('d M Y') }}</span></td>
            </tr>
        </table>
    </div>

    {{-- Patient --}}
    <div class="patient-section">
        <table>
            <tr>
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
            </tr>
        </table>
    </div>

    {{-- Content --}}
    <div class="content">
        @if(count($problems) > 0)
            <div class="section">
                <div class="section-header">
                    <table><tr>
                        <td width="22" valign="middle"><div class="section-icon icon-diagnosis">D</div></td>
                        <td valign="middle"><div class="section-title">Diagnosis / Problems</div></td>
                    </tr></table>
                </div>
                <div>
                    @foreach($problems as $problem)
                        <span class="badge-problem">{{ $problem }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if(count($medicines) > 0)
            <div class="section">
                <div class="section-header">
                    <table><tr>
                        <td width="22" valign="middle"><div class="section-icon icon-medicine">M</div></td>
                        <td valign="middle"><div class="section-title">Prescribed Medications</div></td>
                    </tr></table>
                </div>
                <table class="med-table">
                    <thead>
                        <tr>
                            <th width="35%">Medicine</th>
                            <th width="13%">Dosage</th>
                            <th width="18%">Timing</th>
                            <th width="22%">Duration</th>
                        </tr>
                    </thead>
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
                <div class="section-header">
                    <table><tr>
                        <td width="22" valign="middle"><div class="section-icon icon-test">T</div></td>
                        <td valign="middle"><div class="section-title">Recommended Tests</div></td>
                    </tr></table>
                </div>
                <div>
                    @foreach($tests as $test)
                        <span class="badge-test">{{ $test }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Signature --}}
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

    {{-- Footer --}}
    <div class="footer">
        <table>
            <tr>
                <td width="60%"><span class="footer-text">This is a computer-generated prescription. Consult your doctor for clarifications.</span></td>
                <td width="40%" align="right"><span class="footer-id">#{{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }} | {{ now()->format('d M Y, h:i A') }}</span></td>
            </tr>
        </table>
    </div>
</body>
</html>
