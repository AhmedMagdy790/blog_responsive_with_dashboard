
const menuActive = [];

/*===== MENU SHOW =====*/ 
const showMenu = (showId, navId) =>{
    const show = document.getElementById(showId),
    nav = document.getElementById(navId)

    if(show && nav){
        show.addEventListener('click', ()=>{
            // Remove use Menu
            if(menuActive.length > 0){
                menuActive.forEach(data => {
                    oldNav = document.getElementById(data.navId);
                    if(oldNav){
                        oldNav.classList.remove('show'); 
                    }
                    menuActive.pop();
                });
            }
            // Show Menu 
            nav.classList.add('show');
            menuActive.push({
                'navId': navId
            });
        })
    }
}

/*===== MENU CLOSE =====*/ 
const closeMenu = (closeId, navId) =>{
    const close = document.getElementById(closeId),
    nav = document.getElementById(navId)

    if(close && nav){
        close.addEventListener('click', ()=>{
            nav.classList.remove('show');

        })
    }
}
// Nav Menu
showMenu('nav-show','nav-menu');
closeMenu('nav-menu_close','nav-menu');
// Nav Menu Right
showMenu('right_header-toggle','header-right');
closeMenu('header-right_close','header-right');


/*==================== Slider ====================*/
let swiper = new Swiper(".breaking_container", {
    centeredSlides: true,
    cssMode: true,
    autoplay: {
        delay: 4400,
        disableOnInteraction: false
    },
    loop: true,
    slidesPerView: 1,
    breakpoints: {
        640: {
            slidesPerView: 1,
            spaceBetween: 0
        },
        768: {
            slidesPerView: 2,
            spaceBetween: 0
        },
        1024: {
            slidesPerView: 3,
            spaceBetween: 0
        },
    },
});


/*==================== Back top ====================*/
const backTopBtn = document.getElementById('back-top-btn');

backTopBtn.addEventListener('click', () => {
    window.scrollTo({
        left: 0,
        top: 0,
        behavior: 'smooth'
    });
});

const showElementScroll = function () {
    if(window.scrollY > 150) {
        backTopBtn.classList.add('active');
    }else {
        backTopBtn.classList.remove('active');
    }
}

window.addEventListener('scroll', showElementScroll);

/*==================== Scroll Navbar smart ====================*/
let lastScroll = 0;
const navbar = document.querySelector('.header');
const headerTop = document.querySelector('.header-top');
const spaceHeader = document.querySelector('.space-header');

window.addEventListener('scroll', () => {
    const currenScroll = window.pageYOffset;


    if(currenScroll > lastScroll) {
        navbar.style.top = "-200px";
        navbar.style.boxShadow = "";
    }else {
       
        if(window.scrollY > 100) {
            headerTop.style.display = 'none';
        }else {
            navbar.style.boxShadow = "0 2px 8px rgba(0, 0, 0, 0)";
            headerTop.style.display = '';

        }
        navbar.style.top = "0px";
    }
    lastScroll = currenScroll + 21;
})

