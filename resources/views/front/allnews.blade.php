

@extends('front.layouts.front')

@section('content')
<!-- general all news section -->
<div class="general-all-news">
<div class="container allnews">

  <div class="tab-content-up">

</div>
  <div class="tab-content">
    <div id="home" class="tab-pane fade in active">
      <h3>Bloglar</h3>
        @foreach($blogs->slice(0,1) as $blog)

    <div class="tab-up">
       <div class="wrapper-left">
<div class="wr-left-up">
    <p>{{$blog->blog_title}}</p>
</div>
<div class="wr-left-down">
    <div class="news-down">
        <p class="swiper-date" > 13
          <span>.</span>
          <span>05</span></p>
        <p class="swiper-year" >2023</p>
      </div>
</div>
       </div>
       <div class="wrapper-right-img">
        <img src="{{asset('storage/'.$blog->blog_img)}}" alt="">
       </div>
    </div>
        @endforeach
    <div class="tab-down">
        @foreach($blogs->skip(1) as $blog)
        <div class="swiper-card">
            <a href="{{route('show2', ['blog'=> $blog->id])}}">
              <img class="slide-image-card"  src="{{asset('storage/'.$blog->blog_img)}}" alt="">
              <h5>{{$blog->blog_title}}</h5>
                <div class="news-down">
                    <p class="swiper-date" > {{translated_date('d',$blog->blog_date) }}  <span> . {{ translated_date('M',$blog->blog_date)}}</span></p>
                    <p class="swiper-year" >{{translated_date('Y',$blog->blog_date)}}</p>
                </div>
          </a>
          </div>
        @endforeach

    </div>


    </div>

    <div id="menu1" class="tab-pane fade">
      <h3>Xeberler</h3>
      <div class="tab-down">
          @foreach($news as $new)
        <div class="swiper-card">
            <a href="{{route('show', ['new'=> $new])}}">
              <img class="slide-image-card"  src="{{asset('storage/'. $new->news_img)}}" alt="">
              <h5>{{$new->news_title}}</h5>
            <div class="news-down">
                <p class="swiper-date" > {{translated_date('d',$new->news_date) }}  <span> . {{ translated_date('M',$new->news_date)}}</span></p>
                <p class="swiper-year" >{{translated_date('Y',$new->news_date)}}</p>
            </div>
          </a>
          </div>
          @endforeach
    </div>

    </div>

  </div>

</div>
</div>


@endsection

