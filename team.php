<?php
/**
 * Template Name: Our Doctors
 * Description: Team page template for Aneja Hospitals
 */
$page_title = "Our Doctors";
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
                <div class="section-label reveal">Our Team</div>
                <h1 class="font-heading reveal">Expert <span style="color: var(--primary);">Doctors</span></h1>
                <p class="reveal">Highly qualified and committed to providing quality medical care in an aesthetically pleasing environment.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 2rem;">
                <?php 
                $doctors = aneja_get_doctors();
                $stagger = 1;
                foreach ($doctors as $doc): 
                    $stagger_class = 'stagger-' . (($stagger - 1) % 4 + 1);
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
                <?php 
                    $stagger++;
                endforeach; 
                ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section-padding" style="background: var(--cream); text-align: center;">
        <div class="container">
            <h2 class="reveal" style="margin-bottom: 1rem;">Want to Consult Our Experts?</h2>
            <p class="reveal" style="color: var(--text-dim); max-width: 500px; margin: 0 auto 2rem;">Get in touch to schedule a consultation with any of our experienced doctors.</p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta reveal">Book Appointment →</a>
        </div>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
