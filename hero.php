<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <style>
        :root {
            --primary-green: #204D3A;
            --accent-orange: #DC9458;
            --pure-white: #FFFFFF;
            --text-dark: #333333;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--pure-white);
            overflow-x: hidden;
        }

        /* Hero Section Wrapper */
        .hero-slider {
            width: 100%;
            height: 80vh; 
            position: relative;
            background: #eee;
        }

        /* Individual Slide */
        .slide-item {
            height: 70vh;
            position: relative;
            background-size: cover;
            background-position: center;
            display: flex !important;
            align-items: center;
        }

        /* Responsive Overlay */
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0.95) 35%, rgba(255,255,255,0.1) 100%);
        }

        /* Content Styling */
        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 700px;
            padding: 0 5%;
            margin-left: 5%;
        }

        .hero-content span {
            color: var(--accent-orange);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: clamp(0.75rem, 2vw, 0.9rem);
            display: block;
            margin-bottom: 10px;
        }

        .hero-content h1 {
            color: var(--primary-green);
            font-size: clamp(1.8rem, 5vw, 3.2rem);
            line-height: 1.1;
            margin: 0 0 15px 0;
            font-weight: 800;
        }

        .hero-content p {
            color: var(--text-dark);
            font-size: clamp(0.95rem, 2vw, 1.15rem);
            margin-bottom: 25px;
            line-height: 1.6;
            max-width: 550px;
        }

        /* Modern Feature List */
        .hero-features {
            list-style: none;
            padding: 0;
            margin: 0 0 30px 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            max-width: 500px;
        }

        .hero-features li {
            font-size: clamp(0.8rem, 1.5vw, 0.95rem);
            color: #555;
            display: flex;
            align-items: center;
        }

        .hero-features li::before {
            content: "•";
            color: var(--accent-orange);
            margin-right: 8px;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .btn-primary {
            background-color: var(--accent-orange);
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 0.95rem;
            text-align: center;
        }

        .btn-primary:hover {
            background-color: var(--primary-green);
            transform: translateY(-2px);
        }

        /* Responsive Fixes for Arrows & Dots */
        .slick-prev, .slick-next {
            z-index: 10;
            width: 40px;
            height: 40px;
        }
        .slick-prev { left: 15px; }
        .slick-next { right: 15px; }
        
        .slick-prev:before, .slick-next:before {
            color: var(--primary-green);
            font-size: 30px;
            opacity: 0.7;
        }

        .slick-dots {
            bottom: 20px;
        }

        /* Mobile Adjustments (Phones) */
        @media (max-width: 600px) {
            .hero-slider, .slide-item {
                height: 75vh;
            }
            .slide-overlay {
                background: rgba(255,255,255,0.85); /* Solid overlay for mobile readability */
            }
            .hero-content {
                margin-left: 0;
                padding: 0 20px;
                text-align: center;
            }
            .hero-features {
                margin: 0 auto 25px auto;
                grid-template-columns: 1fr;
            }
            .hero-content p {
                margin-left: auto;
                margin-right: auto;
            }
            .slick-prev, .slick-next {
                display: none !important; /* Hide arrows on small mobile to avoid clutter */
            }
        }

        /* Tablet Adjustments */
        @media (min-width: 601px) and (max-width: 1024px) {
            .hero-content {
                max-width: 80%;
            }
        }
    </style>
</head>
<body>

<section class="hero-slider">
    <div class="slide-item" style="background-image: url('Assets/road.jpg');">
        <div class="slide-overlay"></div>
        <div class="hero-content">
            <span>Engineering Excellence</span>
            <h1>Road & Highway</h1>
            <p>Grade-A government road infrastructure development designed for maximum durability and regional connectivity.</p>
            <ul class="hero-features">
                <li>National Highways</li>
                <li>Expressways</li>
                <li>Urban Bridges</li>
                <li>Asphalt Paving</li>
            </ul>
            <a href="#" class="btn-primary">View Projects</a>
        </div>
    </div>

    <div class="slide-item" style="background-image: url('Assets/hospital.jpg');">
        <div class="slide-overlay"></div>
        <div class="hero-content">
            <span>Public Welfare</span>
            <h1>Hospitals & Schools</h1>
            <p>Specialized institutional and healthcare construction focused on modern safety standards and community needs.</p>
            <ul class="hero-features">
                <li>Multi-Specialty Labs</li>
                <li>Smart Classrooms</li>
                <li>Green Campuses</li>
                <li>Safety Compliant</li>
            </ul>
            <a href="#" class="btn-primary">Our Expertise</a>
        </div>
    </div>

    <div class="slide-item" style="background-image: url('Assets/civic.jpg');">
        <div class="slide-overlay"></div>
        <div class="hero-content">
            <span>Civic Infrastructure</span>
            <h1>Govt. Offices</h1>
            <p>Constructing sustainable administrative complexes and secretariats that define the future of modern governance.</p>
            <ul class="hero-features">
                <li>Eco-Friendly Design</li>
                <li>IT-Ready Hubs</li>
                <li>High-Security Layouts</li>
                <li>Public Plazas</li>
            </ul>
            <a href="#" class="btn-primary">Learn More</a>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
    $(document).ready(function(){
        $('.hero-slider').slick({
            dots: true,
            infinite: true,
            speed: 1000,
            fade: true,
            cssEase: 'linear',
            autoplay: true,
            autoplaySpeed: 3000, // Changes every 3 seconds
            arrows: true,
            pauseOnHover: false,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        arrows: false // Disable arrows on mobile for cleaner UI
                    }
                }
            ]
        });
    });
</script>

</body>
</html>