<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head.php') ?>
</head>

<body>
    <main>
        <?php include('include/header.php') ?>
        <section>
            <div class="w-100 pt-100 black-layer opc5 pb-80 position-relative">
                <div class="fixed-bg" style="background-image: url(assets/doctor/breadcrumb.jpg);"></div>
                <div class="container">
                    <div class="page-title-wrap text-center w-100">
                        <div class="page-title-inner d-inline-block">
                            <h1 class="mb-0">Contact Us</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.html" title="">Home</a></li>
                                <li class="breadcrumb-item active">Contact Us</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>

        <!-- special -->
        <section>
            <div class="w-100 position-relative">
                <div class="special-wrap res-row overflow-hidden position-relative w-100">
                    <div class="row justify-content-center">

                        <div class="col-md-6 col-sm-6 col-lg-4">
                            <div class="special-box v3 text-center position-relative d-flex justify-content-center flex-wrap w-100">
                                <!-- <i class="flaticon-brain-1"></i> -->
                                <div class="special-box-inner">
                                    <h4>Clinic Addresses</h4>
                                    <p>
                                        <strong>Mind Spine Clinic</strong>
                                        F-39, Block D, Lajpat Nagar IV,
                                        East of Kailash, South Delhi,
                                        New Delhi – 110065
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-lg-4">
                            <div class="special-box v3 text-center position-relative d-flex justify-content-center flex-wrap w-100">
                                <!-- <i class="flaticon-brain"></i> -->
                                <div class="special-box-inner">
                                    <h4>Contact Information</h4>
                                    <p>
                                        <strong>Phone:</strong> +91 9891267653<br>
                                        <strong>Email:</strong> abhinavagrahari@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-lg-4">
                            <div class="special-box v3 text-center position-relative d-flex justify-content-center flex-wrap w-100">
                                <!-- <i class="flaticon-brain-1"></i> -->
                                <div class="special-box-inner">
                                    <h4>Hospital Addresses</h4>
                                    <p>
                                        <strong>Fortis Escorts Heart Institute & Research Center</strong>
                                        Okhla Road, New Delhi – 110025
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Form -->
        <section>
            <div class="w-100 pt-100 gray-layer opc7 pb-100 position-relative">
                <div class="fixed-bg" style="background-image: url(assets/images/bg9.jpg);"></div>
                <div class="container">
                    <div class="sec-title4 text-center w-100">
                        <div class="sec-title4-inner d-inline-block">
                            <h2 class="mb-0 text-light">Get In Touch:</h2>
                            <p class="mb-0 text-light">Please Fill This Form to contact with us.</p>
                        </div>
                    </div>

                    <?php
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        // Sanitize input
                        $name = mysqli_real_escape_string($conn, $_POST['name']);
                        $email = mysqli_real_escape_string($conn, $_POST['email']);
                        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                        $services = mysqli_real_escape_string($conn, $_POST['services']);
                        $message = mysqli_real_escape_string($conn, $_POST['message']);

                        // Insert data into database
                        $sql = "INSERT INTO contacts (name, email, phone, services, message) VALUES ('$name', '$email', '$phone', '$services', '$message')";

                        if (mysqli_query($conn, $sql)) {
                            echo "<script>alert('Your message has been sent successfully!'); window.location.href='index.php';</script>";
                        } else {
                            echo "<script>alert('Something went wrong. Please try again later.'); window.history.back();</script>";
                        }

                        mysqli_close($conn);
                    }
                    ?>
                    <div class="contact-form d-flex flex-wrap justify-content-center text-center w-100">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="w-100 d-flex flex-wrap">

                            <div class="response w-100"></div>
                        <style>
                            .bdd{
                                border: 2px solid #dadada;
                                border-radius: 5px;
                            }
                        </style>
                            <!-- Full Name -->
                            <div class="field-box w-50 px-2">
                                <input class="brd-rd10 fname w-100 bdd" type="text" name="name" placeholder="Full Name" required>
                            </div>

                            <!-- Email -->
                            <div class="field-box w-50 px-2">
                                <input class="brd-rd10 email w-100 bdd" type="email" name="email" placeholder="Email" required>
                            </div>

                            <!-- Services Dropdown -->
                            <div class="field-box w-50 px-2">
                                <select class="brd-rd10 subject w-100 custom-select bdd" name="services" required>
                                    <option value="" disabled selected>Select Service</option>
                            <?php
                                include("include/connectdb.php");
                                $sql = "SELECT * FROM services";
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                    <option value="<?= $row['title']; ?>"><?= $row['title']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- Phone -->
                            <div class="field-box w-50 px-2">
                                <input class="brd-rd10 subject w-100 bdd" type="tel" name="phone" placeholder="Phone" required>
                            </div>

                            <!-- Message (Full width) -->
                            <div class="field-box w-100 px-2">
                                <textarea class="brd-rd10 contact_message w-100 bdd" name="message" placeholder="Message" required></textarea>
                            </div>

                            <!-- Button -->
                            <div class="btn-box w-100">
                                <button class="thm-btn  brd-rd10 position-relative overflow-hidden bdd" type="submit">
                                    Contact Us Now
                                </button>
                            </div>

                        </form>
                    </div>



                </div>
            </div>
        </section>

        <!-- map embed -->
        <section class="w-100 position-relative">
            <div class="w-100">
                <div class="map-wrap position-relative overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.350068523291!2d77.2754453!3d28.5592489!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3b2126a7969%3A0xac5ba1f206c22b27!2sDr.%20Abhinav%20Agrahari%20-%20Best%20Neurosurgeon%20in%20South%20Delhi%20%7C%20Best%20Brain%20Tumor%20Surgeon%20in%20South%20Delhi%20%7C%20Spine%20Specialist!5e0!3m2!1sen!2sin!4v1768909592962!5m2!1sen!2sin"
                        class="map-embed"
                        height="700"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>



        <?php include('include/footer.php') ?>

    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>


</html>