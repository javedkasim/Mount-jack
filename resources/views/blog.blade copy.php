@extends('component.layout')
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
  <link rel="stylesheet" href="https://public.codepenassets.com/css/normalize-5.0.0.min.css">
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>

  <link rel="stylesheet" href="{{ asset('front/css/blog.css') }}">
  
  <section class="front-blog">
    <div class="content-container">
      <div class="front-blog-top">
        <h2 class="front-blog-title dec-title"><span><i class="bi bi-journal-text"></i></span> Latest Posts</h2>
        <a class="btn-Fx" href="#"><span>View Blog <i class="bi bi-arrow-right"></i></span></a>
      </div>
      <div class="front-blog-list">
        <a class="front-blog-item article-blog" href="#">
          <div class="front-blog-item-thumbnail article__thumbnail"
            style="background-image: url('https://emilandersson.com/storage/blog-thumbnails/01JQ1PMBK9TZ02ECBAMG4ZGWYF.webp')">
          </div>
          <div class="front-blog-item-content article__body">
            <div>
              <h3 class="article__title">Is CDN Solutions Still Relevant?</h3>
            </div>
            <div class="article__excerpt">
              <p>In the fast-paced world of web development, performance is everything. Users expect lightning-fast,
                seamless experiences, and search engines reward optimized we...</p>
            </div>
            <footer class="article__footer">
              <span class="article__date">Mar 23, 2025</span>
              <div class="footer__readmore">
                <span class="footer__readmore-text">Read more</span>
                <span class="footer__readmore-arrow">
                  <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </footer>
          </div>
        </a>
        <a class="front-blog-item article-blog" href="#">
          <div class="front-blog-item-thumbnail article__thumbnail"
            style="background-image: url('https://emilandersson.com/storage/blog-thumbnails/01JPYS2JN0EAM6HDZ704MD17V8.webp')">
          </div>
          <div class="front-blog-item-content article__body">
            <div>
              <h3 class="article__title">10 Best Web Development Stacks</h3>
            </div>
            <div class="article__excerpt">
              <p>When it comes to building a website, choosing the right web development stack is like picking the best
                ingredients for your signature dish. You want a blend tha...</p>
            </div>
            <footer class="article__footer">
              <span class="article__date">Mar 22, 2025</span>
              <div class="footer__readmore">
                <span class="footer__readmore-text">Read more</span>
                <span class="footer__readmore-arrow">
                  <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </footer>
          </div>
        </a>
        <a class="front-blog-item article-blog" href="#">
          <div class="front-blog-item-thumbnail article__thumbnail"
            style="background-image: url('https://emilandersson.com/storage/blog-thumbnails/01JPXM7VX6CXKVZ8YRAZ1M05EN.webp')">
          </div>
          <div class="front-blog-item-content article__body">
            <div>
              <h3 class="article__title">Laravel &gt; Github &gt; Hostinger</h3>
            </div>
            <div class="article__excerpt">
              <p>Setting up a Laravel development environment, managing your code with GitHub, and deploying it
                effortlessly through Hostinger can sound daunting, but it doesn’t...</p>
            </div>
            <footer class="article__footer">
              <span class="article__date">Mar 18, 2025</span>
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