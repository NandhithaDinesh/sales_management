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
            <h1 class="h3 mb-0 text-gray-800">User</h1>
            <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addUserModal">
                + Add User
            </button>
        </div>

        <!-- Content Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="userTable" class="table table-hover  mb-0">
                        <thead class="thead-light-blue">
                            <tr>
                                <th style="width: 180px;" class="font-weight-bold text-dark">Action</th>
                                <th class="font-weight-bold text-dark">Name</th>
                                <th class="font-weight-bold text-dark">Mobile</th>
                                <th class="font-weight-bold text-dark">Email</th>
                                <th class="font-weight-bold text-dark">Address</th>


                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td style="width: 25%;">
                                        <button class="btn btn-sm btn-outline-primary editBtn" data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                            data-mobile="{{ $user->mobile }}" data-role="{{ $user->role }}"
                                            data-country="{{ $user->country }}" data-state="{{ $user->state }}"
                                            data-city="{{ $user->city }}" data-address="{{ $user->address }}"
                                            data-pincode="{{ $user->pincode }}" data-status="{{ $user->status }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        <span
                                            class="badge-tiny {{ $user->status == 1 ? 'badge-tiny-active' : 'badge-tiny-inactive' }}">
                                            {{ $user->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <td class="text-secondary">{{ $user->name }}</td>
                                    <td class="text-secondary">{{ $user->mobile }}</td>
                                    <td class="text-secondary">{{ $user->email }}</td>
                                    <td class="text-secondary">
                                        {{ $user->address }},{{ $user->country_name }},{{ $user->state_name }},{{ $user->city_name }},{{ $user->pincode }}
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- Add Unit Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addUserLabel">Add User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_type" value="add">
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Role</label>
                                    <select name="role" id="role" class="form-control">
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $c)
                                            <option value="{{ $c->id }}">
                                                {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Mobile No.</label>
                                    <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}">
                                    @error('mobile')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Country</label><br>
                                    <select name="country" id="country" class="form-control select2">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $c)
                                            <option value="{{ $c->id }}">
                                                {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>State</label><br>
                                    <select name="state" id="state" class="form-control select2">
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>City</label><br>
                                    <select name="city" id="city" class="form-control select2">
                                        <option value="">Select City</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Address</label>
                                    <input type="text" name="address" class="form-control"
                                        value="{{ old('address') }}">
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" class="form-control"
                                        value="{{ old('pincode') }}">
                                    @error('pincode')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control"
                                        value="{{ old('password') }}">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save User</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <form id="editUserForm" method="POST" action="">
                    @csrf

                    @method('PUT')
                    <input type="hidden" name="form_type" value="edit">
                    <input type="hidden" name="user_id" id="edit_user_id" value="{{ old('user_id') }}">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        {{-- Row 1 --}}
                        <div class="row">
                            <div class="col-md-6">
                                <label>Name</label>
                                <input type="text" name="name" id="edit_name" class="form-control">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Role</label>
                                <select name="role" id="edit_role" class="form-control">
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Row 2 --}}
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Mobile</label>
                                <input type="text" name="mobile" id="edit_mobile" class="form-control">
                            </div>
                        </div>

                        {{-- Row 3 --}}
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Country</label>
                                <select name="country" id="edit_country" class="form-control select2">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>State</label>
                                <select name="state" id="edit_state" class="form-control select2"></select>
                            </div>

                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>City</label>
                                <select name="city" id="edit_city" class="form-control select2"></select>
                            </div>
                            <div class="col-md-6">
                                <label>Address</label>
                                <input type="text" name="address" id="edit_address" class="form-control">
                            </div>
                        </div>
                        {{-- Row 4 --}}
                        <div class="row mt-2">

                            <div class="col-md-6">
                                <label>Pincode</label>
                                <input type="text" name="pincode" id="edit_pincode" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Status</label>
                                <select name="status" id="edit_status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Update User</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>



    @push('scripts')
        <script>
            $(document).ready(function() {

                let formType = "{{ old('form_type') }}";

                if (formType === 'add') {
                    $('#addUserModal').modal('show');
                }

                if (formType === 'edit') {
                    $('#editUserModal').modal('show');
                }

            });
            $(document).ready(function() {
                $('#userTable').DataTable({
                    "pageLength": 5,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true
                });
            });

            $(document).ready(function() {

                // Enable Select2 inside modal
                $('.select2').select2({
                    dropdownParent: $('#addUserModal')
                });

                var statesUrl = "{{ route('admin.getStates', ['country' => ':id']) }}";
                var citiesUrl = "{{ route('admin.getCities', ['state' => ':id']) }}";
                // Country → State
                $('#country').on('change', function() {
                    let countryID = $(this).val();
                    $('#state').html('<option value="">Select State</option>');
                    $('#city').html('<option value="">Select City</option>');

                    if (!countryID) return;

                    $.get(statesUrl.replace(':id', countryID), function(data) {
                        $.each(data, function(_, state) {
                            $('#state').append(
                                `<option value="${state.id}">${state.name}</option>`);
                        });
                    });
                });

                // State → City
                $('#state').on('change', function() {
                    let stateID = $(this).val();
                    $('#city').html('<option value="">Select City</option>');

                    if (!stateID) return;

                    $.get(citiesUrl.replace(':id', stateID), function(data) {
                        $.each(data, function(_, city) {
                            $('#city').append(
                                `<option value="${city.id}">${city.name}</option>`);
                        });
                    });
                });

            });

            $(document).ready(function() {

                let statesUrl = "{{ route('admin.getStates', ['country' => ':id']) }}";
                let citiesUrl = "{{ route('admin.getCities', ['state' => ':id']) }}";

                $('#userTable').DataTable();

                // OPEN EDIT MODAL
                $(document).on('click', '.editBtn', function() {

                    let id = $(this).data('id');
                    let country = $(this).data('country');
                    let state = $(this).data('state');
                    let city = $(this).data('city');

                    $('#edit_user_id').val(id);

                    $('#edit_name').val($(this).data('name'));
                    $('#edit_email').val($(this).data('email'));
                    $('#edit_mobile').val($(this).data('mobile'));
                    $('#edit_role').val($(this).data('role'));
                    $('#edit_address').val($(this).data('address'));
                    $('#edit_pincode').val($(this).data('pincode'));
                    $('#edit_status').val($(this).data('status'));

                    $('#editUserForm').attr('action', '/admin/users/' + id);

                    $('#editUserModal').modal('show');

                    setTimeout(function() {

                        $('#edit_country, #edit_state, #edit_city').select2({
                            dropdownParent: $('#editUserModal'),
                            width: '100%'
                        });

                        $('#edit_country').val(null).trigger('change');
                        $('#edit_state').html('<option value="">Select State</option>');
                        $('#edit_city').html('<option value="">Select City</option>');

                        if (country) {
                            $('#edit_country').val(country).trigger('change.select2');

                            $.get(statesUrl.replace(':id', country), function(states) {

                                $('#edit_state').html('<option value="">Select State</option>');

                                $.each(states, function(_, s) {
                                    $('#edit_state').append(
                                        `<option value="${s.id}">${s.name}</option>`
                                    );
                                });

                                $('#edit_state').val(state).trigger('change.select2');

                                if (state) {
                                    $.get(citiesUrl.replace(':id', state), function(cities) {

                                        $('#edit_city').html(
                                            '<option value="">Select City</option>');

                                        $.each(cities, function(_, c) {
                                            $('#edit_city').append(
                                                `<option value="${c.id}">${c.name}</option>`
                                            );
                                        });

                                        $('#edit_city').val(city).trigger(
                                            'change.select2');
                                    });
                                }
                            });
                        }

                    }, 200);
                });

            });
        </script>
    @endpush
@endsection
