@section('title') Track Order @endsection
@section('keywords') Track Order keywords @endsection
@section('description') Track Order Description @endsection
@section('canonical') Track Order canonical @endsection
@extends('component.layout')
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

  <link rel="stylesheet" href="{{ asset('public/front/css/tracking.css') }}">

  <!-- <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css"> -->

  <div class="wrap"> <!--main container-->
    <div class="gift-card-box"> <!--white area which holda the card & UI-->
      <div class="confirmation"> <!--section only seen after card is sent-->
        <!--the ring and check mark-->
        <svg class="all-good" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
          <circle class="path circle" fill="none" stroke="#777" stroke-width="6" stroke-miterlimit="10" cx="65.1"
            cy="65.1" r="62.1" />
          <polyline class="path check" fill="none" stroke="#777" stroke-width="6" stroke-linecap="round"
            stroke-miterlimit="10" points="100.2,40.2 51.5,88.8 29.8,67.5 " />
        </svg>
        <!--message to say say it was successful-->
        <p class="success">Right on! Send another?</p>
      </div>
      <!--card iteself - parent container-->
      <div class="card">
        <!--design for the card front. Bg image is in the css-->
        <div class="front">
          <!--logo container-->
          <div class="front-logo-cnt">
            <!--apple logo-->
            <!-- <img src="{{asset('public/front/img/order.jfif')}}" alt="" class="order-img"> -->
          </div>
        </div>
        <!--design for the back of the card-->
        <div class="back">
          <!--input fields-->
          <form class="form" autocomplete="off" novalidate>
            <h3 class="order">Please Enter your Order Id and check Where is your order right now </h3>
            <fieldset>
              <label for="card-holder">Order Id</label>
              <input type="text" placeholder="Enter your Order Id" class="input-card-info" maxlength="30" />
            </fieldset>

          </form>
        </div>
      </div>
      <!--buttons parent-->
      <div class="button-cnt">
        <!--initial button-->
        <button id="btn-card-flip" class="primary-cta btn">Enter Order Id</button>
        <!--the two buttons which appear once card is flipped-->
        <button id="close" class="secondary-cta secondary-cta--done hidden btn">Close</button>
        <button id="btn-card-send" class="secondary-cta secondary-cta--send hidden btn">Search</button>
      </div>
    </div>
  </div>


  <section class="track root">
    <figure>
      <img src="https://photos.melorra.com/fit-in/1024x1024/dev/catalogue/images/ET/OPT/580/C16PET09F_P_580.jpg" alt="">
      <figcaption>
        <h4>Some Jewellery Name</h4>
        <h6>Category</h6>
        <h2>₹ 23,456</h2>
      </figcaption>
    </figure>
    <div class="order-track">
      <div class="order-track-step">
        <div class="order-track-status">
          <span class="order-track-status-dot"></span>
          <span class="order-track-status-line"></span>
        </div>
        <div class="order-track-text">
          <p class="order-track-text-stat">Order Received</p>
          <span class="order-track-text-sub">21st November, 2019</span>
        </div>
      </div>
      <div class="order-track-step">
        <div class="order-track-status">
          <span class="order-track-status-dot"></span>
          <span class="order-track-status-line"></span>
        </div>
        <div class="order-track-text">
          <p class="order-track-text-stat">Order Processed</p>
          <span class="order-track-text-sub">21st November, 2019</span>
        </div>
      </div>
      <div class="order-track-step">
        <div class="order-track-status">
          <span class="order-track-status-dot"></span>
          <span class="order-track-status-line"></span>
        </div>
        <div class="order-track-text">
          <p class="order-track-text-stat">Manufracturing In Progress</p>
          <span class="order-track-text-sub">21st November, 2019</span>
        </div>
      </div>
      <div class="order-track-step">
        <div class="order-track-status">
          <span class="order-track-status-dot"></span>
          <span class="order-track-status-line"></span>
        </div>
        <div class="order-track-text">
          <p class="order-track-text-stat">Order Dispatched</p>
          <span class="order-track-text-sub">21st November, 2019</span>
        </div>
      </div>
      <div class="order-track-step">
        <div class="order-track-status">
          <span class="order-track-status-dot"></span>
          <span class="order-track-status-line"></span>
        </div>
        <div class="order-track-text" style="display: flex;
      flex-direction: column;
      align-items: start;">
          <p class="order-track-text-stat">Order Deliverd</p>
          <span class="order-track-text-sub">21st November, 2019</span>
        </div>
      </div>
    </div>
  </section>
@endsection