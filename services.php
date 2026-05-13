<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Excellence in Construction</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-bg {
            background: linear-gradient(rgba(32, 77, 58, 0.85), rgba(32, 77, 58, 0.85)), 
                        url('Assets/3.jpg');
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
        }
        .text-primary { color: #204D3A; }
        .bg-primary { background-color: #204D3A; }
        .text-accent { color: #DC9458; }
        .bg-accent { background-color: #DC9458; }
        
        /* Custom underline animation */
        .hover-underline {
            position: relative;
        }
        .hover-underline::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #DC9458;
            transition: width 0.3s ease;
        }
        .hover-underline:hover::after {
            width: 100%;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="hero-bg h-[60vh] flex items-center justify-center text-center px-4">
        <div data-aos="zoom-in" data-aos-duration="1200">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4">Our Professional Services</h1>
            <nav class="flex justify-center space-x-3 text-sm md:text-base font-medium">
                <a href="index.php" class="text-gray-300 hover:text-accent transition">Home</a>
                <span class="text-accent text-xl mt-[-4px]">&gt;</span>
                <span class="text-white">Services</span>
            </nav>
        </div>
    </div>

    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto text-center px-6" data-aos="fade-up">
            <h2 class="text-2xl md:text-4xl font-bold text-primary mb-6">Building The Future, Restoring The Past</h2>
            <p class="text-gray-600 text-lg leading-relaxed">
                With decades of experience in civil engineering and infrastructure development, we provide 
                end-to-end solutions. Our commitment to quality, safety, and innovation ensures that 
                every brick laid and every road paved stands the test of time.
            </p>
        </div>
    </section>

    <div class="bg-white">
        <?php 
            /* Note: Since home-services.php is a full HTML page, 
               in a real production environment you would typically separate 
               the "content" from the "boilerplate". 
               But for this request, we include it directly.
            */
            include 'home-services.php'; 
        ?>
    </div>

    <section class="py-20 bg-primary text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h6 class="text-accent font-bold uppercase tracking-widest mb-4">Why Choose Our Expertise?</h6>
                    <h2 class="text-3xl md:text-4xl font-bold mb-8 leading-tight">We Deliver Projects with Unmatched Precision & Safety Standards</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-accent/20 p-3 rounded-lg">
                                <i class="fa-solid fa-check text-accent text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-semibold">Strict Compliance</h4>
                                <p class="text-gray-300 text-sm mt-1">We adhere to all ISO certifications and local government safety regulations without compromise.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="bg-accent/20 p-3 rounded-lg">
                                <i class="fa-solid fa-clock text-accent text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-semibold">On-Time Delivery</h4>
                                <p class="text-gray-300 text-sm mt-1">Our project management team uses advanced scheduling tools to ensure zero delays.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="bg-accent/20 p-3 rounded-lg">
                                <i class="fa-solid fa-leaf text-accent text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-semibold">Sustainable Methods</h4>
                                <p class="text-gray-300 text-sm mt-1">Utilizing eco-friendly materials and energy-efficient designs in all our modern constructions.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative" data-aos="fade-left">
                    <div class="rounded-2xl overflow-hidden border-8 border-white/10">
                        <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Construction Site" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-accent p-6 rounded-xl shadow-2xl hidden md:block" data-aos="zoom-in" data-aos-delay="400">
                        <p class="text-4xl font-black">25+</p>
                        <p class="text-sm font-bold uppercase">Years of Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 text-center" data-aos="fade-up">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-primary mb-4">Have a Project in Mind?</h2>
            <p class="text-gray-600 mb-8">We are open for new tenders and private contracts. Let's build something extraordinary together.</p>
            <a href="contact.php" class="bg-accent hover:bg-opacity-90 text-white font-bold py-4 px-10 rounded-full transition-all transform hover:scale-105 inline-block shadow-lg">
                Contact Our Team
            </a>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            disable: 'mobile' // Optional: improves performance on small devices
        });
    </script>
</body>
</html>a