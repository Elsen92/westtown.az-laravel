
@extends('front.layouts.front')

@section('content')
    <div class="new-description container">
        <div class="news-des-inner">
        <div class="link-to-back">
            <a class="link-to-back" href="{{route('allnews')}}">
            <div class="link-button"><i class="fa-solid fa-arrow-left"></i></div>
            <span> {{$statics->where('id',44)->first()->title}}</span>
        </a>
        </div>
<h5>{{$new->news_title}}</h5>
        <p class="swiper-date">{{translated_date('d/M/Y',$new->news_date) }} </p>

        <div class="text-block">
            <p>{{ $new->news_text }}</p>
            <p class="documentation">
         <span>{{static_get(76)}}</span>
         <span><a href="">{{$new->news_source}} </a></span>
            </p>
        </div>
    </div>


      </div>
    </div>
    <div class="news">
        <div class="news-container">
          <div class="news-head">
          <h3>{{$statics->where('id',45)->first()->title}}
        </h3> <div>

          </div>

        </div>

        <div class="swiper mySwipernews news-des">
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
      </div>
      </div>
@endsection


