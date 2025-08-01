

//   var swiper = new Swiper("mySwiperhidden", {
//       navigation: {
//         nextEl: ".swiper-button-next",
//         prevEl: ".swiper-button-prev",
//       },
//     });


// document.addEventListener('DOMContentLoaded', function () {
//     var mySwiperc1 = new Swiper('.mySwiperhiddenc1', {
//       // Slayt geçişinin nasıl olacağına dair ayarlar
//       slidesPerView: 1,
//       loop: false,
//       navigation: {
//         nextEl: '.mySwiperhiddenc1 .swiper-button-next',
//         prevEl: '.mySwiperhiddenc1 .swiper-button-prev',
//       },
//     });
//   });
  
  
  
  
  
// document.addEventListener('DOMContentLoaded', function () {
//     var mySwiperc1 = new Swiper('.mySwiperhiddenc2', {
//       // Slayt geçişinin nasıl olacağına dair ayarlar
//       slidesPerView: 1,
//       loop: false,
//       navigation: {
//         nextEl: '.mySwiperhiddenc2 .swiper-button-next',
//         prevEl: '.mySwiperhiddenc2 .swiper-button-prev',
//       },
//     });
//   });
  
  
  
  // Swiper kütüphanesini eklediğinizden emin olun
// Ayrıca, tüm sliderların ayarlarını burada yapabilirsiniz
// Bu örnekte sadece temel ayarları göstereceğim

document.addEventListener("DOMContentLoaded", function () {
  // Swiper sınıflarını içeren bir dizi oluşturun
  const sliderClasses = [ "slider-9", "slider-10"];
  
  // Her sınıf için bir Swiper oluşturun
  sliderClasses.forEach(function (sliderClass) {
    new Swiper(`.${sliderClass}`, {
      // Swiper ayarları buraya gelir
      // Örneğin, dökümantasyona göre bu ayarlara sahip bir slider:
      slidesPerView: 1,
      loop:false,
      navigation: {
        nextEl: `.${sliderClass}-next`,
        prevEl: `.${sliderClass}-prev`,
      },
    });
  });
});

  
  

 


