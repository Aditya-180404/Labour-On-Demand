<?php
require_once 'includes/security.php';
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Labour On Demand</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        /* Theme Variables */
        :root {
            --hero-bg: #f8fafc;
            --hero-text: #0f172a;
            --hero-subtext: #475569;
            --orbit-circle-stroke: rgba(37, 99, 235, 0.14);
            --network-line-stroke: rgba(245, 158, 11, 0.16);
            --hero-grid-dot: rgba(15, 23, 42, 0.07);
            --icon-bg: #ffffff;
            --icon-stroke-primary: #334155;
            --icon-stroke-accent: #f59e0b;
        }

        [data-bs-theme="dark"] {
            --hero-bg: #070b1e;
            --hero-text: #f8fafc;
            --hero-subtext: #94a3b8;
            --orbit-circle-stroke: rgba(245, 158, 11, 0.14);
            --network-line-stroke: rgba(99, 102, 241, 0.18);
            --hero-grid-dot: rgba(148, 163, 184, 0.08);
            --icon-bg: #0f172a;
            --icon-stroke-primary: #f8fafc;
        }

        /* Hero Background - Layered Theme Aware */
        .hero-section {
            background-color: var(--hero-bg) !important;
            background-image:
                radial-gradient(circle at 18% 22%, rgba(59, 130, 246, 0.16), transparent 45%),
                radial-gradient(circle at 82% 78%, rgba(245, 158, 11, 0.13), transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.08), transparent 60%) !important;
            color: var(--hero-text) !important;
            position: relative;
            overflow: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        [data-bs-theme="light"] .hero-section {
            background-image:
                radial-gradient(circle at 18% 22%, rgba(59, 130, 246, 0.12), transparent 45%),
                radial-gradient(circle at 82% 78%, rgba(245, 158, 11, 0.12), transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(14, 165, 233, 0.06), transparent 60%) !important;
        }

        .hero-section .lead {
            color: var(--hero-subtext);
        }

        /* SVG Overlay Styles */
        .hero-bg-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Soft center halo so text stays crisp over background geometry */
        .hero-center-halo {
            position: absolute;
            top: 50%;
            left: 50%;
            width: min(760px, 92vw);
            height: 360px;
            transform: translate(-50%, -50%);
            background: radial-gradient(ellipse at center, var(--hero-bg) 35%, transparent 75%);
            opacity: 0.9;
            z-index: 1;
            pointer-events: none;
        }
        
        /* Themed SVG Elements */
        .orbit-circle {
            stroke: var(--orbit-circle-stroke) !important;
            transition: stroke 0.3s ease;
            transform-box: fill-box;
            transform-origin: center;
            animation: rotateOrbit 90s linear infinite;
        }
        .orbit-circle-reverse {
            animation-direction: reverse;
            animation-duration: 120s;
        }
        .network-line { stroke: var(--network-line-stroke) !important; transition: stroke 0.3s ease; }
        .icon-bg { fill: var(--icon-bg); transition: fill 0.3s ease; }
        .hero-grid-dot { fill: var(--hero-grid-dot); }
        
        /* Specific overrides for light mode visibility */
        [data-bs-theme="light"] .hero-section .text-white {
            color: #0f172a !important;
        }
        [data-bs-theme="light"] .search-box {
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        /* Animation Keyframes */
        @keyframes pulse { 0%, 100% { r: 3.5; opacity: 0.9; } 50% { r: 6; opacity: 0.35; } }
        .pulse-node { animation: pulse 3.5s ease-in-out infinite; }
        .node-1 { animation-delay: 0s; } .node-2 { animation-delay: 0.8s; } .node-3 { animation-delay: 1.6s; } .node-4 { animation-delay: 2.4s; }

        @keyframes orbitWide {
            0% { transform: rotate(0deg) translateX(320px) rotate(0deg); }
            100% { transform: rotate(360deg) translateX(320px) rotate(-360deg); }
        }
        .orbit-icon {
            opacity: 0.65;
            animation: orbitWide 42s linear infinite;
        }
        .icon-user { animation-delay: 0s; }
        .icon-worker { animation-delay: -10.5s; }
        .icon-location { animation-delay: -21s; }
        .icon-tools { animation-delay: -31.5s; }

        @keyframes rotateOrbit { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        /* Ensure content is above SVG & halo */
        .hero-section .container { z-index: 2; position: relative; }
    </style>
</head>
<body>
    

    <?php 
    $path_prefix = '';
    include 'includes/navbar.php'; 
    ?>

    <header class="hero-section text-center d-flex align-items-center justify-content-center">
        <!-- SVG Animation Background (Theme Aware, Framed Around Center Text) -->
        <svg viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" class="hero-bg-svg">
            <defs>
                <pattern id="heroDotGrid" width="32" height="32" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.2" class="hero-grid-dot"/>
                </pattern>
                <path id="path1" d="M 160,120 Q 380,220 600,350"/>
                <path id="path2" d="M 1040,120 Q 820,220 600,350"/>
                <path id="path3" d="M 160,580 Q 380,470 600,350"/>
                <path id="path4" d="M 1040,580 Q 820,470 600,350"/>
            </defs>

            <!-- Subtle Ambient Dot Matrix -->
            <rect width="1200" height="700" fill="url(#heroDotGrid)"/>

            <!-- Outer Network Sphere Framing Content -->
            <g class="network-sphere">
                <circle cx="600" cy="350" r="245" fill="none" class="orbit-circle" stroke-width="1" stroke-dasharray="6 10"/>
                <circle cx="600" cy="350" r="320" fill="none" class="orbit-circle orbit-circle-reverse" stroke-width="1"/>
                <circle cx="600" cy="350" r="420" fill="none" class="orbit-circle" stroke-width="1" stroke-dasharray="2 14"/>

                <!-- Curved Network Links -->
                <use href="#path1" fill="none" class="network-line" stroke-width="1.2"/>
                <use href="#path2" fill="none" class="network-line" stroke-width="1.2"/>
                <use href="#path3" fill="none" class="network-line" stroke-width="1.2"/>
                <use href="#path4" fill="none" class="network-line" stroke-width="1.2"/>

                <!-- Peripheral Pulsing Nodes -->
                <circle cx="160" cy="120" r="4" fill="#f59e0b" class="pulse-node node-1"/>
                <circle cx="1040" cy="120" r="4" fill="#3b82f6" class="pulse-node node-2"/>
                <circle cx="160" cy="580" r="4" fill="#3b82f6" class="pulse-node node-3"/>
                <circle cx="1040" cy="580" r="4" fill="#f59e0b" class="pulse-node node-4"/>
            </g>

            <!-- Orbiting Service Badges on Outer Ring (r=320 around 600,350) -->
            <g transform="translate(600, 350)">
                <!-- User Badge -->
                <g class="orbit-icon icon-user">
                    <circle cx="0" cy="0" r="17" class="icon-bg" stroke="#f59e0b" stroke-width="1.4" stroke-opacity="0.7"/>
                    <circle cx="0" cy="-3.5" r="3.5" fill="#f59e0b" fill-opacity="0.85"/>
                    <path d="M -5.5,6 Q 0,1.5 5.5,6" fill="none" stroke="#f59e0b" stroke-width="1.4" stroke-linecap="round"/>
                </g>

                <!-- Worker Helmet Badge -->
                <g class="orbit-icon icon-worker">
                    <circle cx="0" cy="0" r="17" class="icon-bg" stroke="#3b82f6" stroke-width="1.4" stroke-opacity="0.7"/>
                    <path d="M -7,3 Q -7,-5 0,-5 Q 7,-5 7,3 L 9,3 L -9,3 Z" fill="#3b82f6" fill-opacity="0.85"/>
                </g>

                <!-- Location Pin Badge -->
                <g class="orbit-icon icon-location">
                    <circle cx="0" cy="0" r="17" class="icon-bg" stroke="#f59e0b" stroke-width="1.4" stroke-opacity="0.7"/>
                    <path d="M 0,-7 Q -4.5,-7 -4.5,-2.5 Q -4.5,2 0,7.5 Q 4.5,2 4.5,-2.5 Q 4.5,-7 0,-7 Z" fill="none" stroke="#f59e0b" stroke-width="1.4"/>
                    <circle cx="0" cy="-2.5" r="1.5" fill="#f59e0b"/>
                </g>

                <!-- Home Service Badge -->
                <g class="orbit-icon icon-tools">
                    <circle cx="0" cy="0" r="17" class="icon-bg" stroke="#3b82f6" stroke-width="1.4" stroke-opacity="0.7"/>
                    <path d="M -6,0 L 0,-6 L 6,0 L 6,6 L -6,6 Z" fill="none" stroke="#3b82f6" stroke-width="1.4" stroke-linejoin="round"/>
                </g>
            </g>

            <!-- Data Flow Particles -->
            <circle r="2.2" fill="#f59e0b" opacity="0.75">
                <animateMotion dur="5s" repeatCount="indefinite"><mpath href="#path1"/></animateMotion>
            </circle>
            <circle r="2.2" fill="#3b82f6" opacity="0.75">
                <animateMotion dur="6s" repeatCount="indefinite"><mpath href="#path2"/></animateMotion>
            </circle>
            <circle r="2.2" fill="#3b82f6" opacity="0.75">
                <animateMotion dur="5.5s" repeatCount="indefinite"><mpath href="#path3"/></animateMotion>
            </circle>
            <circle r="2.2" fill="#f59e0b" opacity="0.75">
                <animateMotion dur="6.5s" repeatCount="indefinite"><mpath href="#path4"/></animateMotion>
            </circle>
        </svg>

        <!-- Center Backdrop Vignette for Readability -->
        <div class="hero-center-halo"></div>
        
        <div class="container parallax-layer">
            <h1 class="display-3 fw-bold mb-4">
                <span id="typingText" class="typing-text"></span>
            </h1>
            <p class="lead mb-5">Plumbers, Electricians, Cleaners, and more at your doorstep.</p>
            <div class="search-box bg-body-tertiary p-3 rounded-pill shadow mx-auto" style="border: none;">
                <form action="customer/workers.php" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control bg-transparent border-0 me-2" placeholder="What service do you need? (e.g. Plumber)">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Search</button>
                </form>
            </div>
        </div>
    </header>



    <!-- Categories Section -->
    <section class="py-5 overflow-hidden">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold reveal-fade">Popular Services</h2>
            <div class="row g-4">
                <?php
                $stm = $pdo->query("SELECT * FROM categories LIMIT 6");
                $index = 0;
                while($cat = $stm->fetch()):
                ?>
                <div class="col-6 col-md-4 col-lg-2 reveal-fade" data-delay="<?php echo $index * 100; ?>">
                    <a href="customer/workers.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                        <div class="card category-card text-center h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <i class="fas <?php echo $cat['icon']; ?> fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title text-body"><?php echo htmlspecialchars($cat['name']); ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
                <?php $index++; endwhile; ?>
            </div>
            <div class="text-center mt-5 reveal-fade" data-delay="500">
                <a href="customer/services.php" class="btn btn-outline-primary rounded-pill px-4">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Mechanics / How it Works -->
    <section class="py-5 bg-body-tertiary overflow-hidden">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold reveal-fade">How It Works</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4 reveal-fade" data-delay="0">
                    <div class="step-card p-4">
                        <div class="step-icon bg-body shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-search fa-2x text-primary"></i>
                        </div>
                        <h4>1. Search</h4>
                        <p class="text-muted">Choose from a wide range of services or search for a specific worker near you.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 reveal-fade" data-delay="200">
                    <div class="step-card p-4">
                        <div class="step-icon bg-body shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-calendar-check fa-2x text-primary"></i>
                        </div>
                        <h4>2. Book</h4>
                        <p class="text-muted">Select a suitable time and date. Book your worker instantly.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 reveal-fade" data-delay="400">
                    <div class="step-card p-4">
                        <div class="step-icon bg-body shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-smile fa-2x text-primary"></i>
                        </div>
                        <h4>3. Relax</h4>
                        <p class="text-muted">The worker comes to your doorstep. Rate them after the job is done.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/stats_animation.php'; ?>

    <!-- Become a Professional CTA -->
    <section class="py-5 bg-primary text-white position-relative overflow-hidden">
        <div class="container position-relative z-2 text-center">
            <h2 class="display-5 fw-bold mb-3 reveal-fade">Are you a Professional?</h2>
            <p class="lead mb-4 reveal-fade" data-delay="100">Join our network of expert workers and grow your business with us.</p>
            <a href="worker/auth.php?mode=register" class="btn btn-light btn-lg rounded-pill px-5 fw-bold shadow-lg reveal-fade" data-delay="200">
                Join our Network <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <!-- Background Decor -->
        <i class="fas fa-hard-hat fa-10x position-absolute opacity-25" style="top: -50px; left: -50px; transform: rotate(-30deg);"></i>
        <i class="fas fa-tools fa-10x position-absolute opacity-25" style="bottom: -50px; right: -50px; transform: rotate(15deg);"></i>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Typing Animation
        const text = "Find Local Workers in Minutes";
        const typingElement = document.getElementById('typingText');
        let index = 0;
        
        function typeWriter() {
            if (index < text.length) {
                typingElement.textContent += text.charAt(index);
                index++;
                setTimeout(typeWriter, 80); // 80ms delay between letters
            } else {
                // Remove cursor after typing is complete
                setTimeout(() => {
                    typingElement.classList.remove('typing-text');
                }, 500);
            }
        }
        
        // Start typing animation when page loads
        window.addEventListener('load', () => {
            setTimeout(typeWriter, 500); // Start after 500ms delay
        });
        
        // Optimized Parallax Effect with requestAnimationFrame
        let mouseX = 0, mouseY = 0;
        let ticking = false;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX / window.innerWidth;
            mouseY = e.clientY / window.innerHeight;
            
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const parallaxLayers = document.querySelectorAll('.parallax-layer');
                    parallaxLayers.forEach((layer, index) => {
                        const speed = (index + 1) * 5;
                        const x = (mouseX - 0.5) * speed;
                        const y = (mouseY - 0.5) * speed;
                        layer.style.transform = `translate3d(${x}px, ${y}px, 0)`;
                    });
                    ticking = false;
                });
                ticking = true;
            }
        });
        
        // Global Scroll Reveal Handler
        const globalRevealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-delay') || 0;
                    setTimeout(() => {
                        entry.target.classList.add('revealed');
                    }, delay);
                    globalRevealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-fade').forEach(el => globalRevealObserver.observe(el));
    </script>
</body>
</html>
