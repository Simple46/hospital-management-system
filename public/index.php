<?php


?>

<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Hospital Management System</title>
     <link rel="stylesheet" href="./assets/css/TAILWIND/tailwind-all.min.css">
    <link rel="stylesheet" href="./assets/css/fontawesome-free-6.7.2-web/fontawesome-free-6.7.2-web/css/all.min.css">

    <style>
      .dark{
        background-color: black;
        color: white;
      }
      body{
        background-color: white;
        color: black;
      }
    </style>
</head>
<body class="min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-md py-4 sticky top-0">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="#" class="text-2xl font-bold flex items-center">
                <i class="fas fa-heartbeat mr-2 text-green-700"></i> Hissa HMS
            </a>
            <!-- Links -->
            <ul class="hidden md:flex space-x-4">
                <li><a href="#" class="m-5 hover:text-green-600">Home</a></li>
                <li><a href="#" class="m-5 hover:text-accent">Services</a></li>
                <li><a href="#" class="m-5 hover:text-accent">About Us</a></li>
                <li><a href="#" class="m-5 hover:text-accent">Contact</a></li>
            </ul>
            <!-- Mobile Menu Toggle -->
            <button id="mobile-menu-toggle" class="md:hidden text-2xl">
                <i class="fas fa-bars"></i>
            </button>
            <!-- Sign In and Theme Toggle -->
            <div class="flex items-center space-x-4">
               <a href="./login.php"> <button class="bg-green-600 text-white px-4 py-2 rounded-full hover:bg-green-700 m-2">Sign In</button></a>
               <button id="theme-toggle" class="text-2xl">
                    
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <ul id="mobile-menu" class="md:hidden hidden flex-col space-y-4 px-4 py-4 bg-green-600 text-white">
            <li><a href="#" class="hover:text-green-600">Home</a></li>
            <li><a href="#" class="hover:text-accent">Services</a></li>
            <li><a href="#" class="hover:text-accent">About Us</a></li>
            <li><a href="#" class="hover:text-accent">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="py-16 bg-green-100">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-1/2 mb-8 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Healthcare Solutions Meet Every Need</h1>
                <p class="text-lg mb-6">With a team of experienced professionals and cutting-edge technology, we strive to empower individuals.</p>
               <a href="./register.php"><button class="bg-green-600 text-white px-6 py-3 rounded-full hover:bg-green-700">Get Started</button></a> 
            </div>
            <div class="md:w-1/2">
                <!-- Placeholder for hero image -->
                <img src="./assets/images/hero.png" alt="Doctors" class="w-full">
            </div>
        </div>
        <!-- Stats -->
        <div class="container mx-auto px-4 mt-12 flex flex-col md:flex-row justify-around text-center">
            <div class="mb-8 md:mb-0">
                <h3 class="text-4xl font-bold text-accent">400+</h3>
                <p>Expert Doctor</p>
            </div>
            <div class="mb-8 md:mb-0">
                <h3 class="text-4xl font-bold text-accent">500+</h3>
                <p>Recover Patients</p>
            </div>
            <div>
                <h3 class="text-4xl font-bold text-accent">97%</h3>
                <p>Satisfied Rate</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-green-200">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">We Offer a Wide Range of Unique Services</h2>
            <p class="text-lg mb-12">Journey to better health and wellbeing. Treatment for specific condition simple looking to improve, and reflects the tone you want to convey to you.</p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8 ">
                <div class="bg-white p-6 mb-4 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-2">Virtual Consultation</h3>
                    <p class="mb-4">Virtual consultation services are increasingly popular in the health industry, especially given recent technological.</p>
                    <!-- Placeholder image -->
                    <img src="https://via.placeholder.com/300x200?text=Virtual+Consultation" alt="Virtual Consultation" class="rounded-lg">
                </div>
                <div class="bg-white mb-4 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-2">Make Appointment</h3>
                    <p class="mb-4">Whether you're seeking follow-up care or simply have questions about your health.</p>
                    <!-- Placeholder image -->
                    <img src="https://via.placeholder.com/300x200?text=Make+Appointment" alt="Make Appointment" class="rounded-lg">
                </div>
                <div class="bg-white mb-4 p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-2">Online Pharmacy</h3>
                    <p class="mb-4">Our comprehensive selection of medicine, supplements, and healthcare products is just a click away ensuring.</p>
                    <!-- Placeholder image -->
                    <img src="https://via.placeholder.com/300x200?text=Online+Pharmacy" alt="Online Pharmacy" class="rounded-lg">
                </div>
            </div>
            <button class="mt-12 bg-green-600 text-white px-6 py-3 rounded-full hover:bg-green-700">See More</button>
        </div>
    </section>

    <!-- Specialty Enrollment Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-1/2 mb-8 md:mb-0 grid grid-cols-1 gap-4">
                <div class="bg-secondary dark:bg-gray-700 p-4 rounded-full flex items-center">
                    <i class="fas fa-file-alt mr-2 text-accent"></i> Reduce Administrative <span class="ml-2 text-sm">Popular industry especially technology</span>
                </div>
                <div class="bg-secondary dark:bg-gray-700 p-4 rounded-full flex items-center">
                    <i class="fas fa-comments mr-2 text-accent"></i> Streamline Communications <span class="ml-2 text-sm">Popular industry especially technology</span>
                </div>
                <div class="bg-secondary dark:bg-gray-700 p-4 rounded-full flex items-center">
                    <i class="fas fa-rocket mr-2 text-accent"></i> Accelerate Speed to Therapy <span class="ml-2 text-sm">Popular industry especially technology</span>
                </div>
            </div>
            <div class="md:w-1/2 text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Specialty Enrollment is Streamlined</h2>
                <p class="text-lg mb-6">Feel free to customize this paragraph to better fit your brand's messaging, values, and specific offerings. Ensure that the language you use is clear, engaging, and reflects the tone you want to convey to your audience.</p>
                <button class="bg-accent text-white px-6 py-3 rounded-full hover:bg-orange-600">Learn More</button>
            </div>
        </div>
    </section>

    <!-- JavaScript for Functionality -->
    <script>
        // Theme Toggle
        const html = document.documentElement;
       
       
       

        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
```