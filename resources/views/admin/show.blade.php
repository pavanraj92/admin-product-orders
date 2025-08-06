@extends('admin::admin.layouts.master')

@section('title', 'Orders Management')

@section('page-title', 'Order Details')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('admin.orders.index') }}">Order Manager</a></li>
    <li class="breadcrumb-item active" aria-current="page">Order Details</li>
@endsection

@section('content')
    <!-- Container fluid  -->
    <div class="container-fluid">
        <!-- Start Page Content -->
        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="table-responsive">
                        <div class="card-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th scope="row">Order Number</th>
                                        <td scope="col">{{ $order->order_number ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Order Date</th>
                                        <td scope="col">{{ $order->order_date ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Status</th>
                                        <td scope="col">{!! $order->status ? config('orders.constants.aryOrderStatusLabel')[$order->status] ?? 'N/A' : 'N/A' !!}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Created At</th>
                                        <td scope="col">
                                            {{ $order->created_at ? $order->created_at->format(config('GET.admin_date_time_format') ?? 'Y-m-d H:i:s') : '—' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
              <div class="col-6">
                <div class="card">
                    <div class="card-header bg-white border-bottom border-gray-200">
                        <h4 class="card-title">User Details</h4>
                    </div>
                    <div class="table-responsive">
                        <div class="card-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th scope="row">User Name</th>
                                        <td scope="col">
                                            @if (class_exists(\admin\users\Models\User::class))
                                                {{ $order->user?->full_name ?? 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Email</th>
                                        <td scope="col">
                                            @if (class_exists(\admin\users\Models\User::class))
                                                {{ $order->user?->email ?? 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Phone</th>
                                        <td scope="col">
                                            @if (class_exists(\admin\users\Models\User::class))
                                                {{ $order->user?->mobile ?? 'N/A' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header bg-white border-bottom border-gray-200">
                        <h4 class="card-title">Shipping Details</h4>
                    </div>
                    <div class="table-responsive">
                        <div class="card-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th scope="row">Name</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Email</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Phone</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Address</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_address ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">City</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_city ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">State</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_state ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Zip Code</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_zip ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Country</th>
                                        <td scope="col">{{ $order?->orderAddress?->shipping_country ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
             <div class="col-6">
                <div class="card">
                    <div class="card-header bg-white border-bottom border-gray-200">
                        <h4 class="card-title">Delivery Details</h4>
                    </div>
                    <div class="table-responsive">
                        <div class="card-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th scope="row">Name</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Email</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Phone</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Address</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_address ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">City</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_city ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">State</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_state ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Zip Code</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_zip ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Country</th>
                                        <td scope="col">{{ $order?->orderAddress?->delivery_country ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End PAge Content -->
        <h4 class="mt-4" style="font-weight: 500; color:#4F5467;">Order Items</h4>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>S. No.</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price (each)</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->orderItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item?->product?->name ?? 'N/A' }}</td>
                                    <td>{{ $item?->quantity ?? 0 }}</td>
                                    <td>{{ number_format($item?->price ?? 0, 2) }}</td>
                                    <td>{{ number_format($item?->total ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No items found for this order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Container fluid  -->
@endsection
