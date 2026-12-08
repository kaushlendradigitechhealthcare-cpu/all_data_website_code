<style>
     .faq-section{
    background:linear-gradient(135deg,#fffaf7,#fdf3eb,#fff);
    padding:18px 0;
}

.faq-wrapper{
    max-width:900px;
    margin:auto;
}

.faq-item{
    background:#fff;
    border-radius:18px;
    margin-bottom:20px;
    box-shadow:0 12px 35px rgba(0,0,0,.08);
    overflow:hidden;
    transition:.3s;
}

.faq-item:hover{
    transform:translateY(-5px);
}

.faq-question{
    width:100%;
    border:none;
    background:transparent;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 30px;
    font-size:20px;
    font-weight:600;
    text-align:left;
    appearance:none;
    outline:none;
}

.faq-question span:first-child{
    flex:1;
    padding-right:15px;
}

.faq-icon{
    width:40px;
    height:40px;
    background:#6e6f1b;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    transition:.3s;
}

.faq-answer{
    max-height:0;
    overflow:hidden;
    transition:max-height .4s ease;
}

.faq-answer p{
    padding:0 30px 25px;
    color:#666;
    line-height:1.8;
}

.faq-item.active .faq-icon{
    background:#c48d67;
}

@media(max-width:767px){

.faq-question{
    font-size:16px;
    padding:18px;
}

.faq-answer p{
    padding:0 18px 18px;
}

.faq-icon{
    width:34px;
    height:34px;
    font-size:18px;
}

}
/* Remove unwanted space between sections */

.latest-news-section,
.blog-section,
.wpo-blog-section {
    margin-top: 0 !important;
    padding-top: 6px !important;
}

section{
    margin-bottom: 0;
}

.container{
    margin-top: 0;
}

/* Remove bottom spacing from previous section */
.faq-section{
    margin-bottom: 0 !important;
    padding-bottom: 60px !important;
}

/* If using Owl Carousel */
.owl-carousel,
.owl-stage-outer,
.owl-stage{
    height:auto !important;
}

/* If using Bootstrap rows */
.row{
    margin-bottom:0;
}
</style>

<!--=========================
    FAQ Section Start
==========================-->
<section class="faq-section">
    <div class="container">

        <div class="wpo-section-title">
            <h3>Everything You Need To Know</h3>
        </div>

        <div class="faq-wrapper">

            <div class="faq-item active">
                <button class="faq-question" type="button">
                    <span>Do you plan destination weddings across India?</span>
                    <span class="faq-icon">−</span>
                </button>

                <div class="faq-answer">
                    <p>Yes. We specialize in destination weddings across India including Nainital, Jim Corbett, Jaipur, Udaipur, Goa, Rishikesh and many other beautiful locations.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>Can you customize wedding packages?</span>
                    <span class="faq-icon">+</span>
                </button>

                <div class="faq-answer">
                    <p>Absolutely. Every wedding is unique, so we tailor every package according to your budget, guest count, venue and personal preferences.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>Do you provide decoration and entertainment?</span>
                    <span class="faq-icon">+</span>
                </button>

                <div class="faq-answer">
                    <p>Yes. From floral décor, stage setup and lighting to live bands, DJs, celebrity artists and cultural performances—we manage everything.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>How early should we book our wedding?</span>
                    <span class="faq-icon">+</span>
                </button>

                <div class="faq-answer">
                    <p>We recommend booking at least 6–12 months in advance to secure your preferred venue, vendors and wedding dates.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question" type="button">
                    <span>How can we get a quotation?</span>
                    <span class="faq-icon">+</span>
                </button>

                <div class="faq-answer">
                    <p>You can simply contact us through our website or WhatsApp. Our wedding experts will discuss your requirements and provide a personalized quotation.</p>
                </div>
            </div>

        </div>

    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {

    const items = document.querySelectorAll(".faq-item");

    // Open the first item
    items.forEach(item => {
        const answer = item.querySelector(".faq-answer");

        if(item.classList.contains("active")){
            answer.style.maxHeight = answer.scrollHeight + "px";
            item.querySelector(".faq-icon").textContent = "−";
        }else{
            answer.style.maxHeight = "0";
            item.querySelector(".faq-icon").textContent = "+";
        }
    });

    document.querySelectorAll(".faq-question").forEach(button => {

        button.addEventListener("click", function(){

            const item = this.closest(".faq-item");
            const answer = item.querySelector(".faq-answer");
            const icon = this.querySelector(".faq-icon");

            items.forEach(faq => {

                if(faq !== item){

                    faq.classList.remove("active");

                    faq.querySelector(".faq-answer").style.maxHeight = "0";

                    faq.querySelector(".faq-icon").textContent = "+";

                }

            });

            if(item.classList.contains("active")){

                item.classList.remove("active");
                answer.style.maxHeight = "0";
                icon.textContent = "+";

            }else{

                item.classList.add("active");
                answer.style.maxHeight = answer.scrollHeight + "px";
                icon.textContent = "−";

            }

        });

    });

});
</script>