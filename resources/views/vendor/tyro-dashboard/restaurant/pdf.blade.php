<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Details - {{ $data['restaurant']['name'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #2563eb;
        }

        .header h1 {
            font-size: 24px;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .header p {
            color: #6b7280;
            font-size: 11px;
        }

        .alert {
            background: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin-bottom: 30px;
        }

        .alert strong {
            display: block;
            color: #991b1b;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .alert p {
            color: #7f1d1d;
            font-size: 11px;
        }

        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container img {
            max-width: 150px;
            max-height: 150px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #6b7280;
            padding: 8px 15px 8px 0;
            width: 30%;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            display: table-cell;
            padding: 8px 0;
            color: #1f2937;
        }

        .credentials-box {
            background: #f9fafb;
            border: 2px solid #2563eb;
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .credential-item {
            margin-bottom: 15px;
        }

        .credential-item:last-child {
            margin-bottom: 0;
        }

        .credential-label {
            font-weight: bold;
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            display: block;
        }

        .credential-value {
            background: white;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #1f2937;
            word-wrap: break-word;
        }

        .password-value {
            background: #fef3c7;
            border-color: #f59e0b;
            font-weight: bold;
            font-size: 14px;
        }

        .instructions {
            background: #f0f9ff;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            border: 1px solid #bae6fd;
        }

        .instructions h4 {
            font-size: 13px;
            color: #0c4a6e;
            margin-bottom: 10px;
        }

        .instructions ol {
            margin-left: 20px;
            color: #374151;
        }

        .instructions li {
            margin-bottom: 5px;
            font-size: 11px;
        }

        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background: #10b981;
            color: white;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        .two-column {
            width: 100%;
        }

        .two-column tr td {
            width: 50%;
            padding-right: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Restaurant Account Details</h1>
        <p>Generated on {{ date('F d, Y \a\t H:i:s') }}</p>
    </div>

    <div class="alert">
        <strong>⚠️ CONFIDENTIAL DOCUMENT</strong>
        <p>This document contains sensitive login credentials. Please store it securely and do not share with
            unauthorized personnel.</p>
    </div>

    <!-- Restaurant Information -->
    <div class="section">
        <div class="section-title">Restaurant Information</div>

        @if ($data['logo_url'])
            <div class="logo-container">
                <img src="{{ public_path('storage/' . str_replace('storage/', '', $data['logo_url'])) }}"
                    alt="Restaurant Logo">
            </div>
        @endif

        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Restaurant Name:</div>
                <div class="info-value">{{ $data['restaurant']['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $data['restaurant']['email'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value">{{ $data['restaurant']['phone'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Address:</div>
                <div class="info-value">{{ $data['restaurant']['address'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">City:</div>
                <div class="info-value">{{ $data['restaurant']['city'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Country:</div>
                <div class="info-value">{{ $data['restaurant']['country'] }}</div>
            </div>
            @if ($data['restaurant']['postal_code'])
                <div class="info-row">
                    <div class="info-label">Postal Code:</div>
                    <div class="info-value">{{ $data['restaurant']['postal_code'] }}</div>
                </div>
            @endif
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge">{{ strtoupper($data['restaurant']['status']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Owner Credentials -->
    <div class="section">
        <div class="section-title">Owner Account Credentials</div>

        <div class="credentials-box">
            <div class="credential-item">
                <span class="credential-label">Owner Name:</span>
                <div class="credential-value">{{ $data['owner']['name'] }}</div>
            </div>

            <div class="credential-item">
                <span class="credential-label">Login Email:</span>
                <div class="credential-value">{{ $data['owner']['email'] }}</div>
            </div>

            <div class="credential-item">
                <span class="credential-label">Login Password:</span>
                <div class="credential-value password-value">{{ $data['owner']['password'] }}</div>
            </div>
        </div>

        <div class="instructions">
            <h4>Login Instructions</h4>
            <ol>
                <li>Access the system at: <strong>{{ url('/login') }}</strong></li>
                <li>Enter the email address above as your username</li>
                <li>Enter the password exactly as shown above</li>
                <li>After your first login, it is highly recommended to change your password</li>
                <li>Keep this document in a secure location</li>
            </ol>
        </div>
    </div>

    @if ($data['restaurant']['description'])
        <div class="section">
            <div class="section-title">Restaurant Description</div>
            <div style="color: #4b5563; line-height: 1.7;">
                {!! strip_tags($data['restaurant']['description'], '<p><br><strong><em><ul><ol><li>') !!}
            </div>
        </div>
    @endif

    <div class="footer">
        <p>This document was automatically generated by the Restaurant Management System.</p>
        <p>For support, please contact your system administrator.</p>
    </div>
</body>

</html>
