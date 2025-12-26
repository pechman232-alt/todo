@extends('layouts.app')

@section('content')

<style>
    .page-fade {
        animation: fadeInPage 0.6s ease-in-out;
    }

    @keyframes fadeInPage {
        0%   { opacity: 0; transform: translateY(8px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .page-title {
        position: relative;
        display: inline-block;
        padding-bottom: 4px;
        margin-bottom: 0;
    }

    .page-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #4f46e5, #06b6d4);
        border-radius: 999px;
        animation: titleUnderline 0.8s ease-out forwards;
    }

    @keyframes titleUnderline {
        to { width: 70%; }
    }

    .stat-card {
        border-radius: 12px;
        padding: 14px 16px;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    .stat-label {
        font-size: 0.85rem;
        color: #6b7280;
    }

    .stat-value {
        font-size: 1.4rem;
        font-weight: 700;
    }

    .btn-animate {
        transition: 0.2s ease;
    }

    .btn-animate:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
    }

    @media (max-width: 575.98px) {
        .page-title {
            font-size: 1.15rem;
        }
    }
</style>

@php
    // Dynamic filter summary
    $status     = request('status');
    $department = request('department');
    $dateFrom   = request('date_from');
    $dateTo     = request('date_to');

    $parts = [];

    $parts[] = 'Status: ' . ($status ? ucfirst($status) : 'All');
    $parts[] = 'Department: ' . ($department ?: 'All');

    if ($dateFrom || $dateTo) {
        $range = ($dateFrom ?: 'Any') . ' → ' . ($dateTo ?: 'Any');
        $parts[] = "Date Range: $range";
    } else {
        $parts[] = 'Date Range: All';
    }
@endphp


<div class="page-fade">

    <!-- DASHBOARD HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="page-title mb-0">Vehicle Request Dashboard</h3>

        <div class="d-flex flex-wrap gap-2">

            <!-- NEW REQUEST BUTTON -->

            <a href="{{ route('trip-requests.index') }}"
               class="btn btn-outline-secondary btn-sm btn-animate">
                <i class="bi bi-list-ul me-1"></i>
                List View
            </a>

            <a href="{{ route('trip-requests.export-excel', request()->query()) }}"
               class="btn btn-success btn-sm btn-animate">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export Excel
            </a>

            <a href="{{ route('trip-requests.export-pdf', request()->query()) }}"
               class="btn btn-danger btn-sm btn-animate">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>
        </div>
    </div>

    <!-- FILTER SUMMARY -->
    <p class="text-muted small mb-3">
        Summary of trip requests. {{ implode(' | ', $parts) }}
    </p>

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Pending</div>
                <div class="stat-value text-warning">{{ $pending }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Approved</div>
                <div class="stat-value text-success">{{ $approved }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Rejected</div>
                <div class="stat-value text-danger">{{ $rejected }}</div>
            </div>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="row g-3">

        <!-- BY DEPARTMENT -->
        <div class="col-12 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label">By Department</span>
                </div>
                <div style="height: 260px;">
                    <canvas id="deptChart"></canvas>
                </div>
            </div>
        </div>

        <!-- BY MONTH -->
        <div class="col-12 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label">By Month</span>
                </div>
                <div style="height: 260px;">
                    <canvas id="monthChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Backend data
    const deptLabels = {!! json_encode($byDepartment->pluck('department')) !!};
    const deptValues = {!! json_encode($byDepartment->pluck('total')) !!};

    const monthLabels = {!! json_encode($byMonth->pluck('ym')) !!};
    const monthValues = {!! json_encode($byMonth->pluck('total')) !!};

    // Department chart
    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: deptLabels,
            datasets: [{
                label: 'Trips',
                data: deptValues,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, precision: 0 } },
            plugins: { legend: { display: false } }
        }
    });

    // Month chart
    new Chart(document.getElementById('monthChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Trips per month',
                data: monthValues,
                tension: 0.3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, precision: 0 } },
            plugins: { legend: { display: false } }
        }
    });
</script>

@endsection
