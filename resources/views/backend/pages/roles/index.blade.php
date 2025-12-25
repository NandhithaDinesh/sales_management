@extends('backend.layouts.master')
@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">
        @if (session('success'))
            <div id="toast" class="toast-message success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div id="toast" class="toast-message error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Role</h1>
            <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addRoleModal">
                + Add Role
            </button>
        </div>

        <!-- Content Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="roleTable" class="table table-hover  mb-0">
                        <thead class="thead-light-blue">
                            <tr>
                                <th style="width: 180px;" class="font-weight-bold text-dark">Action</th>
                                <th class="font-weight-bold text-dark">Role</th>

                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td style="width: 25%;">
                                        <button class="btn btn-sm btn-outline-primary editBtn" data-id="{{ $role->id }}"
                                            data-name="{{ $role->name }}" data-status="{{ $role->status }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this role?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        <span
                                            class="badge-tiny {{ $role->status == 1 ? 'badge-tiny-active' : 'badge-tiny-inactive' }}">
                                            {{ $role->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <td class="text-secondary">{{ $role->name }}</td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- Add Unit Modal -->
    <div class="modal fade" id="addRoleModal" tabindex="-1" role="dialog" aria-labelledby="addRoleLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addRoleLabel">Add Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Role Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Role name">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Role</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <form id="editRoleForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Role</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Role Name</label>
                            <input type="text" class="form-control" name="name" id="editRoleName">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status" id="editRoleStatus">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- /.container-fluid -->
    @push('scripts')
        <script>
            @if ($errors->any())
                $(document).ready(function() {
                    $('#addRoleModal').modal('show');
                });
            @endif

            $(document).ready(function() {
                $('#roleTable').DataTable({
                    "pageLength": 5,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true
                });
            });
            $(document).ready(function() {

                $('#roleTable').DataTable();
                $('.editBtn').on('click', function() {

                    let id = $(this).data('id');
                    let name = $(this).data('name');

                    let status = $(this).data('status');

                    $('#editRoleName').val(name);

                    $('#editRoleStatus').val(status);
                    $('#editRoleForm').attr('action', '/admin/roles/' + id);
                    $('#editRoleModal').modal('show');
                });

            });
        </script>
    @endpush
@endsection
