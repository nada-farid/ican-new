<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
 <title>ICAN</title>
<!-- Bootstrap RTL -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


<!-------slider------------>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-------style------------>

<link rel="stylesheet" href="{{asset('frontend/assets/css/styles.css')}}">

</head>

<body>

<!-- ===== Top Header ===== -->
<div class="top-header">
  <div class="container d-flex justify-content-between align-items-center">

    <!-- Logo Right -->
    <div class="logo">
    <img src="{{$setting->logo->first('url')  ?? asset('frontend/assets/images/logo.png')}}">
    </div>

    <!-- Social + Profile Left -->
    <div class="d-flex align-items-center">

      <div class="social-head d-flex align-items-center   ">
       <div class="social-icons"><a href="{{$setting->facebook}}"><i class="fab fa-facebook-f"></i></a></div> 
        <div class="social-icons"> <a href="{{$setting->instagram}}"><i class="fab fa-instagram"></i></a></div> 
      <div class="social-icons">   <a href="{{$setting->twitter}}"><i class="fab fa-x-twitter"></i></a></div> 
      </div>

     <button class="profile-btn" onclick="window.location.href='Profile.html'">
        <i class="fa-solid fa-user me-1"></i> حسابي
      </button>


    </div>

  </div>
</div>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg">
  <div class="container position-relative">

    <!-- Mobile Toggle -->
    <button class="navbar-toggler text-white"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileMenu">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Centered Menu -->
    <div class="collapse navbar-collapse d-none d-lg-flex justify-content-center">
      <ul class="navbar-nav">

        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.home')}}"> الرئيسية  </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.about')}}"> من نحن  </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="community.html"> المجتمع   </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.stories')}}"> قصص من الواقع   </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.honored')}}"> كيف نُكرّم في ICan؟   </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.faq')}}">  الأسئلة الشائعة  </a>  </li>
        <li class="nav-item">  <a class="nav-link" href="{{route('frontend.contact')}}">   تواصل معنا  </a>  </li>

        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"
             data-bs-toggle="dropdown" href="#">
            <i class="fa-solid fa-briefcase me-1"></i> الخدمات
          </a>

          <ul class="dropdown-menu dropdown-menu-end">

            <li><a class="dropdown-item" href="#">تصميم مواقع</a></li>
            <li><a class="dropdown-item" href="#">تطبيقات موبايل</a></li>
         </ul>
        </li> -->

      </ul>
    </div>

  </div>
</nav>

<!-- ===== Mobile Offcanvas ===== -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">القائمة</h5>
    <button type="button" class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="{{route('frontend.home')}}">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="{{route('frontend.about')}}">من نحن </a></li>
       <li class="nav-item"><a class="nav-link" href="community.html">المجتمع  </a></li>
       <li class="nav-item"><a class="nav-link" href="{{route('frontend.stories')}}">قصص من الواقع   </a></li>
              <li class="nav-item"><a class="nav-link" href="{{route('frontend.honored')}}"> كيف نُكرّم في ICan؟      </a></li>
              <li class="nav-item"><a class="nav-link" href="{{route('frontend.faq')}}"> الأسئلة الشائعة </a></li>
        <li class="nav-item"><a class="nav-link" href="{{route('frontend.contact')}}">تواصل معنا</a></li>
<!-- 
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse"
           href="#subMenuMobile">
          الأعمال
        </a>
        <div class="collapse mt-2" id="subMenuMobile">
          <a class="nav-link ps-4" href="#">مشروع 1</a>
          <a class="nav-link ps-4" href="#">مشروع 2</a>
          <a class="nav-link ps-4" href="#">مشروع 3</a>
        </div>
      </li> -->

    
    </ul>
  </div>
</div>
 @yield('content')
<!------footer------>
<div class="footer ">
  <div class="container">
    <div class="row">
      <div class="col-md-6 d-flex  align-items-center">جميع الحقوق محفوظة ICAN © 2026  </div>
        <div class="col-md-6 ">
          <ul class="d-flex  align-items-center">
            <li> <a href="#">من نحن </a></li>
             <li> <a href="#">كيف نعمل؟</a></li>
              <li> <a href="#">سياسة الخصوصية</a></li>
               <li> <a href="#">تواصل معنا</a></li>
          </ul>
        </div>
    </div>
  </div>
</div>
<!------footer------>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  const heroSwiper = new Swiper('.hero-slider', {
    loop: true,
    speed: 1200,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    parallax: true,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    rtl: true, 
  });

  const testimonialSwiper = new Swiper('.testimonial-swiper', {
    loop: true, 
    speed: 800,
    slidesPerView: 1, 
    spaceBetween: 20,
    breakpoints: {
      768: {
        slidesPerView: 2,
        spaceBetween: 30,
      },
      1024: {
        slidesPerView: 3,
        spaceBetween: 30,
      },
    },
    navigation: {
      nextEl: '.swiper-button-next-testimonial', 
      prevEl: '.swiper-button-prev-testimonial',
    },
    rtl: true, 
  });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('frontend/assets/js/main.js')}}"></script>

@yield('scripts')

</body>
</html>