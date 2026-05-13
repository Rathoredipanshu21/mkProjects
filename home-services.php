<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Services | Excellence in Infrastructure</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #ffffff;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .text-primary { color: #204D3A; }
        .bg-primary { background-color: #204D3A; }
        .text-accent { color: #DC9458; }
        .bg-accent { background-color: #DC9458; }
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-bottom: 4px solid transparent;
        }
        .service-card:hover {
            transform: translateY(-10px);
            border-bottom: 4px solid #DC9458;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .icon-box {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            background: rgba(32, 77, 58, 0.05);
            color: #204D3A;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>

    <!-- Services Section -->
    <section class="py-16 px-4 md:py-24">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="text-center mb-16" data-aos="fade-up">
                <h6 class="text-accent font-bold uppercase tracking-widest mb-2 text-sm">Our Expertise</h6>
                <h2 class="text-3xl md:text-5xl font-bold text-primary">Comprehensive Construction Solutions</h2>
                <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
                <p class="mt-6 text-gray-600 max-w-2xl mx-auto">
                    From national highways to state-of-the-art hospitals, we bring technical precision and professional integrity to every project.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Service 1 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-box">
                        <i class="fa-solid fa-road"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Road Construction</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        High-durability road networks, urban paving, and highway infrastructure built with precision engineering.
                    </p>
                </div>

                <!-- Service 2 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box">
                        <i class="fa-solid fa-city"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Building Construction</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Full-scale residential and commercial buildings executed with modern architectural standards and safety.
                    </p>
                </div>

                <!-- Service 3 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-box">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Government Projects</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Reliable construction of institutional buildings, ensuring compliance with all government regulations.
                    </p>
                </div>

                <!-- Service 4 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="400">
                    <div class="icon-box">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Hospital Facilities</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Specialized healthcare construction focusing on hygiene standards, patient flow, and technical infrastructure.
                    </p>
                </div>

                <!-- Service 5 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="500">
                    <div class="icon-box">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Government Offices</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Modernizing public service environments with efficient layouts and sustainable office building solutions.
                    </p>
                </div>

                <!-- Service 6 -->
                <div class="service-card p-8 bg-white border border-gray-100 rounded-xl" data-aos="fade-up" data-aos-delay="600">
                    <div class="icon-box">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Tender & Contracting</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Actively accepting and bidding on all types of civil and government tenders with a focus on timely delivery.
                    </p>
                </div>

            </div>

            
        </div>
    </section>

    <!-- AOS Script -->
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