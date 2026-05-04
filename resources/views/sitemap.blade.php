@section('title') Privacy Policy @endsection
@section('keywords') Privacy keywords @endsection
@section('description') Privacy Description @endsection
@section('canonical') Privacy canonical @endsection
@extends('component.layout')
@section('content')

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
  <link rel="stylesheet" href="{{ asset('public/front/css/sitemap.css') }}">

  <section class="sitemap">
    <!-- Main component -->
     <h1 class="sitemap-heading">Sitemap</h1>
    <div class="hv-wrapper">

      <!-- Key component -->
      <div class="hv-item">

        <div class="hv-item-parent">
          <p> Mount Jack </p>
        </div>

        <div class="hv-item-children">

          <div class="hv-item-child">
            <!-- Key component -->
            <div class="hv-item">

              <div class="hv-item-parent">
                <p> <a href="/" style="color:black; text-decoration:none">Home</a> </p>
              </div>

              <div class="hv-item-children">

                <div class="hv-item-child">
                  <p><a href="terms-&-condition" style="color:black; text-decoration:none">Terms & Condition</a>  </p>
                </div>


                <div class="hv-item-child">
                  <p> <a href="privacy" style="color:black; text-decoration:none">Privacy Policy</a> </p>
                </div>

                <div class="hv-item-child">
                  <p> <a href="cancellation" style="color:black; text-decoration:none">Cancellation Policy</a> </p>
                </div>

                <div class="hv-item-child">
                  <p> <a href="refund" style="color:black; text-decoration:none">Refund Policy</a> </p>
                </div>

                <div class="hv-item-child">
                  <p><a href="blog" style="color:black; text-decoration:none">Blog </a></p>
                </div>
                <div class="hv-item-child">
                  <p> <a href="career" style="color:black; text-decoration:none">Career</a> </p>
                </div>

                <div class="hv-item-child">
                  <p> <a href="offer" style="color:black; text-decoration:none">Offer</a> </p>
                </div>
              </div>

            </div>
          </div>


          <div class="hv-item-child">
            <p> <a href="about" style="color:black; text-decoration:none">About</a> </p>
          </div>

           <div class="hv-item-child">
            <p><a href="/" style="color:black; text-decoration:none"> Shop</a> </p>
          </div>

          <div class="hv-item-child">
            <p> <a href="contact" style="color:black; text-decoration:none">Contact</a> </p>
          </div>

          <div class="hv-item-child">
            <p> <a href="offer" style="color:black; text-decoration:none">Offer</a> </p>
          </div>

          <div class="hv-item-child">
            <p> <a href="track-order" style="color:black; text-decoration:none">Track Order</a> </p>
          </div>
        </div>


        

          
        </div>
      </div>

    </div>

  </section>

  <h1 class="note">Note:- This Page Open Only Big Size Like (laptop or Computer) Not Supported Small Device</h1>
  
@endsection