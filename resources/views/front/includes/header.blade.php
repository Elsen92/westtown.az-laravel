<!-- header -->
<header style="background-image: none; height: 0px;">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg  fixed-top">
        <div class="container-fluid">
            <div class="header-logo">
                <a href="/" class="logo1"> <img src="{{asset('assets/images/df.png')}} " alt=""></a>
                <a href="/" class="logo2"> <img src="{{asset('assets/images/logowest.webp')}} " alt=""> </a>
            </div>

            <div class="responsive-icons">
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
                  

                    @foreach($menus as $h)
                        <li class="nav-item active">
                            <a class="nav-link" aria-current="page" href="{{$h->url}}">{{$h->name}}</a>
                        </li>
                    @endforeach


                </ul>
                <ul class="header-right">
                      <li><div id="icon" class="icon" style="background-image: url({{asset('assets/images/firstslider.jpg')}})">
{{--                            @foreach(config('app.languages') as $lang)--}}
                            {{--                            <span> Ru </span> <i class="fa-solid fa-arrow-down"></i>--}}
{{--                            @endforeach--}}
                            <select onchange="location = this.value;" class="language-dropdown" style="background: transparent; color:white; border:none;">
                                @foreach(config('app.languages') as $lang)
                                    <option value="{{_langUrl($lang)}}" @if($lang==app()->getLocale()) selected @endif>{{$lang}}</option>
                                @endforeach
                            </select>
                        </div>
{{--                        <div id="options" class="options">--}}
{{--                            <a data-value="tr-TR">Tr</a>--}}
{{--                            <a data-value="en-US">Eng</a>--}}
{{--                        </div>--}}
                    </li>
                    <li class="header-num" ><i class="fa-solid fa-phone"></i> <a href="tel:*1006">*1006  </a></li>
                    <!--<li><a href=""> <i class="fa-solid fa-heart"></i></a></li>-->
                    <!--<li><a href=""><i class="fa-solid fa-user"></i></a></li>-->
                </ul>
            </div>
        </div>
    </nav>
    <!-- Navbar -->
<!-- header for projects-->
  
    <!-- Background image -->
    <!-- Swiper -->

    <!--  -->
</header>
 <nav class="project-header ">
     <div class=" project-header-in" > 
                    <ul>
                        <li><a href="#about-project">{{$statics->where('id',1)->first()->title}}</a></li>
                        <li><a href="#location">{{$statics->where('id',2)->first()->title}}</a></li>
                        <li><a href="#general-plan">{{$statics->where('id',3)->first()->title}}</a></li>
                        <li><a href="#construction ">{{$statics->where('id',4)->first()->title}}</a></li>
                        <li><a href="#office">{{$statics->where('id',5)->first()->title}}</a></li>
                    </ul>
                    <div class=" project-logo1">
                          <div class="project-logo" style="background-color: #f4f7f9">
                    <div class="project-logo-inner">
                        @if(isset($card))
    <img src="{{ asset('storage/' . $card->logo) }}" alt="">
    @endif
                    </div>
                    <div class="logo-icon">
                        <a href="#about-project"> <i class="fa-solid fa-location-dot"></i> </a>

                    </div>
                </div>
                    </div>
                    </div>
                </nav>
