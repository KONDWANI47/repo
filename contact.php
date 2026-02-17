<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool Collect - Website Development Form</title>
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
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .section-number {
            background: linear-gradient(135deg, #00AA55, #00AFF2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        input:focus, select:focus, textarea:focus {
            transform: translateY(-2px);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .loading-overlay.active {
            display: flex;
        }
        .loading-content {
            text-align: center;
            color: white;
        }
        .spinner {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border: 6px solid rgba(255, 255, 255, 0.2);
            border-top: 6px solid #00AA55;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loading-dots::after {
            content: '...';
            animation: dots 1.5s steps(4, end) infinite;
        }
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        .drop-zone-active {
            border-color: #00AA55 !important;
            background-color: rgba(0, 170, 85, 0.1) !important;
            transform: scale(1.02);
        }
        .file-item-enter {
            animation: fadeInUp 0.3s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden">
    <?php include 'navbar.php'; ?>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <h2 class="text-2xl font-bold mb-2">Submitting Your Request<span class="loading-dots"></span></h2>
            <p class="text-lg opacity-90">Please wait while we process your information</p>
            <div class="mt-4 flex justify-center gap-2">
                <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="w-3 h-3 bg-white rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
            </div>
        </div>
    </div>
    
    <!-- Animated Background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-lightest via-white to-blue-50"></div>
        <div class="absolute top-0 -left-4 w-96 h-96 bg-primary/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-accent-blue/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-accent-yellow/10 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 py-8">
        <!-- Header -->
        <div class="relative mb-12 text-center max-w-4xl mx-auto">
            <div class="inline-block p-8 rounded-3xl bg-white shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-primary via-accent-blue to-accent-magenta opacity-5"></div>
                <img src="logo/main icon.png" alt="Cool Collect Logo" class="w-24 h-24 mx-auto mb-6 relative z-10">
                <h1 class="text-5xl md:text-6xl font-black mb-4 relative z-10">
                    <span class="bg-gradient-to-r from-primary via-accent-blue to-accent-magenta bg-clip-text text-transparent animate-gradient">
                        Share your personal details with us today<span class="loading-dots"></span>
                    </span>
                </h1>
                <p class="text-xl text-gray-600 relative z-10">Share your personal details with us today<span class="loading-dots"></span></p>
                <div class="flex justify-center gap-3 mt-6">
                    <div class="w-3 h-3 rounded-full bg-primary animate-pulse"></div>
                    <div class="w-3 h-3 rounded-full bg-accent-blue animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="w-3 h-3 rounded-full bg-accent-magenta animate-pulse" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>

        <!-- Error/Success Messages -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="max-w-4xl mx-auto mb-6 bg-red-50 border-2 border-red-500 rounded-xl p-4">
                <p class="text-red-800 font-semibold flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Form Content -->
        <form action="process.php" method="POST" class="space-y-8">          <!-- Personal Information -->
            <div class="group bg-white rounded-3xl p-8 md:p-10 shadow-xl hover:shadow-2xl transition-all duration-300 hover-lift border-l-8 border-primary">
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex-shrink-0 w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-accent-blue flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-secondary">Personal Information</h2>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="relative group">
                        <label for="firstName" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-id-card text-primary"></i>
                            First Name <span class="text-accent-orange">*</span>
                        </label>
                        <input type="text" id="firstName" name="firstName" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                    </div>
                    <div class="relative group">
                        <label for="lastName" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-id-card text-primary"></i>
                            Last Name <span class="text-accent-orange">*</span>
                        </label>
                        <input type="text" id="lastName" name="lastName" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                    </div>
                </div>





                
                <div class="grid md:grid-cols-2 gap-6 mt-6">
                    <div class="relative group">
                        <label for="email" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-envelope text-primary"></i>
                            Email Address <span class="text-accent-orange">*</span>
                        </label>
                        <input type="email" id="email" name="email" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                    </div>
                    <div class="relative group">
                        <label for="phone" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-phone text-primary"></i>
                            Phone Number <span class="text-accent-orange">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="company" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-building text-primary"></i>
                        Company Name
                    </label>
                    <input type="text" id="company" name="company" 
                        class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                </div>

                <div class="grid md:grid-cols-2 gap-6 mt-6">
                    <div class="relative group">
                        <label for="industry" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-industry text-primary"></i>
                            Industry/Business Sector <span class="text-accent-orange">*</span>
                        </label>
                        <input type="text" id="industry" name="industry" placeholder="e.g., Retail, Healthcare, Education" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                    </div>
                    <div class="relative group">
                        <label for="contactMethod" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-comments text-primary"></i>
                            Preferred Contact Method <span class="text-accent-orange">*</span>
                        </label>
                        <select id="contactMethod" name="contactMethod" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white appearance-none cursor-pointer">
                            <option value="">Select method...</option>
                            <option value="email">Email</option>
                            <option value="phone">Phone</option>
                            <option value="both">Email & Phone</option>
                        </select>
                    </div>
                <div class="relative group">
                        <label for="lastName" class="block text-secondary font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-id-card text-primary"></i>
                            Upload files<span class="text-accent-orange">*</span>
                        </label>
                        <input type="file" id="upload" name="upload" required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-300 hover:border-primary/50 bg-gray-50 focus:bg-white">
                </div>


                <div class="relative group">
                    <label class="block text-secondary font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-cloud-upload-alt text-primary"></i>
                        Upload Images<span class="text-accent-orange">*</span>
                    </label>
                    <div id="dropZone" class="w-full border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer transition-all duration-300 hover:border-primary hover:bg-primary/5 bg-gray-50 focus-within:border-primary focus-within:bg-white focus-within:ring-4 focus-within:ring-primary/10">
                        <div class="flex flex-col items-center justify-center gap-4">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 group-hover:text-primary transition-colors duration-300"></i>
                            <div>
                                <p class="text-lg font-semibold text-gray-700 mb-2">Drag & drop your images here</p>
                                <p class="text-gray-500 mb-3">or click to browse files</p>
                                <p class="text-sm text-gray-400">Supports: JPG, PNG, GIF, WEBP (Max 10MB each)</p>
                            </div>
                            <input type="file" id="upload" name="files" required multiple accept="image/*" 
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </div>
                        <div id="fileList" class="mt-4 space-y-2 hidden"></div>
                    </div>
                    <div id="dropZoneHighlight" class="absolute inset-0 border-2 border-primary rounded-xl bg-primary/10 pointer-events-none opacity-0 transition-opacity duration-200"></div>
                </div>                


                </div>
            </div>

      

                        </div>
                    </div>
                </div>

                <div class="flex justify-center mt-12 mb-8">
                    <button type="submit" 
                        class="group relative bg-gradient-to-r from-primary via-cyan to-primary-light text-white font-black py-6 px-20 rounded-full hover:shadow-2xl transform hover:-translate-y-2 hover:scale-105 transition-all duration-500 text-2xl flex items-center gap-4 overflow-hidden">
                        <!-- Animated Background Shine -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        
                        <i class="fas fa-paper-plane relative z-10 group-hover:rotate-12 transition-transform duration-300"></i>
                        <span class="relative z-10">Submit</span>
                        <i class="fas fa-arrow-right relative z-10 group-hover:translate-x-2 transition-transform duration-300"></i>
                    </button>
                </div>
                <div class="text-center text-gray-500 text-sm mt-8 animate-pulse">
                    <i class="fas fa-lock mr-2"></i>
                    Your information is secure and will only be used to process your website request
                </div>
            </form>
        
        </div>
    </div>

    <?php 
      include 'footer.php';
    ?>

    <script>
        // Drag and Drop functionality
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('upload');
        const fileList = document.getElementById('fileList');
        const dropZoneHighlight = document.getElementById('dropZoneHighlight');
        
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });
        
        // Handle dropped files
        dropZone.addEventListener('drop', handleDrop, false);
        
        // Handle file input change
        fileInput.addEventListener('change', handleFiles, false);
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        function highlight() {
            dropZoneHighlight.classList.add('opacity-100');
            dropZone.classList.add('drop-zone-active');
        }
        
        function unhighlight() {
            dropZoneHighlight.classList.remove('opacity-100');
            dropZone.classList.remove('drop-zone-active');
        }
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files; // Sync with file input
            handleFiles({ target: { files: files } });
        }
        
        function handleFiles(e) {
            const files = e.target.files;
            fileList.innerHTML = '';
            fileList.classList.remove('hidden');
            
            if (files.length === 0) {
                fileList.classList.add('hidden');
                return;
            }
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    showError(`File ${file.name} is not an image. Please upload only image files.`);
                    continue;
                }
                
                // Validate file size (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    showError(`File ${file.name} is too large. Maximum size is 10MB.`);
                    continue;
                }
                
                const fileItem = document.createElement('div');
                fileItem.className = 'flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg hover:shadow-sm transition-shadow file-item-enter';
                
                const fileInfo = document.createElement('div');
                fileInfo.className = 'flex items-center gap-3';
                
                const fileIcon = document.createElement('i');
                fileIcon.className = 'fas fa-file-image text-2xl text-primary';
                
                const fileName = document.createElement('span');
                fileName.className = 'font-medium text-gray-700';
                fileName.textContent = file.name;
                
                const fileSize = document.createElement('span');
                fileSize.className = 'text-sm text-gray-500';
                fileSize.textContent = formatFileSize(file.size);
                
                fileInfo.appendChild(fileIcon);
                fileInfo.appendChild(fileName);
                fileInfo.appendChild(fileSize);
                
                const removeBtn = document.createElement('button');
                removeBtn.className = 'text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-50 transition-colors';
                removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                removeBtn.onclick = () => removeFile(fileItem, file);
                
                fileItem.appendChild(fileInfo);
                fileItem.appendChild(removeBtn);
                
                fileList.appendChild(fileItem);
            }
            
            // Update file input with selected files
            updateFileInput();
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        function removeFile(fileItem, fileToRemove) {
            fileItem.remove();
            
            // Update file input
            const dt = new DataTransfer();
            const files = fileInput.files;
            
            for (let i = 0; i < files.length; i++) {
                if (files[i] !== fileToRemove) {
                    dt.items.add(files[i]);
                }
            }
            
            fileInput.files = dt.files;
            
            if (fileList.children.length === 0) {
                fileList.classList.add('hidden');
            }
        }
        
        function updateFileInput() {
            // This ensures the form will submit with the correct files
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
        
        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'mt-2 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm flex items-center';
            errorDiv.innerHTML = `<i class="fas fa-exclamation-circle mr-2"></i>${message}`;
            
            dropZone.parentNode.insertBefore(errorDiv, dropZone.nextSibling);
            
            setTimeout(() => {
                errorDiv.remove();
            }, 5000);
        }
        
        // Existing form validation code
        const inspirationField = document.getElementById('inspiration');
        const inspirationError = document.getElementById('inspirationError');
        const form = document.querySelector('form');

        function validateURL(url) {
            url = url.trim();
            if (!url) return true; // Empty is ok
            
            const urlPattern = /^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+(\.[a-zA-Z]{2,})+(\/[^\s]*)?$/i;
            return urlPattern.test(url);
        }

        inspirationField.addEventListener('blur', function() {
            const urls = this.value.split('\n').filter(line => line.trim());
            const invalidUrls = urls.filter(url => !validateURL(url));
            
            if (invalidUrls.length > 0) {
                inspirationError.textContent = `Invalid URL(s): ${invalidUrls.join(', ')}. Please use formats like https://example.com, www.madalo.com, or madalo.com`;
                inspirationError.classList.remove('hidden');
                this.classList.add('border-red-500');
                this.classList.remove('border-gray-300');
            } else {
                inspirationError.classList.add('hidden');
                this.classList.remove('border-red-500');
                this.classList.add('border-gray-300');
            }
        });

        let isSubmitting = false;
        
        form.addEventListener('submit', function(e) {

            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            
            const urls = inspirationField.value.split('\n').filter(line => line.trim());
            const invalidUrls = urls.filter(url => !validateURL(url));
            
            if (invalidUrls.length > 0) {
                e.preventDefault();
                inspirationError.textContent = `Please fix invalid URL(s): ${invalidUrls.join(', ')}`;
                inspirationError.classList.remove('hidden');
                inspirationField.classList.add('border-red-500');
                inspirationField.focus();
                inspirationField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            

            isSubmitting = true;
            document.getElementById('loadingOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    </script>
</body>
</html>