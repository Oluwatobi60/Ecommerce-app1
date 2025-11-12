<div class="container-fluid px-4 py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold">Add New Product</h2>
            <p class="text-muted mb-0">Fill in the details to add a new product to your inventory</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Success Message -->
            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Add Product Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i>Product Information</h5>
                </div>
                <div class="card-body p-4">
                    <form wire:submit.prevent="saveProduct">
                        <div class="row g-4">
                            <!-- Product Title -->
                            <div class="col-12">
                                <label for="productTitle" class="form-label fw-semibold">
                                    Product Title <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    wire:model="title" 
                                    id="productTitle"
                                    class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                    placeholder="Enter product title"
                                    required
                                >
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product Description -->
                            <div class="col-12">
                                <label for="productDescription" class="form-label fw-semibold">
                                    Description <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    wire:model="description" 
                                    id="productDescription"
                                    class="form-control @error('description') is-invalid @enderror" 
                                    rows="5"
                                    placeholder="Enter product description"
                                    required
                                ></textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Provide a detailed description of the product</small>
                            </div>

                            <!-- Price and Category Row -->
                            <div class="col-md-6">
                                <label for="productPrice" class="form-label fw-semibold">
                                    Price (USD) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                    <input 
                                        type="number" 
                                        wire:model="price" 
                                        id="productPrice"
                                        class="form-control @error('price') is-invalid @enderror" 
                                        placeholder="0.00"
                                        step="0.01"
                                        min="0"
                                        required
                                    >
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="productCategory" class="form-label fw-semibold">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select 
                                    wire:model="category_id" 
                                    id="productCategory"
                                    class="form-select form-select-lg @error('category_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product Image -->
                            <div class="col-12">
                                <label for="productImage" class="form-label fw-semibold">
                                    Product Image <span class="text-danger">*</span>
                                </label>
                                <div class="border border-2 border-dashed rounded p-4 text-center bg-light">
                                    <input 
                                        type="file" 
                                        wire:model="image" 
                                        id="productImage"
                                        class="form-control @error('image') is-invalid @enderror"
                                        accept="image/*"
                                        required
                                    >
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-3">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                        <p class="text-muted mb-0 small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Supported formats: JPG, PNG, GIF (Max 2MB)
                                        </p>
                                    </div>
                                    
                                    @if ($image)
                                        <div class="mt-3">
                                            <div class="alert alert-info d-inline-flex align-items-center">
                                                <i class="fas fa-image me-2"></i>
                                                Image selected: <strong class="ms-1">{{ $image->getClientOriginalName() }}</strong>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-outline-secondary btn-lg px-4">
                                        <i class="fas fa-redo me-2"></i>Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-plus-circle me-2"></i>Add Product
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Helper Info Card -->
            <div class="card border-0 shadow-sm mt-4 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Tips for Adding Products</h6>
                    <ul class="mb-0 small">
                        <li>Use clear and descriptive product titles</li>
                        <li>Provide detailed descriptions to help customers make informed decisions</li>
                        <li>Set competitive prices based on market research</li>
                        <li>Upload high-quality images for better presentation</li>
                        <li>Select the most appropriate category for easy browsing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

   
</div>