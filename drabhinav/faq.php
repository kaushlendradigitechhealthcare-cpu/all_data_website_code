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
              <h1 class="mb-0">FAQ's</h1>
              <ol class="breadcrumb mb-0 justify-content-center">
                <li class="breadcrumb-item"><a href="index.html" title="">Home</a></li>
                <li class="breadcrumb-item active">FAQ's</li>
              </ol>
            </div>
          </div><!-- Page Title Wrap -->
        </div>
      </div>
    </section>

    <!-- FAQ Section -->
    <section>
      <div class="w-100 pt-100 pb-100 position-relative gray-layer opc7">
        <div class="fixed-bg"></div>
        <div class="container">
          <div class="sec-title4 text-center w-100">
            <div class="sec-title4-inner d-inline-block">
              <h2 class="mb-0">Frequently Asked Questions</h2>
              <p class="mb-0">Clear answers to common patient questions</p>
            </div>
          </div>

          <div class="row align-items-center mt-60">
            <!-- FAQ IMAGE -->
            <div class="col-lg-5 col-md-12 mb-30">
              <img src="assets/images/faq.png" style="background-color: white;" alt="FAQ Doctor" class="img-fluid brd-rd10 shadow">
            </div>

            <!-- FAQ ACCORDION -->
            <div class="col-lg-7 col-md-12">
              <div class="faq-wrap">

                <div class="faq-item active">
                  <h4 class="faq-question">When should I consult a neurosurgeon?</h4>
                  <div class="faq-answer">
                    <p>
                      You should consult a neurosurgeon if you experience persistent headaches,
                      back pain, numbness, weakness, spine issues, or neurological symptoms
                      affecting daily life.
                    </p>
                  </div>
                </div>

                <div class="faq-item">
                  <h4 class="faq-question">Do all spine problems require surgery?</h4>
                  <div class="faq-answer">
                    <p>
                      No. Most spine conditions are treated with medication, physiotherapy,
                      and lifestyle changes. Surgery is recommended only when conservative
                      treatment fails.
                    </p>
                  </div>
                </div>

                <div class="faq-item">
                  <h4 class="faq-question">Is brain surgery risky?</h4>
                  <div class="faq-answer">
                    <p>
                      Modern neurosurgery uses advanced imaging and minimally invasive
                      techniques, making procedures safer with faster recovery.
                    </p>
                  </div>
                </div>

                <div class="faq-item">
                  <h4 class="faq-question">How can I book an appointment?</h4>
                  <div class="faq-answer">
                    <p>
                      You can book an appointment by calling the clinic directly or visiting
                      the hospital where Dr. Abhinav Agrahari practices.
                    </p>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>
    </section>





    <?php include('include/footer.php') ?>

  </main><!-- Main Wrapper -->

  <?php include('include/foot.php') ?>
</body>

<script>
  document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
    });
  });
</script>

</html>