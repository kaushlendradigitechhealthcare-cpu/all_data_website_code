<?php include('include/head.php'); ?>

<body>
    <!-- <header-start> -->
    <?php include('include/server.php'); ?>
    <?php include('include/header.php'); ?>
    <!-- <header-end> -->
         <?php
   

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($con, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($con, $_POST['phone'] ?? '');
    $treatment = mysqli_real_escape_string($con, $_POST['treatment'] ?? '');
    $appointment_date = mysqli_real_escape_string($con, $_POST['appointment_date'] ?? '');
    $appointment_time = mysqli_real_escape_string($con, $_POST['appointment_time'] ?? '');
    $message = mysqli_real_escape_string($con, $_POST['message'] ?? '');

    $sql = "INSERT INTO appointments
            (name, email, phone, treatment, appointment_date, appointment_time, message)
            VALUES
            ('$name', '$email', '$phone', '$treatment', '$appointment_date', '$appointment_time', '$message')";

    if (mysqli_query($con, $sql)) {
        echo "<script>
            alert('Your appointment request has been submitted successfully!');
            window.location.href = 'index.php';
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
                            <h1>Book Appointment</h1>
                        </div>
                        <div class="pq-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-2"></i>Home</a></li>
                                <li class="breadcrumb-item active">Book Appointment</li>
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

    <section class="kidney-appt">
        <div class="container">

            <div class="row">
                <div class="col-lg-12 wow animated fadeInDown">
                    <div class="kidney-appt-heading text-center">
                        <!-- <span class="kidney-appt-eyebrow">Appointment</span> -->
                        <h2 class="kidney-appt-title">Book Your Kidney Consultation</h2>
                    </div>
                </div>
            </div>

            <form class="kidney-appt-form wow animated fadeInUp" action="" method="post">
                <div class="row kidney-appt-row">

                    <!-- Name -->
                    <div class="col-md-6 kidney-appt-field">
                        <input type="text" name="name" placeholder="Enter Your Name" autocomplete="name" required aria-label="Your name">
                        <span class="kidney-appt-error">Please enter your name.</span>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 kidney-appt-field">
                        <input type="email" name="email" placeholder="Enter Your Email" autocomplete="email" required aria-label="Your email">
                        <span class="kidney-appt-error">Please enter a valid email address.</span>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 kidney-appt-field">
                        <input type="tel" name="phone" placeholder="Phone Number" autocomplete="tel" inputmode="tel" pattern="[0-9+\-\s]{10,15}" required aria-label="Phone number">
                        <span class="kidney-appt-error">Please enter a valid phone number.</span>
                    </div>

                    <!-- Service -->

                    <div class="col-md-6 kidney-appt-field">
                        <select name="treatment" required aria-label="Select service">
                            <option value="" selected disabled>Select Service</option>

                            <?php
                            $sql = "SELECT * FROM `services` WHERE `status` = 1 ORDER BY `id` DESC";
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

                        <span class="kidney-appt-error">Please select a service.</span>
                    </div>


                    <!-- Date -->
                    <div class="col-md-6 kidney-appt-field">
                        <input type="date" name="appointment_date" required aria-label="Appointment date">
                        <span class="kidney-appt-error">Please select a date.</span>
                    </div>

                    <!-- Time -->
                    <div class="col-md-6 kidney-appt-field">
                        <input type="time" name="appointment_time" required aria-label="Appointment time">
                        <span class="kidney-appt-error">Please select a time.</span>
                    </div>

                </div>

                <div class="kidney-appt-action text-center">
                    <button type="submit" class="kidney-appt-btn">
                        <span class="kidney-appt-btn-text">Book Appointment</span>
                        <span class="kidney-appt-btn-arrow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </section>
    <style>
        /* =========================================================
   Kidney Care – Appointment section (mobile responsive)
   Load after your theme stylesheet.
   ========================================================= */
        @import url("https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Marcellus&display=swap");

        .kidney-appt {
            --ka-ink: #06344a;
            --ka-muted: #5b6b7f;
            --ka-field: #e4e9ec;
            --ka-field-focus: #ffffff;
            --ka-primary: #0e7c86;
            --ka-error: #e5484d;

            position: relative;
            overflow: hidden;
            padding: 90px 0 100px;
            background: #ad606d08;
            font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        /* ---------- Heading ---------- */
        .kidney-appt-heading {
            margin-bottom: 56px;
        }

        .kidney-appt-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 500;
            color: var(--ka-muted);
        }

        .kidney-appt-eyebrow::before {
            content: "/ ";
            color: var(--ka-ink);
        }

        .kidney-appt-title {
            margin: 0;
            /* font-family: "Marcellus", Georgia, "Times New Roman", serif;
  font-size: clamp(34px, 5vw, 60px); */
            line-height: 1.15;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: #0f445f;
        }

        /* ---------- Form ---------- */
        .kidney-appt-form {
            max-width: 800px;
            margin: 0 auto;
        }

        .kidney-appt-row {
            --bs-gutter-x: 32px;
            row-gap: 22px;
        }

        .kidney-appt-field {
            position: relative;
        }

        .kidney-appt-field input,
        .kidney-appt-field select {
            display: block;
            width: 100%;
            /* height: 68px; */
            padding: 0 24px;
            font-family: inherit;
            font-size: 17px;
            font-weight: 400;
            color: var(--ka-ink);
            background-color: var(--ka-field);
            border: 1.5px solid transparent;
            border-radius: 14px;
            outline: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .kidney-appt-field input::placeholder {
            color: #5f6f7c;
            opacity: 1;
        }

        .kidney-appt-field input:hover,
        .kidney-appt-field select:hover {
            background-color: #dde4e8;
        }

        .kidney-appt-field input:focus,
        .kidney-appt-field select:focus {
            background-color: var(--ka-field-focus);
            border-color: var(--ka-primary);
            box-shadow: 0 0 0 5px rgba(14, 124, 134, 0.14);
        }

        /* select arrow + placeholder colour */
        .kidney-appt-field select {
            padding-right: 56px;
            cursor: pointer;
            color: #5f6f7c;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2306344a' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 22px center;
        }

        .kidney-appt-field select:valid {
            color: var(--ka-ink);
        }

        .kidney-appt-field select option {
            color: var(--ka-ink);
        }

        /* date & time: keep native picker icon, style text */
        .kidney-appt-field input[type="date"],
        .kidney-appt-field input[type="time"] {
            color: #5f6f7c;
            /* min-height: 68px; */
        }

        .kidney-appt-field input[type="date"]:valid,
        .kidney-appt-field input[type="time"]:valid {
            color: var(--ka-ink);
        }

        .kidney-appt-field input[type="date"]::-webkit-calendar-picker-indicator,
        .kidney-appt-field input[type="time"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.75;
            padding: 6px;
            border-radius: 8px;
            transition: opacity 0.2s ease, background 0.2s ease;
        }

        .kidney-appt-field input[type="date"]::-webkit-calendar-picker-indicator:hover,
        .kidney-appt-field input[type="time"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
            background: rgba(14, 124, 134, 0.1);
        }

        /* ---------- Validation (shown only after the user interacts) ---------- */
        .kidney-appt-error {
            display: none;
            margin-top: 8px;
            padding-left: 4px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            color: var(--ka-error);
        }

        .kidney-appt-field input:user-invalid,
        .kidney-appt-field select:user-invalid {
            border-color: var(--ka-error);
            background-color: #fff5f5;
        }

        .kidney-appt-field input:user-invalid~.kidney-appt-error,
        .kidney-appt-field select:user-invalid~.kidney-appt-error {
            display: block;
        }

        /* ---------- Button ---------- */
        .kidney-appt-action {
            margin-top: 48px;
        }

        .kidney-appt-btn {
            display: inline-flex;
            align-items: stretch;
            padding: 0;
            font-family: inherit;
            background: var(--ka-ink);
            border: 2px solid var(--ka-ink);
            border-radius: 999px;
            cursor: pointer;
            overflow: hidden;
            box-shadow: 0 18px 34px -16px rgba(6, 52, 74, 0.55);
            transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.3s ease;
        }

        .kidney-appt-btn-text {
            display: inline-flex;
            align-items: center;
            padding: 16px 26px 16px 28px;
            font-size: 19px;
            font-weight: 600;
            letter-spacing: 0.005em;
            color: var(--ka-ink);
            background: var(--ka-field);
            border-radius: 999px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .kidney-appt-btn-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            color: #fff;
            transition: width 0.3s ease;
        }

        .kidney-appt-btn-arrow svg {
            width: 18px;
            height: 18px;
            transition: transform 0.3s ease;
        }

        .kidney-appt-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 40px -16px rgba(6, 52, 74, 0.6);
        }

        .kidney-appt-btn:hover .kidney-appt-btn-text {
            background: #fff;
        }

        .kidney-appt-btn:hover .kidney-appt-btn-arrow svg {
            transform: translateX(4px);
        }

        .kidney-appt-btn:focus-visible {
            outline: 3px solid rgba(14, 124, 134, 0.45);
            outline-offset: 4px;
        }

        .kidney-appt-btn:active {
            transform: translateY(-1px) scale(0.99);
        }

        /* =========================================================
   Responsive
   ========================================================= */
        @media (max-width: 991.98px) {
            .kidney-appt {
                padding: 72px 0 80px;
            }

            .kidney-appt-heading {
                margin-bottom: 44px;
            }

            .kidney-appt-row {
                --bs-gutter-x: 20px;
                row-gap: 18px;
            }
        }

        /* Phones: single column, touch-friendly */
        @media (max-width: 767.98px) {

            .kidney-appt-field input,
            .kidney-appt-field select {
                height: 60px;
                font-size: 16px;
                /* prevents iOS zoom on focus */
                padding: 0 18px;
                border-radius: 12px;
            }

            .kidney-appt-field select {
                padding-right: 48px;
                background-position: right 18px center;
            }

            .kidney-appt-field input[type="date"],
            .kidney-appt-field input[type="time"] {
                min-height: 60px;
            }
        }

        @media (max-width: 575.98px) {
            .kidney-appt {
                padding: 56px 0 64px;
            }

            .kidney-appt .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .kidney-appt-heading {
                margin-bottom: 32px;
            }

            .kidney-appt-eyebrow {
                font-size: 14px;
            }

            .kidney-appt-action {
                margin-top: 34px;
            }

            .kidney-appt-btn {
                width: 100%;
                max-width: 360px;
            }

            .kidney-appt-btn-text {
                flex: 1;
                justify-content: center;
                padding: 15px 16px 15px 20px;
                font-size: 17px;
            }

            .kidney-appt-btn-arrow {
                width: 48px;
            }
        }
    </style>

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