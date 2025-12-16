<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Summary - {{ $patient->unique_patient_id }}</title>
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-uppercase { text-transform: uppercase; }
        .font-bold { font-weight: bold; }
        .mb-10 { margin-bottom: 10px; }
        .mb-20 { margin-bottom: 20px; }
        .mt-20 { margin-top: 20px; }
        .small { font-size: 10px; color: #666; }

        /* Header */
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .hospital-name { font-size: 24px; font-weight: bold; color: #0056b3; }
        .doc-title { font-size: 18px; font-weight: bold; }

        /* Sections */
        .section-title {
            background-color: #f0f0f0;
            padding: 5px 10px;
            font-size: 14px;
            font-weight: bold;
            border-left: 4px solid #0056b3;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th { background-color: #f9f9f9; font-weight: bold; width: 25%; }
        
        /* Grid for Demographics */
        .grid-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-size: 10px;
            text-align: center;
            color: #777;
        }

        /* Screen Only Buttons */
        .no-print {
            background: #eee;
            padding: 10px;
            border-bottom: 1px solid #ccc;
            margin: -20px -20px 20px -20px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        .btn-print { background-color: #0056b3; }
        .btn-toggle { background-color: #dc3545; }
        .btn-back { background-color: #6c757d; }

        /* Print Specifics */
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
            thead { display: table-header-group; }
            tfoot { display: table-footer-group; }
        }
    </style>
</head>
<body>

    <!-- Controls (Hidden when printing) -->
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">Print Document</button>
        
        {{-- Toggle for Medical Staff Only --}}
        @if(Auth::user()->role === 'medical_staff')
            @if($showSensitive)
                <a href="{{ route('patients.print', $patient->id) }}" class="btn btn-toggle">Hide Sensitive Notes</a>
            @else
                <a href="{{ route('patients.print', ['id' => $patient->id, 'sensitive' => 'true']) }}" class="btn btn-toggle">Include Sensitive Notes</a>
            @endif
        @endif

        <a href="{{ url()->previous() }}" class="btn btn-back">Back</a>
    </div>

    <!-- Document Header -->
    <div class="header">
        <div>
            <div class="hospital-name">GENERAL HOSPITAL</div>
            <div>123 Medical Drive, Health City</div>
            <div>Ph: (555) 012-3456 | Fax: (555) 012-7890</div>
        </div>
        <div class="text-right">
            <div class="doc-title text-uppercase">
                @if(Auth::user()->role === 'admin')
                    Patient Visit Summary
                @else
                    Medical Record Summary
                @endif
            </div>
            <div>Generated: {{ date('F j, Y, g:i a') }}</div>
            <div>Ref ID: #{{ $patient->unique_patient_id }}</div>
        </div>
    </div>

    <!-- Demographics -->
    <div class="section-title">PATIENT DEMOGRAPHICS</div>
    <div class="grid-container">
        <div>
            <table>
                <tr><th>Full Name</th><td>{{ $patient->last_name }}, {{ $patient->first_name }}</td></tr>
                <tr><th>Date of Birth</th><td>{{ $patient->dob }} (Age: {{ \Carbon\Carbon::parse($patient->dob)->age }})</td></tr>
                <tr><th>Gender</th><td>{{ ucfirst($patient->gender ?? 'N/A') }}</td></tr>
            </table>
        </div>
        <div>
            <table>
                <tr><th>Contact No.</th><td>{{ $patient->contact_number }}</td></tr>
                <tr><th>Address</th><td>{{ $patient->address }}</td></tr>
                <tr><th>Next of Kin</th><td>{{ $patient->next_of_kin_name }} ({{ $patient->next_of_kin_contact }})</td></tr>
            </table>
        </div>
    </div>

    <!-- Medical History (Conditionally Displayed) -->
    <div class="section-title">MEDICAL CONDITIONS</div>
    @if($patient->medicalHistories->isEmpty())
        <p class="mb-20">No active medical conditions recorded.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 30%">Condition</th>
                    <th style="width: 20%">Date Recorded</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patient->medicalHistories as $h)
                <tr>
                    <td>{{ $h->condition_name }}</td>
                    <td>{{ $h->created_at->format('Y-m-d') }}</td>
                    <td>
                        @if($showSensitive)
                            {{ $h->notes ?? 'No notes.' }}
                        @else
                            <span style="color: #999; font-style: italic;">[Restricted / Confidential]</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Visit History -->
    <div class="section-title">VISIT HISTORY LOG</div>
    @if($patient->visits->isEmpty())
        <p>No visits recorded.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 15%">Date</th>
                    <th style="width: 20%">Attending Physician</th>
                    <th style="width: 25%">Reason for Visit</th>
                    <th>Summary / Diagnosis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patient->visits as $v)
                <tr>
                    <td>{{ $v->visit_date }}</td>
                    <td>{{ $v->physician->name }}</td>
                    <td>{{ $v->reason_for_visit }}</td>
                    <td>
                        @if($v->diagnosis)
                            <strong>Dx:</strong> {{ $v->diagnosis }}<br>
                        @endif
                        @if($v->treatment_plan && $showSensitive)
                            <strong>Tx:</strong> {{ $v->treatment_plan }}
                        @elseif($v->treatment_plan)
                             {{-- Admins/Standard Print sees Dx but hidden treatment details --}}
                             <small class="text-muted">[Treatment Plan on File]</small>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>
            This document contains confidential patient information. Unauthorized disclosure is prohibited.<br>
            Printed by: {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
        </p>
    </div>

</body>
</html>