<?php
/**
 * Template Name: Contact Us
 * Description: Contact page template for Aneja Hospitals
 */
$page_title = "Contact Us";
include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();

// Get customizer values
$phone_1    = aneja_get('aneja_phone_1', '+91-9812591077');
$phone_2    = aneja_get('aneja_phone_2', '+91-8901523993');
$landline_1 = aneja_get('aneja_landline_1', '0130-2234497');
$landline_2 = aneja_get('aneja_landline_2', '0130-2237777');
$email_1    = aneja_get('aneja_email_1', 'anejahospital77@gmail.com');
$email_2    = aneja_get('aneja_email_2', 'anejahospital907@gmail.com');
$address    = aneja_get('aneja_address', 'Aneja Multispeciality Hospital, Opposite Huda Commercial Centre, Sikka Colony, Sector 14, Near Vivekanand Chowk, Delhi Road, Sonepat — 131001, Haryana');
$map_url    = aneja_get('aneja_map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3493.8!2d77.02!3d28.98!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sSonepat%2C+Haryana!5e0!3m2!1sen!2sin!4v1');
?>

<main>
<?php if ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <section class="section-padding" style="margin-top: 2rem;">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Get in Touch</div>
                <h1 class="font-heading reveal">Book an <span style="color: var(--primary);">Appointment</span></h1>
                <p class="reveal">Reach out to us for appointments, queries, or emergencies. We're here 24/7.</p>
            </div>

            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="reveal-left">
                    <div class="contact-info-item">
                        <div class="contact-icon">ER</div>
                        <div>
                            <h4>Emergency</h4>
                            <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_1)); ?>"><?php echo esc_html($phone_1); ?></a></p>
                            <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_2)); ?>"><?php echo esc_html($phone_2); ?></a></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">PH</div>
                        <div>
                            <h4>Landline</h4>
                            <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $landline_1)); ?>"><?php echo esc_html($landline_1); ?></a></p>
                            <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $landline_2)); ?>"><?php echo esc_html($landline_2); ?></a></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">LOC</div>
                        <div>
                            <h4>Location</h4>
                            <p><?php echo nl2br(esc_html($address)); ?></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">EM</div>
                        <div>
                            <h4>Email</h4>
                            <p><a href="mailto:<?php echo esc_attr($email_1); ?>"><?php echo esc_html($email_1); ?></a></p>
                            <p><a href="mailto:<?php echo esc_attr($email_2); ?>"><?php echo esc_html($email_2); ?></a></p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="card reveal-right" style="padding: 2.5rem;">
                    <h3 class="font-heading" style="margin-bottom: 1.5rem;">Send Us a Message</h3>
                    <form action="#" method="post">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="+91-XXXXX-XXXXX" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com">
                        </div>
                        <div class="form-group">
                            <label for="department">Department</label>
                            <select id="department" name="department">
                                <option value="">Select a Department</option>
                                <option value="orthopedics">Orthopedics</option>
                                <option value="anesthesia">Anesthesia & Critical Care</option>
                                <option value="dentistry">Dentistry</option>
                                <option value="dermatology">Dermatology</option>
                                <option value="general-surgery">General Surgery</option>
                                <option value="internal-medicine">Internal Medicine</option>
                                <option value="pathology">Pathology</option>
                                <option value="physiotherapy">Physiotherapy</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" placeholder="Describe your symptoms or query..."></textarea>
                        </div>
                        <button type="submit" class="btn-cta" style="width: 100%; justify-content: center; border: none;">Send Message →</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section class="map-placeholder">
        <iframe
            src="<?php echo esc_url($map_url); ?>"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Aneja Hospitals Location">
        </iframe>
    </section>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
