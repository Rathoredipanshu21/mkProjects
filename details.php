<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Infrastructure Solutions | Lead Construction</title>
    
    <!-- External Dependencies -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Base Styling & Color Variables */
        :root {
            --primary: #204D3A;
            --accent: #DC9458;
            --bg-light: #ffffff;
        }

        body {
            background-color: var(--bg-light);
            overflow-x: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #333;
        }

        /* Prevent horizontal overflow strictly */
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        /* Custom Utility Classes */
        .text-primary { color: var(--primary); }
        .bg-primary { background-color: var(--primary); }
        .text-accent { color: var(--accent); }
        .bg-accent { background-color: var(--accent); }
        .border-accent { border-color: var(--accent); }

        /* Animation & Hover Effects */
        .glass-card {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .glass-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(32, 77, 58, 0.15);
        }

        .icon-circle {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(32, 77, 58, 0.08);
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }

        .glass-card:hover .icon-circle {
            background: var(--accent);
            color: white;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* No Italics as requested */
        * { font-style: normal !important; }
    </style>
</head>
<body>


    <!-- Hero Section -->
    <header class="relative bg-primary py-24 md:py-32 px-6 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                <rect width="100" height="100" fill="url(#grid)" />
            </svg>
        </div>
        <div class="max-w-5xl mx-auto text-center relative z-10" data-aos="zoom-out">
            <h1 class="text-4xl md:text-7xl font-extrabold text-white leading-tight">
                Mastery in <span class="text-accent">Infrastructure</span> & Civil Engineering
            </h1>
            <p class="mt-8 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto font-light leading-relaxed">
                From national highways to specialized hospital wings, we build the foundations of a modern society with precision and integrity.
            </p>
        </div>
    </header>

    <!-- Experience / Stats Section -->
    <section id="about" class="py-12 bg-white px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-4xl font-bold text-primary">150+</h3>
                    <p class="text-sm uppercase tracking-widest text-accent font-semibold mt-2">Projects Completed</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-4xl font-bold text-primary">15+</h3>
                    <p class="text-sm uppercase tracking-widest text-accent font-semibold mt-2">Years Experience</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-4xl font-bold text-primary">500k+</h3>
                    <p class="text-sm uppercase tracking-widest text-accent font-semibold mt-2">Sq. Ft Constructed</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-4xl font-bold text-primary">A+</h3>
                    <p class="text-sm uppercase tracking-widest text-accent font-semibold mt-2">Safety Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Infrastructure Services -->
    <section id="infrastructure" class="py-20 bg-gray-50 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-left" data-aos="fade-right">
                <h2 class="text-3xl md:text-5xl font-bold text-primary mb-4">Infrastructure Expertise</h2>
                <div class="w-20 h-2 bg-accent rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1: Road -->
                <div class="glass-card p-8 rounded-2xl" data-aos="fade-up">
                    <div class="icon-circle"><i class="fa-solid fa-road"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Highway & Road Networks</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">High-performance asphalt paving, expressway engineering, and smart traffic management systems integration for national connectivity.</p>
                </div>

                <!-- Card 2: Bridge -->
                <div class="glass-card p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-circle"><i class="fa-solid fa-bridge"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Bridge & Flyover Engineering</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Specialized structural design and construction of overpasses and bridges using reinforced concrete and steel pre-fabrication.</p>
                </div>

                <!-- Card 3: Water -->
                <div class="glass-card p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-circle"><i class="fa-solid fa-droplet"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Public Utilities & Irrigation</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Developing large-scale drainage systems, water treatment plants, and civic irrigation pipelines for municipal bodies.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Commercial & Government Section -->
    <section id="commercial" class="py-20 bg-white px-6">
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-right flex flex-col items-end" data-aos="fade-left">
                <h2 class="text-3xl md:text-5xl font-bold text-primary mb-4">Architectural Excellence</h2>
                <div class="w-20 h-2 bg-accent rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 4: Govt Office -->
                <div class="glass-card p-8 rounded-2xl border-l-4 border-l-accent" data-aos="fade-up">
                    <div class="icon-circle"><i class="fa-solid fa-building-columns"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Government Administrative Hubs</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Constructing high-security, multi-functional government offices and state headquarters designed for long-term utility.</p>
                </div>

                <!-- Card 5: Hospital -->
                <div class="glass-card p-8 rounded-2xl border-l-4 border-l-accent" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-circle"><i class="fa-solid fa-hospital-user"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Medical & Research Facilities</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Precision construction for hospital environments including clean rooms, ICU wings, and specialized lab installations.</p>
                </div>

                <!-- Card 6: Housing -->
                <div class="glass-card p-8 rounded-2xl border-l-4 border-l-accent" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-circle"><i class="fa-solid fa-house-chimney-window"></i></div>
                    <h4 class="text-xl font-bold text-primary mb-3">Residential Complexes</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">From gated communities to urban high-rises, we deliver premium living spaces with top-tier finishing and amenities.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tenders & Contracting Section -->
    <section id="tenders" class="py-20 bg-primary text-white px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h6 class="text-accent font-bold uppercase tracking-widest mb-4">Contract Management</h6>
                <h2 class="text-4xl md:text-5xl font-bold mb-8">We Accept All Government & Private Tenders</h2>
                <p class="text-gray-300 mb-8 leading-relaxed">
                    Our organization is registered and verified for major public sector contracts. We provide comprehensive bid preparation and execution strategies for:
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-accent"></i> National Highway Authority Tenders
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-accent"></i> Municipal Smart City Development
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-accent"></i> Institutional Renovation Projects
                    </li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4" data-aos="zoom-in">
                <div class="bg-white/10 p-8 rounded-xl backdrop-blur-sm border border-white/10 flex flex-col items-center">
                    <i class="fa-solid fa-file-contract text-3xl text-accent mb-4"></i>
                    <span class="text-xs uppercase font-bold text-center">Bidding Expertise</span>
                </div>
                <div class="bg-white/10 p-8 rounded-xl backdrop-blur-sm border border-white/10 flex flex-col items-center mt-8">
                    <i class="fa-solid fa-users-gear text-3xl text-accent mb-4"></i>
                    <span class="text-xs uppercase font-bold text-center">Management</span>
                </div>
                <div class="bg-white/10 p-8 rounded-xl backdrop-blur-sm border border-white/10 flex flex-col items-center">
                    <i class="fa-solid fa-shield-halved text-3xl text-accent mb-4"></i>
                    <span class="text-xs uppercase font-bold text-center">Security Clearances</span>
                </div>
                <div class="bg-white/10 p-8 rounded-xl backdrop-blur-sm border border-white/10 flex flex-col items-center mt-8">
                    <i class="fa-solid fa-clock-rotate-left text-3xl text-accent mb-4"></i>
                    <span class="text-xs uppercase font-bold text-center">On-Time Handover</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="py-24 bg-white px-6 text-center">
        <div class="max-w-3xl mx-auto" data-aos="flip-up">
            <h2 class="text-3xl md:text-5xl font-bold text-primary mb-6">Build the Future With Us</h2>
            <p class="text-gray-600 mb-10">We are ready to provide the technical muscle and professional oversight your next infrastructure project requires.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <button class="bg-primary text-white px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-primary/20 transition-all">START PROJECT</button>
                <button class="border-2 border-primary text-primary px-10 py-4 rounded-full font-bold hover:bg-primary/5 transition-all">VIEW PORTFOLIO</button>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            once: true,
            offset: 120
        });
    </script>
</body>
</html>