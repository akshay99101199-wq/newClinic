@extends('portal.layouts.app')
@section('title', 'IPD Dashboard')

@push('style')
<style>
    .ipd-dashboard {
        --ipd-primary: var(--bank-primary, #29603d);
        --ipd-primary-hover: var(--bank-primary-hover, #1e462c);
        --ipd-accent: var(--bank-accent, #ff8730);
        --ipd-border: var(--bank-border, #e2e8f0);
        --ipd-body: var(--bank-bg-body, #f8fafc);
        --ipd-muted: var(--bank-text-muted, #64748b);
        --ipd-surface: #fff;
        --ipd-title: var(--bank-text-main, #1e293b);
    }

    [data-theme="dark"] .ipd-dashboard {
        --ipd-border: #1f2228;
        --ipd-body: #171b20;
        --ipd-muted: #a0a8b3;
        --ipd-surface: #0d0d0d;
        --ipd-title: #d8dfee;
    }

    .ipd-page-heading {
        margin-bottom: 24px;
    }

    .ipd-heading-icon,
    .ipd-stat-icon,
    .ipd-module-icon {
        display: grid;
        flex: 0 0 auto;
        place-items: center;
        color: var(--ipd-primary);
        background: var(--bank-primary-soft, rgba(41, 96, 61, 0.1));
    }

    .ipd-heading-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        font-size: 22px;
    }

    .ipd-eyebrow,
    .ipd-module-kicker {
        color: var(--ipd-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .ipd-page-heading h1 {
        color: var(--ipd-title);
        font-size: 24px;
        font-weight: 750;
        letter-spacing: -0.5px;
    }

    .ipd-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        border: 1px solid var(--ipd-border);
        border-radius: 12px;
        background: var(--ipd-surface);
        color: var(--ipd-primary);
        font-size: 13px;
        font-weight: 700;
    }

    .ipd-stat-card,
    .ipd-panel {
        height: 100%;
        border: 1px solid var(--ipd-border);
        border-radius: var(--bank-radius-lg, 12px);
        background: var(--ipd-surface);
        box-shadow: 0 4px 16px rgba(30, 41, 59, 0.04);
    }

    .ipd-stat-card {
        border-left: 3px solid var(--ipd-primary);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .ipd-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(30, 41, 59, 0.08);
    }

    .ipd-stat-card--accent {
        border-left-color: var(--ipd-accent);
    }

    .ipd-stat-card .card-body {
        padding: 20px;
    }

    .ipd-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        font-size: 18px;
    }

    .ipd-stat-card--accent .ipd-stat-icon {
        color: var(--ipd-accent);
        background: rgba(255, 135, 48, 0.12);
    }

    .ipd-stat-value {
        color: var(--ipd-title);
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -0.7px;
    }
    .ipd-panel {
        overflow: hidden;
    }

    .ipd-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--ipd-border);
        background: var(--ipd-surface);
    }

    .ipd-panel-title {
        margin: 0;
        color: var(--ipd-title);
        font-size: 16px;
        font-weight: 700;
    }

    .ipd-panel-subtitle {
        display: block;
        margin-top: 4px;
        color: var(--ipd-muted);
        font-size: 12px;
    }

    .ipd-module-count {
        padding: 7px 10px;
        border-radius: 999px;
        background: var(--bank-primary-soft, rgba(41, 96, 61, 0.1));
        color: var(--ipd-primary);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ipd-module-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .ipd-module-card {
        height: 100%;
        min-height: 172px;
        border: 1px solid var(--ipd-border);
        border-radius: 14px;
        background: var(--ipd-surface);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ipd-module-card:hover {
        transform: translateY(-4px);
        border-color: var(--ipd-primary);
        box-shadow: 0 12px 24px rgba(41, 96, 61, 0.1);
    }

    .ipd-module-card .card-body {
        display: flex;
        flex-direction: column;
        padding: 18px;
    }

    .ipd-module-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        font-size: 19px;
    }

    .ipd-module-arrow {
        display: grid;
        width: 32px;
        height: 32px;
        place-items: center;
        border-radius: 50%;
        background: var(--ipd-body);
        color: var(--ipd-muted);
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .ipd-module-card:hover .ipd-module-arrow {
        background: var(--ipd-primary);
        color: #fff;
    }

    .ipd-module-title {
        margin: 17px 0 5px;
        color: var(--ipd-title);
        font-size: 14px;
        font-weight: 700;
    }

    .ipd-module-description {
        color: var(--ipd-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .ipd-progress {
        height: 9px;
        overflow: hidden;
        border-radius: 999px;
        background: var(--ipd-body);
    }

    .ipd-progress .progress-bar {
        border-radius: inherit;
        background: var(--ipd-primary);
    }

    .ipd-bed-stat {
        height: 100%;
        padding: 14px;
        border: 1px solid var(--ipd-border);
        border-radius: 12px;
        background: var(--ipd-body);
    }

    .ipd-bed-stat-value {
        margin-bottom: 2px;
        color: var(--ipd-primary);
        font-size: 22px;
        font-weight: 750;
    }

    .ipd-bed-stat--available .ipd-bed-stat-value {
        color: #16835d;
    }

    .ipd-bed-stat--occupied .ipd-bed-stat-value {
        color: #c2413b;
    }

    .ipd-bed-stat--reserved .ipd-bed-stat-value {
        color: var(--ipd-accent);
    }

    .ipd-admissions-table thead th {
        padding: 13px 16px;
        border-bottom: 1px solid var(--ipd-border);
        background: var(--ipd-body);
        color: var(--ipd-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ipd-admissions-table tbody td {
        padding: 14px 16px;
        color: var(--ipd-title);
        font-size: 13px;
    }

    .ipd-view-all {
        color: var(--ipd-primary);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .ipd-view-all:hover {
        color: var(--ipd-primary-hover);
    }

    [data-theme="dark"] .ipd-dashboard .ipd-stat-card,
    [data-theme="dark"] .ipd-dashboard .ipd-module-card {
        background-color: var(--ipd-surface);
    }

    [data-theme="dark"] .ipd-dashboard .ipd-module-title,
    [data-theme="dark"] .ipd-dashboard .ipd-stat-value {
        color: var(--ipd-title);
    }

    @media (max-width: 575.98px) {
        .ipd-page-heading {
            align-items: flex-start !important;
            flex-direction: column;
        }

        .ipd-page-heading h1 {
            font-size: 21px;
        }

        .ipd-panel-header {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="page-wrapper">
    <div class="content ipd-dashboard">

        <div class="ipd-page-heading d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="ipd-heading-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <div>
                    <span class="ipd-eyebrow">Inpatient care</span>
                    <h1 class="mb-1">IPD Dashboard</h1>
                    <p class="text-muted mb-0">A quick overview of today's inpatient operations</p>
                </div>
            </div>
            <span class="ipd-date-pill">
                <i class="far fa-calendar"></i>
                {{ now()->format('d M Y') }}
            </span>
        </div>

        {{-- Statistics Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="card ipd-stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-dark mb-2">Total Patients</p>
                                <h2 class="ipd-stat-value mb-1">{{ $totalPatients }}</h2>
                                <small class="text-muted">All IPD patients</small>
                            </div>
                            <div class="ipd-stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card ipd-stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-dark mb-2">Active Patients</p>
                                <h2 class="ipd-stat-value mb-1">{{ $activePatients }}</h2>
                                <small class="text-muted">Currently admitted</small>
                            </div>
                            <div class="ipd-stat-icon">
                                <i class="fas fa-hospital-user"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card ipd-stat-card ipd-stat-card--accent h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-dark mb-2">Today's Admissions</p>
                                <h2 class="ipd-stat-value mb-1">{{ $todayAdmissions }}</h2>
                                <small class="text-muted">New admissions today</small>
                            </div>
                            <div class="ipd-stat-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card ipd-stat-card ipd-stat-card--accent h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-dark mb-2">Today's Discharges</p>
                                <h2 class="ipd-stat-value mb-1">{{ $todayDischarges }}</h2>
                                <small class="text-muted">Discharged today</small>
                            </div>
                            <div class="ipd-stat-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- IPD Modules --}}
        <div class="ipd-panel mb-4">
            <div class="ipd-panel-header">
                <div>
                    <h2 class="ipd-panel-title">IPD Management Modules</h2>
                    <span class="ipd-panel-subtitle">Choose a service to manage inpatient activities</span>
                </div>
                <span class="ipd-module-count">{{ count($modules) }} services</span>
            </div>

            <div class="card-body p-3 p-lg-4">
                <div class="row g-3">
                    @foreach ($modules as $module)
                    <div class="col-xl-3 col-md-4 col-sm-6">
                        <a href="{{ route('ipd.pages', ['type' => $module['type']]) }}" class="ipd-module-link">
                            <div class="card ipd-module-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="ipd-module-icon">
                                            <i class="fas {{ $module['icon'] }}"></i>
                                        </div>
                                        <span class="ipd-module-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </div>
                                    <span class="ipd-module-kicker mt-3">Service</span>
                                    <h3 class="ipd-module-title">{{ $module['title'] }}</h3>
                                    <span class="ipd-module-description">{{ $module['description'] }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3">

            {{-- Bed Overview --}}
            <div class="col-xl-5 col-lg-6">
                <div class="ipd-panel">
                    <div class="ipd-panel-header">
                        <div>
                            <h2 class="ipd-panel-title">Bed Occupancy Overview</h2>
                            <span class="ipd-panel-subtitle">Current ward capacity</span>
                        </div>
                    </div>

                    <div class="card-body p-3">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-dark">Occupancy rate</span>
                            <strong class="text-dark">{{ $occupancyPercentage }}%</strong>
                        </div>

                        <div class="progress ipd-progress mb-4">
                            <div class="progress-bar"
                                style="width: {{ $occupancyPercentage }}%">
                            </div>
                        </div>

                        <div class="row text-center g-3">

                            <div class="col-6">
                                <div class="ipd-bed-stat">
                                    <h3 class="ipd-bed-stat-value">{{ $totalBeds }}</h3>
                                    <small class="text-muted">Total Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="ipd-bed-stat ipd-bed-stat--available">
                                    <h3 class="ipd-bed-stat-value">{{ $availableBeds }}</h3>
                                    <small class="text-muted">Available Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="ipd-bed-stat ipd-bed-stat--occupied">
                                    <h3 class="ipd-bed-stat-value">{{ $occupiedBeds }}</h3>
                                    <small class="text-muted">Occupied Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="ipd-bed-stat ipd-bed-stat--reserved">
                                    <h3 class="ipd-bed-stat-value">{{ $reservedBeds }}</h3>
                                    <small class="text-muted">Reserved Beds</small>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            {{-- Recent Admissions --}}
            <div class="col-xl-7 col-lg-6">
                <div class="ipd-panel">
                    <div class="ipd-panel-header">
                        <div>
                            <h2 class="ipd-panel-title">Recent Admissions</h2>
                            <span class="ipd-panel-subtitle">Latest patients admitted to IPD</span>
                        </div>
                        <a href="{{ route('ipd.pages', ['type' => 'appointments']) }}" class="ipd-view-all">
                            View All
                        </a>
                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 ipd-admissions-table">
                                <thead>
                                    <tr>
                                        <th>Admission No.</th>
                                        <th>Patient Name</th>
                                        <th>Admission Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($recentAdmissions as $admission)
                                    <tr>
                                        <td>{{ $admission->admission_no }}</td>
                                        <td class="fw-semibold">{{ $admission->patient_name ?? 'N/A' }}</td>
                                        <td>
                                            {{ $admission->admission_date
                                                ? \Carbon\Carbon::parse($admission->admission_date)->format('d M Y')
                                                : 'N/A' }}
                                        </td>
                                        <td>
                                            @if ($admission->status === 'admitted')
                                            <span class="badge bg-success">Admitted</span>
                                            @else
                                            <span class="badge bg-secondary">{{ ucfirst($admission->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            No recent admissions found.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection