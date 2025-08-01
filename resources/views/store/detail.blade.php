@extends('store.layouts.app')
@section('title', $product->name)
@section('content')

{{-- cartItems = {{Cart::content()}} --}}
{{-- {{Cart::destroy()}} --}}
<div class="wrap-breadcrumb">
    <ul>
        <li class="item-link"><a href="{{ route('Home') }}" class="link">Home</a></li>
        <li class="item-link"><span>{{ $product->name }}</span></li>
    </ul>
</div>
<div class="row">

    <div class="col-lg-9 col-md-8 col-sm-8 col-xs-12 main-content-area">
        <div class="wrap-product-detail">
            <div class="detail-media">
                <div class="product-gallery">
                  <ul class="slides">
                    @foreach($product->images as $image)
                    <li data-thumb="{{ asset('assets/images/products/' . $image->url) }}">
                        <img src="{{ asset('assets/images/products/' . $image->url) }}" alt="{{ $product->name }}" />
                    </li>
                    @endforeach
                    @if($product->images->isEmpty())
                    <li data-thumb="{{ asset('assets/images/products/digital_18.jpg') }}">
                        <img src="{{ asset('assets/images/products/digital_18.jpg') }}" alt="Default product image" />
                    </li>
                    @endif
                  </ul>
                </div>
            </div>
            <div class="detail-info">
                <div class="product-rating">
                    {{-- @dd($product) --}}
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($product->reviews_avg_rating))
                            <i class="fa fa-star" aria-hidden="true"></i>
                        @elseif($i == ceil($product->reviews_avg_rating) && ($product->reviews_avg_rating - floor($product->average_rating)) >= 0.5)
                            <i class="fa fa-star-half-o" aria-hidden="true"></i>
                        @else
                            <i class="fa fa-star-o" aria-hidden="true"></i>
                        @endif
                    @endfor
                    <a href="#review" class="count-review">({{ $product->reviews->count() }} reviews)</a>
                </div>
                <h2 class="product-name">{{ $product->name }}</h2>
                <div class="short-desc">
                    <ul>
                        @foreach(explode("\n", $product->short_description) as $feature)
                            @if(trim($feature))
                                <li>{{ trim($feature) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                <div class="wrap-social">
                    <a class="link-socail" href="#"><img src="{{ asset('assets/images/social-list.png') }}" alt=""></a>
                </div>
                <div class="wrap-price">
                    @if($product->final_price < $product->price)
                        <span class="product-price">${{ number_format($product->final_price, 2) }}</span>
                        <del class="old-price">${{ number_format($product->price, 2) }}</del>
                    @else
                        <span class="product-price">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
                <div class="stock-info in-stock">
                    <p class="availability">Availability: <b>In Stock</b></p>
                </div>

                @if($product->colorSizes->isNotEmpty())
                <div class="product-options">
                    <div class="color-option">
                        <span class="option-title">Color:</span>
                        <div class="color-list">
                            @foreach($product->colorSizes as $colorSize)
                            @if ($colorSize->stock_quantity > 0)
                            {{-- {!!$color_size= $colorSize->color->name.$colorSize->size->name !!} --}}
                            <label class="color-item" style="background-color: {{ $colorSize->color->code ?? '#ccc' }}">
                                {{-- <input type="radio" name="colorSizes" value="{{ $colorSize->id }}" {{ $loop->first ? 'checked' : '' }}> --}}
                                <input type="radio" name="colorSizes" value='@json(["color" => $colorSize->color->name, "size" => $colorSize->size->name ,"final_price" =>$product->final_price])'>

                                <span  class="color-name">{{ $colorSize->color->name ?? 'N/A' }}</span>
                                <span  class="color-name">{{ $colorSize->size->name ?? 'N/A' }}</span>
                            </label>
                            @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <div class="quantity">
                    <span>Quantity:</span>
                    <div class="quantity-input">
                        <input type="text" name="product-quatity" value="1" data-max="120" pattern="[0-9]*">
                        <a class="btn btn-reduce" href="#"></a>
                        <a class="btn btn-increase" href="#"></a>
                    </div>
                </div>
                <div class="wrap-butons">
                    {{-- <form id="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="final_price" value="{{$product->final_price}}">


                        <select name="color" required>
                            @foreach($product->colorSizes->unique('color_id') as $colorSize)
                                <option value="{{ $colorSize->color->id }}">{{ $colorSize->color->name }}</option>
                            @endforeach
                        </select>

                        <select name="size" required>
                            @foreach($product->colorSizes->unique('size_id') as $colorSize)
                                <option value="{{ $colorSize->size->id }}">{{ $colorSize->size->name }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form> --}}
                    <div id="cart-message"></div>


                    {{-- <a href="#" class="btn add-to-cart" data-product-id="{{ $product->id }}">Add to Cart</a> --}}
                    <a href="#" class="btn add-to-cart" id="add-to-cart"
                        data-product-id="{{ $product->id }}">
                        Add to Cart
                    </a>

                    <div class="wrap-btn">
                        {{-- <a href="#" class="btn btn-compare">Add Compare</a> --}}

                        <form id="add-to-favorite-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-wishlist">
                                {{-- <i class="fa fa-heart"></i> --}}
                                <span>Add to favorite</span>
                            </button>
                        </form>
                        <div id="favorite-message" class="mt-2"></div>
                      </div>
                </div>
            </div>
            <div class="advance-info">
                <div class="tab-control normal">
                    <a href="#description" class="tab-control-item ">description</a>
                    <a href="#add_infomation" class="tab-control-item">Additional Information</a>
                    <a href="#review" class="tab-control-item active" >Reviews</a>
                </div>
                <div class="tab-contents">
                    <div class="tab-content-item " id="description">
                        {{ $product->description }}
                    </div>
                    <div class="tab-content-item" id="add_infomation">
                        <table class="shop_attributes">
                            <tbody>
                                <tr>
                                    <th>size</th>
                                    <td class="product_weight">
                                        @if($product->colorSizes->isNotEmpty())
                                        @foreach($product->colorSizes->unique('size_id') as $colorSize)
                                            <span>{{ $colorSize->size->name }}{{ !$loop->last ? ',' : '' }}</span>
                                        @endforeach
                                        @else
                                            <p>N/A</p>
                                        @endif
                                    </td>
                                </tr>
                                {{-- <tr>
                                    <th>Dimensions</th>
                                    <td class="product_dimensions">{{ $product->dimensions ?? 'N/A' }}</td>
                                </tr> --}}
                                <tr>
                                    <th>Colors</th>
                                    <td>
                                        @if($product->colorSizes->isNotEmpty())
                                            @foreach($product->colorSizes->unique('color_id') as $colorSize)
                                                <span>{{ $colorSize->color->name }}{{ !$loop->last ? ',' : '' }}</span>
                                            @endforeach
                                        @else
                                            <p>N/A</p>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-content-item active" id="review">
                        <div class="wrap-review-form">
                            <div id="comments">
                                <h2 class="woocommerce-Reviews-title">{{ $product->reviews->count() }} review(s) for <span>{{ $product->name }}</span></h2>
                                @if($product->reviews->isNotEmpty())
                                <ol class="commentlist">
                                    @foreach($product->reviews as $review)
                                    <li class="comment" id="li-comment-{{ $review->id }}">
                                        <div id="comment-{{ $review->id }}" class="comment_container">
                                            <img alt="{{ $review->user->name }}" src="{{ $review->user->avatar ?? asset('assets/images/author-avata.jpg') }}" height="80" width="80">
                                            <div class="comment-text">
                                                <div class="star-rating">
                                                    <span style="width:{{ ($review->rating / 5) * 100 }}%">Rated <strong class="rating">{{ $review->rating }}</strong> out of 5</span>
                                                </div>
                                                <p class="meta">
                                                    <strong class="woocommerce-review__author">{{ $review->user->name }}</strong>
                                                    <span class="woocommerce-review__dash">–</span>
													{{-- @dd($review->created_at->format('Y-m-d')) --}}
                                                    {{-- <time class="woocommerce-review__published-date" datetime="{{ $review->created_at->format('Y-m-d') }}">{{ $review->created_at->format('F j, Y') }}</time> --}}
                                                </p>
                                                <div class="description">
                                                    <p>{{ $review->comment }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    @endforeach
                                </ol>
                                @else
                                <p>No reviews yet.</p>
                                @endif
                            </div>

                            @auth
                            <div id="review_form_wrapper">
                                <div id="review_form">
                                    <div id="respond" class="comment-respond">
                                        <h3>Add a review</h3>
                                        {{-- <form action="#" method="post" id="commentform" class="comment-form"> --}}
                                        <form action="{{ route('product.review.store', $product->id) }}" method="post" id="commentform" class="comment-form">
                                            @csrf
                                            <div class="comment-form-rating">
                                                <span>Your rating</span>
                                                <p class="stars">
                                                    @for($i = 5; $i >= 1; $i--)
                                                    <label for="rated-{{ $i }}"></label>
                                                    <input type="radio" id="rated-{{ $i }}" name="rating" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                                    @endfor
                                                </p>
                                            </div>
                                            <p class="comment-form-comment">
                                                <label for="comment">Your review <span class="required">*</span></label>
                                                <textarea id="comment" name="comment" cols="45" rows="8" required></textarea>
                                            </p>
                                            <p class="form-submit">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                {{-- <input name="submit" type="" id="submit" class="submit" value="Submit"> --}}
                                                <input name="submit" type="submit" id="submit" class="submit" value="Submit">
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                Please <a href="{{ route('login') }}">login</a> to submit a review.
                            </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!--end main products area-->

    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 sitebar">
        <div class="widget widget-our-services">
            <div class="widget-content">
                <ul class="our-services">
                    <li class="service">
                        <a class="link-to-service" href="#">
                            <i class="fa fa-truck" aria-hidden="true"></i>
                            <div class="right-content">
                                <b class="title">Free Shipping</b>
                                <span class="subtitle">On Order Over $99</span>
                            </div>
                        </a>
                    </li>
                    <li class="service">
                        <a class="link-to-service" href="#">
                            <i class="fa fa-gift" aria-hidden="true"></i>
                            <div class="right-content">
                                <b class="title">Special Offer</b>
                                <span class="subtitle">Get a gift!</span>
                            </div>
                        </a>
                    </li>
                    <li class="service">
                        <a class="link-to-service" href="#">
                            <i class="fa fa-reply" aria-hidden="true"></i>
                            <div class="right-content">
                                <b class="title">Order Return</b>
                                <span class="subtitle">Return within 7 days</span>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>


    </div><!--end sitebar-->


</div><!--end row-->

<script>
document.getElementById('add-to-favorite-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const productId = formData.get('product_id');
    const button = form.querySelector('button');
    const messageDiv = document.getElementById('favorite-message');
    console.log(productId)
    // عرض تحميل أثناء الإرسال
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
    messageDiv.innerHTML = '';

    fetch("{{ route('favorites.store') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => {
        console.log(response)
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        // تحديث واجهة المستخدم بناءً على الاستجابة
        if (data.status) {
            // تحديث زر المفضلة
            button.classList.toggle('active', data.is_favorite);

            // تحديث نص الزر
            const actionText = data.is_favorite ? 'Remove from favorite' : 'Add to favorite';
            button.innerHTML = `<i class="fa fa-heart${data.is_favorite ? '' : '-o'}"></i> <span>${actionText}</span>`;

            // عرض رسالة النجاح
            messageDiv.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show">
                    ${data.message}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            `;

            // تحديث عداد المفضلة في الهيدر إن وجد
            if (typeof updateFavoriteCount === 'function') {
                updateFavoriteCount(data.favorites_count);
            }
        } else {
            messageDiv.innerHTML = `
                <div class="alert alert-warning alert-dismissible fade show">
                    ${data.message}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        messageDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                Something went wrong. Please try again later.
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        `;
    })
    .finally(() => {
        button.disabled = false;

        // إخفاء الرسالة بعد 5 ثواني
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 150);
            });
        }, 5000);
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const addToCartButton = document.querySelector('.add-to-cart');

        addToCartButton.addEventListener('click', function (e) {
            e.preventDefault();

            const productId = this.getAttribute('data-product-id');
            // const selectedColorSize = document.querySelector('input[name="colorSizes"]:checked');

            const selected = JSON.parse(document.querySelector('input[name="colorSizes"]:checked').value);
            const quantityInput = document.querySelector('input[name="product-quatity"]');

            if (!selected) {
                alert('Please select a color/size option.');
                return;
            }

            const quantity = quantityInput ? quantityInput.value : 1;

            console.log(selected.color); // "Red"
            console.log(selected.size);  // "Large"

            fetch("{{ route('cart.add', ':id') }}".replace(':id', productId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    final_price : selected.final_price,
                    size : selected.size,
                    color: selected.color
                })
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('cart-message');
                if (data.success) {
                    messageDiv.innerHTML = `<p style="color: green;">${data.message}</p>`;
                } else {
                    messageDiv.innerHTML = `<p style="color: red;">${data.message || 'Something went wrong.'}</p>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('cart-message').innerHTML = `<p style="color: red;">An error occurred.</p>`;
            });
        });
    });
</script>

{{-- <script>
    document.getElementById('add-to-cart-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        fetch("{{ route('cart.add', ':id') }}".replace(':id', formData.get('product_id')), {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('cart-message').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            // تحديث العداد، فتح النافذة المنبثقة، الخ
        })
        .catch(error => {
            document.getElementById('cart-message').innerHTML = `<div class="alert alert-danger">Something went wrong</div>`;
        });
    });
    </script> --}}

@endsection

{{-- @push('scripts')
<script>
$('.add-to-cart').click(function(e) {
    e.preventDefault();
    var $btn = $(this);
    var productId = $btn.data('product-id');
    var quantity = $('input[name="product-quatity"]').val();
    var color = $('input[name="color"]:checked').val();
    var size = $('input[name="size"]:checked').val();

    // Show loading state
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');

    $.ajax({
        url: '{{ route("cart.add", ["productId" => ":productId"]) }}'.replace(':productId', productId),
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            quantity: quantity,
            color_id: color,
            size_id: size
        },
        success: function(response) {
            // Update cart count
            $('.cart-count').text(response.cartCount);

            // Show success message
            alert('Product added to cart!');

            // Optionally redirect to cart page
            // window.location.href = '{{ route("cart.index") }}';
        },
        error: function(xhr) {
            var errorMessage = xhr.responseJSON?.message || 'Error adding product to cart';
            alert(errorMessage);
        },
        complete: function() {
            $btn.prop('disabled', false).html('Add to Cart');
        }
    });
});
</script>
@endpush --}}