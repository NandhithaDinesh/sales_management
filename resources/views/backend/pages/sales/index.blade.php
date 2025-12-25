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
            <h1 class="h3 mb-0 text-gray-800">Sales</h1>
            <a href="{{ route('admin.sales.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Add Sale</a>

        </div>
        <!-- Content Row -->
        <div class="row">
            <div class="col-md-12">

                <table id="unitTable" class="table table-hover  mb-0">
                    <thead class="thead-light-blue">
                        <tr>
                            <th style="width: 180px;" class="font-weight-bold text-dark">Action</th>
                            <th class="font-weight-bold text-dark">Invoice No</th>
                            <th class="font-weight-bold text-dark">Customer Name</th>
                            <th class="font-weight-bold text-dark">Date</th>
                            <th class="font-weight-bold text-dark">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td>
                                    <!-- View button -->
                                    <button class="btn btn-sm btn-outline-primary viewSaleBtn"
                                        data-id="{{ $sale->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <!-- Delete button -->
                                    {{-- <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this sale?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form> --}}
                                </td>

                                <td>{{ $sale->invoice_no }}</td>
                                <td>{{ $sale->customer_name }}</td>
                                <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                                <td>{{ $sale->total_amount }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="viewSaleModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Invoice Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <!-- Invoice Info -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Invoice No:</strong>
                                <div id="view_invoice_no"></div>
                            </div>
                            <div class="col-md-4">
                                <strong>Customer:</strong>
                                <div id="view_customer"></div>
                            </div>
                            <div class="col-md-4">
                                <strong>Date:</strong>
                                <div id="view_date"></div>
                            </div>
                        </div>

                        <hr>

                        <!-- Items Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>Unit</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="saleItemsBody"></tbody>
                            </table>
                        </div>

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-4">
                                <div class="border rounded p-3 bg-light">
                                    <p><strong>Total Qty:</strong> <span id="view_total_qty"></span></p>
                                    <p><strong>Total Amount:</strong> ₹ <span id="view_total_amount"></span></p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- /.container-fluid -->
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#unitTable').DataTable({
                    "pageLength": 5,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true
                });
            });
            $(document).on('click', '.viewSaleBtn', function() {

                let id = $(this).data('id');

                $.get("{{ url('admin/sales') }}/" + id, function(response) {

                    $('#view_invoice_no').text(response.sale.invoice_no);
                    $('#view_customer').text(response.sale.customer_name);
                    $('#view_date').text(response.sale.sale_date);

                    $('#view_total_qty').text(response.sale.quantity);
                    $('#view_total_amount').text(response.sale.total_amount);

                    let rows = '';
                    response.items.forEach((item, index) => {
                        rows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.product?.name ?? ''}</td>
                    <td>${item.unit?.name ?? ''}</td>
                    <td>${item.price}</td>
                    <td>${item.quantity}</td>
                    <td>${item.total}</td>
                </tr>
            `;
                    });

                    $('#saleItemsBody').html(rows);

                    $('#viewSaleModal').modal('show');
                });

            });
        </script>
    @endpush
@endsection
