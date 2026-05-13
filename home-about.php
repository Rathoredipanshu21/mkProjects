<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #204D3A;
            --accent-orange: #DC9458;
            --text-gray: #555555;
            --light-bg: #F9FBFB;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }

        .about-section {
            width: 100%;
            min-height: 70vh;
            display: flex;
            align-items: center;
            background-color: var(--light-bg);
            padding: 80px 0; /* Balanced padding */
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            padding: 0 20px;
            align-items: center;
        }

        /* Responsive Image Collage */
        .image-collage {
            position: relative;
            height: 450px;
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
        }

        .img-box {
            position: absolute;
            border-radius: 12px; /* Smoother corners */
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .img-main {
            width: 75%;
            height: 350px;
            top: 0;
            left: 0;
            z-index: 2;
        }

        .img-sub {
            width: 65%;
            height: 280px;
            bottom: 0;
            right: 0;
            z-index: 1;
            border: 8px solid white;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Text Content Styling */
        .about-content span {
            color: var(--accent-orange);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 10px;
        }

        .about-content h2 {
            color: var(--primary-green);
            font-size: clamp(1.8rem, 5vw, 2.8rem); /* Fluid typography */
            margin: 0 0 20px 0;
            line-height: 1.2;
        }

        .about-content p {
            color: var(--text-gray);
            line-height: 1.8;
            margin-bottom: 35px;
            font-size: 1.05rem;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .feature-item i {
            color: var(--accent-orange);
            font-size: 1.5rem;
            background: rgba(220, 148, 88, 0.1); /* Subtle background for icons */
            padding: 10px;
            border-radius: 8px;
        }

        .feature-item h4 {
            margin: 0;
            color: var(--primary-green);
            font-size: 1.1rem;
            font-weight: 700;
        }

        .feature-item p {
            font-size: 0.85rem;
            margin: 5px 0 0 0;
            line-height: 1.5;
            color: #666;
        }

        /* --- Full Responsiveness Fixes --- */

        @media (max-width: 992px) {
            .container {
                grid-template-columns: 1fr;
                gap: 50px;
                text-align: center;
            }

            .image-collage {
                height: 420px;
            }

            .feature-item {
                text-align: left; /* Keep icons/text aligned left for readability */
            }
        }

        @media (max-width: 600px) {
            .about-section {
                padding: 60px 0;
            }

            .image-collage {
                height: 300px; /* Reduced height for small phones */
                max-width: 100%;
            }

            .img-main {
                width: 80%;
                height: 220px;
            }

            .img-sub {
                width: 70%;
                height: 180px;
                border-width: 5px;
            }

            .features-grid {
                grid-template-columns: 1fr; /* Single column on mobile */
                gap: 20px;
            }

            .about-content h2 {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>

<section class="about-section">
    <div class="container">
        
        <div class="image-collage" data-aos="fade-right" data-aos-duration="1200">
            <div class="img-box img-sub" data-aos="fade-up" data-aos-delay="300">
                <img src="Assets/road.jpg" alt="Road Infrastructure">
            </div>
            <div class="img-box img-main">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=800" alt="Construction Site">
            </div>
        </div>

        <div class="about-content" data-aos="fade-left" data-aos-duration="1200">
            <span>About MK Projects</span>
            <h2>Leading the Future of Infrastructure</h2>
            <p>
                MK Projects is a premier construction firm dedicated to building the backbone of our communities. 
                With 3 years of industry experience, we specialize in government infrastructure, educational facilities, 
                and modern civic complexes. Our commitment is to quality, safety, and sustainable engineering.
            </p>

            <div class="features-grid">
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="400">
                    <i class="fas fa-road"></i>
                    <div>
                        <h4>Road & Highway</h4>
                        <p>Grade-A road network development and durability.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="500">
                    <i class="fas fa-hospital"></i>
                    <div>
                        <h4>Institutional</h4>
                        <p>Specialized healthcare and educational buildings.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="600">
                    <i class="fas fa-building"></i>
                    <div>
                        <h4>Govt. Offices</h4>
                        <p>Modern administrative hubs and complex designs.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="zoom-in" data-aos-delay="700">
                    <i class="fas fa-hard-hat"></i>
                    <div>
                        <h4>Expert Team</h4>
                        <p>Professional management and precise execution.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        offset: 100,
        disable: window.innerWidth < 768 // Optional: disable animations on very small screens for better performance
    });
</script>

</body>
</html>