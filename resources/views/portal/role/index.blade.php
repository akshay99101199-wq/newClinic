@extends('portal.layouts.app')
@section('title', 'Roles')
@section('content')
    <div class="page-wrapper">
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>Role</h4>
							<h6>Manage your Role</h6>
						</div>
					</div>

					<div class="page-btn">
						<a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_company"><i class="ti ti-circle-plus me-1"></i>Add Role</a>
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
										<p class="fs-12 fw-medium mb-1 text-truncate">Total Roles</p>
										<h4>950</h4>
									</div>
								</div>
								<div id="total-chart"></div>
							</div>
						</div>
					</div>
					<!-- /Total Companies -->

					<!-- Total Companies -->
					<div class="col-lg-3 col-md-6 d-flex">
						<div class="card flex-fill">
							<div class="card-body d-flex align-items-center justify-content-between">
								<div class="d-flex align-items-center overflow-hidden">
									<span class="avatar avatar-lg bg-success flex-shrink-0">
										<i class="ti ti-building fs-16"></i>
									</span>
									<div class="ms-2 overflow-hidden">
										<p class="fs-12 fw-medium mb-1 text-truncate">Active Roles</p>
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
										<p class="fs-12 fw-medium mb-1 text-truncate">Inactive Roles</p>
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
										<p class="fs-12 fw-medium mb-1 text-truncate">Roles</p>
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
										<th>Roles</th>
                                        <th>Type</th>
										<th></th>
									</tr>
								</thead>
                                 <tbody>
                            </tbody>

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
						<button type="button" class="btn-close custom-btn-close p-0" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x"></i>
						</button>
					</div>
					<form action="https://dreamspos.dreamstechnologies.com/retail-pos/html/companies.html">
						<div class="modal-body pb-0">
							<div class="row">
								<div class="col-md-12">
									<div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
										<div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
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
													<input type="file" class="form-control image-sign" multiple="">
												</div>
												<a href="javascript:void(0);" class="btn btn-secondary btn-sm">Cancel</a>
											</div>

										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">Name <span class="text-danger"> *</span></label>
										<input type="text" class="form-control">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">Email Address</label>
										<input type="email" class="form-control">
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">Account URL</label>
										<input type="text" class="form-control">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">Phone Number <span class="text-danger"> *</span></label>
										<input type="text" class="form-control">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">Website</label>
										<input type="text" class="form-control">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3 ">
										<label class="form-label">Password <span class="text-danger"> *</span></label>
										<div class="pass-group">
											<input type="password" class="pass-input form-control">
											<span class="ti toggle-password ti-eye-off"></span>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3 ">
										<label class="form-label">Confirm Password <span class="text-danger"> *</span></label>
										<div class="pass-group">
											<input type="password" class="pass-inputs form-control">
											<span class="ti toggle-passwords ti-eye-off"></span>
										</div>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">Address</label>
										<input type="text" class="form-control">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3 ">
										<label class="form-label">Plan Name <span class="text-danger"> *</span></label>
										<select class="select">
											<option>Select</option>
											<option>Advanced</option>
											<option>Basic</option>
											<option>Enterprise</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3 ">
										<label class="form-label">Plan Type <span class="text-danger"> *</span></label>
										<select class="select">
											<option>Select</option>
											<option>Monthly</option>
											<option>Yearly</option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="mb-3 ">
										<label class="form-label">Currency <span class="text-danger"> *</span></label>
										<select class="select">
											<option>Select</option>
											<option>USD</option>
											<option>Euro</option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="mb-3 ">
										<label class="form-label">Language <span class="text-danger"> *</span></label>
										<select class="select">
											<option>Select</option>
											<option>English</option>
											<option>Arabic</option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="mb-3 ">
										<label class="form-label">Status</label>
										<select class="select">
											<option>Select</option>
											<option>Active</option>
											<option>Inactive</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Add Company</button>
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
        var url = "{{ url('admin/master/fetch') }}/roles/0";

        var onDraw = function() {};

        var options = [{
                        "data": null,
                        render: function(data, type, full, meta) {
                            return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                        }
                    },
			{
                "data": "name",
            },
            {
                "data": "slug",
            },
			{
                "data": null,
                render: function(data, type, full, meta) {
                    if (full.slug) {
                        var out = `<span class="badge badge-success bg-success">Success</span>`;
                    } else if (full.slug) {
                        var out = `<span class="badge badge-warning bg-warning">Closed</span>`;
                    }
                    return out;
                }
            },
            {{--  {
                "data": null,
                render: function(data, type, full, meta) {
                    if (full.slug) {
                        var out = `<span class="badge badge-success bg-success">Success</span>`;
                    } else if (full.slug) {
                        var out = `<span class="badge badge-warning bg-warning">Closed</span>`;
                    }
                    return out;
                }
            }  --}}
        ];

        datatableSetup(url, options, onDraw);
    });
    </script>
@endpush

