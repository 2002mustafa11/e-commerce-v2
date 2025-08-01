@extends('store.layouts.app')

@section('title', 'Thank You for Your Order')

@section('content')
    <div class="main-content-area">
        <div class="wrap-breadcrumb">
            <div class="container">
                <ul>
                    <li class="item-link"><a href="{{ route('Home') }}" class="link">Home</a></li>
                    <li class="item-link"><span>Thank You</span></li>
                </ul>
            </div>
        </div>

        <div class="thank-you-area pb-60 pt-60">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 text-center">
                        <div class="thank-you-content">
                            <i class="fas fa-check-circle thank-you-icon"></i>
                            <h2 class="thank-you-title">Thank You For Your Order!</h2>
                            <p class="thank-you-message">Your order has been received and is being processed.</p>
                            <p class="confirmation-message">A confirmation email has been sent to your registered email address.</p>

                            <div class="order-info-box">
                                <p>Order Number: <strong>#{{ $order->id ?? 'N/A' }}</strong></p>
                                <p>Date: <strong>{{ now()->format('F j, Y') }}</strong></p>
                            </div>

                            <div class="action-buttons mt-4">
                                {{-- <a href="{{ route('shop.index') }}" class="btn btn-continue-shopping"> --}}
                                    Continue Shopping
                                </a>
                                {{-- <a href="{{ route('orders.track') }}" class="btn btn-track-order"> --}}
                                    Track Your Order
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

