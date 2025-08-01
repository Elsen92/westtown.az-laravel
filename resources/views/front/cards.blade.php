@extends('front.layouts.front')

@push('css')
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />-->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link href="{{asset('assets/css/map.css?v='.time())}}">

    <style>
        .mySwiperSlider .swiper-pagination{
        height: 50px;
        position: absolute;
        top: 2% !important;
        /*z-index:400;*/

    }
    .gm-ui-hover-effect{
        display:none !important;
    }
    .month-slide-item{
        width: 30%;
        margin:0 10px;
        position:relative;
        cursor:pointer;
    }

.slider-project-container{
    padding-top:50px;
}
.slider-projects{
    position:relative;
}
   .mySwiperSlider .swiper-pagination-bullet {
        width:200px;
      height: 30px;
      text-align: start;
      line-height: 20px;
      font-size: 12px !important;
      color: #000;
      opacity: 1;
      background:transparent;

    }
    .swiper-pagination-bullets-dynamic .swiper-pagination-bullet-active-next {
    transform: scale(1);
}
.swiper-pagination-bullets-dynamic .swiper-pagination-bullet-active-next-next {
    transform: scale(1);
}
    .mySwiperSlider .swiper-pagination-bullet span{
       background-color: #f4f7f9;
       display: inline-block;
       height: 27px;
       line-height:16px;

    }

    .mySwiperSlider .swiper-pagination-bullet::before{
      content: "";
    position: absolute;
    top: 44%;
    left: -18px;
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #cdd0db;
    transform: translateY(-50%);
    transition: background-color .2s ease;
    }

   .mySwiperSlider .swiper-pagination-bullet-active {
      font-size: 12px;
          /*background: linear-gradient(90deg,#00963f,#dedc00 99.66%);*/

    }
    .mySwiperSlider .swiper-pagination-bullet-active::before {
          background: linear-gradient(90deg,#00963f,#dedc00 99.66%);

    }
    .month-swiper-line{
        background-image: linear-gradient(90deg,#e8eaef 3.85%,#f4f7f9 0,#f4f7f9 50%,#e8eaef 0,#e8eaef 53.85%,#f4f7f9 0,#f4f7f9);
    background-size: 26px 26px;
    width: 95%;
    height: 35px;
    position:absolute;
    /*margin-bottom:20px;*/
    top:-12%;

    }
    .mySwiperSlider .swiper-button-next{
        top:6%;
        left: 90%;
        z-index: 500;
    }
    .mySwiperSlider .swiper-button-next:after, .swiper-rtl .swiper-button-prev:after {
    content: 'next';
    font-size: 10px;
    padding: 13px;
    background-color:white;
      text-align: center;
      font-weight: bolder;
      border-radius: 10px;
      color:black;
    }
    .mySwiperSlider .swiper-button-prev{
        top:6%;
        left: 85%;
        z-index: 500;
    }
   .mySwiperSlider .swiper-button-prev:after, .swiper-rtl .swiper-button-next:after {
    content: 'prev';
    font-size: 10px;
    padding: 13px;
    color:black;
    background-color:white;
      text-align: center;
      font-weight: bolder;
      border-radius: 10px;

}


.swiper-horizontal>.swiper-pagination-bullets.swiper-pagination-bullets-dynamic, .swiper-pagination-horizontal.swiper-pagination-bullets.swiper-pagination-bullets-dynamic{
    left:17%;
}
.mySwiperSlider{
    /*position:relative;*/
    /*margin-bottom:30px;*/
    padding-top:30px;
}
@media  (max-width: 800px) {

    .month-slide-item{
        width:100%;
        height:320px;
        margin: 10px 0;
    }
     .mySwiperSlider .swiper-button-prev{
        top:4%;
        left: 64%;
        z-index: 500;
    }

    .month-swiper-line{
        /*display:none;*/
    }
    .mySwiperSlider .swiper-button-next {
    top: 4%;
    left: 82%;
    z-index: 500;
}
 .swiper-horizontal>.swiper-pagination-bullets.swiper-pagination-bullets-dynamic, .swiper-pagination-horizontal.swiper-pagination-bullets.swiper-pagination-bullets-dynamic{
        /*display:none;*/
    }
    .slider-projects .swiper-slide{
        flex-direction:column;
    }
    .slider-project-container .swiper-wrapper{
        height:auto;
    }
    .slider-project-container .swiper-slide{
        margin-right:0px !important;
    }
    .slider-projects .live-camera {
     margin-right: 0px;
}
.swiper-horizontal>.swiper-pagination-bullets.swiper-pagination-bullets-dynamic, .swiper-pagination-horizontal.swiper-pagination-bullets.swiper-pagination-bullets-dynamic {
    left: 30%;
    width:120px !important;
}
.month-swiper-line {
    height: 30px;
    /*top: 35%;*/
}
.mySwiperSlider .swiper-button-next {
    /*top:3%;*/
    /*left: 90%;*/
}
.mySwiperSlider .swiper-button-prev {
    /*top:3%;*/
}
}


.item-month-container{
    display:none;
    width:100%;
    height:100%;
    position:relative;
    background:#f4f7f9;


}
.active-item-month-container{
    width:100%;
    height:100%;
    display: flex;
    justify-content: center;
      align-items: center;
    position:fixed;
    top:0;
    z-index:10000;
}


.item-month-container .swiper {
      width: 100%;
      height: 90%;
    }

  .item-month-container  .swiper-slide {
      text-align: center;
      font-size: 18px;
      /*background: #fff;*/
      display: flex;
      justify-content: center;
      align-items: center;
    }

   .item-month-container .swiper-slide img {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    border-radius: 15px;

    }

   .item-month-container .swiper-slide {
      width: 45%;
    }

  .item-month-container  .swiper-slide:nth-child(2n) {
      width: 30%;
    }

 .item-month-container   .swiper-slide:nth-child(3n) {
      width: 30%;
    }
    .item-month-container-btn{
        /*position:absolute;*/
        /*top:0;*/
        /*left:0;*/
        font-size:16px;
        margin:15px 0;
    }
    .item-month-container .swiper-button-next{
        position: absolute;
        top:0%;
        left:95%;
        width:40px;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:10px;
        background:white;
        margin:15px 10px;
    }
    .item-month-container .swiper-button-prev{
        position: absolute;
        top:0%;
        left:91%;
         width:40px;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:10px;
        background:white;
        margin:15px 10px;
            border-radius: 15px;
    }
   .item-month-container .swiper-button-next:after,.item-month-container .swiper-button-prev:after {
       font-size:15px;
       color:black;
   }
   .month-item-icons{
       display:flex;
       align-items:center;
   }

    </style>

@endpush
@section('content')
    <div class="head-section">
        <div class="head-container">
            <div class="head-left">
                <h1>{{$card->title}}</h1>
                <nav>
                    <ul>
                        <li><a href="#about-project">{{$statics->where('id',1)->first()->title}}</a></li>
                        <li><a href="#location">{{$statics->where('id',2)->first()->title}}</a></li>
                        <li><a href="#general-plan">{{$statics->where('id',3)->first()->title}}</a></li>
                        <li><a href="#construction ">{{$statics->where('id',4)->first()->title}}</a></li>
                        <li><a href="#office">{{$statics->where('id',5)->first()->title}}</a></li>
                    </ul>
                </nav>

            </div>
            <div class="head-right">
                <div class="project-logo" style="background-color: #f4f7f9">
                    <div class="project-logo-inner">
                        <img src="{{asset('storage/'.$card->logo)}}" alt="">
                    </div>
                    <div class="logo-icon">
                        <a href="#about-project"> <i class="fa-solid fa-location-dot"></i> </a>

                    </div>
                </div>
                <div class="image-lazy" style="background-color:{{$card->color}}">
                    <h4>{{$statics->where('id',6)->first()->title}}</h4>
                    <div class="image-lazy-inner">
                        <p>{{$statics->where('id',7)->first()->title}}</p>

                        <p>1 {{static_get(77)}}</p>

                        <p>2 {{static_get(77)}}</p>

                        <p>3 {{static_get(77)}}</p>
                        @if($card->id==3)
                        <p>4 {{static_get(77)}}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="first-slider">

        <div class="swiper mySwiper slider-1">
            <h2 class="slider-heading">{{$card->title}}</h2>
            <button style="background-color:{{$card->color}}" class="hidden-button"><a>{{$statics->where('id',6)->first()->title}}</a> </button>
            <div class="swiper-wrapper">
                @foreach($card->sliders as $slider)
                <div class="swiper-slide"><img src="{{asset('storage/'.$slider->image)}}" alt=""></div>
                @endforeach
                </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
            </div>

        </div>

   <div class="image-lazy hidden-image-lazy" style="background-color:{{$card->color}}">
                    <h4>{{$statics->where('id',6)->first()->title}}</h4>
                    <div class="image-lazy-inner">
                        <p>{{$statics->where('id',7)->first()->title}}</p>

                        <p>1 {{static_get(77)}}</p>

                        <p>2 {{static_get(77)}}</p>

                        <p>3 {{static_get(77)}}</p>
                        @if($card->id==3)
                        <p>4 {{static_get(77)}}</p>
                        @endif
                    </div>
                </div>
    </div>

    <!-- about project section -->
    <div class="about-container">
        <div id="about-project">
            <div class="about-up">
                <h3>{{$statics->where('id',1)->first()->title}}</h3>
                <p>{!! $card->description !!}</p>
            </div>
            <div class="about-down">
                <div class="about-down-left">
                    @foreach($card->advs as $key =>$adv)
                        @if($loop->index < 2)
                    <div class="img-card">
                        <div class="img-card-inner"><img src="{{asset('storage/'.$adv->image)}}" alt=""></div>
                        <div class="img-content">
                            <h3>{{$adv->title}}</h3>
                            <p>{{$adv->name}}</p>
                        </div>
                    </div>
                        @endif
                    @endforeach
                </div>
                <div class="about-down-right">
                    @foreach($card->advs as $key =>$adv)
                        @if($loop->index ==2 && isset($adv))
                    <div class="img-card2">

                        <div class="img-card2-inner"><img src="{{asset('storage/'.$adv->image)}}" alt=""></div>
                        <div class="img-content">
                            <h3>{{$adv->title}}</h3>
                            <p>{{$adv->name}}</p>
                        </div>
                    </div>
                        @endif
                    @endforeach
                    <div class="img2-text">
                        <div class="text-left">

                            <h3> {{$statics->where('id',8)->first()->title}}</h3>
                            <p>{{$card->project_count}}</p>
                        </div>
                        <div class="text-right">
                            <h3>{{$statics->where('id',9)->first()->title}}</h3>
                            <p>{{$card->block_count}}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- location section -->
    <div class="location-container" >
        <div id="location">
            <h3>{{$statics->where('id',10)->first()->title}}</h3>
            <div class="project-map">
                <div class="map-jugaad">
                    <div class="sidebar">
                        <ul id="sidebar-map" style="overflow: auto; padding-left:20px;">
                            <?php
                                $data = collect($card->infrastructures);
// dd($card->infrastructures->toArray());
// Belirli bir kategoriye göre öğelerin sayısını hesaplayın
$categoryCount = $data->countBy(function ($item) {
    return $item['type']['title'];
});
// $uniqueCategoryCount = $categoryCount->unique();

// // Sonuçları görüntüleyin
// $uniqueCategoryCount->each(function ($count, $category) {
//     echo "Kategori: $category, Sayı: $count\n";
// });

$uniqueTypeIds = $categoryCount->keys();

// Sonuçları görüntüleme
$uniqueTypeIds->each(function ($typeId) use ($categoryCount) {
    $count = $categoryCount[$typeId];
    // dd( "Type ID: $typeId, Sayı: $count\n");
});

                            ?>
                            @foreach($infras_type as $type)
                                <li data-type="map-type-{{$type['id']}}" class="type-item" id="map-type-{{$type['id']}}">
                                    <div class="img-p" style="width: 100px">
                                       <div class="img-cont"><img class="img" src="{{asset('storage/'.$type['image'])}}" alt=""> </div>
                                        <p class="p">{{$type['title']}}</p>
                                    </div>
                                    <span class="span">{{$type['count']}}</span>
                                </li>
                            @endforeach
                            <li>
                                <a class="type-all" href="javascript:void(0)">{{$statics->where('id',11)->first()->title}}</a>
                            </li>
                        </ul>
                    </div>
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADVANTAGES section -->
    <div class="adv-container1" id="user-agent">
        <div class="advantages" >
            <h3>{{$statics->where('id',12)->first()->title}}</h3>
{{--            @dd($card->benefits)--}}
            <div class="tab-sliders" >
                <div class="tabs-up">
                    <div class="tabs">
                        @foreach($benefits_type as $type)
                            <div class="tab {{$type['id']}}">{{$type['title']}}</div>
                        @endforeach
                    </div>
                    <div class="slider-nav">
                        <button class="prev-button disabled">&#10094;</button>
                        <button class="next-button">&#10095;</button>
                    </div>
                </div>

                <div class="slider tab-slider">
                    <div class="slider-content">
                        @foreach($card->benefits as $benefit)
                            <div class="slide {{$benefit->benefits_type_id}}">
                                <div class="img-card">
                                    <div class="img-card-slider-inner">
                                    <img src="{{asset('storage/'.$benefit->image)}}" alt="">
                                    </div>
                                    <div class="img-content">
                                        <h3>{{$benefit->title}}</h3>
                                        <p>{!! $benefit->description !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </div>
   <x-mplan id="{{ $card->id }}" />
    <!-- filter -->

    <div class="filter-room-general">
        <div class="container filter-tab mt-4">
            <!-- Tab Wrapper -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="option1-tab" data-toggle="tab" href="#option1" role="tab" aria-controls="option1" aria-selected="true">{{$statics->where('id',14)->first()->title}}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="option2-tab" data-toggle="tab" href="#option2" role="tab" aria-controls="option2" aria-selected="false">{{$statics->where('id',15)->first()->title}}</a>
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
                                    <button data-filter="sıfır"  onclick="toggleFilter('sıfır')" class="filter_btn_item"><span>{{static_get(78)}}  </span></button>
                                    <button data-filter="birOda"  onclick="toggleFilter('birOda')" class="filter_btn_item"><span>  1</span></button>
                                    <button data-filter="ikiOda"  onclick="toggleFilter('ikiOda')" class="filter_btn_item"><span>  2</span></button>
                                    <button data-filter="ucOda" onclick="toggleFilter('ucOda')" class="filter_btn_item"><span>  3</span></button>
                                    <button data-filter="dortOda" style="opacity:0.6" class="filter_btn_item" ><span>  4+</span></button>
                                </div>
                                <!-- <button class="filtre-btn" onclick="filtrele()">Filtrele</button> -->
                                <p id="sayiGostermeAlani"></p>

                                <div class="cardlar card-left-side">
{{--                                    @dd($card->houses)--}}
                                    @foreach ($card->projects as $project)
                                        @foreach ($project->blocks as $block)
                                            @if($block->houses)
                                            @foreach ($block->houses->where('type',App\Enums\Options::HOUSE->value) as $house)
                                            <div class="card carddown" data-odasayisi="{{$house->room}}" onclick="gosterKart(this)">
                                                <div class="left-side-img">
                                                    <div class="room-area">
                                                        <p class="p-in">
                                                            {{$house->area}} m²
                                                            <span> {{$statics->where('id',79)->first()->title}} </span></p>
                                                        <p class="p-in">{{$house->room}} <span>{{static_get(36)}}</span></p>
                                                        <!--<p class="p-in">{{$house->floor}} <span>{{static_get(54)}}</span></p>-->

                                                    </div>
                                                    <div class="plan-img">
                                                        <img src="{{asset('storage/'.$house->layout)}}" alt="">
                                                    </div>
                                                </div>
                                                <div class="left-side-content">
                                                    <!--<p>{{$house->price}}</p>-->
                                                </div>
                                                <p class="description">
                                                     <span>  {{$card->price}}</span>
                                                    <!--<span>{{static_get(55)}}</span>-->

                                                    <a class="des" style="background-color: {{$card->color}}" href="{{route('detail',$house->id)}}" onclick="showHiddenDetail(this)">{{static_get(56)}}</a></p>

                                            </div>
                                            @endforeach
                                             @endif
                                        @endforeach
                                    @endforeach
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
                                    @foreach ($card->projects as $project)
                                        @foreach ($project->blocks as $block)
                                            @if($block->houses)
                                                @foreach ($block->houses->where('type',App\Enums\Options::OBJECT->value) as $object)
                                        <div class="card" onclick="showCard({{$object->id}})">
                                        <p>{{$object->title}}</p>
                                        <img src="{{asset('storage/'.$object->image)}}" alt="{{$object->title}}">
                                        </div>
                                                @endforeach
                                                @endif
                                        @endforeach
                                    @endforeach
                                </div>
                                <div class="right" id="displayedCard">
                                    @foreach ($card->projects as $project)
                                        @foreach ($project->blocks as $block)
                                            @if($block->houses)
                                                @foreach ($block->houses->where('type',App\Enums\Options::OBJECT->value) as $object)

                                        <div class="card-content" id="card{{$object->id}}-content" style="display: none;">

                                        <p> {{static_get(8)}} {{$object->title}}</p>
                                        <div>
                                            <img src="{{asset('storage/'.$object->image)}}" alt="{{$object->title}}">
                                        </div>
                                        <div class="obj-down">

                                            <div class="obj-down-left">  </div>

                                            <div class="obj-down-right"><a style="background-color:{{$card->color}}" href="{{route('detail',$object->id)}}">{{static_get(56)}}</a> </div>
                                        </div>

                                    </div>

                                              @endforeach
                                             @endif
                                        @endforeach
                                    @endforeach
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
    <div class="calculator-container" id="calculator-container">
        <div class="calculator">
            <div class="row justify-content-around my-5">
                <div class="left-side col-12 col-md-6 ">
                    <h2>
                   {{$statics->where('id',34)->first()->title}} </h2>
                    <form action="#">
                        <div class="for-select-area">
                            <div class="row justify-content-evenly">
                                <?php  if($card->id==3): ?>
                                <div class="col-2 for-select">
                                    <label for="bina">Bina</label>
                                    <select name="bina" onchange="_changeBina(this)" id="bina">
                                        <option value="1" selected="">1 </option>
                                        <option value="2" null="">2 </option>
                                        <option value="3" null="">3 </option>
                                        <option value="4" null="">4 </option>

                                    </select>
                                </div>
                                <?php endif; ?>
                                <div class="<?php $l=$card->id==3 ? 'col-4' : 'col-6';
                                echo $l;
                                ?> for-select">
                                    <label for="room">{{$statics->where('id',35)->first()->title}}</label>
                                    <select name="room" onchange="_changeRoom(this)" id="room"><option value="1" selected="">1 {{$statics->where('id',36)->first()->title}}</option><option value="2" null="">2 {{$statics->where('id',36)->first()->title}}</option><option value="3" null="">3 {{$statics->where('id',36)->first()->title}}</option></select>
                                </div>
                                <div class="col-6 for-select">
                                    <label for="area">{{$statics->where('id',37)->first()->title}}</label>
                                    <select name="area" onchange="_selectArea(this)" id="area"><option data-area="51.27" selected="" value="1">51.27 m²</option><option data-area="58.46" null="" value="2">58.46 m²</option><option data-area="59.94" null="" value="3">59.94 m²</option><option data-area="60.49" null="" value="4">60.49 m²</option><option data-area="64.78" null="" value="5">64.78 m²</option></select>
                                </div>
                            </div>
                            <div class="border-area"></div>
                            <div class="row down-select-area">

                                <div class="col-12 col-sm-12 col-lg-6 select-area">
                                    <div class="for-select-border">
                                        <label>{{$statics->where('id',38)->first()->title}}</label>
                                        <select name="percent" onchange="_changePercent(this)" id="percent"><option data-area="30" selected="" value="1">30%</option><option data-area="40" null="" value="2">40%</option><option data-area="50" null="" value="3">50%</option><option data-area="75" null="" value="4">75%</option><option data-area="90" null="" value="5">90%</option><option data-area="100" null="" value="6">100%</option></select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-lg-6 select-area">
                                    <div class="for-select-border">
                                        <label> {{$statics->where('id',39)->first()->title}}</label>
                                        <select name="month" onchange="_changeMonth(this)" id="month"><option data-area="12" selected="" value="1">12 {{$statics->where('id',40)->first()->title}}</option><option data-area="18" null="" value="2">18 {{$statics->where('id',39)->first()->title}}</option><option data-area="24" null="" value="3">24 {{$statics->where('id',39)->first()->title}}</option></select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-lg-12 select-area">
                                    <div class="for-select-border">
                                        <p class="first-p">{{$statics->where('id',41)->first()->title}}</p>
                                        <p id="homePrice">93824.10</p>
                                    </div>
                                </div>

                            </div>
                            <div class="for-button">
                                <button style="background-color: {{$card->color}}" onclick="hesabla()" type="button">
                                    {{$statics->where('id',42)->first()->title}}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div style="background-color: {{$card->color}}" class="right-side col-12 col-md-5">
                    <div class="price-side">
                        <p class="montlhy-payment">{{static_get(57)}}</p>

                        <div class="cost-area">
                            <!--<img src="../src/photos/Vector (10).png" alt="">-->
                            <p id="paymentByMonth" class="mx-auto">0</p>
                        </div>

                        <div class="border-area"></div>

                        <div class="price-place">
                            <div class="initial-payment">
                                <span>{{static_get(58)}}</span>
                                <p id="initialPaymet">28,147.23</p>
                            </div>
                            <div class="total-payment">
                                <span>{{static_get(59)}}</span>
                                <p id="monthPeriod">12 {{static_get(40)}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <!-- project slider -->
    <div class="slider-projects">
        <h2 id="construction">{{$statics->where('id',18)->first()->title}}</h2>

        <div class="slider-project-container">

            <div class="live-camera">
                <div class="live-cam">

                    <div class="cam-photo"> <button  id="show-cam-video" >  <img src="{{asset('assets/images/Untitled-1 (1).png')}} " alt="">
                    <i class="fa-solid fa-play"></i> <p>{{$statics->where('id',81)->first()->title}}</p> </button></div>
                    <!--{!! $card->visual !!}-->

                </div>
            </div>

            <div class="swiper mySwiperSlider">
                <div class="month-slider-filter" style="position:relative;"></div>

                <div class="swiper-wrapper">
                    <div class="swiper-slide" style="display: flex; flex-wrap: wrap;">
                        @php
                            $allImages = collect();

                            foreach ($monthfilter as $year => $quarters) {
                                foreach ($quarters as $quarterIndex => $quarterData) {
                                    foreach ($quarterData as $filter) {
                                        $timestamp = strtotime($filter['month_date']);

                                        if ($filter->images->count()) {
                                            foreach ($filter->images as $image) {
                                                $allImages->push([
                                                    'src' => $image->image,
                                                    'month' => translated_date('M', $filter['month_date']),
                                                    'year' => translated_date('Y', $filter['month_date']),
                                                    'timestamp' => $timestamp,
                                                ]);
                                            }
                                        } elseif ($filter['month_img']) {
                                            $allImages->push([
                                                'src' => $filter['month_img'],
                                                'month' => translated_date('M', $filter['month_date']),
                                                'year' => translated_date('Y', $filter['month_date']),
                                                'timestamp' => $timestamp,
                                            ]);
                                        }
                                    }
                                }
                            }

                            $allImages = $allImages->sortBy('timestamp')->values(); // tarixə görə sırala
                            $lastImage = $allImages->pop(); // ən son şəkli ayır
                        @endphp


                        @foreach($allImages as $item)
                            <div class="month-slide-item">
                                <img src="{{ asset('storage/' . $item['src']) }}" alt="">
                                <div class="date_9rlql">
                                    <p class="project-card-title c-base0 month_0hAxJ">{{ $item['month'] }}</p>
                                    <p class="project-card-title c-base0 year_0iqZr">{{ $item['year'] }}</p>
                                </div>
                            </div>
                        @endforeach



                        @if($lastImage)
                            <div class="month-slide-item">
                                <img src="{{ asset('storage/' . $lastImage['src']) }}" alt="">
                                <div class="date_9rlql">
                                    <p class="project-card-title c-base0 month_0hAxJ">{{ $lastImage['month'] }}</p>
                                    <p class="project-card-title c-base0 year_0iqZr">{{ $lastImage['year'] }}</p>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

        </div>
            <div class="cam-video">
                <div class="livebtn"> <button class="exit-cam"> <i class="fa-solid fa-circle-xmark"></i> <p class="online-cam-text"> <span>{{$card->title}} </span> <span class="online-cam">onlayn kamera</span> </p> </button>
               @if($card->visual1)
               <div class="tab-container">
        <button id="tab1" class="tab-button active" onclick="showTab('visual', 'tab1')">Cam 1</button>
        <button id="tab2" class="tab-button" onclick="showTab('visual1', 'tab2')">Cam 2</button>
                </div>
                   @endif
                    </div>
               @if($card->visual || $card->visual1)
                    <iframe  class="visual" width="300" height="100%" src="{{ $card->visual }}" frameborder="0" allowfullscreen></iframe>
                         <iframe class="visual1"  width="300" height="100%" src="{{ $card->visual1 }}" frameborder="0" allowfullscreen></iframe>
               @else
               <div style="height:80vh; display:flex; jutify-content:center; align-items:center; color:gray;"> <p>Kamera yoxdur</p> </div>
                @endif

            </div>
        </div>


    <!--</div>-->

<div class="monthItemSwiper-container item-month-container" >
    <div class="item-month-containers"
    style="max-width:91%;margin:0 auto; position:relative;">
    <!--<div >-->
    <!--    <p class="item-month-container-btn btn-korpus button"><button>x</button></p>-->
    <!--</div>-->
 @foreach ($monthfilter as $year => $quarters)
        <?php   $s_index=1 ?>
                @foreach ($quarters as $quarterIndex => $quarterData)
                    <div class="" data-month="{{ $quarterIndex}}" >
                        @foreach ($quarterData as $filter)

                        <!--<div style="padding:30px 0;">{{translated_date('M',$filter['month_date'])}}</div>-->
                            <div class="swiper monthItemSwiper{{$s_index++}}" >
                                <!--<div style="padding:10px 0; font-size:20px;">{{translated_date('M',$filter['month_date'])}}</div>-->
                                             <div class="month-item-icons" >
        <p class="item-month-container-btn btn-korpus button"><button>x</button></p>
         <div style="padding:10px ; font-size:30px;"><p>{{translated_date('M',$filter['month_date'])}}</p><p style="font-size:10px;">{{translated_date('Y',$filter['month_date'])}}</p></div>
    </div>
                                            <div class="swiper-wrapper" >
                                                @foreach($filter->images as $image)
                                              <div class="swiper-slide"><img src="{{asset('storage/'.$image['image'])}}" alt=""></div>
                                              @endforeach
                                            </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
@endforeach
 <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    </div>

</div>











    <!-- map section -->
    <div class="map-cont">
        <div id="office" class="map-container">
            <div class="map-card">
                <img src="{{asset('storage/'.$card->image)}}" alt="">
                <div class="img-cont1">
                    <h3>{{$card->title}} {{$statics->where('id',19)->first()->title}}</h3>
                    <p>{{$card->address}}</p>
                </div>
                <div class="img-cont2">
                    <ul>
                        <li>
                            <p>{{$statics->where('id',20)->first()->title}}</p>
                            <p>{{$card->phone}}</p>
                        </li>
                        <li>
                            <p>{{$statics->where('id',21)->first()->title}}</p>
                            <div class="tel-text">
                                <p>{{$card->worked}} </p>
                                <!-- <p>Вс с 11:00 до 17:00</p> -->
                            </div>
                        </li>
                        <li>
                            <p>{{$statics->where('id',22)->first()->title}}</p>
                            <p> {{$card->email}}</p>
                        </li>
                    </ul>
                </div>
                <button style="background-color: {{$card->color}}"> <a href="#contact"> {{static_get(60)}} </a>  </button>
            </div>
            {!! $card->iframe!!}
        </div>
    </div>
    <!-- other projects -->
    <x-component-items id="{{$card->id}}"/>

    <!-- form section -->
    <x-contact/>

{{--@dd($card->infrastructures->toArray())--}}
@endsection


@push('js')

<script>
    // Add a click event listener to all elements with the class "month-slide-item"
    // document.addEventListener("DOMContentLoaded", function () {
        var monthItems = document.querySelectorAll(".month-slide-item");

        monthItems.forEach(function (item,index) {
            item.addEventListener("click", function () {
          index=index+1;
                monthItems.forEach(function (item,index) {
                    index=index+1;
                    var monthItemSwiperre = document.querySelector(".monthItemSwiper"+index);
                    console.log(monthItemSwiperre );
                    monthItemSwiperre.style.display = "none";
                });
                var monthItemSwiperCont = document.querySelector(".monthItemSwiper-container");
                 monthItemSwiperCont.classList.add("active-item-month-container");


                var monthItemSwiper = document.querySelector(".monthItemSwiper"+index);
                monthItemSwiper.style.display = "block";
                console.log(index);

                var sb=new Swiper(".monthItemSwiper"+index, {
                        slidesPerView: "auto",
                        // centeredSlides: true,
                        spaceBetween: 15,
                        navigation: {
                            nextEl: ".monthItemSwiper-container .swiper-button-next",
                            prevEl: ".monthItemSwiper-container .swiper-button-prev",
                          },
                 });

            });
        });

        document.querySelectorAll(".item-month-container-btn").forEach(function(item){
            item.addEventListener("click", function (e) {
            e.preventDefault();
            console.log('bagla');
            monthItems.forEach(function (item,index) {
                index=index+1;
                    var monthItemSwiperre = document.querySelector(".monthItemSwiper"+index);
                    // console.log(monthItemSwiperre );
                    monthItemSwiperre.style.display = "none";
                });

             var monthItemSwiperCont = document.querySelector(".monthItemSwiper-container");
                 monthItemSwiperCont.classList.remove("active-item-month-container");
        });
        });

        // .addEventListener("click", function (e) {
        //     e.preventDefault();
        //     console.log('bagla');
        //     monthItems.forEach(function (item,index) {
        //         index=index+1;
        //             var monthItemSwiperre = document.querySelector(".monthItemSwiper"+index);
        //             // console.log(monthItemSwiperre );
        //             monthItemSwiperre.style.display = "none";
        //         });

        //      var monthItemSwiperCont = document.querySelector(".monthItemSwiper-container");
        //          monthItemSwiperCont.classList.remove("active-item-month-container");
        // });




    // });
</script>




    <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBU_fUP64qjD4PCIW98-tKkVAkbYLj30pc&callback=initMap" async defer></script>
    <script>
        var markers = @json($card->infrastructures);
        var card = @json($card);

        {{--var activeTypes = @json($infras_type);--}}
        var map;
        var grouped = {};
        var activeType = null;
        const mapMarkers = [];

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: Number(card.latitude) , lng: Number(card.longitude) },
                zoom: 15,
                mapId: '5a3d4861d2d397c2',
                mapTypeControl: false,
                fullscreenControl: false,
                streetViewControl: false,
            });
            mainMarker=new google.maps.Marker({
                position: {lat: Number(card.latitude), lng: Number(card.longitude) },
                map: map,
                title: card.name,
                icon: {
                    url: '{{asset('storage')}}'+'/' + card.map_image,

                    scaledSize: new google.maps.Size(45, 45),

                },
            });

            //  mapMarkers.push(mainMarker);

            markers.forEach(marker => {
                // console.log(marker)
                addMarkerToMap(marker);
            });
        }
const infowindows = [];
        function addMarkerToMap(marker){
            // console.log('{{asset('storage')}}'+'/' + marker.type.image );
            const infowindow = new google.maps.InfoWindow({
                content: marker.title,
            });

            // console.log(marker)
            const mapMarker = new google.maps.Marker({
                position: {lat: Number(marker.latitude), lng: Number(marker.longitude)},
                map: map,
                title: marker.title,
                icon: {
                    url: '{{asset('storage')}}'+'/' + marker.type.image,
                    scaledSize: new google.maps.Size(28, 31),
                },
            });


             mapMarkers.push(mapMarker);

            mapMarker.addListener('mouseover', () => {

                for (let j = 0; j < infowindows.length; j++) {
                    infowindows[j].close();
                }

                infowindow.open(map, mapMarker);

            });

            infowindows.push(infowindow);

            addToGroup(marker.id, mapMarker);
        }

        function addToGroup(groupTitle, marker) {
            if (!grouped[groupTitle]) {
                grouped[groupTitle] = [];
            }

            // Düzeltme: Eğer marker bir nesne dizisi ise, her bir nesneyi gruplara ekleyin
            if (Array.isArray(marker)) {
                marker.forEach(m => {
                    grouped[groupTitle].push(m);
                    marker.setMap(null);
                });
            } else {
                grouped[groupTitle].push(marker);
                marker.setMap(map);
            }
        }

        function clearMarkers(){
            mapMarkers.forEach(mapMarker => {
                mapMarker.setMap(null)
            });        }

        $('.type-item').on('click',function(){
            const type = $(this).attr('data-type').replace('map-type-','');
            clearMarkers();
            // console.log(type);
            markers.forEach(function(marker){
                // console.log(markers)
                if(marker.type.id == type){
                    addMarkerToMap(marker);
                }
            });
        });

        $('.type-all').on('click', function() {
            // activeType'ı sıfırla
            activeType = null;

            clearMarkers();

            // Tüm gruplardaki marker'ları haritaya ekle
            Object.values(grouped).forEach(markers => {
                markers.forEach(marker => {
                    marker.setMap(map);
                });
            });
        });



    </script>

<!--js for live cameras-->
<script>

   function showTab(className, tabId) {
            const iframes = document.querySelectorAll('iframe');
            const tabs = document.querySelectorAll('.tab-button');

            // Gizli olan tüm iframe'leri gizle
            iframes.forEach(iframe => iframe.style.display = 'none');

            // Tüm sekme düğmelerini etkisiz hale getir
            tabs.forEach(tab => tab.classList.remove('showing'));

            // İlgili iframe'i göster
            document.querySelector(`.${className}`).style.display = 'block';

            // Tıklanan sekme düğmesini etkinleştir
            document.getElementById(tabId).classList.add('showing');
        }
</script>


<script>

var monthFilter=@json($monthfilter);

var year= Number(Object.keys(monthFilter)[0]);

var items=monthFilter[Object.keys(monthFilter)[0]][1];

var rub=items.length+1;
// console.log('year66',rub);

     var mySwiperMonth = new Swiper(".mySwiperSlider",
    {
      slidesPerView: 1,
      spaceBetween: 30,
      loop: true,
      pagination: {
        el: ".mySwiperSlider .swiper-pagination",
        dynamicBullets: true,
        clickable: true,
        renderBullet: function (index, className) {

            if(rub===1){
                year--;
                rub=5;
            }
            rub--;

          return '<span class="' + className + '">' +'<span>'+ (rub) + ' Rub <br>'+ year+' </span></span>';
        },
      },
      navigation: {
        nextEl: ".mySwiperSlider .swiper-button-next",
        prevEl: ".mySwiperSlider .swiper-button-prev",
      },

    },
    );
</script>

     <script>

const colorButtons = document.querySelectorAll('.month-button');

  const setColor = (button, color) => {
    colorButtons.forEach(btn => btn.style.backgroundColor = (btn === button) ? color : '');
  };

  const initialColor = colorButtons[0].getAttribute('data-color');
  colorButtons[0].style.backgroundColor = initialColor;

  colorButtons.forEach(button =>
    button.addEventListener('click', () => setColor(button, button.getAttribute('data-color')))
  );
     </script>


    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

    <script src="{{asset('assets/js/calculator/initialCalc'.$card->id.'.js?v='.time())}}"></script>
    <script src="{{asset('assets/js/calculator/calc'.$card->id.'.js?v='.time())}}"></script>
@endpush
