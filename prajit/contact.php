<?php include('include/head.php'); ?>

<body>
   <!-- <header-start> -->
   <?php include('include/server.php'); ?>
   <?php include('include/header.php'); ?>
   <!-- <header-end> -->

   <?php

   if ($_SERVER['REQUEST_METHOD'] === 'POST') {

      $name    = trim($_POST['name'] ?? '');
      $email   = trim($_POST['email'] ?? '');
      $phone   = trim($_POST['phone'] ?? '');
      $subject = trim($_POST['subject'] ?? '');
      $message = trim($_POST['message'] ?? '');

      $sql = "INSERT INTO contact (name, email, phone, subject, message)
            VALUES ('$name', '$email', '$phone', '$subject',   '$message')";

      if (mysqli_query($con, $sql)) {
         echo "<script>
            alert('Your appointment request has been submitted successfully!');
            window.location.href = '/prajit/';
        </script>";
      } else {
         echo "<script>
            alert('Something went wrong. Please try again later.');
            window.history.back();
        </script>";
      }
   }
   ?>

   <!--=================================
         Banner start-->
   <div class="pq-breadcrumb" style="background-image:url('images/Breadcrumb-img.png');">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-8">
               <nav aria-label="breadcrumb">
                  <div class="pq-breadcrumb-title">
                     <h1>Contact Us</h1>
                  </div>
                  <div class="pq-breadcrumb-container">
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="breadcrumb-item active">Contact Us</li>
                     </ol>
                  </div>
               </nav>
            </div>
         </div>
      </div>
   </div>
   <!--=================================
         Banner end-->
   <!-- <contact-icon-start> -->

   <section class="contact-info-section">
      <div class="container-fluid">
         <div class="row g-4">

            <!-- Ghaziabad Clinic -->
            <div class="col-lg-3 col-md-6 d-flex">
               <div class="contact-container w-100 h-100">
                  <div class="contact-icon-box">
                     <div class="contact-icon-box-icon">
                        <span class="contact-icon">
                           <i aria-hidden="true" class="ti-location-pin"></i>
                        </span>
                     </div>
                     <div class="contact-icon-box-content">
                        <h4 class="contact-icon-box-title">
                           <span>Ghaziabad Clinic</span>
                        </h4>
                        <p class="contact-icon-box-description">
                           <a href="https://maps.app.goo.gl/8D7yY8kTyJ4fKLP58"
                              target="_blank"
                              rel="noopener noreferrer" style="color:white;">
                              <i class="ti-location-pin"></i>
                              Cabin No. 2, 1st Floor, Yashoda Medicity,
                              Niti Khand 3, Shakti Khand 2, Indirapuram,
                              Ghaziabad, Uttar Pradesh 201014
                           </a>
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Delhi Clinic -->
            <div class="col-lg-3 col-md-6 d-flex">
               <div class="contact-container w-100 h-100">
                  <div class="contact-icon-box">
                     <div class="contact-icon-box-icon">
                        <span class="contact-icon">
                           <i aria-hidden="true" class="ti-location-pin"></i>
                        </span>
                     </div>
                     <div class="contact-icon-box-content">
                        <h4 class="contact-icon-box-title">
                           <span>Delhi Clinic</span>
                        </h4>
                        <p class="contact-icon-box-description" style="color: white;">
                          
                              <i class="ti-location-pin" ></i>
                              Kidney Care Clinic, 16, Gagan Vihar,
                              Krishna Nagar, New Delhi, 110051
                         
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Contact Numbers -->
            <div class="col-lg-3 col-md-6 d-flex">
               <div class="contact-container w-100 h-100">
                  <div class="contact-icon-box">
                     <div class="contact-icon-box-icon">
                        <span class="contact-icon">
                           <i aria-hidden="true" class="ti-headphone-alt"></i>
                        </span>
                     </div>
                     <div class="contact-icon-box-content">
                        <h4 class="contact-icon-box-title">
                           <span>Call Us</span>
                        </h4>
                        <p class="contact-icon-box-description">
                           <a href="tel:+919650370048" style="color:white;">
                              +91 96503 70048
                           </a>
                        </p>
                        <p class="contact-icon-box-description">
                           <a href="tel:+919674977123" style="color:white;">
                              +91 96749 77123
                           </a>
                        </p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Email -->
            <div class="col-lg-3 col-md-6 d-flex">
               <div class="contact-container w-100 h-100">
                  <div class="contact-icon-box">
                     <div class="contact-icon-box-icon">
                        <span class="contact-icon">
                           <i aria-hidden="true" class="ti-email"></i>
                        </span>
                     </div>
                     <div class="contact-icon-box-content">
                        <h4 class="contact-icon-box-title">
                           <span>Email Us</span>
                        </h4>
                        <p class="contact-icon-box-description">
                           <a href="mailto:Prajitmazumdar@gmail.com" style="color:white;">
                              Prajitmazumdar@gmail.com
                           </a>
                        </p>
                     </div>
                  </div>
               </div>
            </div>

         </div>
      </div>
   </section>


   <!-- <contact-icon-end> -->
   <!-- <contact-form-start> -->
   <section class="pq-grey-bg-color">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-5">
               <div class="pq-contact-img">
                  <img src="images/protfolio/6.png" alt="protfolio" class="img-fluid">
               </div>
            </div>
            <div class="col-lg-7 ps-xl-5">
               <div class="pq-section-title-style-1 ">
                  <span class="pq-section-sub-title">LET'S TALK</span>
                  <h5 class="pq-section-title">Get In Touch</h5>
                  <p class="pq-section-description">It is a long established fact that a reader will be distracted by
                     the readable content of a page when looking at its layout.</p>
               </div>
               <form class="pq-contactform" novalidate action="" method="post">
                  <div class="row">
                     <div class="col-md-6">
                        <input size="40" placeholder="Your Name" type="text" name="name" required>
                     </div>
                     <div class="col-md-6">
                        <input size="40" placeholder="Phone Number" type="number" name="phone" required>
                     </div>
                     <div class="col-md-6">
                        <input size="40" placeholder="Email Address" type="email" name="email" required>
                     </div>
                     <div class="col-md-6">
                        <!-- <h6 class="col-md-2 pt-2" style="padding-left: 10px; padding-right: 15px;">Services</h6> -->

                        <select name="subject" class="form-control" required>
                           <option value="">Select Service</option>

                           <?php
                           $sql = "SELECT * FROM services ORDER BY id DESC";
                           $result = mysqli_query($con, $sql);

                           if ($result && mysqli_num_rows($result) > 0) {
                              while ($row = mysqli_fetch_assoc($result)) {
                           ?>
                                 <option value="<?php echo htmlspecialchars($row['title']); ?>">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                 </option>
                           <?php
                              }
                           }
                           ?>
                        </select>

                     </div>
                     <div class="col-md-12">
                        <textarea cols="40" rows="10" placeholder="Write Your Message" name="message"
                           required></textarea>
                     </div>
                     <div class="col-md-12">
                        <a href="/prajit/" class="pq-button">
                           <button class="pq-button-text" type="submit" name="submit" style="padding: 0%;">Send Message</button>
                        </a>
                     </div>
                  </div>
               </form>

            </div>
         </div>
      </div>
   </section>
   <!-- <contact-form-end> -->
   <!-- <map-start> -->
   <div class="container">
      <div class="row g-4">

         <!-- Map 1 -->
         <div class="col-lg-12 col-md-12 col-12">
            <div class="pq-map">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.4492588387416!2d77.3758019560943!3d28.64626396140945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfbfaaa45cf0f%3A0xde60905af1c4f47e!2sDr.%20Prajit%20Mazumdar%20-%20Best%20Nephrologist%20Doctor%20in%20Indirapuram%20%7C%20Best%20Kidney%20Specialist%20in%20Indirapuram%20%7C%20Diabetes%20%26%20Dialysis!5e0!3m2!1sen!2sin!4v1791959728575!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
         </div>

       
        
         </div>

      </div>
   </div>
   <!-- <map-end> -->
   <!-- <footer-start> -->
   <?php include 'include/footer.php'; ?>

   <!-- <footer-end> -->
   <!--Back To Top start-->
   <div id="back-to-top">
      <div class="top" id="top">
         <a id="pq-back-to-top" href="#" class="on">
            <span class="pq-icon-up">
               <i class="ion-ios-arrow-up"></i> </span>
            <span class="pq-icon-up pq-icon-up-hover">
               <i class="ion-ios-arrow-up"></i> </span>
         </a>
      </div>
   </div>
   <!--Back To Top End-->
   <!--jquery js-->
   <script src="js/jquery.min.js"></script>
   <!--bootstrap js-->
   <script src="js/bootstrap.min.js"></script>
   <!--owl-carousal-->
   <script src="js/owl.carousel.min.js"></script>
   <!--progress-bar js-->
   <script src="js/progressbar.js"></script>
   <!-- custom scrollbar js -->
   <script src="js/jquery.mCustomScrollbar.min.js"></script>
   <!-- wow js -->
   <script src="js/wow.min.js"></script>
   <!--countTo js-->
   <script src="js/jquery.countTo.min.js"></script>
   <!--Maginfic-Popup js-->
   <script src="js/jquery.magnific-popup.min.js"></script>
   <!--custom js-->
   <script src="js/custom.js"></script>
</body>

<script>
   'undefined' === typeof _trfq || (window._trfq = []);
   'undefined' === typeof _trfd && (window._trfd = []), _trfd.push({
      'tccl.baseHost': 'secureserver.net'
   }, {
      'ap': 'cpbh-mt'
   }, {
      'server': 'sg2plmcpnl492384'
   }, {
      'dcenter': 'sg2'
   }, {
      'cp_id': '9858662'
   }, {
      'cp_cache': ''
   }, {
      'cp_cl': '8'
   }) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.
</script>
<script src='../../../../img1.wsimg.com/signals/js/clients/scc-c2/scc-c2.min.js'></script>


</html>