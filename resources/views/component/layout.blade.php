<!doctype html>
<html lang="en">

<head>
    <!-- Meta Tag Start -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <!-- Meta Tag End -->

    <!-- Link Start -->
    <link rel="canonical" href="@yield('canonical')">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.2/css/all.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css'>
    <link rel="stylesheet" href="{{ asset('public/front/css/navbar-1.css') }}">
    <link rel="stylesheet" href="{{ asset('public/front/css/footer.css') }}">

    <!-- Link End -->

    <!-- Extra Link start -->
    <title>@yield('title')</title>
    <link rel="icon" type="image/x-icon" href="{{asset('public/front/img/logo/icon.png')}}">
    <!-- Extra Link End -->
</head>

<body>

    <nav class="navbar navbar-expand-custom navbar-mainbg">
        <a class="navbar-brand navbar-logo" href="/"><img src="{{asset('public/front/img/logo/icon.png')}}" width="100px" alt=""></a>
        <button class="navbar-toggler" type="button" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="fas fa-bars text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <div class="hori-selector">
                    <div class="left"></div>
                    <div class="right"></div>
                </div>
                <li class="nav-item">
                    <a class="nav-link" href="/"><i class="fa-regular fa-house"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about"><i class="fa-solid fa-info"></i>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="shop"><i class="fa-solid fa-shop"></i>Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact"><i class="fa-regular fa-address-book"></i>Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="offer"><i class="fa-solid fa-percent"></i>Offer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="track-order"><i class="fa-regular fa-truck"></i>Track Order</a>
                </li>
            </ul>
        </div>
    </nav>

    @yield('content')

    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <a href="index.html"><img
                            src="https://logo-download.com/wp-content/data/images/2021/08/Levi_Strauss__Co.-Logo.png"
                            alt="" class="img-fluid logo-footer"></a>
                    <div class="footer-about">
                        <img src="{{asset('public/front/img/logo/icon.png')}}" alt="" style="width: 200px;
    
    margin-top: -52px;
    margin-bottom: 16px;">
        <p style="text-align: left !Important;margin: 0px !Important; font-size: 1.25em !Important;
            background-color: transparent;
    color: none;
    padding: 0px;
    border-radius: 0px;
    font-weight: 100;
    min-width: 0px;
    text-align: center;
    box-shadow: none;">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                            been
                            the industry's standard dummy text ever since the 1500s, </p>
                    </div>

                </div>
                <div class="col-md-3">
                    <div class="useful-link">
                        <h2>Useful Links</h2>
                        
                        <div class="use-links">
                            <li><a href="/"><i class="fa-solid fa-angles-right"></i> Home</a></li>
                            <li><a href="about"><i class="fa-solid fa-angles-right"></i> About Us</a></li>
                            <li><a href="shop"><i class="fa-solid fa-angles-right"></i> Shop</a></li>
                            <li><a href="contact"><i class="fa-solid fa-angles-right"></i> Contact</a></li>
                            <li><a href="offer"><i class="fa-solid fa-angles-right"></i> Offer</a></li>
                            <li><a href="track-order"><i class="fa-solid fa-angles-right"></i> Track Order</a></li>
                        </div>
                    </div>

                </div>
                <div class="col-md-3">
                    <div class="social-links">
                        <h2>Important Link</h2>
                        
                        <div class="use-links">
                            <li><a href="blog"><i class="fa-solid fa-angles-right"></i> Blog</a></li>
                            <li><a href="career"><i class="fa-solid fa-angles-right"></i> Career</a></li>
                            <li><a href="sitemap"><i class="fa-solid fa-angles-right"></i> Sitemap</a></li>
                            <li><a href="terms-&-condition"><i class="fa-solid fa-angles-right"></i> Terms & Condition</a></li>
                            <li><a href="privacy"><i class="fa-solid fa-angles-right"></i> Privacy Policy</a></li>
                            <li><a href="cancellation"><i class="fa-solid fa-angles-right"></i> Cancellation Policy</a></li>
                            <li><a href="refund"><i class="fa-solid fa-angles-right"></i> Refund Policy</a></li>

                        </div>
                    </div>


                </div>
                <div class="col-md-3">
                    <div class="address">
                        <h2>Address</h2>
                        
                        <div class="address-links">
                             <li><a href="tel:9629992434" style="text-decoration:none"><i class="fa-solid fa-phone"></i> +91-96299-92434</a></li>
                            <li><a href="mailto:support@mountjack.com" style="text-decoration:none"><i class="fa-solid fa-envelope"></i> support@mountjack.com</a></li>
                       
                            <li class="address1"><i class="fa-solid fa-location-dot"></i> No.63, MhavishnuNagar, Near FCI Godown,Angerplayam Road,, Tirupur, 641602</li>
                            </div>
                        <div class="social-icons" style="display:flex">
                            <li><a href=""><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href=""><i class="fa-brands fa-instagram"></i> </a></li>
                            <li><a href=""><i class="fa-brands fa-linkedin-in"></i></a></li>
                            <li><a href=""><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href=""><i class="fa-brands fa-whatsapp"></i></a></li>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </footer>
    <!-- footer section end -->
    <!-- footer copy right section start -->
    <section id="copy-right">
        <div class="copy-right-sec"><i class="fa-solid fa-copyright"></i>COPYRIGHT  <a href="/" style="color:white; text-decoration:none"> "Mount Jack"</a> 2026 All Rights Reserved. 


        </div>

    </section>

  <script src="https://kit.fontawesome.com/225391780a.js" crossorigin="anonymous"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/tilt.js/1.2.1/tilt.jquery.min.js'></script>
    <script src="{{asset('public/front/js/style.js')}}"></script>
    @stack('footer-scripts')

    <script>
        // ---------Responsive-navbar-active-animation-----------
        function test() {
            var tabsNewAnim = $('#navbarSupportedContent');
            var selectorNewAnim = $('#navbarSupportedContent').find('li').length;
            var activeItemNewAnim = tabsNewAnim.find('.active');
            var activeWidthNewAnimHeight = activeItemNewAnim.innerHeight();
            var activeWidthNewAnimWidth = activeItemNewAnim.innerWidth();
            var itemPosNewAnimTop = activeItemNewAnim.position();
            var itemPosNewAnimLeft = activeItemNewAnim.position();
            $(".hori-selector").css({
                "top": itemPosNewAnimTop.top + "px",
                "left": itemPosNewAnimLeft.left + "px",
                "height": activeWidthNewAnimHeight + "px",
                "width": activeWidthNewAnimWidth + "px"
            });
            $("#navbarSupportedContent").on("click", "li", function (e) {
                $('#navbarSupportedContent ul li').removeClass("active");
                $(this).addClass('active');
                var activeWidthNewAnimHeight = $(this).innerHeight();
                var activeWidthNewAnimWidth = $(this).innerWidth();
                var itemPosNewAnimTop = $(this).position();
                var itemPosNewAnimLeft = $(this).position();
                $(".hori-selector").css({
                    "top": itemPosNewAnimTop.top + "px",
                    "left": itemPosNewAnimLeft.left + "px",
                    "height": activeWidthNewAnimHeight + "px",
                    "width": activeWidthNewAnimWidth + "px"
                });
            });
        }
        $(document).ready(function () {
            setTimeout(function () { test(); });
        });
        $(window).on('resize', function () {
            setTimeout(function () { test(); }, 500);
        });
        $(".navbar-toggler").click(function () {
            $(".navbar-collapse").slideToggle(300);
            setTimeout(function () { test(); });
        });



        // --------------add active class-on another-page move----------
        jQuery(document).ready(function ($) {
            // Get current path and find target link
            var path = window.location.pathname.split("/").pop();

            // Account for home page with empty path
            if (path == '') {
                path = 'index.html';
            }

            var target = $('#navbarSupportedContent ul li a[href="' + path + '"]');
            // Add active class to target link
            target.parent().addClass('active');
        });




        </script>

</body>

</html>