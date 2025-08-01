@extends('store.layouts.app')
@section('title', 'Shop')

@section('content')
<style>
    .filter-link.active,
    .cate-link.active {
        font-weight: bold;
        color: #f55;
    }
</style>

<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">Home</a></li>
        <li class="item-link"><span>Shop</span></li>
    </ul>
</div>

<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 sitebar">

        <!-- زر إزالة الفلاتر -->
        @if(request()->anyFilled(['category_id', 'brand_id', 'color_id', 'size_id']))
            <a href="{{ route('product.shop') }}" class="btn btn-sm btn-outline-danger mb-3">إزالة الفلاتر</a>
        @endif

        <!-- Categories -->
        <div class="widget mercado-widget categories-widget">
            <h2 class="widget-title">Categories</h2>
            <div class="widget-content">
                <ul class="list-category">
                    @foreach($extras['categories'] as $category)
                        <li class="category-item">
                            <a href="{{ route('product.shop', array_merge(request()->query(), ['category_id' => $category->id])) }}"
                               class="cate-link {{ request('category_id') == $category->id ? 'active' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Brands -->
        <div class="widget mercado-widget filter-widget brand-widget">
            <h2 class="widget-title">Brands</h2>
            <div class="widget-content">
                <ul class="list-style vertical-list">
                    @foreach($extras['brands'] as $brand)
                        <li class="list-item">
                            <a href="{{ route('product.shop', array_merge(request()->query(), ['brand_id' => $brand->id])) }}"
                               class="filter-link {{ request('brand_id') == $brand->id ? 'active' : '' }}">
                                {{ $brand->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Colors -->
        <div class="widget mercado-widget filter-widget">
            <h2 class="widget-title">Colors</h2>
            <div class="widget-content">
                <ul class="list-style vertical-list">
                    @foreach($extras['colors'] as $color)
                        <li class="list-item">
                            <a href="{{ route('product.shop', array_merge(request()->query(), ['color_id' => $color->id])) }}"
                               class="filter-link {{ request('color_id') == $color->id ? 'active' : '' }}">
                                {{ ucfirst($color->name) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Sizes -->
        <div class="widget mercado-widget filter-widget">
            <h2 class="widget-title">Sizes</h2>
            <div class="widget-content">
                <ul class="list-style inline-round">
                    @foreach($extras['sizes'] as $size)
                        <li class="list-item">
                            <a href="{{ route('product.shop', array_merge(request()->query(), ['size_id' => $size->id])) }}"
                               class="filter-link {{ request('size_id') == $size->id ? 'active' : '' }}">
                                {{ strtoupper($size->name) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>

    <!-- Main Content Area -->
    <div class="col-lg-9 col-md-8 col-sm-8 col-xs-12 main-content-area">

        <div class="banner-shop">
            <figure><img src="{{ asset('assets/images/shop-banner.jpg') }}" alt=""></figure>
        </div>

        <div class="wrap-shop-control">
            <h1 class="shop-title">All Products</h1>
        </div>

        <!-- Products Grid -->
        <div class="row">
            <ul class="product-list grid-products equal-container">
                @forelse($products as $product)
                    <li class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                        <div class="product product-style-3 equal-elem">
                            <div class="product-thumnail">
                                <a href="{{ route('product.show', $product->id) }}" title="{{ $product->name }}">
                                    <figure>
                                        <img src="{{ asset('assets/images/products/' . $product->images->first()->url) }}" alt="{{ $product->name }}">
                                    </figure>
                                </a>
                            </div>
                            <div class="product-info">
                                <a href="{{ route('product.show', $product->slug) }}" class="product-name">
                                    <span>{{ $product->name }}</span>
                                </a>

                                <div class="wrap-price">
                                    @if(isset($product->final_price) && $product->final_price < $product->price)
                                        <ins><p class="product-price">${{ number_format($product->final_price, 2) }}</p></ins>
                                        <del><p class="product-price">${{ number_format($product->price, 2) }}</p></del>
                                    @else
                                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                {{-- <div class="wrap-btn">
                                    <a href="{{ route('product.show', $product->slug) }}" class="function-link">quick view</a>
                                </div> --}}
                                <a href="{{ route('product.show', $product->slug) }}" class="btn add-to-cart">quick view</a>
                            </div>
                        </div>
                    </li>
                @empty
                    <div class="col-12"><p>No products found.</p></div>
                @endforelse
            </ul>
        </div>

        <!-- Pagination -->
        <div class="wrap-pagination-info">
            {{ $products->links() }}
            {{-- {{ $products->withQueryString()->links() }} --}}
        </div>

    </div>
</div>
@endsection
