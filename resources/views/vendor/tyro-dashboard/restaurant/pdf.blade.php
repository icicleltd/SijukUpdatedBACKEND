<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Account - {{ $data['restaurant']['name'] }}</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1f2937;
            background: white;
        }

        .page-container {
            padding: 25px 35px;
        }

        /* Header */
        .document-header {
            margin-bottom: 8px;
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 6px;
        }

        .brand-logo {
            font-size: 28px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.5px;
            margin-bottom: 3px;
        }

        .brand-tagline {
            font-size: 10px;
            color: #6b7280;
            font-weight: 400;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .document-meta {
            font-size: 9px;
            color: #9ca3af;
            margin-top: 6px;
        }

        /* Two Column Layout */
        .two-columns {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 12px;
        }

        .column:last-child {
            padding-right: 0;
            padding-left: 12px;
        }

        /* Alert Banner */
        .alert-banner {
            background: linear-gradient(135deg, #fee2e2 0%, #fef2f2 100%);
            border-left: 3px solid #dc2626;
            padding: 6px 8px;
            margin-bottom: 8px;
            border-radius: 3px;
        }

        .alert-banner strong {
            display: block;
            color: #991b1b;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .alert-banner p {
            color: #7f1d1d;
            font-size: 9px;
            line-height: 1.4;
        }

        /* Section */
        .section {
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Logo Container */
        .logo-box {
            text-align: center;
            margin-bottom: 6px;
            padding: 6px;
            background: #f9fafb;
            border-radius: 3px;
            border: 1px solid #e5e7eb;
        }

        .logo-box img {
            max-width: 80px;
            max-height: 80px;
            border: 2px solid white;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        /* Info Grid */
        .info-grid {
            display: table;
            width: 100%;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: 600;
            color: #6b7280;
            padding: 5px 12px 5px 0;
            width: 40%;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            vertical-align: top;
        }

        .info-value {
            display: table-cell;
            padding: 5px 0;
            color: #111827;
            font-size: 11px;
            vertical-align: top;
        }

        /* Credentials Box */
        .credentials-section {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border: 2px solid #2563eb;
            border-radius: 3px;
            padding: 10px;
        }

        .credential-item {
            margin-bottom: 8px;
        }

        .credential-item:last-child {
            margin-bottom: 0;
        }

        .credential-label {
            font-weight: 700;
            color: #4b5563;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
            display: block;
        }

        .credential-value {
            background: white;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: #111827;
            word-wrap: break-word;
        }

        .password-value {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.3px;
        }

        /* Instructions Box */
        .instructions-box {
            background: #f9fafb;
            padding: 8px 10px;
            border-radius: 3px;
            margin-top: 8px;
            border: 1px solid #e5e7eb;
        }

        .instructions-box h4 {
            font-size: 10px;
            color: #111827;
            margin-bottom: 6px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .instructions-box ol {
            margin-left: 16px;
            color: #4b5563;
        }

        .instructions-box li {
            margin-bottom: 3px;
            font-size: 10px;
            line-height: 1.4;
        }

        .instructions-box strong {
            color: #111827;
            font-weight: 600;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            background: #10b981;
            color: white;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }
    </style>
</head>

<body>
    <div class="page-container">
        <!-- Header -->
        <div class="document-header">
            <div class="brand-logo">SIJUK</div>
            <div class="brand-tagline">Restaurant Management System</div>
            <p class="document-meta">Generated: {{ date('M d, Y g:i A') }}</p>
        </div>

        <!-- Confidential Alert -->
        <div class="alert-banner">
            <strong>⚠ Confidential</strong>
            <p>Contains sensitive login credentials. Store securely.</p>
        </div>

        <!-- Two Column Layout -->
        <div class="two-columns">
            <!-- Left Column: Restaurant Info -->
            <div class="column">
                <div class="section">
                    <div class="section-title">Restaurant Information</div>

                    @if ($data['logo_url'])
                        <div class="logo-box">
                            <img src="{{ public_path('storage/' . str_replace('storage/', '', $data['logo_url'])) }}"
                                alt="Logo">
                        </div>
                    @endif

                    <div class="info-grid">
                        <div class="info-row">
                            <div class="info-label">Name</div>
                            <div class="info-value"><strong>{{ $data['restaurant']['name'] }}</strong></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $data['restaurant']['email'] }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Phone</div>
                            <div class="info-value">{{ $data['restaurant']['phone'] }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Address</div>
                            <div class="info-value">{{ $data['restaurant']['address'] }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Location</div>
                            <div class="info-value">{{ $data['restaurant']['city'] }},
                                {{ $data['restaurant']['country'] }}
                                @if ($data['restaurant']['postal_code'])
                                    ({{ $data['restaurant']['postal_code'] }})
                                @endif
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="status-badge">{{ strtoupper($data['restaurant']['status']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Credentials -->
            <div class="column">
                <div class="section">
                    <div class="section-title">Owner Credentials</div>

                    <div class="credentials-section">
                        <div class="credential-item">
                            <span class="credential-label">Full Name</span>
                            <div class="credential-value">{{ $data['owner']['name'] }}</div>
                        </div>

                        <div class="credential-item">
                            <span class="credential-label">Login Email</span>
                            <div class="credential-value">{{ $data['owner']['email'] }}</div>
                        </div>

                        <div class="credential-item">
                            <span class="credential-label">Password</span>
                            <div class="credential-value password-value">{{ $data['owner']['password'] }}</div>
                        </div>
                    </div>

                    <div class="instructions-box">
                        <h4>Login Instructions</h4>
                        <ol>
                            <li>Visit <strong>{{ url('/login') }}</strong></li>
                            <li>Enter email and password above</li>
                            <li>Change password after first login</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
