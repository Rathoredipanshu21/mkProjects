<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | MK Projects - Excellence in Construction</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }
        .text-primary { color: #204D3A; }
        .bg-primary { background-color: #204D3A; }
        .text-accent { color: #DC9458; }
        .bg-accent { background-color: #DC9458; }
        
        .about-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('Assets/7.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-white">

    <?php include 'navbar.php'; ?>

    <section class="about-hero h-[50vh] md:h-[60vh] flex items-center justify-center text-center px-4">
        <div data-aos="fade-down" data-aos-duration="1000">
            <h1 class="text-4xl md:text-7xl font-black text-white mb-4 uppercase tracking-tighter">About MK Projects</h1>
            <div class="flex items-center justify-center space-x-4 text-accent font-bold">
                <a href="index.php" class="hover:text-white transition">Home</a>
                <span class="text-white">/</span>
                <span class="text-white underline underline-offset-8 decoration-accent">About Us</span>
            </div>
        </div>
    </section>

    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <h6 class="text-accent font-bold uppercase tracking-widest mb-2">Since 1998</h6>
                    <h2 class="text-3xl md:text-5xl font-bold text-primary mb-6">Leading The Way In Modern Infrastructure</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        MK Projects is a premier construction and civil engineering firm dedicated to transforming landscapes and building sustainable futures. Specialized in high-durability road networks, government institutional buildings, and specialized healthcare facilities, we pride ourselves on technical precision.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Our team of experts works tirelessly to ensure that every project—from urban paving to national highways—meets the highest standards of safety and professional integrity.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="border-l-4 border-accent pl-4">
                            <h3 class="text-2xl font-bold text-primary">500+</h3>
                            <p class="text-gray-500 text-sm">Projects Delivered</p>
                        </div>
                        <div class="border-l-4 border-accent pl-4">
                            <h3 class="text-2xl font-bold text-primary">100%</h3>
                            <p class="text-gray-500 text-sm">Safety Record</p>
                        </div>
                    </div>
                </div>
                <div class="relative" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1541976590-713941681591?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="rounded-2xl shadow-2xl" alt="MK Projects Site">
                    <div class="absolute -bottom-6 -right-6 bg-primary text-white p-8 rounded-2xl hidden md:block">
                        <i class="fa-solid fa-quote-left text-accent text-3xl mb-4"></i>
                        <p class="italic text-sm">"Quality is not an act, <br> it is a habit."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-primary">Our Core Foundation</h2>
                <div class="w-20 h-1 bg-accent mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-xl card-hover border border-gray-100 text-center" data-aos="zoom-in" data-aos-delay="100">
                    <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-bullseye text-accent text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Our Mission</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        To deliver high-quality construction solutions that exceed client expectations through innovation, integrity, and superior craftsmanship.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-xl card-hover border border-gray-100 text-center" data-aos="zoom-in" data-aos-delay="200">
                    <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-eye text-primary text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Our Vision</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        To be the most trusted name in the construction industry, known for building landmarks that serve generations to come.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-xl card-hover border border-gray-100 text-center" data-aos="zoom-in" data-aos-delay="300">
                    <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-expand text-accent text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Our Scope</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        From road infrastructure and highway paving to specialized government offices and healthcare facilities across the nation.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto overflow-hidden">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="w-full md:w-1/2" data-aos="fade-right">
                    <img src="Assets/civic.jpg" class="rounded-3xl shadow-xl" alt="Infrastructure Detail">
                </div>
                <div class="w-full md:w-1/2" data-aos="fade-left">
                    <h2 class="text-3xl font-bold text-primary mb-6 text-center md:text-left">Committed to Excellence</h2>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-accent"></i>
                            <span class="text-gray-700 font-medium">Expert Project Management</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-accent"></i>
                            <span class="text-gray-700 font-medium">Advanced Technical Equipment</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-accent"></i>
                            <span class="text-gray-700 font-medium">Transparent Tendering Process</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-accent"></i>
                            <span class="text-gray-700 font-medium">Eco-friendly Construction Practices</span>
                        </li>
                    </ul>
                    <p class="mt-8 text-gray-600 leading-relaxed">
                        At MK Projects, we believe that construction is more than just concrete and steel; it's about providing the foundation for progress. Whether we are building a state-of-the-art hospital or a simple urban road, our focus remains on long-term value.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>
</body>
</html>