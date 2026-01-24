<?php
session_start();

// If the user is already authenticated, keep their existing experience.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Next-Gen MMS | Smart Logistics Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .glass {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.08);
        }

        .gradient-border {
            position: relative;
            border-radius: 1.5rem;
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: inherit;
            background: linear-gradient(135deg, #f97316, #ef4444, #3b82f6);
            z-index: -1;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 100%;
            height: 2px;
            background: #ef4444;
            border-radius: 9999px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.2s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            transform: scaleX(1);
        }
    </style>
</head>
<body class="bg-slate-950 text-white">
    <div class="relative overflow-hidden min-h-screen">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
        <div class="absolute -top-32 -right-10 w-96 h-96 bg-fuchsia-500/20 blur-3xl rounded-full"></div>
        <div class="absolute -bottom-32 -left-10 w-[28rem] h-[28rem] bg-blue-500/20 blur-3xl rounded-full"></div>

        <header class="relative z-10">
            <div class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 to-blue-600 flex items-center justify-center text-2xl font-bold">N</div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Next-Gen</p>
                        <p class="text-xl font-semibold tracking-wide">MMS Platform</p>
                    </div>
                </div>

                <button id="mobileNavToggle" class="md:hidden w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition">
                    <i class="fas fa-bars text-lg"></i>
                </button>

                <nav id="primaryNav" class="hidden md:flex items-center gap-8">
                    <a href="#home" data-scroll class="nav-link text-sm tracking-wide uppercase text-slate-200 hover:text-white transition">Home</a>
                    <a href="#about" data-scroll class="nav-link text-sm tracking-wide uppercase text-slate-200 hover:text-white transition">About Us</a>
                    <a href="#contact" data-scroll class="nav-link text-sm tracking-wide uppercase text-slate-200 hover:text-white transition">Contact</a>
                    <a href="login.php" class="px-5 py-2 rounded-xl font-semibold bg-gradient-to-r from-rose-500 to-blue-600 text-white shadow-lg shadow-rose-500/30 hover:scale-[1.02] transition">Login</a>
                </nav>
            </div>

            <div id="mobileNav" class="md:hidden hidden px-6">
                <div class="glass rounded-2xl p-4 flex flex-col gap-3">
                    <a href="#home" data-scroll class="nav-link text-base text-slate-200">Home</a>
                    <a href="#about" data-scroll class="nav-link text-base text-slate-200">About Us</a>
                    <a href="#contact" data-scroll class="nav-link text-base text-slate-200">Contact</a>
                    <a href="login.php" class="mt-2 px-4 py-3 text-center rounded-xl font-semibold bg-gradient-to-r from-rose-500 to-blue-600 text-white">Login</a>
                </div>
            </div>
        </header>

        <main class="relative z-10">
            <section id="home" class="max-w-6xl mx-auto px-6 py-12 md:py-24 flex flex-col lg:flex-row items-center gap-16">
                <div class="flex-1 space-y-8">
                    <p class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs uppercase tracking-[0.3em] bg-white/5 text-slate-200">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                        REAL-TIME LOGISTICS VISIBILITY
                    </p>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-semibold leading-tight">
                        Next-Gen MMS<br>
                        <span class="text-transparent bg-gradient-to-r from-rose-400 via-orange-400 to-blue-400 bg-clip-text">Modernized Monitoring Suite</span>
                    </h1>
                    <p class="text-lg text-slate-300 leading-relaxed">
                        Unify warehouse intelligence, procurement, assets, and project flows in a single command center. Accelerate decision-making with automated alerts, predictive analytics, and GPS-enabled visibility from dock to doorstep.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="login.php" class="flex-1 sm:flex-none px-6 py-4 rounded-2xl font-semibold text-lg bg-gradient-to-r from-rose-500 to-blue-600 text-white shadow-lg shadow-rose-500/30 text-center">Login to Dashboard</a>
                        <a href="#about" data-scroll class="flex items-center justify-center gap-2 px-6 py-4 rounded-2xl border border-white/20 text-white hover:bg-white/5 transition">
                            <i class="fas fa-play text-sm"></i>
                            Discover more
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                        <div class="glass rounded-2xl p-4">
                            <p class="text-3xl font-bold">120+</p>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Vendors</p>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-3xl font-bold">24/7</p>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Monitoring</p>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-3xl font-bold">15%</p>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Cost Saved</p>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-3xl font-bold">99.5%</p>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Accuracy</p>
                        </div>
                    </div>
                </div>

                <div class="flex-1 w-full">
                    <div class="gradient-border">
                        <div class="glass rounded-[1.5rem] p-8 space-y-6">
                            <div class="flex items-center justify-between">
                                <p class="text-slate-300 text-sm">Live Fleet Tracking</p>
                                <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-300">Online</span>
                            </div>
                            <div class="aspect-video rounded-2xl bg-black/50 flex items-center justify-center text-slate-500 text-sm">
                                <div class="text-center space-y-2">
                                    <i class="fas fa-route text-4xl text-rose-400"></i>
                                    <p>Route intelligence & ETA predictions</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="glass rounded-2xl p-4">
                                    <p class="text-sm text-slate-400">Inventory Health</p>
                                    <p class="text-2xl font-semibold text-white">97%</p>
                                    <p class="text-xs text-emerald-300">Optimal</p>
                                </div>
                                <div class="glass rounded-2xl p-4">
                                    <p class="text-sm text-slate-400">Fulfillment SLA</p>
                                    <p class="text-2xl font-semibold text-white">2.3 hrs</p>
                                    <p class="text-xs text-sky-300">Avg response</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-slate-300">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                                    Smart Warehousing
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                                    Asset Lifecycle
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="about" class="max-w-6xl mx-auto px-6 py-16">
                <div class="text-center max-w-3xl mx-auto">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">ABOUT NEXT-GEN MMS</p>
                    <h2 class="text-3xl md:text-4xl font-semibold mt-3 mb-6">Designed for high-stakes logistics, engineered for clarity.</h2>
                    <p class="text-slate-300 leading-relaxed">Next-Gen MMS fuses warehouse telemetry, procurement workflows, vendor performance, and maintenance lifecycles into one unified view. Configure AI-driven alerts, automate approval chains, and surface the insights that matter before issues escalate.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mt-12">
                    <div class="glass rounded-3xl p-8 space-y-4 border border-white/5">
                        <div class="w-12 h-12 rounded-2xl bg-rose-500/20 text-rose-200 flex items-center justify-center text-xl">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <h3 class="text-xl font-semibold">Adaptive Warehousing</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">Balance capacity, automate restocking, and eliminate blind spots with digital twin visibility across every facility.</p>
                    </div>
                    <div class="glass rounded-3xl p-8 space-y-4 border border-white/5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-500/20 text-blue-200 flex items-center justify-center text-xl">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="text-xl font-semibold">Procurement Control Tower</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">Automate sourcing, benchmark vendors, and route approvals with embedded compliance for every purchase order.</p>
                    </div>
                    <div class="glass rounded-3xl p-8 space-y-4 border border-white/5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-200 flex items-center justify-center text-xl">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                        <h3 class="text-xl font-semibold">Live Mobility Insights</h3>
                        <p class="text-slate-300 text-sm leading-relaxed">Track fleets, monitor cold-chain integrity, and forecast ETAs with geofenced alerts that trigger proactive responses.</p>
                    </div>
                </div>
            </section>

            <section id="contact" class="max-w-6xl mx-auto px-6 py-16">
                <div class="glass rounded-[2.5rem] border border-white/5 p-10 grid lg:grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Contact Us</p>
                        <h2 class="text-3xl font-semibold">Let’s modernize your logistics command center.</h2>
                        <p class="text-slate-300 leading-relaxed">Tell us about your current tech stack, operational pinch points, or the metrics you must protect. Our solutions team will assemble a tailored NEXT-GEN MMS rollout, from data migration to user training.</p>

                        <div class="space-y-4 text-slate-300">
                            <p class="flex items-center gap-3"><i class="fas fa-envelope text-rose-400"></i> alexanderperalta082003@gmail.com</p>
                            <p class="flex items-center gap-3"><i class="fas fa-phone text-blue-400"></i> +63 96606 92132</p>
                            <p class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-emerald-400"></i> MV, Novaliches Quezon City</p>
                        </div>
                    </div>

                    <form class="space-y-5">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-slate-300">Full Name</label>
                                <input type="text" class="mt-2 w-full rounded-2xl bg-white/5 border border-white/10 px-4 py-3 focus:outline-none focus:border-rose-400" placeholder="First Name Last Name" required>
                            </div>
                            <div>
                                <label class="text-sm text-slate-300">Company</label>
                                <input type="text" class="mt-2 w-full rounded-2xl bg-white/5 border border-white/10 px-4 py-3 focus:outline-none focus:border-rose-400" placeholder="Logistics" required>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm text-slate-300">Email</label>
                            <input type="email" class="mt-2 w-full rounded-2xl bg-white/5 border border-white/10 px-4 py-3 focus:outline-none focus:border-rose-400" placeholder="you@company.com" required>
                        </div>
                        <div>
                            <label class="text-sm text-slate-300">Message</label>
                            <textarea rows="4" class="mt-2 w-full rounded-2xl bg-white/5 border border-white/10 px-4 py-3 focus:outline-none focus:border-rose-400" placeholder="Share your Concern here !!" required></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 rounded-2xl font-semibold text-lg bg-gradient-to-r from-rose-500 to-blue-600 text-white shadow-lg shadow-blue-500/20">Submit a ticket</button>
                    </form>
                </div>
            </section>
        </main>

        <footer class="relative z-10 border-t border-white/5">
            <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-400">
                <p>© <?php echo date('Y'); ?> Next-Gen MMS. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="#home" data-scroll class="hover:text-white transition">Home</a>
                    <a href="#about" data-scroll class="hover:text-white transition">About</a>
                    <a href="#contact" data-scroll class="hover:text-white transition">Contact</a>
                </div>
            </div>
        </footer>
    </div>

    <script>
        (function() {
            const mobileToggle = document.getElementById('mobileNavToggle');
            const mobileNav = document.getElementById('mobileNav');
            const primaryNav = document.getElementById('primaryNav');
            const navLinks = document.querySelectorAll('a[data-scroll]');

            if (mobileToggle && mobileNav) {
                mobileToggle.addEventListener('click', () => {
                    mobileNav.classList.toggle('hidden');
                });
            }

            const setActiveNav = (targetId) => {
                document.querySelectorAll('.nav-link').forEach(link => {
                    const hash = link.getAttribute('href');
                    if (hash && hash.startsWith('#')) {
                        link.classList.toggle('active', hash === `#${targetId}`);
                    }
                });
            };

            const smoothScroll = (hash) => {
                const el = document.querySelector(hash);
                if (!el) return;
                const top = el.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top, behavior: 'smooth' });
            };

            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    const hash = link.getAttribute('href');
                    if (!hash || !hash.startsWith('#')) return;
                    e.preventDefault();
                    smoothScroll(hash);
                    setActiveNav(hash.substring(1));
                    mobileNav?.classList.add('hidden');
                });
            });

            const sections = document.querySelectorAll('section[id]');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        setActiveNav(entry.target.id);
                    }
                });
            }, { rootMargin: '-50% 0px -40% 0px', threshold: 0.1 });

            sections.forEach(section => observer.observe(section));

            // Highlight Home by default on load
            setActiveNav('home');
        })();
    </script>
</body>
</html>
