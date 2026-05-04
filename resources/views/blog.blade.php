@section('title') Our Blog @endsection
@section('keywords') Our Blog keywords @endsection
@section('description') Our Blog Description @endsection
@section('canonical') Our Blog canonical @endsection
@extends('component.layout')
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

  <link rel="stylesheet" href="{{ asset('public/front/css/blog.css') }}">
  
  <!--{{asset('public/front/img/blog/summer.jpeg')}}-->

  <section class="front-blog">
    <div class="content-container">
      <div class="front-blog-top">
        <h1 style="color:black; font-size: 40px;">Our Blog</h1>
      </div>
      <div class="front-blog-list">
        <a class="front-blog-item article-blog" href="blog-details">
          <div class="front-blog-item-thumbnail article__thumbnail"
            style="background-image: url('{{asset('public/front/img/extra_image/blog1.jpg')}}');     background-size: cover;
    background-repeat: no-repeat;">
          </div>
          <div class="front-blog-item-content article__body">
            <div>
              <h2 class="article__title">Embrace the Summer Vibes</h2>
            </div>
            <div class="article__excerpt">
              <p>Summer is more than just a season — it’s a feeling. The long sunny days, refreshing drinks, beach outings, and relaxed vibes make it one of the most loved times of the year....</p>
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
              <h2 class="article__title">The Importance of Choosing the Right Clothes</h2>
            </div>
            <div class="article__excerpt">
              <p>Clothes are not just about covering the body — they reflect personality, mood, and style. The right outfit can boost confidence and leave a lasting impression....</p>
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
              <h2 class="article__title">Why T-Shirts Are Everyone’s Favorite</h2>
            </div>
            <div class="article__excerpt">
              <p>T-shirts are one of the most popular clothing items across the world. Simple, comfortable, and versatile — they have become a wardrobe essential for people of all ages....</p>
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
@endsection