<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Property Host Management Export</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #13211b;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #1d6446;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .title {
            font-size: 16px;
            font-weight: 700;
            color: #1d6446;
            margin: 0 0 4px 0;
        }
        .meta {
            font-size: 9px;
            color: #52635b;
            margin: 0;
        }
        .filters-bar {
            background-color: #f5f8f6;
            border: 1px solid #dce5e0;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 14px;
            font-size: 9px;
            color: #52635b;
        }
        .filters-bar strong {
            color: #13211b;
        }
        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.report-table th {
            background-color: #1d6446;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        table.report-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #e5ece8;
            vertical-align: middle;
        }
        table.report-table tr:nth-child(even) td {
            background-color: #f9fbfa;
        }
        .status-approved {
            color: #1d6446;
            font-weight: 700;
        }
        .status-pending {
            color: #92400e;
            font-weight: 700;
        }
        .status-rejected {
            color: #b91c1c;
            font-weight: 700;
        }
        .footer-note {
            margin-top: 12px;
            font-size: 8.5px;
            color: #52635b;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Property Host Management Report</div>
        <p class="meta">Generated on {{ optional($generatedAt)->format('M d, Y h:i A') ?? now()->format('M d, Y h:i A') }}</p>
    </div>

    <div class="filters-bar">
        <strong>Status:</strong> {{ $status ? ucfirst($status) : 'All Statuses' }}
        &nbsp;|&nbsp;
        <strong>Search:</strong> {{ $search !== '' ? $search : 'None' }}
        &nbsp;|&nbsp;
        <strong>Sort:</strong> {{ $sort }}
        &nbsp;|&nbsp;
        <strong>Records:</strong> Showing {{ $hosts->count() }} of {{ number_format($totalMatched) }}
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Host Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Properties</th>
                <th>Applied</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hosts as $host)
                @php
                    $rowStatus = strtolower((string) ($host->hostProfile->status ?? 'pending'));
                    $statusCss = match ($rowStatus) {
                        'approved' => 'status-approved',
                        'rejected' => 'status-rejected',
                        default    => 'status-pending',
                    };
                @endphp
                <tr>
                    <td>#{{ $host->id }}</td>
                    <td>{{ $host->hostProfile->full_name ?? $host->name }}</td>
                    <td>{{ $host->email }}</td>
                    <td>{{ $host->hostProfile->phone ?? '—' }}</td>
                    <td><span class="{{ $statusCss }}">{{ ucfirst($rowStatus) }}</span></td>
                    <td>{{ number_format((int) ($host->properties_count ?? 0)) }}</td>
                    <td>{{ optional($host->created_at)->format('Y-m-d') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 16px;">No host records found for the selected criteria.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($totalMatched > $maxRows)
        <p class="footer-note">
            Note: PDF exports are capped at {{ number_format($maxRows) }} rows for performance. Use CSV export for the complete filtered dataset.
        </p>
    @endif
</body>
</html>