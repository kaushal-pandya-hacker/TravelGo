<?php
// about.php - About Us
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<div class="container">
    <!-- About Hero Section -->
    <section class="about-hero">
        <h1 style="font-size: 2.75rem; font-weight: 800; margin-bottom: 10px;">About TravelGo</h1>
        <p style="font-size: 1.15rem; opacity: 0.9;">Making your travel dreams a reality since 2026</p>
    </section>

    <!-- Main Content -->
    <section class="py-40">
        <div class="grid-2">
            <div>
                <h2 class="section-title" style="font-size: 1.85rem; margin-bottom: 20px;">Who We Are</h2>
                <p style="color: var(--text-secondary); margin-bottom: 15px;">
                    TravelGo is a premium, full-service travel booking platform designed to make vacation planning simple, fun, and stress-free. Whether you are looking to scale the snow-capped Himalayas, relax on the white sands of Goa, or soak in the rich cultural history of Rajasthan, we provide curated packages tailored to meet your unique tastes and budget.
                </p>
                <p style="color: var(--text-secondary);">
                    Our modern interface and smart AI recommendation engine (powered by Python) help travelers easily filter and select their next adventure based on weather preferences, duration, and financial goals. We work with verified hospitality and travel providers worldwide to ensure top-notch safety and experience.
                </p>
            </div>
            <div>
                <!-- Simulated placeholder graphic using beautiful CSS -->
                <div style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border-radius: var(--border-radius); height: 100%; min-height: 250px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; border: 1px solid var(--border-color); text-align: center;">
                    <span style="font-size: 3.5rem; margin-bottom: 15px;">✈️</span>
                    <h3 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">Explore Beyond Boundaries</h3>
                    <p style="color: var(--text-secondary); font-size: 0.95rem; max-width: 320px;">We take care of details like accommodation and tours so you can focus entirely on creating memories.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-60" style="border-top: 1px solid var(--border-color);">
        <div class="text-center">
            <h2 class="section-title" style="font-size: 1.85rem;">Why Choose TravelGo?</h2>
            <p class="section-subtitle" style="margin-bottom: 40px;">What makes our booking agency stand out from the rest</p>
        </div>
        
        <div class="grid-3">
            <div class="card" style="padding: 30px; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 15px;">💳</div>
                <h3 style="font-weight: 700; margin-bottom: 10px; color: var(--primary-color);">Best Price Guarantee</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">We offer competitive and transparent pricing with no hidden charges, ensuring you get maximum value.</p>
            </div>
            
            <div class="card" style="padding: 30px; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 15px;">🌍</div>
                <h3 style="font-weight: 700; margin-bottom: 10px; color: var(--primary-color);">Handpicked Destinations</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Our travel experts thoroughly vet all tour packages and hotels to ensure standard security and premium comfort.</p>
            </div>
            
            <div class="card" style="padding: 30px; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 15px;">🛠️</div>
                <h3 style="font-weight: 700; margin-bottom: 10px; color: var(--primary-color);">24/7 Premium Support</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Our round-the-clock support desk is available to assist you during your travel for complete peace of mind.</p>
            </div>
        </div>
    </section>
</div>

<?php
require_once 'includes/footer.php';
?>
