@extends('backend.layouts.master')

@section('content')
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
        <h1 class="h3 text-gray-800 mb-4">Profile</h1>

        <div class="card card-custom p-4">



            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- Left: Profile Image -->
                    <div class="col-md-3 text-center">
                        <img src="{{ $user->image ? asset('uploads/profile/' . $user->image) : asset('default-avatar.png') }}"
                            width="150" height="150" class="rounded-circle mb-3">

                        <input type="file" name="image" class="form-control mt-2">
                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Right: Profile Info -->
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $user->name) }}">
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" readonly
                                        value="{{ old('email', $user->email) }}">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Mobile No.</label>
                                    <input type="text" name="mobile" class="form-control"
                                        value="{{ old('mobile', $user->mobile) }}">
                                    @error('mobile')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Country</label>
                                    <select name="country" id="country" class="form-control select2">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $c)
                                            <option value="{{ $c->id }}"
                                                {{ $c->id == $user->country ? 'selected' : '' }}>
                                                {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>State</label>
                                    <select name="state" id="state" class="form-control select2">
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>City</label>
                                    <select name="city" id="city" class="form-control select2">
                                        <option value="">Select City</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Address</label>
                                    <input type="text" name="address" class="form-control"
                                        value="{{ old('address', $user->address) }}">
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" class="form-control"
                                        value="{{ old('pincode', $user->pincode) }}">
                                    @error('pincode')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h5>Change Password (Optional)</h5>

                        <div class="form-group mb-3">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">Update Profile</button>
                        </div>

                    </div>
                </div>

            </form>

        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                var statesUrl = "{{ route('admin.getStates', ['country' => ':id']) }}";
                var citiesUrl = "{{ route('admin.getCities', ['state' => ':id']) }}";
                $('.select2').select2();

                // Fetch States
                $('#country').on('change', function() {
                    let countryID = $(this).val();

                    let url = statesUrl.replace(':id', countryID);
                    console.log(url);
                    $.get(url, function(data) {
                        $('#state').empty().append('<option value="">Select State</option>');
                        $('#city').empty().append('<option value="">Select City</option>');

                        $.each(data, function(key, state) {
                            $('#state').append(
                                `<option value="${state.id}">${state.name}</option>`
                            );
                        });
                    });
                });

                // Fetch Cities
                $('#state').on('change', function() {
                    let stateID = $(this).val();

                    let url = citiesUrl.replace(':id', stateID);

                    $.get(url, function(data) {
                        $('#city').empty().append('<option value="">Select City</option>');

                        $.each(data, function(key, city) {
                            $('#city').append(
                                `<option value="${city.id}">${city.name}</option>`
                            );
                        });
                    });
                });

                // Prefill: load states + cities automatically
                let oldCountry = "{{ $user->country }}";
                let oldState = "{{ $user->state }}";
                let oldCity = "{{ $user->city }}";

                if (oldCountry) {
                    let stateLoadUrl = statesUrl.replace(':id', oldCountry);

                    $.get(stateLoadUrl, function(data) {
                        $('#state').empty().append('<option value="">Select State</option>');

                        $.each(data, function(key, state) {
                            let selected = (state.id == oldState) ? 'selected' : '';
                            $('#state').append(
                                `<option value="${state.id}" ${selected}>${state.name}</option>`
                            );
                        });

                        // load cities after states fill
                        if (oldState) {
                            let cityLoadUrl = citiesUrl.replace(':id', oldState);

                            $.get(cityLoadUrl, function(data) {
                                $('#city').empty().append('<option value="">Select City</option>');

                                $.each(data, function(key, city) {
                                    let selected = (city.id == oldCity) ? 'selected' : '';
                                    $('#city').append(
                                        `<option value="${city.id}" ${selected}>${city.name}</option>`
                                    );
                                });
                            });
                        }

                    });
                }

            });
        </script>
    @endpush
@endsection
