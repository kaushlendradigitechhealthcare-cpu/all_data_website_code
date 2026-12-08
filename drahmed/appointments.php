<?php
include('include/connection.php');

if (isset($_POST['submit'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $treatment = $_POST['service'];
    $appointment_date = $_POST['date'];
    $appointment_time = $_POST['time'];
    $message = $_POST['message'];

    // Insert appointment into database
    $sql = "INSERT INTO appointments 
            (name,email,treatment,appointment_date,appointment_time,message) 
            VALUES 
            ('$name', '$email', '$treatment', '$appointment_date','$appointment_time', '$message')";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        // WhatsApp number
        $whatsappNumber = "919910574411";

        // Appointment message
        $message = "🦷 New Appointment Request\n\n"
            . "👤 Name: " . $name . "\n"
            . "📧 Email: " . $email . "\n"
            . "🩺 Service: " . $treatment . "\n"
            . "📅 Date: " . $appointment_date . "\n"
            . "⏰ Time: " . $appointment_time;

        // Encode message properly
        $whatsappURL = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);

        // Redirect to WhatsApp
        header("Location: " . $whatsappURL);
        exit();
    } else {

        echo "Database Error: " . mysqli_error($conn);
    }
}
?>

<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">

        <?php include('include/header.php'); ?>

        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Make Appointments</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Make Appointments</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- appointment-section -->
        <section class="appointment-section appointment-page sec-pad-2">
            <div class="outer-container p_relative">
                <div class="bg-layer" style="background-image: url(assets/images/updated/appoint.png);"></div>
                <div class="auto-container">
                    <div class="row clearfix">
                        <div class="col-lg-7 col-md-12 col-sm-12 form-column">
                            <div class="form-inner">
                                <form action="" method="post" class="default-form">
                                    <div class="row clearfix">


                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <input type="text" name="name" placeholder="Name" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="email" name="email" placeholder="Email" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <select name="service" class="form-control" required>
                                                <option>Select service</option>
                                                <?php
                                                include('include/connection.php');
                                                $sql = "SELECT * FROM `services`";
                                                $result = mysqli_query($conn, $sql);
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                ?>

                                                    <option><?= $row['title'] ?></option>
                                                <?php } ?>

                                            </select>

                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="date" placeholder="mm/dd/yyyy" id="datepicker">
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="time" placeholder="Time">
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <textarea name="message" placeholder="Message"></textarea>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                            <button type="submit" name="submit" class="theme-btn btn-one"><span>Send Message</span></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- appointment-section end -->

        <?php include('include/footer.php'); ?>
    </div>
    <?php include('include/foot.php'); ?>

</body>

</html>
