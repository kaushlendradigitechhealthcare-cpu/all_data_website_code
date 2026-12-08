<header id="pq-header" class="pq-header-default">
    <div class="pq-top-header">
        <div class="container">
            <div class="row flex-row-reverse">
                <div class="col-md-6 text-right">
                    <div class="pq-header-social text-right">
                        <ul>
                            <li><a href="https://www.facebook.com/people/Dr-Prajit-Mazumdar/61575064109823/" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/dr_prajitmazumdar/" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/dr-prajit-mazumdar/" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="pq-header-contact">
                        <ul>
                            <?php
                            $sql = "SELECT * FROM `about`";
                            $result = mysqli_query($con, $sql);
                            $row = mysqli_fetch_array($result);
                            ?>

                            <?php if ($row) { ?>
                                <li>
                                    <a href="tel:<?php echo htmlspecialchars($row['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        <i class="fas fa-phone"></i>
                                        <span><?php echo htmlspecialchars($row['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                                </li>

                                <li>
                                    <a href="mailto:<?php echo htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        <i class="fas fa-envelope"></i>
                                        <span><?php echo htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                                </li>
                            <?php } ?>

                            <li>
                                <a href="tel:+919650370048">
                                    <i class="fas fa-phone"></i>
                                    <span>+91 96503 70048</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pq-bottom-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    ?>

                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand" href="/prajit/">
                            <img class="img-fluid logo" src="/prajit/images/header-logo/logo1.svg" alt="Dr. Prajit Mazumdar">
                        </a>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <div id="pq-menu-contain" class="pq-menu-contain">
                                <ul id="pq-main-menu" class="navbar-nav ml-auto">
                                    <li class="menu-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                                        <a href="/prajit/">Home</a>
                                    </li>

                                    <li class="menu-item <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                                        <a href="/prajit/about">About</a>
                                    </li>

                                    <li class="menu-item <?php echo ($current_page == 'service.php' || $current_page == 'service-detail.php') ? 'active' : ''; ?>">
                                        <a href="/prajit/service">Services</a>
                                        <i class="fa fa-chevron-down pq-submenu-icon"></i>

                                        <ul class="sub-menu">
                                            <?php
                                            $sql = "SELECT * FROM `services` LIMIT 6";
                                            $result = mysqli_query($con, $sql);

                                            while ($row = mysqli_fetch_array($result)) {
                                                $is_active_sub = (
                                                    $current_page == 'service-detail.php' &&
                                                    isset($_GET['url']) &&
                                                    $_GET['url'] == $row['url']
                                                ) ? 'active' : '';
                                            ?>
                                                <li class="menu-item <?php echo $is_active_sub; ?>">
                                                   <a href="/prajit/service/<?= $row['url']; ?>">
                                                        <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </li>

                                    <li class="menu-item <?php echo in_array($current_page, ['gallery.php', 'video.php', 'news.php']) ? 'active' : ''; ?>">
                                        <a href="#">Media</a>
                                        <i class="fa fa-chevron-down pq-submenu-icon"></i>

                                        <ul class="sub-menu">
                                            <li class="menu-item <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">
                                                <a href="/prajit/gallery">Gallery</a>
                                            </li>
                                            <li class="menu-item <?php echo ($current_page == 'video.php') ? 'active' : ''; ?>">
                                                <a href="/prajit/video">Video</a>
                                            </li>
                                            <li class="menu-item <?php echo ($current_page == 'news.php') ? 'active' : ''; ?>">
                                                <a href="/prajit/news">News &amp; Events</a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="menu-item <?php echo in_array($current_page, ['blog.php', 'blog-detail.php']) ? 'active' : ''; ?>">
                                        <a href="/prajit/blog">Blogs</a>
                                    </li>

                                    <li class="menu-item <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" style="margin-right: 20px;">
                                        <a href="/prajit/contact">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="pq-button-container m-0">
                            <a class="pq-button pq-btn-flat" href="/prajit/book-appointment">
                                <span class="pq-btn-text">Book Appointment</span>
                                <div class="pq-btn-cover">
                                    <span class="pq-btn-text pq-btn-cover-text">Book Appointment</span>
                                    <div class="pq-btn-cover-bgrnd"></div>
                                </div>
                            </a>
                        </div>

                        <button class="navbar-toggler" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent"
                            aria-controls="navbarSupportedContent"
                            aria-expanded="false"
                            aria-label="Toggle navigation">
                            <i class="fas fa-bars"></i>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>