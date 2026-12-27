@extends('portal.layouts.app')
@section('title', 'Test Category')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Lab Test Category</h4>
                        <h6>Manage your Test Category</h6>
                    </div>
                </div>

                <div class="page-btn">
                    <a href="#" class="btn btn-primary" onclick="addTestCategories()"><i class="ti ti-circle-plus me-1"></i>Add
                        Add Test Category</a>
                </div>
            </div>


            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Category Name</th>
                                    <th>Category Code</th>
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
            var url = "{{ url('admin/master/fetch') }}/testCategoriesStatement/0";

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
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "1") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status) {
                            var out = `<span class="badge badge-warning bg-warning">Inactive</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded me-2"
                                data-details='${JSON.stringify(full)}'
                                onclick="editDetails(this)">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            <a href="javascript:void(0);"
                            class="p-2 d-flex align-items-center border rounded me-2"
                            onclick="deleteDetails(${full.id},'testCategory')">
                                <i class="ti ti-trash text-danger"></i>
                            </a>
                        </div>`;
                    }
                    
                }
            ];

            datatableSetup(url, options, onDraw);
        });

        function editDetails(element) {
            let data = JSON.parse($(element).attr('data-details'));
            $('#category_id').val(data.id);
            $('#testcategory').val(data.name);
            $('#test_slug').val(data.slug);
            $('#status').val(data.status);
            $('#testCategoryModal').modal('show');
        }
    </script>
@endpush
