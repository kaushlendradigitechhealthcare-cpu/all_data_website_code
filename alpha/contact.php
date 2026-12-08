<?php
include('include/connection.php');

if (isset($_POST['submit'])) {

    $fname   = $_POST['fname'];
    $lname   = $_POST['lname'];
    $email   = $_POST['email'];
    $message = $_POST['message'];
    $service = $_POST['services'];

    $sql = "INSERT INTO `contacts`
            (`fname`, `lname`, `email`, `service`, `message`)
            VALUES
            ('$fname', '$lname', '$email', '$service', '$message')";

    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "<script>alert('Your message has been sent successfully!');</script>";
    } else {
        echo "<script>alert('Something went wrong! Please try again later.');</script>";
    }
}
?>

<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php include 'include/head.php'; ?>

<body>


  <?php include 'include/header.php'; ?>
  
  <main class="vs-main">

    <!-- Breadcrumb Start-->
    <div class="vs-breadcrumb overflow-hidden">
      <div class="vs-breadcrumb__bg wow animate__fadeInUp" data-wow-delay="0.15s">
        <img src="assets/img/updated/breadcrum.png" alt="breadcrumb image">
      </div>
      <div class="container">
        <div class="vs-breadcrumb__content wow animate__fadeInUp" data-wow-delay="0.45s">
          <h1>Contact us</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Contact us</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Contact Start-->
    <section class="space vs-contact space-extra-bottom overflow-hidden">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 contactP">
            <div class="contact-info mb-20 wow animate__fadeInUp" data-wow-delay="0.45s">
              <div class="d-flex align-items-center justify-content-between">
                <h2>Our Location / Address</h2>
                <div class="con-icon">
                  <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_28268_927)">
                      <path
                        d="M10.0287 21.2161H8.23486C7.76428 21.2161 7.33948 21.4963 7.15332 21.9278L2.1875 33.4906L13.9807 27.4673C12.569 25.5139 11.1722 23.3594 10.0287 21.2161Z" />
                      <path
                        d="M32.8439 21.9278C32.6581 21.4963 32.233 21.2161 31.7627 21.2161H29.9689C27.8095 25.2628 24.6634 29.4446 22.6621 31.7453C21.2546 33.3597 18.7405 33.3579 17.3352 31.7453C17.1915 31.5802 16.441 30.7114 15.4074 29.3753L13.2812 30.4617L21.3239 38.4888L36.5631 30.5884L32.8439 21.9278Z" />
                      <path
                        d="M0.737606 36.8698L0.0961263 38.3636C-0.235905 39.1367 0.332943 40 1.17736 40H18.447C18.555 39.9197 18.5562 39.9246 19.136 39.624L11.0815 31.5863L0.737606 36.8698Z" />
                      <path
                        d="M39.9048 38.3636L37.4951 32.7527L23.5156 40H38.8235C39.6661 40 40.2374 39.1382 39.9048 38.3636Z" />
                      <path
                        d="M21.1771 10.5722C21.1771 9.92462 20.6492 9.39819 20.0007 9.39819C19.3519 9.39819 18.8242 9.92462 18.8242 10.5722C18.8242 11.2195 19.3519 11.7462 20.0007 11.7462C20.6492 11.7462 21.1771 11.2195 21.1771 10.5722Z" />
                      <path
                        d="M20.8896 30.1263C21.2857 29.6716 30.5896 18.9093 30.5896 11.5112C30.5896 -3.74393 9.41406 -3.93009 9.41406 11.5112C9.41406 18.9093 18.718 29.6716 19.1141 30.1263C19.5831 30.6643 20.4214 30.6637 20.8896 30.1263ZM16.4725 10.5722C16.4725 8.63004 18.0557 7.05014 20.0018 7.05014C21.9476 7.05014 23.5309 8.63004 23.5309 10.5722C23.5309 12.514 21.9476 14.0939 20.0018 14.0939C18.0557 14.0939 16.4725 12.514 16.4725 10.5722Z" />
                    </g>
                    <defs>
                      <clipPath id="clip0_28268_927">
                        <rect width="40" height="40" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
              </div>
              <a href="https://www.google.com/maps/place/alphaDENT+(Centre+For+Maxillofacial+Surgery+%26+Painless+Dentistry)/@28.474997,77.5116,17z/data=!3m1!4b1!4m6!3m5!1s0x390cebce98fd4d93:0x2113b7c928fb6427!8m2!3d28.474997!4d77.5116!16s%2Fg%2F11lcmmvdq7?entry=ttu&g_ep=EgoyMDI2MDgzMS4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                <p> D-46, Alpha-1, Greater Noida 201310</p>
              </a>
              <img src="assets/img/icons/map-green.svg" alt="Map icon">
            </div>

            <div class="contact-info mb-20 wow animate__fadeInUp" data-wow-delay="0.45s">
              <div class="d-flex align-items-center justify-content-between">
                <h2>Our Contact Number</h2>
                <div class="con-icon"><i class="fa-solid fa-phone-volume"></i></div>
              </div>
              <ul>
                <li><a href="https://wa.me/+919897380733" target="_blank">+91 9897380733</a></li>
                <li><a href="https://wa.me/+918433120899" target="_blank">+91 8433120899</a></li>
              </ul>
              <div class="bg-icon"><i class="fa-solid fa-phone-volume"></i></div>
            </div>

            <div class="contact-info mb-20 wow animate__fadeInUp" data-wow-delay="0.45s">
              <div class="d-flex align-items-center justify-content-between">
                <h2>Our official Email Address</h2>
                <div class="con-icon"><i class="fa-solid fa-envelope"></i></div>
              </div>
              <ul>
                <li><a href="mailto:fixfaceskr@gmail.com">fixfaceskr@gmail.com</a></li>

              </ul>
              <div class="bg-icon"><i class="fa-solid fa-envelope"></i></div>
            </div>
          </div>

          <div class="col-lg-8">
            <div class="contact-box">
              <div class="vs-title text-center animation-style2">
                <p class="vs-title__sub mb-15">
                  <img src="assets/img/updated/fav.svg" width="46"  alt="Icon" class="pe-1"> Contact Us 
                </p>
                <h2 class="vs-title__main title-anime">Get In Touch</h2>
              </div>

              <form action="" method="post" class="form-style wow animate__fadeInUp"
                data-wow-delay="0.95s">
                <div class="row gx-20">
                  <!-- First Name -->
                  <div class="col-md-6 form-group">
                    <input class="form-control" type="text" name="fname" placeholder="First name">
                    <i class="fa-solid fa-user"></i>
                  </div>
                  <!-- Last Name -->
                  <div class="col-md-6 form-group">
                    <input class="form-control" type="text" name="lname" placeholder="Last Name">
                    <i class="fa-solid fa-user"></i>
                  </div>
                  <!-- Email Address -->
                  <div class="col-md-6 form-group">
                    <input class="form-control" type="email" name="email" placeholder="Email Address" required>
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <!-- service -->
                  <div class="col-md-6 form-group">
                    <select name="services" required>
                      <option>Select service</option>
                      <?php
                      $sql = "SELECT * FROM `services`";
                      $result = mysqli_query($con, $sql);
                      while ($row = mysqli_fetch_assoc($result)) {
                      ?>

                        <option><?= $row['title'] ?></option>
                      <?php } ?>

                    </select>
                  </div>
                  <!-- Message -->
                  <div class="col-12 form-group">
                    <textarea class="form-control" name="message" id="message" placeholder="Message here..." rows="4"
                      required></textarea>
                  </div>
                  <!-- Submit Button -->
                  <div class="col-12">
                    <button class="con-btn" name="submit" type="submit">Send Message</button>
                  </div>
                </div>
                <!-- Form Messages -->
              </form>
              <p class="form-messages mb-0 mt-3"></p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Contact End-->

    <!-- Appointment / Location Map Section Start -->
    <section class="vs-appoint map-section-modern">

      <div class="container">

        <div class="map-section-wrapper">

          <!-- LEFT IMAGE -->
          <div class="map-image-box">

            <img src="assets/img/updated/contactcheckup.jpeg"
              alt="Our Eye Care Clinic">

            <div class="map-image-overlay">

              <span class="map-image-label">
                <i class="fa-solid fa-location-dot"></i>
                VISIT OUR CLINIC
              </span>

              <h3>
                Expert Eye Care<br>
                You Can Trust
              </h3>


              <a href="https://maps.app.goo.gl/X2EiKP9T9Dt3pnmr7"
                target="_blank"
                class="map-direction-btn">
                Get Directions
                <i class="fa-solid fa-arrow-right"></i>
              </a>

            </div>

          </div>


          <!-- RIGHT MAP -->
          <div class="map-modern-wrapper">

            <div class="map-modern">

              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.151061446448!2d77.5116!3d28.474997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cebce98fd4d93%3A0x2113b7c928fb6427!2salphaDENT%20(Centre%20For%20Maxillofacial%20Surgery%20%26%20Painless%20Dentistry)!5e0!3m2!1sen!2sin!4v1788332062973!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

            </div>

          </div>

        </div>

      </div>

    </section>
    <!-- Appointment / Location Map Section End -->

  </main>
  <?php include('include/footer.php'); ?>
  <button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <span class="progress-circle">
      <svg viewBox="0 0 100 100">
        <circle class="bg" cx="50" cy="50" r="40"></circle>
        <circle class="progress" cx="50" cy="50" r="40"></circle>
      </svg>
      <span class="progress-percentage" id="progressPercentage">0%</span>
    </span>
  </button>
  <?php include('include/foot.php'); ?>

</body>


</html>