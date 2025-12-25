@extends('backend.layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800">Create Sales Invoice</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('admin.sales.store') }}" method="POST">
                    @csrf

                    {{-- Customer Info --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="font-weight-bold">Sales Date</label>
                            <input type="date" name="sales_date" class="form-control" required>
                        </div>
                    </div>

                    <hr>

                    <h5 class="text-primary mb-3">Sale Items</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="salesTable">
                            <thead class="bg-light">
                                <tr>
                                    <th width="22%">Product</th>
                                    <th width="18%">Unit</th>
                                    <th width="12%">Price</th>
                                    <th width="12%">Qty</th>
                                    <th width="15%">Total</th>
                                    <th width="8%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select name="product_id[]" class="form-control productSelect" required>
                                            <option value="">Select Product</option>
                                            @foreach ($products as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <select name="unit_id[]" class="form-control unitSelect" required></select>
                                    </td>

                                    <td>
                                        <input type="number" name="price[]" class="form-control priceInput" readonly>
                                    </td>

                                    <td>
                                        <input type="number" name="quantity[]" class="form-control qtyInput"
                                            value="1">
                                    </td>

                                    <td>
                                        <input type="number" name="total[]" class="form-control totalInput" readonly>
                                    </td>

                                    <td class="text-center">
                                        <button type="button" class="btn btn-success btn-sm" onclick="addRow()">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="row justify-content-end">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Total Quantity</label>
                                <input type="number" id="total_quantity" name="total_quantity"
                                    class="form-control bg-light" readonly>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Total Amount</label>
                                <input type="number" id="total_amount" name="total_amount" class="form-control bg-light"
                                    readonly>
                            </div>
                        </div>
                    </div>

                    <div class="text-right mt-4">
                        <button class="btn btn-primary px-4">
                            <i class="fas fa-save"></i> Save Invoice
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        const getUnitsUrl = "{{ route('admin.sales.getUnits', ':id') }}";

        // Add row
        function addRow() {
            let row = `
        <tr>
            <td>
                <select name="product_id[]" class="form-control productSelect" required>
                    <option value="">Select Product</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
            </td>

            <td>
                <select name="unit_id[]" class="form-control unitSelect" required></select>
            </td>

            <td>
                <input type="number" name="price[]" class="form-control priceInput" readonly>
            </td>

            <td>
                <input type="number" name="quantity[]" class="form-control qtyInput" value="1">
            </td>

            <td>
                <input type="number" name="total[]" class="form-control totalInput" readonly>
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

            $('#salesTable tbody').append(row);
        }


        // Remove row
        function removeRow(btn) {
            $(btn).closest('tr').remove();
            updateTotals();
        }


        // Load units when product selected
        $(document).on('change', '.productSelect', function() {
            let row = $(this).closest('tr');
            let productId = $(this).val();
            let url = getUnitsUrl.replace(':id', productId);

            $.get(url, function(data) {
                let unitSelect = row.find('.unitSelect');
                unitSelect.empty().append('<option value="">Select Unit</option>');

                data.forEach(item => {
                    unitSelect.append(`
                <option value="${item.unit_id}" data-price="${item.price}">
                    ${item.unit_name}
                </option>
            `);
                });
            });
        });


        // Set price when unit changes
        $(document).on('change', '.unitSelect', function() {
            let row = $(this).closest('tr');
            let price = $(this).find(':selected').data('price') || 0;
            row.find('.priceInput').val(price);
            updateTotals();
        });


        // Quantity change
        $(document).on('input', '.qtyInput', function() {
            updateTotals();
        });


        // Calculate totals
        function updateTotals() {
            let totalQty = 0;
            let totalAmount = 0;

            $('#salesTable tbody tr').each(function() {
                let qty = Number($(this).find('.qtyInput').val());
                let price = Number($(this).find('.priceInput').val());
                let rowTotal = qty * price;

                $(this).find('.totalInput').val(rowTotal);

                totalQty += qty;
                totalAmount += rowTotal;
            });

            $('#total_quantity').val(totalQty);
            $('#total_amount').val(totalAmount);
        }
    </script>
@endpush
