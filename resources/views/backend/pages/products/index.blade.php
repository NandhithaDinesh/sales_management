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
            <h1 class="h3 mb-0 text-gray-800">Products</h1>
            <a href="{{ route('admin.products.create') }}"
                class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Add Product</a>

        </div>
        <!-- Content Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">

                    <table id="productTable" class="table table-hover mb-0">
                        <thead class="thead-light-blue">
                            <tr>
                                <th style="width: 180px;" class="font-weight-bold text-dark">Action</th>
                                <th class="font-weight-bold text-dark">Image</th>
                                <th class="font-weight-bold text-dark">Product Name</th>
                                <th class="font-weight-bold text-dark">Unit & Price</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td style="width: 25%;">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            style="display:inline-block; margin-left: 4px;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        <span
                                            class="badge-tiny {{ $product->status == 1 ? 'badge-tiny-active' : 'badge-tiny-inactive' }}">
                                            {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <img src="{{ asset('uploads/products/' . $product->image) }}"
                                            style="object-fit: cover;" alt="{{ $product->name }}" width="50"
                                            height="50">
                                    </td>
                                    <td class="text-secondary">{{ $product->name }}</td>

                                    <td class="text-secondary">{{ $product->unit_price }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
        </div>


    </div>

    <!-- /.container-fluid -->
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#productTable').DataTable({
                    "pageLength": 5,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true
                });
            });
        </script>
    @endpush
@endsection
