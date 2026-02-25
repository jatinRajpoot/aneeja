<?php
/**
 * Template Name: Testimonials
 * Description: Testimonials page template for Aneja Hospitals
 */
$page_title = "Testimonials";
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
                <div class="section-label reveal">Patient Stories</div>
                <h1 class="font-heading reveal">What Our <span style="color: var(--primary);">Patients</span> Say</h1>
                <p class="reveal">Real stories from the families and patients who trust Aneja Hospitals with their health.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 2rem;">
                <div class="testimonial-card reveal stagger-1">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>I highly rely on them for various kinds of treatments. The staff is very professional and Dr. Bhogal is an excellent surgeon. My knee replacement surgery was a great success.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">RS</div>
                        <div>
                            <h4>Rishabh Shah</h4>
                            <p>Orthopedic Patient</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card reveal stagger-2">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>The dermatology department is outstanding. Dr. Aneja and team provided excellent skin treatment. The new wellness clinic has transformed my experience completely.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">PV</div>
                        <div>
                            <h4>Priya Vora</h4>
                            <p>Dermatology Patient</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card reveal stagger-3">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>Best hospital in Sonipat hands down. We've been trusting Aneja Hospitals for over 15 years now. The care, attention, and medical expertise is unmatched in the region.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">AK</div>
                        <div>
                            <h4>Ajay Kumar</h4>
                            <p>Family Healthcare</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card reveal stagger-4">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>Had my dental treatment here. The dentistry department is well-equipped with the latest machines. Staff is very helpful and the hygiene standards are top-notch.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">SM</div>
                        <div>
                            <h4>Sneha Malik</h4>
                            <p>Dental Patient</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card reveal stagger-1">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>My father's hip replacement surgery was performed by Dr. S.S. Bhogal. Exceptional care throughout the process — from admission to post-op recovery. Truly grateful.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">RG</div>
                        <div>
                            <h4>Rahul Gupta</h4>
                            <p>Orthopedic Surgery</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card reveal stagger-2">
                    <span class="quote-mark">"</span>
                    <div class="stars">5/5</div>
                    <blockquote>The physiotherapy department helped me recover from a sports injury in record time. Very professional approach and the latest equipment. Highly recommended.</blockquote>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">VT</div>
                        <div>
                            <h4>Vikram Tanwar</h4>
                            <p>Physiotherapy Patient</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section-padding" style="background: var(--cream); text-align: center;">
        <div class="container">
            <h2 class="reveal" style="margin-bottom: 1rem;">Experience Our Care</h2>
            <p class="reveal" style="color: var(--text-dim); max-width: 500px; margin: 0 auto 2rem;">Join thousands of satisfied patients who trust Aneja Hospitals with their health.</p>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta reveal">Book Your Appointment →</a>
        </div>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
