@extends('store.layouts.app')
@section('title', 'Home')
@section('content')
<!--MAIN SLIDE-->
<div class="wrap-main-slide">
    <div class="slide-carousel owl-carousel style-nav-1" data-items="1" data-loop="1" data-nav="true" data-dots="false">
        @foreach($promotions as $promoProduct)
        <div class="item-slide">
            @if($promoProduct->images->isNotEmpty())
                <img src="{{ asset('assets/images/products/' . $promoProduct->images->first()->url) }}" alt="{{ $promoProduct->name }}" class="img-slide">
                {{-- <img src="{{ asset('storage/' . $promoProduct->images->first()->path) }}" alt="{{ $promoProduct->name }}" class="img-slide"> --}}
            @else
                <img src="{{ asset('assets/images/main-slider-1-1.jpg') }}" alt="Default image" class="img-slide">
            @endif
            <div class="slide-info slide-1">
                <h2 class="f-title">{{ $promoProduct->name }}</h2>
                <span class="subtitle">Special promotion</span>
                <p class="sale-info">
                    @if($promoProduct->final_price < $promoProduct->price)
                        <span class="price">${{ number_format($promoProduct->final_price, 2) }}</span>
                        <del>${{ number_format($promoProduct->price, 2) }}</del>
                    @else
                        <span class="price">${{ number_format($promoProduct->price, 2) }}</span>
                    @endif
                </p>
                {{-- <a href="{{ route('product.show', $promoProduct->slug) }}" class="btn-link">Shop Now</a> --}}
            </div>
        </div>
        @endforeach
    </div>
</div>

<!--BANNER-->
<div class="wrap-banner style-twin-default">
    <div class="banner-item">
        <a href="#" class="link-banner banner-effect-1">
            <figure><img src="{{ asset('assets/images/home-1-banner-1.jpg') }}" alt="" width="580" height="190"></figure>
        </a>
    </div>
    <div class="banner-item">
        <a href="#" class="link-banner banner-effect-1">
            <figure><img src="{{ asset('assets/images/home-1-banner-2.jpg') }}" alt="" width="580" height="190"></figure>
        </a>
    </div>
</div>
{{-- @dd($promotions[0]->activePromotion[0]->image) --}}
<!--On Sale-->
<div class="wrap-show-advance-info-box style-1 has-countdown">
    <h3 class="title-box">On Sale</h3>
    <div class="wrap-countdown mercado-countdown" data-expire="{{ now()->addDays(7)->format('Y/m/d H:i:s') }}"></div>
    <div class="wrap-products slide-carousel owl-carousel style-nav-1 equal-container" data-items="5" data-loop="false" data-nav="true" data-dots="false" data-responsive='{"0":{"items":"1"},"480":{"items":"2"},"768":{"items":"3"},"992":{"items":"4"},"1200":{"items":"5"}}'>
        @foreach($promotions as $product)
        <div class="product product-style-2 equal-elem">
            <div class="product-thumnail">
                {{-- <a href="{{ route('product.show', $product->slug) }}" title="{{ $product->name }}"> --}}
                    @if($product->images->isNotEmpty())
					    <figure><img src="{{ asset('assets/images/products/' . $product->images->first()->url) }}" width="800" height="800" alt="{{ $product->name }}"></figure>

                        {{-- <figure><img src="{{ asset('storage/' . $product->images->first()->path) }}" width="800" height="800" alt="{{ $product->name }}"></figure> --}}
                    @else
                        <figure><img src="{{ asset('assets/images/products/tools_equipment_3.jpg') }}" width="800" height="800" alt="Default product image"></figure>
                    @endif
                </a>
                @if($product->final_price < $product->price)
                    <div class="group-flash">
                        <span class="flash-item sale-label">sale</span>
                    </div>
                @endif
                <div class="wrap-btn">
                    <a href="{{ route('product.show', $product->slug) }}" class="function-link">quick view</a>
                </div>
            </div>
            <div class="product-info">
                {{-- <a href="{{ route('product.show', $product->slug) }}" class="product-name"><span>{{ $product->name }}</span></a> --}}
                <div class="wrap-price">
                    @if($product->final_price < $product->price)
                        <ins><p class="product-price">${{ number_format($product->final_price, 2) }}</p></ins>
                        <del><p class="product-price">${{ number_format($product->price, 2) }}</p></del>
                    @else
                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!--Latest Products-->
<div class="wrap-show-advance-info-box style-1">
    <h3 class="title-box">Top Rated Products</h3>
    <div class="wrap-top-banner">
        <a href="#" class="link-banner banner-effect-2">
            <figure><img src="{{ asset('assets/images/digital-electronic-banner.jpg') }}" width="1170" height="240" alt=""></figure>
        </a>
    </div>
    <div class="wrap-products">
        <div class="wrap-product-tab tab-style-1">
            <div class="tab-contents">
                <div class="tab-content-item active" id="digital_1a">
                    <div class="wrap-products slide-carousel owl-carousel style-nav-1 equal-container" data-items="5" data-loop="false" data-nav="true" data-dots="false" data-responsive='{"0":{"items":"1"},"480":{"items":"2"},"768":{"items":"3"},"992":{"items":"4"},"1200":{"items":"5"}}'>
                        @foreach($topRated as $product)
                        <div class="product product-style-2 equal-elem">
                            <div class="product-thumnail">
                                {{-- <a href="{{ route('product.show', $product->slug) }}" title="{{ $product->name }}"> --}}
                                    @if($product->images->isNotEmpty())
									{{-- @dd($product->images->first()->url) --}}
                                        <figure><img src="{{ asset('assets/images/products/' . $product->images->first()->url) }}" width="800" height="800" alt="{{ $product->name }}"></figure>
                                    @else
                                        <figure><img src="{{ asset('assets/images/products/digital_04.jpg') }}" width="800" height="800" alt="Default product image"></figure>
                                    @endif
                                </a>
                                <div class="group-flash">
                                    <span class="flash-item new-label">top rated</span>
                                </div>
                                <div class="wrap-btn">
                                    <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="function-link">quick view</a>
                                    {{-- <a href="{{ route('Home') }}" class="function-link">quick view</a> --}}
                                </div>
                            </div>
                            <div class="product-info">
                                {{-- <a href="{{ route('product.show', $product->slug) }}" class="product-name"><span>{{ $product->name }}</span></a> --}}
                                <div class="wrap-price">
                                    @if($product->final_price < $product->price)
                                        <ins><p class="product-price">${{ number_format($product->final_price, 2) }}</p></ins>
                                        <del><p class="product-price">${{ number_format($product->price, 2) }}</p></del>
                                    @else
                                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Product Categories-->
<div class="wrap-show-advance-info-box style-1">
    <h3 class="title-box">Product Categories</h3>
    <div class="wrap-top-banner">
        <a href="#" class="link-banner banner-effect-2">
            <figure><img src="{{ asset('assets/images/fashion-accesories-banner.jpg') }}" width="1170" height="240" alt=""></figure>
        </a>
    </div>
    <div class="wrap-products">
        <div class="wrap-product-tab tab-style-1">
            <div class="tab-control">
                @foreach($categories as $category)
                <a href="#category_{{ $category->id }}" class="tab-control-item {{ $loop->first ? 'active' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>
            <div class="tab-contents">
                @foreach($categories as $category)
                <div class="tab-content-item {{ $loop->first ? 'active' : '' }}" id="category_{{ $category->id }}">
                    <div class="wrap-products slide-carousel owl-carousel style-nav-1 equal-container" data-items="5" data-loop="false" data-nav="true" data-dots="false" data-responsive='{"0":{"items":"1"},"480":{"items":"2"},"768":{"items":"3"},"992":{"items":"4"},"1200":{"items":"5"}}'>
                        @foreach($category->products->take(8) as $product)
                        <div class="product product-style-2 equal-elem">
                            <div class="product-thumnail">
                                <a href="{{ route('product.show', $product->slug) }}" title="{{ $product->name }}">
                                    @if($product->images->isNotEmpty())
										<figure><img src="{{ asset('assets/images/products/'. $product->images->first()->url) }}" width="800" height="800" alt="Default product image"></figure>
                                    @else
                                        <figure><img src="{{ asset('assets/images/products/fashion_02.jpg') }}" width="800" height="800" alt="Default product image"></figure>
                                    @endif
                                </a>
                                @if($product->final_price < $product->price)
                                    <div class="group-flash">
                                        <span class="flash-item sale-label">sale</span>
                                    </div>
                                @endif
                                <div class="wrap-btn">
                                    <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="function-link">{{$product->id}}quick view</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <div class="wrap-price">
                                    @if($product->final_price < $product->price)
                                        <ins><p class="product-price">${{ number_format($product->final_price, 2) }}</p></ins>
                                        <del><p class="product-price">${{ number_format($product->price, 2) }}</p></del>
                                    @else
                                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection