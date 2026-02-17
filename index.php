<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool Collect - Professional Web Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00AA55',
                        'primary-light': '#00AFF2',
                        'primary-dark': '#008844',
                        'primary-lighter': '#E6F9F0',
                        'primary-lightest': '#F0FCF6',
                        secondary: '#2c3e50',
                        accent: {
                            yellow: '#EFD600',
                            orange: '#F34D01',
                            magenta: '#C428C9',
                            blue: '#00AFF2'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
        }
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        .hero-section {
            min-height: 80vh;
            background: linear-gradient(135deg, #f0fcf6 0%, #e6f9f0 100%);
        }
        .feature-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-left-color: #00AA55;
        }
        .service-card {
            transition: all 0.3s ease;
        }
        .service-card:hover {
            transform: scale(1.03);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section flex items-center relative overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-primary-lightest via-white to-blue-50"></div>
            <div class="absolute top-0 -left-4 w-96 h-96 bg-primary/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 floating"></div>
            <div class="absolute top-0 -right-4 w-96 h-96 bg-accent-blue/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 floating animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-96 h-96 bg-accent-yellow/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 floating animation-delay-4000"></div>
        </div>
        
        <div class="container mx-auto px-4 py-12 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="text-center md:text-left">
                    <h1 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
                        <span class="bg-gradient-to-r from-primary via-accent-blue to-accent-magenta bg-clip-text text-transparent animate-gradient">
                            Transform Your Digital Presence
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-lg">
                        We create stunning, functional websites that help your business stand out in the digital landscape. 
                        Our team of experts delivers tailored solutions for your unique needs.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="contact.php" class="group relative bg-gradient-to-r from-primary via-cyan to-primary-light text-white font-bold py-4 px-8 rounded-full hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105 transition-all duration-500 text-lg flex items-center justify-center gap-3 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                            <i class="fas fa-bolt relative z-10"></i>
                            <span class="relative z-10">Start Your Project</span>
                            <i class="fas fa-arrow-right relative z-10 group-hover:translate-x-2 transition-transform duration-300"></i>
                        </a>
                        <a href="#services" class="border-2 border-primary text-primary hover:bg-primary hover:text-white font-bold py-4 px-8 rounded-full transition-all duration-300 text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-eye relative z-10"></i>
                            <span>Our Services</span>
                        </a>
                    </div>
                </div>
                <div class="flex justify-center">
                    <div class="relative">
                        <div class="w-80 h-80 bg-gradient-to-br from-primary to-accent-blue rounded-3xl shadow-2xl flex items-center justify-center floating">
                            <div class="bg-white rounded-2xl w-64 h-64 flex items-center justify-center">
                                <div class="text-center">
                                    <i class="fas fa-laptop text-7xl text-primary mb-4"></i>
                                    <h3 class="text-2xl font-bold text-gray-800">Digital Excellence</h3>
                                    <p class="text-gray-600 mt-2">Crafted with precision</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -top-6 -right-6 w-40 h-40 bg-accent-yellow rounded-2xl shadow-xl floating animation-delay-1000"></div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-accent-magenta rounded-2xl shadow-xl floating animation-delay-2000"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4 text-secondary">
                    Why Choose <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">Repo</span>?
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    We offer exceptional services designed to elevate your online presence and drive business growth.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-primary">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-accent-blue rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Fast Delivery</h3>
                    <p class="text-gray-600">
                        We deliver projects on time without compromising quality. Our streamlined process ensures rapid turnaround.
                    </p>
                </div>
                
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-accent-blue">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-blue to-accent-magenta rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Responsive Design</h3>
                    <p class="text-gray-600">
                        Websites that look perfect on all devices, from smartphones to desktops. Mobile-first approach guaranteed.
                    </p>
                </div>
                
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-accent-magenta">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-magenta to-accent-yellow rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">24/7 Support</h3>
                    <p class="text-gray-600">
                        Round-the-clock support to assist you with any queries. We're always here to help your business succeed.
                    </p>
                </div>
                
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-accent-yellow">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-yellow to-orange-500 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">SEO Optimized</h3>
                    <p class="text-gray-600">
                        Built with search engines in mind to improve your visibility and attract more organic traffic.
                    </p>
                </div>
                
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-orange-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Secure & Reliable</h3>
                    <p class="text-gray-600">
                        Enterprise-grade security measures to protect your data and ensure reliable performance.
                    </p>
                </div>
                
                <div class="feature-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg border-l-4 border-red-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Regular Updates</h3>
                    <p class="text-gray-600">
                        Ongoing maintenance and updates to keep your website current and performing optimally.
                    </p>
                </div>
            </div>
        </div>
    </section>

    

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>