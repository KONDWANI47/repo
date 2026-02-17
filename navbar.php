<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <img class="h-10 w-10" src="logo/main icon.png" alt="Cool Collect Logo">
                    <span class="ml-3 text-xl font-bold text-gray-800">Repo</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:ml-6 md:flex md:space-x-8">
                    <a href="index.php" class="text-gray-900 hover:text-primary border-b-2 border-transparent hover:border-primary px-1 pt-1 text-sm font-medium transition-colors duration-300">
                        Home
                    </a>
                    <a href="contact.php" class="text-gray-900 hover:text-primary border-b-2 border-transparent hover:border-primary px-1 pt-1 text-sm font-medium transition-colors duration-300">
                        Contact
                    </a>
                    <a href="service.php" class="text-gray-900 hover:text-primary border-b-2 border-transparent hover:border-primary px-1 pt-1 text-sm font-medium transition-colors duration-300">
                        Services
                    </a>
                    <a href="portfolio.php" class="text-gray-900 hover:text-primary border-b-2 border-transparent hover:border-primary px-1 pt-1 text-sm font-medium transition-colors duration-300">
                        Portfolio
                    </a>
                    <a href="about.php" class="text-gray-900 hover:text-primary border-b-2 border-transparent hover:border-primary px-1 pt-1 text-sm font-medium transition-colors duration-300">
                        About
                    </a>
                </div>
            </div>
            
            <!-- Right side items -->
            <div class="flex items-center">

                
                <!-- Mobile menu button -->
                <div class="-mr-2 flex items-center md:hidden">
                    <button id="mobile-menu-button" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-primary hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <!-- Icon when menu is closed -->
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <!-- Icon when menu is open -->
                        <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden md:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <a href="index.php" class="bg-primary/10 text-primary border-l-4 border-primary block pl-3 pr-4 py-2 text-base font-medium">
                Home
            </a>
            <a href="contact.php" class="text-gray-700 hover:bg-gray-50 hover:text-primary border-l-4 border-transparent block pl-3 pr-4 py-2 text-base font-medium">
                Contact
            </a>
            <a href="#" class="text-gray-700 hover:bg-gray-50 hover:text-primary border-l-4 border-transparent block pl-3 pr-4 py-2 text-base font-medium">
                Services
            </a>
            <a href="#" class="text-gray-700 hover:bg-gray-50 hover:text-primary border-l-4 border-transparent block pl-3 pr-4 py-2 text-base font-medium">
                Portfolio
            </a>
            <a href="#" class="text-gray-700 hover:bg-gray-50 hover:text-primary border-l-4 border-transparent block pl-3 pr-4 py-2 text-base font-medium">
                About
            </a>
            <a href="interface.php" class="text-gray-700 hover:bg-gray-50 hover:text-primary border-l-4 border-transparent block pl-3 pr-4 py-2 text-base font-medium mt-4 border-t border-gray-200 pt-3">
                <i class="fas fa-lock mr-2"></i>
                Admin Login
            </a>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    mobileMenuButton.addEventListener('click', function() {
        const expanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
        
        mobileMenuButton.setAttribute('aria-expanded', !expanded);
        mobileMenu.classList.toggle('hidden');
        
        // Toggle the icons
        const closeIcon = mobileMenuButton.querySelector('.hidden');
        const menuIcon = mobileMenuButton.querySelector('.block');
        
        if (expanded) {
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        } else {
            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        }
    });
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = mobileMenu.contains(event.target) || mobileMenuButton.contains(event.target);
        
        if (!isClickInsideNav && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
            mobileMenuButton.setAttribute('aria-expanded', 'false');
            const closeIcon = mobileMenuButton.querySelector('.hidden');
            const menuIcon = mobileMenuButton.querySelector('.block');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });
});
</script>