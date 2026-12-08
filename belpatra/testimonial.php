

<?php
include 'include/connect.php'; // Your DB connection

$query = mysqli_query($con, "SELECT name, comment FROM testimonial WHERE status=1 ORDER BY id DESC");
?>


<section class="testimonial-section section-padding">

    <div class="container">

        <div class="wpo-section-title">
            <!-- <span>Testimonials</span> -->
            <h3>What Our Couples Say</h3>
        </div>

        <div class="swiper testimonialSlider">

            <div class="swiper-wrapper">

    <?php while($row = mysqli_fetch_assoc($query)) { ?>

    <div class="swiper-slide">

        <div class="testimonial-card">

            <div class="quote-icon">
                <i class="fas fa-quote-right"></i>
            </div>

            <div class="rating">
                ★★★★★
            </div>

            <p>
                <?= htmlspecialchars($row['comment']); ?>
            </p>

            <div class="client-info">
                <div>
                    <h4><?= htmlspecialchars($row['name']); ?></h4>
                   
                </div>
            </div>

        </div>

    </div>

    <?php } ?>

</div>


            <div class="swiper-pagination"></div>

        </div>

    </div>

</section>

<script src="assets/js/swiper-bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const testimonialSlider = new Swiper(".testimonialSlider", {
        slidesPerView: 3,
        spaceBetween: 30,
        loop: true,
        speed: 800,

        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },

        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            0: {
                slidesPerView: 1,
                spaceBetween: 20
            },
            768: {
                slidesPerView: 1,
                spaceBetween: 25
            },
            1200: {
                slidesPerView: 3,
                spaceBetween: 30
            }
        }
    });

});
</script>

<script>
    var testimonial = new Swiper(".testimonialSlider", {

    slidesPerView:3,

    spaceBetween:30,

    loop:true,

    autoplay:{
        delay:3500,
        disableOnInteraction:false,
    },

    speed:1200,

    pagination:{
        el:".swiper-pagination",
        clickable:true,
    },

    breakpoints:{

        0:{
            slidesPerView:1,
        },

        768:{
            slidesPerView:2,
        },

        1200:{
            slidesPerView:3,
        }

    }

});
</script>


