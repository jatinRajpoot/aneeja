<?php require_once __DIR__ . '/../functions.php'; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aneja Bhogal Multispeciality Hospital — NABH Pre Entry Level Hospital in Sonipat with Ortho, Skin, Dental, General Physician, General Surgeon, Urology, Plastic Surgery, Aesthetic Cosmetology">
    <title><?php echo isset($page_title) ? esc_html($page_title) . ' | Aneja Hospitals' : 'Aneja Bhogal Multispeciality Hospital — Excellence in Healthcare'; ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo esc_url(aneja_get_logo_url()); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url(aneja_get_logo_url()); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php
    // Get customizer values
    $phone_1    = aneja_get('aneja_phone_1', '+91-9812591077');
    $email_1    = aneja_get('aneja_email_1', 'anejahospital77@gmail.com');
    $hospital_name = aneja_get('aneja_hospital_name', 'Aneja Hospitals');
    $hospital_sub  = aneja_get('aneja_hospital_subtitle', 'Multispeciality Hospital');
    $logo_url   = aneja_get_logo_url();
    ?>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span class="top-bar-item">
                    <span class="top-bar-label">Phone</span>
                    <a href="tel:<?php echo esc_attr(str_replace(array(' ', '-'), '', $phone_1)); ?>"><?php echo esc_html($phone_1); ?></a>
                </span>
                <span class="top-bar-item">
                    <span class="top-bar-label">Email</span>
                    <a href="mailto:<?php echo esc_attr($email_1); ?>"><?php echo esc_html($email_1); ?></a>
                </span>
            </div>
            <div class="top-bar-right">
                <span class="top-bar-item">
                    <span class="top-bar-label">24/7</span>
                    <span>24/7 Emergency Services</span>
                </span>
                <span class="top-bar-item">
                    <span class="top-bar-label">Location</span>
                    <span>Sector 14, Sonepat, Haryana</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($hospital_name); ?>" class="logo-image">
                    <div>
                        <?php echo esc_html($hospital_name); ?>
                        <small><?php echo esc_html($hospital_sub); ?></small>
                    </div>
                </a>
                <ul class="nav-links">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
                    <li><a href="<?php echo esc_url(home_url('/treatments/')); ?>">Treatments</a></li>
                    <li><a href="<?php echo esc_url(home_url('/team/')); ?>">Our Doctors</a></li>
                    <li><a href="<?php echo esc_url(home_url('/testimonials/')); ?>">Testimonials</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta">Book Appointment</a></li>
                </ul>
                <button class="menu-toggle" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </nav>
        </div>
    </header>
