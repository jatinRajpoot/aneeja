<?php
// Get customizer values for footer
$hospital_name = aneja_get('aneja_hospital_name', 'Aneja Hospitals');
$hospital_sub  = aneja_get('aneja_hospital_subtitle', 'Multispeciality Hospital');
$footer_desc   = aneja_get('aneja_footer_desc', 'Established over 25 years ago, Aneja Bhogal Multispeciality Hospital has been a trusted name in Sonipat, delivering top-notch medical care with a patient-centric approach.');
$copyright     = aneja_get('aneja_copyright', 'Aneja Bhogal Multispeciality Hospital & Aneja Wellness Center. All Rights Reserved.');
$phone_1       = aneja_get('aneja_phone_1', '+91-9812591077');
$phone_2       = aneja_get('aneja_phone_2', '+91-8901523993');
$email_1       = aneja_get('aneja_email_1', 'anejahospital77@gmail.com');
$whatsapp      = aneja_get('aneja_whatsapp', '919812591077');
$address       = aneja_get('aneja_address', 'Aneja Multispeciality Hospital, Opposite Huda Commercial Centre, Sikka Colony, Sector 14, Near Vivekanand Chowk, Delhi Road, Sonepat — 131001, Haryana');
$logo_url      = aneja_get_logo_url();

// Social links
$facebook  = aneja_get('aneja_facebook', 'https://www.facebook.com/parveen.aneja.3114');
$instagram = aneja_get('aneja_instagram', 'https://www.instagram.com/hospitalaneja');
$youtube   = aneja_get('aneja_youtube', 'https://www.youtube.com/@anejahospital');
$linkedin  = aneja_get('aneja_linkedin', 'https://www.linkedin.com/in/dr-parveen-aneja-48002a95');
?>

    <!-- WhatsApp Float -->
    <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">WA</a>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($hospital_name); ?>" class="logo-image">
                        <div>
                            <?php echo esc_html($hospital_name); ?>
                            <small><?php echo esc_html($hospital_sub); ?></small>
                        </div>
                    </a>
                    <p style="margin-top: 1rem;"><?php echo esc_html($footer_desc); ?></p>
                    <div class="footer-social">
                        <?php if ($facebook): ?><a href="<?php echo esc_url($facebook); ?>" target="_blank" aria-label="Facebook">FB</a><?php endif; ?>
                        <?php if ($instagram): ?><a href="<?php echo esc_url($instagram); ?>" target="_blank" aria-label="Instagram">IG</a><?php endif; ?>
                        <?php if ($youtube): ?><a href="<?php echo esc_url($youtube); ?>" target="_blank" aria-label="YouTube">YT</a><?php endif; ?>
                        <?php if ($linkedin): ?><a href="<?php echo esc_url($linkedin); ?>" target="_blank" aria-label="LinkedIn">IN</a><?php endif; ?>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Treatments</a></li>
                        <li><a href="<?php echo esc_url(home_url('/team/')); ?>">Our Doctors</a></li>
                        <li><a href="<?php echo esc_url(home_url('/testimonials/')); ?>">Patient Stories</a></li>
                        <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Health Blog</a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Book Appointment</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Departments</h4>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Orthopedics</a></li>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">General Surgery</a></li>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Dermatology</a></li>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Dentistry</a></li>
                        <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Physiotherapy</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <p><?php echo esc_html($address); ?></p>
                    <p style="margin-top: 0.5rem;"><strong>Phone:</strong> <a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_1)); ?>"><?php echo esc_html($phone_1); ?></a></p>
                    <p><strong>Phone:</strong> <a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_2)); ?>"><?php echo esc_html($phone_2); ?></a></p>
                    <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr($email_1); ?>"><?php echo esc_html($email_1); ?></a></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($copyright); ?></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
