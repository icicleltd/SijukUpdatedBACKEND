@extends('tyro-dashboard::layouts.admin')

@section('title', 'Restaurant Created Successfully')

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <span>Restaurant Created</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Restaurant Created Successfully! 🎉</h1>
                <p class="page-description">Please save the following credentials securely. This information will not be
                    shown again.</p>
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <a href="{{ route('restaurant.download.pdf') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4">
                        </path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Download PDF
                </a>
                <a href="{{ route('restaurant.index') }}" class="btn btn-secondary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to List
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Banners -->
    <div class="alert alert-success" style="margin-bottom: 1rem;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <strong>Restaurant Created Successfully!</strong>
            <p>The restaurant and owner account have been created. Please review the credentials below.</p>
        </div>
    </div>

    <div class="alert alert-warning" style="margin-bottom: 1.5rem;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <div>
            <strong>Important Security Notice</strong>
            <p>This page contains sensitive credentials. Download the PDF or copy the information before leaving. Once you
                navigate away, these credentials cannot be recovered.</p>
        </div>
    </div>

    <!-- Content Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 1.5rem;">
        <!-- Restaurant Information Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Restaurant Information
                </h3>
            </div>
            <div class="card-body">
                @if ($data['logo_url'])
                    <div
                        style="text-align: center; margin-bottom: 1.5rem; padding: 1rem; background: var(--muted); border-radius: var(--radius-lg);">
                        <img src="{{ $data['logo_url'] }}" alt="Restaurant Logo"
                            style="max-width: 120px; max-height: 120px; border-radius: var(--radius-lg); border: 3px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                    </div>
                @endif

                <div class="info-list">
                    <div class="info-item">
                        <label class="info-label">Restaurant Name</label>
                        <div class="info-value">{{ $data['restaurant']['name'] }}</div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Email Address</label>
                        <div class="info-value" style="font-family: monospace;">{{ $data['restaurant']['email'] }}</div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Phone Number</label>
                        <div class="info-value" style="font-family: monospace;">{{ $data['restaurant']['phone'] }}</div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Address</label>
                        <div class="info-value">{{ $data['restaurant']['address'] }}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="info-item">
                            <label class="info-label">City</label>
                            <div class="info-value">{{ $data['restaurant']['city'] }}</div>
                        </div>

                        <div class="info-item">
                            <label class="info-label">Country</label>
                            <div class="info-value">{{ $data['restaurant']['country'] }}</div>
                        </div>
                    </div>

                    @if ($data['restaurant']['postal_code'])
                        <div class="info-item">
                            <label class="info-label">Postal Code</label>
                            <div class="info-value" style="font-family: monospace;">
                                {{ $data['restaurant']['postal_code'] }}</div>
                        </div>
                    @endif

                    <div class="info-item">
                        <label class="info-label">Status</label>
                        <span class="badge badge-success">{{ ucfirst($data['restaurant']['status']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Owner Credentials Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Owner Account Credentials
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <strong>Keep these credentials secure!</strong>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.875rem;">The password cannot be retrieved after
                            leaving this page.</p>
                    </div>
                </div>

                <div class="info-list">
                    <div class="info-item">
                        <label class="info-label">Owner Name</label>
                        <div class="info-value">{{ $data['owner']['name'] }}</div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Login Email</label>
                        <div class="credential-box">
                            <code class="credential-value">{{ $data['owner']['email'] }}</code>
                            <button onclick="copyToClipboard('{{ $data['owner']['email'] }}', this)"
                                class="btn btn-sm btn-ghost copy-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="info-item">
                        <label class="info-label">Login Password</label>
                        <div class="credential-box credential-box-primary">
                            <code class="credential-value"
                                style="font-weight: 600; font-size: 1.0625rem;">{{ $data['owner']['password'] }}</code>
                            <button onclick="copyToClipboard('{{ $data['owner']['password'] }}', this)"
                                class="btn btn-sm btn-primary copy-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="card" style="margin-top: 1rem; background: var(--muted);">
                        <div class="card-body" style="padding: 1rem;">
                            <h4 style="font-size: 0.9375rem; font-weight: 600; margin-bottom: 0.75rem;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 0.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Login Instructions
                            </h4>
                            <ol
                                style="margin: 0; padding-left: 1.25rem; color: var(--text-secondary); font-size: 0.875rem; line-height: 1.7;">
                                <li>Use the email address above as the username</li>
                                <li>Use the password shown above to login</li>
                                <li>Access the system at: <code
                                        style="background: var(--background); padding: 0.125rem 0.375rem; border-radius: var(--radius-sm); font-size: 0.8125rem;">{{ url('/login') }}</code>
                                </li>
                                <li>Change the password after first login for security</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($data['restaurant']['description'])
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Description
                </h3>
            </div>
            <div class="card-body">
                <div class="rich-text-content">
                    {!! $data['restaurant']['description'] !!}
                </div>
            </div>
        </div>
    @endif

    <style>
        /* Icon size adjustments */
        .btn svg {
            width: 16px;
            height: 16px;
        }

        .alert svg {
            width: 18px;
            height: 18px;
        }

        .card-title svg {
            width: 18px;
            height: 18px;
        }

        .info-list {
            display: grid;
            gap: 1rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 0.9375rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .credential-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--muted);
            padding: 0.75rem 1rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            position: relative;
        }

        .credential-box-primary {
            background: var(--accent);
            border: 2px solid var(--primary);
        }

        .credential-value {
            flex: 1;
            font-family: 'Courier New', monospace;
            font-size: 0.9375rem;
            color: var(--text-primary);
            word-break: break-all;
        }

        .copy-btn {
            flex-shrink: 0;
            min-width: auto;
            padding: 0.375rem 0.75rem;
        }

        .copy-btn svg {
            width: 14px;
            height: 14px;
        }

        .rich-text-content {
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .rich-text-content p {
            margin-bottom: 0.75rem;
        }

        .rich-text-content p:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .page-header-row {
                flex-direction: column;
                gap: 1rem;
            }

            .page-header-row>div:last-child {
                width: 100%;
            }

            .page-header-row .btn {
                flex: 1;
            }
        }
    </style>

    <script>
        function copyToClipboard(text, button) {
            navigator.clipboard.writeText(text).then(function() {
                const originalHTML = button.innerHTML;
                button.innerHTML =
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg> Copied!';
                button.classList.add('btn-success');
                button.classList.remove('btn-ghost', 'btn-primary');

                setTimeout(function() {
                    button.innerHTML = originalHTML;
                    button.classList.remove('btn-success');
                    if (text === '{{ $data['owner']['password'] }}') {
                        button.classList.add('btn-primary');
                    } else {
                        button.classList.add('btn-ghost');
                    }
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy:', err);
                alert('Failed to copy to clipboard');
            });
        }

        // Warning before leaving page
        let isNavigatingToDownload = false;

        document.addEventListener('DOMContentLoaded', function() {
            const downloadLink = document.querySelector('a[href="{{ route('restaurant.download.pdf') }}"]');
            if (downloadLink) {
                downloadLink.addEventListener('click', function() {
                    isNavigatingToDownload = true;
                });
            }
        });

        window.addEventListener('beforeunload', function(e) {
            if (!isNavigatingToDownload) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    </script>
@endsection
