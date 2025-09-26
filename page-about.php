<?php get_header(); ?>
  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(<?php echo VIVAIO_THEME_ASSETS; ?>/img/about-page-title-bg.jpg);">
      <div class="container">
        <h1>About Us</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">About Us</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-5">
            <img src="<?php echo VIVAIO_THEME_ASSETS; ?>/img/about.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
            <div class="content">
              <h3>Our Commitment to Excellences</h3>
              <p>
              At VIVAIO, we are committed to powering Vietnam’s digital infrastructure with reliable and future-proof solutions. From structured cabling systems to fiber optic networks and ELV technologies, our team delivers products that meet the highest international standards.
 We combine technical expertise, quality engineering, and customer-first service to support the evolving needs of buildings, offices, and data centers nationwide.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span>Delivering robust and scalable infrastructure tailored for your digital transformation.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Driven by innovation, performance, and compliance with global standards.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Trusted support and consultation at every stage of your project.</span></li>
              </ul>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="why-us section">

      <div class="container">

        <div class="row g-0">

          <div class="col-xl-5 img-bg" data-aos="fade-up" data-aos-delay="100">
            <img src="<?php echo VIVAIO_THEME_ASSETS; ?>/img/why-us-bg.jpg" alt="">
          </div>

          <div class="col-xl-7 slides position-relative" data-aos="fade-up" data-aos-delay="200">

            <div class="swiper init-swiper">

              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <div class="item">
                    <h3 class="mb-3">Powering Your Digital Infrastructure</h3>
                    <h4 class="mb-3">Reliable solutions for high-performance connectivity.</h4>
                    <p>At VIVAIO, we help businesses and buildings stay connected through innovative network cabling, optical fiber, and ELV systems. Our commitment to quality ensures seamless performance and long-term reliability across all environments.</p>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="item">
                    <h3 class="mb-3">Tailored Solutions for Every Project</h3>
                    <h4 class="mb-3">Customized infrastructure systems designed to meet your mission-critical needs.</h4>
                    <p>Whether you’re building data centers, smart buildings, or integrated ELV systems, VIVAIO delivers structured cabling and networking solutions that are robust, scalable, and aligned with international standards.</p>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="item">
                    <h3 class="mb-3">Committed to Your Success</h3>
                    <h4 class="mb-3">Your infrastructure, our responsibility.</h4>
                    <p>We go beyond supplying products — we offer technical support and tailored consultations to ensure the success of your IT infrastructure deployment. Your growth is our priority.</p>
                  </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                  <div class="item">
                    <h3 class="mb-3">Innovation That Drives Connection</h3>
                    <h4 class="mb-3">Stay ahead with cutting-edge networking and ELV technologies.</h4>
                    <p>VIVAIO integrates the latest technologies in fiber optics, Cat6 cabling, and multimedia box systems to help you scale faster, operate smarter, and prepare for future demands in communication and control.</p>
                  </div>
                </div><!-- End slide item -->

              </div>
              <div class="swiper-pagination"></div>
            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>

        </div>

      </div>

    </section><!-- /Why Us Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <img src="<?php echo VIVAIO_THEME_ASSETS; ?>/img/cta-bg.jpg" alt="">

      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Ready to Elevate Your Business?</h3>
              <p>Join us in transforming your business with innovative solutions and dedicated support. Together, we can drive success and growth, tailored specifically to your needs.</p>
              <a class="cta-btn" href="<?php echo home_url();?>/contact/">Get Started Now</a>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Call To Action Section -->

  </main>

  
  <?php get_footer(); ?>
  <script>  var swiper = new Swiper(".swiper.init-swiper", {
    cssMode: true,
    loop: true,
    speed: 800,
    autoplay:{
      delay: 5000,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      type: "bullets",
      clickable: true
    },
    mousewheel: true,
    keyboard: true,
    breakpoints: {
      768: {
        slidesPerView: 1,
        spaceBetween: 40
            },
      1200: {
        slidesPerView: 1,
        spaceBetween: 1
            }
      }
  });
  </script>
