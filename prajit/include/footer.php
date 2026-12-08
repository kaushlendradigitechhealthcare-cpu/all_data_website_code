<footer class="pq-footer pq-footer-bg pq-footer-bg-img">
   <div class="pq-subscribe align-items-center">
      <div class="container">
         <div class="row">
            <div class="col-lg-6 col-xl-6">
               <div class="pq-subscribe-block">
                  <div class="pq-subscribe-details">
                     <h5>Subscribe to Dr. Prajit Mazumdar's Newsletter</h5>
                  </div>
               </div>
            </div>
            <div class="col-lg-6 col-xl-6 mt-4 mt-lg-0">
               <div class="pq-subscribe-from">
                  <form id="form" class="form" method="post" action="/prajit/">
                     <div class="row align-items-center">
                        <div class="col-lg-8 col-md-9">
                           <input class="pq-bg-transparent" type="email" name="email" placeholder="Your email address" required>
                        </div>
                        <div class="col-lg-4 col-md-3 mt-4 mt-md-0">
                           <a href="#" class="pq-button">
                              <button type="submit" class="pq-button-text"  style="margin: 0px;"  name="submit">Sign Up</button>
                           </a>
                        </div>
                     </div>
                  </form>
                  <?php
                  if (isset($_POST['submit'])) {
                     $email = $_POST['email'];
                     $sql = "INSERT INTO `newslatter` (`email`) VALUES ('$email')";
                     if (mysqli_query($con, $sql)) {
                        echo "<script>window.location.href = '/prajit/';</script>";
                     }
                  }
                  ?>
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="pq-footer-style-1">
      <div class="pq-footer-top">
         <div class="container">
            <div class="row">
               <div class="col-lg-3 col-md-6 col-xl-3">
                  <img style="background:white; border-radius:12px;" src="/prajit/images/footer-logo/logo-2.svg" class="pq-footer-logo" alt="Dr. Prajit Mazumdar Footer Logo">
                  <p class="pq-footer-disc">Specialist in Nephrology and Transplantation, dedicated to your kidney health and comprehensive transplant care.</p>
                  <div class="pq-footer-social">
                     <ul>
                        <li><a href="https://www.facebook.com/people/Dr-Prajit-Mazumdar/61575064109823/" target="_blank"><i class="fab fa-facebook-f" style="margin-top: 15px;"></i></a></li>
                        <li><a href="https://www.instagram.com/dr_prajitmazumdar/" target="_blank"><i class="fab fa-instagram" style="margin-top: 15px;"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/dr-prajit-mazumdar/" target="_blank"><i class="fab fa-linkedin-in" style="margin-top: 15px;"></i></a></li>
                     </ul>
                  </div>
               </div>

               <div class="col-lg-3 col-md-6 col-xl-3">
                  <h4 class="footer-title pq-footer-link">Quick Links</h4>
                  <div class="menu-useful-link-container">
                     <ul class="menu">
                        <li><a href="/prajit/about">About</a></li>
                        <li><a href="/prajit/blog">Blogs</a></li>
                        <li><a href="/prajit/service">Services</a></li>
                        <li><a href="/prajit/contact">Contact</a></li>
                     </ul>
                  </div>
               </div>

               <div class="col-lg-3 col-md-6 col-xl-3">
                  <h4 class="footer-title pq-footer-service">Specialties</h4>
                  <div class="menu-useful-link-container">
                     <ul class="menu">
                        <?php
                        $sql = "SELECT * FROM `services` ORDER BY `id` DESC LIMIT 5";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <li><a href="/prajit/service/<?= $row['url']; ?>"><?php echo $row['title']; ?></a></li>
                        <?php } ?>
                     </ul>
                  </div>
               </div>

               <div class="col-lg-3 col-md-6 col-xl-3">
                  <h4 class="footer-title pq-footer-contact">Contact</h4>
                  <?php
                  $sql = "SELECT * FROM `about` ";
                  $result = mysqli_query($con, $sql);
                  $row = mysqli_fetch_assoc($result);
                  ?>
                  <ul class="pq-contact">
                     <li>
                           <a href="https://maps.app.goo.gl/8D7yY8kTyJ4fKLP58" target="_blank">
                           <i class="fas fa-map-marker"></i>
                           <span>Cabin No. 2, 1st floor, Yashoda Medicity, Niti Khand 3, Shakti Khand 2, Indirapuram, Ghaziabad, Uttar Pradesh 201014</span>
                          </a>
                     </li>
                      <li>
                       
                           <i class="fas fa-map-marker"></i>
                           <span>Kidney Care Clinic, 16, Gagan Vihar, Krishna Nagar, New Delhi, 110051</span>
                       
                     </li>
                     <li>
                        <a href="tel:+919674977123"><i class="fas fa-phone"></i>
                           <span>+91 96749 77123</span>
                        </a>
                     </li>
                     <li>
                        <a href="tel:+919650370048"><i class="fas fa-phone"></i>
                           <span>+91 96503 70048</span>
                        </a>
                     </li>
                     <li>
                        <a href="mailto:<?php echo $row['email']; ?>"><i class="fas fa-envelope"></i>
                           <span><?php echo $row['email']; ?></span>
                        </a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>

      <div class="pq-copyright-footer">
         <div class="container">
            <div class="row">
               <div class="col-md-12 align-self-center">
                  <span class="pq-copyright">
                     © 2025 Dr. Prajit Mazumdar. All Rights Reserved. Powered by 
                     <a href="https://digitechhealthcare.com/" target="_blank" style="color: #c27311;">Digitech Healthcare</a>
                  </span>
               </div>
            </div>
         </div>
      </div>
   </div>
</footer>

<style>
	.backToWhatsapp {
		position: fixed;
		z-index: 1020;
		right: 30px;
		bottom: 190px;
		width: 53px;
		height: 57px;
		background: #25D366;
		color: #fff;
		border-radius: 50%;
		text-decoration: none;
		text-align: center;
		cursor: pointer;
		box-shadow: 0 3px 3px rgba(0, 0, 0, 0.1);
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.25s, bottom 0.75s ease-in-out;
	}

	.fa-whatsapp {
		font-size: 40px !important;
	}
	.backTophone {
		position: fixed;
		z-index: 1020;
		right: 30px;
		bottom: 110px;
		width: 53px;
		height: 57px;
		background:rgb(37, 80, 211);
		color: #fff;
		border-radius: 50%;
		text-decoration: none;
		text-align: center;
		cursor: pointer;
		box-shadow: 0 3px 3px rgba(0, 0, 0, 0.1);
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all 0.25s, bottom 0.75s ease-in-out;
	}

	.phone {
		font-size: 30px !important;
	}
</style>
<div class="d-flex flex-column gap-3">
	<div class="backToWhatsapp ml-5">
		<a href="https://wa.me/9674977123" class="bt btn-success" role="button">
			<i class="fab fa-whatsapp fs-5 text-light"></i>
		</a>
	</div>
	<div class="backTophone ml-5">
		<a href="tel:+91-9674977123" class="bt btn-success" role="button">
			<i class="fa fa-phone phone fs-5 text-light"></i>
		</a>
	</div>
</div>