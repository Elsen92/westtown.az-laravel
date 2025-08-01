@extends('front.layouts.front')

@section('content')
  <div class="head-section">
    <div class="head-container">
      <div class="head-left">
        <h1>{{$card->title}}</h1>
        <nav>
          <ul>
            <li><a href="#about-project">Layihə haqqında </a></li>
            <li><a href="#location">Ünvan</a></li>
            <li><a href="#general-plan">Mənzil planları</a></li>
            <li><a href="#construction ">Tikinti haqqında</a></li>
            <li><a href="#office">Satış ofisi</a></li>

          </ul>
        </nav>

      </div>
      <div class="head-right">
        <div class="project-logo">
          <div class="project-logo-inner">
        <img src="{{asset('storage/'.$card->logo)}}" alt="">
      </div>
        <div class="logo-icon">
          <a href=""> <i class="fa-solid fa-location-dot"></i> </a>

        </div>
        </div>
        <div class="image-lazy">
        <h4>Otaq sayı</h4>
        <div class="image-lazy-inner">
          <p>studiya</p>

          <p>1k</p>

          <p>2k</p>

          <p>3k+</p>
        </div>
        </div>
      </div>
    </div>
  </div>

  <div class="first-slider">

    <div class="swiper mySwiper slider-1">
      <h2 class="slider-heading">{{$card->title}}</h2>

      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="./assets/images/FOTO5.png" alt=""></div>
        <div class="swiper-slide"> <img src="./assets/images/FOTO3.png" alt=""> </div>
        <div class="swiper-slide"> <img src="./assets/images/FOTO6.png" alt=""> </div>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>


  </div>

  <!-- about project section -->
  <div class="about-container">
    <div id="about-project">
      <div class="about-up">
        <h3>Layihə haqqında</h3>
        <p>{{$card->description}}</p>
      </div>
      <div class="about-down">
        <div class="about-down-left">
          <div class="img-card">
            <img src="./assets/images/dfg.png" alt="">
            <div class="img-content">
              <h3>1 hektar</h3>
              <p>Yaşıllıq zonası</p>
            </div>
          </div>
          <div class="img-card">
            <img src="./assets/images/photo2.png" alt="">
            <div class="img-content">
              <h3>500-dən çox</h3>
              <p>Həmisəyaşıl ağac</p>
            </div>
          </div>
        </div>
        <div class="about-down-right">
          <div class="img-card2">
            <img src="./assets/images/1-13 (1).png" alt="">
            <div class="img-content">
              <h3>500-dən çox</h3>
              <p>Həmisəyaşıl ağac</p>
            </div>
          </div>
          <div class="img2-text">
            <div class="text-left">
              <h3> Bina</h3>
              <p>{{$card->project_count}}</p>
            </div>
            <div class="text-right">
              <h3>Blok</h3>
              <p>{{$card->block_count}}</p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- location section -->
  <div class="location-container">
    <div id="location">
      <h3>İNFRASTRUKTUR</h3>
      <div class="project-map">
        <div class="map-jugaad">
          <div id="map"></div>
      </div>
      </div>
    </div>
  </div>

  <!-- ADVANTAGES section -->
  <div class="adv-container">
    <div class="advantages">
      <h3>Üstünlüklər</h3>
{{--@dd($card->benefits)--}}
      <div class="tab-sliders">
        <div class="tabs-up">
          <div class="tabs">
              @foreach($benefits_type as $type)
            <div class="tab  {{$type->id}}">{{$type->title}}</div>
              @endforeach
          </div>
          <div class="slider-nav">
            <button class="prev-button">&#10094;</button>
            <button class="next-button">&#10095;</button>
          </div>
        </div>

        <div class="slider tab-slider">
          <div class="slider-content">
              @foreach($card->benefits as $benefit)
            <div class="slide {{$benefit->benefits_type_id}}">
              <div class="img-card">
                <img src="{{asset('storage/'.$benefit->image)}}" alt="">
                <div class="img-content">
                  <h3>{{$benefit->title}}</h3>
                  <p>{{$benefit->description}}</p>
                </div>
              </div>
            </div>
              @endforeach
          </div>
        </div>

      </div>

    </div>
  </div>

  <!-- General plan -->
  <div class="general-plan-container" id="general-plan">
    <div class="general-plan">
      <h2>Ümumi plan</h2>
  <!-- Swiper -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
          <div class="plan-hidden gen-plan-hidden-img1" >
        <div class="btn-korpus"><button>X</button> <span> Bina 1.1.1 <p> <span>Ümumi plan</span> <span>Bina 1.1.1</span></p> </span> </div>

        <div class="hidden-plan-img">
        <img src="./assets/images/slider2.webp" alt="">
      </div>
      </div>

      <div class="gen-plan-img">

        <div class="icon4 icons-div"><i class="fa-solid fa-bus"></i></div>
        <div class="icon5 icons-div"><i class="fa-solid fa-volleyball"></i></div>
        <div class="icon6 icons-div"><i class="fa-sharp fa-solid fa-shop"></i></div>
        <div class="plan1-div plans-div"><span>1.1.1 </span> <span> В продаже
        </span></div>
        <a href="#" class="target-plan"></a>
        <div class="card plan-building1" style="width: 20rem; height: 25rem;">
          <div class="card-body">
            <p class="card-text"><span>Daxili kredit imkanlı</span> <span>təhvil vaxtı 2024</span></p>
            <h5 class="card-title"> Bina 9</h5>
            <p class="countofbild">Blok 2</p>
          </div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><p>1 otaqlı</p> <span>51.27 m2</span></li>
            <li class="list-group-item"><p>2 otaqlı</p> <span>79.27 m2</span></li>
            <li class="list-group-item"><p>3 otaqlı</p> <span>101.3 m2</span></li>

          </ul>
        </div>
        <!-- <div class="plan2-div plans-div"><span>1.2.1</span> <span> В продаже -->
        <a href="#" class="target-plan2"></a>
        <div class="card  plan-building2" style="width: 20rem; height: 25rem;">
          <div class="card-body">
            <p class="card-text"><span>Daxili kredit imkanlı</span> <span>təhvil vaxtı 2024</span></p>
            <h5 class="card-title"> Bina 10</h5>
            <p class="countofbild">Blok 2</p>
          </div>
          <hr>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><p>1 otaqlı</p> <span>51.27 m2</span></li>
            <li class="list-group-item"><p>2 otaqlı</p> <span>79.27 m2</span></li>
            <li class="list-group-item"><p>3 otaqlı</p> <span>101.3 m2</span></li>

          </ul>

        </div>
         <a href="#" class="target-plan3"></a>
         <div class="card  plan-building3" style="width: 20rem; height: 25rem;">
          <div class="card-body">
            <p class="card-text"><span>Daxili kredit imkanlı</span> <span>təhvil vaxtı 2024</span></p>
            <h5 class="card-title"> Bina 11</h5>
            <p class="countofbild">Blok 3</p>
          </div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><p>1 otaqlı</p> <span>51.27 m2</span></li>
            <li class="list-group-item"><p>2 otaqlı</p> <span>79.27 m2</span></li>
            <li class="list-group-item"><p>3 otaqlı</p> <span>101.3 m2</span></li>

          </ul>

        </div>
      </div>
    </div>
      <div class="swiper-slide">Slide 2</div>
      <div class="swiper-slide">Slide 3</div>
    </div>


   <!-- Add the navigation buttons here -->
   <div class="buttons-swiper">
    <button class="custom-prev-button custom-prev-button2"> <i class="fa-solid fa-angle-left"></i> </button>
  <button class="custom-next-button custom-next-button2"><i class="fa-solid fa-angle-right"></i></button>
  </div>


  </div>



    </div>
  </div>

   <!-- filter -->

   <div class="filter-room-general">
    <div class="container filter-tab mt-4">
      <!-- Tab Wrapper -->
      <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="option1-tab" data-toggle="tab" href="#option1" role="tab" aria-controls="option1" aria-selected="true">Mərtəbə planı</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="option2-tab" data-toggle="tab" href="#option2" role="tab" aria-controls="option2" aria-selected="false">Obyekt planı</a>
        </li>
      </ul>

      <!-- Tab Content -->
      <div class="tab-content" id="myTabContent">
        <!-- Option 1 Content -->
        <div class="tab-pane fade show active" id="option1" role="tabpanel" aria-labelledby="option1-tab">

          <div>
            <div class="container container-filter-rooms">
            <div class="filters  fil-cont">
                <div class="filtre-buttons">
                    <button data-filter="sıfır"  onclick="toggleFilter('sıfır')"><span> holl </span></button>
                    <button data-filter="birOda"  onclick="toggleFilter('birOda')"><span>  1</span></button>
                    <button data-filter="ikiOda"  onclick="toggleFilter('ikiOda')"><span>  2</span></button>
                    <button data-filter="ucOda" onclick="toggleFilter('ucOda')"><span>  3</span></button>
                    <button data-filter="dortOda" onclick="toggleFilter('dortOda')"><span>  4+</span></button>
                </div>
                <!-- <button class="filtre-btn" onclick="filtrele()">Filtrele</button> -->
                <p id="sayiGostermeAlani"></p>

                <div class="cardlar card-left-side">
                    @if($card->houses)
                    @foreach($card->houses->where('$type',App\Enums\Options::HOUSE->value) as $house)
                    <div class="card" data-odasayisi="{{$house->room}}" onclick="gosterKart(this)">
                      <div class="left-side-img">
                        <div class="room-area">
                          <p class="p-in">
                            {{$house->area}}
                         <span> mərtəbə </span></p>
                          <p class="p-in">{{$house->block->block}} <span>blok</span></p>
                          <p class="p-in">{{$house->floor}} <span>mertebe</span></p>

                        </div>
                          <div class="plan-img">
                        <img src="{{asset('storage/'.$house->image)}}" alt="">
                      </div>
                      </div>
                      <div class="left-side-content">
                        <p>{{$house->price}}</p>
                      </div>
                       <p class="description">
                        <span>Квартал Строгино</span>
                        <span>{{$house->area}}</span>
                        <a class="des" href="./carddetail2.html" onclick="showHiddenDetail(this)">detail</a></p>

                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            <div class="card-right-side"  id="rightSide">

                <div id="selectedCardDetails" class="card-description"></div>
            </div>
            </div>

          </div>
        </div>
        <!-- Option 2 Content -->


        <div class="tab-pane fade" id="option2" role="tabpanel" aria-labelledby="option2-tab">
          <div>
            <div class="container container-filter-rooms">
              <div class="container  obyekt-filter">
                <div class="left">
                  <div class="card" onclick="showCard(1)">
                  <p>Obyekt 1</p>
                  <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(2)">
                    <p>Obyekt 2</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(3)">
                    <p>Obyekt 3</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(4)">
                    <p>Obyekt 4</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(5)">
                    <p>Obyekt 5</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(6)">
                    <p>Obyekt 6</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(7)">
                    <p>Obyekt 7</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <div class="card" onclick="showCard(8)">
                    <p>Obyekt 8</p>
                    <img src="./assets/images/1room.PNG" alt="">
                  </div>
                  <!-- Burada daha fazla kart ekleyebilirsiniz -->
                </div>
                <div class="right" id="displayedCard">
                  <div class="card-content" id="card1-content" style="display: none;">

                    <p>Obyekt 1</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>

                  </div>
                  <div class="card-content" id="card2-content" style="display: none;">
                    <p>Obyekt 2</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card3-content" style="display: none;">
                    <p>Obyekt 3</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card4-content" style="display: none;">
                    <p>Obyekt 4</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card5-content" style="display: none;">
                    <p>Obyekt 5</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card6-content" style="display: none;">
                    <p>Obyekt 6</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card7-content" style="display: none;">
                    <p>Obyekt 7</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <div class="card-content" id="card8-content" style="display: none;">
                    <p>Obyekt 8</p>
                    <div>
                      <img src="./assets/images/1room.PNG" alt="">
                    </div>
                    <div class="obj-down">
                      <div class="obj-down-left">leftt</div>
                      <div class="obj-down-right"><a href="./object-card.html">Detail</a> </div>
                    </div>
                  </div>
                  <!-- Burada daha fazla kart içeriği ekleyebilirsiniz -->
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </div>


    </div>

<!-- calculator section -->
 <!-- calculator section00 -->
 <div class="calculator-container">
  <div class="calculator">
    <div class="row justify-content-around my-5">
      <div class="left-side col-12 col-md-6 ">
          <h2>
              Daxili Kredit Kalkulyatoru  </h2>
          <form action="#">
              <div class="for-select-area">
                  <div class="row justify-content-evenly">
                      <div class="col-6 for-select">
                          <label for="room">Otaq sayı seçin</label>
                          <select name="room" onchange="_changeRoom(this)" id="room"><option value="1" selected="">1 Otaqlı</option><option value="2" null="">2 Otaqlı</option><option value="3" null="">3 Otaqlı</option></select>
                      </div>
                      <div class="col-6 for-select">
                          <label for="room">Sahə seçin</label>
                          <select name="area" onchange="_selectArea(this)" id="area"><option data-area="51.27" selected="" value="1">51.27 m²</option><option data-area="58.46" null="" value="2">58.46 m²</option><option data-area="59.94" null="" value="3">59.94 m²</option><option data-area="60.49" null="" value="4">60.49 m²</option><option data-area="64.78" null="" value="5">64.78 m²</option></select>
                      </div>
                  </div>
                  <div class="border-area"></div>
                  <div class="row down-select-area">

                      <div class="col-12 col-sm-12 col-lg-6 select-area">
                          <div class="for-select-border">
                              <label>İlkin ödəniş, faiz</label>
                              <select name="percent" onchange="_changePercent(this)" id="percent"><option data-area="30" selected="" value="1">30%</option><option data-area="40" null="" value="2">40%</option><option data-area="50" null="" value="3">50%</option><option data-area="75" null="" value="4">75%</option><option data-area="90" null="" value="5">90%</option><option data-area="100" null="" value="6">100%</option></select>
                          </div>
                      </div>

                      <div class="col-12 col-sm-12 col-lg-6 select-area">
                          <div class="for-select-border">
                              <label> Müddət </label>
                              <select name="month" onchange="_changeMonth(this)" id="month"><option data-area="12" selected="" value="1">12 Ay</option><option data-area="18" null="" value="2">18 Ay</option><option data-area="24" null="" value="3">24 Ay</option></select>
                          </div>
                      </div>
                      <div class="col-12 col-sm-12 col-lg-12 select-area">
                          <div class="for-select-border">
                              <p class="first-p">Evin qiyməti</p>
                              <p id="homePrice">93824.10</p>
                          </div>
                      </div>

                  </div>
                  <div class="for-button">
                      <button onclick="hesabla()" type="button">
                          Hesabla
                      </button>
                  </div>
              </div>
          </form>
      </div>
      <div class="right-side col-12 col-md-5">
          <div class="price-side">
              <p class="montlhy-payment">Aylıq ödəniş</p>

              <div class="cost-area">
                  <img src="../src/photos/Vector (10).png" alt="">
                  <p id="paymentByMonth" class="mx-auto">0</p>
              </div>

              <div class="border-area"></div>

              <div class="price-place">
                  <div class="initial-payment">
                      <span>İlkin ödəniş</span>
                      <p id="initialPaymet">28,147.23</p>
                  </div>
                  <div class="total-payment">
                      <span>Ödəniş müddəti</span>
                      <p id="monthPeriod">12 Ay</p>
                  </div>
              </div>
          </div>
      </div>
  </div>
  </div>


  </div>
<!-- project slider -->
<div class="slider-projects">
  <h2 id="construction">Tikinti haqqında</h2>
<div class="slider-project-container">
  <div class="live-camera">
  <div class="live-cam">
    <img src="./assets/images/live-cam.jpg" alt="">
   <i class="fa-solid fa-play"></i>
  </div>
  </div>
  <div class="swiper mySwiperSlider">
    <div class="month-slider-filter">
      <button class="month-button" data-month="January">January</button>
      <button class="month-button" data-month="June">June</button>
      <button class="month-button" data-month="September">September</button>
      <!-- Diğer aylar için gerekli düğmeleri buraya ekleyebilirsiniz -->
    </div>
    <div class="swiper-wrapper">
      <div class="swiper-slide" data-month="January"><img src="./assets/images/ghj.png" alt="">
        <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
          January
      </p> <p class="project-card-title c-base0 year_0iqZr">
          2023
      </p>
    </div>
      </div>
      <div class="swiper-slide" data-month="January"><img src="./assets/images/dfgh (2).png" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        January
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="January"><img src="./assets/images/jjk.png" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        January
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="January"><img src="./assets/images/others.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        January
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="September"><img src="./assets/images/others2.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        September
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="September"><img src="./assets/images/others3.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        September
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="September"><img src="./assets/images/others2.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        September
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="January"><img src="./assets/images/others.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        January
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="June"><img src="./assets/images/others2.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        June
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="June"><img src="./assets/images/others.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        June
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="June"><img src="./assets/images/others.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        June
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
      <div class="swiper-slide" data-month="September"><img src="./assets/images/others.webp" alt="">  <div class="date_9rlql"><p class="project-card-title c-base0 month_0hAxJ">
        September
    </p> <p class="project-card-title c-base0 year_0iqZr">
        2023
    </p>
  </div></div>
    </div>
    <div class="swiper-pagination"></div>
  </div>

</div>
</div>

 <!-- map section -->
 <div class="map-cont">
 <div id="office" class="map-container">
  <div class="map-card">
    <img src="./assets/images/hg.png" alt="">
    <div class="img-cont1">
      <h3>{{$card->title}} satış ofisi</h3>
      <p>{{$card->address}}</p>
    </div>
    <div class="img-cont2">
      <ul>
        <li>
          <p>Əlaqə nömrəsi</p>
          <p>{{$card->phone}}</p>
        </li>
        <li>
          <p>İş saatları</p>
          <div class="tel-text">
            <p>{{$card->worked}} </p>
            <!-- <p>Вс с 11:00 до 17:00</p> -->
          </div>
        </li>
        <li>
          <p>Email:</p>
          <p> {{$card->email}}</p>
        </li>
      </ul>
    </div>
    <button> Satış ofisində qeydiyyatdan keçin </button>
  </div>
 {{$card->iframe}}
</div>
</div>
  <!-- other projects -->
  <x-component-items/>




<!-- form section -->
<div class=" form-container-main">
  <div class="form-inside">
  <div class="form-container">
      <h3>Görüş üçün qeydiyyat</h3>
    <form>
      <div class="form-group">
        <label for="name">Ad</label>
        <input type="text" id="name" name="name" placeholder=" Adınızı daxil edin  ">
      </div>
      <div class="form-group">
        <label for="phone"> Əlaqə nömrəsi  </label>
        <input type="text" id="phone" name="phone" placeholder="+7 XXX XXX XX XX ">
      </div>
      <div class="form-group">
        <button type="submit">Göndər</button>
      </div>
      <p class="terms-cond">Düyməni klikləməklə,<a href="">məxfilik siyasətini</a> qəbul edir və şəxsi
        məlumatların istifadəsinə razılıq verirsiniz</p>

    </form>

  </div>
  <div class="shape-container">
<img src="./assets/images/form-img.PNG" alt="">
  </div>
</div>
</div>
@endsection


