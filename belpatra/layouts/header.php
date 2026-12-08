

<?php
include('include/connect.php');

$serviceMenu = mysqli_query($con, "SELECT title, url FROM services WHERE status = 1 ORDER BY id DESC");
?>



<header id="header">
    <div class="wpo-site-header wpo-header-style-1" id="sticky-header">
        <nav class="navigation navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-3 col-3 d-lg-none">
                        <div class="mobail-menu">
                            <button type="button" class="navbar-toggler open-btn">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar first-angle"></span>
                                <span class="icon-bar middle-angle"></span>
                                <span class="icon-bar last-angle"></span>
                            </button>
                        </div>
                    </div>

                    <div class="col-8 col-lg-2 text-center">
                        <div class="navbar-header">
                            <a class="navbar-brand" href="index.php">
                                <img class="header-logo d-lg-none" src="assets/belpatraimages/log.svg" alt="Logo">
                                <img class="header-logo d-none d-lg-block" src="assets/belpatraimages/logo.svg" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-1 col-1">
                        <div id="navbar" class="collapse navbar-collapse navigation-holder">
                            <button class="menu-close"><i class="ti-close"></i></button>
                            <ul class="nav navbar-nav mb-2 mb-lg-0">
                                <li>
                                    <a class="active" href="index.php">Home</a>

                                </li>
                                <li><a href="about.php">About</a></li>
                                <li class="menu-item-has-children">
                                    <a href="service.php">Services</a>

                                    <ul class="sub-menu">
                                        <li><a href="service.php">All Services</a></li>

                                        <?php while ($service = mysqli_fetch_assoc($serviceMenu)) { ?>
                                            <li>
                                                <a href="service-details.php?url=<?= urlencode($service['url']); ?>">
                                                    <?= htmlspecialchars($service['title']); ?>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                 <li><a href="blog.php">Blogs</a></li>
                                <li class="menu-item-has-children">
                                    <a href="gallery.php">Media</a>
                                    <ul class="sub-menu">
                                        <li><a href="gallery.php">Gallery</a></li>
                                        <li><a href="instagram.php">Instagram</a></li>

                                    </ul>
                                </li>


                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </div><!-- end of nav-collapse -->
                    </div>
                    <div class="col-lg-2 d-none d-lg-block text-end">
                        <div class="social-info">
                            <ul>
                                <li><a href="https://www.facebook.com/people/The-Belpatra-Weddings/100078473341120/"><i class="fi flaticon-facebook-app-symbol"></i></a></li>
                                <li><a href="#"><i class="fi flaticon-youtube"></i></a></li>
                                <!--<li><a href="#"><i class="fi flaticon-linkedin"></i></a></li>-->
                                <li><a href="https://www.instagram.com/the_belpatra_weddings/?hl=en"><i class="fi flaticon-instagram-1"></i></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div><!-- end of container -->
        </nav>
    </div>
</header>
<!-- end of header -->