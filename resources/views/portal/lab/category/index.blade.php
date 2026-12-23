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
                                    <th>Description</th>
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
                    "data": "slug",
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        if(full.id == 1 && full.id == 2){
                            return "";
                        }else{
                            return `<div class="action-icon d-inline-flex">
                                <a href="javascript:void(0);"
                                    class="p-2 d-flex align-items-center border rounded me-2"
                                    onclick="editRole(${full.id})">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                </div>`;
                        }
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

            $('#roleForm').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                let role_id = $('#role_id').val();
                formData.append("actionType","roleInsert");

                $.ajax({
                    url: "{{ route('roleindex') }}",
                    type: "post",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $('#submit-btn').html(
                                '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'
                            )
                            .attr('disabled', true);
                    },
                    success: function(res) {
                        $('#submit-btn').html('<i class="ri-save-line me-1"></i>Save Role')
                            .attr('disabled',
                                false);
                        if (res.statuscode == "0x200" || res.status == "Success") {
                            $('#roleForm')[0].reset();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message,
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#roleModal').modal('hide');
                                $('#datatable').dataTable().api().ajax.reload();
                            });

                        } else {
                            $(res.errors, function(field, error) {
                                let input = $('[name="' + field + '"]');
                                input.addClass('.is-invalid');

                                if (input.next('.validation-errors').length === 0) {
                                    input.after(
                                        '<p class="text-danger validation-errors">' +
                                        error[0] + '</p>');
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Technical Error",
                            text: xhr.responseJSON?.message ||
                                "Unable to process your request. Please try again later.",
                            icon: "error"
                        });
                    }
                });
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

        function editRole(id) {
            let actionType = 'editRole';

            $.ajax({
                url: "{{ route('roleindex') }}",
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
                        let data = res.data;

                        if (data) {
                            $('#role_id').val(data.id);
                            $('#role').val(data.name);
                            $('#slug').val(data.slug);
                            $('#submit-btn').html('<i class="ri-save-line me-1"></i>Update Role');
                            $('#roleModal').modal('show');
                            $('#modal-title').text('Update Role');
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
    </script>
@endpush
