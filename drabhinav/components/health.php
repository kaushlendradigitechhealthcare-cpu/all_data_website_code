<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<style>
  .health-journey {
    padding: 100px 0;
    background: radial-gradient(#00ccffad, #cce7f021);
  }

  .section-title {
    text-align: center;
    font-size: 44px;
    font-weight: 700;
    margin-bottom: 80px;
    line-height: 1.2;
  }

  .journey-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    position: relative;
  }

  .journey-card {
    background: #f3faf8;
    border-radius: 18px;
    padding: 60px 30px;
    text-align: center;
    position: relative;
    z-index: 2;
  }

  .journey-card h4 {
    font-size: 20px;
    font-weight: 600;
    margin: 30px 0 15px;
  }

  .journey-card p {
    font-size: 15px;
    color: #555;
    line-height: 1.7;
  }

  /* ICON STYLE */
  .icon-wrap {
    position: relative;
    display: inline-block;
  }

  .dotted-ring {
    width: 110px;
    height: 110px;
    border: 2px dashed #222;
    border-radius: 50%;
    position: absolute;
    top: -10px;
    left: -10px;
  }

  .icon-circle {
    width: 90px;
    height: 90px;
    background: #1f4af7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    position: relative;
    z-index: 1;
  }

  .icon-circle i {
    color: #000;
  }

  /* CONNECTOR LINES */
  .connector {
    position: absolute;
    top: 110px;
    width: 280px;
    height: 120px;
    border-top: 2px dashed #222;
    border-radius: 50%;
    z-index: 1;
  }

  .connector-1 {
    left: 30%;
  }

  .connector-2 {
    right: 30%;
    transform: scaleX(-1);
  }

  /* RESPONSIVE */
  @media (max-width: 991px) {
    .journey-grid {
      grid-template-columns: 1fr;
      gap: 60px;
    }

    .connector {
      display: none;
    }

    .section-title {
      font-size: 32px;
    }
  }

  /* ANIMATIONS – HEALTH JOURNEY */

  /* Card entrance animation */
  .journey-card {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUp 0.9s ease forwards;
  }

  .journey-card:nth-child(1) {
    animation-delay: 0.1s;
  }

  .journey-card:nth-child(3) {
    animation-delay: 0.3s;
  }

  .journey-card:nth-child(5) {
    animation-delay: 0.5s;
  }

  @keyframes fadeUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Rotating dotted ring */
  .dotted-ring {
    animation: rotateRing 18s linear infinite;
  }

  @keyframes rotateRing {
    from {
      transform: rotate(0deg);
    }

    to {
      transform: rotate(360deg);
    }
  }

  /* Connector draw effect */
  .connector {
    stroke-dasharray: 600;
    stroke-dashoffset: 600;
    animation: drawLine 1.6s ease forwards;
  }

  .connector-1 {
    animation-delay: 0.6s;
  }

  .connector-2 {
    animation-delay: 1s;
  }

  @keyframes drawLine {
    to {
      stroke-dashoffset: 0;
    }
  }

  /* Hover animation – card */
  .journey-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.08);
    border: 1px solid #fff;
  }

  /* Hover – icon pulse */
  .journey-card:hover .icon-circle {
    animation: pulse 1.2s ease infinite;
  }

  @keyframes pulse {
    0% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.08);
    }

    100% {
      transform: scale(1);
    }
  }

  /* Hover – text color */
  .journey-card:hover h4 {
    color: #0b7c6d;
  }

  .journey-card:hover p {
    color: #333;
  }


  .your-section-class {
    position: relative;
    background-color: #f7f8ff;
    /* light base so PNG becomes visible */
    overflow: hidden;
  }

  /* Gradient overlay */
  .your-section-class::after {
    content: "";
    position: absolute;
    inset: 0;

    background: rgb(12 100 169 / 25%);

    z-index: 1;
  }

  /* Content stays on top */
  .your-section-class>* {
    position: relative;
    z-index: 2;
  }

  .icon-circle i {
    color: #ffffff;
}

</style>


<section class="health-journey">
  <div class="container">

    <div class="journey-grid">

      <!-- 1. Mission -->
      <div class="journey-card your-section-class">
        <div class="icon-wrap">
          <span class="dotted-ring"></span>
          <span class="icon-circle">
            <i class="fa-solid fa-bullseye"></i>
          </span>
        </div>
        <h4>Our Mission</h4>
        <p>
          To provide world-class neurosurgical care with compassion, precision, and advanced technology, ensuring every patient achieves optimal recovery.
        </p>
      </div>

      <!-- Connector -->
      <span class="connector connector-1"></span>

      <!-- 2. Vision -->
      <div class="journey-card your-section-class">
        <div class="icon-wrap">
          <span class="dotted-ring"></span>
          <span class="icon-circle">
            <i class="fa-solid fa-eye"></i>
          </span>
        </div>
        <h4>Our Vision</h4>
        <p>
          To be recognized as a leading center for neuro and spine surgery, setting benchmarks in innovation, patient care, and surgical excellence.
        </p>
      </div>

      <!-- Connector -->
      <span class="connector connector-2"></span>

      <div class="journey-card your-section-class">
        <!-- 3. Goal -->
        <div class="icon-wrap">
          <span class="dotted-ring"></span>
          <span class="icon-circle">
            <i class="fa-solid fa-flag-checkered"></i>
          </span>
        </div>
        <h4>Our Goal</h4>
        <p>
          To empower patients with comprehensive neurological solutions, combining expertise, technology, and personalized care for lifelong wellness.
        </p>
      </div>

    </div>
  </div>
</section>
