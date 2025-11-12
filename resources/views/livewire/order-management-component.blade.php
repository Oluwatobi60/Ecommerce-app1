<div>
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0 fw-bold">Order Management</h2>
                <p class="text-muted mb-0">View and manage all customer orders</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-shopping-cart me-2 text-primary"></i>All Orders
                    </h5>
                    <span class="badge bg-primary rounded-pill">{{ count($orders) }} Orders</span>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($orders->isEmpty())
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Orders Yet</h5>
                        <p class="text-muted mb-0">Orders will appear here once customers start placing them</p>
                    </div>
                @else
                    <!-- Orders Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">Order ID</th>
                                    <th class="py-3">Product</th>
                                    <th class="py-3 text-center">Quantity</th>
                                    <th class="py-3 text-end">Price/Item</th>
                                    <th class="py-3 text-end">Total</th>
                                    <th class="py-3">Customer</th>
                                    <th class="py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <!-- Order ID -->
                                        <td class="px-4">
                                            <span class="badge bg-light text-dark border fw-semibold">
                                                #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </td>

                                        <!-- Product -->
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-2">
                                                    <i class="fas fa-box text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $order->product->title }}</div>
                                                    <small class="text-muted">SKU: {{ $order->product->id }}</small>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Quantity -->
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $order->quantity }}x</span>
                                        </td>

                                        <!-- Price Per Item -->
                                        <td class="text-end">
                                            <span class="text-muted">${{ number_format($order->price_per_item, 2) }}</span>
                                        </td>

                                        <!-- Total Price -->
                                        <td class="text-end">
                                            <strong class="text-success">${{ number_format($order->total_price, 2) }}</strong>
                                        </td>

                                        <!-- User -->
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                    <i class="fas fa-user text-white small"></i>
                                                </div>
                                                <span>{{ $order->user->name }}</span>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="text-center">
                                            @if($order->status == 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($order->status == 'approved')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Approved
                                                </span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Cancelled
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-4 text-center">
                                            <div class="btn-group" role="group">
                                                <button 
                                                    wire:click="approveOrder({{ $order->id }})" 
                                                    class="btn btn-sm btn-success"
                                                    title="Approve Order"
                                                    @if($order->status == 'approved') disabled @endif
                                                >
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button 
                                                    wire:click="cancelOrder({{ $order->id }})" 
                                                    class="btn btn-sm btn-danger"
                                                    title="Cancel Order"
                                                    @if($order->status == 'cancelled') disabled @endif
                                                >
                                                    <i class="fas fa-times"></i>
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

        <!-- Summary Cards -->
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-warning bg-gradient rounded-3 p-3 text-white">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-bold">{{ $orders->where('status', 'pending')->count() }}</h4>
                                <p class="text-muted mb-0">Pending Orders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-success bg-gradient rounded-3 p-3 text-white">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-bold">{{ $orders->where('status', 'approved')->count() }}</h4>
                                <p class="text-muted mb-0">Approved Orders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-danger bg-gradient rounded-3 p-3 text-white">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-bold">{{ $orders->where('status', 'cancelled')->count() }}</h4>
                                <p class="text-muted mb-0">Cancelled Orders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
</div>