<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>City Central Library - Digital Management System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .feature-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center space-x-3">
                        <span class="text-3xl">📚</span>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">City Central Library</h1>
                            <p class="text-xs text-gray-500">Digital Management System</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition font-medium">
                            📊 Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-medium">
                            🔐 Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition font-medium">
                            ✉️ Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                        Welcome to Your Digital Library
                    </h1>
                    <p class="text-xl mb-8 text-purple-100">
                        Streamline your library operations with our comprehensive management system. 
                        Manage books, members, borrowing, and generate professional reports - all in one place.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition inline-flex items-center space-x-2">
                                <span>📊</span>
                                <span>Go to Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition inline-flex items-center space-x-2">
                                <span>🚀</span>
                                <span>Get Started</span>
                            </a>
                            <a href="{{ route('register') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition inline-flex items-center space-x-2">
                                <span>📝</span>
                                <span>Create Account</span>
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="stat-card p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold mb-2">50K+</div>
                        <div class="text-sm text-purple-200">Books Available</div>
                    </div>
                    <div class="stat-card p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold mb-2">10K+</div>
                        <div class="text-sm text-purple-200">Active Members</div>
                    </div>
                    <div class="stat-card p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold mb-2">2.5K+</div>
                        <div class="text-sm text-purple-200">Daily Borrowings</div>
                    </div>
                    <div class="stat-card p-6 rounded-xl text-center">
                        <div class="text-3xl font-bold mb-2">98%</div>
                        <div class="text-sm text-purple-200">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Complete Library Management</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Everything you need to run a modern library efficiently with powerful features and intuitive interface.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Book Management -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">📚</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Book Management</h3>
                    <p class="text-gray-600 mb-4">
                        Complete catalog management with ISBN tracking, genre classification, and real-time availability monitoring.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Add, edit, delete books</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Track availability</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Advanced search</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Member Management -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">👥</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Member Management</h3>
                    <p class="text-gray-600 mb-4">
                        Comprehensive member database with contact information, membership tracking, and borrowing history.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Member registration</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Contact management</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Membership tracking</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Borrowing System -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">🔄</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Borrowing System</h3>
                    <p class="text-gray-600 mb-4">
                        Streamlined borrowing and return process with automatic fine calculation and due date tracking.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Quick borrowing</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Due date tracking</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Automatic fines</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Dashboard Analytics -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">📊</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Dashboard Analytics</h3>
                    <p class="text-gray-600 mb-4">
                        Real-time statistics and insights about library operations and member activities.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Live statistics</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Activity monitoring</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Performance metrics</span>
                        </li>
                    </ul>
                </div>
                
                <!-- PDF Reports -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">📄</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Professional Reports</h3>
                    <p class="text-gray-600 mb-4">
                        Generate comprehensive PDF reports including borrowing records, inventory lists, and member statistics.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Borrowing reports</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Inventory reports</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Member statistics</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Email Notifications -->
                <div class="card-hover bg-gray-50 p-8 rounded-xl">
                    <div class="feature-icon text-4xl mb-4">📧</div>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900">Smart Notifications</h3>
                    <p class="text-gray-600 mb-4">
                        Automated email confirmations and due date reminders with queue-based processing.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Borrowing confirmations</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Due date reminders</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✓</span>
                            <span>Queue-based delivery</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Stack -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Built with Modern Technology</h2>
                <p class="text-xl text-gray-600">Powered by industry-leading tools and frameworks</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-4xl mb-3">🔧</div>
                    <h4 class="font-bold text-lg mb-2">Laravel 12</h4>
                    <p class="text-gray-600">Modern PHP Framework</p>
                </div>
                <div class="text-center bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-4xl mb-3">🗄️</div>
                    <h4 class="font-bold text-lg mb-2">MySQL</h4>
                    <p class="text-gray-600">Reliable Database</p>
                </div>
                <div class="text-center bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-4xl mb-3">🎨</div>
                    <h4 class="font-bold text-lg mb-2">Blade Templates</h4>
                    <p class="text-gray-600">Dynamic Views</p>
                </div>
                <div class="text-center bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="text-4xl mb-3">📱</div>
                    <h4 class="font-bold text-lg mb-2">Tailwind CSS</h4>
                    <p class="text-gray-600">Modern Styling</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-purple-600 text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-4">Ready to Transform Your Library?</h2>
            <p class="text-xl mb-8 text-purple-100">
                Join thousands of libraries using our modern management system to streamline operations and enhance member experience.
            </p>
            @auth
                <a href="{{ route('dashboard') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition inline-flex items-center space-x-2">
                    <span>🚀</span>
                    <span>Access Dashboard</span>
                </a>
            @else
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="bg-white text-purple-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition inline-flex items-center space-x-2">
                        <span>🔐</span>
                        <span>Login Now</span>
                    </a>
                    <a href="{{ route('register') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-purple-600 transition inline-flex items-center space-x-2">
                        <span>📝</span>
                        <span>Register Free</span>
                    </a>
                </div>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="text-2xl">📚</span>
                        <h3 class="text-xl font-bold">City Central Library</h3>
                    </div>
                    <p class="text-gray-400">
                        Modern digital management system for efficient library operations and exceptional member experience.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Features</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Book Management</li>
                        <li>Member Services</li>
                        <li>Borrowing System</li>
                        <li>PDF Reports</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Technology</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Laravel Framework</li>
                        <li>MySQL Database</li>
                        <li>Queue Processing</li>
                        <li>Email Notifications</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Project</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>IPT 2 Semi-Final</li>
                        <li>Complete Implementation</li>
                        <li>Professional Grade</li>
                        <li>Production Ready</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 City Central Library Management System. IPT 2 Semi-Final Project.</p>
            </div>
        </div>
    </footer>
</body>
</html>
