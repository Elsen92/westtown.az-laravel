
// Navbar toggler elementini seçin
// Navbar toggler elementini seçin
var navbarToggler = document.querySelector(".navbar-toggler");

// Collapse elementini seçin
var collapseElement = document.querySelector(".collapse");

let langs=document.querySelector("header .icon select");
// Navbar toggler elementine tıklandığında çağrılacak işlevi tanımlayın
navbarToggler.addEventListener("click", function() {
  // Collapse elementinin mevcut display değerini alın
  var currentDisplay = window.getComputedStyle(collapseElement).getPropertyValue("display");
 langs.style.color='black';
  // Collapse elementinin display değerini toggle (değiştir) edin
  collapseElement.style.display = (currentDisplay === "none") ? "flex" : "none";
});


//  header section image -->
document.addEventListener('DOMContentLoaded', function () {
  var mySwiper = new Swiper('.mySwiper7', {
    // Slayt geçişinin nasıl olacağına dair ayarlar
    slidesPerView: 1,
    loop: true,
    navigation: {
      nextEl: '.custom-next-button',
      prevEl: '.custom-prev-button',
    },
      // Otomatik oynatma ayarları
    autoplay: {
      delay: 2000, // Her slaytın gösterim süresi (milisaniye cinsinden)
      disableOnInteraction: false, // Kullanıcı etkileşimi sonrası otomatik oynatmayı devre dışı bırakma
    },
  });
  });


// header section end


// change color when page scrolling
var nav = document.querySelector('nav');
const navLinks = document.querySelectorAll('nav .navbar-nav .nav-link');
  const icons = document.querySelectorAll('.icon i');
  const options = document.getElementById('options');
  const phoneNumber = document.querySelector('header .header-num a');
  const ruSpan = document.querySelector('header select');
    const ruSpanRespon = document.querySelector('.responsive-icons select');
  const phoneNumberLink = document.querySelector('.header-right .language-dropdown ');
  const navlink = document.querySelector('.nav-link');
  var logo1 = document.querySelector(".logo1");
  var logo2 = document.querySelector(".logo2");

  const scrolledBgColor = 'white'; // Scroll yaparken navbarın arka plan rengi
  const defaultBgColor = ''; // Scroll yapmadığınızda navbarın varsayılan arka plan rengi
  const scrolledColor = 'black'; // Scroll yaparken ikonların ve etiketlerin rengi
  const defaultColor = ''; // Scroll yapmadığınızda ikonların ve etiketlerin varsayılan rengi
  
window.addEventListener('scroll', function () {
  
  

  if (window.scrollY > 0) {
    nav.style.backgroundColor = scrolledBgColor;
    navLinks.forEach(function (link) {
      link.style.color = scrolledColor;
     
    });
   
  // When scrolled, hide logo1 and show logo2
  logo1.style.display = "none";
  logo2.style.display = "block";
   phoneNumberLink.style.color=scrolledColor;
      phoneNumber.style.color=scrolledColor;
          ruSpanRespon.style.color=scrolledColor;

      
//   if(scrolledBgColor){
//     options.style.backgroundColor = scrolledBgColor;

//   }
   
  } else {
    nav.style.backgroundColor = defaultBgColor;
    navLinks.forEach(function (link) {
      link.style.color = defaultColor;
    });
    icons.forEach(function (icon) {
      icon.style.color = defaultColor;
    });
     // When not scrolled, show logo1 and hide logo2
     logo1.style.display = "block";
     logo2.style.display = "none";
    // options.style.backgroundColor = white;
    phoneNumber.style.color = defaultBgColor;
    ruSpan.style.color = defaultColor;
    ruSpanRespon.style.color=defaultBgColor;
    phoneNumberLink.style.color = defaultBgColor;
      scrolledBgColor.style.color=defaultBgColor;
  }
});


  
//   Event handler for when hovering over the .nav element
//  nav.addEventListener("mouseover", function () {
//   logo1.style.display = "none";
//   logo2.style.display = "block";
  
// });

// Event handler for when the mouse leaves the .nav element
// nav.addEventListener("mouseout", function () {
//   logo1.style.display = "none";
//   logo2.style.display = "block";
// });
  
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
  