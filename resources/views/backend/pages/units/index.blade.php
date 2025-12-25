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
            <h1 class="h3 mb-0 text-gray-800">Unit</h1>
            <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addUnitModal">
                + Add Unit
            </button>
        </div>

        <!-- Content Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="unitTable" class="table table-hover  mb-0">
                        <thead class="thead-light-blue">
                            <tr>
                                <th style="width: 180px;" class="font-weight-bold text-dark">Action</th>
                                <th class="font-weight-bold text-dark">Unit</th>
                                <th class="font-weight-bold text-dark">Short Code</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($units as $unit)
                                <tr>
                                    <td style="width: 25%;">
                                        <button class="btn btn-sm btn-outline-primary editBtn" data-id="{{ $unit->id }}"
                                            data-name="{{ $unit->name }}" data-short="{{ $unit->short_code }}"
                                            data-status="{{ $unit->status }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <form action="{{ route('admin.units.destroy', $unit->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this unit?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        <span
                                            class="badge-tiny {{ $unit->status == 1 ? 'badge-tiny-active' : 'badge-tiny-inactive' }}">
                                            {{ $unit->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <td class="text-secondary">{{ $unit->name }}</td>
                                    <td class="text-secondary">{{ $unit->short_code }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- Add Unit Modal -->
    <div class="modal fade" id="addUnitModal" tabindex="-1" role="dialog" aria-labelledby="addUnitLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addUnitLabel">Add Unit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('admin.units.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Unit Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Unit name">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Short Code</label>
                            <input type="text" class="form-control" name="short_code" placeholder="Short Code">
                            @error('short_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Unit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Edit Unit Modal -->
    <div class="modal fade" id="editUnitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <form id="editUnitForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Unit</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="form-group">
                            <label>Unit Name</label>
                            <input type="text" class="form-control" name="name" id="editUnitName">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Short Code</label>
                            <input type="text" class="form-control" name="short_code" id="editUnitShort">
                            @error('short_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status" id="editUnitStatus">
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
                    $('#addUnitModal').modal('show');
                });
            @endif

            $(document).ready(function() {
                $('#unitTable').DataTable({
                    "pageLength": 5,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true
                });
            });
            $(document).ready(function() {

                $('#unitTable').DataTable();
                $('.editBtn').on('click', function() {

                    let id = $(this).data('id');
                    let name = $(this).data('name');
                    let short = $(this).data('short');
                    let status = $(this).data('status');
                    console.log(status);
                    $('#editUnitName').val(name);
                    $('#editUnitShort').val(short);
                    $('#editUnitStatus').val(status);
                    $('#editUnitForm').attr('action', '/admin/units/' + id);
                    $('#editUnitModal').modal('show');
                });

            });
        </script>
    @endpush
@endsection
