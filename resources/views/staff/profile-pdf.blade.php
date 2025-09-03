<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile - {{ $staff->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 10px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        .profile-section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #0066cc;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            font-weight: bold;
            padding: 8px 15px 8px 0;
            width: 30%;
            vertical-align: top;
        }
        .info-value {
            display: table-cell;
            padding: 8px 0;
            vertical-align: top;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-on-leave {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-retired {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .documents-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .documents-table th,
        .documents-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .documents-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .verified {
            color: #28a745;
            font-weight: bold;
        }
        .unverified {
            color: #dc3545;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Niger State Hospital Management Board</div>
        <div class="title">Staff Profile Report</div>
        <div class="subtitle">Generated on {{ date('F j, Y \a\t g:i A') }}</div>
    </div>

    <!-- Personal Information -->
    <div class="profile-section">
        <div class="section-title">Personal Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Full Name:</div>
                <div class="info-value">{{ $staff->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $staff->email ?: 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value">{{ $staff->phone ?: 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $staff->status }}">
                        {{ ucfirst(str_replace('-', ' ', $staff->status)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Employment Information -->
    <div class="profile-section">
        <div class="section-title">Employment Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Department:</div>
                <div class="info-value">{{ $staff->department->name ?? 'Not assigned' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Cadre:</div>
                <div class="info-value">{{ $staff->cadre->name ?? 'Not assigned' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Rank:</div>
                <div class="info-value">{{ $staff->rank->name ?? 'Not assigned' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Position:</div>
                <div class="info-value">{{ $staff->position ?: 'Not specified' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">CNO:</div>
                <div class="info-value">{{ $staff->cno ?: 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">PSN:</div>
                <div class="info-value">{{ $staff->psn ?: 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Salary Scheme:</div>
                <div class="info-value">{{ $staff->salary_scheme ?: 'Not specified' }}</div>
            </div>
        </div>
    </div>

    <!-- Service Information -->
    <div class="profile-section">
        <div class="section-title">Service Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Join Date:</div>
                <div class="info-value">{{ $staff->join_date ? $staff->join_date->format('F j, Y') : 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Appointment Date:</div>
                <div class="info-value">{{ $staff->appointment_date ? $staff->appointment_date->format('F j, Y') : 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Last Promotion:</div>
                <div class="info-value">{{ $staff->last_promotion_date ? $staff->last_promotion_date->format('F j, Y') : 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Years of Service:</div>
                <div class="info-value">{{ $staff->years_of_service ?: 'Not calculated' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Retirement Date:</div>
                <div class="info-value">{{ $staff->retirement_date ? $staff->retirement_date->format('F j, Y') : 'Not provided' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Pension Status:</div>
                <div class="info-value">{{ $staff->pension_status ? ucfirst($staff->pension_status) : 'Not applicable' }}</div>
            </div>
        </div>
    </div>

    <!-- Documents -->
    @if($staff->documents && $staff->documents->count() > 0)
    <div class="profile-section page-break">
        <div class="section-title">Documents</div>
        <table class="documents-table">
            <thead>
                <tr>
                    <th>Document Type</th>
                    <th>Document Name</th>
                    <th>Upload Date</th>
                    <th>Verification Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staff->documents as $document)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $document->document_type)) }}</td>
                    <td>{{ $document->document_name }}</td>
                    <td>{{ $document->created_at->format('M j, Y') }}</td>
                    <td>
                        <span class="{{ $document->verified ? 'verified' : 'unverified' }}">
                            {{ $document->verified ? 'Verified' : 'Pending' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Promotions -->
    @if($staff->promotions && $staff->promotions->count() > 0)
    <div class="profile-section">
        <div class="section-title">Promotion History</div>
        <table class="documents-table">
            <thead>
                <tr>
                    <th>From Rank</th>
                    <th>To Rank</th>
                    <th>Promotion Date</th>
                    <th>Effective Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staff->promotions as $promotion)
                <tr>
                    <td>{{ $promotion->from_rank }}</td>
                    <td>{{ $promotion->to_rank }}</td>
                    <td>{{ $promotion->promotion_date->format('M j, Y') }}</td>
                    <td>{{ $promotion->effective_date->format('M j, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>This document was generated electronically by the Niger State Hospital Management Board Staff Management System.</p>
        <p>For verification purposes, please contact the Human Resources Department.</p>
    </div>
</body>
</html>
