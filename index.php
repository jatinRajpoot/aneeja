<?php
/**
 * Template Name: Homepage
 * Description: Homepage template for Aneja Hospitals
 */
$page_title = "Home";
include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();

// Get customizer values
$hero_badge    = aneja_get('aneja_hero_badge', 'NABH Pre Entry Level Hospital');
$hero_title    = aneja_get('aneja_hero_title', 'Where Healthcare Meets Excellence.');
$hero_subtitle = aneja_get('aneja_hero_subtitle', 'Established over 25 years ago, Aneja Bhogal Multispeciality Hospital is Sonipat\'s most trusted name for comprehensive, compassionate medical care.');

$stat_years    = aneja_get('aneja_stat_years', '25');
$stat_depts    = aneja_get('aneja_stat_depts', '8');
$stat_patients = aneja_get('aneja_stat_patients', '15');
$stat_doctors  = aneja_get('aneja_stat_doctors', '10');

$about_title  = aneja_get('aneja_about_title', 'A Legacy of Trust, Care & Innovation');
$about_text_1 = aneja_get('aneja_about_text_1', 'Welcome to Aneja Hospitals, where healthcare meets excellence. Under the leadership of Dr. Parveen Aneja, who holds a Post Graduate Diploma in Hospital Management (PGDHM) from the prestigious National Institute of Health and Family Welfare (NIHFW), New Delhi, the hospital has consistently evolved to meet the needs of the community.');
$about_text_2 = aneja_get('aneja_about_text_2', 'Our facilities now include Aneja Wellness Clinic, which provides advanced slimming, skin, hair, laser, and Ayurvedic treatments — offering a one-stop destination for health and well-being.');
$hospital_image = rtrim(get_template_directory_uri(), '/') . '/assets/hospitalpic.jpeg';

$cta_title = aneja_get('aneja_cta_title', 'Need Medical Assistance?');
$cta_text  = aneja_get('aneja_cta_text', 'Our team is available 24/7 for emergencies. Book an appointment or call us directly.');
$phone_1   = aneja_get('aneja_phone_1', '+91-9812591077');
?>

<main>
<?php if ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <!-- Hero Section -->
    <section class="hero" style="--hero-bg-image: url('<?php echo esc_url($hospital_image); ?>');">
        <div class="container">
            <div class="hero-content reveal">
                <div class="hero-badge"><?php echo esc_html($hero_badge); ?></div>
                <h1 class="font-heading">Where <span class="text-accent">Healthcare</span> Meets Excellence.</h1>
                <p><?php echo esc_html($hero_subtitle); ?></p>
                <div class="hero-btns">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta">Book Appointment →</a>
                    <a href="<?php echo esc_url(home_url('/treatments/')); ?>" class="btn-cta btn-cta-outline">Our Treatments</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <h3><span data-count="<?php echo esc_attr($stat_years); ?>" data-suffix="+">0</span></h3>
                        <p>Years of Service</p>
                    </div>
                    <div class="hero-stat">
                        <h3><span data-count="<?php echo esc_attr($stat_depts); ?>" data-suffix="+">0</span></h3>
                        <p>Departments</p>
                    </div>
                    <div class="hero-stat">
                        <h3><span data-count="<?php echo esc_attr($stat_patients); ?>" data-suffix="k+">0</span></h3>
                        <p>Happy Patients</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialized Treatments -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Our Specialities</div>
                <h2 class="reveal">Comprehensive Medical <br>Departments</h2>
                <p class="reveal">Expert medical care across multiple specialties, powered by advanced technology.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                <div class="card reveal stagger-1">
                    <div class="card-icon">ORTHO</div>
                    <h3 class="font-heading">Orthopedics</h3>
                    <p>Arthroscopic surgery, hip/shoulder/knee replacement, and comprehensive bone & joint care with robotic precision.</p>
                </div>
                <div class="card reveal stagger-2">
                    <div class="card-icon">SURG</div>
                    <h3 class="font-heading">General Surgery</h3>
                    <p>Expert whole-person medical care before, during, and following any surgical therapy with advanced techniques.</p>
                </div>
                <div class="card reveal stagger-3">
                    <div class="card-icon">DERM</div>
                    <h3 class="font-heading">Dermatology</h3>
                    <p>Comprehensive skin care with advanced cosmetic and clinical dermatology treatments by expert practitioners.</p>
                </div>
                <div class="card reveal stagger-4">
                    <div class="card-icon">DENT</div>
                    <h3 class="font-heading">Dentistry</h3>
                    <p>Complete dental care from preventive treatments to advanced oral surgery, keeping your smile healthy and bright.</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2.5rem;">
                <a href="<?php echo esc_url(home_url('/treatments/')); ?>" class="btn-cta btn-cta-outline reveal">View All Departments →</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section section-padding">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item reveal stagger-1">
                    <h2><span data-count="<?php echo esc_attr($stat_years); ?>" data-suffix="+">0</span></h2>
                    <p>Years of Excellence</p>
                </div>
                <div class="stat-item reveal stagger-2">
                    <h2><span data-count="<?php echo esc_attr($stat_depts); ?>" data-suffix="">0</span></h2>
                    <p>Departments</p>
                </div>
                <div class="stat-item reveal stagger-3">
                    <h2><span data-count="<?php echo esc_attr($stat_patients); ?>" data-suffix="k+">0</span></h2>
                    <p>Happy Patients</p>
                </div>
                <div class="stat-item reveal stagger-4">
                    <h2><span data-count="<?php echo esc_attr($stat_doctors); ?>" data-suffix="+">0</span></h2>
                    <p>Expert Doctors</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="about-section section-padding">
        <div class="container">
            <div class="about-grid">
                <div class="about-image reveal-left">
                    <img src="<?php echo esc_url($hospital_image); ?>" alt="Aneja Hospitals building" loading="lazy">
                </div>
                <div class="reveal-right">
                    <div class="section-label" style="justify-content: flex-start;">About Us</div>
                    <h2 style="margin-bottom: 1.5rem;"><?php echo esc_html($about_title); ?></h2>
                    <p style="color: var(--text-dim); margin-bottom: 1.5rem;"><?php echo esc_html($about_text_1); ?></p>
                    <p style="color: var(--text-dim); margin-bottom: 2rem;"><?php echo esc_html($about_text_2); ?></p>
                    <a href="<?php echo esc_url(home_url('/about/')); ?>" class="btn-cta btn-cta-outline">Learn More About Us →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Doctors Preview (Dynamic from CPT) -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Our Team</div>
                <h2 class="reveal">Meet Our Expert Doctors</h2>
                <p class="reveal">Highly qualified and committed to providing quality medical care with compassion.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem;">
                <?php 
                $doctors = aneja_get_doctors();
                $shown = 0;
                foreach ($doctors as $doc): 
                    if ($shown >= 4) break; // Show max 4 on homepage
                    $shown++;
                    $stagger_class = 'stagger-' . $shown;
                ?>
                    <div class="doctor-card reveal <?php echo $stagger_class; ?>">
                        <div class="doctor-image">
                            <?php if (!empty($doc['image'])): ?>
                                <img src="<?php echo esc_url($doc['image']); ?>" alt="<?php echo esc_attr($doc['name']); ?>" loading="lazy">
                            <?php else: ?>
                                <span class="placeholder">No Image</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-heading"><?php echo esc_html($doc['name']); ?></h3>
                        <p class="role"><?php echo esc_html($doc['role']); ?></p>
                        <p class="quals"><?php echo esc_html($doc['quals']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 2.5rem;">
                <a href="<?php echo esc_url(home_url('/team/')); ?>" class="btn-cta btn-cta-outline reveal">View Full Team →</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background: var(--cream);">
        <div class="container" style="text-align: center;">
            <h2 class="reveal" style="margin-bottom: 1rem;"><?php echo esc_html($cta_title); ?></h2>
            <p class="reveal" style="color: var(--text-dim); max-width: 500px; margin: 0 auto 2rem;">
                <?php echo esc_html($cta_text); ?>
            </p>
            <div class="reveal" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta">Book Appointment →</a>
                <a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_1)); ?>" class="btn-cta btn-cta-accent">Call Now: <?php echo esc_html($phone_1); ?></a>
            </div>
        </div>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
