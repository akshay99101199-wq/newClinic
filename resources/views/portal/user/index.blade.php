@extends('portal.layouts.app')
@section('title', 'Employee')
@section('content')
    <div class="page-wrapper">
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>Employees</h4>
							<h6>Manage your employees</h6>
						</div>
					</div>
					<ul class="table-top-head">
						<li>
							<div class="d-flex me-2 pe-2 border-end">
								<a href="employees-list.html" class="btn-list active bg-primary me-2"><i data-feather="list" class="feather-user text-white"></i></a>
								<a href="employees-grid.html" class="btn-grid me-2"><i data-feather="grid" class="feather-user"></i></a>
							</div>
						</li>
						<li class="me-2">
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>
						</li>
						<li class="me-2">
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="assets/img/icons/excel.svg" alt="img"></a>
						</li>
						<li class="me-2">
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
						</li>
						<li class="me-2">
							<a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
						</li>
					</ul>
					<div class="page-btn">
						<a href="{{ route('pages',['type' => 'addemployee']) }}" class="btn btn-primary"><i class="ti ti-circle-plus me-1"></i>Add Employee</a>
					</div>
				</div>
				<div class="row">
					<div class="col-xl-3 col-md-6">
						<div class="card bg-purple border-0">
							<div class="card-body d-flex align-items-center justify-content-between">
								<div>
									<p class="mb-1 text-white">Total Employee</p>
									<h4 class="text-white">1007</h4>
								</div>
								<div>
									<span class="avatar avatar-lg bg-purple-900"><i class="ti ti-users-group"></i></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6">
						<div class="card bg-teal border-0">
							<div class="card-body d-flex align-items-center justify-content-between">
								<div>
									<p class="mb-1 text-white">Active</p>
									<h4 class="text-white">1007</h4>
								</div>
								<div>
									<span class="avatar avatar-lg bg-teal-900"><i class="ti ti-user-star"></i></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6">
						<div class="card bg-secondary border-0">
							<div class="card-body d-flex align-items-center justify-content-between">
								<div>
									<p class="mb-1 text-white">Inactive</p>
									<h4 class="text-white">1007</h4>
								</div>
								<div>
									<span class="avatar avatar-lg bg-secondary-900"><i class="ti ti-user-exclamation"></i></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 col-md-6">
						<div class="card bg-info border-0">
							<div class="card-body d-flex align-items-center justify-content-between">
								<div>
									<p class="mb-1 text-white">New Joiners</p>
									<h4 class="text-white">67</h4>
								</div>
								<div>
									<span class="avatar avatar-lg bg-info-900"><i class="ti ti-user-check"></i></span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- product list -->
				<div class="card">
					<div class="card-body p-0">
						<div class="table-responsive">
							 <table class="table" id="datatable">
								<thead class="thead-light">
									<tr>
										<th>ID</th>
										<th>Emp. Code</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Role No</th>
                                        <th>Clinic Name</th>
										<th>Address</th>
										<th>Pin Code</th>
										<th>Pan Card</th>
                                        <th>Aadhar Card</th>
                                        <th>Account</th>
                                        <th>Bank</th>
										<th>IFSC</th>
										<th>Status</th>
										<th class="no-sort">Action</th>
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
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/emloyees/0";

            var onDraw = function() {
                var table = $('#datatable').DataTable();
                var data = table.rows().data().toArray();
                var activeCount = data.filter(function(row) {
                    return row.status == 'active';
                }).length;

                var closedCount = data.filter(function(row) {
                    return row.status == 'closed';
                }).length;

                var totalCount = activeCount + closedCount;

                $('#total_user').text(totalCount);
                $('#total_active').text(activeCount);
                $('#total_closed').text(closedCount);
            };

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
                    "data": "name",
                },
                {
                    "data": "mobile",
                },
                {
                    "data": "email",
                },
                {
                    "data": "gender",
                },
                {
                    "data": "rolename",
                },
                {
                    "data": "clinicname",
                },
                {
                    "data": "address",
                },
                {
                    "data": "pincode",
                },

                {
                    "data": "pancard",
                },
                {
                    "data": "aadharcard",
                },
                {
                    "data": "account",
                },
                {
                    "data": "bank",
                },
                {
                    "data": "ifsc",
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "active") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status) {
                            var out = `<span class="badge badge-warning bg-warning">Inactive</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if(full.role_id == 1){
                            return "";
                        }else{
                            return `<div class="action-icon d-inline-flex">
                                <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2" onclick="viewData(${full.id})"><i class="ti ti-eye"></i></a>
                                <a href="javascript:void(0);"
                                    class="p-2 d-flex align-items-center border rounded me-2"
                                    onclick="editData(${full.id})">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
                                </div>`;
                        }
                    }
                }

            ];

            datatableSetup(url, options, onDraw);
        });
    </script>
@endpush
