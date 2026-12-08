 <section class="kidney-faq">
   <div class="container">
     <div class="row">
       <div class="col-lg-12 wow animated fadeInDown">
         <div class="pq-section-title-style-1 text-center">
           <span class="pq-section-sub-title">FAQ</span>
           <h5 class="pq-section-title">Frequently asked questions</h5>
         </div>
       </div>
     </div>

     <div class="row kidney-faq-row align-items-center">

       <!-- Left: Image -->
       <div class="col-lg-5 wow animated fadeInLeft">
         <div class="kidney-faq-image">
           <img decoding="async" src="/prajit/images/about-img.png" alt="Dr. Prajit Mazumdar - Nephrologist">
           <div class="kidney-faq-badge">
             <strong>12+</strong>
             <span>Years of Experience</span>
           </div>
         </div>
       </div>

       <!-- Right: Questions & Answers -->
       <div class="col-lg-7 wow animated fadeInRight">
         <div class="kidney-faq-list">

           <details class="kidney-faq-item" name="kidney-faq" open>
             <summary class="kidney-faq-question">
               <span class="kidney-faq-num">01</span>
               <span class="kidney-faq-text">When should I consult a nephrologist?</span>
               <span class="kidney-faq-icon" aria-hidden="true"></span>
             </summary>
             <div class="kidney-faq-answer">
               <p>You should see a nephrologist if you have swelling of the feet or face, foamy or bloody
                 urine, reduced urine output, high blood pressure that is hard to control, a rising creatinine
                 level, repeated kidney stones or urine infections, or diabetes with protein in the urine.
                 Early consultation helps protect your kidneys.</p>
             </div>
           </details>

           <details class="kidney-faq-item" name="kidney-faq">
             <summary class="kidney-faq-question">
               <span class="kidney-faq-num">02</span>
               <span class="kidney-faq-text">What are the early signs of kidney disease?</span>
               <span class="kidney-faq-icon" aria-hidden="true"></span>
             </summary>
             <div class="kidney-faq-answer">
               <p>Early kidney disease often has no symptoms. When signs appear, they may include
                 puffiness around the eyes, swollen feet, foamy urine, tiredness, poor appetite, itching,
                 nausea and high blood pressure. Regular blood and urine tests are the best way to detect
                 problems early, especially if you have diabetes or hypertension.</p>
             </div>
           </details>

           <details class="kidney-faq-item" name="kidney-faq">
             <summary class="kidney-faq-question">
               <span class="kidney-faq-num">03</span>
               <span class="kidney-faq-text">Which tests are used to check kidney health?</span>
               <span class="kidney-faq-icon" aria-hidden="true"></span>
             </summary>
             <div class="kidney-faq-answer">
               <p>Kidney health is usually checked with a serum creatinine and eGFR blood test, a urine
                 routine and urine albumin or protein test, and blood pressure measurement. Depending
                 on your condition, Dr. Mazumdar may also advise an ultrasound of the kidneys, a urine culture or, in selected cases, a kidney biopsy.</p>
             </div>
           </details>

           <details class="kidney-faq-item" name="kidney-faq">
             <summary class="kidney-faq-question">
               <span class="kidney-faq-num">04</span>
               <span class="kidney-faq-text"> Can kidney disease be treated or reversed?</span>
               <span class="kidney-faq-icon" aria-hidden="true"></span>
             </summary>
             <div class="kidney-faq-answer">
               <p>Some kidney problems, such as infections, stones and sudden kidney injury, can recover
                 fully with timely treatment. Chronic kidney disease usually cannot be reversed, but with
                 blood pressure and sugar control, the right medicines and a kidney-friendly diet, its
                 progression can often be slowed significantly.</p>
             </div>
           </details>

           <details class="kidney-faq-item" name="kidney-faq">
             <summary class="kidney-faq-question">
               <span class="kidney-faq-num">05</span>
               <span class="kidney-faq-text"> How can I book an appointment with Dr. Prajit Mazumdar?</span>
               <span class="kidney-faq-icon" aria-hidden="true"></span>
             </summary>
             <div class="kidney-faq-answer">
               <p>You can book a consultation by calling +91 96749 77123 or +91 96503 70048, or through the
                 contact page on this website. Dr. Mazumdar consults at Yashoda Medicity, Indirapuram,
                 Ghaziabad and at Kidney Care Clinic, Krishna Nagar, New Delhi.</p>
             </div>
           </details>

         </div>
       </div>

     </div>
   </div>
 </section>
 <style>
   /* =========================================================
   Kidney Care – FAQ Section (premium, mobile responsive)
   Load after your theme stylesheet.
   ========================================================= */

   .kidney-faq {
     --kf-ink: #0f445f;
     --kf-muted: #5b6b7f;
     --kf-primary: #0f445f;
     --kf-primary-2: #0f445f;

     position: relative;
     overflow: hidden;
     padding: 100px 0 110px;
     background:
       radial-gradient(800px 400px at 100% 0%, rgba(19, 163, 160, 0.10), transparent 60%),
       radial-gradient(700px 400px at 0% 100%, rgba(47, 111, 237, 0.08), transparent 60%),
       #ffffff;
   }

   /* ---------- Heading (same look as the journey section) ---------- */
   .kidney-faq .pq-section-title-style-1 {
     margin-bottom: 60px;
   }

   .kidney-faq .pq-section-sub-title {
     display: inline-flex;
     align-items: center;
     gap: 8px;
     padding: 8px 18px;
     margin-bottom: 18px;
     font-size: 13px;
     font-weight: 600;
     letter-spacing: 0.14em;
     text-transform: uppercase;
     color: #a66071;
     background: rgba(14, 124, 134, 0.08);
     border: 1px solid rgba(14, 124, 134, 0.18);
     border-radius: 999px;
   }

   .kidney-faq .pq-section-sub-title::before {
     content: "";
     width: 7px;
     height: 7px;
     border-radius: 50%;
     background: linear-gradient(135deg, #ad606d, #a66071);
     box-shadow: 0 0 0 4px rgba(19, 163, 160, 0.18);
   }

   .kidney-faq .pq-section-title {
     margin: 0 auto;
     max-width: 720px;
     /* font-size: clamp(28px, 4vw, 44px); */
     line-height: 1.2;
     font-weight: 700;
     letter-spacing: -0.02em;
     color: var(--kf-ink);
     font-size: 33px;
   }

   /* ---------- Image side ---------- */
   .kidney-faq-image {
     position: relative;
     padding: 18px;
     border-radius: 32px;
     background: linear-gradient(145deg, #e8f6f6, #f4f9ff);
     box-shadow: 0 30px 60px -20px rgba(14, 124, 134, 0.3);
   }

   /* offset gradient frame */
   /* .kidney-faq-image::before {
  content: "";
  position: absolute;
  top: -14px;
  left: -14px;
  width: 55%;
  height: 55%;
  border-radius: 32px;
  border: 2px solid rgba(14, 124, 134, 0.25);
  z-index: 0;
} */

   .kidney-faq-image img {
     position: relative;
     z-index: 1;
     display: block;
     width: 100%;
     height: auto;
     max-height: 560px;
     object-fit: cover;
     border-radius: 22px;
   }

   .kidney-faq-badge {
     position: absolute;
     z-index: 2;
     right: -14px;
     bottom: 36px;
     display: flex;
     flex-direction: column;
     align-items: flex-start;
     padding: 14px 20px;
     color: #fff;
     background: linear-gradient(135deg, var(--kf-primary), var(--kf-primary-2));
     border-radius: 18px;
     box-shadow: 0 18px 34px -10px rgba(14, 124, 134, 0.6);
   }

   .kidney-faq-badge strong {
     font-size: 30px;
     line-height: 1;
     font-weight: 700;
   }

   .kidney-faq-badge span {
     margin-top: 4px;
     font-size: 13px;
     font-weight: 500;
     opacity: 0.92;
   }

   /* ---------- Q&A side ---------- */
   .kidney-faq-list {
     display: flex;
     flex-direction: column;
     gap: 16px;
     padding-left: 24px;
   }

   .kidney-faq-item {
     position: relative;
     background: #fff;
     border: 1px solid rgba(14, 124, 134, 0.14);
     border-radius: 20px;
     box-shadow: 0 1px 2px rgba(11, 37, 64, 0.04), 0 10px 24px -10px rgba(11, 37, 64, 0.1);
     transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
     overflow: hidden;
   }

   .kidney-faq-item:hover {
     transform: translateY(-2px);
     border-color: rgba(14, 124, 134, 0.35);
   }

   .kidney-faq-item[open] {
     border-color: rgba(14, 124, 134, 0.4);
     box-shadow: 0 2px 4px rgba(11, 37, 64, 0.05), 0 22px 44px -14px rgba(14, 124, 134, 0.3);
   }

   /* active accent bar */
   .kidney-faq-item::before {
     content: "";
     position: absolute;
     left: 0;
     top: 0;
     bottom: 0;
     width: 4px;
     background: linear-gradient(180deg, var(--kf-primary), var(--kf-primary-2));
     opacity: 0;
     transition: opacity 0.3s ease;
   }

   .kidney-faq-item[open]::before {
     opacity: 1;
   }

   .kidney-faq-question {
     display: flex;
     align-items: center;
     gap: 16px;
     padding: 20px 22px;
     cursor: pointer;
     list-style: none;
     -webkit-tap-highlight-color: transparent;
   }

   .kidney-faq-question::-webkit-details-marker {
     display: none;
   }

   .kidney-faq-question::marker {
     content: "";
   }

   .kidney-faq-question:focus-visible {
     outline: 2px solid var(--kf-primary);
     outline-offset: -2px;
     border-radius: 20px;
   }

   .kidney-faq-num {
     flex: 0 0 auto;
     display: inline-flex;
     align-items: center;
     justify-content: center;
     width: 42px;
     height: 42px;
     font-size: 14px;
     font-weight: 700;
     letter-spacing: 0.04em;
     color: var(--kf-primary);
     background: rgba(14, 124, 134, 0.09);
     border-radius: 12px;
     transition: background 0.3s ease, color 0.3s ease;
   }

   .kidney-faq-item[open] .kidney-faq-num {
     color: #fff;
     background: linear-gradient(135deg, var(--kf-primary), var(--kf-primary-2));
   }

   .kidney-faq-text {
     flex: 1;
     min-width: 0;
     font-size: 18px;
     line-height: 1.4;
     font-weight: 600;
     color: var(--kf-ink);
     transition: color 0.3s ease;
   }

   .kidney-faq-item[open] .kidney-faq-text {
     color: var(--kf-primary);
   }

   /* plus / minus icon */
   .kidney-faq-icon {
     position: relative;
     flex: 0 0 auto;
     width: 32px;
     height: 32px;
     border-radius: 50%;
     background: rgba(14, 124, 134, 0.08);
     transition: background 0.3s ease, transform 0.3s ease;
   }

   .kidney-faq-icon::before,
   .kidney-faq-icon::after {
     content: "";
     position: absolute;
     top: 50%;
     left: 50%;
     width: 12px;
     height: 2px;
     background: var(--kf-primary);
     border-radius: 2px;
     transform: translate(-50%, -50%);
     transition: transform 0.3s ease, background 0.3s ease;
   }

   .kidney-faq-icon::after {
     transform: translate(-50%, -50%) rotate(90deg);
   }

   .kidney-faq-item[open] .kidney-faq-icon {
     background: linear-gradient(135deg, var(--kf-primary), var(--kf-primary-2));
   }

   .kidney-faq-item[open] .kidney-faq-icon::before,
   .kidney-faq-item[open] .kidney-faq-icon::after {
     background: #fff;
   }

   .kidney-faq-item[open] .kidney-faq-icon::after {
     transform: translate(-50%, -50%) rotate(0deg);
   }

   .kidney-faq-answer {
     padding: 0 22px 22px 80px;
     /* aligns with question text */
   }

   .kidney-faq-answer p {
     margin: 0;
     font-size: 15.5px;
     line-height: 1.75;
     color: var(--kf-muted);
   }

   @media (prefers-reduced-motion: no-preference) {
     .kidney-faq-item[open] .kidney-faq-answer {
       animation: kfReveal 0.35s ease both;
     }
   }

   @keyframes kfReveal {
     from {
       opacity: 0;
       transform: translateY(-6px);
     }

     to {
       opacity: 1;
       transform: translateY(0);
     }
   }

   /* =========================================================
   Responsive
   ========================================================= */

   @media (max-width: 1199.98px) {
     .kidney-faq-list {
       padding-left: 12px;
     }

     .kidney-faq-text {
       font-size: 17px;
     }
   }

   /* Tablet: image on top, Q&A below */
   @media (max-width: 991.98px) {
     .kidney-faq {
       padding: 80px 0 90px;
     }

     .kidney-faq .pq-section-title-style-1 {
       margin-bottom: 44px;
     }

     .kidney-faq-image {
       max-width: 480px;
       margin: 0 auto 48px;
     }

     .kidney-faq-image img {
       max-height: 440px;
     }

     .kidney-faq-list {
       padding-left: 0;
     }
   }

   /* Phones */
   @media (max-width: 575.98px) {
     .kidney-faq {
       padding: 64px 0 72px;
     }

     .kidney-faq .container {
       padding-left: 18px;
       padding-right: 18px;
     }

     .kidney-faq .pq-section-title-style-1 {
       margin-bottom: 32px;
     }

     .kidney-faq .pq-section-sub-title {
       font-size: 12px;
       padding: 7px 14px;
     }

     .kidney-faq-image {
       padding: 12px;
       border-radius: 24px;
       margin-bottom: 40px;
     }

     .kidney-faq-image::before {
       top: -10px;
       left: -10px;
       border-radius: 24px;
     }

     .kidney-faq-image img {
       border-radius: 16px;
       max-height: 360px;
     }

     .kidney-faq-badge {
       right: 10px;
       bottom: 22px;
       padding: 10px 14px;
       border-radius: 14px;
     }

     .kidney-faq-badge strong {
       font-size: 22px;
     }

     .kidney-faq-badge span {
       font-size: 11px;
     }

     .kidney-faq-list {
       gap: 12px;
     }

     .kidney-faq-item {
       border-radius: 16px;
     }

     .kidney-faq-question {
       gap: 12px;
       padding: 16px 14px;
     }

     .kidney-faq-num {
       width: 34px;
       height: 34px;
       font-size: 12px;
       border-radius: 10px;
     }

     .kidney-faq-text {
       font-size: 15.5px;
     }

     .kidney-faq-icon {
       width: 28px;
       height: 28px;
     }

     .kidney-faq-answer {
       padding: 0 16px 18px 16px;
     }

     .kidney-faq-answer p {
       font-size: 14.5px;
       line-height: 1.7;
     }
   }
 </style>