@extends('front.pages.layouts.app')

@section('front-title', $product->title)

@section('content')
<section class="shop-details py-3 py-md-5">
    <div class="container bg-white shadow-sm rounded-lg p-3 p-md-4">
        
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0 m-0 small">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}" class="text-muted">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front.shop') }}" class="text-muted">Shop</a></li>
                <li class="breadcrumb-item active text-dark font-weight-bold">{{ Str::limit($product->title, 20) }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-7">
                <div class="row flex-column-reverse flex-md-row">
                    <div class="col-md-2 mt-3 mt-md-0">
                        <div class="thumb-wrapper">
                            <div class="nav flex-row flex-md-column nav-pills" id="gallery-tab" role="tablist">
                                <a class="nav-link active" data-toggle="pill" href="#img-main">
                                    <img src="{{ asset('uploads/product-image/' . $product->image) }}" alt="thumbnail">
                                </a>
                                @foreach ($product->gallery as $key => $galleryItem)
                                <a class="nav-link" data-toggle="pill" href="#img-{{ $key }}">
                                    <img src="{{ asset('uploads/product-gallery/' . $galleryItem->gallery) }}" alt="thumbnail">
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-md-10">
                        <div class="tab-content border rounded bg-light overflow-hidden main-img-container">
                            <div class="tab-pane fade show active" id="img-main">
                                <img src="{{ asset('uploads/product-image/' . $product->image) }}" class="img-fluid w-100 h-100">
                            </div>
                            @foreach ($product->gallery as $key => $galleryItem)
                            <div class="tab-pane fade" id="img-{{ $key }}">
                                <img src="{{ asset('uploads/product-gallery/' . $galleryItem->gallery) }}" class="img-fluid w-100 h-100">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="pl-lg-4">
                    <h1 class="h3 font-weight-bold mb-2">{{ $product->title }}</h1>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="text-warning mr-2">
                            @php $avg = getAverageRating($product->id); @endphp
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa {{ $i <= floor($avg) ? 'fa-star' : 'fa-star-o' }}"></i>
                            @endfor
                        </div>
                        <span class="text-muted small">({{ $reviews->count() }} Reviews)</span>
                    </div>

                    <div class="mb-3">
                        @if($product->sale_price > 0)
                            <span class="h3 text-danger font-weight-bold">₹{{ $product->sale_price }}</span>
                            <del class="text-muted ml-2">₹{{ $product->price }}</del>
                        @else
                            <span class="h3 text-dark font-weight-bold">₹{{ $product->price }}</span>
                        @endif
                    </div>

                    <p class="text-secondary mb-4">{{ $product->short_desc }}</p>

                    <div class="d-flex flex-column flex-sm-row align-items-sm-center mb-4">
                        <div class="qty-group d-flex border rounded mb-3 mb-sm-0 mr-sm-3 bg-white">
                            <button class="btn btn-light qty-minus border-0" type="button">-</button>
                            <input type="text" id="quantity" value="1" class="form-control border-0 text-center font-weight-bold" style="width: 50px; background:transparent;">
                            <button class="btn btn-light qty-plus border-0" type="button">+</button>
                        </div>
                        <button onclick="directAddToCart({{ $product->id }})" class="btn btn-dark btn-lg flex-grow-1 font-weight-bold shadow-sm">
                            ADD TO CART
                        </button>
                    </div>

                    <div class="pt-4 border-top">
                        <div class="row no-gutters mb-2">
                            <div class="col-3 text-muted">SKU:</div>
                            <div class="col-9 font-weight-bold">{{ $product->sku }}</div>
                        </div>
                        <div class="row no-gutters">
                            <div class="col-3 text-muted">Category:</div>
                            <div class="col-9 font-weight-bold text-primary">{{ $product->categories->pluck('name')->implode(', ') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .shop-details { background-color: #f9f9f9; }
    .main-img-container { height: 450px; }
    .main-img-container img { object-fit: contain; }

    .thumb-wrapper { max-height: 450px; overflow-y: auto; overflow-x: hidden; }

    .nav-pills .nav-link {
        border: 1px solid #dee2e6;
        margin-bottom: 10px;
        padding: 0;
        border-radius: 6px;
        overflow: hidden;
        transition: 0.3s;
    }

    .nav-pills .nav-link.active { border-color: #000 !important; background: transparent !important; }

    .nav-pills img { width: 100%; height: 70px; object-fit: cover; }

    /* Mobile View Fixes */
    @media (max-width: 767px) {
        .main-img-container { height: 320px; }
        .thumb-wrapper { overflow-x: auto; overflow-y: hidden; margin-bottom: 15px; }
        .nav-pills { display: flex !important; flex-wrap: nowrap; }
        .nav-pills .nav-link { flex: 0 0 70px; margin-right: 10px; margin-bottom: 0; }
    }

    .thumb-wrapper::-webkit-scrollbar { width: 4px; height: 4px; }
    .thumb-wrapper::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
</style>
@endsection

@section('customJS')
<script>
    $(document).ready(function() {
        // Quantity Buttons Logic
        $('.qty-plus').on('click', function() {
            let $input = $('#quantity');
            $input.val(parseInt($input.val()) + 1);
        });

        $('.qty-minus').on('click', function() {
            let $input = $('#quantity');
            if (parseInt($input.val()) > 1) {
                $input.val(parseInt($input.val()) - 1);
            }
        });
    });

    // Add to Cart and Redirect Function
    function directAddToCart(id) {
        let qty = $('#quantity').val();
        
        $.ajax({
            url: '{{ route("front.addToCart") }}', // Make sure this route matches your controller
            type: 'post',
            data: { id: id, qty: qty },
            dataType: 'json',
            success: function(response) {
                if(response.status == true) {
                    // Success hone par redirect karein
                    window.location.href = "{{ route('front.cart') }}";
                } else {
                    alert(response.message);
                }
            }
        });
    }
</script>
@endsection