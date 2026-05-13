<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | MK Projects - Construction Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .text-primary { color: #204D3A; }
        .bg-primary { background-color: #204D3A; }
        .text-accent { color: #DC9458; }
        .bg-accent { background-color: #DC9458; }
        
        .contact-hero {
            background: linear-gradient(rgba(32, 77, 58, 0.9), rgba(32, 77, 58, 0.9)), 
                        url('https://images.unsplash.com/photo-1534536281715-e28d76689b4d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        .form-input:focus {
            border-color: #DC9458;
        }
    </style>
</head>
<body class="bg-white">

    <?php include 'navbar.php'; ?>

    <section class="contact-hero h-[40vh] flex items-center justify-center text-center px-4">
        <div data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">Get In Touch</h1>
            <p class="text-gray-300 max-w-xl mx-auto">Have a project in Dhanbad or beyond? Our team is ready to provide expert consultation for your construction needs.</p>
        </div>
    </section>

    <section class="py-16 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="p-8 bg-gray-50 rounded-2xl text-center shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-location-dot text-accent text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">Our Location</h3>
                <p class="text-gray-600">Dhanbad, Jharkhand, India</p>
            </div>

            <div class="p-8 bg-gray-50 rounded-2xl text-center shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-phone text-primary text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">Call Us</h3>
                <p class="text-gray-600">+91 98765 43210</p>
            </div>

            <div class="p-8 bg-gray-50 rounded-2xl text-center shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-envelope text-accent text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">Email Us</h3>
                <p class="text-gray-600">info@mkprojects.com</p>
            </div>

        </div>
    </section>

    <section class="py-12 px-6 bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <div data-aos="fade-right">
                <h2 class="text-3xl font-bold text-primary mb-6">Send Us a Message</h2>
                <form action="process-contact.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="text" name="name" placeholder="Your Name" class="form-input" required>
                        <input type="email" name="email" placeholder="Your Email" class="form-input" required>
                    </div>
                    <input type="text" name="subject" placeholder="Subject" class="form-input" required>
                    <textarea name="message" rows="5" placeholder="Project Details" class="form-input" required></textarea>
                    <button type="submit" class="bg-primary hover:bg-primary/90 text-white font-bold py-4 px-10 rounded-lg transition-all w-full md:w-auto">
                        Send Inquiry
                    </button>
                </form>
            </div>

            <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 h-[450px]" data-aos="fade-left">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116834.009777949!2d86.35327249726563!3d23.795752100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f6bc9dad417d4d%3A0x23f719488a067332!2sDhanbad%2C%20Jharkhand!5e0!3m2!1sen!2sin!4v1715160000000!5m2!1sen!2sin" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>