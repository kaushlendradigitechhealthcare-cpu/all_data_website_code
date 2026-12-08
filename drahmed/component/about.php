<style>
    /* =========================================================
   DR. AHMED KAMAAL - ABOUT SECTION
   Brand Colors: Navy Blue, Burgundy, Rose Gold & White
   Responsive: Desktop, Tablet & Mobile
========================================================= */

    .about-style-two {
        --about-teal: #8F515C;
        --about-cyan: #B87579;
        --about-navy: #142D52;
        --about-deep-navy: #243E65;
        --about-text: #626B7B;
        --about-pale: #FAF7F7;
        --about-border: #E9DADB;

        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 100px 0 115px !important;

        background:
            radial-gradient(ellipse at 15% 48%,
                rgba(184, 117, 121, 0.08),
                transparent 32%),
            radial-gradient(ellipse at 78% 15%,
                rgba(20, 45, 82, 0.045),
                transparent 36%),
            linear-gradient(135deg,
                #FFFFFF 0%,
                #FFFCFC 55%,
                #FAF7F7 100%);
    }

    /* Main container */
    .about-style-two>.auto-container {
        position: relative;
        z-index: 3;
    }

    .about-style-two .about-main-row {
        display: flex;
        align-items: center;
    }

    /* =========================================================
   BACKGROUND PATTERNS
========================================================= */

    .about-style-two .about-medical-pattern {
        position: absolute;
        z-index: -1;
        pointer-events: none;
        opacity: 0.75;
    }

    .about-style-two .about-pattern-top {
        top: -40px;
        left: -25px;
        width: 310px;
        height: 340px;

        background-image: radial-gradient(circle,
                rgba(20, 45, 82, 0.15) 0 5px,
                transparent 5.8px);

        background-size: 25px 25px;

        -webkit-mask-image: radial-gradient(ellipse at top left,
                #000 25%,
                transparent 76%);

        mask-image: radial-gradient(ellipse at top left,
                #000 25%,
                transparent 76%);
    }

    .about-style-two .about-pattern-bottom {
        bottom: -140px;
        left: -5%;
        width: 110%;
        height: 270px;

        border-radius: 50% 50% 0 0;
        transform: rotate(-3deg);

        background-image: radial-gradient(circle,
                rgba(143, 81, 92, 0.55) 0 1.25px,
                transparent 1.8px);

        background-size: 12px 12px;

        -webkit-mask-image: radial-gradient(ellipse at center,
                #000 8%,
                transparent 70%);

        mask-image: radial-gradient(ellipse at center,
                #000 8%,
                transparent 70%);
    }

    /* =========================================================
   MEDICAL PLUS SYMBOLS
========================================================= */

    .about-style-two .about-plus {
        position: absolute;
        z-index: 0;

        width: 40px;
        height: 40px;

        opacity: 0.28;
        pointer-events: none;
    }

    .about-style-two .about-plus::before,
    .about-style-two .about-plus::after {
        position: absolute;
        display: block;
        content: "";

        background: #B87579;
        border-radius: 1px;
    }

    .about-style-two .about-plus::before {
        width: 100%;
        height: 11px;

        top: 50%;
        left: 0;

        transform: translateY(-50%);
    }

    .about-style-two .about-plus::after {
        width: 11px;
        height: 100%;

        top: 0;
        left: 50%;

        transform: translateX(-50%);
    }

    .about-style-two .about-plus-one {
        top: 13%;
        left: 39%;

        width: 58px;
        height: 58px;
    }

    .about-style-two .about-plus-two {
        top: 26%;
        left: 45%;

        width: 35px;
        height: 35px;
    }

    .about-style-two .about-plus-three {
        bottom: 16%;
        left: 4%;

        width: 45px;
        height: 45px;
    }

    .about-style-two .about-plus-four {
        bottom: 23%;
        right: 4%;

        width: 55px;
        height: 55px;
    }

    .about-style-two .about-plus-five {
        top: 7%;
        right: 5%;

        width: 32px;
        height: 32px;
    }

    /* =========================================================
   LEFT SIDE - DOCTOR IMAGE COMPOSITION
========================================================= */

    .about-style-two .about-doctor-visual {
        position: relative;

        min-height: 600px;
        max-width: 540px;

        margin: 0 auto;

        display: flex;
        align-items: center;
        justify-content: center;

        opacity: 0;
        transform: translateY(22px);

        transition:
            opacity 0.75s ease,
            transform 0.75s ease;
    }

    .about-style-two.about-is-visible .about-doctor-visual {
        opacity: 1;
        transform: translateY(0);
    }

    /* Outer circle */
    .about-style-two .about-orbit {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .about-style-two .about-orbit-outer {
        width: 470px;
        height: 470px;

        top: 50%;
        left: 50%;

        transform: translate(-50%, -48%);

        border: 24px solid rgb(134 70 84);

        background: rgba(248, 245, 245, 0.55);

        box-shadow: 0 0 60px rgba(143, 81, 92, 0.08);
    }

    /* Inner navy and burgundy circle */
    .about-style-two .about-orbit-inner {
        width: 355px;
        height: 355px;

        top: 51%;
        left: 50%;

        transform: translate(-50%, -48%);

        background: linear-gradient(145deg, #243E65 0%, #142d5280 55%, #8F515C 100%);

        box-shadow: 0 0 0 24px rgba(255, 255, 255, 0.82);
    }

    /* Doctor photograph */
    .about-style-two .about-doctor-photo {
        position: absolute;
        z-index: 2;
        left: 50%;
        bottom: 70px;
        transform: translateX(-50%);
        width: 100%;
        max-width: 520px;
        margin: 0;
        text-align: center;
    }

    .about-style-two .about-doctor-photo img {
        display: block;

        width: 100%;
        height: auto;
        max-height: 530px;

        object-fit: contain;
        object-position: center bottom;

        filter: drop-shadow(0 16px 24px rgba(20, 45, 82, 0.10));
    }

    /* =========================================================
   FLOATING MEDICAL ICONS
========================================================= */

    .about-style-two .about-floating-icon {
        position: absolute;
        z-index: 4;

        width: 116px;
        height: 116px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #FFFFFF;
        background: #FFFFFF;

        border: 10px solid #FFFFFF;
        border-radius: 50%;

        box-shadow: 0 10px 32px rgba(20, 45, 82, 0.12);

        animation: aboutFloat 4.5s ease-in-out infinite;
    }

    .about-style-two .about-floating-icon::before {
        content: "";

        position: absolute;
        z-index: -1;
        inset: 7px;

        border-radius: 50%;

        background: linear-gradient(145deg,
                #243E65 0%,
                #142D52 58%,
                #965763 100%);
    }

    .about-style-two .about-floating-icon img {
        width: 55%;
        height: 55%;
        object-fit: contain;
        border-radius: 50%;
        /* filter: brightness(0) invert(1); */
    }

    /* Upper kidney icon */
    .about-style-two .about-kidney-top {
        top: 42px;
        left: 5px;
    }

    /* Lower kidney icon */
    .about-style-two .about-kidney-bottom {
        bottom: 95px;
        left: -20px;

        width: 125px;
        height: 125px;

        animation-delay: 0.8s;
    }

    /* Heart and medical cross */
    .about-style-two .about-medical-icon {
        right: 15px;
        bottom: 58px;

        width: 112px;
        height: 112px;

        animation-delay: 1.4s;
    }

    .about-style-two .about-medical-icon svg {
        width: 53px;
        height: 53px;
    }

    /* Floating icon animation */
    @keyframes aboutFloat {

        0%,
        100% {
            translate: 0 0;
        }

        50% {
            translate: 0 -8px;
        }
    }

    /* =========================================================
   EXPERIENCE BADGE
========================================================= */

    .about-style-two .about-experience-badge {
        position: absolute;
        z-index: 5;

        top: 12%;
        right: -145%;

        width: 185px;
        height: 185px;

        transform: translateY(-50%);

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        padding: 15px;

        text-align: center;

        background: rgba(255, 255, 255, 0.97);
        border: 1px solid rgba(143, 81, 92, 0.08);
        border-radius: 50%;

        box-shadow: 0 12px 36px rgba(20, 45, 82, 0.12);
    }

    .about-style-two .about-experience-badge strong {
        display: block;

        color: #142D52;

        font-size: 59px;
        line-height: 0.95;
        font-weight: 800;
        letter-spacing: -2px;
    }

    .about-style-two .experience-years {
        margin-top: 2px;

        color: #8F515C;

        font-size: 24px;
        line-height: 1.1;
        font-weight: 800;

        text-transform: uppercase;
    }

    .about-style-two .experience-divider {
        width: 100px;
        height: 1px;

        margin: 10px 0 8px;

        background: #D9B4B5;
    }

    .about-style-two .experience-caption {
        color: #8F515C;

        font-size: 13px;
        line-height: 1.45;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    /* =========================================================
   DOCTOR NAMEPLATE
========================================================= */

    .about-style-two .about-doctor-nameplate {
        position: absolute;
        z-index: 6;

        left: 0;
        bottom: 15px;

        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;

        max-width: 340px;

        padding: 20px 29px 20px 35px;

        background: #FFFFFF;

        border: 1px solid rgba(20, 45, 82, 0.04);
        border-radius: 0 50px 50px 0;

        box-shadow: 0 10px 35px rgba(20, 45, 82, 0.12);
    }

    .about-style-two .about-doctor-nameplate strong {
        color: #142D52;

        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
    }

    .about-style-two .about-doctor-nameplate span {
        color: #8F515C;

        font-size: 15px;
        line-height: 1.5;
        font-weight: 700;
    }

    /* =========================================================
   RIGHT SIDE - ABOUT CONTENT
========================================================= */

    .about-style-two .about-doctor-content {
        position: relative;
        padding-left: 25px;

        opacity: 0;
        transform: translateY(22px);

        transition:
            opacity 0.75s ease,
            transform 0.75s ease;
    }

    .about-style-two.about-is-visible .about-doctor-content {
        opacity: 1;
        transform: translateY(0);
    }

    /* About Us pill */
    .about-style-two .about-section-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 230px;
        min-height: 53px;

        padding: 12px 35px;
        margin-bottom: 23px;

        background: #FFFFFF;
        border: 1px solid rgba(143, 81, 92, 0.06);
        border-radius: 50px;

        box-shadow: 0 7px 30px rgba(20, 45, 82, 0.08);
    }

    .about-style-two .about-section-label span {
        color: #8F515C;

        font-size: 18px;
        font-weight: 800;
        letter-spacing: 5px;
        line-height: 1.4;

        text-transform: uppercase;
    }

    /* Main heading */
    .about-style-two .about-section-title {
        margin-bottom: 22px;
    }

    .about-style-two .about-section-title h2 {
        margin: 0;

        color: #142D52;

        font-size: clamp(36px, 3.35vw, 53px);
        line-height: 1.13;
        font-weight: 800;
        letter-spacing: -1.8px;
    }

    .about-style-two .about-section-title h2 span {
        display: block;

        margin-top: 5px;

        color: #8F515C;
    }

    /* Biography paragraph */
    .about-style-two .about-description>p {
        margin: 0 0 29px;

        color: #626B7B;

        font-size: 17px;
        line-height: 1.85;
        font-weight: 400;
    }

    /* =========================================================
   EXPERTISE CHECKLIST
========================================================= */

    .about-style-two .about-expertise-list {
        list-style: none;

        margin: 0;
        padding: 0;
    }

    .about-style-two .about-expertise-list li {
        display: flex;
        align-items: flex-start;
        gap: 17px;

        margin-bottom: 23px;
        padding: 0;

        color: #626B7B;

        font-size: 16px;
        line-height: 1.75;
        font-weight: 400;
    }

    /* Circular check icon */
    .about-style-two .about-check {
        flex: 0 0 34px;

        width: 34px;
        height: 34px;

        margin-top: 2px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: #FFFFFF;

        background: linear-gradient(135deg,
                #243E65,
                #142D52);

        border-radius: 50%;

        box-shadow: 0 5px 12px rgba(20, 45, 82, 0.14);
    }

    .about-style-two .about-check svg {
        width: 19px;
        height: 19px;
    }

    /* =========================================================
   READ MORE BUTTON
========================================================= */

    .about-style-two .about-content-bottom {
        margin-top: 28px;
    }

    .about-style-two .about-read-more {
        position: relative;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 19px;

        min-width: 230px;
        min-height: 58px;

        padding: 15px 28px;

        color: #FFFFFF;

        background: linear-gradient(110deg,
                #142D52 0%,
                #243E65 65%,
                #8F515C 100%);

        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 50px;

        text-decoration: none;

        font-size: 17px;
        font-weight: 700;

        box-shadow: 0 8px 22px rgba(20, 45, 82, 0.16);

        transition:
            background 0.3s ease,
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }

    .about-style-two .about-read-more svg {
        width: 25px;
        height: 25px;

        transition: transform 0.3s ease;
    }

    .about-style-two .about-read-more:hover {
        color: #FFFFFF;

        background: linear-gradient(110deg,
                #8F515C 0%,
                #743E4B 100%);

        transform: translateY(-3px);

        box-shadow: 0 13px 26px rgba(143, 81, 92, 0.22);
    }

    .about-style-two .about-read-more:hover svg {
        transform: translateX(5px);
    }

    .about-style-two .about-read-more:focus-visible {
        outline: 3px solid #B87579;
        outline-offset: 4px;
    }

    /* =========================================================
   TABLET RESPONSIVE
========================================================= */

    @media (max-width: 1199px) {

        .about-style-two {
            padding: 80px 0 95px !important;
        }

        .about-style-two .about-doctor-visual {
            min-height: 540px;
        }

        .about-style-two .about-orbit-outer {
            width: 390px;
            height: 390px;
        }

        .about-style-two .about-orbit-inner {
            width: 305px;
            height: 305px;
        }

        .about-style-two .about-doctor-photo {
            width: 92%;
        }

        .about-style-two .about-floating-icon {
            width: 95px;
            height: 95px;

            border-width: 8px;
        }

        .about-style-two .about-kidney-bottom {
            width: 105px;
            height: 105px;
        }

        .about-style-two .about-experience-badge {
            right: -5px;

            width: 150px;
            height: 150px;
        }

        .about-style-two .about-experience-badge strong {
            font-size: 47px;
        }

        .about-style-two .experience-years {
            font-size: 20px;
        }

        .about-style-two .about-doctor-content {
            padding-left: 12px;
        }

        .about-style-two .about-section-title h2 {
            font-size: 40px;
        }

        .about-style-two .about-description>p {
            font-size: 16px;
            line-height: 1.75;
        }

        .about-style-two .about-expertise-list li {
            font-size: 15px;
            gap: 12px;
        }
    }

    /* =========================================================
   MOBILE RESPONSIVE
========================================================= */

    @media (max-width: 767px) {

        .about-style-two {
            padding: 65px 0 75px !important;
        }

        .about-style-two .about-main-row {
            display: flex;
            flex-direction: column;
        }

        .about-style-two .image-column,
        .about-style-two .content-column {
            width: 100%;
        }

        /* Doctor visual */
        .about-style-two .about-doctor-visual {
            min-height: 430px;
            max-width: 460px;

            margin-bottom: 45px;
        }

        .about-style-two .about-orbit-outer {
            width: min(84vw, 350px);
            height: min(84vw, 350px);

            border-width: 17px;
        }

        .about-style-two .about-orbit-inner {
            width: min(65vw, 270px);
            height: min(65vw, 270px);
        }

        .about-style-two .about-doctor-photo {
            width: 88%;
            max-width: 350px;

            bottom: 28px;
        }

        .about-style-two .about-doctor-photo img {
            max-height: 390px;
        }

        /* Floating icons */
        .about-style-two .about-floating-icon {
            width: 76px;
            height: 76px;

            border-width: 6px;
        }

        .about-style-two .about-floating-icon::before {
            inset: 5px;
        }

        .about-style-two .about-kidney-top {
            top: 20px;
            left: 0;
        }

        .about-style-two .about-kidney-bottom {
            bottom: 80px;
            left: -5px;

            width: 85px;
            height: 85px;
        }

        .about-style-two .about-medical-icon {
            right: 0;
            bottom: 45px;
        }

        .about-style-two .about-medical-icon svg {
            width: 37px;
            height: 37px;
        }

        /* Experience badge */
        .about-style-two .about-experience-badge {
            width: 120px;
            height: 120px;

            top: 43%;
            right: -3px;

            padding: 8px;
        }

        .about-style-two .about-experience-badge strong {
            font-size: 37px;
        }

        .about-style-two .experience-years {
            font-size: 16px;
        }

        .about-style-two .experience-divider {
            width: 68px;
            margin: 5px 0;
        }

        .about-style-two .experience-caption {
            font-size: 9px;
            letter-spacing: 0.4px;
        }

        /* Doctor nameplate */
        .about-style-two .about-doctor-nameplate {
            bottom: 35px;
            left: 0;

            max-width: calc(100% - 35px);

            padding: 14px 22px 14px 24px;
        }

        .about-style-two .about-doctor-nameplate strong {
            font-size: 18px;
        }

        .about-style-two .about-doctor-nameplate span {
            font-size: 12px;
        }

        /* Content */
        .about-style-two .about-doctor-content {
            padding: 0 4px;
        }

        .about-style-two .about-section-label {
            min-width: 175px;
            min-height: 44px;

            padding: 10px 25px;
            margin-bottom: 18px;
        }

        .about-style-two .about-section-label span {
            font-size: 14px;
            letter-spacing: 4px;
        }

        .about-style-two .about-section-title h2 {
            font-size: clamp(31px, 8vw, 40px);
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .about-style-two .about-description>p {
            margin-bottom: 24px;

            font-size: 15px;
            line-height: 1.8;
        }

        /* Checklist */
        .about-style-two .about-expertise-list li {
            gap: 12px;
            margin-bottom: 19px;

            font-size: 14px;
            line-height: 1.7;
        }

        .about-style-two .about-check {
            flex-basis: 29px;

            width: 29px;
            height: 29px;
        }

        .about-style-two .about-check svg {
            width: 16px;
            height: 16px;
        }

        /* Button */
        .about-style-two .about-content-bottom {
            margin-top: 25px;
        }

        .about-style-two .about-read-more {
            min-width: 195px;
            min-height: 52px;

            padding: 13px 24px;

            font-size: 15px;
        }

        /* Decorative crosses */
        .about-style-two .about-plus-one {
            left: auto;
            right: 5%;

            width: 35px;
            height: 35px;
        }

        .about-style-two .about-plus-two,
        .about-style-two .about-plus-five {
            display: none;
        }

        .about-style-two .about-plus-four {
            width: 35px;
            height: 35px;
        }
    }

    /* =========================================================
   SMALL MOBILE DEVICES
========================================================= */

    @media (max-width: 380px) {

        .about-style-two .about-doctor-visual {
            min-height: 365px;
        }

        .about-style-two .about-orbit-outer {
            width: 285px;
            height: 285px;
        }

        .about-style-two .about-orbit-inner {
            width: 230px;
            height: 230px;
        }

        .about-style-two .about-floating-icon {
            width: 65px;
            height: 65px;

            border-width: 5px;
        }

        .about-style-two .about-experience-badge {
            width: 103px;
            height: 103px;
        }

        .about-style-two .about-experience-badge strong {
            font-size: 31px;
        }

        .about-style-two .experience-years {
            font-size: 14px;
        }

        .about-style-two .experience-caption {
            font-size: 8px;
        }

        .about-style-two .about-doctor-nameplate {
            bottom: 25px;

            padding: 12px 16px 12px 19px;
        }

        .about-style-two .about-doctor-nameplate strong {
            font-size: 16px;
        }

        .about-style-two .about-doctor-nameplate span {
            font-size: 11px;
        }
    }

    /* =========================================================
   ACCESSIBILITY: REDUCED MOTION
========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .about-style-two *,
        .about-style-two *::before,
        .about-style-two *::after {
            animation: none !important;
            transition: none !important;
        }

        .about-style-two .about-doctor-visual,
        .about-style-two .about-doctor-content {
            opacity: 1;
            transform: none;
        }
    }
</style>

<!-- About Section Start -->
<section class="about-style-two pt_120 pb_120" id="about-doctor">
    <div class="about-medical-pattern about-pattern-top"></div>
    <div class="about-medical-pattern about-pattern-bottom"></div>

    <span class="about-plus about-plus-one"></span>
    <span class="about-plus about-plus-two"></span>
    <span class="about-plus about-plus-three"></span>
    <span class="about-plus about-plus-four"></span>
    <span class="about-plus about-plus-five"></span>

    <div class="auto-container">
        <div class="row clearfix about-main-row">

            <!-- Left: Doctor Image -->
            <div class="col-lg-5 col-md-12 col-sm-12 image-column">
                <div class="about-doctor-visual">

                    <div class="about-orbit about-orbit-outer"></div>
                    <div class="about-orbit about-orbit-inner"></div>

                    <!-- Doctor Image: Existing Image -->
                    <figure class="about-doctor-photo">
                        <img
                            src="assets/images/updated/doctorthumb.png"
                            alt="Dr. Ahmed Kamaal - Urologist and Nephro Specialist"
                            loading="lazy">
                    </figure>

                    <!-- Kidney Icon Top -->
                    <div class="about-floating-icon about-kidney-top">
                        <img
                            src="assets/images/updated/kidney.png"
                            alt="Kidney care">
                    </div>

                    <!-- Medical Experience Badge -->
                    <div class="about-experience-badge">
                        <strong>18+</strong>
                        <span class="experience-years">Years</span>
                        <span class="experience-divider"></span>
                        <span class="experience-caption">
                            Of Medical<br>Experience
                        </span>
                    </div>

                    <!-- Kidney Icon Bottom -->
                    <div class="about-floating-icon about-kidney-bottom">
                        <img
                            src="assets/images/updated/kidney.png"
                            alt="Urology care">
                    </div>

                    <!-- Medical Cross Icon -->
                    <div class="about-floating-icon about-medical-icon">
                        <svg viewBox="0 0 64 64" aria-hidden="true">
                            <path d="M32 54S9 41 9 24C9 10 26 7 32 20C38 7 55 10 55 24C55 41 32 54 32 54Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linejoin="round" />
                            <path d="M29 25h6v7h7v6h-7v7h-6v-7h-7v-6h7z"
                                fill="currentColor" />
                        </svg>
                    </div>

                    <!-- Doctor Nameplate -->
                    <div class="about-doctor-nameplate">
                        <strong>Dr. Ahmed Kamaal</strong>
                        <span>Urologist &amp; Nephro Specialist</span>
                    </div>

                </div>
            </div>

            <!-- Right: About Content -->
            <div class="col-lg-7 col-md-12 col-sm-12 content-column">
                <div class="about-doctor-content">

                    <div class="about-section-label">
                        <span>About Us</span>
                    </div>

                    <div class="about-section-title">
                        <h2>
                            Dedicated Urologist,
                            <span>Trusted Care</span>
                        </h2>
                    </div>

                    <div class="about-description">
                        <p>
                            Dr. Ahmed Kamaal is Director of Urology and Kidney
                            Transplant at ShardaCare Health City, Greater Noida.
                            Trained at Apollo and Medanta, he combines advanced
                            endoscopic, laparoscopic and transplant expertise
                            with compassionate, personalised care for every
                            patient and their loved ones.
                        </p>

                        <ul class="about-expertise-list">
                            <li>
                                <span class="about-check" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span>
                                    Performed over 300 independent kidney
                                    transplant surgeries, including highly
                                    complex dual, repeat and ABO-incompatible
                                    cases.
                                </span>
                            </li>

                            <li>
                                <span class="about-check" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span>
                                    Skilled in minimally invasive stone and
                                    prostate surgery, including URS, RIRS,
                                    PCNL, TURP and TURBT.
                                </span>
                            </li>

                            <li>
                                <span class="about-check" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span>
                                    Completed more than 200 laparoscopic donor
                                    nephrectomies, with exposure to robotic
                                    prostatectomy and reconstructive urology.
                                </span>
                            </li>
                        </ul>
                    </div>

                    <div class="about-content-bottom">
                        <a href="about.php" class="about-read-more">
                            <span>Read More</span>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 12h15M13 5l7 7-7 7"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- About Section End -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const aboutSection = document.querySelector("#about-doctor");

        if (!aboutSection) return;

        // Reveal the section when it enters the viewport
        if ("IntersectionObserver" in window) {
            const observer = new IntersectionObserver(
                function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("about-is-visible");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12
                }
            );

            observer.observe(aboutSection);
        } else {
            aboutSection.classList.add("about-is-visible");
        }
    });
</script>