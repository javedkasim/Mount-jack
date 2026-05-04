@section('title') Home @endsection
@section('keywords') Home Keywords @endsection
@section('description') Home Description @endsection
@section('canonical') Home canonical @endsection
@extends('component.layout')
@section('content')
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/Swiper/7.3.1/swiper-bundle.min.css'>
    <link rel="stylesheet" href="{{ asset('public/front/css/about.css') }}">
    <link rel="stylesheet" href="{{asset('public/front/css/styles.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/front/css/contact-new.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel="stylesheet" href="{{ asset('public/front/css/blog.css') }}">
    <!-- <link rel='stylesheet' href='https://unpkg.com/swiper/swiper-bundle.min.css'> -->
    <link rel="stylesheet" href="{{ asset('public/front/css/hero.css')}}">

    <style>
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: black !important;
            text-wrap: balance;
        }

        .card-footer {
            background-color: white !important;
        }

        .modal {
            display: block;
        }

        body {
            height: 100vh;
        }
    </style>

    <div id="app">
        <!-- Food slider container -->
        <div class="food-slider"
            style="background-image: url('{{ asset('public/front/img/bgdesign.png') }}'); background-repeat: no-repeat; background-position: center; background-size: cover;">
            <div class="swiper">
                <div class="swiper-wrapper">
                    <!-- configure slide color with "data-slide-bg-color" attribute -->
                    <div class="swiper-slide" data-swiper-autoplay="2000">
                        <!-- slide title wrap -->
                        <div class="food-slider-title" data-swiper-parallax="-130%">
                            <!-- slide title text -->
                            <div>
                                <h1 class="food-slider-title-text" style="font-size: 100px">Women</h1>
                            </div>
                        </div>
                        <!-- slide image wrap -->
                        <div class="food-slider-scale">
                            <!-- slide image -->
                            <img src="{{ asset('public/front/img/1.png') }}"
                                style="border-radius: 50%; width: 500px; height: 500px;" alt="women">
                        </div>
                    </div>
                    <!-- configure slide color with "data-slide-bg-color" attribute -->
                    <div class="swiper-slide" data-swiper-autoplay="2000">
                        <!-- slide title wrap -->
                        <div class="food-slider-title" data-swiper-parallax="-130%">
                            <!-- slide title text -->
                            <div>
                                <h1 class="food-slider-title-text" style="font-size: 100px">Men</h1>
                            </div>
                        </div>
                        <!-- slide image wrap -->
                        <div class="food-slider-scale">
                            <!-- slide image -->
                            <img src="{{ asset('public/front/img/2.png') }}"
                                style="border-radius: 50%; width: 500px; height: 500px;" alt="Men">
                        </div>
                    </div>
                    <!-- configure slide color with "data-slide-bg-color" attribute -->

                    <!-- configure slide color with "data-slide-bg-color" attribute -->
                    <div class="swiper-slide" data-swiper-autoplay="2000">
                        <!-- slide title wrap -->
                        <div class="food-slider-title" data-swiper-parallax="-130%">
                            <!-- slide title text -->
                            <div>
                                <h1 class="food-slider-title-text" style="font-size: 100px">Kids</h1>
                            </div>
                        </div>
                        <!-- slide image wrap -->
                        <div class="food-slider-scale">
                            <!-- slide image -->
                            <img src="{{ asset('public/front/img/4.png') }}"
                                style="border-radius: 50%; width: 500px; height: 500px;" alt="Kids">
                        </div>
                    </div>
                </div>
                <!-- right/next navigation button -->
                <div class="food-slider-button-prev food-slider-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 350 160 90">
                        <g class="food-slider-svg-wrap">
                            <g class="food-slider-svg-circle-wrap">
                                <circle cx="42" cy="42" r="40"></circle>
                            </g>
                            <path class="food-slider-svg-arrow"
                                d="M.983,6.929,4.447,3.464.983,0,0,.983,2.482,3.464,0,5.946Z">
                            </path>
                            <path class="food-slider-svg-line" d="M80,0H0"></path>
                        </g>
                    </svg>
                </div>
                <!-- left/previous navigation button -->
                <div class="food-slider-button-next food-slider-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 350 160 90">
                        <g class="food-slider-svg-wrap">
                            <g class="food-slider-svg-circle-wrap">
                                <circle cx="42" cy="42" r="40"></circle>
                            </g>
                            <path class="food-slider-svg-arrow"
                                d="M.983,6.929,4.447,3.464.983,0,0,.983,2.482,3.464,0,5.946Z">
                            </path>
                            <path class="food-slider-svg-line" d="M80,0H0"></path>
                        </g>
                    </svg>
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination food-slider-pagination"></div>
                <div class="autoplay-progress">
                    <svg viewBox="0 0 48 48">
                        <circle cx="24" cy="24" r="20"></circle>
                    </svg>
                    <span></span>
                </div>
            </div>
        </div>
    </div>

    <h1 style="text-align:center; color: black; margin: 20px 0; font-size: 45px;">About Us</h1>

    <section class="about1">
        <div class="container-about">
            <div class="circle-about"></div>
            <h1 style="color: black">Wrap Text Around a Circle</h1>
            <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                industry's
                standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to
                make a
                type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting,
                remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets
                containing
                Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including
                versions
                of Lorem Ipsum.
            </p>
        </div>
    </section>


    <div class="breacrumb-section" style="display: none;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12" style="display:flex; justify-content:space-between">
                    <div class="breadcrumb-text">
                        <!--<a href="#"><i class="fa fa-home"></i> Home</a>-->
                        <!--<span>Lether</span>-->
                    </div>
                    <div style="display:flex; margin-top:1%"> <button class="icon-btn" id="wishlistBtn"
                            aria-label="Wishlist">
                            <i class="fa-regular fa-heart"></i>
                            <span class="badge" id="wishlistCount">0</span>
                        </button>
                        <button class="icon-btn" id="cartBtn" aria-label="Cart">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span class="badge" id="cartCount">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- HERO -->

    <h2 style="text-align:center; color: black; margin: 20px 0 0 0; font-size: 45px;">Shop</h2>

    <!-- FILTERS -->
    <section class="filters" style="display: none;">
        <div class="category-filters" id="categoryFilters">
            <button class="chip active" data-cat="all">
                <i class="fa-solid fa-layer-group"></i> All
            </button>
            <button class="chip" data-cat="men">
                <i class="fa-solid fa-mars"></i> Men
            </button>
            <button class="chip" data-cat="women">
                <i class="fa-solid fa-venus"></i> Women
            </button>
            <button class="chip" data-cat="kid">
                <i class="fa-solid fa-child"></i> Kids
            </button>
        </div>

        <div class="price-filter">
            <label for="priceRange">
                Max Price: <span id="priceValue">₹2000</span>
            </label>
            <input type="range" id="priceRange" min="300" max="2000" value="2000" step="50" />
        </div>

        <div class="sort-filter">
            <select id="sortSelect">
                <option value="default">Sort: Featured</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
                <!-- <option value="rating">Top Rated</option> -->
            </select>
        </div>
    </section>

    <!-- PRODUCTS -->
    <main class="products" id="productsGrid"></main>
    <a href="shop"
        style="width: 120px;display: block; margin: auto; text-decoration:none; border-radius: 8px;">
        <button style="width: 100%;background: #000; font-weight: 700; padding: 10px 20px; color: #fff;border-radius: 8px;">
            View All
        </button>
    </a>


    <!-- QUICK VIEW MODAL -->
    <div class="modal-overlay" id="quickViewModal">
        <div class="modal">
            <button class="modal-close" id="modalClose" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="modal-content" id="modalContent"></div>
        </div>
    </div>

    <!-- DRAWER (Cart / Wishlist) -->
    <div class="drawer-overlay" id="drawerOverlay"></div>
    <aside class="drawer" id="drawer" aria-hidden="true">
        <header class="drawer-header">
            <h2 id="drawerTitle"><i class="fa-solid fa-bag-shopping"></i> Cart</h2>
            <button class="drawer-close" id="drawerClose" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </header>
        <div class="drawer-body" id="drawerBody"></div>
        <footer class="drawer-footer" id="drawerFooter"></footer>
    </aside>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox" aria-hidden="true">
        <button class="lightbox-close" id="lightboxClose" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <button class="lightbox-nav prev" id="lightboxPrev" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <img class="lightbox-img" id="lightboxImg" alt="" />
        <button class="lightbox-nav next" id="lightboxNext" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
        <div class="lightbox-counter" id="lightboxCounter"></div>
    </div>

    <!-- TOAST -->
    <div class="toast" id="toast"></div>

    <div class="container">
        <h2 style="font-size: 45px; text-align: center; color: black; margin: 20px 0 0 0;">Our Happy Custmers</h2>
        <div class="stats-row">
            <div class="stat"><span class="num">50K+</span><span class="lbl">Happy customers</span></div>
            <div class="stat"><span class="num">120</span><span class="lbl">Pieces in catalogue</span></div>
            <div class="stat"><span class="num">280</span><span class="lbl">GSM heavyweight</span></div>
            <div class="stat"><span class="num">4.8★</span><span class="lbl">Avg. rating</span></div>
        </div>
    </div>

    <h2 style="font-size: 45px; text-align: center; color: black; margin: 40px 0 20px 0;">Client's Reviews</h2>

    <div class="wrapper">
        <section class="embla" aria-label="Testimonials carousel">
            <div class="embla__viewport">
                <div class="embla__container">

                    <div class="embla__slide">
                        <article class="card1">
                            <div class="avatar">
                                <img alt="Juliet Elliott"
                                    src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80">
                            </div>
                            <p class="quote">"Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia
                                odio sem nec elit. Donec id elit non mi porta gravida at eget metus."</p>
                            <p class="cite">- Juliet Elliott, Cyclist</p>
                        </article>
                    </div>

                    <div class="embla__slide">
                        <article class="card1">
                            <div class="avatar">
                                <img alt="Katie Kookaburra"
                                    src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80">
                            </div>
                            <p class="quote">"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed posuere
                                consectetur est at lobortis. Nullam id dolor id nibh ultricies vehicula ut id elit."</p>
                            <p class="cite">- Katie Kookaburra, Cyclist</p>
                        </article>
                    </div>

                    <div class="embla__slide">
                        <article class="card1">
                            <div class="avatar">
                                <img alt="Alison Tetrick"
                                    src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=400&q=80">
                            </div>
                            <p class="quote">"Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia
                                odio sem nec elit. Aenean eu leo quam. Pellentesque ornare sem lacinia quam."</p>
                            <p class="cite">- Alison Tetrick, Cyclist</p>
                        </article>
                    </div>

                    <div class="embla__slide">
                        <article class="card1">
                            <div class="avatar">
                                <img alt="Taylor Rider" src="https://i.pravatar.cc/400?img=32">
                            </div>
                            <p class="quote">"Curabitur blandit tempus porttitor. Integer posuere erat a ante venenatis
                                dapibus posuere velit aliquet. Etiam porta sem malesuada magna mollis."</p>
                            <p class="cite">- Taylor Rider, Cyclist</p>
                        </article>
                    </div>

                    <div class="embla__slide">
                        <article class="card1">
                            <div class="avatar">
                                <img alt="Morgan Gravel" src="https://i.pravatar.cc/400?img=47">
                            </div>
                            <p class="quote">"Maecenas sed diam eget risus varius blandit sit amet non magna. Vestibulum id
                                ligula porta felis euismod semper. Donec ullamcorper nulla non metus."</p>
                            <p class="cite">- Morgan Gravel, Cyclist</p>
                        </article>
                    </div>

                </div>
            </div>

            <div class="embla__controls" aria-label="Carousel controls">
                <button class="embla__btn embla__btn--prev" type="button" aria-label="Previous testimonial">
                    <span aria-hidden="true" class="chev chev--left"></span>
                </button>

                <div class="embla__dots" role="tablist" aria-label="Choose testimonial"></div>

                <button class="embla__btn embla__btn--next" type="button" aria-label="Next testimonial">
                    <span aria-hidden="true" class="chev chev--right"></span>
                </button>
            </div>

            <p id="emblaStatus" class="sr-only" aria-live="polite"></p>
        </section>
    </div>

    <section class="faq">
        <h2 style="font-size: 45px; text-align: center; color: black; margin: 20px 0 0 0;">FAQs - Frequently Asked Questions
        </h2>

        <div class="wrapper-faq">

            <div class="container-faq">
                <div class="question-faq">
                    How do I verify my email?
                </div>
                <div class="answercont-faq">
                    <div class="answer-faq-faq">
                        Click the link in the verification email from verify@codepen.io (be sure to check your spam folder
                        or other
                        email tabs if it's not in your inbox).

                        Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for
                        your
                        CodePen account.<br><br>
                    </div>
                </div>
            </div>

            <div class="container-faq">
                <div class="question-faq">
                    How do I verify my email?
                </div>
                <div class="answercont-faq">
                    <div class="answer-faq-faq">
                        Click the link in the verification email from verify@codepen.io (be sure to check your spam folder
                        or other
                        email tabs if it's not in your inbox).

                        Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for
                        your
                        CodePen account.<br><br>
                    </div>
                </div>
            </div>

            <div class="container-faq">
                <div class="question-faq">
                    How do I verify my email?
                </div>
                <div class="answercont-faq">
                    <div class="answer-faq-faq">
                        Click the link in the verification email from verify@codepen.io (be sure to check your spam folder
                        or other
                        email tabs if it's not in your inbox).

                        Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for
                        your
                        CodePen account.<br><br>
                    </div>
                </div>
            </div>

            <div class="container-faq">
                <div class="question-faq">
                    How do I verify my email?
                </div>
                <div class="answercont-faq">
                    <div class="answer-faq-faq">
                        Click the link in the verification email from verify@codepen.io (be sure to check your spam folder
                        or other
                        email tabs if it's not in your inbox).

                        Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for
                        your
                        CodePen account.<br><br>
                    </div>
                </div>
            </div>

            <div class="container-faq">
                <div class="question-faq">
                    How do I verify my email?
                </div>
                <div class="answercont-faq">
                    <div class="answer-faq-faq">
                        Click the link in the verification email from verify@codepen.io (be sure to check your spam folder
                        or other
                        email tabs if it's not in your inbox).

                        Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for
                        your
                        CodePen account.<br><br>
                    </div>
                </div>
            </div>

        </div>
        <br>
    </section>
    <br>

    <h2 style="font-size: 45px; text-align: center; color: black; margin: 0 0 -20px 0;">Get in Touch</h2>

    <section class="contact_wrapper">
        <div class="contact_info">
            <h1 class="title">
                Contact Info
            </h1>

            <ul class="icons_wrapp">
                <li>
                    <div class="icon">
                        <i class="fa-solid fa-location-dot" style="font-size:20px"></i>
                    </div>
                    <div class="text">
                        No.63, MhavishnuNagar, Near FCI Godown,Angerplayam Road, Tirupur, 641602
                    </div>
                </li>
                <li>
                    <div class="icon">
                        <a href="mailto:support@mountjack.com" style="color:white; text-decoration:none">
                            <i class="fa-regular fa-envelope" style="font-size:20px"></i></a>
                    </div>
                    <div class="text">
                        <a href="mailto:support@mountjack.com"
                            style="color:white; text-decoration:none">support@mountjack.com</a>
                    </div>
                </li>
                <li>
                    <div class="icon">
                        <a href="tel:+91-96299-92434" style="color:white; text-decoration:none">
                            <i class="fa-solid fa-phone" style="font-size:20px"></i></a>
                    </div>
                    <div class="text">
                        <a href="tel:+91-96299-92434" style="color:white; text-decoration:none">+91-96299-92434</a>
                    </div>
                </li>
            </ul>

            <ul class="soci_wrap">
                <li>
                    <a href="#">
                        <i class="fa-brands fa-facebook" style="font-size: 27px;"></i>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fa-brands fa-instagram" style="font-size: 27px;"></i>

                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fa-brands fa-whatsapp" style="font-size:27px;"></i>

                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fa-brands fa-youtube" style="font-size:27px"></i>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fa-brands fa-linkedin" style="font-size: 27px;"></i>

                    </a>
                </li>
            </ul>
        </div>

        <div class="contact_msg">
            <h2 class="title">
                Send a Message
            </h2>

            <div class="form_fild">
                <div class="input_group w_50">
                    <input type="text" class="input" required />
                    <label class="placeholder">First Name</label>
                </div>

                <div class="input_group w_50">
                    <input type="text" class="input" required />
                    <label class="placeholder">Last Name</label>
                </div>

                <div class="input_group w_50">
                    <input type="text" class="input" required />
                    <label class="placeholder">Email Address</label>
                </div>

                <div class="input_group w_50">
                    <input type="tel" class="input" required />
                    <label class="placeholder">Mobile Number</label>
                </div>

                <div class="input_group w_100">
                    <textarea class="input input_textarea " rows="6" required></textarea>
                    <label class="placeholder textarea">Write your message here...</label>
                </div>

                <div class="input_group">
                    <input type="submit" class="btn" value="Send" />
                </div>

            </div>

        </div>

    </section>

    <section class="front-blog">
        <div class="content-container">
            <div class="front-blog-top">
                <h1 style="font-size: 45px; text-align: center; color: black; margin: -35px 0 0 0;">Our Blog</h1>
            </div>
            <div class="front-blog-list">
                <a class="front-blog-item article-blog" href="blog-details">
                    <div class="front-blog-item-thumbnail article__thumbnail"
                        style="background-image: url('{{asset('public/front/img/extra_image/blog1.jpg')}}');     background-size: cover;
                                                                                                                                                                                                                                    background-repeat: no-repeat;">
                    </div>
                    <div class="front-blog-item-content article__body">
                        <div>
                            <h2 class="article__title" style="color: white !important;">Embrace the Summer Vibes</h2>
                        </div>
                        <div class="article__excerpt">
                            <p>Summer is more than just a season — it’s a feeling. The long sunny days, refreshing drinks,
                                beach outings, and relaxed vibes make it one of the most loved times of the year....</p>
                        </div>
                        <footer class="article__footer">
                            <span class="article__date">Apr 25, 2026</span>
                            <div class="footer__readmore">
                                <span class="footer__readmore-text">Read more</span>
                                <span class="footer__readmore-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </footer>
                    </div>
                </a>
                <a class="front-blog-item article-blog" href="blog-details">
                    <div class="front-blog-item-thumbnail article__thumbnail"
                        style="background-image: url('{{asset('public/front/img/extra_image/blog2.jpg')}}');     background-size: cover;
                                                                                                                                                                                                                                    background-repeat: no-repeat;">
                    </div>
                    <div class="front-blog-item-content article__body">
                        <div>
                            <h2 class="article__title" style="color: white !important;">The Importance of Choosing the Right Clothes</h2>
                        </div>
                        <div class="article__excerpt">
                            <p>Clothes are not just about covering the body — they reflect personality, mood, and style. The
                                right outfit can boost confidence and leave a lasting impression....</p>
                        </div>
                        <footer class="article__footer">
                            <span class="article__date">Apr 22, 2026</span>
                            <div class="footer__readmore">
                                <span class="footer__readmore-text">Read more</span>
                                <span class="footer__readmore-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </footer>
                    </div>
                </a>
                <a class="front-blog-item article-blog" href="blog-details">
                    <div class="front-blog-item-thumbnail article__thumbnail"
                        style="background-image: url('{{asset('public/front/img/extra_image/blog3.jpg')}}'); background-size: cover;
                                                                                                                                                                                                                                    background-repeat: no-repeat;">
                    </div>
                    <div class="front-blog-item-content article__body">
                        <div>
                            <h2 class="article__title" style="color: white !important;">Why T-Shirts Are Everyone’s Favorite</h2>
                        </div>
                        <div class="article__excerpt">
                            <p>T-shirts are one of the most popular clothing items across the world. Simple, comfortable,
                                and versatile — they have become a wardrobe essential for people of all ages....</p>
                        </div>
                        <footer class="article__footer">
                            <span class="article__date">Apr 18, 2026</span>
                            <div class="footer__readmore">
                                <span class="footer__readmore-text">Read more</span>
                                <span class="footer__readmore-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </footer>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <br>

    <script>
        window.PAGE = "home";
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const blogItems = document.querySelectorAll(".front-blog-item");

            blogItems.forEach(item => {
                item.addEventListener("mouseenter", () => {
                    blogItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.querySelector(".article__thumbnail").style.opacity = "0.5";
                        }
                    });
                });

                item.addEventListener("mouseleave", () => {
                    blogItems.forEach(otherItem => {
                        otherItem.querySelector(".article__thumbnail").style.opacity = "1";
                    });
                });
            });
        });
    </script>

    <script src="{{asset('public/front/js/data.js')}}"></script>
    <script src="{{asset('public/front/js/app.js')}}"></script>
    <script src='https://unpkg.com/embla-carousel/embla-carousel.umd.js'></script>
    <script src="{{asset('public/front/js/script.js')}}"></script>

    <script src="https://kit.fontawesome.com/225391780a.js" crossorigin="anonymous"></script>
    <script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>
    <script src='https://unpkg.com/swiper/swiper-bundle.min.js'></script>
    <!-- <script src='https://cdn.jsdelivr.net/gh/YT-PixelPerfectLabs/Youtube-Floating-Button/dist/script.js?1'></script> -->
    <script src="{{asset('public/front/js/hero.js')}}"></script>

@endsection