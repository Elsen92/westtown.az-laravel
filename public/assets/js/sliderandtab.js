document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector('.slider');
    const sliderContent = document.querySelector('.slider-content');
    const slides = document.querySelectorAll('.slide');
    const prevButton = document.querySelector('.slider-nav .prev-button');
    const nextButton = document.querySelector('.slider-nav .next-button');
    const tabs = document.querySelectorAll('.tab');

    sliderContent.style.transform = `translateX(0px)`;
    
    let slideIndex = 0;
    let isVerticalLayout = false;
    let slideWidth = slides[0].clientWidth; // Slide width

    function showSlide(index) {
        if (index < 0) {
            slideIndex = slides.length - 1;
        } else if (index >= slides.length) {
            slideIndex = 0;
        }

        const offset = -slideIndex * slideWidth;

        if (isVerticalLayout) {
            sliderContent.style.transform = `translateY(${offset}px)`;
        } else {
            sliderContent.style.transform = `translateX(${offset}px)`;
        }
        
    }

    function prevSlide() {
    if (slideIndex === 0) {
        // Eğer birinci slidedeysem "disabled" sınıfını ekle
        prevButton.classList.add('disabled');
        return; // Fonksiyonu burada sonlandır
    } else {
        // Bir önceki slayta git
        slideIndex--;
        showSlide(slideIndex);
        
        // "Prev" düğmesine tıkladığınızda "Next" düğmesini etkinleştir
        nextButton.classList.remove('disabled');
    }
}

  function nextSlide() {
        
    // Slayt sonunda değil ve sliderContent'in transform değeri belirli bir sınıra ulaşmadıysa devam et
    if (slideIndex < slides.length - 1 && parseInt(sliderContent.style.transform.split('(')[1]) > -((slides.length - 1) * slideWidth)) {
        
        slideIndex++;
        showSlide(slideIndex);

        // Aktif sekmenin altındaki slayt sayısını al
        const activeTab = document.querySelector('.tab.active');
        const filterClass = activeTab.classList[1];
        const blockCount = Array.from(slides).filter(slide =>
            slide.classList.contains(filterClass) && slide.style.display === 'block'
        ).length;

        // Gösterilen slayt sayısına göre "Next" düğmesini kontrol et
        if (slideIndex >= blockCount - 1) {
            nextButton.classList.add('disabled'); // "Next" düğmesini devre dışı bırak
        }

        // "Next" düğmesine tıkladığınızda "Prev" düğmesini etkinleştir
        prevButton.classList.remove('disabled');
    }
}
// İlk sekme ve ilgili slaytları göster
tabs[0].classList.add('active');
const firstTabClass = tabs[0].classList[1];
slides.forEach(slide => {
    if (slide.classList.contains(firstTabClass)) {
        slide.style.display = 'block';
    } else {
        slide.style.display = 'none';
    }
});

prevButton.addEventListener('click', function () {
    if (!prevButton.classList.contains('disabled')) {
        prevSlide();
        // "Prev" düğmesine tıkladığınızda "Next" düğmesini etkinleştir
        nextButton.classList.remove('disabled');
    }
});

// Başlangıçta "disabled" sınıfını kaldır
nextButton.classList.remove('disabled');

    // function handleResize() {
    //     const screenWidth = window.innerWidth;
    //     const breakpoint = 390;

    //     if (screenWidth <= breakpoint) {
    //         isVerticalLayout = true;
    //     } else {
    //         isVerticalLayout = false;
    //     }

    //     slideWidth = slides[0].clientWidth; // Update slide width
    //     showSlide(slideIndex);
    // }

    prevButton.addEventListener('click', prevSlide);
     nextButton.addEventListener('click', function () {
        if (!nextButton.classList.contains('disabled')) {
            nextSlide();
        }
    });

 tabs.forEach(tab => {
    tab.addEventListener('click', function () {
        // "Prev" düğmesi zaten başlangıçta devre dışı olmalıdır, bu nedenle tekrar eklememize gerek yok
        // "Prev" düğmesi devre dışı değilse, tıklamadan önce kontrol ederiz
        if (!prevButton.classList.contains('disabled')) {
            prevButton.classList.add('disabled');
        }

        // "Next" düğmesi devre dışı ise, tıklamadan önce kaldırırız
        if (nextButton.classList.contains('disabled')) {
            nextButton.classList.remove('disabled');
        }

        const selectedTab = this;
        const filterClass = selectedTab.classList[1];

        tabs.forEach(tab => tab.classList.remove('active'));
        selectedTab.classList.add('active');

        let blockCount = 0; // Block olan slaytların sayısını tutmak için bir sayaç

        slides.forEach(slide => {
            slide.style.display = 'none';
            if (slide.classList.contains(filterClass)) {
                slide.style.display = 'block';
                blockCount++; // Block olan her slaytı say
            }
        });

        slideIndex = 0;
        showSlide(slideIndex);

        console.log(`"${filterClass}" sınıfına sahip ${blockCount} slayt gösteriliyor.`);
    });
});

    window.addEventListener('resize', handleResize);
    window.addEventListener('DOMContentLoaded', handleResize);
    tabs.forEach(tab => tab.addEventListener('click', handleResize));
});
