
@extends('front.layouts.front')
@push('css')

<style>
    .month-button.selected {
    background-color: {{$card->block->project->company->color}} !important;
}
.month-slider-filter:first-child{
    margin-top:30px;
}
.detail-slider-side .mySwiperslider .swiper-slide{
    overflow:hidden;
}
</style>
@endpush
@section('content')

<div class="card-filter-detail">
    @if($card->type == "object")
    <div class="object-cont">
        <div class="object-cont-img">
             <img id="photo" src="{{asset('storage/'.$card->image)}}" alt="">
        </div>
       
       <div class="d-flex" >
        <div class="obj-icon" > <div class="rect rect-1"></div> <span>Satılıb</span></div>
          <div class="obj-icon" ><div class="rect rect-2"></div>  <span>Satışdadır</span></div>
         
    </div>
    <div class="plus-min"> 
     <button id="zoom-in-button">+</button>
    <button id="zoom-out-button">-</button>
    </div>
    </div>

    @endif
    
       @if($card->type == "house")
    <div class="filter-detail-container">
        <div class="detail-slider-side">
            <div class="swiper mySwiperslider">
              
                <div class="swiper-wrapper">
                  <div class="swiper-slide selected fotos-zoom"  data-month="slide1"><img src="{{asset('storage/'.$card->layout)}}" alt=""></div>
                  <div class="swiper-slide fotos-zoom" data-month="slide2"><img src="{{asset('storage/'.$card->image)}}" alt=""></div>
                  <div class="swiper-slide fotos-zoom" data-month="slide3"><img src="{{asset('storage/'.$card->block->image)}}" alt=""></div>
                </div>
                <div class="swiper-pagination"></div>
                 
              </div>
              <div class="month-slider-filter">
                <button class="month-button" data-month="slide1">{{$statics->where('id',28)->first()->title}}</button>
                <button class="month-button" data-month="slide2">{{$statics->where('id',27)->first()->title}}</button>
                <button class="month-button" data-month="slide3">{{$statics->where('id',29)->first()->title}}</button>
              </div>
               @endif
        </div>

       @if($card->type == "house")
        <div class="detail-right-side">
            <div class="detail-right-innner">
              <h4><span id="room1" data-room="{{$card->room}}" > {{$card->room}} {{$statics->where('id',30)->first()->title}} </span> <span id="area1" data-area="{{$card->area}}">{{$card->area}} m² </span> </h4>
           <div style="display:none;" >
<select name="room" onchange="_changeRoom(this)" id="room">
    <option value="1" null>1 {{$statics->where('id',36)->first()->title}}</option>
    <option value="2" selected="">2 {{$statics->where('id',36)->first()->title}}</option>
    <option value="3" null="">3 {{$statics->where('id',36)->first()->title}}</option>
    </select>
    
                <!--<select name="area" onchange="_selectArea(this)" id="area">-->
                <!--<option data-area="{{$card->area}}" selected value="">{{$card->area}} m²</option>-->
                <!--</select>-->
<select name="area" onchange="_selectArea(this)" id="area">
    <option data-area="85.65" selected="" value="1">85.655 m²</option>
    <option data-area="58.46" null="" value="2">58.46 m²</option>
    <option data-area="59.94" null="" value="3">59.94 m²</option>
    <option data-area="60.49" null="" value="4">60.49 m²</option>
    <option data-area="64.78" null="" value="5">64.78 m²</option>
</select>

           
            <p id="monthPeriod">12 {{static_get(40)}}</p>
           </div>
           

              <div class="inner-calculator">
                <div class="for-select-border">
                  <label>{{$statics->where('id',31)->first()->title}}</label>
                  <select name="percent" onchange="_changePercent(this)" id="percent"><option data-area="30" selected="" value="1">30%</option><option data-area="40" null="" value="2">40%</option><option data-area="50" null="" value="3">50%</option><option data-area="75" null="" value="4">75%</option><option data-area="90" null="" value="5">90%</option><option data-area="100" null="" value="6">100%</option></select>
              </div>
              <div class="for-select-border">
                <label> {{$statics->where('id',32)->first()->title}}</label>
                <select name="month" onchange="_changeMonth(this)" id="month"><option data-area="12" selected="" value="1">12 {{$statics->where('id',33)->first()->title}}</option><option data-area="18" null="" value="2">18 {{$statics->where('id',33)->first()->title}}</option><option data-area="24" null="" value="3">24 {{$statics->where('id',33)->first()->title}}</option></select>
            </div>
                <div class="price"> 
                <div class="price-inner" style="display:flex;flex-direction:column;height:50px;background-color:{{$card->block->project->company->color}} !important;">
               <div> {{$statics->where('id',82)->first()->title}} <span id="homePrice"> 50 0000 </span> <span>AZN </span></div>
          
                </div> 
                </div>
                <div class="price-inner-down">      
                <div> {{$statics->where('id',83)->first()->title}}  <br><span id="paymentByMonth"> 50 0000 </span> <span>AZN </span> </div>
               <div>  {{$statics->where('id',84)->first()->title}}<br> <span id="initialPaymet"> 50 0000 </span> <span>AZN </span>  </div></div> 

            </div>

                
               
                <div class="all-des" style="   display:flex;
    flex-wrap:wrap; 
    justify-content:space-between;">
               {!! $card->description!!}
               </div>
            </div>
        </div>
        @endif
    </div>
</div>




@endsection
@push('js')

<script>
    const zoomedImages = document.querySelectorAll('.fotos-zoom img');
    
    console.log( zoomedImages);
        zoomedImages.forEach((image) => {
            image.addEventListener('mouseenter', () => {
                image.style.transform = 'scale(1.25)';
                 image.style.transition = 'transform 0.1s';
            });

          image.addEventListener('mousemove', (e) => {
        const x = e.offsetX / image.clientWidth;
        const y = e.offsetY / image.clientHeight;
        const maxTranslate = 40; // Maksimum taşıma miktarını belirleyin

        // Taşıma miktarını hesaplayın ve sınırlamaları ekleyin
        const translateX = Math.min(Math.max(-x * maxTranslate, -maxTranslate), 0);
        const translateY = Math.min(Math.max(-y * maxTranslate, -maxTranslate), 0);

        image.style.transform = `scale(1.25) translate(${translateX}px, ${translateY}px)`;
    });

    image.addEventListener('mouseleave', () => {
        image.style.transform = 'scale(1)';
        image.style.transition = 'transform 0.1s'; // İyi bir deneyim için geçiş ekleyin
    });
        });


</script>

<script>
    // const photo = document.getElementById('photo');
    // const zoomInButton = document.getElementById('zoom-in-button');
    // const zoomOutButton = document.getElementById('zoom-out-button');

    // let currentScale = 1; // Başlangıçta ölçek 1 (normal boyutta)

    // zoomInButton.addEventListener('click', () => {
    //     currentScale *= 1.2; // 1.2 kat büyütme
    //     photo.style.transform = `scale(${currentScale})`;
    // });

    // zoomOutButton.addEventListener('click', () => {
    //     currentScale /= 1.2; // 1.2 kat küçültme
    //     photo.style.transform = `scale(${currentScale})`;
    // });
</script>
<script>

// const container = document.getElementById('container');
// let isDragging = false;
// let startPositionX = 0;
// let currentTranslateX = 0;

// container.addEventListener('mousedown', (e) => {
//     isDragging = true;
//     startPositionX = e.clientX - container.getBoundingClientRect().left;
//     container.style.cursor = 'grabbing';
//     container.style.userSelect = 'none'; // Metin seçimini engeller
//     container.style.transition = 'none'; // Geçiş efektini kapatır
// });

// document.addEventListener('mousemove', (e) => {
//     if (!isDragging) return;

//     const currentPositionX = e.clientX - container.getBoundingClientRect().left;
//     const deltaX = currentPositionX - startPositionX;
//     currentTranslateX += deltaX;

//     // İçeriği kaydırma
//     container.scrollLeft = currentTranslateX;

//     startPositionX = currentPositionX;
// });

// document.addEventListener('mouseup', () => {
//     if (isDragging) {
//         isDragging = false;
//         container.style.cursor = 'grab';
//         container.style.userSelect = 'auto'; // Metin seçimini tekrar etkinleştirir
//         container.style.transition = ''; // Geçiş efektini tekrar etkinleştirir
//     }
// });
</script>
<script>
//     const photo = document.querySelector('#photo');
// let isDragging = false;
// let startPositionX = 0;
// let currentTranslateX = 0;

// photo.addEventListener('mousedown', (e) => {
//     isDragging = true;
//     startPositionX = e.clientX - photo.getBoundingClientRect().left;
//     photo.style.cursor = 'grabbing';
//     photo.style.userSelect = 'none'; // Kullanıcının metin seçimini engeller
// });

// document.addEventListener('mousemove', (e) => {
//     if (!isDragging) return;

//     const currentPositionX = e.clientX - photo.getBoundingClientRect().left;
//     const deltaX = currentPositionX - startPositionX;

//     // İçeriği sürükleme
//     photo.style.transform = `translateX(${currentTranslateX + deltaX}px)`;
// });

// document.addEventListener('mouseup', () => {
//     if (isDragging) {
//         isDragging = false;
//         currentTranslateX += startPositionX - (currentTranslateX + startPositionX);
//         photo.style.cursor = 'grab';
//         photo.style.userSelect = 'auto'; // Kullanıcının metin seçimini tekrar etkinleştirir
//     }
// });

</script>

<script>
 
            // slider month section with live camera
var swiper = new Swiper(".mySwiperslider", {
  slidesPerView: 1, // Display one slide at a time
  spaceBetween: 30,
  freeMode: true,
  pagination: {
    el: ".mySwiperslider .swiper-pagination",
    clickable: true,
  },
});


// Ay düğmelerini seçme
var monthButtons = document.querySelectorAll(" .month-slider-filter .month-button");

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
var slides= document.querySelectorAll(".mySwiperslider .swiper-slide");
    // Slaytları filtreleme
    slides.forEach(function (slide) {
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
monthButtons[0].classList.add("selected");

</script>
        <!--<script src="{{asset('assets/js/calculator/initialCalc'.$card->block->project->company->id.'.js')}}"></script>-->
        <!--<script src="{{asset('assets/js/calculator/calc'.$card->block->project->company->id.'.js?v='.time())}}"></script>-->
        <script>
            // initialPaymet();
        </script>
     <script src="{{asset('assets/js/calculator/initialCalc'.$card->block->project->id.'.js?v='.time())}}"></script>
    <script src="{{asset('assets/js/calculator/calc'.$card->block->project->id.'.js?v='.time())}}"></script>
    <script>
            
           // Sayfa içeriği yüklendikten sonra çalıştırılacak bir JavaScript kodu
document.addEventListener("DOMContentLoaded", function() {
  
   var selectRooms = document.getElementById('room');
    selectRooms.value = document.getElementById("room1").getAttribute('data-room');
    var event = new Event('change', { bubbles: true });
    selectRooms.dispatchEvent(event);
    
    

    var selectArea = document.getElementById("area");
    var dataAreaValueToSelect = document.getElementById("area1").getAttribute('data-area');
    var optionToSelect = Array.from(selectArea.options).find(option => option.getAttribute('data-area') === dataAreaValueToSelect);
if (optionToSelect) {
    optionToSelect.selected = true;
    selectArea.dispatchEvent(new Event('change'));
}

    initialPaymet();
});
        </script>
@endpush
