@extends('component.layout')
@section('content')
  <link rel="stylesheet" href="{{asset('public/front/css/styles.css')}}" />

<style>
    .card-footer{
        background-color: white !important;
    }
    
    .modal{
        display: block;
    }
    
    body{
        height:100vh;
    }
</style>

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12" style="display:flex; justify-content:space-between">
                    <div class="breadcrumb-text">
                        <!--<a href="#"><i class="fa fa-home"></i> Home</a>-->
                        <!--<span>Lether</span>-->
                    </div>
                    <div style="display:flex; margin-top:1%"> <button class="icon-btn" id="wishlistBtn" aria-label="Wishlist">
          <i class="fa-regular fa-heart"></i>
          <span class="badge" id="wishlistCount">0</span>
        </button>
        <button class="icon-btn" id="cartBtn" aria-label="Cart">
          <i class="fa-solid fa-bag-shopping"></i>
          <span class="badge" id="cartCount">0</span>
        </button></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->


    <script
      src="https://kit.fontawesome.com/225391780a.js"
      crossorigin="anonymous"
    ></script>
 
   
      
       
    
    <!-- HERO -->
    <header class="hero">
      <h1>Premium Leather</h1>
      <p>Comfort meets style — for everyone.</p>
    </header>

    <!-- FILTERS -->
    <section class="filters">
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
        <input
          type="range"
          id="priceRange"
          min="300"
          max="2000"
          value="2000"
          step="50"
        />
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

    <script src="{{asset('public/front/js/data.js')}}"></script>
    <script src="{{asset('public/front/js/app.js')}}"></script>
 
<script>
  
</script>

@endsection