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
        <h1 class="h3 text-gray-800 mb-4">Edit Product</h1>

        <div class="card card-custom p-4">

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Basic Details -->
                <h4 class="section-title">Basic Details</h4>

                {{-- Product Name --}}
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $product->name) }}"
                        placeholder="Enter product name">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea id="summernote" name="description">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Units & Prices -->
                <h4 class="section-title">Units & Prices</h4>

                <div id="unitRows">
                    @php
                        $existingUnits = explode(',', $product->unit);
                        $existingPrices = explode(',', $product->price);
                    @endphp

                    @foreach ($existingUnits as $i => $u)
                        <div class="row align-items-center mb-2">

                            <div class="col-md-5">
                                <label class="form-label">Unit</label>
                                <select name="units[]" class="form-control">
                                    <option value="">Select Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}" {{ $unit->id == $u ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" name="prices[]"
                                    value="{{ $existingPrices[$i] ?? '' }}" placeholder="Price">
                            </div>

                            <div class="col-md-2 mt-4">
                                <button type="button" class="btn btn-danger w-100"
                                    onclick="this.parentElement.parentElement.remove()">X</button>
                            </div>

                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-success btn-sm mb-3 mt-3" onclick="addRow()">Add More</button>

                <!-- Product Image -->
                <h4 class="section-title">Product Image</h4>
                <p><strong>Current Image:</strong></p>
                <div class="row">

                    <div class="col-md-12">
                        <img src="{{ asset('uploads/products/' . $product->image) }}" width="120"
                            class="img-thumbnail mb-3">
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div id="dropArea" class="drag-area">
                            <p>Drag & Drop New Image Here</p>
                            <span>or</span>
                            <button type="button" class="btn btn-sm btn-secondary"
                                onclick="document.getElementById('imageInput').click()">Browse</button>

                            <input type="file" id="imageInput" name="image" accept="image/*" hidden>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="previewArea" class="text-center" style="display:none;">
                            <img id="previewImage" src="" alt="Preview" class="img-thumbnail"
                                style="max-height:200px;">
                        </div>
                    </div>
                </div>

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                {{-- Status --}}
                <div class="mt-4">
                    <label class="form-label">Status</label>
                    <select class="form-control" name="status">
                        <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="text-right mt-4">
                    <button type="submit" class="btn btn-primary btn-sm px-4">Update Product</button>
                </div>

            </form>

        </div>
    </div>


    @push('scripts')
        <script>
            function addRow() {
                let row = `
        <div class="row align-items-center mb-2">
            <div class="col-md-5">
                <label class="form-label">Unit</label>
                <select name="units[]" class="form-control">
                    <option value="">Select Unit</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label">Price</label>
                <input type="number" class="form-control" name="prices[]" placeholder="Price">
            </div>

            <div class="col-md-2 mt-4">
                <button type="button" class="btn btn-danger w-100"
                    onclick="this.parentElement.parentElement.remove()">X</button>
            </div>
        </div>
        `;
                document.getElementById('unitRows').insertAdjacentHTML('beforeend', row);
            }

            // Summernote Config
            $('#summernote').summernote({
                height: 230,
                placeholder: "Write product description...",
                toolbar: [
                    ['font', ['bold', 'italic', 'underline']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });

            // Drag & Drop Image Preview
            const dropArea = document.getElementById("dropArea");
            const imageInput = document.getElementById("imageInput");
            const previewArea = document.getElementById("previewArea");
            const previewImage = document.getElementById("previewImage");

            dropArea.addEventListener("dragover", function(e) {
                e.preventDefault();
                dropArea.classList.add("drag-over");
            });

            dropArea.addEventListener("dragleave", function() {
                dropArea.classList.remove("drag-over");
            });

            dropArea.addEventListener("drop", function(e) {
                e.preventDefault();
                dropArea.classList.remove("drag-over");

                let file = e.dataTransfer.files[0];
                imageInput.files = e.dataTransfer.files;
                showPreview(file);
            });

            imageInput.addEventListener("change", function() {
                showPreview(this.files[0]);
            });

            function showPreview(file) {
                if (!file) return;

                let reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewArea.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        </script>
    @endpush
@endsection
