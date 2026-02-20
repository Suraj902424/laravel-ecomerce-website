@extends('front.pages.layouts.app')

@section('front-title', 'Checkout')

@section('content')
    <section class="breadcrumb-option py-4 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Checkout</h4>
                        <div class="breadcrumb__links small">
                            <a href="{{ route('front.home') }}" class="text-dark">Home</a> >
                            <a href="{{ route('front.shop') }}" class="text-dark">Shop</a> >
                            <span class="text-muted">Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="checkout spad py-5">
        <div class="container">
            <div class="checkout__form">
                <form action="{{ route('front.checkoutProcess') }}" method="post" id="orderForm">
                    @csrf
                    <div class="row">
                        <div class="col-lg-8 col-md-6">
                            <h6 class="checkout__title border-bottom pb-2 mb-4 font-weight-bold">Billing Details</h6>
                            
                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <div class="checkout__input">
                                        <p class="mb-1">First Name<span>*</span></p>
                                        <input type="text" name="first_name" id="first_name" class="form-control" value="{{ $customerAddress->first_name ?? '' }}">
                                        <p class="error text-danger small mb-0"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <div class="checkout__input">
                                        <p class="mb-1">Last Name<span>*</span></p>
                                        <input type="text" name="last_name" id="last_name" class="form-control" value="{{ $customerAddress->last_name ?? '' }}">
                                        <p class="error text-danger small mb-0"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <p class="mb-1">Country<span>*</span></p>
                                <select name="country" id="country" class="form-control">
                                    <option value="">Select a Country</option>
                                    @foreach ($countries as $country)
                                        <option {{ (old('country', $customerAddress->country_id ?? '') == $country->id) ? 'selected' : '' }} value="{{ $country->id }}">
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="error text-danger small mb-0"></p>
                            </div>

                            <div class="mb-3">
                                <p class="mb-1">Address<span>*</span></p>
                                <input type="text" name="address" id="address" placeholder="Street Address" class="form-control mb-2" value="{{ $customerAddress->address ?? '' }}">
                                <input type="text" name="apartment" placeholder="Apartment, suite, unit etc (optional)" class="form-control" value="{{ $customerAddress->apartment ?? '' }}">
                                <p class="error text-danger small mb-0"></p>
                            </div>

                            <div class="row">
                                <div class="col-lg-4 mb-3">
                                    <p class="mb-1">Town/City<span>*</span></p>
                                    <input type="text" name="city" id="city" class="form-control" value="{{ $customerAddress->city ?? '' }}">
                                    <p class="error text-danger small mb-0"></p>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <p class="mb-1">State<span>*</span></p>
                                    <input type="text" name="state" id="state" class="form-control" value="{{ $customerAddress->state ?? '' }}">
                                    <p class="error text-danger small mb-0"></p>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <p class="mb-1">Postcode / ZIP<span>*</span></p>
                                    <input type="text" name="zip" id="zip" class="form-control" value="{{ $customerAddress->zip ?? '' }}">
                                    <p class="error text-danger small mb-0"></p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <p class="mb-1">Phone<span>*</span></p>
                                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $customerAddress->phone ?? $user->phone }}">
                                    <p class="error text-danger small mb-0"></p>
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <p class="mb-1">Email<span>*</span></p>
                                    <input type="text" name="email" id="email" class="form-control" value="{{ $customerAddress->email ?? $user->email }}">
                                    <p class="error text-danger small mb-0"></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="checkout__order p-4 bg-light border rounded">
                                <h4 class="order__title border-bottom pb-3 mb-3 font-weight-bold text-center">Your Order</h4>
                                <ul class="list-unstyled mb-4">
                                    @foreach (Cart::content() as $item)
                                        <li class="d-flex justify-content-between mb-2">
                                            <span>{{ Str::limit($item->name, 20) }} (x{{ $item->qty }})</span>
                                            <span class="font-weight-bold">₹{{ number_format($item->price * $item->qty, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span>₹{{ cartTotal() }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Shipping</span>
                                        <span id="shippingCharge">₹{{ number_format($shippingCharge, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between h5 font-weight-bold">
                                        <span>Total</span>
                                        <span id="grandTotal">₹{{ number_format($grandTotal, 2) }}</span>
                                    </div>
                                </div>

                                <h6 class="mt-4 mb-3 font-weight-bold">Payment Method</h6>
                                <div class="custom-control custom-radio mb-2">
                                    <input type="radio" id="cod" name="payment_method" value="cod" class="custom-control-input" checked>
                                    <label class="custom-control-label" for="cod">Cash on Delivery</label>
                                </div>
                                <div class="custom-control custom-radio mb-3">
                                    <input type="radio" id="stripe" name="payment_method" value="stripe" class="custom-control-input">
                                    <label class="custom-control-label" for="stripe">Card (Stripe)</label>
                                </div>

                                <div id="stripeCardBox" style="display: none;" class="mb-3">
                                    <div id="card-element" class="form-control pt-2" style="height: 40px;"></div>
                                    <div id="card-errors" class="text-danger small mt-1"></div>
                                </div>

                                <button type="submit" id="submitBtn" class="btn btn-dark btn-block btn-lg mt-3">PLACE ORDER</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('customJS')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        // Stripe Setup
        var stripe = Stripe('{{ env("STRIPE_KEY") }}');
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element');

        // Toggle Stripe Card Box
        $('input[name="payment_method"]').change(function() {
            if ($(this).val() == 'stripe') {
                $('#stripeCardBox').slideDown();
            } else {
                $('#stripeCardBox').slideUp();
            }
        });

        // Form Submit
        $("#orderForm").submit(function(e) {
            e.preventDefault();
            $("#submitBtn").prop('disabled', true).text('Processing...');

            if ($('#stripe').is(':checked')) {
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        $('#card-errors').text(result.error.message);
                        $("#submitBtn").prop('disabled', false).text('PLACE ORDER');
                    } else {
                        processOrder(result.token.id);
                    }
                });
            } else {
                processOrder(null);
            }
        });

        function processOrder(stripeToken) {
            let formData = $("#orderForm").serializeArray();
            if (stripeToken) {
                formData.push({name: 'stripeToken', value: stripeToken});
            }

            $.ajax({
                url: '{{ route("front.checkoutProcess") }}',
                type: 'post',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    $(".error").html(""); // Clear errors
                    
                    if (response.status == true) {
                        alert(response.message);
                        // Successful Redirect to Order List
                        window.location.href = "{{ route('front.orderList') }}";
                    } else {
                        $("#submitBtn").prop('disabled', false).text('PLACE ORDER');
                        var errors = response.errors;
                        $.each(errors, function(key, value) {
                            $(`#${key}`).siblings('.error').html(value);
                        });
                        
                        if (response.message && response.status == false) {
                            alert(response.message);
                        }
                    }
                },
                error: function() {
                    $("#submitBtn").prop('disabled', false).text('PLACE ORDER');
                    alert("An error occurred. Please try again.");
                }
            });
        }
    </script>
@endsection