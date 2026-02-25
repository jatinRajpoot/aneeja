<?php
/**
 * Template Name: About Us
 * Description: About page template for Aneja Hospitals
 */
$page_title = "About Us";
include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();
$hospital_image = rtrim(get_template_directory_uri(), '/') . '/assets/hospitalpic.jpeg';
?>

<main>
<?php if ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <!-- Page Header -->
    <section class="section-padding" style="margin-top: 2rem; background: var(--cream);">
        <div class="container">
            <div class="about-grid">
                <div class="reveal-left">
                    <div class="section-label" style="justify-content: flex-start;">About Us</div>
                    <h1 class="font-heading" style="font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 1.5rem;">Healing with <span class="text-accent">Purpose</span> & Precision.</h1>
                    <p style="color: var(--text-dim); margin-bottom: 1.5rem;">Welcome to Aneja Hospitals, where healthcare meets excellence. Established over 25 years ago, Aneja Bhogal Multispeciality Hospital has been a trusted name in Sonipat, delivering top-notch medical care with a patient-centric approach.</p>
                    <p style="color: var(--text-dim); margin-bottom: 1.5rem;">Recognized for its expertise in orthopedics and a wide range of specialty treatments, the hospital stands as a beacon of trust and innovation in the region. Under the leadership of Dr. Parveen Aneja, who holds a Post Graduate Diploma in Hospital Management (PGDHM) from the prestigious National Institute of Health and Family Welfare (NIHFW), New Delhi, the hospital has consistently evolved to meet the needs of the community.</p>
                    <p style="color: var(--text-dim);">Dr. Aneja's vision, combined with a dedicated team of multi-specialists, ensures comprehensive care for every patient. Our facilities now include Aneja Wellness Clinic, which provides advanced slimming, skin, hair, laser, and Ayurvedic treatments — offering a one-stop destination for health and well-being.</p>
                </div>
                <div class="about-image reveal-right">
                    <img src="<?php echo esc_url($hospital_image); ?>" alt="Aneja Hospitals building">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section-padding">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem;">
                <div class="card reveal stagger-1" style="border-left: 4px solid var(--primary);">
                    <div class="card-icon">MS</div>
                    <h3 class="font-heading" style="margin-bottom: 1rem;">Our Mission</h3>
                    <p>At Aneja Hospitals, our mission is to provide comprehensive, high-quality, and compassionate healthcare services to our community. We strive to combine advanced medical expertise with personalized care, ensuring the well-being of every patient.</p>
                    <p style="margin-top: 1rem; color: var(--text-dim);">Guided by a commitment to innovation, excellence, and integrity, we aim to create a holistic healthcare ecosystem that integrates modern medicine, wellness, and preventive care. Our goal is to empower individuals to lead healthier lives while setting new benchmarks in patient care and medical excellence.</p>
                </div>
                <div class="card reveal stagger-2" style="border-left: 4px solid var(--accent);">
                    <div class="card-icon">VS</div>
                    <h3 class="font-heading" style="margin-bottom: 1rem;">Our Vision</h3>
                    <p>Our vision at Aneja Hospitals is to become a leading healthcare institution recognized for excellence, innovation, and patient-centric care. We aspire to create a holistic medical and wellness ecosystem that combines cutting-edge technology, advanced treatments, and personalized attention.</p>
                    <p style="margin-top: 1rem; color: var(--text-dim);">We envision a future where accessible, affordable, and comprehensive healthcare empowers individuals to achieve optimal health and well-being. Through continuous growth, collaboration, and dedication, we aim to set new standards in healthcare delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="section-padding" style="background: var(--bg-surface);">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Our Pillars</div>
                <h2 class="reveal">Core Values</h2>
            </div>
            <div class="values-grid">
                <div class="value-card reveal stagger-1">
                    <div class="value-number">01</div>
                    <h4>Trust & Integrity</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Unwavering commitment to ethical medical practices and patient trust built over 25 years.</p>
                </div>
                <div class="value-card reveal stagger-2">
                    <div class="value-number">02</div>
                    <h4>Innovation</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Continuously adopting the latest health technologies and treatment methods.</p>
                </div>
                <div class="value-card reveal stagger-3">
                    <div class="value-number">03</div>
                    <h4>Compassion</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Deep empathy for every patient's journey, treating every individual with dignity and care.</p>
                </div>
                <div class="value-card reveal stagger-4">
                    <div class="value-number">04</div>
                    <h4>Excellence</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Setting new benchmarks in patient care, medical delivery, and holistic wellness.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Wellness Clinic -->
    <section class="section-padding">
        <div class="container">
            <div class="about-grid">
                <div class="about-image reveal-left" style="height: 400px;">
                    <span style="font-size: 4rem; opacity: 0.12; color: var(--primary);">WELL</span>
                </div>
                <div class="reveal-right">
                    <div class="section-label" style="justify-content: flex-start;">Wellness</div>
                    <h2 style="margin-bottom: 1.5rem;">Aneja Wellness Clinic</h2>
                    <p style="color: var(--text-dim); margin-bottom: 1rem;">Our Wellness Clinic provides advanced treatments combining modern medicine with holistic therapies.</p>
                    <ul style="color: var(--text-dim); font-size: 0.95rem; line-height: 2.4;">
                        <li>Advanced Slimming & Weight Loss</li>
                        <li>Skin & Hair Treatments</li>
                        <li>Laser Therapies</li>
                        <li>Ayurvedic & Herbal Treatments</li>
                        <li>Stress & Diabetes Management</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
