@extends('store.layouts.app')

@section('title', 'طلباتي')

@section('content')
{{-- @dd($orders) --}}
<div class="user-orders">
    <div class="card">
        <div class="card-header">
            <h5>طلباتي</h5>
        </div>
        <div class="card-body">
            @if($orders->isEmpty())
                <div class="alert alert-info">لا توجد لديك أي طلبات سابقة</div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>التاريخ</th>
                                <th>المجموع</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            {{-- @dd( $order->status_color) --}}
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                <td>{{ number_format($order->total, 2) }} ر.س</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                        التفاصيل
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- {{ $orders->links() }} --}}
            @endif
        </div>
    </div>
</div>
@endsection