<?php
/**
 * Template Name: Treatments
 * Description: Treatments page template for Aneja Hospitals
 */
$page_title = "Treatments";
include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();
?>

<main>
<?php if ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <section class="section-padding" style="margin-top: 2rem;">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Our Specialties</div>
                <h1 class="font-heading reveal">Advanced <span style="color: var(--primary);">Treatments</span></h1>
                <p class="reveal">Comprehensive healthcare powered by the latest medical technology and a team of expert specialists across 8 departments.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                <div class="treatment-card reveal stagger-1">
                    <div class="treatment-icon">ORTH</div>
                    <h3 class="font-heading">Orthopedics</h3>
                    <p>We supply a selection of services such as arthroscopic surgery, surgery of the hand and upper extremities, and adult reconstructive surgery such as hip, shoulder and knee replacement.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-2">
                    <div class="treatment-icon">ACC</div>
                    <h3 class="font-heading">Anesthesia & Critical Care</h3>
                    <p>Our anesthesiology staff is here to help you know your choices and make the best decisions for your own procedure, and for you personally.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-3">
                    <div class="treatment-icon">DENT</div>
                    <h3 class="font-heading">Dentistry</h3>
                    <p>Complete dental solutions from preventive care to advanced oral surgery. We treat cavities, gum disease, plaque, and provide cosmetic dentistry.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-4">
                    <div class="treatment-icon">DERM</div>
                    <h3 class="font-heading">Dermatology</h3>
                    <p>Our dermatology team ensures you receive the care you deserve to keep your skin healthy and looking great with advanced cosmetic and clinical treatments.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-1">
                    <div class="treatment-icon">SURG</div>
                    <h3 class="font-heading">General Surgery</h3>
                    <p>Our objective is to provide expert whole-person medical care, before, during, and following any therapy using advanced surgical techniques.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-2">
                    <div class="treatment-icon">INT</div>
                    <h3 class="font-heading">Internal Medicine</h3>
                    <p>When you're not feeling well, you want to be seen by a provider who understands you and your history. Our team provides personalized internal medicine care.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-3">
                    <div class="treatment-icon">PATH</div>
                    <h3 class="font-heading">Pathology</h3>
                    <p>The Department of Pathology and Laboratory Medicine provides comprehensive clinical and anatomical pathology services to the people of Sonipat and nearby areas.</p>
                    <span class="read-more">Learn More →</span>
                </div>

                <div class="treatment-card reveal stagger-4">
                    <div class="treatment-icon">PHYS</div>
                    <h3 class="font-heading">Physiotherapy</h3>
                    <p>Comprehensive physiotherapy services beyond just back and sports injuries — our experts deal with a wide range of musculoskeletal and neurological conditions.</p>
                    <span class="read-more">Learn More →</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Orthopedic Detail Section -->
    <section class="section-padding" style="background: var(--cream);">
        <div class="container">
            <div class="about-grid">
                <div class="reveal-left">
                    <div class="section-label" style="justify-content: flex-start;">Featured Department</div>
                    <h2 style="margin-bottom: 1rem;">Orthopedic Care — For a Full & Vibrant Life</h2>
                    <p style="color: var(--text-dim); margin-bottom: 1.5rem;">Ligaments and tendons. Joints and ligaments. When they are working perfectly, you presume these elements will always be there. At Aneja Hospital, we are here to handle the pain and supply expert orthopedic remedies — from physical treatment to joint replacement operation.</p>
                    <p style="color: var(--text-dim); margin-bottom: 1.5rem;">Our advanced screenings for accurate diagnosis include:</p>
                    <ul style="color: var(--text-dim); font-size: 0.95rem; line-height: 2.4;">
                        <li>Bone Scans & Bone Density Scans</li>
                        <li>CT Scans & MRIs</li>
                        <li>Ultrasounds & X-Rays</li>
                        <li>Arthroscopic Surgery</li>
                        <li>Hip, Shoulder & Knee Replacement</li>
                    </ul>
                </div>
                <div class="about-image reveal-right" style="height: 420px;">
                    <span style="font-size: 4rem; opacity: 0.12; color: var(--primary);">ORTHO</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section-padding" style="text-align: center;">
        <div class="container">
            <h2 class="reveal" style="margin-bottom: 1rem;">Need a Consultation?</h2>
            <p class="reveal" style="color: var(--text-dim); max-width: 500px; margin: 0 auto 2rem;">Our specialists are available for consultations. Book an appointment today.</p>
            <div class="reveal" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta">Book Appointment →</a>
                <a href="tel:+919812591077" class="btn-cta btn-cta-accent">+91-9812591077</a>
            </div>
        </div>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
