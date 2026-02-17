<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Repo</title>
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
        .project-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .project-image {
            height: 250px;
            background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }
        .filter-btn {
            transition: all 0.3s ease;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #00AA55, #00AFF2);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Portfolio Hero Section -->
    <section class="py-20 bg-gradient-to-br from-primary-lightest to-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-5xl font-black mb-6 text-secondary">
                    <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">
                        Our Portfolio
                    </span>
                </h1>
                <p class="text-xl text-gray-600 mb-10">
                    Explore our collection of successful projects that showcase our expertise and commitment to excellence.
                </p>
                
                <!-- Filter Buttons -->
                <div class="flex flex-wrap justify-center gap-4 mb-12">
                    <button class="filter-btn active bg-gradient-to-r from-primary to-accent-blue text-white px-6 py-3 rounded-full font-bold transition-all duration-300">
                        All Projects
                    </button>
                    <button class="filter-btn bg-white text-gray-700 hover:bg-primary hover:text-white px-6 py-3 rounded-full font-bold transition-all duration-300 border border-gray-200">
                        Web Development
                    </button>
                    <button class="filter-btn bg-white text-gray-700 hover:bg-primary hover:text-white px-6 py-3 rounded-full font-bold transition-all duration-300 border border-gray-200">
                        E-commerce
                    </button>
                    <button class="filter-btn bg-white text-gray-700 hover:bg-primary hover:text-white px-6 py-3 rounded-full font-bold transition-all duration-300 border border-gray-200">
                        Mobile Apps
                    </button>
                    <button class="filter-btn bg-white text-gray-700 hover:bg-primary hover:text-white px-6 py-3 rounded-full font-bold transition-all duration-300 border border-gray-200">
                        UI/UX Design
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">E-commerce</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Online Retail Store</h3>
                        <p class="text-gray-600 mb-4">
                            A fully responsive e-commerce platform with advanced product filtering and seamless checkout experience.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2024</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 2 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image" style="background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">Mobile App</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Fitness Tracking App</h3>
                        <p class="text-gray-600 mb-4">
                            Cross-platform mobile application with workout tracking, nutrition monitoring, and social features.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2024</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 3 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image" style="background: linear-gradient(45deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">Web Development</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Corporate Website</h3>
                        <p class="text-gray-600 mb-4">
                            Modern corporate website with integrated CRM system and dynamic content management.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2023</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 4 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image" style="background: linear-gradient(45deg, #43e97b 0%, #38f9d7 100%);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">SaaS Platform</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Analytics Dashboard</h3>
                        <p class="text-gray-600 mb-4">
                            Real-time analytics dashboard with customizable widgets and automated reporting features.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2023</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 5 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image" style="background: linear-gradient(45deg, #fa709a 0%, #fee140 100%);">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">Restaurant Booking</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Reservation System</h3>
                        <p class="text-gray-600 mb-4">
                            Complete online reservation system with table management and customer loyalty program.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2023</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 6 -->
                <div class="project-card bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="project-image" style="background: linear-gradient(45deg, #5ee7df 0%, #b490ca 100%);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="p-6">
                        <span class="inline-block bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold mb-3">Education</span>
                        <h3 class="text-xl font-bold text-secondary mb-2">Learning Management</h3>
                        <p class="text-gray-600 mb-4">
                            Online learning platform with course creation tools, progress tracking, and certification system.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">2022</span>
                            <a href="#" class="text-primary hover:text-accent-blue font-semibold flex items-center">
                                View Case Study <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div class="p-8 rounded-3xl bg-white shadow-lg">
                    <div class="text-5xl font-black text-primary mb-4">50+</div>
                    <h3 class="text-xl font-bold text-secondary">Projects</h3>
                    <p class="text-gray-600">Successfully delivered</p>
                </div>
                
                <div class="p-8 rounded-3xl bg-white shadow-lg">
                    <div class="text-5xl font-black text-primary mb-4">25+</div>
                    <h3 class="text-xl font-bold text-secondary">Clients</h3>
                    <p class="text-gray-600">Worldwide</p>
                </div>
                
                <div class="p-8 rounded-3xl bg-white shadow-lg">
                    <div class="text-5xl font-black text-primary mb-4">98%</div>
                    <h3 class="text-xl font-bold text-secondary">Satisfaction</h3>
                    <p class="text-gray-600">Rate</p>
                </div>
                
                <div class="p-8 rounded-3xl bg-white shadow-lg">
                    <div class="text-5xl font-black text-primary mb-4">3+</div>
                    <h3 class="text-xl font-bold text-secondary">Years</h3>
                    <p class="text-gray-600">Experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4 text-secondary">
                    Client <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">Testimonials</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Hear what our clients have to say about working with us.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="text-yellow-400 text-2xl mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "Working with Repo was a game-changer for our business. They delivered our e-commerce site ahead of schedule and exceeded our expectations."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary to-accent-blue rounded-full flex items-center justify-center text-white font-bold mr-4">
                            JD
                        </div>
                        <div>
                            <div class="font-bold text-secondary">John Davis</div>
                            <div class="text-gray-600 text-sm">CEO, TechSolutions Inc.</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="text-yellow-400 text-2xl mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "The team at Repo transformed our online presence with a beautiful, functional website that perfectly represents our brand."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-accent-blue to-accent-magenta rounded-full flex items-center justify-center text-white font-bold mr-4">
                            SP
                        </div>
                        <div>
                            <div class="font-bold text-secondary">Sarah Peterson</div>
                            <div class="text-gray-600 text-sm">Marketing Director, StyleHub</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-primary-lightest to-white p-8 rounded-3xl shadow-lg">
                    <div class="text-yellow-400 text-2xl mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic">
                        "Their attention to detail and commitment to quality is remarkable. The mobile app they developed for us has increased engagement by 200%."
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-accent-magenta to-accent-yellow rounded-full flex items-center justify-center text-white font-bold mr-4">
                            MR
                        </div>
                        <div>
                            <div class="font-bold text-secondary">Michael Roberts</div>
                            <div class="text-gray-600 text-sm">Founder, FitnessFirst</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-accent-blue">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-black text-white mb-6">
                Interested in Working With Us?
            </h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Let's discuss your next project and see how we can bring your vision to life.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php" class="bg-white text-primary font-bold py-4 px-10 rounded-full hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    Start Your Project
                </a>
                <a href="about.php" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary font-bold py-4 px-10 rounded-full transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-info-circle"></i>
                    Learn About Us
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>