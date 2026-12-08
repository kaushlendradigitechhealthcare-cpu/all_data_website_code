<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulma Ultimate UI</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">

    <style>
        /* ===== GLOBAL ===== */
        html {
            scroll-behavior: smooth;
        }

        body {
            background: #0f1220;
            color: white;
        }

        * {
            transition: all 0.3s ease;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: rgba(15, 18, 32, 0.8);
            backdrop-filter: blur(12px);
        }

        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(270deg, #6a5acd, #00d1b2, #485fc7);
            background-size: 600% 600%;
            animation: gradientMove 10s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== ANIMATIONS ===== */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
        }

        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        .float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0); }
        }

        /* ===== GLASS CARDS ===== */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .glass:hover {
            transform: translateY(-12px) scale(1.05);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        }

        /* ===== BUTTON GLOW ===== */
        .glow:hover {
            box-shadow: 0 0 25px rgba(0, 209, 178, 0.8);
        }

        /* ===== COUNTER ===== */
        .counter {
            font-size: 2.5rem;
            font-weight: bold;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #0b0d18;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar is-fixed-top">
        <div class="container">
            <div class="navbar-brand">
                <a class="navbar-item has-text-weight-bold">
                    ⚡ NeonUI
                </a>
                <a class="navbar-burger">
                    <span></span><span></span><span></span>
                </a>
            </div>

            <div class="navbar-menu">
                <div class="navbar-start">
                    <a class="navbar-item">Home</a>
                    <a class="navbar-item">Features</a>
                </div>
                <div class="navbar-end">
                    <a class="button is-link is-rounded glow">Download</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero is-fullheight-with-navbar">
        <div class="hero-body">
            <div class="container has-text-centered">
                <h1 class="title is-1 fade-up">Next-Gen UI</h1>
                <h2 class="subtitle is-4 fade-up">
                    Animated • Glass • Neon • Fast
                </h2>

                <div class="buttons is-centered mt-6 float fade-up">
                    <a class="button is-light is-large glow">Get Started</a>
                    <a class="button is-link is-inverted is-large">Docs</a>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="section">
        <div class="container">
            <div class="columns is-variable is-6">

                <div class="column fade-up">
                    <div class="box glass has-text-centered">
                        <p class="heading">Users</p>
                        <p class="counter" data-target="3456">0</p>
                    </div>
                </div>

                <div class="column fade-up">
                    <div class="box glass has-text-centered">
                        <p class="heading">Downloads</p>
                        <p class="counter" data-target="12300">0</p>
                    </div>
                </div>

                <div class="column fade-up">
                    <div class="box glass has-text-centered">
                        <p class="heading">Stars</p>
                        <p class="counter" data-target="456000">0</p>
                    </div>
                </div>

                <div class="column fade-up">
                    <div class="box glass has-text-centered">
                        <p class="heading">Likes</p>
                        <p class="counter" data-target="789">0</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="content has-text-centered">
            <p>Built with ❤️ using Bulma + animations</p>
        </div>
    </footer>

    <!-- JS -->
    <script>
        // Navbar
        document.querySelector(".navbar-burger").onclick = () => {
            document.querySelector(".navbar-burger").classList.toggle("is-active");
            document.querySelector(".navbar-menu").classList.toggle("is-active");
        };

        // Scroll animations
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                }
            });
        }, { threshold: 0.2 });

        document.querySelectorAll(".fade-up").forEach(el => observer.observe(el));

        // Counters
        document.querySelectorAll(".counter").forEach(counter => {
            const update = () => {
                const target = +counter.dataset.target;
                const value = +counter.innerText;
                const speed = target / 100;

                if (value < target) {
                    counter.innerText = Math.ceil(value + speed);
                    setTimeout(update, 30);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            update();
        });
    </script>

</body>
</html>
