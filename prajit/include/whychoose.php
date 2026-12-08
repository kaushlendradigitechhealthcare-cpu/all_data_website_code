<section class="kidney-why">
   <div class="container">
      <div class="row kidney-why-row align-items-center">

         <!-- Left: Content -->
         <div class="col-lg-6 col-xl-6 wow animated fadeInLeft">
            <div class="kidney-why-content">
               <span class="kidney-why-eyebrow">Why Choose Us</span>
               <h2 class="kidney-why-title">Trusted Kidney Care You Deserve</h2>
               <p class="kidney-why-lead">
                  Dr. Prajit Mazumdar combines gold-medal nephrology expertise
                  with compassionate, evidence-based care, guiding every patient safely from diagnosis to
                  complete recovery.
               </p>

               <div class="kidney-why-points">

                  <!-- Key Point 1 -->
                  <div class="kidney-why-point">
                     <div class="kidney-why-icon">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                           <circle cx="24" cy="24" r="17" />
                           <circle cx="24" cy="24" r="7" />
                           <path d="M12 12l7 7M36 12l-7 7M12 36l7-7M36 36l-7-7" />
                        </svg>
                     </div>
                     <div class="kidney-why-text">
                        <h3 class="kidney-why-point-title"> Gold Medalist Nephrologist</h3>
                        <p>MBBS, MD, DM Nephrology trained specialist delivering
                           accurate diagnosis and effective treatment for kidney conditions.</p>
                     </div>
                  </div>

                  <!-- Key Point 2 -->
                  <div class="kidney-why-point">
                     <div class="kidney-why-icon is-dark">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                           <path d="M24 6l8 14H16L24 6z" />
                           <path d="M24 42l-8-14h16L24 42z" />
                           <path d="M6 15h36L33 28M6 33h36L33 20" opacity="0" />
                           <path d="M10 15h28M10 33h28" />
                        </svg>
                     </div>
                     <div class="kidney-why-text">
                        <h3 class="kidney-why-point-title">Personalised Patient-Centred Care</h3>
                        <p> Every treatment plan is tailored to your health and
                           lifestyle, with clear, honest explanations throughout.</p>
                     </div>
                  </div>

               </div>
            </div>
         </div>

         <!-- Right: Image -->
         <div class="col-lg-6 col-xl-6 wow animated fadeInRight">
            <div class="kidney-why-image">
               <img decoding="async" src="/prajit/images/about-img.png" alt="Dr. Prajit Mazumdar providing expert kidney care">
            </div>
         </div>

      </div>
   </div>
</section>
<style>
   /* =========================================================
   Kidney Care – "Why Choose Us" section (mobile responsive)
   Load after your theme stylesheet.
   ========================================================= */
   @import url("https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Marcellus&display=swap");

   .kidney-why {
      --kw-ink: #0b3b3f;
      --kw-primary: #0e5a5f;
      --kw-primary-2: #13a3a0;
      --kw-muted: #6b6f80;
      --kw-line: rgba(11, 59, 63, 0.12);

      position: relative;
      overflow: hidden;
      padding: 100px 0;
      background: #fdf8f8;
      font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
   }

   .kidney-why-row {
      row-gap: 48px;
   }

   /* ---------- Content ---------- */
   .kidney-why-content {
      padding-right: 40px;
   }

   .kidney-why-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 18px;
      font-size: 16px;
      font-weight: 500;
      color: var(--kw-primary);
   }

   .kidney-why-eyebrow::before {
      content: "";
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--kw-primary);
   }

   .kidney-why-title {
      margin: 0 0 22px;
      font-family: 'Kumbh Sans', sans-serif;
      ;
      /* font-size: clamp(34px, 4.6vw, 58px); */
      line-height: 1.12;
      font-weight: 600;
      letter-spacing: -0.01em;
      color: #0f445f;
      font-size: 30px;
   }

   .kidney-why-lead {
      margin: 0 0 40px;
      max-width: 560px;
      font-size: 17px;
      line-height: 1.75;
      color: var(--kw-muted);
   }

   /* ---------- Key points ---------- */
   .kidney-why-points {
      border-top: 1px solid var(--kw-line);
   }

   .kidney-why-point {
      display: flex;
      align-items: flex-start;
      gap: 28px;
      padding: 34px 0;
      border-bottom: 1px solid var(--kw-line);
      transition: transform 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
   }

   .kidney-why-point:last-child {
      border-bottom: 0;
      padding-bottom: 0;
   }

   .kidney-why-point:hover {
      transform: translateX(6px);
   }

   .kidney-why-icon {
      flex: 0 0 96px;
      width: 96px;
      height: 96px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--kw-ink);
      background: #f3f0f1;
      border-radius: 18px;
      transition: transform 0.35s ease, box-shadow 0.35s ease;
   }

   .kidney-why-icon svg {
      width: 48px;
      height: 48px;
   }

   .kidney-why-icon.is-dark {
      color: #fff;
      background: linear-gradient(145deg, #0e4a4e, #166f6c);
      box-shadow: 0 18px 34px -14px rgba(14, 90, 95, 0.6);
   }

   .kidney-why-point:hover .kidney-why-icon {
      transform: scale(1.06) rotate(-3deg);
      box-shadow: 0 18px 34px -14px rgba(14, 90, 95, 0.45);
   }

   .kidney-why-text {
      min-width: 0;
   }

   .kidney-why-point-title {
      margin: 0 0 10px;
      font-family: 'Kumbh Sans', sans-serif;
      ;
      font-size: 21px;
      line-height: 1.25;
      font-weight: 500;
      color: #0f445f;
   }

   .kidney-why-text p {
      margin: 0;
      font-size: 15.5px;
      line-height: 1.75;
      color: var(--kw-muted);
   }

   /* ---------- Image ---------- */
   .kidney-why-image {
      position: relative;
      border-radius: 32px;
      overflow: hidden;
      background: linear-gradient(145deg, #e3f3f3, #eef4ff);
      box-shadow: 0 40px 70px -30px rgba(11, 59, 63, 0.4);
   }

   .kidney-why-image::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: inherit;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.5);
      pointer-events: none;
   }

   .kidney-why-image img {
      display: block;
      width: 100%;
      height: 100%;
      min-height: 560px;
      max-height: 680px;
      object-fit: cover;
      transition: transform 0.9s cubic-bezier(0.2, 0.8, 0.2, 1);
   }

   .kidney-why-image:hover img {
      transform: scale(1.04);
   }

   /* =========================================================
   Responsive
   ========================================================= */
   @media (max-width: 1199.98px) {
      .kidney-why-content {
         padding-right: 16px;
      }

      .kidney-why-icon {
         flex-basis: 84px;
         width: 84px;
         height: 84px;
      }

      .kidney-why-point-title {
         font-size: 23px;
      }
   }

   /* Tablet: stack, image first-class below content */
   @media (max-width: 991.98px) {
      .kidney-why {
         padding: 80px 0;
      }

      .kidney-why-content {
         padding-right: 0;
      }

      .kidney-why-lead {
         max-width: 100%;
         margin-bottom: 32px;
      }

      .kidney-why-image img {
         min-height: 380px;
         max-height: 520px;
      }
   }

   /* Phones */
   @media (max-width: 575.98px) {
      .kidney-why {
         padding: 60px 0 68px;
      }

      .kidney-why .container {
         padding-left: 18px;
         padding-right: 18px;
      }

      .kidney-why-row {
         row-gap: 36px;
      }

      .kidney-why-eyebrow {
         font-size: 14px;
         margin-bottom: 14px;
      }

      .kidney-why-lead {
         font-size: 15.5px;
         line-height: 1.7;
         margin-bottom: 26px;
      }

      .kidney-why-point {
         gap: 16px;
         padding: 24px 0;
      }

      .kidney-why-point:hover {
         transform: none;
      }

      .kidney-why-icon {
         flex-basis: 64px;
         width: 64px;
         height: 64px;
         border-radius: 14px;
      }

      .kidney-why-icon svg {
         width: 32px;
         height: 32px;
      }

      .kidney-why-point-title {
         font-size: 20px;
         margin-bottom: 8px;
      }

      .kidney-why-text p {
         font-size: 15px;
         line-height: 1.65;
      }

      .kidney-why-image {
         border-radius: 24px;
      }

      .kidney-why-image img {
         min-height: 300px;
         max-height: 400px;
      }
   }

   @media (max-width: 359.98px) {
      .kidney-why-point {
         flex-direction: column;
         gap: 14px;
      }
   }
</style>