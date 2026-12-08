
<style>
/* =========================================
   LOGO - ALL DEVICES
========================================= */

.vs-header__logo img {
    width: 120px;
    height: auto;
    display: block;

    background: #fff;
    border-radius: 22px;

    padding: 8px;
    box-sizing: border-box;

    position: relative;
    z-index: 9999;

    transform: scale(1.15);
}


/* =========================================
   DESKTOP
========================================= */

@media (min-width: 1301px) {
    .vs-header__logo img {
        width: 130px;
        background: #fff;
        border-radius: 22px;
        padding: 8px;
        transform: scale(1.1);
    }
}


/* =========================================
   TABLET / SMALL DESKTOP
========================================= */

@media (min-width: 768px) and (max-width: 1300px) {
    .vs-header__logo img {
        width: 115px;
        background: #fff;
        border-radius: 22px;
        padding: 7px;
        transform: scale(1.1);
    }
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 767px) {
    .vs-header__logo img {
        width: 100px;
        background: #fff;
        border-radius: 22px;
        padding: 6px;
        transform: scale(1.2);
        margin-left: 22px;
    }
}
</style>
<div class="vs-menu-wrapper">
  <div class="vs-menu-area text-center">
    <div class="vs-header__right pt-4">
      <button class="vs-menu-toggle">
        <i class="fa-solid fa-xmark"></i>
      </button>
      <div class="mobile-logo">
        <a href="index.php"><img loading="lazy" src="assets/img/updated/log/logo.png" alt="kliniko"></a>
      </div>
    </div>
    <div class="vs-mobile-menu">
      <ul>
        <li>
          <a href="index.php">
            Home
          </a>
        </li>
        <li><a href="about.php">About</a> </li>
        <li class="menu-item-has-children services-dropdown">
    <a href="service.php">
        Services
       
    </a>

    <ul class="submenu">
        <?php
        include('connection.php');

        $serviceQuery = mysqli_query(
            $con,
            "SELECT id, title, url FROM services ORDER BY id "
        );

        while ($service = mysqli_fetch_assoc($serviceQuery)) {
        ?>
            <li>
               <a href="service/<?= $row['url'] ?>">
                    <?= htmlspecialchars($service['title']); ?>
                </a>
            </li>
        <?php } ?>   
    </ul>
</li>
        <!-- <li>
          <a href="service.php">Service </a>
        </li> -->

        <li class="menu-item-has-children mega-menu-wrap">
          <a href="javascript:void(0)">Media</a>

          <ul class="mega-menu">
            <li>
              <a href="gallery.php">Gallery</a>
            </li>

            <li>
              <a href="videos.php">YouTube</a>
            </li>
          </ul>
        </li>

        <li>
          <a href="blog.php">Blog </a>
        </li>
        <li>
          <a href="contact.php">
            Contact
          </a>
        </li>
      </ul>
    </div>
    <div class="mt-50 pt-50">
      <div class="social-style mobileMenu mb-30">
        <a href="https://www.instagram.com/drsaurabhalphadent?utm_source=qr" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://www.facebook.com/share/1DbZPXeQtH/?mibextid=wwXIfr" target="_blank"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-youtube" target="_blank"></i></a>
        <a href="#"><i class="fa-brands fa-google-plus-g" target="_blank"></i></a>
      </div>
      <p class="sidemenu-text sidemenu-text--footer text-center mb-0">Copyright © 2026 <a href="index.php">Alpha Dent</a>. All rights reserved by <a
              href="http://digitechhealthcare.com">Digitech Healthcare</a>. All rights reserved.
      </p>
    </div>
  </div>
</div>

<style>
  /* =========================
   SERVICES DROPDOWN
========================= */

.main-menu ul li.services-dropdown {
    position: relative;
}

/* Services link */
.main-menu ul li.services-dropdown > a {
    display: flex;
    align-items: center;
    gap: 7px;
}

/* Arrow */
.services-arrow {
    font-size: 10px;
    transition: transform 0.3s ease;
}

/* Rotate arrow on hover */
.main-menu ul li.services-dropdown:hover > a .services-arrow {
    transform: rotate(180deg);
}


/* =========================
   HIDE DROPDOWN BY DEFAULT
========================= */

.main-menu ul li.services-dropdown > ul.submenu {
    position: absolute !important;

    top: 100%;
    left: 0;

    width: 270px !important;
    min-width: 270px !important;
    max-width: 270px !important;

    display: none !important;

    padding: 10px 0;
    margin: 0;

    background: #fff;

    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);

    z-index: 9999;
}


/* =========================
   SHOW ON HOVER
========================= */

.main-menu ul li.services-dropdown:hover > ul.submenu {
    display: block !important;
}


/* =========================
   DROPDOWN ITEMS
========================= */

.main-menu ul li.services-dropdown > ul.submenu > li {
    display: block !important;
    width: 100%;
    margin: 0;
    padding: 0;
}

.main-menu ul li.services-dropdown > ul.submenu > li > a {
    display: block;
    width: 100%;

    padding: 11px 20px;

    color: #333;

    font-size: 14px;
    line-height: 1.4;

    white-space: normal;

    transition: all 0.3s ease;
}


/* Hover item */
.main-menu ul li.services-dropdown > ul.submenu > li > a:hover {
    color: #fff;
    background: #159eb5;
}


/* =========================
   READ MORE
========================= */

.main-menu ul li.services-dropdown .services-read-more {
    border-top: 1px solid #eee;
    margin-top: 5px;
    padding-top: 5px;
}

.main-menu ul li.services-dropdown .services-read-more a {
    color: #159eb5;
    font-weight: 600;
}

.main-menu ul li.services-dropdown .services-read-more a i {
    margin-left: 5px;
    font-size: 11px;
}

.main-menu ul li.services-dropdown .services-read-more a:hover {
    color: #fff;
}
</style>
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Header layout
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
<header class="vs-header home-three bg-fixed">
  <div class="sticky-wrapper">
    <div class="sticky-active">
      <div class="container">
        <div class="row justify-content-between align-items-center">
          <div class="col">
            <div class="d-flex align-items-center justify-content-start position-relative">
              <button class="vs-menu-toggle d-inline-block d-xl-none">
                <i class="fal fa-bars"></i>
              </button>
              <div class="vs-header__logo">
                <a href="index.php"><img loading="lazy" src="assets/img/updated/log/logo.png" alt="Kliniko" class="logo"></a>
              </div>
            </div>
          </div>
          
          <div class="col-auto">
            <nav class="main-menu d-none d-xl-block">
              <ul>
                <li>
                  <a href="index.php">
                    Home
                  </a>

                </li>
                <li><a href="about.php"> about</a> </li>
             <li class="menu-item-has-children services-dropdown">
    <a href="service.php">
        Services
        <i class="fas fa-chevron-down services-arrow"></i>
    </a>

    <ul class="submenu">
        <?php
        include('connection.php');

        $serviceQuery = mysqli_query(
            $con,
            "SELECT id, title, url FROM services ORDER BY id DESC LIMIT 5"
        );

        while ($service = mysqli_fetch_assoc($serviceQuery)) {
        ?>
            <li>
               <a href="service/<?= $service['url'] ?>">
                    <?= htmlspecialchars($service['title']); ?>
                </a>
            </li>
        <?php } ?>

        <li class="services-read-more">
            <a href="service.php">
                Read More
                <i class="fas fa-arrow-right"></i>
            </a>
        </li>
    </ul>
</li>
                <li class="menu-item-has-children">
                  <a href="javascript:void(0)">Media</a>
                  <ul class="sub-menu">
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="videos.php">Youtube</a></li>

                  </ul>
                </li>

                <li class="menu-item-has-children">
                  <a href="blog.php"> Blogs </a>

                </li>
                <li>
                  <a href="contact.php">
                    contact
                  </a>
                </li>
              </ul>
            </nav>
          </div>
          <div class="col-auto">
            <div class="vs-header__action">

              <div class="d-none d-sm-inline-flex">
                <a style="border: 1px solid #fff;" href="appointment.php" class="vsBtn">Book an appointment
                  <span></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>