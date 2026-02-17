<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Repo</title>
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
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
        }
        .service-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-left-color: #00AA55;
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Services Hero Section -->
    <section class="py-20 bg-gradient-to-br from-primary-lightest to-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-5xl font-black mb-6 text-secondary">
                    <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">
                        Our Services
                    </span>
                </h1>
                <p class="text-xl text-gray-600 mb-10">
                    We offer a comprehensive range of digital solutions designed to help your business thrive in the modern marketplace.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Web Development -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-primary to-accent-blue mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">Web Development</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Custom websites built with cutting-edge technologies to deliver exceptional performance and user experience.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Responsive Design</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Cross-browser Compatibility</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Performance Optimization</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> SEO Best Practices</li>
                    </ul>
                </div>
                
                <!-- UI/UX Design -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-accent-blue to-accent-magenta mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">UI/UX Design</h3>
                    <p class="text-gray-600 text-center mb-6">
                        User-centered designs that create engaging experiences and intuitive navigation for your audience.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Wireframing & Prototyping</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> User Research</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Interaction Design</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Usability Testing</li>
                    </ul>
                </div>
                
                <!-- E-commerce Solutions -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-accent-magenta to-accent-yellow mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">E-commerce</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Complete online store solutions with secure payment processing and inventory management.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Payment Integration</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Inventory Management</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Order Processing</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Customer Management</li>
                    </ul>
                </div>
                
                <!-- Mobile App Development -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-accent-yellow to-orange-500 mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">Mobile Apps</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Native and cross-platform mobile applications for iOS and Android devices.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> iOS & Android Development</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> App Store Optimization</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Push Notifications</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Backend Integration</li>
                    </ul>
                </div>
                
                <!-- Digital Marketing -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-orange-500 to-red-500 mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">Digital Marketing</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Strategic marketing campaigns to increase visibility and drive conversions.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> SEO & SEM</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Social Media Marketing</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Content Strategy</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Analytics & Reporting</li>
                    </ul>
                </div>
                
                <!-- Maintenance & Support -->
                <div class="service-card bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="icon-circle bg-gradient-to-br from-red-500 to-pink-500 mx-auto mb-6 text-white text-3xl">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-center text-secondary mb-4">Maintenance & Support</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Ongoing support and maintenance to keep your digital assets running smoothly.
                    </p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Regular Updates</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Security Monitoring</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> Performance Optimization</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-primary mr-3"></i> 24/7 Technical Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-accent-blue">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-black text-white mb-6">
                Ready to Get Started?
            </h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Contact us today to discuss your project and discover how our services can benefit your business.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php" class="bg-white text-primary font-bold py-4 px-10 rounded-full hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    Contact Us
                </a>
                <a href="about.php" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary font-bold py-4 px-10 rounded-full transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-info-circle"></i>
                    Learn More About Us
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>