 <header class="main-header header-style-two">
     <!-- header-top -->
     <div class="header-top">
         <div class="auto-container">
             <div class="top-inner">
                 <ul class="info-list clearfix">
                     <li><i class="icon-1"></i>Mon - Fri 8:00 - 18:00 / Sunday 8:00 - 14:00</li>
                     <li><i class="icon-2"></i>Phone: <a href="tel:+919910574411">+91-9910574411</a></li>
                     <li><img src="assets/images/icons/icon-1.png" alt=""> 1357 Tilak Bzaar Gali Zakarya Delhi 110006</li>
                 </ul>
                 <ul class="social-links clearfix">
                                    <li><a href="https://www.facebook.com/profile.php?id=61594161666170" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.instagram.com/drakamaaluro/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.linkedin.com/in/ahmed-kamaal-81904a11/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.youtube.com/@Drakamaaluro" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a></li>
                                </ul>
             </div>
         </div>
     </div>
     <!-- header-lower -->
     <div class="header-lower">
         <div class="outer-container">
             <div class="auto-container">
                 <div class="outer-box">
                     <div class="logo-box">
                         <figure class="logo"><a href="index.php"><img src="assets/images/updated/logo.png" alt="Dr. Ahmed Kamaal"></a></figure>
                     </div>
                     <div class="menu-area">
                         <!--Mobile Navigation Toggler-->
                         <button type="button" class="mobile-nav-toggler" aria-label="Open navigation" aria-controls="mobile-navigation" aria-expanded="false">
                             <i class="icon-bar"></i>
                             <i class="icon-bar"></i>
                             <i class="icon-bar"></i>
                         </button>
                         <nav class="main-menu navbar-expand-md navbar-light clearfix">
                             <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                 <ul class="navigation clearfix">
                                     <li class="current dropdown"><a href="index.php">Home</a>

                                     </li>
                                     <li class=""><a href="about.php">About</a></li>
                                     <li class="dropdown"><a href="service.php">Services</a>
                                         <ul>
                                             <?php
                                                $qry = "SELECT * FROM services WHERE `status`= 1 LIMIT 6";
                                                $res = mysqli_query($conn, $qry);
                                                while ($row = mysqli_fetch_assoc($res)) {
                                                ?>
                                                 <li><a href="service-details.php?url=<?= $row['url']; ?>"><?php echo $row['title']; ?></a></li>
                                             <?php } ?>
                                         </ul>
                                     </li>
                                     <li class="dropdown"><a href="javascript:void(0);">Media</a>
                                         <ul>
                                             <li><a href="gallery.php">Gallery</a></li>
                                             <li><a href="video.php">Videos</a></li>

                                         </ul>
                                     </li>
                                     <li class=""><a href="blog.php">Blog</a></li>
                                     <li class=""><a href="contact.php">Contact</a></li>
                                 </ul>
                             </div>
                         </nav>
                     </div>
                     <div class="menu-right-content">
                         <a href="appointments.php" class="theme-btn btn-one mobile-appointment-btn">
                             <span>Book Appointment</span>
                         </a>
                     </div>
                 </div>
             </div>
         </div>


         <!--sticky Header-->
         <div class="sticky-header">
             <div class="auto-container">
                 <div class="outer-box">
                     <div class="logo-box">
                         <figure class="logo"><a href="index.php"><img src="assets/images/updated/logo.png" alt="Dr. Ahmed Kamaal"></a></figure>
                     </div>
                     <div class="menu-area">
                         <nav class="main-menu navbar-expand-md navbar-light clearfix">
                             <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                 <ul class="navigation clearfix">
                                     <li class="current dropdown"><a href="index.php">Home</a>

                                     </li>
                                     <li class=""><a href="about.php">About</a></li>
                                     <li class="dropdown"><a href="service.php">Services</a>
                                         <ul>
                                             <?php
                                                $qry = "SELECT * FROM services WHERE `status`= 1 LIMIT 6";
                                                $res = mysqli_query($conn, $qry);
                                                while ($row = mysqli_fetch_assoc($res)) {
                                                ?>
                                                 <li><a href="service-details.php?url=<?= $row['url']; ?>"><?php echo $row['title']; ?></a></li>
                                             <?php } ?>
                                         </ul>
                                     </li>
                                     <li class="dropdown"><a href="javascript:void(0);">Media</a>
                                         <ul>
                                             <li><a href="gallery.php">Gallery</a></li>
                                             <li><a href="video.php">Videos</a></li>

                                         </ul>
                                     </li>
                                     <li class=""><a href="blog.php">Blog</a></li>
                                     <li class=""><a href="contact.php">Contact</a></li>




                                 </ul>


                             </div>
                         </nav>
                     </div>
                     <ul class="menu-right-content">


                     </ul>
                 </div>
             </div>
         </div>
 </header>

 <div class="mobile-menu" id="mobile-navigation">
     <div class="menu-backdrop"></div>
     <nav class="menu-box" aria-label="Mobile navigation">
         <button type="button" class="close-btn" aria-label="Close navigation">&times;</button>
         <div class="nav-logo"><a href="index.php"><img src="assets/images/updated/logo.png" alt="Dr. Ahmed Kamaal"></a></div>
         <div class="menu-outer"></div>
     </nav>
 </div>