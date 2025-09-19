<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiverr Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1DBF73 0%, #00BFA5 100%);
        }
        .main-bg {
            background-image: url('images/bg-main.png');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Top Navigation Bar -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-green-500">fiverr-clone</h1>
                </div>
                
                <!-- Navigation -->
                <div class="flex items-center space-x-4">
                    <a href="client/login.php" 
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 hover:text-green-600 transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Client Login
                    </a>
                    <a href="freelancer/login.php" 
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 hover:text-green-600 transition-colors">
                        <i class="fas fa-briefcase mr-2"></i>
                        Freelancer Login
                    </a>
                       <a href="admin/login.php"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-yellow-600 hover:text-yellow-700 transition-colors border border-yellow-300 rounded-lg hover:bg-yellow-50">
                        <i class="fas fa-crown mr-2"></i>
                        Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Background Image Section -->
    <div class="gradient-bg main-bg w-full py-16 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="text-center text-white mb-16">
                <h2 class="text-4xl font-bold mb-2">Hello there and welcome</h2>
                <p class="text-xl opacity-90">Get Started Here!</p>
            </div>
        </div>
    </div>

    <!-- Recommendation Cards Section -->
    <div class="relative -mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-6 mb-12">
                <!-- Are you looking for a talent? -->
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                    <div class="mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Are you looking for a talent?</h3>
                    </div>
                    <p class="text-gray-600 mb-6">Get tailored offers for your needs from skilled professionals.</p>
                    <a href="client/login.php" 
                       class="inline-flex items-center px-4 py-2 bg-green-500 text-white font-medium rounded-lg hover:bg-green-600 transition-colors">
                        Get started here as a client
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Are you looking for a job? -->
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                    <div class="mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Are you looking for a job?</h3>
                    </div>
                    <p class="text-gray-600 mb-6">Tell us about your skills and find the perfect projects to work on.</p>
                    <a href="freelancer/login.php" 
                       class="inline-flex items-center px-4 py-2 bg-green-500 text-white font-medium rounded-lg hover:bg-green-600 transition-colors">
                        Get started here as a freelancer
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Testimonials Section -->
        <div class="mt-16">
            <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">REVIEWS</h3>
            
            <!-- Testimonial Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Testimonial 1 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?w=50&h=50&fit=crop&crop=face" 
                             alt="Sophia M." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Sophia M.</h4>
                            <p class="text-sm text-gray-500">2 months ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">This talent search app helped me discover amazing job opportunities quickly. The personalized matches made all the difference!</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=50&h=50&fit=crop&crop=face" 
                             alt="Liam K." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Liam K.</h4>
                            <p class="text-sm text-gray-500">3 months ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">Easy to use and very effective. Found a great match for my skills within a week. Highly recommend for job seekers.</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?w=50&h=50&fit=crop&crop=face" 
                             alt="Emma T." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Emma T.</h4>
                            <p class="text-sm text-gray-500">1 month ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">The app's user interface is smooth and the application process was seamless. It really boosted my career search experience.</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>

                <!-- Testimonial 4 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=50&h=50&fit=crop&crop=face" 
                             alt="Olivia W." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Olivia W.</h4>
                            <p class="text-sm text-gray-500">2 weeks ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">I love how the app customizes recommendations based on my profile. It truly feels personalized and effective.</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>

                <!-- Testimonial 5 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=50&h=50&fit=crop&crop=face" 
                             alt="Ethan L." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Ethan L.</h4>
                            <p class="text-sm text-gray-500">1 week ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">The interview scheduling feature saved me so much time. The app is intuitive and recruiter communication is excellent.</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>

                <!-- Testimonial 6 -->
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-start gap-4 mb-4">
                        <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?w=50&h=50&fit=crop&crop=face" 
                             alt="Adam R." class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-bold text-blue-600">Adam R.</h4>
                            <p class="text-sm text-gray-500">3 days ago</p>
                        </div>
                    </div>
                    <p class="text-gray-800 mb-4">Found roles that matched my skill set perfectly. The app helped me showcase my talents in the best light. So thankful!</p>
                    <a href="#" class="text-blue-600 text-sm hover:underline">View all Reviews</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>