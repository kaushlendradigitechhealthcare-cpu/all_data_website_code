<?php
$pageTitle = 'Contact & Book Appointment | NephroCare';
$pageDesc  = "Book an appointment with nephrologist Dr. Akash Jain. Find NephroCare's address, phone number, email and consultation timings.";

$__cfg = require __DIR__ . '/includes/site-config.php';
$__phys = [
    '@context' => 'https://schema.org',
    '@type' => ['Physician', 'MedicalBusiness'],
    'name' => $__cfg['doctor'] . ' - ' . $__cfg['brand'],
    'url' => rtrim($__cfg['site_url'], '/') . '/',
    'image' => rtrim($__cfg['site_url'], '/') . '/images/hero-bg-image.jpg',
    'medicalSpecialty' => $__cfg['specialty'],
    'telephone' => $__cfg['phone_tel'],
    'email' => $__cfg['email'],
];
if ($__cfg['address'] !== '') {
    $__phys['address'] = [
        '@type' => 'PostalAddress',
        'streetAddress' => $__cfg['address'],
        'addressLocality' => $__cfg['city'],
        'addressRegion' => $__cfg['region'],
        'addressCountry' => 'IN'
    ];
}
if (!empty($__cfg['social'])) {
    $__phys['sameAs'] = $__cfg['social'];
}
$schemas = [$__phys];
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<!-- Page Header Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Page Contact Us Section Start -->
<div class="page-contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Contact Us Box Start -->
                <div class="contact-us-box">
                    <!-- Contact Us Content Box Start -->
                    <div class="contact-us-content-box">
                        <!-- Contact Us Body Start -->
                        <div class="contact-us-body">
                            <!-- Contact Us Body Title Start -->
                            <div class="contact-us-body-title wow fadeInUp">
                                <h2>Hi! We Are Always Here to Help You with Your Needs</h2>
                            </div>
                            <!-- Contact Us Body Title End -->

                            <a href="online-consultation.php" class="btn-default wow fadeInUp" data-wow-delay="0.1s" style="margin-bottom:22px;">Book Online Consultation</a>

                            <!-- Contact Indo Item List Start -->
                            <div class="contact-info-item-list">
                                <!-- Contact Info Item Start -->
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="icon-box">
                                        <img src="images/icon-phone-white.svg" alt="">
                                    </div>
                                    <div class="contact-info-item-content">
                                        <h3>Phone</h3>
                                        <p><a href="tel:8800110084">+91  9319067104</a></p>
                                        <p><a href="tel:8800110086">+91 8800110086</a></p>
                                    </div>
                                </div>
                                <!-- Contact Info Item End -->

                                <!-- Contact Info Item Start -->
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="icon-box">
                                        <img src="images/icon-mail.svg" alt="">
                                    </div>
                                    <div class="contact-info-item-content">
                                        <h3>Email</h3>
                                        <p><a href="mailto:consultkidneycare@gmail.com">consultkidneycare@gmail.com</a></p>
                                    </div>
                                </div>
                                <!-- Contact Info Item End -->

                                <!-- Contact Info Item Start -->
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                    <div class="icon-box">
                                        <img src="images/icon-location.svg" alt="">
                                    </div>

                                    <div class="contact-info-item-content">
                                        <h3>Location</h3>
                                        <p>HO-01, Sector 1, Extension, Bisrakh Jalalpur, Noida, Bisrakh Jalalpur, Uttar Pradesh 201318</p>
                                        
                                    </div>
                                       
                                </div>
                                <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                                    <div class="icon-box">
                                        <img src="images/icon-location.svg" alt="">
                                    </div>

                                    <div class="contact-info-item-content">
                                        <h3>Location</h3>
                                        <p>Shop No. 3, Quality Care Clinic & Diagnostics, Ivy Square, Ivy County, Gardenia Gateway, Sector 75, Noida, Uttar Pradesh – 201316.</p>
                                        
                                    </div>
                                       
                                </div>
                                <!-- Contact Info Item End -->
                            </div>
                            <!-- Contact Indo Item List End -->
                        </div>
                        <!-- Contact Us Body End -->

                        <!-- Contact Us Social Icons Start -->
                        <div class="contact-us-social-icons">
                            <h3>Social:</h3>
                            <ul>
                                <li><a href="https://www.instagram.com/drakashjain87/"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="https://www.facebook.com/profile.php?id=61594928120297"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="https://www.linkedin.com/in/dr-akash-jain-030aa0439/"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="https://www.youtube.com/@Dr.AkashJain-87"><i class="fa-brands fa-youtube"></i></a></li>
                            </ul>
                        </div>
                        <!-- Contact Us Social Icons End -->
                    </div>
                    <!-- Contact Us Content Box End -->

                    <!-- Contact Us Form Start -->
                    <div class="contact-us-form">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Contact <span>Dr. Akash Jain Today</span></h2>
                            <p class="wow fadeInUp">Have questions about kidney health or treatment? Reach out to our team for appointments, consultations, and guidance. We are ready to help you take the next step today.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Contact Form Start -->
                        <div class="contact-form">
                            <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <label>First Name</label>
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="Enter Your First Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Last Name</label>
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Enter Your Last Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Email Address</label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Your Email" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <label>Phone Number</label>
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Your Phone Number" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <label>Message</label>
                                        <textarea name="message" class="form-control" id="message" rows="5" placeholder="Enter Your Message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default">Send A Message</button>
                                        <div id="msgSubmit" class="h3 hidden"></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Contact Form End -->
                    </div>
                    <!-- Contact Us Form End -->
                </div>
                <!-- Contact Us Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us Section End -->

<!-- Google Map Start -->
<div class="google-map">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Visit Our Location</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Where To<span> Find Us</span></h2>
                    <p>Consult Dr. Akash Jain at Yatharth Super Speciality Hospital, Sector-1, Noida Extension, for expert kidney care.</p>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <!-- Google Map Iframe Start -->
                <div class="google-map-iframe wow fadeInUp" data-wow-delay="0.2s">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.0076802886997!2d77.43435347457027!3d28.569532086940534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cc1cef41e5aed%3A0x7f6fc904615ce82c!2sDr.%20Akash%20Jain%20%E2%80%93%20Nephrologist%20%26%20Kidney%20Transplant%20Specialist%20in%20Noida%20Extension!5e0!3m2!1sen!2sin!4v1791439119905!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <!-- Google Map Iframe End -->
            </div>
        </div>
    </div>
</div>
<!-- Google Map End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>