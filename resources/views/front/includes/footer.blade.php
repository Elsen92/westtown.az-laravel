<!-- footer -->
<footer>
    <div class="footer-inner">

        <div class="footer-top">
            <div class="logo">
                <a href="/"> 
                <img src=" {{asset('assets/images/df.png')}}" alt="">
                </a>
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
                    <p>{{static_get(74)}} {{static_get(80)}}</p>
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
                        <!--<p><a href="https://api.westhospital.az/az/#hover-cards">Layihələr</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>-->
                        <ul class="res-hidden">
                            @foreach($companies as $company)
                            <li><a href="{{route('card-index',$company->id)}}">{{$company->name}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="footer-nav-1">
                        <p><a href="#calculator-container">Alış şərtləri</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>
                        <ul class="res-hidden">
                            <li><a href="#calculator-container">{{static_get(51)}}</a></li>
                            <li><a href="#calculator-container">{{static_get(52)}}</a></li>
                        </ul>
                    </div>
                    <div class="footer-nav-1">
                        <p><a href="javascript:void(0)">Şirkət haqqında</a> <i class="fa-solid hidden-icon fa-circle-plus"></i></p>
                        <ul class="res-hidden">
                           <li><a href="/allnews">{{static_get(63)}}</a></li>
                            <li><a href="/#news">{{static_get(64)}}</a></li>


                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">

            <!--<div class="bottom-left">{{static_get(65)}}</div>-->
            <div class="bottom-right">
                <div class="right-1">{{static_get(66)}}</div>
                <div class="right-2" style="display:flex;align-items:center;"><p>by</p><a href="https://jugaad.az/" target="_blank"><img src="{{asset('assets/images/jugaadlogo.webp')}}" alt="jugaad" ></a>
            </div>

        </div>

    </div>



</footer>
