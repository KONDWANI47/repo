<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Repo</title>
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
        .team-member {
            transition: all 0.3s ease;
        }
        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .stat-card {
            background: linear-gradient(135deg, #f0fcf6 0%, #e6f9f0 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- About Hero Section -->
    <section class="py-20 bg-gradient-to-br from-primary-lightest to-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl font-black mb-6 text-secondary">
                        <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">
                            About <span class="font-black">Repo</span>
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-6">
                        We are a passionate team of digital creators dedicated to building exceptional web experiences that drive business growth.
                    </p>
                    <p class="text-gray-600 mb-8">
                        Founded with the vision to bridge the gap between innovative design and robust development, we've been helping businesses establish a strong digital presence since our inception.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="stat-card px-6 py-4 rounded-2xl shadow-md">
                            <div class="text-3xl font-black text-primary">50+</div>
                            <div class="text-gray-600">Projects Completed</div>
                        </div>
                        <div class="stat-card px-6 py-4 rounded-2xl shadow-md">
                            <div class="text-3xl font-black text-primary">25+</div>
                            <div class="text-gray-600">Happy Clients</div>
                        </div>
                        <div class="stat-card px-6 py-4 rounded-2xl shadow-md">
                            <div class="text-3xl font-black text-primary">3+</div>
                            <div class="text-gray-600">Years Experience</div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center">
                    <div class="relative">
                        <div class="w-80 h-80 bg-gradient-to-br from-primary to-accent-blue rounded-3xl shadow-2xl flex items-center justify-center floating">
                            <div class="bg-white rounded-2xl w-64 h-64 flex items-center justify-center">
                                <div class="text-center">
                                    <i class="fas fa-users text-7xl text-primary mb-4"></i>
                                    <h3 class="text-2xl font-bold text-gray-800">Team Collaboration</h3>
                                    <p class="text-gray-600 mt-2">Excellence in teamwork</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -top-6 -right-6 w-32 h-32 bg-accent-yellow rounded-2xl shadow-xl floating animation-delay-1000"></div>
                        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-accent-magenta rounded-2xl shadow-xl floating animation-delay-2000"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4 text-secondary">
                    Our <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">Mission</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    To empower businesses with cutting-edge digital solutions that enhance their online presence and drive sustainable growth.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary to-accent-blue rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-6">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-4">Innovation</h3>
                    <p class="text-gray-600">
                        We constantly explore new technologies and creative solutions to keep your business ahead of the competition.
                    </p>
                </div>
                
                <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white">
                    <div class="w-20 h-20 bg-gradient-to-br from-accent-blue to-accent-magenta rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-6">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-4">Partnership</h3>
                    <p class="text-gray-600">
                        We believe in building long-term relationships with our clients, becoming an extension of their team.
                    </p>
                </div>
                
                <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white">
                    <div class="w-20 h-20 bg-gradient-to-br from-accent-magenta to-accent-yellow rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-6">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-4">Excellence</h3>
                    <p class="text-gray-600">
                        We maintain the highest standards in everything we do, delivering quality that exceeds expectations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4 text-secondary">
                    Meet Our <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">Team</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    A diverse group of talented professionals united by a passion for creating exceptional digital experiences.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="team-member bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-primary to-accent-blue flex items-center justify-center">
                        <i class="fas fa-user text-8xl text-white opacity-20"></i>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-secondary">Alex Johnson</h3>
                        <p class="text-primary font-semibold">CEO & Founder</p>
                        <p class="text-gray-600 mt-3">Visionary leader with 10+ years of industry experience.</p>
                    </div>
                </div>
                
                <div class="team-member bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-accent-blue to-accent-magenta flex items-center justify-center">
                        <i class="fas fa-user text-8xl text-white opacity-20"></i>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-secondary">Maria Garcia</h3>
                        <p class="text-primary font-semibold">Creative Director</p>
                        <p class="text-gray-600 mt-3">Award-winning designer specializing in user experience.</p>
                    </div>
                </div>
                
                <div class="team-member bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-accent-magenta to-accent-yellow flex items-center justify-center">
                        <i class="fas fa-user text-8xl text-white opacity-20"></i>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-secondary">David Chen</h3>
                        <p class="text-primary font-semibold">Lead Developer</p>
                        <p class="text-gray-600 mt-3">Full-stack expert with passion for clean code.</p>
                    </div>
                </div>
                
                <div class="team-member bg-white rounded-3xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gradient-to-r from-accent-yellow to-orange-500 flex items-center justify-center">
                        <i class="fas fa-user text-8xl text-white opacity-20"></i>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-secondary">Sarah Williams</h3>
                        <p class="text-primary font-semibold">Marketing Specialist</p>
                        <p class="text-gray-600 mt-3">Growth hacker with proven digital marketing strategies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4 text-secondary">
                    Our Core <span class="bg-gradient-to-r from-primary to-accent-blue bg-clip-text text-transparent">Values</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    The principles that guide our work and define who we are as a company.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white border-l-4 border-primary">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-accent-blue rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Passion</h3>
                    <p class="text-gray-600">
                        We pour our heart into every project, treating your goals as our own and celebrating every milestone together.
                    </p>
                </div>
                
                <div class="p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white border-l-4 border-accent-blue">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-blue to-accent-magenta rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Integrity</h3>
                    <p class="text-gray-600">
                        Honesty and transparency in all our interactions, building trust through consistent delivery of our promises.
                    </p>
                </div>
                
                <div class="p-8 rounded-3xl bg-gradient-to-br from-primary-lightest to-white border-l-4 border-accent-magenta">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-magenta to-accent-yellow rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-secondary mb-3">Continuous Improvement</h3>
                    <p class="text-gray-600">
                        We constantly evolve and adapt to industry changes, ensuring our solutions remain cutting-edge.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-accent-blue">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-black text-white mb-6">
                Ready to Work With Us?
            </h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Join the growing list of satisfied clients who have transformed their business with our solutions.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="contact.php" class="bg-white text-primary font-bold py-4 px-10 rounded-full hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    Get In Touch
                </a>
                <a href="service.php" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary font-bold py-4 px-10 rounded-full transition-all duration-300 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-cogs"></i>
                    View Our Services
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>