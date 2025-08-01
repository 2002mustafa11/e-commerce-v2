@extends('store.layouts.app')
@section('title', 'إتمام الطلب')
@section('content')

<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">الرئيسية</a></li>
        <li class="item-link"><span>إتمام الطلب</span></li>
    </ul>
</div>

<div class="main-content-area">
    @if(Cart::count() > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="wrap-address-billing">
                <h3 class="box-title">معلومات العميل</h3>
                <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fname">الاسم الأول <span class="required">*</span></label>
                                <input id="fname" type="text" class="form-control" name="first_name"
                                       value="{{ auth()->user()->name ?? old('first_name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lname">الاسم الأخير <span class="required">*</span></label>
                                <input id="lname" type="text" class="form-control" name="last_name"
                                       value="{{ auth()->user()->last_name ?? old('last_name') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input id="email" type="email" class="form-control" name="email"
                               value="{{ auth()->user()->email ?? old('email') }}">
                    </div>

                    <div class="form-group">
                        <label for="phone">رقم الهاتف <span class="required">*</span></label>
                        <input id="phone" type="tel" class="form-control" name="phone"
                               value="{{ auth()->user()->phone ?? old('phone') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="address">العنوان <span class="required">*</span></label>
                        <textarea id="address" class="form-control" name="address" rows="3" required>{{ old('address') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">المدينة <span class="required">*</span></label>
                                <input id="city" type="text" class="form-control" name="city" value="{{ old('city') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">الدولة <span class="required">*</span></label>
                                <select id="country" class="form-control" name="country" required>
                                    <option value="EG" selected>مصر</option>
                                    <option value="SA">السعودية</option>
                                    <option value="AE">الإمارات</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="create-account" name="create_account">
                        <label class="form-check-label" for="create-account">
                            إنشاء حساب جديد
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="different-shipping" name="different_shipping">
                        <label class="form-check-label" for="different-shipping">
                            عنوان شحن مختلف
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="text" name="discountCode">
                        <label class="form-check-label" for="different-shipping">
                            discountCode
                        </label>
                    </div>

                    <div id="shipping-address" style="display: none;">
                        <h4 class="mt-4 mb-3">عنوان الشحن</h4>
                        <!-- حقول عنوان الشحن الإضافية هنا -->
                    </div>

                    <h3 class="box-title mt-4">طريقة الدفع</h3>
                    <div class="payment-methods">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   id="payment-cod" value="cod" checked>
                            <label class="form-check-label" for="payment-cod">
                                الدفع عند الاستلام
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   id="payment-paymob" value="paymob">
                            <label class="form-check-label" for="payment-paymob">
                                الدفع الإلكتروني (Paymob)
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-4" id="place-order-btn">
                        تأكيد الطلب
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary summary-checkout">
                <div class="summary-item">
                    <h4 class="title-box">ملخص الطلب</h4>
                    <div class="wrap-iten-in-checkout">
                        <ul class="products-checkout">
                            @foreach(Cart::content() as $item)
                            <li class="pr-cart-item">
                                <div class="product-image">
                                    <figure><img src="{{ asset('assets/images/products/'.$item->options->image) }}"
                                              alt="{{ $item->name }}" width="50"></figure>
                                </div>
                                <div class="product-name">
                                    <a class="link-to-product" href="{{ route('product.show', $item->id) }}">
                                        {{ $item->name }}
                                    </a>
                                    <div class="attribute">
                                        الكمية: {{ $item->qty }}
                                    </div>
                                </div>
                                <div class="price-field">
                                    <span class="price">{{ number_format($item->price * $item->qty, 2) }} ر.س</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="summary-item">
                        <h4 class="title-box">التكلفة الإجمالية</h4>
                        <p class="summary-info">
                            <span class="title">المجموع الجزئي</span>
                            <b class="index">{{ Cart::subtotal() }} ر.س</b>
                        </p>
                        <p class="summary-info">
                            <span class="title">الشحن</span>
                            <b class="index">0.00 ر.س</b>
                        </p>
                        <p class="summary-info total-info">
                            <span class="title">المجموع الكلي</span>
                            <b class="index">{{ Cart::total() }} ر.س</b>
                        </p>
                    </div>
                </div>
            </div>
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
    // عرض/إخفاء عنوان الشحن المختلف
    $('#different-shipping').change(function() {
        if(this.checked) {
            $('#shipping-address').slideDown();
        } else {
            $('#shipping-address').slideUp();
        }
    });

    // تأكيد الطلب
    $('#checkout-form').submit(function(e) {
        e.preventDefault();

        $('#place-order-btn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري معالجة الطلب...');

        // إذا كان الدفع عبر Paymob، نفتح نافذة الدفع
        if($('#payment-paymob').is(':checked')) {
            this.submit();
        } else {
            // للدفع عند الاستلام، نرسل النموذج مباشرة
            this.submit();
        }
    });
});
</script>
@endpush