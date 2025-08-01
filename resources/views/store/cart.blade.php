@extends('store.layouts.app')
@section('title', 'عربة التسوق')
@section('content')

<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">الرئيسية</a></li>
        <li class="item-link"><span>عربة التسوق</span></li>
    </ul>
</div>

<div class="main-content-area">
    @if(Cart::count() > 0)
    <div class="wrap-iten-in-cart">
        <h3 class="box-title">المنتجات المختارة</h3>
        <ul class="products-cart">
            @foreach ($cartItems as $item)
            <li class="pr-cart-item" data-rowid="{{ $item->rowId }}">
                <div class="product-image">
                    <figure><img src="{{ asset('assets/images/products/'.$item->options->image) }}" alt=""></figure>
                </div>
                <div class="product-name">
                    <a class="link-to-product" href="{{ route('product.show', $item->id) }}">{{ $item->name }}</a>
                    @if($item->options->color)
                    <div class="attribute">اللون: {{ $item->options->color }}</div>
                    @endif
                    @if($item->options->size)
                    <div class="attribute">المقاس: {{ $item->options->size }}</div>
                    @endif
                </div>
                <div class="price-field produtc-price">
                    <p class="price">{{ number_format($item->price, 2) }} ر.س</p>
                </div>
                <div class="quantity">
                    <div class="quantity-input">
                        <input type="number" name="product-quantity" value="{{ $item->qty }}" min="1" max="100" data-rowid="{{ $item->rowId }}">
                        <button class="btn btn-increase">+</button>
                        <button class="btn btn-reduce">-</button>
                    </div>
                </div>
                <div class="price-field sub-total">
                    <p class="price">{{ number_format($item->price * $item->qty, 2) }} ر.س</p>
                </div>
                <div class="delete">
                    <a href="{{ route('cart.remove', $item->rowId) }}" class="btn btn-delete" title="حذف">
                        <span>حذف</span>
                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                    </a>
                </div>
            </li>
            @endforeach
        </ul>
    </div>

    <div class="summary">
        <div class="order-summary">
            <h4 class="title-box">ملخص الطلب</h4>
            <p class="summary-info">
                <span class="title">المجموع الجزئي</span>
                <b class="index">{{ Cart::subtotal() }} ر.س</b>
            </p>
            <p class="summary-info">
                <span class="title">الشحن</span>
                <b class="index">شحن مجاني</b>
            </p>
            <p class="summary-info total-info">
                <span class="title">المجموع الكلي</span>
				<b class="index">{{ Cart::total()}} ر.س</b>
            </p>
        </div>
        <div class="checkout-info">
            <a class="btn btn-checkout" href="{{ route('checkout.form') }}">إتمام الشراء</a>
            <a class="link-to-shop" href="{{ route('Home') }}">استمر في التسوق<i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
        </div>
        <div class="update-clear">
            <a class="btn btn-clear" href="#" id="clear-cart">تفريغ السلة</a>
            <a class="btn btn-update" href="#" id="update-cart">تحديث الكميات</a>
        </div>
    </div>
    @else
    <div class="empty-cart">
        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
        <p>سلة التسوق فارغة</p>
        <a class="go-to-shop" href="{{ route('Home') }}">اذهب للتسوق الآن</a>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // زيادة الكمية
    $('.btn-increase').click(function(e) {
        e.preventDefault();
        var input = $(this).siblings('input');
        var newVal = parseInt(input.val()) + 1;
        input.val(newVal).trigger('change');
    });

    // تقليل الكمية
    $('.btn-reduce').click(function(e) {
        e.preventDefault();
        var input = $(this).siblings('input');
        var newVal = parseInt(input.val()) - 1;
        if(newVal >= 1) {
            input.val(newVal).trigger('change');
        }
    });

    // تحديث الكمية
    $('input[name="product-quantity"]').change(function() {
        var rowId = $(this).data('rowid');
        var qty = $(this).val();

        $.ajax({
            url: "{{ route('cart.update', ':rowId') }}".replace(':rowId', rowId),
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                qty: qty
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('حدث خطأ أثناء تحديث الكمية');
            }
        });
    });

    // تفريغ السلة
    $('#clear-cart').click(function(e) {
        e.preventDefault();
        if(confirm('هل أنت متأكد من رغبتك في تفريغ سلة التسوق؟')) {
            $.ajax({
                url: "{{ route('cart.destroy') }}",
                method: 'GET',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function() {
                    location.reload();
                }
            });
        }
    });

    // تحديث جميع الكميات
    $('#update-cart').click(function(e) {
        e.preventDefault();
        $('input[name="product-quantity"]').trigger('change');
    });
});
</script>
@endpush