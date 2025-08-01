var swiper = new Swiper(".mySwiper", {
     autoplay: {
    delay: 3500,
  },
    pagination: {
      el: ".mySwiper .swiper-pagination",
      type: "progressbar",
    },
    navigation: {
      nextEl: ".mySwiper .swiper-button-next",
      prevEl: ".mySwiper .swiper-button-prev",
    },
  });
  
  
  

var sectionVisible = false;

let previousScrollY = window.scrollY; 
window.addEventListener('scroll', function() {
  let currentScrollY = window.scrollY; 
    const resetDiv = document.querySelector('.image-lazy'); 
    


var nav=document.querySelector('.head-left nav');
var headnav=document.querySelector('#navbarExample01');

let firsText=document.querySelector('.head-container .head-left h1');
var hiddenbtn=document.querySelector('.mySwiper .hidden-button');
var hiddentext=document.querySelector('.first-slider .mySwiper .slider-heading');

  if (currentScrollY > previousScrollY) { 
    resetDiv.style.height = '0'; 
      resetDiv.style.padding = '0'; 
        resetDiv.style.opacity = '0'; 
        resetDiv.style.marginTop='0';
  hiddenbtn.style.opacity='1';
  hiddenbtn.style.display='block';
  hiddentext.style.opacity='1';
  firsText.style.visibility='hidden';
  }
 
  else { 
    resetDiv.style.height = '150px';
      resetDiv.style.padding = '20'; 
        resetDiv.style.opacity = '1'; 
   hiddenbtn.style.opacity='0';
   hiddentext.style.opacity='0';
   hiddenbtn.style.display='none';
  firsText.style.visibility='visible';
resetDiv.style.marginTop='15px';

  }

});


function handleScroll() {
  var section = document.querySelector('.about-down');
  var sectionRect = section.getBoundingClientRect();
  var scrollPosition = window.scrollY;

  var divToHide = document.querySelector('header');
  var hiddenhead = document.querySelector('.project-header');
  var scrollThreshold = 500;

  if (scrollPosition >= scrollThreshold) {
    divToHide.style.display = 'none';
    hiddenhead.style.display='flex';
  } else {
    divToHide.style.display = 'block';
    hiddenhead.style.display='none';
  }
}

window.addEventListener('scroll', handleScroll);





