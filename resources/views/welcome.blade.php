<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate - Find Your Dream Property</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* A little custom style for the hero background */
        .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1568605114967-8130f3a36994?q=80&w=2070&auto=format&fit=crop');
        }
    </style>
</head>
<body class="bg-gray-50">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-blue-600">RealtyCo</a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="#" class="text-gray-600 hover:text-blue-600">About Us</a>
                <a href="#" class="text-gray-600 hover:text-blue-600">Services</a>
                <a href="#" class="text-gray-600 hover:text-blue-600">Contact Us</a>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{route('login')}}" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-full hover:bg-blue-700 transition duration-300">
                    Login
                </a>
                <a href="{{route('register')}}" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-full hover:bg-blue-700 transition duration-300">
                    Reister <span class="font-light text-blue-200">(FREE)</span>
                </a>
                <a href="#" class="text-gray-600 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-bg bg-cover bg-center h-[60vh] text-white">
            <div class="bg-black bg-opacity-50 h-full flex flex-col justify-center items-center text-center p-4">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">Your Next Property is a Click Away</h1>
                <p class="text-lg md:text-xl mb-8">Find your dream home, apartment, or office space with ease.</p>
                
                <div class="w-full max-w-2xl bg-white rounded-lg p-4 shadow-lg">
                    <form class="flex flex-col md:flex-row gap-4">
                        <input type="text" placeholder="Search by City, Locality, or Project..." class="w-full px-4 py-3 text-gray-800 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="w-full md:w-auto bg-blue-600 text-white font-bold py-3 px-8 rounded-md hover:bg-blue-700 transition duration-300">
                            Search
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <section class="py-16 bg-white">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">Featured Properties</h2>
                <p class="text-center text-gray-500 mb-10">Handpicked properties by our team of experts.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2070" alt="Modern Villa" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900">Modern Luxury Villa</h3>
                            <p class="text-gray-600 mt-1">Guwahati, Assam</p>
                            <p class="text-2xl font-bold text-blue-600 mt-4">$450,000</p>
                            <div class="flex justify-between text-gray-600 mt-4 border-t pt-4">
                                <span>🛏️ 4 Beds</span>
                                <span>🛁 3 Baths</span>
                                <span>📏 2,500 sqft</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=2070" alt="Cozy Apartment" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900">Downtown Cozy Apartment</h3>
                            <p class="text-gray-600 mt-1">Shillong, Meghalaya</p>
                            <p class="text-2xl font-bold text-blue-600 mt-4">$220,000</p>
                            <div class="flex justify-between text-gray-600 mt-4 border-t pt-4">
                                <span>🛏️ 2 Beds</span>
                                <span>🛁 2 Baths</span>
                                <span>📏 1,200 sqft</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?q=80&w=2070" alt="Commercial Space" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900">Spacious Commercial Space</h3>
                            <p class="text-gray-600 mt-1">Kolkata, West Bengal</p>
                            <p class="text-2xl font-bold text-blue-600 mt-4">$1,500 / month</p>
                            <div class="flex justify-between text-gray-600 mt-4 border-t pt-4">
                                <span>🏢 Office</span>
                                <span>🚻 2 Restrooms</span>
                                <span>📏 3,000 sqft</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">Everything You Need</h2>
                <p class="text-center text-gray-500 mb-10">We cater to everyone in the property ecosystem.</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900">For Buyers</h3>
                        <p class="mt-2 text-gray-600">Find from a vast collection of verified properties and connect directly with sellers.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900">For Sellers</h3>
                        <p class="mt-2 text-gray-600">Post your property for FREE and reach thousands of potential buyers in your city.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-gray-900">For Builders</h3>
                        <p class="mt-2 text-gray-600">Showcase your latest projects, manage listings, and get qualified leads.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="py-16 bg-white">
             <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-10">What Our Users Say</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gray-100 p-8 rounded-lg">
                        <p class="text-gray-600 italic">"This platform made finding our first home so simple. The direct contact with the builder was a huge plus!"</p>
                        <div class="flex items-center mt-4">
                            <img class="w-12 h-12 rounded-full mr-4" src="https://randomuser.me/api/portraits/men/32.jpg" alt="Avatar">
                            <div>
                                <p class="font-bold text-gray-900">Rahul Sharma</p>
                                <p class="text-sm text-gray-500">Happy Home Buyer</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-100 p-8 rounded-lg">
                        <p class="text-gray-600 italic">"As a builder, getting our projects listed was effortless. We saw a significant increase in inquiries within the first week."</p>
                         <div class="flex items-center mt-4">
                            <img class="w-12 h-12 rounded-full mr-4" src="https://randomuser.me/api/portraits/women/44.jpg" alt="Avatar">
                            <div>
                                <p class="font-bold text-gray-900">Anjali Das</p>
                                <p class="text-sm text-gray-500">Lead Architect, ABC Builders</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-gray-800 text-white py-10">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold">RealtyCo</h3>
                    <p class="mt-2 text-gray-400">Your trusted partner in finding the perfect property.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Quick Links</h3>
                    <ul class="mt-2 space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Properties</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Contact Us</h3>
                    <p class="mt-2 text-gray-400">Guwahati, Assam, India</p>
                    <p class="text-gray-400">contact@realtyco.com</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Download our App</h3>
                    <p class="mt-2 text-gray-400">Get the best experience on our mobile app.</p>
                    <div class="flex mt-4 space-x-2">
                        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="h-12"></a>
                        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/5/5d/Available_on_the_App_Store_%28black%29.svg" alt="App Store" class="h-12"></a>
                    </div>
                </div>
            </div>
            <div class="text-center text-gray-500 mt-8 pt-8 border-t border-gray-700">
                &copy; 2025 RealtyCo. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>