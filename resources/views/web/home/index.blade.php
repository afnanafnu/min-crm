@push('styles')
@vite('resources/css/web/home/home.css')
@endpush

@push('scripts')
@vite('resources/js/web/home/home.js')
@endpush

<x-default-layout :title="'Premium Property Management'">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <h1 class="animate__animated animate__fadeInDown">Premium Property Management Solutions</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Streamline your property portfolio with our all-in-one platform. Track, rent, sell, and manage properties effortlessly.</p>
            <div class="mt-4 animate__animated animate__fadeInUp animate__delay-2s">
                <a href="#" class="btn btn-primary btn-lg me-3"><i class="fas fa-rocket me-2"></i> Get Started</a>
                <a href="#" class="btn btn-outline-light btn-lg"><i class="fas fa-play-circle me-2"></i> Watch Demo</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card animate-on-scroll">
                        <div class="stat-icon"><i class="fas fa-home"></i></div>
                        <div class="stat-number" data-count="1250">0</div>
                        <p>Properties Managed</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card animate-on-scroll">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number" data-count="850">0</div>
                        <p>Happy Clients</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card animate-on-scroll">
                        <div class="stat-icon"><i class="fas fa-city"></i></div>
                        <div class="stat-number" data-count="42">0</div>
                        <p>Cities Covered</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card animate-on-scroll">
                        <div class="stat-icon"><i class="fas fa-award"></i></div>
                        <div class="stat-number" data-count="15">0</div>
                        <p>Years Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Featured Properties</h2>
            <p class="text-center text-muted mb-5 animate-on-scroll">Discover our most sought-after properties available for rent or purchase.</p>
            <div class="row g-4">
                <!-- Example property card, can loop dynamically -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card animate-on-scroll">
                        <div class="position-relative overflow-hidden">
                            <img src="https://source.unsplash.com/600x400/?luxury,apartment,1" class="card-img-top property-img" alt="Property 1">
                            <span class="property-badge bg-primary text-white">For Sale</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Modern Residence 1</h5>
                            <p class="card-text text-muted">Stunning 3-bedroom property located in prime area with all modern amenities.</p>
                            <ul class="property-features">
                                <li><i class="fas fa-bed"></i> 3 Beds</li>
                                <li><i class="fas fa-bath"></i> 2 Baths</li>
                                <li><i class="fas fa-square"></i> 1500 sqft</li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="price-tag">$450,000</div>
                                <a href="#" class="btn btn-primary">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container position-relative" style="z-index: 2;">
            <h2 class="animate-on-scroll">Ready to Transform Your Property Management?</h2>
            <p class="lead mb-4 animate-on-scroll">Join thousands of property owners and managers who trust our platform.</p>
            <a href="#" class="btn btn-light btn-lg animate-on-scroll"><i class="fas fa-user-plus me-2"></i> Start Free Trial</a>
            <p class="mt-3 animate-on-scroll">No credit card required. 30-day free trial.</p>
        </div>
    </section>

</x-default-layout>