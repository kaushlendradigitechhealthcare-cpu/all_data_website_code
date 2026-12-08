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
          <h1>Appointment</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Appointment</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->



    <!-- Appoint Part Start-->
    <section class="vs-appoint space" data-bg-src="assets/img/bg/appoint-overImg-h1.png" style="margin-top:70px; margin-bottom:170px; background:lavender;">
      <div class="container">
        <div class="row">
          <div class="col-lg-5">
            <div class="appointImg">
              <img src="assets/img/bg/appoint-bg-h1.jpg" alt="image" loading="lazy" >
              <a href="https://www.youtube.com/shorts/UyyaVC1hOFA" class="vs-appoint__button play-btn popup-video">
                <i class="fa-solid fa-play"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="vs-appoint__wrap">
              <div class="vs-title animation-style2">
                <p class="vs-title__sub text-white">
                  <img src="assets/img/icons/title-icon.svg" alt="Icon"> Appointment
                </p>
                <h2 class="vs-title__main title-anime text-white">Make An Appointment For Consulting</h2>
              </div>
              <div class="vs-appoint__box wow animate__fadeInUp" data-wow-delay="0.3s">
                <div class="appoint-content">
                  <div class="appoint-icon">
                    <i class="fa-solid fa-headphones"></i>
                  </div>
                  <div class="appoint-txt">
                    <p><span>Call Us </span><a style="color:#a0a073" href="contact.php">24/7</a></p>
                  </div>
                </div>
                <div class="appoint-content">
                  <div class="appoint-icon">
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div class="appoint-txt">
                    <p><span>Need Assistance?</span><a style="color:#a0a073" href="mailto:fixfaceskr@gmail.com">fixfaceskr@gmail.com</a></p>
                  </div>
                </div>
              </div>
              <div class="vs-appoint__form wow animate__fadeInUp" data-wow-delay="0.4s">
                <form action="form.php" method="post">
                  <div class="appoint_form">
                    <input name="name" type="text" placeholder="your name">
                    <input name="email" type="text" placeholder="email address" required>
                    <input name="phone" type="text" placeholder="phone number" required>
                    <select name="service">
                      <option>Select Services</option>
                      <?php
                      $sql = "SELECT * FROM `services` ORDER BY `id`";
                      $result = mysqli_query($con, $sql);
                      while ($row = mysqli_fetch_assoc($result)) {
                      ?>
                        <option><?= $row['title'] ?></option>

                      <?php } ?>
                    </select>
                     <input type="date" name="date" placeholder="date" required>
                     
                      <div class="col-12 form-group">
                    <textarea  name="message" id="message" placeholder="Message here..." rows="4"
                      required></textarea>
                  </div>
                  
                  </div>
                  

                  <div class="text-center mt-30">
                    <button name="submit" type="submit" class="appoint_btn">Make An Appointment</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Appoint Part End-->


  </main>
  <?php include 'include/footer.php'; ?>
  <!--********************************
			Back To Top  
	******************************** -->
  <button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <span class="progress-circle">
      <svg viewBox="0 0 100 100">
        <circle class="bg" cx="50" cy="50" r="40"></circle>
        <circle class="progress" cx="50" cy="50" r="40"></circle>
      </svg>
      <span class="progress-percentage" id="progressPercentage">0%</span>
    </span>
  </button>
  <?php include 'include/foot.php'; ?>
</body>


</html>