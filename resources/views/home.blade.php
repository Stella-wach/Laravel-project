@extends('layouts.app')

@section('title', 'Welcome - Delux Luxury Hotel')

@section('content')
<div x-data="app">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-gray-900 via-primary-900 to-secondary-900 text-white overflow-hidden min-h-screen flex items-center">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                 alt="Delux Luxury Hotel Lobby" 
                 class="w-full h-full object-cover">
            <!-- Enhanced Gradient Overlays -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-primary-900/20 via-transparent to-secondary-900/30"></div>
            <!-- Subtle Pattern Overlay -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-30"></div>
        </div>
        
        <!-- Animated Floating Elements -->
        <div class="absolute top-1/4 left-1/4 w-4 h-4 bg-yellow-400 rounded-full opacity-60 animate-pulse"></div>
        <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-white rounded-full opacity-40 animate-bounce"></div>
        <div class="absolute bottom-1/4 left-1/3 w-2 h-2 bg-primary-300 rounded-full opacity-50 animate-ping"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-8">
                    <!-- Premium Badge -->
                    <div class="inline-flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-full px-6 py-3 border border-white/20">
                        <i class="fas fa-crown text-yellow-400 text-lg"></i>
                        <span class="font-semibold tracking-widest text-sm uppercase">5-Star Luxury Experience</span>
                    </div>

                    <!-- Main Heading -->
                    <div class="space-y-4">
                        <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                            <span class="bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-200 bg-clip-text text-transparent">
                                Delux
                            </span>
                            <br>
                            <span class="text-white">Luxury Hotel</span>
                        </h1>
                        <div class="w-24 h-1 bg-gradient-to-r from-yellow-400 to-primary-400 rounded-full"></div>
                    </div>

                    <!-- Subheading -->
                    <p class="text-xl md:text-2xl text-white/90 leading-relaxed max-w-lg">
                        Where <span class="text-yellow-300 font-semibold">Timeless Elegance</span> Meets 
                        <span class="text-primary-300 font-semibold">Modern Comfort</span>. 
                        Experience Unparalleled Luxury in the Heart of the City.
                    </p>

                    <!-- Features List -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span>24/7 Concierge Service</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span>M-Pesa Instant Booking</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span>Luxury Spa & Wellness</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span>Fine Dining Experience</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="{{ route('rooms.index') }}" 
                           class="group bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-gray-900 font-bold py-4 px-8 rounded-xl shadow-2xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                            <i class="fas fa-search mr-3 group-hover:scale-110 transition-transform"></i>
                            Explore Luxury Suites
                        </a>
                        @guest
                            <a href="{{ route('register') }}" 
                               class="group bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-bold py-4 px-8 rounded-xl border border-white/20 shadow-2xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                                <i class="fas fa-gem mr-3 group-hover:rotate-180 transition-transform duration-500"></i>
                                Begin Journey
                            </a>
                        @endguest
                    </div>
                </div>

                
                    <!-- Decorative Elements -->
                    <div class="absolute -top-4 -right-4 w-8 h-8 bg-primary-400 rounded-full opacity-60"></div>
                    <div class="absolute -bottom-4 -left-4 w-6 h-6 bg-yellow-400 rounded-full opacity-40"></div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10">
            <div class="animate-bounce">
                <i class="fas fa-chevron-down text-white/60 text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-16">
            <span class="text-primary-600 font-semibold tracking-wider uppercase">Why Choose Delux</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mt-2 mb-4">The Delux Experience</h2>
            <p class="text-gray-600 text-xl max-w-3xl mx-auto">Discover what makes our luxury hotel the preferred choice for discerning travelers</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group text-center p-8 rounded-2xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-primary-100">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-primary-100 to-primary-50 rounded-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-mobile-alt text-3xl text-primary-600"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Seamless M-Pesa Payments</h3>
                <p class="text-gray-600 leading-relaxed">Enjoy secure, instant bookings with our integrated M-Pesa STK Push. Quick confirmation and hassle-free transactions.</p>
            </div>

            <!-- Feature 2 -->
            <div class="group text-center p-8 rounded-2xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-primary-100">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-green-100 to-green-50 rounded-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-bolt text-3xl text-green-600"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Instant Confirmation</h3>
                <p class="text-gray-600 leading-relaxed">Book your luxurious suite in minutes with our streamlined process. Real-time availability and immediate booking confirmation.</p>
            </div>

            <!-- Feature 3 -->
            <div class="group text-center p-8 rounded-2xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-primary-100">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-100 to-purple-50 rounded-2xl mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-spa text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Premium Amenities</h3>
                <p class="text-gray-600 leading-relaxed">Indulge in our world-class facilities including spa services, fine dining, and personalized concierge services.</p>
            </div>
        </div>
    </div>

    <!-- Room Types Preview -->
    <div class="bg-gradient-to-br from-gray-50 to-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase">Accommodations</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mt-2 mb-4">Luxury Rooms & Suites</h2>
                <p class="text-gray-600 text-xl max-w-3xl mx-auto">Each space meticulously designed for your comfort and elegance</p>
            </div>

            @if($roomTypes && $roomTypes->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    @foreach($roomTypes->take(3) as $roomType)
                        <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                            <div class="relative overflow-hidden">
                                @if($roomType->image)
                                    <img src="{{ asset('storage/' . $roomType->image) }}" 
                                         alt="{{ $roomType->name }}" 
                                         class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-64 bg-gradient-to-br from-primary-500 to-secondary-500 flex items-center justify-center relative">
                                        <i class="fas fa-crown text-6xl text-white opacity-20"></i>
                                        <div class="absolute inset-0 bg-black/20"></div>
                                    </div>
                                @endif
                                <div class="absolute top-4 right-4">
                                    <span class="bg-white/90 backdrop-blur-sm text-primary-600 font-semibold px-3 py-1 rounded-full text-sm shadow-sm">
                                        {{ $roomType->capacity }} {{ $roomType->capacity == 1 ? 'Guest' : 'Guests' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-2xl font-semibold text-gray-800 group-hover:text-primary-600 transition-colors duration-300">
                                        {{ $roomType->name }}
                                    </h3>
                                    <div class="text-right">
                                        <span class="text-2xl font-bold text-primary-600">KES {{ number_format($roomType->base_price) }}</span>
                                        <span class="text-gray-500 text-sm block">per night</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    {{ Str::limit($roomType->description, 120) }}
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                        <span class="flex items-center">
                                            <i class="fas fa-wifi mr-2"></i> WiFi
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-tv mr-2"></i> Smart TV
                                        </span>
                                    </div>
                                    <a href="{{ route('rooms.show', $roomType->id) }}" 
                                       class="bg-primary-500 hover:bg-primary-600 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 flex items-center justify-center shadow-sm hover:shadow-md group-hover:bg-primary-600">
                                        <span>View Suite</span>
                                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                    <i class="fas fa-door-open text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-semibold text-gray-600 mb-2">Rooms Coming Soon</h3>
                    <p class="text-gray-500 max-w-md mx-auto">We're preparing exceptional accommodations for your luxury stay.</p>
                </div>
            @endif

            <div class="text-center mt-12">
                <a href="{{ route('rooms.index') }}" class="bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 text-white font-semibold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center mx-auto w-fit">
                    <i class="fas fa-star mr-3"></i>
                    Explore All Luxury Suites
                </a>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase">Testimonials</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mt-2 mb-4">What Our Guests Say</h2>
                <p class="text-gray-600 text-xl">Experience the Delux difference through the eyes of our valued guests</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center text-white font-semibold">
                            S
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">Sarah Johnson</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"The M-Pesa payment made booking so effortless. The suite was beyond luxurious - attention to detail was remarkable!"</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center text-white font-semibold">
                            M
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">Michael Chen</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Instant booking confirmation and the most comfortable bed I've ever slept in. Delux truly understands luxury hospitality."</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full flex items-center justify-center text-white font-semibold">
                            A
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">Amina Patel</h4>
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"From the seamless booking process to the exceptional service, every moment at Delux was perfect. Will definitely return!"</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="relative bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-20 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-32 translate-x-32"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/5 rounded-full translate-y-48 -translate-x-48"></div>
        
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <i class="fas fa-gem text-6xl mb-8 text-white/80"></i>
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready for an Unforgettable Experience?</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto leading-relaxed">
                Join the Delux family and discover why we're the preferred choice for luxury accommodations
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                @guest
                    <a href="{{ route('register') }}" class="bg-white text-primary-600 hover:bg-gray-50 font-semibold py-4 px-8 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 flex items-center justify-center">
                        <i class="fas fa-user-plus mr-3"></i>
                        Create Your Account
                    </a>
                    <a href="{{ route('login') }}" class="bg-primary-500 hover:bg-primary-400 text-white font-semibold py-4 px-8 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 flex items-center justify-center border border-white/20">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Sign In
                    </a>
                @else
                    <a href="{{ route('guest.rooms.index') }}" class="bg-white text-primary-600 hover:bg-gray-50 font-semibold py-4 px-8 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 flex items-center justify-center">
                        <i class="fas fa-search mr-3"></i>
                        Discover Luxury Suites
                    </a>
                @endguest
            </div>
            <p class="text-white/70 mt-6 text-sm">
                Already have an account? <a href="{{ route('login') }}" class="text-white font-semibold hover:text-white/90 underline">Sign in here</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('app', () => ({
            init() {
                // Any initialization code for the home page
            }
        }))
    })
</script>
@endsection