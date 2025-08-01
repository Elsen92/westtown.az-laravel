<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/x-icon" href="{{asset('storage/'.'icon-site.webp')}}">

    <title>West Town</title>
</head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

<!--home css-->
<link rel="stylesheet" href="{{asset('assets/css/home.css?v='.time())}}">
<!-- font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:ital@0;1&family=Montserrat:wght@200;300&family=Poppins:wght@200;300&display=swap" rel="stylesheet">
<!-- swiper -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .swiper-slide {
        font-size: 18px;
        height: auto;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
        padding: 30px;
    }
    .slider{
        grid-template-columns:none!important;
    }
    .slider-container .inner_content{
        display: flex;
        justify-content: space-between;
    }
        .container{
            max-width: 1920px;
            padding: 0 35px;
            margin: 0 auto;
        }
.fit-content {
    display: flex;
    margin: 0 auto;
    justify-content: space-between;
    /* align-items: center; */
}
.fit-wrapper {
    display: block;
    width: 35%;
}
.fit-item {
    height: 47vh;
    padding-top: 1.5rem;
    /*padding-left: 2.4rem;*/
    /*opacity: .3;*/
    transition: all .3s ease;
    /* background: red; */
    margin: 2px 0;
}
.benefit-index {
    font-family: "Gilroy",sans-serif;
    font-size: 1.6rem;
    line-height: 2rem;
    color: #f6d1c0;
}
.benefit-title {
    margin-bottom: 2.4rem;
    font-family: "Prosto One",sans-serif;
    font-size: 2rem;
    line-height: 3rem;
    color: #f8f3ed;
}
.benefit-description {
    font-size: 1rem;
    line-height: 1.2rem;
    color: #8d939d;
    /* opacity: 0; */
}
.image-wrapper {
    height: 75vh;
    width: 60%;
    position: sticky;
    top: 20%;
    /* background-color: red; */
}
.image-wrapper .swiper-slide{
    padding:30px 0 30px 30px;
}
.image-slider.swiper {
    z-index: 2;
}

.swiper-vertical>.swiper-wrapper {
    flex-direction: column;
}
.fit-container {
    padding: 6rem 0;
    background-color: #161921;
    /* border-bottom-right-radius: 1.2rem; */
    /* border-bottom-left-radius: 1.2rem; */
}
.fit-container .container{
    max-width:91%;
    padding:0;
}
.swiper-wrapper {
    /* position: relative; */
    width: 100%;
    height: 100%;
    z-index: 1;
    display: flex;
}
.image-slide{
    width: 100%;
    height: 100%;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    border-radius: 30px;

}
.image-slides{
    display: flex;
    flex-direction: column;
    position: relative;
}
.image-wrappers{
    width: 100%;
    height: 100%;
}
.image-wrappers .swiper-slide{
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    /* background-color: #8d939d; */
}
.div{
    width: 100%;
    height: 1000px;
}
@media  (max-width: 1000px) {
    /* .fit-content{
        flex-direction: column;
        align-items: center;
    }
    .fit-wrapper{
        width: 100%;
        display: flex;
        overflow: scroll;
    }
    .fit-item{
        width: 47%;
        height: 300px;
    } */
    .fit-container{
        display: none;
    }
}
@media  (min-width: 1000px) {
    .home-benef-cont{
        display:none;
    }
}
</style>
<!--responsive-->
<link rel="stylesheet" href="{{asset( 'assets/css/responsive.css?v='.time())}}">

<body>
<header>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg  fixed-top">
        <div class="container-fluid">
            <div class="header-logo">
                <a href="/" class="logo1"> <img src="{{asset('assets/images/df.png')}} " alt=""></a>
                <a href="/" class="logo2"> <img src="{{asset('assets/images/logowest.webp')}} " alt=""> </a>
            </div>

            <div class="responsive-icons ">
             <li><div id="icon" class="icon" style="background-image: url({{asset('assets/images/firstslider.jpg')}})">
{{--                            @foreach(config('app.languages') as $lang)--}}
                            {{--                            <span> Ru </span> <i class="fa-solid fa-arrow-down"></i>--}}
{{--                            @endforeach--}}
                            <select onchange="location = this.value;" class="language-dropdown" style="background: transparent; color:white; border:none;">
                                @foreach(config('app.languages') as $lang)
                                    <option value="{{route('language-url',$lang)}}" @if($lang==app()->getLocale()) selected @endif>{{$lang}}</option>
                                @endforeach
                            </select>
                        </div>
{{--                        <div id="options" class="options">--}}
{{--                            <a data-value="tr-TR">Tr</a>--}}
{{--                            <a data-value="en-US">Eng</a>--}}
{{--                        </div>--}}
                    </li>

                <a href="tel:*1006"><i class="fa-solid fa-phone"></i></a>
                <button
                    class="navbar-toggler"
                    type="button"
                    data-mdb-toggle="collapse"
                    data-mdb-target="#navbarExample01"
                    aria-controls="navbarExample01"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarExample01">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @foreach($head as $h)
                    <li class="nav-item active">
                        <a class="nav-link" aria-current="page" href="{{$h->url}}">{{$h->name}}</a>
                    </li>
                    @endforeach


                </ul>
                <ul class="header-right">
                    <li class="language"><div id="icon" class="icon" style="background-image: url({{asset('assets/images/firstslider.jpg')}})">
{{--                            @foreach(config('app.languages') as $lang)--}}
                            {{--                            <span> Ru </span> <i class="fa-solid fa-arrow-down"></i>--}}
{{--                            @endforeach--}}
                            <select onchange="location = this.value;" class="language-dropdown" style="background: transparent; color:white; border:none;">
                                @foreach(config('app.languages') as $lang)
                                    <option value="{{route('language-url',$lang)}}" @if($lang==app()->getLocale()) selected @endif>{{$lang}}</option>
                                @endforeach
                            </select>
                        </div>
{{--                        <div id="options" class="options">--}}
{{--                            <a data-value="tr-TR">Tr</a>--}}
{{--                            <a data-value="en-US">Eng</a>--}}
{{--                        </div>--}}
                    </li>
                    <li class="header-num" ><a href="tel:*1006"><i class="fa-solid fa-phone"></i> *1006  </a></li>
           
                </ul>
            </div>
        </div>
    </nav>
    <!-- Navbar -->

    <!-- Background image -->
    <!-- Swiper -->
    <div class="swiper mySwiper7">
        <div class="swiper-wrapper">
            @foreach($sliders as $slider)
            <div class="swiper-slide">
                <img src="{{asset('storage/'.$slider->slider_img)}}" alt="">
                <div class="slider-bottom">
                    <div class="slider-bottom-left">
                        <h3 >{{$slider->title}}</h3>
                        <p>{{$slider->text}}</p>
                    </div>
                    <div class="slider-bottom-right">
                        <button><a href="{{$slider->button_url}}">{{$slider->button_text}} </a>   </button>
                    </div>
                </div>
            </div>
            @endforeach


    </div>

    <!-- Custom Navigation Buttons -->
    <div class="buttons-swiper">
        <button class="custom-prev-button"> <i class="fa-solid fa-angle-left"></i> </button>
        <button class="custom-next-button"><i class="fa-solid fa-angle-right"></i></button>
    </div>
    </div>
</header>


<!-- cards -->
<x-company/>


<!-- <section class="slider slider-container">
  <div class="swiper-scrollbar"></div>
</div>
<div class="slides">
  <div class="slide">
    <div class="inner_content" style="display: flex; justify-content: space-between;">
      <div class="p">
        <span>01</span>
          <p class="p-scroll">Parkinq ərazisi </p>
          <p>500 yerlik yerüstü və 1000 yerlik yeraltı dayanacaq
            ərazisi</p>
      </div>
      <div class="scroll-img">
        <img src="./assets/images/1-3 (1).png" alt="">
      </div>
    </div>
  </div>
  <div class="slide">
    <div class="inner_content">
      <div class="p">
        <span>02</span>
        <p class="p-scroll"> Uşaq baxçası və məktəb
        </p>
        <p>500 nəfərlik məktəb və 300 nəfərlik bağça fəaliyət göstərəcək </p>
    </div>
    <div class="scroll-img">
      <img src="./assets/images/4-17.png" alt="">
    </div>
    </div>
  </div>
  <div class="slide">
    <div class="inner_content">
      <div class="p">
        <span>03</span>
        <p class="p-scroll" > Ekoloji cəhətdən təmiz</p>
        <p>500-dən çox həmişəyaşıl ağac, 1 hektarlıq yaşıllıq zonas</p>
    </div>
    <div class="scroll-img">
      <img src="./assets/images/3-6.png" alt="">
    </div>
    </div>
  </div>
  <div class="slide">
    <div class="inner_content">
      <div class="p">
        <span>04</span>
        <p class="p-scroll">İdman fəaliyyəti üçün imkanlar</p>
        <p>Fitness mərkəzi, futbol və tennis meydançası, qaçış
          və velosiped zolağı </p>
    </div>
    <div class="scroll-img">
      <img src="./assets/images/5-7 (2).png" alt="">
    </div>
    </div>
  </div>
  <div class="slide">
    <div class="inner_content">
      <div class="p">
        <span>05</span>
        <p class="p-scroll"> Təhlükəsizlik tədbirlər</p>
        <p>7\24 mühafizə, yanğına qarşı müdafiə və hasarlanmış həyət</p>
    </div>
    <div class="scroll-img">
      <img src="./assets/images/4-15 (1).png" alt="">
    </div>
    </div>
  </div>
  <div class="slide">
    <div class="inner_content">
      <div class="p">
        <span>06</span>
        <p class="p-scroll">  Keyfiyyətli tikinti məhsulları</p>
        <p>İsti və soyuğa davamlı izolyasiya, nəmlənməyə qarşı
          fasad</p>
    </div>
    <div class="scroll-img">
      <img src="./assets/images/5-12.png" alt="">
    </div>
    </div>
  </div>
</div>
</section>
 -->
<!-- calculator section00 -->

<!-- <section id="home-benefits"> -->
<div class="home-benef-cont" id="home-benef-cont">
    <div class="home-benefits" id="home-benefits" >
        <div class="swiper home-benefits-text-slider">
            <div class="swiper-wrapper">
                @foreach( $scroll as $index=>$scrol)
                <div class="swiper-slide">
                    <div class="home-benefits-text-slider-item">
                        <div class="home-benefit-head">
                            <div class="home-benefit-head-context">
                                <span class="home-benefit-head-title">0{{$index+1}}</span>
                                <div class="home-benefit-head-context-title"><span>{{$scrol->title}}</span></div>
                                <div class="home-benefit-head-context-title-text"><span>{{$scrol->text}}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

        </div>

        <div class="swiper home-benefits-image-slider">
            <div class="swiper-wrapper">
                @foreach( $scroll as $scrol)
                <div class="swiper-slide">
                    <img src=" {{asset('storage/'.$scrol->slider_img)}}" alt="">
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>


<div class="fit-container">
    <div class="container">
        <div class="fit-content">
            <div class="fit-wrapper">
                 @foreach( $scroll as $index=>$scrol)
                    <div data-id="{{$index}}" class="fit-item"><span class="benefit-index">
                            0{{$index+1}}
                        </span>
                        <div class="benefit-title">{{$scrol->title}}</div>
                        <div class="benefit-description">{{$scrol->text}}</div>
                    </div>
                  @endforeach
            </div>
            <div class="image-wrapper">
                <div class="image-wrappers">
                    <div class="swiper-wrapper image-slides" style="transition-duration: 300ms;">
                      @foreach( $scroll as $scrol)  
                        <div class="swiper-slide">
                            <div class="image-slide "
                                style="background-image: url('{{asset('storage/'.$scrol->slider_img)}}');">
                            </div>
                        </div>
                        
                       @endforeach

                    </div> 
                </div>
            </div>
        </div>
    </div>
</div> 


<!-- </section> -->
<!--<div class="calculator-container" id="calculator-container">-->
<!--    <div class="calculator">-->
<!--                                    <h2 class="hidden-cal">{{static_get(51)}}</h2>-->

<!--        <div class="row justify-content-around my-5">-->

<!--            <div class="left-side col-12 col-md-6 ">-->
<!--                <h2>{{static_get(51)}}</h2>-->
<!--                <form action="#">-->
<!--                    <div class="for-select-area">-->
<!--                        <div class="row justify-content-evenly">-->
<!--                            <div class="col-6 for-select">-->
<!--                                <label for="room">Otaq sayı seçin</label>-->
<!--                                <select name="room" onchange="_changeRoom(this)" id="room"><option value="1" selected="">1 {{static_get(36)}}</option><option value="2" null="">2 {{static_get(36)}}</option><option value="3" null="">3 {{static_get(36)}}</option></select>-->
<!--                            </div>-->
<!--                            <div class="col-6 for-select">-->
<!--                                <label for="room">{{static_get(37)}}</label>-->
<!--                                <select name="area" onchange="_selectArea(this)" id="area"><option data-area="51.27" selected="" value="1">51.27 m²</option><option data-area="58.46" null="" value="2">58.46 m²</option><option data-area="59.94" null="" value="3">59.94 m²</option><option data-area="60.49" null="" value="4">60.49 m²</option><option data-area="64.78" null="" value="5">64.78 m²</option></select>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="border-area"></div>-->
<!--                        <div class="row down-select-area">-->

<!--                            <div class="col-12 col-sm-12 col-lg-6 select-area">-->
<!--                                <div class="for-select-border">-->
<!--                                    <label>{{static_get(38)}}</label>-->
<!--                                    <select name="percent" onchange="_changePercent(this)" id="percent"><option data-area="30" selected="" value="1">30%</option><option data-area="40" null="" value="2">40%</option><option data-area="50" null="" value="3">50%</option><option data-area="75" null="" value="4">75%</option><option data-area="90" null="" value="5">90%</option><option data-area="100" null="" value="6">100%</option></select>-->
<!--                                </div>-->
<!--                            </div>-->

<!--                            <div class="col-12 col-sm-12 col-lg-6 select-area">-->
<!--                                <div class="for-select-border">-->
<!--                                    <label>{{static_get(39)}} </label>-->
<!--                                    <select name="month" onchange="_changeMonth(this)" id="month"><option data-area="12" selected="" value="1">12 {{static_get(40)}}</option><option data-area="18" null="" value="2">18 Ay</option><option data-area="24" null="" value="3">24 Ay</option></select>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="col-12 col-sm-12 col-lg-12 select-area">-->
<!--                                <div class="for-select-border">-->
<!--                                    <p class="first-p">{{static_get(41)}}</p>-->
<!--                                    <p id="homePrice">93824.10</p>-->
<!--                                </div>-->
<!--                            </div>-->

<!--                        </div>-->
<!--                        <div class="for-button">-->
<!--                            <button onclick="hesabla()" type="button">-->
<!--                                {{static_get(42)}}-->
<!--                            </button>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </form>-->
<!--            </div>-->
<!--            <div class="right-side col-12 col-md-5">-->
<!--                <div class="price-side">-->
<!--                    <p class="montlhy-payment">{{static_get(57)}}</p>-->

<!--                    <div class="cost-area">-->
<!--                        <img src="../src/photos/Vector (10).png" alt="">-->
<!--                        <p id="paymentByMonth" class="mx-auto">0</p>-->
<!--                    </div>-->

<!--                    <div class="border-area"></div>-->

<!--                    <div class="price-place">-->
<!--                        <div class="initial-payment">-->
<!--                            <span>{{static_get(58)}}</span>-->
<!--                            <p id="initialPaymet">28,147.23</p>-->
<!--                        </div>-->
<!--                        <div class="total-payment">-->
<!--                            <span>{{static_get(59)}}</span>-->
<!--                            <p id="monthPeriod">12 {{static_get(40)}}</p>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->


<!--</div>-->

<!-- form section -->
{{--<div class=" form-container-main">--}}
{{--    <div class="form-inside">--}}
{{--        <div class="form-container">--}}
{{--            <h3>Görüş üçün qeydiyyat</h3>--}}
{{--            <form>--}}
{{--                <div class="form-group">--}}
{{--                    <label for="name">Ad</label>--}}
{{--                    <input type="text" id="name" name="name" placeholder=" Adınızı daxil edin  ">--}}
{{--                </div>--}}
{{--                <div class="form-group">--}}
{{--                    <label for="phone"> Əlaqə nömrəsi  </label>--}}
{{--                    <input type="text" id="phone" name="phone" placeholder="+7 XXX XXX XX XX ">--}}
{{--                </div>--}}
{{--                <div class="form-group">--}}
{{--                    <button type="submit">Göndər</button>--}}
{{--                </div>--}}
{{--                <p class="terms-cond">Düyməni klikləməklə, <a href=""> məxfilik siyasətin</a> qəbul edir və şəxsi--}}
{{--                    məlumatların istifadəsinə razılıq verirsiniz.</p>--}}

{{--            </form>--}}

{{--        </div>--}}
{{--        <div class="shape-container">--}}
{{--            <img src="./assets/images/foto-01.png" alt="">--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

<div id="gel"></div>
<x-contact/>
<!-- news container -->
<div class="news" id="news">
    <div class="news-container">
        <div class="news-head">
            <h3>{{static_get(72)}} </h3> <div><a href="{{ route('allnews') }}">{{$statics->where('id',43)->first()->title}} <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z"/>
                    </svg>  </a>

            </div>

        </div>

        <div class="swiper mySwipernews news-swip">
            <div class="swiper-wrapper">
                @foreach($news as $model )
                <div class="swiper-slide">
                    <img class="slide-image"  src="{{asset('storage/'.$model->news_img)}}" alt="">
                    <a href="{{route('show', ['new'=> $model->id])}}">
                        <h5>{{$model->news_title}}</h5>
                        <div class="news-down">
                            <p class="swiper-date" > {{translated_date('d',$model->news_date) }}  <span> . {{ translated_date('M',$model->news_date)}}</span></p>
                            <p class="swiper-year" >{{translated_date('Y',$model->news_date)}}</p>
                        </div>
                    </a>
                </div>
                @endforeach

            </div>

        </div>
        <div class="swiper-button-container">
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="hidden-all-news">
            <a href="{{ route('allnews') }}">{{static_get(73)}}</a>
        </div>
    </div>
</div>

<!-- footer -->
<footer class="footer-index" style="background-color:rgb(44, 126, 202) ; " >
    <div class="footer-inner" style="background-color:rgb(44, 126, 202) ; " >

        <div class="footer-top">
            <div class="logo">
                <a href="#"><img src="{{asset('assets/images/df.png')}}" alt=""> </a>
                
            </div>
            <div class="social-icons">
              <a href="mailto: info@westtown.az" class="icon"> <i class="fa-solid fa-comment"></i>{{static_get(48)}} </a>
                <a href="tel:*1006" class="icon"><i class="fa-solid fa-phone"></i>{{static_get(49)}} </a>


            </div>
        </div>

        <div class="footer-middle">
            <div class="left-column">
                <div class="num-adr">
                    <p>{{static_get(50)}} *1006</p>
                    <p> <p>{{static_get(74)}} {{static_get(80)}}</p></p>
                </div>
                 <div class="social-icons">
                    <a href="https://www.facebook.com/profile.php?id=100089390315584" class="icon">   <i class="fa-brands fa-facebook"></i> <span>Facebook </span></a>
                    <!--<a href="#" class="icon"><i class="fa-brands fa-youtube"></i></a>-->
                    <a href="https://instagram.com/westtown.az?igshid=MzRlODBiNWFlZA==" class="icon"><i class="fa-brands fa-instagram"></i><span> İnstagram</span></a>
                    <a href="https://t.me/" class="icon">  <i class="fa-brands fa-telegram"></i><span>Telegram </span></a>

                </div>
            </div>
            <div class="right-column">
                <ul class="column-1">
                  @foreach($menus as $menu)
                    <li><a href="{{$menu->url}}">{{$menu->name}}</a></li>
                    @endforeach

                </ul>
                <div class="column-2">
                    <div class="footer-nav-1">
                        <!--<p><a href=" #hover-cards">Layihələr</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>-->
                        <ul class="res-hidden">
                           @foreach($companies as $company)
                            <li><a href="{{route('card-index',$company->id)}}">{{$company->name}}</a></li>
                            @endforeach

                        </ul>
                    </div>
                    <div class="footer-nav-1">
                        <p><a href="javascript:void(0)">Alış şərtləri</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>
                        <ul class="res-hidden">
                            <!--https://api.westhospital.az/#calculator-container-->
                            <li><a href="javascript:void(0)">{{static_get(51)}}</a></li>
                            <li><a href="javascript:void(0)">{{static_get(52)}}</a></li>
                        </ul>
                    </div>
                    <div class="footer-nav-1">
                        <p><a href="javascript:void(0)">Şirkət haqqında</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>
                        <ul class="res-hidden">
                           <li><a href="#news">{{static_get(63)}}</a></li>
                            <li><a href="/allnews">{{static_get(64)}}</a></li>

                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <!--<div class="bottom-left">{{static_get(61)}}</div>-->
            <div class="bottom-right">
                <div class="right-1">{{static_get(66)}}</div>
                <div class="right-2" style="display:flex;align-items:center;">by<a href="https://jugaad.az/"  target="_blank"><img src="{{asset('assets/images/jugaadlogo.webp')}}" alt="jugaad"></a>
</div>
            </div>
        </div>

    </div>



</footer>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<script>
    document.addEventListener('scroll', function() {
        document.body.classList.add ('scroll');
    });
</script>
<script src="{{asset( 'assets/js/slider.js?v='.time())}}"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="{{asset('assets/js/card.js?v='.time())}}"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="{{asset('assets/js/header.js?V='.time())}}"></script>
<!--<script src="{{asset('assets/js/home.js')}}"></script>-->
<script src="{{asset('assets/js/newslider.js?v='.time())}}"></script>
<script src="{{asset('assets/js/slider-scroll.js?v='.time())}}"></script>

<script src="{{asset('assets/js/calculator/initialCalc1.js?v='.time())}}"></script>
<script src="{{asset('assets/js/calculator/calc1.js?v='.time())}}"></script>

    <script>
        const divs = document.querySelectorAll('.fit-item');
        const images = document.querySelectorAll('.image-slides .swiper-slide');
        const indexB = document.querySelectorAll('.benefit-index');
        const titleB = document.querySelectorAll('.benefit-title');
        const descB = document.querySelectorAll('.benefit-description');

divs.forEach((div, index) => {
  window.addEventListener('scroll', () => {
      if (isFullyVisible(div)) {
        div.style.opacity = 1;
        images[index].style.display="block";
        descB[index].style.display='block';

        indexB[index].style.fontSize='1.6rem';

        titleB[index].style.fontSize='2rem';
        titleB[index].style.lineHeight='3rem';
      }
      else if (!isFullyVisible(div)) {
        div.style.opacity = 0.3;
        images[index].style.display='none';
        descB[index].style.display='none';
        
        
        indexB[index].style.fontSize='1rem';

        titleB[index].style.fontSize='1.4rem';
        titleB[index].style.lineHeight='2rem';
      }
 
  });
});

function isFullyVisible(element) {
  const rect = element.getBoundingClientRect();
//   console.log(rect)
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}
    </script>
</body>
</html>
