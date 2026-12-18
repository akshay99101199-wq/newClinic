<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD Prescription Slip - #014</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #222;
            font-size: 13px;
            line-height: 1.4;
            background: #f2f4f8;
        }

        .slip-container {
            width: 100%;
            max-width: 790px;
            min-height: 1050px;
            margin: 20px auto;
            background: #ffffff;
            padding: 25px 30px;
            box-sizing: border-box;
            position: relative;
            border: 1px solid #ddd;
        }

        @media print {
            body {
                background: #fff;
            }
            .no-print {
                display: none !important;
            }
            .slip-container {
                margin: 0;
                padding: 10px 15px;
                border: none;
                min-height: 98%;
            }
        }

        /* Print Button */
        .print-btn {
            background: #14347A;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* Header */
        .header-table {
            width: 100%;
            border-bottom: 3px solid #14347A;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .clinic-name {
            font-size: 26px;
            font-weight: bold;
            color: #14347A;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .clinic-tagline {
            color: #555;
            font-size: 12px;
            margin-top: 3px;
        }

        .doctor-box {
            text-align: right;
            vertical-align: top;
        }

        .doctor-name {
            font-size: 17px;
            font-weight: bold;
            color: #14347A;
            margin: 0;
        }

        .doctor-dept {
            font-size: 12px;
            color: #444;
            margin-top: 2px;
        }

        .token-badge {
            display: inline-block;
            margin-top: 6px;
            border: 1.5px solid #14347A;
            background: #f0f4fc;
            color: #14347A;
            padding: 3px 10px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
        }

        /* Patient Details Strip */
        .patient-table {
            width: 100%;
            border-collapse: collapse;
            background: #f9fafc;
            border: 1px solid #d9e0ec;
            margin-bottom: 15px;
        }

        .patient-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e6eaf2;
            font-size: 12.5px;
        }

        .patient-table tr:last-child td {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #14347A;
        }

        .type-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            color: #fff;
            text-transform: uppercase;
        }

        .bg-primary { background: #0d6efd; }
        .bg-success { background: #198754; }

        /* Main Prescription Area */
        .rx-layout-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .vitals-col {
            width: 24%;
            vertical-align: top;
            border-right: 1.5px solid #14347A;
            padding-right: 12px;
            height: 620px;
        }

        .rx-col {
            width: 76%;
            vertical-align: top;
            padding-left: 18px;
            height: 620px;
        }

        .vitals-title {
            font-size: 12px;
            font-weight: bold;
            color: #14347A;
            text-transform: uppercase;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
            margin-bottom: 12px;
            margin-top: 0;
        }

        .vital-item {
            margin-bottom: 18px;
            font-size: 12px;
            color: #333;
        }

        .vital-line {
            border-bottom: 1px dotted #999;
            display: inline-block;
            width: 65%;
            height: 12px;
            margin-left: 4px;
        }

        .notes-box {
            margin-top: 30px;
        }

        .notes-line {
            border-bottom: 1px dotted #bbb;
            height: 22px;
            width: 100%;
        }

        .rx-symbol {
            font-family: 'Times New Roman', Georgia, serif;
            font-size: 44px;
            font-weight: bold;
            color: #14347A;
            line-height: 1;
            margin-bottom: 10px;
        }

        .rx-lines .line {
            border-bottom: 1px dashed #e0e0e0;
            height: 36px;
            width: 100%;
        }

        /* Signature & Footer */
        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .sig-box {
            text-align: right;
            width: 220px;
        }

        .sig-line {
            border-top: 1px solid #333;
            padding-top: 5px;
            font-weight: bold;
            color: #14347A;
            font-size: 12px;
        }

        .footer-note {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #14347A;
            font-size: 11px;
            color: #555;
        }

        .footer-note ul {
            margin: 4px 0 0 0;
            padding-left: 16px;
        }

        .footer-note li {
            margin-bottom: 2px;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        PRINT SLIP
    </button>

    <div class="slip-container">
        <!-- Clinic & Doctor Header -->
        <table class="header-table">
            <tr>
               
                <td style="width: 60%; vertical-align: top;">
                    <h1 class="clinic-name">{{ Auth::user()->clinic->company_name }}</h1>
                    <div class="clinic-tagline">Your Health, Our Priority</div>
                    <div class="clinic-tagline">
                        Phone: +91 {{ Auth::user()->clinic->phone_no }} |
                        Email: {{ Auth::user()->clinic->email_id }}
                    </div>
                </td>
                <td class="doctor-box" style="width: 40%;">
                    <div class="doctor-name">{{ $patient->doctors->name .'  '. $patient->doctors->last_name }}</div>
                    <div class="doctor-dept">General Physician (MBBS, MD)</div>
                    <div class="token-badge">
                        {{ $patient->token_id }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Patient Details Bar -->
        <table class="patient-table">
            <tr>
                <td style="width: 40%;">
                    <span class="label">Patient Name:</span>
                    {{ $patient->patients->name  .'  '.  $patient->patients->last_name}}
                </td>
                <td style="width: 28%;">
                    <span class="label">Age / Gender:</span>
                    {{ $patient->age }} Y / {{ $patient->patients->gender }}
                </td>
                <td style="width: 32%;">
                    <span class="label">Date:</span>
                    {{ $patient->appointment_date }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Contact:</span>
                    +91 {{ $patient->patients->mobile }}
                </td>
                <td>
                    <span class="label">Appt ID:</span>
                    {{ $patient->token_id }}
                </td>
                <td>
                    <span class="label">Type:</span>
                    <span class="type-badge bg-primary">
                        {{ ucwords($patient->type) }}
                    </span>
                </td>
            </tr>
        </table>

        <!-- Main Rx Writing Area -->
        <table class="rx-layout-table">
            <tr>
                <!-- Left Column: Vitals / Symptoms -->
                <td class="vitals-col">
                    <h4 class="vitals-title">Vitals</h4>
                    <div class="vital-item">BP: <span class="vital-line"></span></div>
                    <div class="vital-item">Pulse: <span class="vital-line"></span></div>
                    <div class="vital-item">Temp: <span class="vital-line"></span></div>
                    <div class="vital-item">Weight: <span class="vital-line"></span></div>
                    <div class="vital-item">SpO2: <span class="vital-line"></span></div>

                    <div class="notes-box">
                        <h4 class="vitals-title">Complaints / Symptoms</h4>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                    </div>

                    <div class="notes-box">
                        <h4 class="vitals-title">Advice / Tests</h4>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                        <div class="notes-line"></div>
                    </div>
                </td>

                <!-- Right Column: Rx / Prescription -->
                <td class="rx-col">
                    <div class="rx-symbol">&#8478;</div>
                    <div class="rx-lines">
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Follow-up & Doctor Signature -->
        <table class="signature-table">
            <tr>
                <td style="vertical-align: bottom; font-size: 12px;">
                    <span class="label">Next Follow-up Date:</span> ________________________
                </td>
                <td class="sig-box">
                    <div class="sig-line">
                        Dr. Rajesh Sharma's Signature
                    </div>
                </td>
            </tr>
        </table>

        <!-- Footer Instructions -->
        <div class="footer-note">
            <strong style="color: #14347A;">Instructions:</strong>
            <ul>
                <li>Please arrive 15 minutes before your scheduled appointment time and bring previous medical records (if any).</li>
                <li>For any queries or cancellation, please contact the clinic reception at the number mentioned above.</li>
            </ul>
            <div style="text-align: center; margin-top: 8px; font-style: italic; color: #14347A; font-weight: bold;">
                Thank you for choosing us. We wish you a speedy recovery!
            </div>
        </div>
    </div>
</body>
</html>