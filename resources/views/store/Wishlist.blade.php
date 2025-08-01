@extends('store.layouts.app')
@section('title', 'قائمة المفضلة')
@section('content')

<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">الرئيسية</a></li>
        <li class="item-link"><span>قائمة المفضلة</span></li>
    </ul>
</div>

<div class="main-content-area">
    @if($favorites->count() > 0)
    <div class="wrap-iten-in-cart">
        <h3 class="box-title">المنتجات المفضلة لديك</h3>
        <ul class="products-cart">
            @foreach ($favorites as $favorite)
            {{-- @dd($favorite->product->images[0]->url) --}}
            <li class="pr-cart-item">
                <div class="product-image">
                    <figure><img src="{{ asset('assets/images/products/'.$favorite->product->images[0]->url) }}" alt="{{ $favorite->product->name }}"></figure>
                </div>
                <div class="product-name">
                    <a class="link-to-product" href="{{ route('product.show', $favorite->product->id) }}">{{ $favorite->product->name }}</a>
                </div>
                <div class="price-field produtc-price">
                    <p class="price">{{ number_format($favorite->product->price, 2) }} ر.س</p>
                </div>
                {{-- <div class="quantity">
                    <a href="{{ route('cart.add', $favorite->product->id) }}" class="btn btn-add-to-cart">أضف إلى السلة</a>
                </div> --}}
                <div class="delete">
                    
                    <a href="{{ route('favorites.destroy', $favorite->product->id) }}" class="btn btn-delete" title="حذف">
                        <span>حذف</span>
                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                    </a>
                </div>
            </li>
            @endforeach
        </ul>
    </div>

    <div class="summary">
        <div class="checkout-info">
            <a class="link-to-shop" href="{{ route('Home') }}">استمر في التسوق<i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
        </div>
        <div class="update-clear">
            <a class="btn btn-clear" href="#" id="clear-favorites">تفريغ القائمة</a>
        </div>
    </div>
    @else
    <div class="empty-cart">
        <i class="fa fa-heart" aria-hidden="true"></i>
        <p>قائمة المفضلة فارغة</p>
        <a class="go-to-shop" href="{{ route('Home') }}">تصفح المنتجات لإضافتها للمفضلة</a>
    </div>
    @endif
</div>

@endsection