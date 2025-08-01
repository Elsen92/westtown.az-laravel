
@extends('front.layouts.front')

@section('content')
    <div class="new-description container">
        <div class="news-des-inner">
        <div class="link-to-back">
            <a class="link-to-back" href="{{route('allnews')}}">
            <div class="link-button"><i class="fa-solid fa-arrow-left"></i></div>
            <span> all materials</span>
        </a>
        </div>

<h5>{{$blog->blog_title}}</h5>
        <p class="swiper-date">16 may 2023 il</p>

        <div class="text-block">
            <p>{{ $blog->blog_text }}</p>
            <p class="documentation">
         <span>Документация</span>
         <span><a href="">{{$blog->blog_source}} </a></span>
            </p>
        </div>
    </div>


      </div>
    </div>
{{--    <div class="news">--}}
{{--        <div class="news-container">--}}
{{--          <div class="news-head">--}}
{{--          <h3>Blogs--}}
{{--        </h3> <div>--}}

{{--          </div>--}}

{{--        </div>--}}

{{--        <div class="swiper mySwipernews news-des">--}}
{{--          <div class="swiper-wrapper">--}}

{{--              @foreach($blog as $model )--}}
{{--                  <div class="swiper-slide">--}}
{{--                      <img class="slide-image"  src="{{asset('storage/'.$model->blog_img)}}" alt="">--}}
{{--                      <a href="{{route('show', ['new'=> $model->id])}}">--}}
{{--                          <h5>{{$model->blog_title}}</h5>--}}
{{--                          <div class="news-down">--}}
{{--                              <p class="swiper-date" > {{translated_date('d',$model->blog_date) }}  <span> . {{ translated_date('M',$model->blog_date)}}</span></p>--}}
{{--                              <p class="swiper-year" >{{translated_date('Y',$model->blog_date)}}</p>--}}
{{--                          </div>--}}
{{--                      </a>--}}
{{--                  </div>--}}
{{--              @endforeach--}}


{{--          </div>--}}

{{--        </div>--}}
{{--        <div class="swiper-button-container">--}}
{{--        <div class="swiper-button-next"></div>--}}
{{--        <div class="swiper-button-prev"></div>--}}
{{--      </div>--}}
{{--      </div>--}}
{{--      </div>--}}
@endsection


