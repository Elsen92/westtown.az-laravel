
@extends('front.layouts.front')

@section('content')

<div class="card-filter-detail">
    <div class="filter-detail-container">
        <div class="detail-slider-side">
            <div class="swiper mySwiperslider">
                <div class="swiper-wrapper">
                  <div class="swiper-slide selected" data-month="January"><img src="./assets/images/swiper1.PNG" alt=""></div>
                  <div class="swiper-slide" data-month="June"><img src="./assets/images/Artboard 4.png" alt=""></div>
                  <div class="swiper-slide" data-month="September"><img src="./assets/images/Untitled-4.jpg" alt=""></div>
                </div>
                <div class="swiper-pagination"></div>
                <!-- Ay seçimi -->
              </div>
              <div class="month-slider-filter">
                <button class="month-button" data-month="June">Mərtəbə planı</button>

                <button class="month-button" data-month="January">Mənzil planı</button>
                <button class="month-button" data-month="September">Ümumi plan</button>
                <!-- Diğer aylar için gerekli düğmeleri buraya ekleyebilirsiniz -->
              </div>
        </div>

        <div class="detail-right-side">
            <div class="detail-right-innner">
              <h4><span> 1 otaqlı </span> <span>51.27 m² </span> </h4>


                <ul class=" detail-text">
                    <li> <span>Zal</span> <span>17.82 m²</span></li>
                    <li> <span>Mətbəxt</span> <span>11.5 m²</span></li>
                    <li> <span>Holl</span> <span>7.78 m²</span></li>
                    <li> <span>SQ</span> <span>5.01 m²</span></li>
                    <li> <span>Eyvan</span> <span>1.54 m²</span></li>
                </ul>
                <ul class="detail-text-down">
                <li><span>Ümumi Sahə</span> <span>51.75 m²</span></li>
                <li><span>İç Sahə</span> <span>43.79 m²</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>


<!-- include header -->
<script src="./assets/js/header.js"></script>
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

  <!-- inner card slider control -->

<script>// slider for click get image

    var swiper = new Swiper(".mySwiperslider", {
      slidesPerView: 1, // Display one slide at a time
      spaceBetween: 30,
      freeMode: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });

    // Ay düğmelerini seçme
    var monthButtons = document.querySelectorAll(".month-button");

    // Ay düğmelerine tıklama olayını ekleme
    monthButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        // Seçili düğme rengini sıfırlama
        monthButtons.forEach(function (btn) {
          btn.classList.remove("selected");
        });

        // Seçilen düğmeye mavi rengi ekleme
        this.classList.add("selected");

        var selectedMonth = this.getAttribute("data-month");

        // Slaytları filtreleme
        swiper.slides.forEach(function (slide) {
          var slideMonth = slide.getAttribute("data-month");

          if (slideMonth === selectedMonth || selectedMonth === "All") {
            slide.style.display = "flex"; // Slaytı görünür yap
          } else {
            slide.style.display = "none"; // Slaytı gizle
          }
        });

        // Swiper yeniden başlatma
        swiper.update();
      });
    });

    // Set the first button as selected by default
    monthButtons[0].classList.add("selected");</script>

@endsection
