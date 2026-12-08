document.addEventListener("DOMContentLoaded", function () {

    fetch("testimonials-api.php")
        .then(function (response) {
            if (!response.ok) {
                throw new Error("API request failed");
            }

            return response.json();
        })
        .then(function (data) {

            if (!data.success) {
                return;
            }

            var testimonials = data.testimonials || [];

            /*
             * =====================================================
             * HOMEPAGE TESTIMONIAL SLIDER
             * =====================================================
             */

            var sliderContainer = document.getElementById("testimonial-list");

            if (sliderContainer) {

                if (testimonials.length === 0) {

                    sliderContainer.innerHTML = `
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="testimonial-item-body">
                                    <div class="testimonial-item-content">
                                        <p>No testimonials available yet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                } else {

                    var sliderHtml = "";

                    testimonials.forEach(function (testimonial) {

                        var rating = Math.max(
                            1,
                            Math.min(5, Number(testimonial.rating) || 5)
                        );

                        var stars = "";

                        for (var i = 0; i < rating; i++) {
                            stars += '<i class="fa fa-solid fa-star"></i>';
                        }

                        var image =
                            testimonial.profile_image ||
                            "images/author-1.jpg";

                        sliderHtml += `
                            <div class="swiper-slide">

                                <div class="testimonial-item">

                                    <div class="testimonial-item-rating">
                                        ${stars}
                                    </div>

                                    <div class="testimonial-item-body">

                                        <div class="testimonial-item-content">
                                            <p>
                                                ${escapeHtml(testimonial.content)}
                                            </p>
                                        </div>

                                        <div class="testimonial-item-author">


                                            <div class="testimonial-item-author-content">

                                                <h2>
                                                    ${escapeHtml(testimonial.name)}
                                                </h2>

                                                <p>
                                                    ${escapeHtml(testimonial.designation)}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        `;
                    });

                    sliderContainer.innerHTML = sliderHtml;
                }

                /*
                 * Initialize Swiper AFTER testimonials
                 * have been inserted into the DOM.
                 */

                if (
                    typeof Swiper !== "undefined" &&
                    document.querySelector(".testimonial-slider .swiper")
                ) {

                    new Swiper(".testimonial-slider .swiper", {

                        slidesPerView: 1,

                        spaceBetween: 30,

                        navigation: {
                            nextEl: ".testimonial-button-next",
                            prevEl: ".testimonial-button-prev"
                        },

                        autoplay: {
                            delay: 5000,
                            disableOnInteraction: false
                        },

                        loop: testimonials.length > 1

                    });

                }
            }


            /*
             * =====================================================
             * TESTIMONIALS PAGE GRID
             * =====================================================
             */

            var gridContainer =
                document.getElementById("testimonials-cards-row");

            if (gridContainer) {

                if (testimonials.length === 0) {

                    gridContainer.innerHTML = `
                        <div class="col-12">

                            <div style="
                                text-align:center;
                                padding:40px 20px;
                            ">

                                <p style="font-size:16px;">
                                    No testimonials have been added yet.
                                </p>

                            </div>

                        </div>
                    `;

                    return;
                }

                var gridHtml = "";

                testimonials.forEach(function (testimonial, index) {

                    var rating = Math.max(
                        1,
                        Math.min(5, Number(testimonial.rating) || 5)
                    );

                    var stars = "";

                    for (var i = 0; i < rating; i++) {
                        stars += '<i class="fa fa-solid fa-star"></i>';
                    }

                    var image =
                        testimonial.profile_image ||
                        "images/author-1.jpg";

                    var delay =
                        index === 0
                            ? ""
                            : ` data-wow-delay="${Math.min(
                                index * 0.2,
                                1.2
                            )}s"`;

                    gridHtml += `

                        <div class="col-xl-4 col-md-6">

                            <div
                                class="testimonial-item wow fadeInUp"
                                ${delay}
                            >

                                <div class="testimonial-item-rating">
                                    ${stars}
                                </div>

                                <div class="testimonial-item-body">

                                    <div class="testimonial-item-content">
                                        <p>
                                            ${escapeHtml(testimonial.content)}
                                        </p>
                                    </div>

                                    <div class="testimonial-item-author">

                                        <div class="testimonial-item-author-content">

                                            <h2>
                                                ${escapeHtml(testimonial.name)}
                                            </h2>

                                            <p>
                                                ${escapeHtml(testimonial.designation)}
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    `;
                });

                gridContainer.innerHTML = gridHtml;
            }

        })
        .catch(function (error) {

            console.error(
                "Testimonials loading error:",
                error
            );

        });


    /*
     * =====================================================
     * SECURITY HELPERS
     * =====================================================
     */

    function escapeHtml(value) {

        var div = document.createElement("div");

        div.textContent = value || "";

        return div.innerHTML;
    }


    function escapeAttribute(value) {

        return escapeHtml(value)
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

});