@extends('store.layouts.app')

@section('title', 'تفاصيل الطلب #' . $order->id)

@section('content')
{{-- @dd($order) --}}

<div class="user-order-details">
    <div class="card">
        <div class="card-header">
            <h5>تفاصيل الطلب #{{ $order->id }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>معلومات الطلب</h6>
                    <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                    <p><strong>الحالة:</strong> <span class="badge bg-">{{ $order->status }}</span></p>
                    <p><strong>طريقة الدفع:</strong> {{ $order->payment_method }}</p>
                    <p><strong>المجموع:</strong> {{ number_format($order->total, 2) }} ر.س</p>
                </div>
                <div class="col-md-6">
                    <h6>معلومات الشحن</h6>
                    <p>{{ $order->address }}</p>
                </div>
            </div>

            <hr>

            <h6>المنتجات</h6>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>المجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->product->thumbnail }}" width="50" class="me-3">
                                    {{ $item->product->name }}
                                </div>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 2) }} ر.س</td>
                            <td>{{ number_format($item->price * $item->quantity, 2) }} ر.س</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($order->status == 'processing'||$order->status == 'pending')
            <div class="text-end mt-3">
                {{-- <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">إلغاء الطلب</button>
                </form> --}}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection