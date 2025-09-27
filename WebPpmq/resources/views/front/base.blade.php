{{-- <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sehatin Aja</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <!-- Link Google Font Poppins -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{asset('front/mycss/style.css')}}" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
  </head>
  <style>
  /* Ganti margin-top jadi padding-top supaya spacenya di dalam hero, bukan di luar */
  .hero {
    padding-top: 80px !important; /* tinggi navbar + jarak */
    margin-top: 0 !important;
  }

  @media (max-width: 991px) {
    .hero {
      padding-top: 110px !important;
    }
  }

  @media (max-width: 576px) {
    .hero {
      padding-top: 130px !important;
    }
  }
</style>

  <body>
<nav id="navbar" class="navbar navbar-expand-lg bg-white shadow-sm py-3 fixed-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="#">
      <img src="{{asset('front/assets/Group 43.png')}}" alt="Logo" class="logo-img" />
      <span class="logo-text">PPMQ</span>
    </a>

    <!-- Toggle Button -->
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNav"
      aria-controls="navbarNav"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2 gap-lg-3 text-start mt-0 mt-lg-0">
        <li class="nav-item">
          <a class="nav-link text-primary fw-semibold" href="#tentang">Tentang Kami</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-primary fw-semibold" href="#fitur">Fitur</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-primary fw-semibold" href="#download">Download</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

   <!-- <div style="margin-bottom: 70px"></div> -->

    <!-- Section Hero -->
    <section class="hero py-5">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-6 text-lg-start mb-4 mb-lg-0">
            <h1 class="hero-title mb-3 ">
              Yuk mulai perjalanan <br />sehatmu bareng <br />Sehatin!
            </h1>
            <p class="hero-desc">
              Lacak suasana hati, buat to-do list
              <br class="d-none d-md-block" />
              harian, dan baca artikel kesehatan
            </p>
            <button class="btn btn-download">Unduh Aplikasi</button>
          </div>
         <div class="col-lg-6 d-flex justify-content-center" style="padding-top: 40px;">
  <img
    src="{{asset('front/assets/iMockup - iPhone 14 (3).png')}}"
    alt="Mockup App Sehatin"
    class="img-fluid hero-img"
    style="display: block; margin-left: auto; margin-right: auto; width: 100%; padding: 0 28px;"
  />
</div>

        </div>
      </div>
    </section>

    <!-- Section Hero
    <section class="hero py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 text-lg-start mb-4 mb-lg-0">
            <h1 class="hero-title mb-3">
              Yuk mulai perjalanan <br />sehatmu bareng <br />Sehatin!
            </h1>
            <p class="hero-desc">
              Lacak suasana hati, buat to-do list
              <br class="d-none d-md-block" />
              harian, dan baca artikel kesehatan
            </p>
            <button class="btn btn-download">Unduh Aplikasi</button>
          </div>
          <div class="col-lg-6 text-center">
            <img
              src="assets/iMockup - iPhone 14 (3).png"
              alt="Mockup App Sehatin"
              class="img-fluid hero-img"
            />
          </div>
        </div>
      </div>
    </section> -->

    <section class="tentang-kami section-rounded">
      <div class="container d-flex align-items-center flex-column">
        <!-- <h1 class="about-title">About Us</h1> -->
        <!-- Judul baru -->
        <div
          class="text-box d-flex align-items-center justify-content-between flex-wrap"
        >
          <div class="icon">
            <img src="{{asset('front/assets/Group 17 (1).png')}}" alt="Ikon Tentang Kami" />
          </div>
          <div class="text" id="tentang">
            <h2>Tentang kami</h2>
            <p>
              Sehatin adalah aplikasi gaya hidup sehat yang dirancang untuk
              <br />
              membantu masyarakat membangun pola hidup seimbang, melalui fitur-
              <br />
              fitur seperti artikel kesehatan, to-do list harian, dan pencatatan
              mood.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="tujuan section-rounded">
      <div
        class="container d-flex align-items-center justify-content-between flex-wrap-reverse"
      >
        <div
          class="text-box d-flex align-items-center justify-content-between flex-wrap-reverse"
        >
          <div class="icon">
            <img src="{{asset('front/assets/Group 16 (1).png')}}" alt="Ikon Tujuan" />
          </div>
          <div class="text text-center">
            <h2>Tujuan</h2>
            <p>
              Sehatin dibuat untuk membantu setiap orang memulai dan menjalani
              hidup sehat <br />
              dengan cara yang sederhana dan menyenangkan. Kami ingin menjadi
              teman <br />
              sehari-hari dalam membangun kebiasaan baik—baik untuk tubuh,
              pikiran, <br />
              maupun perasaan.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="harapan section-rounded">
      <div class="container d-flex align-items-center">
        <div
          class="text-box d-flex align-items-center justify-content-between flex-wrap"
        >
          <div class="icon">
            <img src="{{asset('front/assets/Vector 76.png')}}" alt="Ikon Harapan"  />
          </div>
          <div class="text">
            <h2>Harapan</h2>
            <p>
              Kami berharap Sehatin bisa menjadi teman yang setia menemani
              setiap <br />
              langkah kecilmu menuju hidup yang lebih sehat dan seimbang. Bukan
              hanya <br />
              soal tubuh yang bugar, tapi juga pikiran yang tenang dan hati yang
              bahagia.
            </p>
          </div>
        </div>
      </div>
    </section>

   <!-- Section Fitur -->
<section class="fitur-sehatin" id="fitur">
  <!-- Judul tetap lebar penuh -->
  <div class="judul-section">
    <h2>Apa Saja yang Bisa Kamu <br />Lakukan di Sehatin?</h2>
  </div>

  <!-- Container untuk padding kiri-kanan -->
  <div class="fitur-container">
    <div class="fitur-row">
      <div class="fitur-box">
        <img src="{{asset('front/assets/Group 10.png')}}" alt="Artikel Kesehatan" />
        <h3 class="artikel">Artikel Kesehatan</h3>
        <p>
          Temukan berbagai artikel informatif tentang hidup sehat. Mulai dari tips pola makan, olahraga ringan, sampai kesehatan mental.
        </p>
      </div>

      <div class="fitur-box">
        <img src="{{asset('front/assets/Group 11.png')}}" alt="To-do List" />
        <h3 class="todo">To-do list</h3>
        <p>
          Bangun rutinitas sehat yang teratur dan menyenangkan! Dengan fitur to-do list Sehatin, kamu bisa mencatat dan memantau aktivitas harianmu.
        </p>
      </div>

      <div class="fitur-box">
        <img src="{{asset('front/assets/Group 12.png')}}" alt="Mood Harian" />
        <h3 class="mood">Mood Harian</h3>
        <p>
          Karena kesehatan mental sama pentingnya dengan fisik. Dengan fitur Mood Harian, kamu bisa mencatat perasaanmu setiap hari.
        </p>
      </div>
    </div>
  </div>
</section>

    <section class="unduh-aplikasi section-rounded">
      <div
        class="container d-flex align-items-center justify-content-between flex-wrap"
        id="download"
      >
        <div class="text-box">
          <h2 style="font-weight: 400;">Hidup sehat nggak <br />perlu ribet!</h2>
          <p>
            Yuk, download Sehatin dan rasakan sendiri <br />manfaatnya. Dari
            mood tracker sampai to- <br />do list sehat, semua ada di sini!
          </p>
          <a href="#" class="btn-unduh">Unduh Aplikasi</a>
        </div>
        <div class="image-box">
          <img
            src="{{asset('front/assets/iMockup - iPhone 14 (4).png')}}"
            alt="Mockup Aplikasi Sehatin"
          />
        </div>
      </div>
    </section>

 <footer class="footer">
  <div class="footer-wrapper">
    <!-- LOGO -->
    <div class="footer-logo col-12 col-md-3">
      <img src="{{asset('front/assets/Group 43.png')}}" alt="Sehatin Logo" />
      <span class="logo-text">Sehatin</span>
    </div>

    <!-- LAYANAN -->
    <div class="footer-section col-12 col-md-3">
      <h4>Layanan</h4>
      <ul>
        <li>Fitur</li>
        <li>Tentang Kami</li>
        <li>Download</li>
      </ul>
    </div>

    <!-- KONTAK -->
    <div class="footer-section col-12 col-md-3">
      <h4>Kontak</h4>
      <p>Email: sehatin@gmail.com</p>
      <p>WhatsApp: +62 xxx xxx xxxx</p>
      <div class="d-flex gap-3 social-icons">
        <a href="https://www.instagram.com/sehatinnaja_25?igsh=MmI2eGd1c204dTht">
          <img src="{{asset('front/assets/mdi_instagram.png')}}" alt="" style="height: 30px" />
        </a>
        <a href="">
          <img src="{{asset('front/assets/ic_baseline-facebook.png')}}" alt="" style="height: 30px" />
        </a>
        <a href="">
          <img src="{{asset('front/assets/ic_baseline-tiktok.png')}}" alt="" style="height: 30px" />
        </a>
        <a href="">
          <img src="{{asset('front/assets/ri_google-fill.png')}}" alt="" style="height: 30px" />
        </a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Sehatin. All rights reserved</p>
  </div>
</footer>

    <!-- <script>
      let lastScrollTop = 0;
      const header = document.querySelector("header");
      window.addEventListener(
        "scroll",
        function () {
          let st = window.pageYOffset || document.documentElement.scrollTop;
          if (st > lastScrollTop) {
            // Scroll down
            header.style.transform = "translateY(-100%)";
            header.style.transition = "transform 0.3s";
          } else {
            // Scroll up
            header.style.transform = "translateY(0)";
            header.style.transition = "transform 0.3s";
          }
          lastScrollTop = st <= 0 ? 0 : st;
        },
        false
      );
    </script> -->
    
    
    <script>
      const menuToggle = document.getElementById("hamburger-btn");
      const navbar = document.getElementById("navbar");
      const overlay = document.getElementById("menu-overlay");
      const closeBtn = document.getElementById("close-menu");

      menuToggle.addEventListener("click", () => {
        navbar.classList.add("show");
        overlay.classList.add("active");
        menuToggle.classList.add("active");
      });

      const closeMenu = () => {
        navbar.classList.remove("show");
        overlay.classList.remove("active");
        menuToggle.classList.remove("active");
      };

      closeBtn.addEventListener("click", closeMenu);
      overlay.addEventListener("click", closeMenu);
    </script>

    <script>
  let prevScrollPos = window.pageYOffset;
  const navbarScroll = document.getElementById("navbar");

  window.addEventListener("scroll", () => {
    const currentScrollPos = window.pageYOffset;

    if (prevScrollPos > currentScrollPos) {
      // Scroll ke atas
      navbarScroll.classList.remove("hide-navbar");
      navbarScroll.classList.add("show-navbar");
    } else {
      // Scroll ke bawah
      navbarScroll.classList.remove("show-navbar");
      navbarScroll.classList.add("hide-navbar");
    }

    prevScrollPos = currentScrollPos;
  });
</script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      crossorigin="anonymous"
    ></script>
    
  </body>
</html> --}}
