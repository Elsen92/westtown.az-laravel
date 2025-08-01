<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{asset('storage/'.'icon-site.webp')}}">
    <title>West Town</title>
    
    <!--font awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- bootstrap -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

<!--home css-->
<link rel="stylesheet" href="{{asset('assets/css/home.css?v='.time())}}">
<!-- swiper -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<!-- card css -->
<link rel="stylesheet" href="{{asset('assets/css/cards.css?v='.time())}}">
 <!--font awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- filter and card detail css -->
<link rel="stylesheet" href="{{asset('assets/css/carddetail.css?v='.time())}}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:ital@0;1&family=Libre+Baskerville&family=Montserrat:wght@200;300&family=Poppins:wght@200;300&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{asset('assets/css/style.css?v='.time())}}">
<!--responsive-->
<link rel="stylesheet" href="{{asset('assets/css/responsive.css?v='.time())}}">
</head>

@stack('css')

<body>

<!-- Main navbar -->
@include('front.includes.header')
<!-- /main navbar -->

            @yield('content')

<!-- Footer -->
@include('front.includes.footer')
<script>



    document.addEventListener("DOMContentLoaded", function() {
        const cardContent = document.querySelector('.right .card-content');
    
        cardContent.style.display = 'block';
    });

    function showCard(cardNumber) {
        const cards = document.getElementsByClassName("card");
        
        // const displayedCard = document.getElementById("displayedCard");
        const displayedCard = cards[0];

        
        for (let i = 0; i < cards.length; i++) {
            cards[i].classList.remove("active");
        }

        cards[cardNumber - 1].classList.add("active");

        const cardContent = document.getElementById(`card${cardNumber}-content`);
        const cardContents = document.getElementsByClassName("card-content");

        for (let i = 0; i < cardContents.length; i++) {
            cardContents[i].style.display = "none";
        }

        cardContent.style.display = "block";
    }

</script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="{{asset('assets/js/home.js')}}"></script>
<!-- swiper slider -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<!-- first slider js -->
<script src="{{asset('assets/js/inner-cardslider.js?v='.time())}}"></script>
<script src="{{asset('assets/js/sliderandtab.js?v='.time())}}"></script>
<!-- obyektleri filter etmek ucun  -->



<script>
    // Exit-cam düğmesini seçiyoruz
var exitCamButton = document.querySelector('.exit-cam');

// Cam-video div'ini seçiyoruz
var camVideoDiv = document.querySelector('.cam-video');


// Exit-cam düğmesine tıklama olayını ekliyoruz
exitCamButton.addEventListener('click', function() {
    // Cam-video div'inin stil özelliğini değiştiriyoruz
    camVideoDiv.style.display = 'none';
});

// Göster düğmesini seçiyoruz
var showCamVideoButton = document.getElementById('show-cam-video');


showCamVideoButton.addEventListener('click', function() {

    //  var allDivs = document.querySelectorAll('div');
    //   for (var i = 0; i < allDivs.length; i++) {
    //     allDivs[i].style.display = 'none';
    // } 
    var header=document.querySelector('.project-header');
    header.style.display='none';
    header.style.position='static';
        camVideoDiv.style.display = 'flex';
          camVideoDiv.style.position = 'fixed';
        camVideoDiv.style.zIndex= '90';
      
});

</script>
<!-- card js include footer -->
<script src="{{asset('assets/js/card.js')}}"></script>


<script> 
 var swiper = new Swiper(".mySwiperhidden", {
      navigation: {
        nextEl: ".mySwiperhidden .swiper-button-next",
        prevEl: ".mySwiperhidden .swiper-button-prev",
      },
    });
    </script>
<!-- gen plan click building and see description -->
<script>
    $(document).ready(function () {
         $('.img-plan').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden').css('display', 'block');

        });
        $('.korpus-button').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden').css('display', 'none');
        });
        
        
        $('.img-plan1').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden1').css('display', 'block');

        });
        $('.korpus-button1').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden1').css('display', 'none');
        });
        
        
         $('.img-plan2').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden2').css('display', 'block');

        });
        $('.korpus-button2').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden2').css('display', 'none');
        });
        
        
         $('.img-plan3').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden3').css('display', 'block');

        });
        $('.korpus-button3').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden3').css('display', 'none');
        });
        
         $('.img-plan4').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden4').css('display', 'block');

        });
        $('.korpus-button4').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden4').css('display', 'none');
        });
        
         $('.img-plan5').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden5').css('display', 'block');

        });
        $('.korpus-button5').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden5').css('display', 'none');
        });
        
        
         $('.img-plan6').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden6').css('display', 'block');

        });
        $('.korpus-button6').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden6').css('display', 'none');
        });
        
        
         $('.img-plan7').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden7').css('display', 'block');

        });
        $('.korpus-button7').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden7').css('display', 'none');
        });
        
        
         $('.img-plan8').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden8').css('display', 'block');

        });
        $('.korpus-button8').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden8').css('display', 'none');
        });
        
        
         $('.img-plan9').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden9').css('display', 'block');

        });
        $('.korpus-button9').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden9').css('display', 'none');
        });
        
        
         $('.img-plan10').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden10').css('display', 'block');

        });
        $('.korpus-button10').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden10').css('display', 'none');
        });
        
        
         $('.img-plan11').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden11').css('display', 'block');

        });
        $('.korpus-button11').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden11').css('display', 'none');
        });
        
        
         $('.img-plan12').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden12').css('display', 'block');

        });
        $('.korpus-button12').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden12').css('display', 'none');
        });
        
        
         $('.img-plan13').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden13').css('display', 'block');

        });
        $('.korpus-button13').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden13').css('display', 'none');
        });
        
        
         $('.img-plan14').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden14').css('display', 'block');

        });
        $('.korpus-button14').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden14').css('display', 'none');
        });
        
        
         $('.img-plan15').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden15').css('display', 'block');

        });
        $('.korpus-button15').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden15').css('display', 'none');
        });
        
        
         $('.img-plan16').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden16').css('display', 'block');

        });
        $('.korpus-button16').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden16').css('display', 'none');
        });
        
        // apartment
        $('.img-plan0').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden0').css('display', 'block');

        });
         $('.korpus-button0').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden0').css('display', 'none');
        });
        
        
        // // abseron
        $('.img-plan18').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden18').css('display', 'block');

        });
        $('.korpus-button18').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden18').css('display', 'none');
        });
        $('.img-plan19').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden19').css('display', 'block');

        });
         $('.korpus-button19').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden19').css('display', 'none');
        });
        $('.img-plan20').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden20').css('display', 'block');

        });
         $('.korpus-button20').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden20').css('display', 'none');
        });
        $('.img-plan21').click(function (event) {
            event.preventDefault();
            $('.gen-plan-img').css('display', 'none');
            $('.buttons-swiper').css('display', 'none');
            $('.plan-hidden21').css('display', 'block');

        });
         $('.korpus-button21').click(function () {
            $('.gen-plan-img').css('display', 'block');
            $('.buttons-swiper').css('display', 'block');
            $('.plan-hidden21').css('display', 'none');
        });
        
        const swiper_plan1 = new Swiper('.hidden-plan-img', {
  // Optional parameters
  direction: 'vertical',
  loop: true,

  // If we need pagination
  pagination: {
    el: '.hidden-plan-img .swiper-pagination',
  },

  // Navigation arrows
  navigation: {
    nextEl: '.hidden-plan-img .swiper-button-next',
    prevEl: '.hidden-plan-img .swiper-button-prev',
  },

  // And if we need scrollbar
  scrollbar: {
    el: '.hidden-plan-img .swiper-scrollbar',
  },
});
    });
</script>


<!-- filter js -->
<script src="{{asset('assets/js/cardsfilter.js')}}"></script>

<!-- obyekt filter -->
<script>


    function gosterKart(kart) {
        var detaylar = document.getElementById('selectedCardDetails');
        detaylar.innerHTML = '';

        var kartKlon = kart.cloneNode(true);
        kartKlon.classList.remove('selected');
        detaylar.appendChild(kartKlon);

        var kartText = kart.getElementsByClassName('description')[0].innerText;

      
        
        var selectedCard = document.querySelector('.right2 .card.selected');
        if (selectedCard) {
            selectedCard.style.display = 'none';
            selectedCard.classList.add('selected');
        }
        // kart.style.display = 'block';
        kart.classList.remove('selected');

// var cards=document.querySelectorAll('.card-left-side .card');
// cards.forEach((kart) =>{
//      kart.addEventListener('click', () => {
//     // Tüm kartlardaki "selected" sınıfını kaldırın
//     kartlar.forEach((otherKart) => {
//       otherKart.classList.remove('selected');
//     });

//     // Tıklanan kartın üzerine "selected" sınıfını ekleyin
//     kart.classList.add('selected');
//   });
// });

        // Get the data-odasayisi attribute value
        var odaSayisi = kart.getAttribute('data-odasayisi');

        // Call toggleFilter() with the corresponding filter (if you have this function)
        // toggleFilter(odaSayisi);
    }
</script>





<!-- include header change language -->
<script>
    // select language

    document.addEventListener("DOMContentLoaded", function() {
        var icon = document.getElementById("icon");
        var options = document.getElementById("options");

        icon.addEventListener("click", function() {
            options.style.display = (options.style.display === "block") ? "none" : "block";
        });

        var optionItems = options.getElementsByTagName("a");
        for (var i = 0; i < optionItems.length; i++) {
            optionItems[i].addEventListener("click", function() {
                var selectedOption = this.getAttribute("data-value");
                // Seçilen seçenekle ilgili işlemleri burada gerçekleştirin.
                options.style.display = "none";
            });
        }
    });
</script>


<!-- gen plan slider -->
<script src="{{asset('assets/js/gen-plan-slider.js?v='.time())}}"></script>
<script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>

<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBU_fUP64qjD4PCIW98-tKkVAkbYLj30pc&map_ids=c5f38faef437cfb1&callback=initMap">
</script>
<script src="{{asset('assets/js/header.js')}}"></script>
@stack('js')
</body>
</html>
