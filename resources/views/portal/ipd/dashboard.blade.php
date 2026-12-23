@extends('portal.layouts.app')
@section('title', 'OPD Dashboard')
@section('content')
<div class="page-wrapper">
    <div class="content">

        {{-- Page Heading --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">IPD Dashboard</h4>
                <p class="text-muted mb-0">Inpatient Department Overview</p>
            </div>

            <span class="badge bg-primary p-2">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        {{-- Statistics Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Total Patients</p>
                                <h3 class="mb-1">{{ $totalPatients }}</h3>
                                <small class="text-muted">All IPD patients</small>
                            </div>
                            <div class="bg-primary-subtle text-primary rounded p-3">
                                <i class="fas fa-users fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Active Patients</p>
                                <h3 class="mb-1">{{ $activePatients }}</h3>
                                <small class="text-success">Currently admitted</small>
                            </div>
                            <div class="bg-success-subtle text-success rounded p-3">
                                <i class="fas fa-hospital-user fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Today's Admissions</p>
                                <h3 class="mb-1">{{ $todayAdmissions }}</h3>
                                <small class="text-muted">New admissions today</small>
                            </div>
                            <div class="bg-info-subtle text-info rounded p-3">
                                <i class="fas fa-user-plus fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-2">Today's Discharges</p>
                                <h3 class="mb-1">{{ $todayDischarges }}</h3>
                                <small class="text-muted">Discharged today</small>
                            </div>
                            <div class="bg-warning-subtle text-warning rounded p-3">
                                <i class="fas fa-user-check fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- IPD Modules --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">IPD Management Modules</h5>
                <small class="text-muted">Select a module to manage its activities</small>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    @foreach($modules as $module)
                    <div class="col-xl-3 col-md-4 col-sm-6">

                        <a href="{{ route('ipd.pages', ['type' => $module['type']]) }}"
                            class="text-decoration-none">

                            <div class="card border h-100 shadow-sm">
                                <div class="card-body">

                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-{{ $module['color'] }}-subtle
                                                            text-{{ $module['color'] }}
                                                            rounded p-3 me-3">
                                            <i class="fas {{ $module['icon'] }} fs-4"></i>
                                        </div>

                                        <i class="fas fa-arrow-right text-muted ms-auto"></i>
                                    </div>

                                    <h6 class="text-dark mb-1">
                                        {{ $module['title'] }}
                                    </h6>

                                    <small class="text-muted">
                                        {{ $module['description'] }}
                                    </small>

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

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Bed Occupancy Overview</h5>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Occupancy Rate</span>
                            <strong>{{ $occupancyPercentage }}%</strong>
                        </div>

                        <div class="progress mb-4" style="height: 10px;">
                            <div class="progress-bar bg-primary"
                                style="width: {{ $occupancyPercentage }}%">
                            </div>
                        </div>

                        <div class="row text-center g-3">

                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h4 class="text-primary mb-1">{{ $totalBeds }}</h4>
                                    <small class="text-muted">Total Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h4 class="text-success mb-1">{{ $availableBeds }}</h4>
                                    <small class="text-muted">Available Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h4 class="text-danger mb-1">{{ $occupiedBeds }}</h4>
                                    <small class="text-muted">Occupied Beds</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h4 class="text-warning mb-1">{{ $reservedBeds }}</h4>
                                    <small class="text-muted">Reserved Beds</small>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            {{-- Recent Admissions --}}
            <div class="col-xl-7 col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3 d-flex justify-content-between">
                        <h5 class="mb-0">Recent Admissions</h5>

                        <a href="{{ route('ipd.pages', ['type' => 'appointments']) }}"
                            class="text-decoration-none">
                            View All
                        </a>
                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th>Admission No.</th>
                                        <th>Patient Name</th>
                                        <th>Admission Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($recentAdmissions as $admission)

                                    <tr>
                                        <td>{{ $admission->admission_no }}</td>

                                        <td>{{ $admission->patient_name ?? 'N/A' }}</td>

                                        <td>
                                            {{ $admission->admission_date
                                                        ? \Carbon\Carbon::parse($admission->admission_date)->format('d M Y')
                                                        : 'N/A' }}
                                        </td>

                                        <td>
                                            @if($admission->status == 'admitted')
                                            <span class="badge bg-success">Admitted</span>
                                            @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($admission->status) }}
                                            </span>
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

@push('script')
@endpush