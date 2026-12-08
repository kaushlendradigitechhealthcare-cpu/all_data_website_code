<div class="floating-contact">

  <!-- Call -->
  <a href="tel:+919897380733" class="contact-item call" aria-label="Call">
    <i class="fa-solid fa-phone"></i>
  </a>

  <!-- WhatsApp -->
  <a href="https://wa.me/919897380733"
    target="_blank"
    class="contact-item whatsapp"
    aria-label="WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

</div>
<section>

  <div class="vs-footer bg-title">
    <div class="vs-footer__top z-index-common space space-extra-bottom">
      <div class="container">
        <div class="vs-footer__contact" style="background-color: #004f58;">
          <div class="contact_box">
            <div class="con-icon"><i class="fa-solid fa-map-location"></i></div>
            <div class="con-txt">
              <a href="https://www.google.com/maps/place/alphaDENT+(Centre+For+Maxillofacial+Surgery+%26+Painless+Dentistry)/@28.474997,77.5116,17z" target="_blank">
                <h3>D-46, Alpha-1, Greater Noida, UP – 201310</h3>
              </a>
            </div>
          </div>
          <div class="contact_box">
            <div class="con-icon"><i class="fa-solid fa-envelope"></i></div>
            <div class="con-txt">
              <p>Email Address</p>
              <a href="mailto:fixfaceskr@gmail.com">
                <h3>fixfaceskr@gmail.com</h3>
              </a>
            </div>
          </div>
          <div class="contact_box">
            <div class="con-icon"><i class="fa-solid fa-headphones"></i></div>
            <div class="con-txt">
              <p>Call Anytime</p>
              <a href="tel:+919897380733">
                <h3>9897380733</h3>
              </a>
            </div>
          </div>
        </div>


        <div class="vs-footer__wrapper wow animate__fadeInUp" data-wow-delay="0.25s">
          <div class="vs-footer__wrapper-widget">
            <div class="vs-footer__logo mb-35">
              <a href="index.php">
                <img src="assets/img/updated/log/logo.png" alt="kliniko Logo">
              </a>
            </div>
            <div class="vs-footer__wrapper-content">
              <p>Providing advanced Oral & Maxillofacial Surgery with precision, compassion, and patient-centred care in Greater Noida. Our commitment is to deliver personalized treatment using modern techniques, ensuring every patient receives safe, comfortable, and high-quality surgical care.</p>
            </div>
            <!-- Social Icons -->
            <div class="footer-social-icons">
              <a href="https://www.instagram.com/drsaurabhalphadent?utm_source=qr" target="_blank" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
              </a>

              <a href="https://www.facebook.com/share/1DbZPXeQtH/?mibextid=wwXIfr" target="_blank" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
              </a>

              <a href="#" target="_blank" aria-label="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
              </a>

              <a href="#" target="_blank" aria-label="YouTube">
                <i class="fab fa-youtube"></i>
              </a>
            </div>
          </div>

          <div class="vs-footer__wrapper-widget">
            <h3 class="vs-footer__wrapper-title">Our Services</h3>
            <div class="vs-footer__wrapper-content">
              <ul>
                <?php
                $sql = "SELECT * FROM `services` ORDER BY `id` LIMIT 6";
                $result = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                  <li><a href="service/<?= $row['url'] ?>"><?= $row['title'] ?></a></li>

                <?php } ?>
              </ul>
            </div>
          </div>

          <div class="vs-footer__wrapper-widget">
            <h3 class="vs-footer__wrapper-title">Quick Links</h3>
            <div class="vs-footer__wrapper-content">
              <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="blog.php">Blogs</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
              </ul>
            </div>
          </div>

          <div class="custom-footer-column custom-footer-location">

            <h3 class="vs-footer__wrapper-title">Our Location</h3>
            <div class="vs-footer__wrapper-content">
                
           

            <div class="custom-footer-title-line"></div>
             </div>

            <div class="footer-map-box">

              <iframe
                src="https://www.google.com/maps?q=28.474997,77.5116&z=17&output=embed"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>

            </div>

            <a
              href="https://www.google.com/maps/place/alphaDENT+(Centre+For+Maxillofacial+Surgery+%26+Painless+Dentistry)/@28.474997,77.5116,17z"
              target="_blank"
              rel="noopener noreferrer"
              class="footer-map-address">
              <i style="font-size:21px;" class="fa-solid fa-location-dot"></i>

              <span style="color:#e91e63;">
                D-46, Alpha-1, Greater Noida,<br>
                UP – 201310
              </span>

              <i class="fa-solid fa-arrow-up-right-from-square map-arrow"></i>
            </a>

          </div>

        </div>

      </div>

    </div>
  </div>
  </div>
  </div>

  <div class="vs-footer__bottom">
    <div class="container">
      <div class="row justify-content-lg-between justify-content-md-center align-items-center gy-3">
        <div class="col-md-auto">
          <p class="vs-footer__copyright m-0 pt-2">
            Copyright © <span id="currentYear"></span>
            <a href="index.php">alphaDENT</a>. All rights reserved by <a
              href="http://digitechhealthcare.com">Digitech Healthcare</a>.
          </p>
        </div>

      </div>
    </div>
  </div>
  </div>

</section>