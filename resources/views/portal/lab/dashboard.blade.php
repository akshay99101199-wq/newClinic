@extends('portal.layouts.app')
@section('title', 'Lab Dashboard')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="d-lg-flex align-items-center justify-content-between mb-4 gap-2">
                <div>
                    {{--  <h2 class="mb-1">Welcome, {{ Auth::user()->name }}</h3>  --}}
                </div>
                <div>
                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#testCategoryModal">
                        <i class="ti ti-plus me-1"></i>Test Category
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#testMasterModal">
                        <i class="ti ti-plus me-1"></i>Test Master
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#testParameterModal">
                        <i class="ti ti-plus me-1"></i>Test Parameter
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#sampleTypeModal">
                        <i class="ti ti-plus me-1"></i>Sample Type
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#unitMasterModal">
                        <i class="ti ti-plus me-1"></i>Unit Master
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#referenceRangeModal">
                        <i class="ti ti-plus me-1"></i>Reference Range
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#labBookingModal">
                        <i class="ti ti-plus me-1"></i>Lab Booking
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#sampleCollectionModal">
                        <i class="ti ti-plus me-1"></i>Sample Collection
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#sampleProcessingModal">
                        <i class="ti ti-plus me-1"></i>Sample Processing
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#testResultModal">
                        <i class="ti ti-plus me-1"></i>Test Result Entry
                    </button>

                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#reportVerificationModal">
                        <i class="ti ti-plus me-1"></i>Report Verification
                    </button>
                </div>
            </div>


            <div class="row">

                <!-- Total Companies -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <span class="badge bg-success fw-normal mb-3">
                                    +19.01%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">5468</h2>
                                    <p class="fs-13">Total Companies</p>
                                </div>
                                <div class="company-bar1">5,10,7,5,10,7,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Companies -->

                <!-- Active Companies -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-carousel-vertical fs-16"></i>
                                </span>
                                <span class="badge bg-danger fw-normal mb-3">
                                    -12%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">4598</h2>
                                    <p class="fs-13">Active Companies</p>
                                </div>
                                <div class="company-bar2">5,3,7,6,3,10,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Active Companies -->

                <!-- Total Subscribers -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-chalkboard-off fs-16"></i>
                                </span>
                                <span class="badge bg-success fw-normal mb-3">
                                    +6%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">3698</h2>
                                    <p class="fs-13">Total Subscribers</p>
                                </div>
                                <div class="company-bar3">8,10,10,8,8,10,8</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Subscribers -->

                <!-- Total Earnings -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-businessplan fs-16"></i>
                                </span>
                                <span class="badge bg-danger fw-normal mb-3">
                                    -16%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">$89,878,58</h2>
                                    <p class="fs-13">Total Earnings</p>
                                </div>
                                <div class="company-bar4">5,10,7,5,10,7,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Earnings -->

            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer No</th>
                                    <th>Token No</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="patientDetails">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header">
                            <div class="page-title">
                                <h4 id="page-title">Add Ledger</h4>
                            </div>
                            <button type="button" class="close" onclick="closeOffcanvas()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Appointment Date</th>
                                            <th>Token No</th>
                                            <th>Age</th>
                                            <th>Doctor</th>
                                            <th>Mobile</th>
                                            <th>Symptoms History</th>
                                            <th>Doctor Prescription</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="patientTBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 1. TEST CATEGORY MODAL --}}
    <div class="modal fade" id="testCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" placeholder="Enter category name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Code</label>
                        <input type="text" class="form-control" placeholder="Enter category code">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Category</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 2. TEST MASTER MODAL --}}
    <div class="modal fade" id="testMasterModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test Master</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Name</label>
                            <input type="text" class="form-control" placeholder="CBC, LFT, KFT">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Code</label>
                            <input type="text" class="form-control" placeholder="Enter test code">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Category</label>
                            <select class="form-select">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sample Type</label>
                            <select class="form-select">
                                <option value="">Select Sample Type</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Price</label>
                            <input type="number" class="form-control" placeholder="Enter price">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Reporting Time</label>
                            <input type="text" class="form-control" placeholder="e.g. 24 Hours">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Test</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 3. TEST PARAMETER MODAL --}}
    <div class="modal fade" id="testParameterModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test Parameter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Test</label>
                            <select class="form-select">
                                <option value="">Select Test</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parameter Name</label>
                            <input type="text" class="form-control" placeholder="Hemoglobin">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parameter Code</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unit</label>
                            <select class="form-select">
                                <option value="">Select Unit</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" value="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Result Type</label>
                            <select class="form-select">
                                <option value="numeric">Numeric</option>
                                <option value="text">Text</option>
                                <option value="select">Dropdown</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Parameter</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 4. SAMPLE TYPE MODAL --}}
    <div class="modal fade" id="sampleTypeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sample Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Sample Name</label>
                        <input type="text" class="form-control" placeholder="Blood, Urine, Serum">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sample Code</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Sample Type</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 5. UNIT MASTER MODAL --}}
    <div class="modal fade" id="unitMasterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Unit Master</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Unit Name</label>
                        <input type="text" class="form-control" placeholder="Milligram per deciliter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit Symbol</label>
                        <input type="text" class="form-control" placeholder="mg/dL">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Unit</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 6. REFERENCE RANGE MODAL --}}
    <div class="modal fade" id="referenceRangeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reference Range</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Parameter</label>
                            <select class="form-select">
                                <option value="">Select Parameter</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select">
                                <option value="all">All</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Age From</label>
                            <input type="number" class="form-control" placeholder="Age">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Age To</label>
                            <input type="number" class="form-control" placeholder="Age">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minimum Value</label>
                            <input type="number" step="any" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Maximum Value</label>
                            <input type="number" step="any" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Reference Text</label>
                            <input type="text" class="form-control" placeholder="e.g. Negative / Normal">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Reference Range</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 7. LAB BOOKING MODAL --}}
    <div class="modal fade" id="labBookingModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lab Test Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <select class="form-select">
                                <option value="">Select Patient</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Doctor</label>
                            <select class="form-select">
                                <option value="">Select Doctor</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Booking Date</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Booking Type</label>
                            <select class="form-select">
                                <option value="opd">OPD</option>
                                <option value="ipd">IPD</option>
                                <option value="walkin">Walk-in</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="stat">STAT</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Select Tests</label>
                            <select class="form-select" multiple>
                                <option>CBC</option>
                                <option>LFT</option>
                                <option>KFT</option>
                                <option>Lipid Profile</option>
                            </select>
                            <small class="text-muted">Multiple tests can be selected.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Amount</label>
                            <input type="number" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount</label>
                            <input type="number" class="form-control" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Paid Amount</label>
                            <input type="number" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Book Test</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 8. SAMPLE COLLECTION MODAL --}}
    <div class="modal fade" id="sampleCollectionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sample Collection</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lab Booking</label>
                            <select class="form-select">
                                <option value="">Select Booking</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sample Type</label>
                            <select class="form-select">
                                <option value="">Select Sample</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sample Barcode</label>
                            <input type="text" class="form-control" placeholder="Barcode number">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Collection Date & Time</label>
                            <input type="datetime-local" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Collected By</label>
                            <select class="form-select">
                                <option value="">Select Technician</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sample Status</label>
                            <select class="form-select">
                                <option value="collected">Collected</option>
                                <option value="received">Received</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Collection</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 9. SAMPLE PROCESSING MODAL --}}
    <div class="modal fade" id="sampleProcessingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sample Processing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Sample Barcode</label>
                        <input type="text" class="form-control" placeholder="Scan / Enter Barcode">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Processing Status</label>
                        <select class="form-select">
                            <option value="received">Received</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assigned Technician</label>
                        <select class="form-select">
                            <option value="">Select Technician</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Machine / Analyzer</label>
                        <select class="form-select">
                            <option value="">Select Machine</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Update Processing</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 10. TEST RESULT ENTRY MODAL --}}
    <div class="modal fade" id="testResultModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Test Result Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Lab Booking</label>
                            <select class="form-select">
                                <option value="">Select Booking</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Test</label>
                            <select class="form-select">
                                <option value="">Select Test</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Parameter</th>
                                    <th>Result</th>
                                    <th>Unit</th>
                                    <th>Reference Range</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Hemoglobin</td>
                                    <td><input type="number" step="any" class="form-control"></td>
                                    <td>g/dL</td>
                                    <td>As per lab range</td>
                                    <td><input type="text" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>WBC</td>
                                    <td><input type="number" step="any" class="form-control"></td>
                                    <td>cells/µL</td>
                                    <td>As per lab range</td>
                                    <td><input type="text" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Platelets</td>
                                    <td><input type="number" step="any" class="form-control"></td>
                                    <td>cells/µL</td>
                                    <td>As per lab range</td>
                                    <td><input type="text" class="form-control"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Overall Remarks</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Results</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 11. REPORT VERIFICATION MODAL --}}
    <div class="modal fade" id="reportVerificationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Verification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lab Report</label>
                        <select class="form-select">
                            <option value="">Select Report</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Verification Status</label>
                        <select class="form-select">
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Verified By</label>
                        <select class="form-select">
                            <option value="">Select Pathologist</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Submit Verification</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 12. LAB REPORT MODAL --}}
    <div class="modal fade" id="labReportModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lab Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lab Booking</label>
                        <select class="form-select">
                            <option value="">Select Booking</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Report Number</label>
                        <input type="text" class="form-control" placeholder="Report number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Report Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Report File</label>
                        <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Report Remarks</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Report</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 13. LAB PAYMENT MODAL --}}
    <div class="modal fade" id="labPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lab Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lab Booking</label>
                        <select class="form-select">
                            <option value="">Select Booking</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Amount</label>
                        <input type="number" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Paid Amount</label>
                        <input type="number" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Mode</label>
                        <select class="form-select">
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                            <option value="upi">UPI</option>
                            <option value="card">Card</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Transaction Reference</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Date</label>
                        <input type="date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Payment</button>
                </div>
            </div>
        </div>
    </div>


    {{-- 14. LAB HISTORY MODAL --}}
    <div class="modal fade" id="labHistoryModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lab History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Patient</label>
                            <select class="form-select">
                                <option value="">Select Patient</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Booking Date</label>
                            <input type="date" class="form-control">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Booking No.</th>
                                    <th>Patient</th>
                                    <th>Test</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Report</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No records found
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/opdPatientsStatement/0";
            var onDraw = function() {};
            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "emp_code",
                },
                {
                    "data": "patients",
                    render: function(data, type, full, meta) {
                        return full.patients && full.patients.length > 0 ?
                            full.patients[0].token_id :
                            '';
                    }
                },
                {
                    "data": "name",
                },
                {
                    "data": "mobile",
                },
                {
                    "data": "gender"
                },
                {
                    "data": "age"
                },
                {
                    "data": "status"
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="{{ url('admin/pages/editCustomer') }}/${full.id}" class="p-2 d-flex align-items-center border rounded me-2"
                                title="Edit">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                            onclick="getCustomerData(${full.id})" title="Cancel">
                                <i class="ti ti-x text-danger"></i>
                            </a>
                            
                            </div>`;

                    }
                }
            ];

            datatableSetup(url, options, onDraw);
            $(document).on('input', '#role', function() {
                let role = $(this).val();
                if (role) {
                    let slug = role.toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, '');
                    $('#slug').val(slug);
                } else {
                    $('#slug').val('');
                }
            });
        });

        function addRoles() {
            $('#roleForm')[0].reset();
            $('#role_id').val('');
            $('#roleModal').modal('show');
            $('#modal-title').text('Add New Role');
        }

        function closeModal() {
            $('#roleForm')[0].reset();
            $('#roleModal').modal('hide');
        }

        function closeOffcanvas() {
            $('#patientDetails').modal('hide');
        }

        function getCustomerData(id) {
            let actionType = 'getCustomerData';

            $.ajax({
                url: "{{ route('appointments') }}",
                type: 'post',
                data: {
                    id: id,
                    actionType: actionType
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    Swal.fire({
                        title: "Loading...",
                        text: "Fetching role details.",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                dataType: 'json',
                success: function(res) {
                    Swal.close();
                    if (res.statuscode == "0x200" || res.status == "Success") {
                        $('#patientTBody').empty();
                        let patientDetails = res.data || [];

                        if (Array.isArray(patientDetails) && patientDetails.length > 0) {
                            let rows = '';

                            patientDetails.forEach((data, index) => {
                                rows += `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${data.appointment_date ?? ''}</td>
                                        <td>${data.token_id ?? ''}</td>
                                        <td>${data.patients.age ?? ''}</td>
                                        <td>${data.doctors.name + data.doctors.last_name ?? ''}</td>
                                        <td>${data.patients.mobile ?? ''}</td>
                                        <td>${data.medical_history ?? ''}</td>
                                        <td>${data.note ?? ''}</td>
                                        <td>${data.status ?? ''}</td>
                                        <td>
                                            <div class="action-icon d-inline-flex">
                                            <a href="{{ url('admin/pages/pdfSlipOpd') }}/${data.id}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="p-2 d-flex align-items-center border rounded me-2"
                                                title="Print">
                                                    <i class="ti ti-printer text-success"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                                                onclick="approveRole(${data.id})" title="Approve">
                                                <i class="ti ti-check text-warning"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                                                onclick="deleteCustomer(${data.id})" title="Delete">
                                                <i class="ti ti-trash text-danger"></i>
                                            </a> 
                                        </div>
                                        </td>
                                    </tr>
                                `;
                            });

                            $('#patientTBody').html(rows);
                            $('#patientDetails').modal('show');
                        }

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to fetch role details.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF7A00'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Failed to load role details.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }

        function deleteCustomer(id) {
            let actionType = 'deleteCustomer';

            $.ajax({
                url: "{{ route('appointments') }}",
                type: 'post',
                data: {
                    id: id,
                    actionType: actionType
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    Swal.fire({
                        title: "Loading...",
                        text: "Fetching role details.",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                dataType: 'json',
                success: function(res) {
                    Swal.close();
                    if (res.statuscode == "0x200" || res.status == "Success") {

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to fetch role details.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF7A00'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Failed to load role details.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }
    </script>
@endpush
