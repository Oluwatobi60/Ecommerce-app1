<div class="container-fluid px-4 py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold">Manage Categories</h2>
            <p class="text-muted mb-0">Add and manage product categories</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Add Category Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Category</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="saveCategory">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label fw-semibold">Category Name</label>
                            <input 
                                type="text" 
                                wire:model="name" 
                                id="categoryName"
                                class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                placeholder="Enter category name"
                                required
                            />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-save me-2"></i>Add Category
                        </button>
                    </form>

                    <!-- Success Message -->
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-list me-2 text-primary"></i>All Categories
                        </h5>
                        <span class="badge bg-primary rounded-pill">{{ count($categories) }} Categories</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($categories->isEmpty())
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Categories Yet</h5>
                            <p class="text-muted mb-0">Start by adding your first category</p>
                        </div>
                    @else
                        <!-- Categories Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 py-3" style="width: 80px;">#</th>
                                        <th class="py-3">Category Name</th>
                                        <th class="py-3" style="width: 150px;">Created</th>
                                        <th class="px-4 py-3 text-end" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $index => $category)
                                        <tr>
                                            <td class="px-4 align-middle">
                                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <strong class="text-primary">{{ $index + 1 }}</strong>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-tag text-primary me-2"></i>
                                                    <span class="fw-semibold">{{ $category->name }}</span>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="far fa-calendar me-1"></i>
                                                    {{ $category->created_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="px-4 align-middle text-end">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

