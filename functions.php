<?php
/**
 * Aneja Hospitals Theme Functions
 *
 * @package Aneja_Hospitals
 * @version 3.0.0
 */

// ═══════════════════════════════════════
// STUB FUNCTIONS (for standalone preview outside WordPress)
// ═══════════════════════════════════════
if (!function_exists('wp_head')) {
    function wp_head() {}
    function wp_footer() {}
    function wp_body_open() {}
    function esc_url($url) { return htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); }
    function esc_html($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
    function esc_attr($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
    function home_url($path = '/') { return $path; }
    function language_attributes() { echo 'lang="en"'; }
    function bloginfo($show) { 
        if ($show === 'charset') echo 'UTF-8'; 
        if ($show === 'name') echo 'Aneja Hospitals';
    }
    function body_class() { echo 'class="aneja-theme"'; }
    function get_template_directory_uri() { return '.'; }
    function add_action() {}
    function add_filter($hook, $callback) {}
    function add_theme_support() {}
    function register_nav_menus() {}
    function get_theme_mod($name, $default = '') { return $default; }
    function wp_nav_menu($args = array()) {}
    function has_nav_menu($location) { return false; }
    function the_custom_logo() {}
    function has_custom_logo() { return false; }
    function register_post_type() {}
    function post_type_exists($post_type) { return false; }
    function is_plugin_active($plugin) { return false; }
    function add_image_size() {}
    function the_content() {}
    function have_posts() { return false; }
    function the_post() {}
    function get_the_title() { return ''; }
    function get_the_post_thumbnail_url() { return ''; }
    function get_post_meta() { return ''; }
    function sanitize_text_field($str) { return $str; }
    function absint($val) { return abs(intval($val)); }
}

// Check if we are in WordPress or standalone
define('ANEJA_IN_WP', function_exists('add_action') && !defined('STANDALONE_PREVIEW'));

// ═══════════════════════════════════════
// THEME SETUP
// ═══════════════════════════════════════
if (ANEJA_IN_WP) {
    add_action('after_setup_theme', 'aneja_theme_setup');
    add_action('wp_enqueue_scripts', 'aneja_enqueue_assets');
    add_action('init', 'aneja_register_post_types');
    add_action('customize_register', 'aneja_customize_register');
    add_action('init', 'aneja_register_doctor_meta');
    
    // Elementor Support
    add_action('after_setup_theme', 'aneja_elementor_support');
    add_action('elementor/theme/register_locations', 'aneja_elementor_locations');
    
    // Add Elementor category
    add_action('elementor/elements/categories_registered', 'aneja_elementor_category');
    
    // Flush rewrite rules on theme switch
    add_action('after_switch_theme', 'aneja_flush_rewrite_rules');
}

// ═══════════════════════════════════════
// ENQUEUE STYLES & SCRIPTS
// ═══════════════════════════════════════
function aneja_enqueue_assets() {
    wp_enqueue_style('aneja-main-style', get_template_directory_uri() . '/assets/css/style.css', array(), '3.0.0');
    wp_enqueue_script('aneja-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '3.0.0', true);
}

// ═══════════════════════════════════════
// THEME SUPPORT
// ═══════════════════════════════════════
function aneja_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
    ));
    add_theme_support('custom-logo', array(
        'height'      => 89,
        'width'       => 180,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('custom-header');
    add_theme_support('custom-background');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    // Image sizes for doctors and blogs
    add_image_size('doctor-card', 400, 500, true);
    add_image_size('blog-card', 600, 400, true);
    add_image_size('blog-featured', 1200, 600, true);

    register_nav_menus(array(
        'primary_menu' => 'Primary Menu',
        'footer_menu'  => 'Footer Menu',
    ));
}

// ═══════════════════════════════════════
// ELEMENTOR SUPPORT
// ═══════════════════════════════════════
function aneja_elementor_support() {
    // Let Elementor manage page title
    add_theme_support('elementor');
    
    // Allow Elementor full-width and canvas templates
    add_theme_support('elementor-default-template', array(
        'default'    => true,
        'full_width' => true,
        'canvas'     => true,
    ));
}

function aneja_elementor_locations($elementor_theme_manager) {
    // Register theme locations for Elementor Theme Builder
    $elementor_theme_manager->register_location('header');
    $elementor_theme_manager->register_location('footer');
    $elementor_theme_manager->register_location('single');
    $elementor_theme_manager->register_location('archive');
}

function aneja_elementor_category($elements_manager) {
    $elements_manager->add_category(
        'aneja-hospitals',
        array(
            'title' => 'Aneja Hospitals',
            'icon'  => 'fa fa-hospital-o',
        )
    );
}

// Check if Elementor is active
function aneja_is_elementor_active() {
    return defined('ELEMENTOR_VERSION');
}

// Check if current page is built with Elementor
function aneja_is_built_with_elementor() {
    if (!aneja_is_elementor_active()) return false;
    if (!function_exists('\\Elementor\\Plugin')) return false;
    
    $post_id = get_the_ID();
    if (!$post_id) return false;
    
    return \Elementor\Plugin::$instance->documents->get($post_id)->is_built_with_elementor();
}

// ═══════════════════════════════════════
// CUSTOM POST TYPE: DOCTORS
// ═══════════════════════════════════════
function aneja_register_post_types() {
    // Doctors CPT
    register_post_type('doctor', array(
        'labels' => array(
            'name'               => 'Doctors',
            'singular_name'      => 'Doctor',
            'add_new'            => 'Add New Doctor',
            'add_new_item'       => 'Add New Doctor',
            'edit_item'          => 'Edit Doctor',
            'new_item'           => 'New Doctor',
            'view_item'          => 'View Doctor',
            'search_items'       => 'Search Doctors',
            'not_found'          => 'No doctors found',
            'not_found_in_trash' => 'No doctors found in trash',
            'all_items'          => 'All Doctors',
            'menu_name'          => 'Doctors',
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-businessman',
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'elementor'),
        'rewrite'      => array('slug' => 'doctor'),
        'show_in_rest' => true,
        'menu_position' => 5,
    ));

    // Departments Taxonomy
    register_taxonomy('department', 'doctor', array(
        'labels' => array(
            'name'          => 'Departments',
            'singular_name' => 'Department',
            'add_new_item'  => 'Add New Department',
        ),
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'department'),
        'show_in_rest' => true,
    ));
}

function aneja_register_doctor_meta() {
    // Doctor custom fields (also accessible from Elementor Dynamic Tags)
    register_post_meta('doctor', '_doctor_role', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'description'  => 'Doctor\'s Role/Position',
        'auth_callback' => function() { return current_user_can('edit_posts'); },
    ));
    register_post_meta('doctor', '_doctor_qualifications', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'description'  => 'Doctor\'s Qualifications',
        'auth_callback' => function() { return current_user_can('edit_posts'); },
    ));
    register_post_meta('doctor', '_doctor_experience', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'description'  => 'Years of Experience',
        'auth_callback' => function() { return current_user_can('edit_posts'); },
    ));
    register_post_meta('doctor', '_doctor_specialization', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
        'description'  => 'Specialization',
        'auth_callback' => function() { return current_user_can('edit_posts'); },
    ));
    register_post_meta('doctor', '_doctor_order', array(
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'integer',
        'description'  => 'Display Order',
        'auth_callback' => function() { return current_user_can('edit_posts'); },
    ));
}

// Add meta boxes for doctor custom fields in admin
if (ANEJA_IN_WP) {
    add_action('add_meta_boxes', 'aneja_doctor_meta_boxes');
    add_action('save_post_doctor', 'aneja_save_doctor_meta');
}

function aneja_doctor_meta_boxes() {
    add_meta_box(
        'doctor_details',
        'Doctor Details',
        'aneja_doctor_meta_box_html',
        'doctor',
        'normal',
        'high'
    );
}

function aneja_doctor_meta_box_html($post) {
    wp_nonce_field('aneja_doctor_meta', 'aneja_doctor_nonce');
    
    $role = get_post_meta($post->ID, '_doctor_role', true);
    $quals = get_post_meta($post->ID, '_doctor_qualifications', true);
    $exp = get_post_meta($post->ID, '_doctor_experience', true);
    $spec = get_post_meta($post->ID, '_doctor_specialization', true);
    $order = get_post_meta($post->ID, '_doctor_order', true);
    ?>
    <style>
        .aneja-meta-row { margin-bottom: 15px; }
        .aneja-meta-row label { display: block; font-weight: 600; margin-bottom: 5px; }
        .aneja-meta-row input { width: 100%; padding: 8px; }
        .aneja-meta-row small { color: #666; }
    </style>
    <div class="aneja-meta-row">
        <label for="doctor_role">Role / Position</label>
        <input type="text" id="doctor_role" name="doctor_role" value="<?php echo esc_attr($role); ?>" placeholder="e.g., Senior Orthopaedic Surgeon">
        <small>The doctor's title/position displayed on cards</small>
    </div>
    <div class="aneja-meta-row">
        <label for="doctor_qualifications">Qualifications</label>
        <input type="text" id="doctor_qualifications" name="doctor_qualifications" value="<?php echo esc_attr($quals); ?>" placeholder="e.g., MBBS, MS (Ortho)">
        <small>Degrees and certifications</small>
    </div>
    <div class="aneja-meta-row">
        <label for="doctor_specialization">Specialization</label>
        <input type="text" id="doctor_specialization" name="doctor_specialization" value="<?php echo esc_attr($spec); ?>" placeholder="e.g., Joint Replacement, Arthroscopy">
        <small>Area of expertise</small>
    </div>
    <div class="aneja-meta-row">
        <label for="doctor_experience">Years of Experience</label>
        <input type="text" id="doctor_experience" name="doctor_experience" value="<?php echo esc_attr($exp); ?>" placeholder="e.g., 25+ Years">
    </div>
    <div class="aneja-meta-row">
        <label for="doctor_order">Display Order</label>
        <input type="number" id="doctor_order" name="doctor_order" value="<?php echo esc_attr($order); ?>" placeholder="1">
        <small>Lower number = displayed first</small>
    </div>
    <?php
}

function aneja_save_doctor_meta($post_id) {
    if (!isset($_POST['aneja_doctor_nonce']) || 
        !wp_verify_nonce($_POST['aneja_doctor_nonce'], 'aneja_doctor_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = array(
        'doctor_role'           => '_doctor_role',
        'doctor_qualifications' => '_doctor_qualifications',
        'doctor_experience'     => '_doctor_experience',
        'doctor_specialization' => '_doctor_specialization',
    );

    foreach ($fields as $field => $meta_key) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$field]));
        }
    }

    if (isset($_POST['doctor_order'])) {
        update_post_meta($post_id, '_doctor_order', absint($_POST['doctor_order']));
    }
}

// ═══════════════════════════════════════
// WORDPRESS CUSTOMIZER
// ═══════════════════════════════════════
function aneja_customize_register($wp_customize) {
    
    // ─── HOSPITAL INFO SECTION ───
    $wp_customize->add_section('aneja_hospital_info', array(
        'title'    => 'Hospital Information',
        'priority' => 30,
    ));

    // Hospital Name
    $wp_customize->add_setting('aneja_hospital_name', array(
        'default'           => 'Aneja Hospitals',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('aneja_hospital_name', array(
        'label'   => 'Hospital Name',
        'section' => 'aneja_hospital_info',
        'type'    => 'text',
    ));

    // Hospital Subtitle
    $wp_customize->add_setting('aneja_hospital_subtitle', array(
        'default'           => 'Multispeciality Hospital',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_hospital_subtitle', array(
        'label'   => 'Hospital Subtitle',
        'section' => 'aneja_hospital_info',
        'type'    => 'text',
    ));

    // Hospital Description
    $wp_customize->add_setting('aneja_hospital_desc', array(
        'default'           => 'Established over 25 years ago, Aneja Bhogal Multispeciality Hospital is Sonipat\'s most trusted name for comprehensive, compassionate medical care.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_hospital_desc', array(
        'label'   => 'Hospital Description (Hero)',
        'section' => 'aneja_hospital_info',
        'type'    => 'textarea',
    ));

    // ─── CONTACT INFO SECTION ───
    $wp_customize->add_section('aneja_contact_info', array(
        'title'    => 'Contact Information',
        'priority' => 31,
    ));

    $contact_fields = array(
        'aneja_phone_1'       => array('Phone 1 (Emergency)', '+91-9812591077'),
        'aneja_phone_2'       => array('Phone 2', '+91-8901523993'),
        'aneja_landline_1'    => array('Landline 1', '0130-2234497'),
        'aneja_landline_2'    => array('Landline 2', '0130-2237777'),
        'aneja_email_1'       => array('Email 1', 'anejahospital77@gmail.com'),
        'aneja_email_2'       => array('Email 2', 'anejahospital907@gmail.com'),
        'aneja_whatsapp'      => array('WhatsApp Number', '919812591077'),
    );

    foreach ($contact_fields as $id => $field) {
        $wp_customize->add_setting($id, array(
            'default'           => $field[1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $field[0],
            'section' => 'aneja_contact_info',
            'type'    => 'text',
        ));
    }

    // Address
    $wp_customize->add_setting('aneja_address', array(
        'default'           => 'Aneja Multispeciality Hospital, Opposite Huda Commercial Centre, Sikka Colony, Sector 14, Near Vivekanand Chowk, Delhi Road, Sonepat — 131001, Haryana',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_address', array(
        'label'   => 'Full Address',
        'section' => 'aneja_contact_info',
        'type'    => 'textarea',
    ));

    // Google Maps Embed URL
    $wp_customize->add_setting('aneja_map_url', array(
        'default'           => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3493.8!2d77.02!3d28.98!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sSonepat%2C+Haryana!5e0!3m2!1sen!2sin!4v1',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('aneja_map_url', array(
        'label'   => 'Google Maps Embed URL',
        'section' => 'aneja_contact_info',
        'type'    => 'url',
    ));

    // ─── SOCIAL LINKS SECTION ───
    $wp_customize->add_section('aneja_social_links', array(
        'title'    => 'Social Media Links',
        'priority' => 32,
    ));

    $social_fields = array(
        'aneja_facebook'  => array('Facebook URL', 'https://www.facebook.com/parveen.aneja.3114'),
        'aneja_instagram' => array('Instagram URL', 'https://www.instagram.com/hospitalaneja'),
        'aneja_youtube'   => array('YouTube URL', 'https://www.youtube.com/@anejahospital'),
        'aneja_linkedin'  => array('LinkedIn URL', 'https://www.linkedin.com/in/dr-parveen-aneja-48002a95'),
    );

    foreach ($social_fields as $id => $field) {
        $wp_customize->add_setting($id, array(
            'default'           => $field[1],
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $field[0],
            'section' => 'aneja_social_links',
            'type'    => 'url',
        ));
    }

    // ─── HOMEPAGE HERO SECTION ───
    $wp_customize->add_section('aneja_hero', array(
        'title'    => 'Homepage Hero',
        'priority' => 33,
    ));

    $wp_customize->add_setting('aneja_hero_badge', array(
        'default'           => 'NABH Pre Entry Level Hospital',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_hero_badge', array(
        'label'   => 'Hero Badge Text',
        'section' => 'aneja_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('aneja_hero_title', array(
        'default'           => 'Where Healthcare Meets Excellence.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_hero_title', array(
        'label'   => 'Hero Title',
        'section' => 'aneja_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('aneja_hero_subtitle', array(
        'default'           => 'Established over 25 years ago, Aneja Bhogal Multispeciality Hospital is Sonipat\'s most trusted name for comprehensive, compassionate medical care.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_hero_subtitle', array(
        'label'   => 'Hero Subtitle',
        'section' => 'aneja_hero',
        'type'    => 'textarea',
    ));

    // Stats
    $stats = array(
        'aneja_stat_years'    => array('Stat: Years of Service', '25'),
        'aneja_stat_depts'    => array('Stat: Departments', '8'),
        'aneja_stat_patients' => array('Stat: Happy Patients (k)', '15'),
        'aneja_stat_doctors'  => array('Stat: Expert Doctors', '10'),
    );

    foreach ($stats as $id => $field) {
        $wp_customize->add_setting($id, array(
            'default'           => $field[1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $field[0],
            'section' => 'aneja_hero',
            'type'    => 'text',
        ));
    }

    // ─── ABOUT SECTION ───
    $wp_customize->add_section('aneja_about', array(
        'title'    => 'About Section (Homepage)',
        'priority' => 34,
    ));

    $wp_customize->add_setting('aneja_about_title', array(
        'default'           => 'A Legacy of Trust, Care & Innovation',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_about_title', array(
        'label'   => 'About Title',
        'section' => 'aneja_about',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('aneja_about_text_1', array(
        'default'           => 'Welcome to Aneja Hospitals, where healthcare meets excellence. Under the leadership of Dr. Parveen Aneja, who holds a Post Graduate Diploma in Hospital Management (PGDHM) from the prestigious National Institute of Health and Family Welfare (NIHFW), New Delhi, the hospital has consistently evolved to meet the needs of the community.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_about_text_1', array(
        'label'   => 'About Paragraph 1',
        'section' => 'aneja_about',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('aneja_about_text_2', array(
        'default'           => 'Our facilities now include Aneja Wellness Clinic, which provides advanced slimming, skin, hair, laser, and Ayurvedic treatments — offering a one-stop destination for health and well-being.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_about_text_2', array(
        'label'   => 'About Paragraph 2',
        'section' => 'aneja_about',
        'type'    => 'textarea',
    ));

    // ─── CTA SECTION ───
    $wp_customize->add_section('aneja_cta', array(
        'title'    => 'CTA Section (Homepage)',
        'priority' => 35,
    ));

    $wp_customize->add_setting('aneja_cta_title', array(
        'default'           => 'Need Medical Assistance?',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_cta_title', array(
        'label'   => 'CTA Title',
        'section' => 'aneja_cta',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('aneja_cta_text', array(
        'default'           => 'Our team is available 24/7 for emergencies. Book an appointment or call us directly.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_cta_text', array(
        'label'   => 'CTA Description',
        'section' => 'aneja_cta',
        'type'    => 'textarea',
    ));

    // ─── FOOTER SECTION ───
    $wp_customize->add_section('aneja_footer', array(
        'title'    => 'Footer Settings',
        'priority' => 36,
    ));

    $wp_customize->add_setting('aneja_footer_desc', array(
        'default'           => 'Established over 25 years ago, Aneja Bhogal Multispeciality Hospital has been a trusted name in Sonipat, delivering top-notch medical care with a patient-centric approach.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('aneja_footer_desc', array(
        'label'   => 'Footer Description',
        'section' => 'aneja_footer',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('aneja_copyright', array(
        'default'           => 'Aneja Bhogal Multispeciality Hospital & Aneja Wellness Center. All Rights Reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('aneja_copyright', array(
        'label'   => 'Copyright Text',
        'section' => 'aneja_footer',
        'type'    => 'text',
    ));
}

// ═══════════════════════════════════════
// HELPER: Get customizer value with fallback
// ═══════════════════════════════════════
function aneja_get($key, $default = '') {
    if (!ANEJA_IN_WP) return $default;
    return get_theme_mod($key, $default);
}

function aneja_get_logo_url() {
    return rtrim(get_template_directory_uri(), '/') . '/assets/logo.jpeg';
}

function aneja_normalize_doctor_name($name) {
    $name = strtolower($name);
    $name = preg_replace('/[^a-z0-9]+/', ' ', $name);
    $name = preg_replace('/\s+/', ' ', trim($name));
    return $name;
}

function aneja_get_doctor_asset_image($doctor_name) {
    static $doctor_image_map = null;
    static $doctor_fallback_image = null;

    if ($doctor_image_map === null) {
        $doctor_image_map = array();
        $doctor_fallback_image = '';

        $template_url = rtrim(get_template_directory_uri(), '/');
        $candidate_dirs = array(
            array(
                'path' => __DIR__ . '/assets/images/doctors',
                'url'  => $template_url . '/assets/images/doctors/',
            ),
            array(
                'path' => __DIR__ . '/assets/images/doctor',
                'url'  => $template_url . '/assets/images/doctor/',
            ),
            array(
                'path' => __DIR__ . '/assets/doctors',
                'url'  => $template_url . '/assets/doctors/',
            ),
        );

        $allowed_ext = array('jpg', 'jpeg', 'png', 'webp', 'gif', 'avif');

        foreach ($candidate_dirs as $dir) {
            if (!is_dir($dir['path'])) {
                continue;
            }

            $files = scandir($dir['path']);
            if (!is_array($files)) {
                continue;
            }

            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }

                $full_path = $dir['path'] . '/' . $file;
                if (!is_file($full_path)) {
                    continue;
                }

                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_ext, true)) {
                    continue;
                }

                $stem = pathinfo($file, PATHINFO_FILENAME);
                $stem_key = aneja_normalize_doctor_name($stem);
                $file_url = $dir['url'] . rawurlencode($file);

                if ($stem_key === '') {
                    continue;
                }

                if (preg_match('/if ?not ?avail|not ?avail|not ?available|default|placeholder|no ?image/', $stem_key)) {
                    if ($doctor_fallback_image === '') {
                        $doctor_fallback_image = $file_url;
                    }
                    continue;
                }

                if (!isset($doctor_image_map[$stem_key])) {
                    $doctor_image_map[$stem_key] = $file_url;
                }

                $without_title = trim(preg_replace('/\b(dr|doctor)\b/', ' ', $stem_key));
                $without_title = preg_replace('/\s+/', ' ', $without_title);
                if ($without_title !== '' && !isset($doctor_image_map[$without_title])) {
                    $doctor_image_map[$without_title] = $file_url;
                }
            }
        }

        // Handle common spelling variants from existing content.
        if (isset($doctor_image_map['dr kirti taneja']) && !isset($doctor_image_map['dr kriti taneja'])) {
            $doctor_image_map['dr kriti taneja'] = $doctor_image_map['dr kirti taneja'];
        }
        if (isset($doctor_image_map['kirti taneja']) && !isset($doctor_image_map['kriti taneja'])) {
            $doctor_image_map['kriti taneja'] = $doctor_image_map['kirti taneja'];
        }
    }

    $key = aneja_normalize_doctor_name($doctor_name);
    if ($key !== '' && isset($doctor_image_map[$key])) {
        return $doctor_image_map[$key];
    }

    $without_title = trim(preg_replace('/\b(dr|doctor)\b/', ' ', $key));
    $without_title = preg_replace('/\s+/', ' ', $without_title);
    if ($without_title !== '' && isset($doctor_image_map[$without_title])) {
        return $doctor_image_map[$without_title];
    }

    if ($without_title !== '') {
        foreach ($doctor_image_map as $map_key => $map_url) {
            if (strpos($map_key, $without_title) !== false || strpos($without_title, $map_key) !== false) {
                return $map_url;
            }
        }
    }

    return $doctor_fallback_image !== '' ? $doctor_fallback_image : '';
}

// ═══════════════════════════════════════
// HELPER: Get Doctors from CPT or fallback
// ═══════════════════════════════════════
function aneja_get_doctors() {
    if (!ANEJA_IN_WP || !post_type_exists('doctor')) {
        // Fallback hardcoded data for standalone/preview
        return array(
            array('name' => 'Dr. S. S. Bhogal', 'role' => 'Senior Orthopaedic Surgeon', 'quals' => 'MBBS, MS (Ortho) · Head, Dept. of Orthopedics', 'image' => aneja_get_doctor_asset_image('Dr. S. S. Bhogal')),
            array('name' => 'Dr. Parveen Aneja', 'role' => 'Director & Hospital Administrator', 'quals' => 'PGDHM (NIHFW, New Delhi) · 25+ Years Experience', 'image' => aneja_get_doctor_asset_image('Dr. Parveen Aneja')),
            array('name' => 'Dr. Vipin Aneja', 'role' => 'Specialist Physician', 'quals' => 'Multispeciality Expert', 'image' => aneja_get_doctor_asset_image('Dr. Vipin Aneja')),
            array('name' => 'Dr. Dilip Shivherey', 'role' => 'Psychiatrist', 'quals' => 'Mental Health Specialist', 'image' => aneja_get_doctor_asset_image('Dr. Dilip Shivherey')),
            array('name' => 'Dr. Manit Korpal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Manit Korpal')),
            array('name' => 'Dr. Gourav Aneja', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Gourav Aneja')),
            array('name' => 'Dr. Amandeep Bhogal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Amandeep Bhogal')),
            array('name' => 'Dr. Arif Iqbal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Arif Iqbal')),
        );
    }

    $doctors = array();
    $query = new WP_Query(array(
        'post_type'      => 'doctor',
        'posts_per_page' => -1,
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_doctor_order',
        'order'          => 'ASC',
    ));

    while ($query->have_posts()) {
        $query->the_post();
        $doctor_name = get_the_title();
        $doctor_image = get_the_post_thumbnail_url(get_the_ID(), 'doctor-card');
        if (empty($doctor_image)) {
            $doctor_image = aneja_get_doctor_asset_image($doctor_name);
        }

        $doctors[] = array(
            'name'  => $doctor_name,
            'role'  => get_post_meta(get_the_ID(), '_doctor_role', true),
            'quals' => get_post_meta(get_the_ID(), '_doctor_qualifications', true),
            'image' => $doctor_image,
            'spec'  => get_post_meta(get_the_ID(), '_doctor_specialization', true),
            'exp'   => get_post_meta(get_the_ID(), '_doctor_experience', true),
        );
    }
    wp_reset_postdata();

    // If no doctors in CPT yet, return fallback
    if (empty($doctors)) {
        return array(
            array('name' => 'Dr. S. S. Bhogal', 'role' => 'Senior Orthopaedic Surgeon', 'quals' => 'MBBS, MS (Ortho) · Head, Dept. of Orthopedics', 'image' => aneja_get_doctor_asset_image('Dr. S. S. Bhogal')),
            array('name' => 'Dr. Parveen Aneja', 'role' => 'Director & Hospital Administrator', 'quals' => 'PGDHM (NIHFW, New Delhi) · 25+ Years Experience', 'image' => aneja_get_doctor_asset_image('Dr. Parveen Aneja')),
            array('name' => 'Dr. Vipin Aneja', 'role' => 'Specialist Physician', 'quals' => 'Multispeciality Expert', 'image' => aneja_get_doctor_asset_image('Dr. Vipin Aneja')),
            array('name' => 'Dr. Dilip Shivherey', 'role' => 'Psychiatrist', 'quals' => 'Mental Health Specialist', 'image' => aneja_get_doctor_asset_image('Dr. Dilip Shivherey')),
            array('name' => 'Dr. Manit Korpal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Manit Korpal')),
            array('name' => 'Dr. Gourav Aneja', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Gourav Aneja')),
            array('name' => 'Dr. Amandeep Bhogal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Amandeep Bhogal')),
            array('name' => 'Dr. Arif Iqbal', 'role' => 'Medical Specialist', 'quals' => 'Aneja Bhogal Hospital', 'image' => aneja_get_doctor_asset_image('Dr. Arif Iqbal')),
        );
    }

    return $doctors;
}

// ═══════════════════════════════════════
// BLOG HELPERS
// ═══════════════════════════════════════
if (!function_exists('aneja_blog_read_time')) {
    function aneja_blog_read_time($content, $words_per_minute = 200) {
        $plain_text = is_string($content) ? $content : '';

        if (function_exists('strip_shortcodes')) {
            $plain_text = strip_shortcodes($plain_text);
        }

        if (function_exists('wp_strip_all_tags')) {
            $plain_text = wp_strip_all_tags($plain_text);
        } else {
            $plain_text = strip_tags($plain_text);
        }

        $word_count = str_word_count($plain_text);
        $minutes = (int) ceil($word_count / max(1, (int) $words_per_minute));
        return max(1, $minutes) . ' min read';
    }
}

if (!function_exists('aneja_blog_icon_from_text')) {
    function aneja_blog_icon_from_text($text, $length = 5) {
        $clean = preg_replace('/[^A-Za-z0-9]+/', '', (string) $text);
        $icon = strtoupper(substr($clean, 0, max(1, (int) $length)));
        return $icon !== '' ? $icon : 'BLOG';
    }
}

if (!function_exists('aneja_blog_initials')) {
    function aneja_blog_initials($name, $length = 2) {
        $name = trim((string) $name);
        if ($name === '') {
            return 'AB';
        }

        $parts = preg_split('/\s+/', $name);
        $initials = '';

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            $initials .= strtoupper(substr($part, 0, 1));
            if (strlen($initials) >= $length) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'AB';
    }
}

// ═══════════════════════════════════════
// FLUSH REWRITE RULES
// ═══════════════════════════════════════
function aneja_flush_rewrite_rules() {
    aneja_register_post_types();
    flush_rewrite_rules();
}

// ═══════════════════════════════════════
// ELEMENTOR FULL-WIDTH PAGE SUPPORT
// ═══════════════════════════════════════
if (ANEJA_IN_WP) {
    // Add body class for Elementor pages
    add_filter('body_class', function($classes) {
        if (aneja_is_elementor_active()) {
            $classes[] = 'elementor-compatible';
        }
        return $classes;
    });
}
