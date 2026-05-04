@extends('component.layout')
@section('content')

  <link rel="stylesheet" href="{{asset('public/front/css/styles.css')}}" />
    <script
      src="https://kit.fontawesome.com/225391780a.js"
      crossorigin="anonymous"
    ></script>
    <nav class="navbar">
      <div class="nav-left">
        <a href="lether" class="logo">
          <img src="./images/logo.jpeg" alt="" width="100px"/>
        </a>
      </div>
      <div class="nav-right">
        <a
          href="shop"
          class="icon-btn"
          style="width: auto; padding: 0 14px; border-radius: 10px; gap: 8px"
        >
          <i class="fa-solid fa-arrow-left"></i>
          <span style="font-weight: 600">Continue Shopping</span>
        </a>
      </div>
    </nav>

    <header class="hero">
      <h1>Checkout</h1>
      <p>Review your order and complete your details.</p>
    </header>

    <main class="checkout-wrap">
      <!-- LEFT: Cart items -->
      <section class="checkout-cart">
        <h2><i class="fa-solid fa-bag-shopping"></i> Your Order</h2>
        <div id="checkoutItems"></div>
        <div class="checkout-summary" id="checkoutSummary"></div>
      </section>

      <!-- RIGHT: Form -->
      <section class="checkout-form-wrap">
        <h2><i class="fa-solid fa-address-card"></i> Shipping & Payment</h2>
        <form id="checkoutForm" class="checkout-form1" novalidate>
          <div class="form-row">
            <div class="form-field">
              <label for="name">Full Name *</label>
              <input
                id="name"
                name="name"
                type="text"
                required
                maxlength="100"
              />
            </div>
            <div class="form-field">
              <label for="email">Email *</label>
              <input
                id="email"
                name="email"
                type="email"
                required
                maxlength="255"
              />
            </div>
          </div>

          <div class="form-row">
            <div class="form-field">
              <label for="phone">Phone *</label>
              <input
                id="phone"
                name="phone"
                type="tel"
                required
                pattern="[0-9]{10}"
                maxlength="10"
                placeholder="10-digit number"
              />
            </div>
            <div class="form-field">
              <label for="altPhone">Alternate Number</label>
              <input
                id="altPhone"
                name="altPhone"
                type="tel"
                pattern="[0-9]{10}"
                maxlength="10"
                placeholder="Optional"
              />
            </div>
          </div>

          <div class="form-field">
            <label for="address">Address *</label>
            <textarea
              id="address"
              name="address"
              rows="3"
              required
              maxlength="300"
            ></textarea>
          </div>

          <div class="form-row form-row-3">
            <div class="form-field">
              <label for="city">City *</label>
              <input
                id="city"
                name="city"
                type="text"
                required
                maxlength="80"
              />
            </div>
            <div class="form-field">
              <label for="pincode">Pincode *</label>
              <input
                id="pincode"
                name="pincode"
                type="text"
                required
                pattern="[0-9]{6}"
                maxlength="6"
              />
            </div>
            <div class="form-field">
              <label for="state">State *</label>
              <select id="state" name="state" required>
                <option value="">Select State</option>
                <option>Andhra Pradesh</option>
                <option>Assam</option>
                <option>Bihar</option>
                <option>Chhattisgarh</option>
                <option>Delhi</option>
                <option>Goa</option>
                <option>Gujarat</option>
                <option>Haryana</option>
                <option>Himachal Pradesh</option>
                <option>Jharkhand</option>
                <option>Karnataka</option>
                <option>Kerala</option>
                <option>Madhya Pradesh</option>
                <option>Maharashtra</option>
                <option>Odisha</option>
                <option>Punjab</option>
                <option>Rajasthan</option>
                <option>Tamil Nadu</option>
                <option>Telangana</option>
                <option>Uttar Pradesh</option>
                <option>Uttarakhand</option>
                <option>West Bengal</option>
              </select>
            </div>
          </div>

          <fieldset class="payment-group1">
            <legend>Payment Method *</legend>
            <label class="payment-option1">
              <input type="radio" name="payment" value="cod" checked />
              <span
                ><i class="fa-solid fa-money-bill-wave"></i> Cash on
                Delivery</span
              >
            </label>
            <label class="payment-option1">
              <input type="radio" name="payment" value="prepaid" />
              <span><i class="fa-solid fa-credit-card"></i> Prepaid</span>
            </label>
        </fieldset>

          <button type="submit" class="checkout-submit">
            <i class="fa-solid fa-lock"></i> Place Order
          </button>
        </form>
      </section>
    </main>

    <!-- Success modal -->
    <div class="modal-overlay" id="successModal">
      <div
        class="modal"
        style="max-width: 480px; padding: 40px; text-align: center"
      >
        <div style="font-size: 64px; color: #10b981; margin-bottom: 16px">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <h2 style="margin: 0 0 8px">Order Placed!</h2>
        <p id="successMsg" style="color: var(--muted); margin: 0 0 24px"></p>
        <a
          href="shop"
          class="checkout-submit"
          style="display: inline-block; text-decoration: none"
          >Continue Shopping</a
        >
      </div>
    </div>

    <div class="toast" id="toast"></div>

     <script src="{{asset('public/front/js/data.js')}}"></script>
    <script src="{{asset('public/front/js/checkout.js')}}"></script>
  
@endsection