

var swiperText = new Swiper(".home-benefits-image-slider", {
    speed: 1000,
    slidesPerView: 1,
    initialSlide: 0,
    centeredSlides: true,
    direction: "horizontal",
    breakpoints: {
      900: {
        direction: 'vertical',
        width: undefined,  
        height: 470,      
      }
    },
  navigation: {
        nextEl: '.home-benefits-image-slider .home-benefits-image-slider-next',
        prevEl: '.home-benefits-image-slider .home-benefits-image-slider-prev',
      },
  });
  
  var swiperImage = new Swiper('.home-benefits-text-slider', {
      speed: 1000,
    slidesPerView: 1,
    direction: 'horizontal',
    initialSlide: 0,
     breakpoints: {
      900: {
        direction: 'vertical',
        width: undefined,  
        height: 300,   
      }
    }
  
  });
  
  
// const sliderSection = document.querySelector('.home-benef-cont');

// window.addEventListener('scroll', () => {
//     const scrollPosition = window.scrollY;
//     const sliderTop = sliderSection.offsetTop;
//     const sliderHeight = sliderSection.clientHeight;
//     const sliderBottom = sliderTop + sliderHeight;

//     if (scrollPosition >= sliderTop && scrollPosition <= sliderBottom) {
//         sliderSection.style.position = 'fixed';
//         sliderSection.style.top = '0';
//         sliderSection.style.left = '0';
//         sliderSection.style.width = '100%';
//     } else {
//         sliderSection.style.position = 'relative';
//         sliderSection.style.top = 'auto';
//         sliderSection.style.left = 'auto';
//         sliderSection.style.width = 'auto';
//     }
// });
  
   swiperText.on("slideChange", function (event) {
          const activeIndex = swiperText.activeIndex;
          swiperImage.slideTo(activeIndex); 
         
        });
      
        swiperImage.on("slideChange", function () {
          const activeIndex = swiperImage.activeIndex; 
          swiperText.slideTo(activeIndex); 
                   
        });
      
      
  
         var sliderContainer = document.querySelector('.home-benef-cont');
   
   window.addEventListener('scroll', () => {
  const scrollPosition = window.scrollY;
  
  if (scrollPosition >= 1316 && scrollPosition <= 1360) {
    sliderContainer.classList.add('fixed');
  } else {
    sliderContainer.classList.remove('fixed');
  }
});
   
   
   
   
   
      sliderContainer.addEventListener('wheel', function (event) {
      event.preventDefault();
      var direction = event.deltaY > 0 ? 'next' : 'prev';
  
      if ((direction === 'next' && swiperText.isEnd) ) {
          
          //fdgdg
        document.getElementById('gel').scrollIntoView({ behavior: 'smooth' });

      }
      else if((direction === 'prev' && swiperText.isBeginning)){
          document.getElementById('hover-cards').scrollIntoView({ behavior: 'smooth' });
  
      }
      else {
        swiperText.slideTo(swiperText.activeIndex + (direction === 'next' ? 1 : -1));
  
      }
    });