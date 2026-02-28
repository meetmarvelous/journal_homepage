<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InformedLens - Explore Our Journals</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#F06837',
                        secondary: '#1f2937',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

<header class="glass-nav fixed w-full top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="index.php" class="flex items-center gap-3">
                    <img class="h-10 w-auto" src="assets/images/logo.png" alt="InformedLens Logo">
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">InformedLens</span>
                </a>
            </div>
            
            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-8 items-center">
                <a href="#" class="text-gray-600 hover:text-primary font-medium transition-colors">Home</a>
                <a href="journals.php#journals" class="text-gray-600 hover:text-primary font-medium transition-colors">Journals</a>
                <a href="#" class="text-gray-600 hover:text-primary font-medium transition-colors">About</a>
                <a href="#" class="text-gray-600 hover:text-primary font-medium transition-colors">Resources</a>
                <a href="#" class="bg-primary text-white px-5 py-2.5 rounded-full font-medium hover:bg-orange-600 transition-all shadow-lg shadow-orange-200 transform hover:-translate-y-0.5">
                    Submit Paper
                </a>
            </nav>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu, hidden by default -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Home</a>
            <a href="journals.php#journals" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Journals</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">About</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Resources</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-primary hover:bg-gray-50 font-bold">Submit Paper</a>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
<div class="h-20"></div> <!-- Spacer for fixed header -->
<main class="flex-grow">
