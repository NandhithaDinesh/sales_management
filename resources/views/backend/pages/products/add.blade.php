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
        <h1 class="h3 text-gray-800 mb-4">Add Product</h1>

        <div class="card card-custom p-4">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h4 class="section-title">Basic Details</h4>
                {{-- Product Name --}}
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Enter product name"
                        value="{{ old('name') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea id="summernote" name="description">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <h4 class="section-title">Units & Prices</h4>

                <div id="unitRows">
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
                            <button type="button" class="btn btn-success w-100" onclick="addRow()">+</button>
                        </div>
                    </div>
                </div>

                {{-- Image --}}
                <h4 class="section-title">Product Image</h4>
                <div class="row">
                    <div class="col-md-6">
                        <div id="dropArea" class="drag-area">
                            <p>Drag & Drop Image Here</p>
                            <span>or</span>
                            <button type="button" class="btn btn-sm btn-secondary"
                                onclick="document.getElementById('imageInput').click()">Browse</button>
                            <input type="file" id="imageInput" name="image" accept="image/*" hidden>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="previewArea" class="text-center" style="display:none;">
                            <img id="previewImage" src="" alt="Preview" class="img-thumbnail"
                                style="max-height: 200px;">
                        </div>
                    </div>
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                {{-- Submit --}}
                <div class="text-right mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Scripts --}}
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
                    <button type="button" class="btn btn-danger w-100" onclick="this.parentElement.parentElement.remove()">X</button>
                </div>

            </div>`;
                document.getElementById('unitRows').insertAdjacentHTML('beforeend', row);
            }

            $(document).ready(function() {
                $('#summernote').summernote({
                    height: 230,
                    placeholder: "Write product description...",
                    styleWithSpan: false,
                    toolbar: [
                        ['font', ['bold', 'italic', 'underline']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            });

            const dropArea = document.getElementById("dropArea");
            const imageInput = document.getElementById("imageInput");
            const previewArea = document.getElementById("previewArea");
            const previewImage = document.getElementById("previewImage");

            // Highlight drag area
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
                let file = this.files[0];
                showPreview(file);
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
