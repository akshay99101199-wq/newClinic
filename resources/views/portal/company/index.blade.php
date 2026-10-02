@extends('portal.layouts.app')
@section('title', 'Company')
@section('content')

    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Companies</h4>
                        <h6>Manage your companies</h6>
                    </div>
                </div>

                <div class="page-btn">
                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_company"><i
                            class="ti ti-circle-plus me-1"></i>Add Company</a>
                </div>
            </div>

            <div class="row">

                <!-- Total Companies -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-primary flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Total Companies</p>
                                    <h4>950</h4>
                                </div>
                            </div>
                            <div id="total-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-success flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Active Companies</p>
                                    <h4>920</h4>
                                </div>
                            </div>
                            <div id="active-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Total Companies -->

                <!-- Inactive Companies -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-danger flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Inactive Companies</p>
                                    <h4>30</h4>
                                </div>
                            </div>
                            <div id="inactive-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Inactive Companies -->

                <!-- Company Location -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-skyblue flex-shrink-0">
                                    <i class="ti ti-map-pin-check fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Company Location</p>
                                    <h4>180</h4>
                                </div>
                            </div>
                            <div id="location-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Company Location -->

            </div>

            <!-- /product list -->
            <div class="card">

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Company Name</th>
                                    <th>Reg No</th>
                                    <th>Reg Date</th>
                                    <th>Contact No</th>
                                    <th>Email</th>
                                    <th>Closed Date</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            {{--  <tbody>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-01.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">BrightWave Innovations</a></h6>
												</div>
											</div>
										</td>
										<td>michael@example.com</td>
										<td>bwi.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Advanced (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>12 Sep 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex align-items-center">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2"  data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-02.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">Stellar Dynamics</a></h6>
												</div>
											</div>
										</td>
										<td>sophie@example.com</td>
										<td>sd.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Basic (Yearly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>24 Oct 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-03.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">Quantum Nexus</a></h6>
												</div>
											</div>
										</td>
										<td>cameron@example.com</td>
										<td>qn.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Advanced (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>18 Feb 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-04.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">EcoVision Enterprises</a></h6>
												</div>
											</div>
										</td>
										<td>doris@example.com</td>
										<td>eve.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Advanced (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>17 Oct 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex align-items-center">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2"  data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-05.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">Aurora Technologies</a></h6>
												</div>
											</div>
										</td>
										<td>thomas@example.com</td>
										<td>at.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Enterprise (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>20 Jul 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-06.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">BlueSky Ventures</a></h6>
												</div>
											</div>
										</td>
										<td>kathleen@example.com</td>
										<td>bsv.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Advanced (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>10 Apr 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-07.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">TerraFusion Energy</a></h6>
												</div>
											</div>
										</td>
										<td>bruce@example.com</td>
										<td>tfe.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Enterprise (Yearly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>29 Aug 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-08.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">UrbanPulse Design</a></h6>
												</div>
											</div>
										</td>
										<td>estelle@example.com</td>
										<td>upd.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Basic (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>22 Feb 2024</td>
										<td>
											<span class="badge badge-danger d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Inactive
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex align-items-center">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2"  data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-09.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">Nimbus Networks</a></h6>
												</div>
											</div>
										</td>
										<td>stephen@example.com</td>
										<td>nn.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												<p class="mb-0 me-2">Basic (Yearly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>03 Nov 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
									<tr>
										<td>
											<div class="form-check form-check-md">
												<input class="form-check-input" type="checkbox">
											</div>
										</td>
										<td>
											<div class="d-flex align-items-center file-name-icon">
												<a href="#" class="avatar avatar-md border rounded-circle">
													<img src="assets/img/company/company-10.svg" class="img-fluid" alt="img">
												</a>
												<div class="ms-2">
													<h6 class="fw-medium"><a href="#">Epicurean Delights</a></h6>
												</div>
											</div>
										</td>
										<td>angela@example.com</td>
										<td>ed.example.com</td>
										<td>
											<div class="d-flex align-items-center justify-content-between">
												`<p class="mb-0 me-2">Advanced (Monthly)</p>
												<a href="#" data-bs-toggle="modal" class="badge badge-purple badge-xs" data-bs-target="#upgrade_info">Upgrade</a>
											</div>
										</td>
										<td>17 Dec 2024</td>
										<td>
											<span class="badge badge-success d-inline-flex align-items-center badge-xs">
												<i class="ti ti-point-filled me-1"></i>Active
											</span>
										</td>
										<td>
											<div class="action-icon d-inline-flex">
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#company_detail"><i class="ti ti-eye"></i></a>
												<a href="#" class="p-2 d-flex align-items-center border rounded me-2" data-bs-toggle="modal" data-bs-target="#edit_company"><i class="ti ti-edit"></i></a>
												<a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-target="#delete_modal" data-bs-toggle="modal"><i class="ti ti-trash"></i></a>
											</div>
										</td>
									</tr>
								</tbody>  --}}
                        </table>
                    </div>
                </div>
            </div>
            <!-- /product list -->
        </div>
    </div>
    <div class="modal fade" id="add_company">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Company</h4>
                    <button type="button" class="btn-close custom-btn-close p-0" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form action="{{ route('company') }}" method="post" id="companyForm" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-body pb-0">
                        <div class="row">
                            <input type="text" hidden style="text-transform: capitalize;" class="form-control"
                                        name="company_id" id="company_id" value="">
                            <div class="col-md-12">
                                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                    <div
                                        class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                        <i class="ti ti-photo"></i>
                                    </div>
                                    <div class="profile-upload">
                                        <div class="mb-2">
                                            <h6 class="mb-1">Upload Profile Image</h6>
                                            <p class="fs-12">Image should be below 4 mb</p>
                                        </div>
                                        <div class="profile-uploader d-flex align-items-center">
                                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                Upload
                                                <input type="file" name="logo" id="logo" class="form-control image-sign" multiple="">
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-secondary btn-sm">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reg Date <span class="text-danger"> *</span></label>
                                    <input type="text" style="text-transform: capitalize;"
                                        class="form-control customdate datepicker" name="reg_date" id="reg_date"
                                        value="{{ date('d-m-Y') }}">
                                    <div class="text-danger" id="reg_date_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reg No <span class="text-danger"> *</span></label>
                                    <input type="text" style="text-transform: capitalize;" class="form-control"
                                        name="reg_no" id="reg_no" value="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Name <span class="text-danger"> *</span></label>
                                    <input type="text" name="company_name" id="company_name" class="form-control">
                                    <div class="text-danger" id="company_name_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email_id" id="email_id" class="form-control">
                                    <div class="text-danger" id="email_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Phone Number <span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="mobile" id="mobile" class="form-control">
                                    <div class="text-danger" id="mobile_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Pan No<span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="pan_no" id="pan_no" class="form-control">
                                    <div class="text-danger" id="pan_no_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">GST No<span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="gst_no" id="gst_no" class="form-control">
                                    <div class="text-danger" id="gst_no_errors">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" id="address" name="address" class="form-control">
                                    <div class="text-danger" id="address_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3 ">
                                    <label class="form-label">Status</label>
                                    <select name="status" id="status" class="select">
                                        <option class="active" selected>Active</option>
                                        <option class="closed">Inactive</option>
                                    </select>
                                    <div class="text-danger" id="status_errors">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Company</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="avatar avatar-xl bg-danger-transparent rounded-circle text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                    <h4 class="mb-1">Confirm Delete</h4>
                    <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btn btn-secondary me-3" data-bs-dismiss="modal">Cancel</a>
                        <a href="companies.html" class="btn btn-primary">Yes, Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/company/0";
            var onDraw = function() {};
            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "company_name",
                },
                {
                    "data": "reg_no",
                },
                {
                    "data": "reg_date",
                },
                {
                    "data": "phone_no",
                },
                {
                    "data": "email_id",
                },
                {
                    "data": null,
                    render: function(data, type, full, meta) {
                        if (full.closed_date == undefined || full.closed_date == null || full.closed_date ==
                            "") {
                            return '-';
                        } else {
                            return full.closed_date;
                        }
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "active") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status == "closed") {
                            var out = `<span class="badge badge-danger bg-danger">Closed</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "active") {
                            var out = `<span class="badge badge-success bg-success">Success</span>`;
                        } else if (full.status == "closed") {
                            var out = `<span class="badge badge-warning bg-warning">Closed</span>`;
                        }
                        return out;
                    }
                }
            ];

            datatableSetup(url, options, onDraw);

            $('#companyForm').validate({
                rules: {
                    company_name: {
                        required: true
                    },
                    reg_date: {
                        required: true
                    },
                    reg_no: {
                        required: true
                    },
                    email_id: {
                        required: true,
                        email: true
                    },
                    mobile: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    pan_no: {
                        required: true
                    },
                    gst_no: {
                        required: true
                    },
                    address: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },

                messages: {
                    company_name: {
                        required: "Company Name Required"
                    },
                    reg_date: {
                        required: "Registration Date Required"
                    },
                    reg_no: {
                        required: "Registration No Required"
                    },
                    email_id: {
                        required: "Email Required",
                        email: "Enter Email in example@example.com format"
                    },
                    mobile: {
                        required: "Mobile No Required",
                        digits: "Enter numbers only",
                        minlength: "Mobile number must be exactly 10 digits",
                        maxlength: "Mobile number must be exactly 10 digits"
                    },
                    pan_no: {
                        required: "PAN Card Required"
                    },
                    gst_no: {
                        required: "GST No Required"
                    },
                    address: {
                        required: "Address Required"
                    },
                    status: {
                        required: "Status Required"
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    var form = $('#companyForm');
                    form.ajaxSubmit({
                        dataType: 'json',
                        beforeSubmit: function() {
                            form.find('button[type="submit"]').html('Please wait...').attr('disabled',true).addClass('btn-secondary');
                        },
                        complete:function(){
                            form.find('button[type="submit"]').html('Submit').attr('disabled',false).removeClass('btn-secondary');
                        },
                        success: function(data) {
                            if (data.statuscode == "TXN") {
                                form[0].reset();
                            } else {
                            }
                        },
                        error: function(errors) {
                           console.log(errors);
                        }
                    });
                }
            });







            $(document).on('change', '.image-sign', function() {
                const file = this.files[0];
                if (!file) {
                    return;
                }
                if (file.size > 4 * 1024 * 1024) {
                    alert('Image size should be below 4 MB.');
                    $(this).val('');
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image.');
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('.frames').html(
                        `
                    <img src="${e.target.result}" class="img-fluid" style="width:100%; height:100%; object-fit:cover;"> `
                        );
                };

                reader.readAsDataURL(file);
            });

            $(document).on('click', '.profile-uploader .btn-secondary', function() {
                $('.image-sign').val('');
                $('.frames').html(`<i class="ti ti-photo"></i>`);
            });


        });
    </script>
@endpush
