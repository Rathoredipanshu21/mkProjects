<?php
// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// MK PROJECTS Navigation Items
$nav_items = [
    'Home' => 'index',
    'About' => 'about',
    'Services' => 'services',
    'Projects' => 'gallery',
    'Teams' => 'teams',
    'Contact' => 'contact'
];

// Business Details
$email = 'info@mkprojects.com';
$phone = '+91-9876543210';
$address = 'Your Construction Site, India';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MK PROJECTS - Complete Construction Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --mk-dark-green: #204D3A;
            --mk-orange: #DC9458;
            --mk-white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* --- TOP BAR --- */
        .mk-topbar {
            background-color: var(--mk-dark-green);
            color: var(--mk-white);
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* --- STICKY NAVIGATION --- */
        .mk-navbar-wrapper {
            background-color: var(--mk-white);
            transition: all 0.4s ease;
            z-index: 1000;
            width: 100%;
            border-bottom: 3px solid var(--mk-dark-green);
        }

        .mk-fixed-active {
            position: fixed;
            top: 0; 
            left: 0; 
            right: 0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background-color: rgba(255, 255, 255, 0.98);
        }

        /* --- LOGO & SLOGAN STYLE --- */
        .mk-slogan {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.08em;
            display: flex;
            align-items: center;
            gap: 4px;
            color: #555;
            font-size: 9px; /* Reduced for better mobile fit */
            text-transform: uppercase;
            font-weight: 700;
            white-space: nowrap;
        }

        @media (min-width: 1024px) {
            .mk-slogan { font-size: 11px; gap: 8px; }
        }

        .mk-chevron {
            color: var(--mk-orange);
            font-size: 10px;
            font-weight: 900;
            display: flex;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .mk-chevron { font-size: 14px; }
        }

        /* --- NAVIGATION LINKS --- */
        .mk-nav-link {
            color: #333;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 8px 12px; /* Reduced padding */
            text-transform: uppercase;
            transition: 0.3s;
            position: relative;
        }

        .mk-nav-link:hover, .mk-nav-active {
            color: var(--mk-orange);
        }

        /* --- BUTTONS --- */
        .mk-btn-enquire {
            background-color: var(--mk-dark-green);
            color: white;
            padding: 8px 20px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.8rem;
            transition: all 0.3s;
            text-transform: uppercase;
            border: 2px solid var(--mk-dark-green);
        }

        .mk-btn-enquire:hover {
            background-color: transparent;
            color: var(--mk-dark-green);
        }

        /* --- MOBILE MENU --- */
        #mobile-menu {
            transition: max-height 0.5s ease-in-out;
            max-height: 0;
            overflow: hidden;
        }

        #mobile-menu.open {
            max-height: 500px;
        }

        @media (max-width: 1400px) {
            .mk-nav-link { font-size: 0.82rem; padding: 8px 8px; }
        }
    </style>
</head>
<body>

    <div class="mk-topbar py-1.5 hidden lg:block border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex gap-8">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-phone-volume text-[#DC9458]"></i> 
                    <span class="tracking-wider"><?php echo $phone; ?></span>
                </span>
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-[#DC9458]"></i> <?php echo $email; ?>
                </span>
            </div>
            <div class="flex items-center gap-5">
                <span class="text-[10px] uppercase tracking-widest opacity-70">Follow Us:</span>
                <a href="#" class="hover:text-[#DC9458] transition"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="hover:text-[#DC9458] transition"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#" class="hover:text-[#DC9458] transition"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <nav id="mk-navbar" class="mk-navbar-wrapper">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 h-[70px] lg:h-[90px] flex justify-between items-center">
            
            <div class="flex-shrink-0">
                <a href="index" class="flex items-center gap-2 lg:gap-4">
                    <img src="Assets/logo.png" alt="MK Projects Logo" class="h-10 lg:h-16 w-auto">
                    <div class="block">
                        <h1 class="text-lg lg:text-3xl font-black text-[#204D3A] leading-none tracking-tighter">MK <span class="text-[#DC9458]">PROJECTS</span></h1>
                        <div class="mk-slogan mt-1">
                            <span class="mk-chevron">
                                <i class="fa-solid fa-angles-right"></i>
                            </span>
                            COMPLETE CONSTRUCTION SOLUTIONS
                            <span class="mk-chevron">
                                <i class="fa-solid fa-angles-left"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="hidden lg:flex items-center gap-2">
                <div class="flex items-center border-r border-gray-200 pr-4 mr-4">
                    <?php foreach ($nav_items as $title => $url): 
                        $isActive = ($url === $current_page) || ($current_page === '' && $url === 'index'); 
                    ?>
                        <a href="<?php echo $url; ?>" class="mk-nav-link <?php echo $isActive ? 'mk-nav-active' : ''; ?>">
                            <?php echo $title; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <a href="contact" class="mk-btn-enquire">
                    ENQUIRE NOW
                </a>
            </div>

            <div class="lg:hidden">
                <button id="menu-toggle" class="text-2xl text-[#204D3A] p-2 focus:outline-none">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="lg:hidden bg-white border-t border-gray-100 shadow-2xl">
            <div class="p-4 space-y-1">
                <?php foreach ($nav_items as $title => $url): ?>
                    <a href="<?php echo $url; ?>" class="block py-3 px-4 rounded-lg font-bold text-[#204D3A] hover:bg-[#204D3A] hover:text-white transition-all duration-300">
                        <?php echo $title; ?>
                    </a>
                <?php endforeach; ?>
                
                <div class="grid grid-cols-1 gap-3 pt-4 border-t border-gray-100">
                    <a href="contact" class="text-center py-3 bg-[#DC9458] rounded-lg font-bold text-white shadow-lg">
                        ENQUIRE NOW
                    </a>
                    <div class="text-center py-3 bg-[#204D3A] rounded-lg text-white font-bold">
                        <i class="fa-solid fa-phone-flip mr-2 text-[#DC9458]"></i> <?php echo $phone; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <script>
        const nav = document.getElementById('mk-navbar');
        const btn = document.getElementById('menu-toggle');
        const menu = document.getElementById('mobile-menu');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                nav.classList.add('mk-fixed-active');
            } else {
                nav.classList.remove('mk-fixed-active');
            }
        });

        btn.addEventListener('click', () => {
            menu.classList.toggle('open');
            const icon = btn.querySelector('i');
            if(menu.classList.contains('open')) {
                icon.classList.replace('fa-bars-staggered', 'fa-xmark');
            } else {
                icon.classList.replace('fa-xmark', 'fa-bars-staggered');
            }
        });
    </script>
</body>
</html>