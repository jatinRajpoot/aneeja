<?php
/**
 * Template Name: Single Blog Post
 * Description: Individual blog post template for Aneja Hospitals
 */

// Check if Elementor is active (will check after header includes functions.php)
// Get slug from URL or default to first post
$slug = isset($_GET['slug']) ? $_GET['slug'] : 'understanding-joint-replacement';

// Blog posts database
$all_posts = [
    'understanding-joint-replacement' => [
        'title' => 'Understanding Joint Replacement: What You Need to Know',
        'category' => 'Orthopedics',
        'date' => 'February 8, 2026',
        'read_time' => '6 min read',
        'author' => 'Dr. S. S. Bhogal',
        'author_role' => 'Senior Orthopaedic Surgeon',
        'icon' => 'ORTHO',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'Joint replacement surgery, also known as arthroplasty, is one of the most successful and commonly performed surgical procedures today. At Aneja Bhogal Multispeciality Hospital, we have been performing joint replacement surgeries with exceptional outcomes for over two decades.'
            ],
            [
                'type' => 'heading',
                'text' => 'What is Joint Replacement?'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Joint replacement is a surgical procedure in which a damaged or diseased joint is removed and replaced with an artificial joint (prosthesis). The most common joints replaced are the knee and hip, though shoulder, ankle, and elbow replacements are also performed.'
            ],
            [
                'type' => 'paragraph',
                'text' => 'The procedure is typically recommended when conservative treatments — such as medication, physiotherapy, and lifestyle modifications — are no longer effective in managing pain and mobility issues.'
            ],
            [
                'type' => 'heading',
                'text' => 'When Do You Need a Joint Replacement?'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Severe arthritis (osteoarthritis, rheumatoid arthritis, or post-traumatic arthritis)',
                    'Persistent joint pain that limits daily activities like walking, climbing stairs, or getting in and out of chairs',
                    'Joint stiffness that significantly reduces range of motion',
                    'Pain that is not adequately relieved by medications, injections, or therapy',
                    'Joint deformity that affects alignment and gait'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'Advancements in Joint Replacement at Aneja Hospitals'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Modern joint replacement surgery has evolved dramatically. At Aneja Hospitals, we utilize the latest advancements including computer-navigated surgery for precision implant placement, minimally invasive techniques for smaller incisions and faster recovery, and high-quality implants designed to last 20-30 years.'
            ],
            [
                'type' => 'heading',
                'text' => 'Recovery and Rehabilitation'
            ],
            [
                'type' => 'paragraph',
                'text' => 'One of the most significant improvements in joint replacement is the recovery process. With enhanced recovery protocols at Aneja Hospitals, most patients begin walking within 24 hours of surgery. Our dedicated physiotherapy team works closely with each patient to ensure optimal recovery.'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Most patients can return to normal daily activities within 4-6 weeks, with full recovery typically achieved in 3-6 months depending on the type of replacement and individual factors.'
            ],
            [
                'type' => 'heading',
                'text' => 'Why Choose Aneja Hospitals for Joint Replacement?'
            ],
            [
                'type' => 'list',
                'items' => [
                    '25+ years of orthopaedic excellence',
                    'NABH Pre-Entry Level accredited facility',
                    'Experienced team led by Dr. S. S. Bhogal, MS (Ortho)',
                    'State-of-the-art Operation Theatres with laminar airflow',
                    'Comprehensive pre-operative assessment and post-operative rehabilitation',
                    'Affordable and transparent pricing'
                ]
            ],
            [
                'type' => 'paragraph',
                'text' => 'If you or a loved one is experiencing joint pain that affects your quality of life, we encourage you to consult with our orthopaedic team. Early assessment can help determine the best course of treatment and ensure the best possible outcomes.'
            ],
        ],
        'related' => ['winter-skin-care-tips', 'physiotherapy-post-surgery']
    ],
    'winter-skin-care-tips' => [
        'title' => 'Skin Care Tips for Harsh Winter: A Dermatologist\'s Guide',
        'category' => 'Dermatology',
        'date' => 'January 25, 2026',
        'read_time' => '5 min read',
        'author' => 'Dr. Parveen Aneja',
        'author_role' => 'Hospital Director',
        'icon' => 'DERM',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'Winter in North India, particularly in Haryana, brings cold, dry air that can wreak havoc on your skin. From cracked heels to eczema flares, the season demands extra attention to skincare. Here are expert-recommended tips from the dermatology team at Aneja Hospitals.'
            ],
            [
                'type' => 'heading',
                'text' => 'Why Does Skin Suffer in Winter?'
            ],
            [
                'type' => 'paragraph',
                'text' => 'The cold air outside and heated indoor environments both strip moisture from your skin. Low humidity levels cause the outermost layer of skin to dry out faster than it can repair itself, leading to dryness, flaking, cracking, and irritation.'
            ],
            [
                'type' => 'heading',
                'text' => 'Essential Winter Skin Care Tips'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Switch to a cream-based cleanser instead of foaming cleansers that strip natural oils',
                    'Apply a rich, fragrance-free moisturizer within 3 minutes of bathing',
                    'Use lukewarm water for showers — hot water further dries out the skin',
                    'Don\'t skip sunscreen! UV rays are present year-round and can damage skin even in winter',
                    'Stay hydrated — drink at least 8-10 glasses of water daily',
                    'Use a humidifier indoors to maintain moisture levels',
                    'Protect hands and feet with thick emollient creams and wear gloves when outdoors'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'When to See a Dermatologist'
            ],
            [
                'type' => 'paragraph',
                'text' => 'If your skin problems persist despite home remedies, it may be time to consult a specialist. Conditions such as eczema, psoriasis, and severe dryness often require prescription treatments. At Aneja Hospitals, our dermatology team offers advanced skin care treatments tailored to your specific needs.'
            ],
        ],
        'related' => ['understanding-joint-replacement', 'ayurvedic-wellness']
    ],
    'regular-dental-checkups' => [
        'title' => 'Why Regular Dental Check-ups Are Essential for Your Health',
        'category' => 'Dentistry',
        'date' => 'January 18, 2026',
        'read_time' => '4 min read',
        'author' => 'Dr. Vipin Aneja',
        'author_role' => 'Specialist Physician',
        'icon' => 'DENT',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'Dental health is a window to your overall well-being. Research has increasingly linked oral health to systemic conditions, including cardiovascular disease, diabetes, and respiratory infections. Yet, many people neglect their dental check-ups until a problem arises.'
            ],
            [
                'type' => 'heading',
                'text' => 'The Connection Between Oral and Overall Health'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Your mouth is a gateway to your body. Bacteria from gum disease can enter the bloodstream and contribute to conditions like heart disease, stroke, and diabetic complications. Regular dental visits help catch these issues early.'
            ],
            [
                'type' => 'heading',
                'text' => 'What Happens During a Dental Check-up?'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Examination of teeth, gums, and oral tissues for signs of disease',
                    'Professional cleaning to remove plaque and tartar buildup',
                    'X-rays to detect cavities, bone loss, or other underlying issues',
                    'Oral cancer screening — early detection significantly improves outcomes',
                    'Personalized advice on brushing, flossing, and dietary habits'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'How Often Should You Visit?'
            ],
            [
                'type' => 'paragraph',
                'text' => 'The general recommendation is every 6 months, but patients with specific conditions may need more frequent visits. At Aneja Hospitals, our dental team provides comprehensive care from routine cleanings to advanced procedures like root canals, crowns, and dental implants.'
            ],
        ],
        'related' => ['winter-skin-care-tips', 'managing-diabetes']
    ],
    'physiotherapy-post-surgery' => [
        'title' => 'The Role of Physiotherapy in Post-Surgery Recovery',
        'category' => 'Physiotherapy',
        'date' => 'January 10, 2026',
        'read_time' => '7 min read',
        'author' => 'Dr. S. S. Bhogal',
        'author_role' => 'Senior Orthopaedic Surgeon',
        'icon' => 'PHYS',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'Physiotherapy is a crucial component of the recovery process after any major surgery. At Aneja Hospitals, our integrated approach combines expert surgical care with personalized rehabilitation programs to ensure patients achieve the best possible outcomes.'
            ],
            [
                'type' => 'heading',
                'text' => 'Why Physiotherapy Matters After Surgery'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Surgery can cause muscle weakness, joint stiffness, reduced range of motion, and deconditioning. Without proper rehabilitation, patients may experience prolonged recovery, chronic pain, or limited function. Physiotherapy addresses these issues systematically.'
            ],
            [
                'type' => 'heading',
                'text' => 'Key Benefits of Post-Surgical Physiotherapy'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Faster recovery and return to daily activities',
                    'Reduced pain and swelling through targeted exercises and modalities',
                    'Prevention of scar tissue formation and joint contractures',
                    'Restoration of strength, flexibility, and coordination',
                    'Improved confidence in movement and long-term functional independence'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'Our Rehabilitation Approach'
            ],
            [
                'type' => 'paragraph',
                'text' => 'At Aneja Hospitals, physiotherapy begins early — often within 24 hours of surgery. Our team creates individualized treatment plans that progress from gentle range-of-motion exercises to strengthening and functional training. We monitor each patient\'s progress and adjust the program accordingly.'
            ],
        ],
        'related' => ['understanding-joint-replacement', 'managing-diabetes']
    ],
    'managing-diabetes' => [
        'title' => 'Managing Diabetes: Diet, Exercise & Medical Insights',
        'category' => 'Internal Medicine',
        'date' => 'December 28, 2025',
        'read_time' => '8 min read',
        'author' => 'Dr. Gourav Aneja',
        'author_role' => 'Medical Specialist',
        'icon' => 'INT',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'India is often referred to as the "diabetes capital of the world," with over 77 million adults living with the condition. At Aneja Hospitals, we believe that effective diabetes management goes beyond medication — it requires a comprehensive lifestyle approach.'
            ],
            [
                'type' => 'heading',
                'text' => 'Understanding Diabetes'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Diabetes is a chronic metabolic condition where the body cannot produce enough insulin or use it effectively. This leads to elevated blood sugar levels, which over time can damage the heart, blood vessels, eyes, kidneys, and nerves.'
            ],
            [
                'type' => 'heading',
                'text' => 'Diet Tips for Diabetes Management'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Choose whole grains over refined carbohydrates (brown rice, whole wheat atta)',
                    'Include high-fiber vegetables in every meal — bitter gourd, spinach, methi',
                    'Limit sugary drinks and fruit juices; choose whole fruits in moderation',
                    'Control portion sizes — use smaller plates as a visual guide',
                    'Avoid processed and packaged foods high in sodium and trans fats',
                    'Include protein in every meal to keep blood sugar stable'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'Exercise Recommendations'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Regular physical activity is essential for diabetes management. Aim for at least 150 minutes of moderate-intensity exercise per week, such as brisk walking, cycling, or swimming. Even a 30-minute daily walk can significantly improve blood sugar control.'
            ],
        ],
        'related' => ['ayurvedic-wellness', 'regular-dental-checkups']
    ],
    'ayurvedic-wellness' => [
        'title' => 'Ayurvedic Wellness: Ancient Wisdom for Modern Living',
        'category' => 'Wellness',
        'date' => 'December 15, 2025',
        'read_time' => '5 min read',
        'author' => 'Dr. Parveen Aneja',
        'author_role' => 'Hospital Director',
        'icon' => 'WELL',
        'content' => [
            [
                'type' => 'paragraph',
                'text' => 'Ayurveda, the 5,000-year-old science of life, offers profound insights into health and well-being that are remarkably relevant today. At Aneja Wellness Clinic, we integrate the best of Ayurvedic therapies with modern medicine to create a truly holistic approach to healthcare.'
            ],
            [
                'type' => 'heading',
                'text' => 'What is Ayurveda?'
            ],
            [
                'type' => 'paragraph',
                'text' => 'Ayurveda is an ancient Indian medical system that focuses on achieving balance between body, mind, and spirit. It emphasizes prevention, natural healing, and individualized treatment based on one\'s unique constitution (Prakriti).'
            ],
            [
                'type' => 'heading',
                'text' => 'Ayurvedic Therapies at Aneja Wellness Clinic'
            ],
            [
                'type' => 'list',
                'items' => [
                    'Panchakarma — a comprehensive detoxification and rejuvenation therapy',
                    'Abhyanga — therapeutic oil massage for stress relief and circulation',
                    'Shirodhara — continuous flow of warm oil on the forehead for deep relaxation',
                    'Herbal treatments for skin, hair, and digestive health',
                    'Weight management programs using Ayurvedic principles',
                    'Stress and anxiety management through meditation and yoga guidance'
                ]
            ],
            [
                'type' => 'heading',
                'text' => 'The Integrative Approach'
            ],
            [
                'type' => 'paragraph',
                'text' => 'At Aneja Wellness Clinic, we don\'t view Ayurveda and modern medicine as opposing systems. Instead, we use Ayurvedic therapies as complementary treatments alongside conventional medical care. This integrative approach ensures patients receive the most comprehensive care possible.'
            ],
        ],
        'related' => ['managing-diabetes', 'winter-skin-care-tips']
    ],
];

// Get current post
$post = isset($all_posts[$slug]) ? $all_posts[$slug] : $all_posts['understanding-joint-replacement'];
$page_title = $post['title'];

include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();

// Get related posts data
$related_posts = [];
if (isset($post['related'])) {
    foreach ($post['related'] as $rel_slug) {
        if (isset($all_posts[$rel_slug])) {
            $related_posts[$rel_slug] = $all_posts[$rel_slug];
        }
    }
}
?>

<main>
<?php if ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <!-- Breadcrumb -->
    <section class="blog-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav reveal">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="breadcrumb-sep">›</span>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
                <span class="breadcrumb-sep">›</span>
                <span class="breadcrumb-current"><?php echo esc_html($post['category']); ?></span>
            </nav>
        </div>
    </section>

    <!-- Article -->
    <article class="blog-single-article">
        <div class="container">
            <div class="blog-single-layout">
                <!-- Main Content -->
                <div class="blog-single-main">
                    <!-- Article Header -->
                    <header class="blog-single-header reveal">
                        <span class="blog-single-category"><?php echo esc_html($post['category']); ?></span>
                        <h1 class="font-heading"><?php echo esc_html($post['title']); ?></h1>
                        <div class="blog-single-meta">
                            <div class="blog-single-author">
                                <div class="blog-author-avatar"><?php echo mb_substr($post['author'], 0, 2); ?></div>
                                <div>
                                    <strong><?php echo esc_html($post['author']); ?></strong>
                                    <span><?php echo esc_html($post['author_role']); ?></span>
                                </div>
                            </div>
                            <div class="blog-single-info">
                                <span>Date: <?php echo esc_html($post['date']); ?></span>
                                <span>Read: <?php echo esc_html($post['read_time']); ?></span>
                            </div>
                        </div>
                    </header>

                    <!-- Featured Image Placeholder -->
                    <div class="blog-single-featured reveal">
                        <span class="blog-featured-icon"><?php echo $post['icon']; ?></span>
                    </div>

                    <!-- Article Body -->
                    <div class="blog-single-content reveal">
                        <?php foreach ($post['content'] as $block): ?>
                            <?php if ($block['type'] === 'heading'): ?>
                                <h2><?php echo esc_html($block['text']); ?></h2>
                            <?php elseif ($block['type'] === 'paragraph'): ?>
                                <p><?php echo esc_html($block['text']); ?></p>
                            <?php elseif ($block['type'] === 'list'): ?>
                                <ul>
                                    <?php foreach ($block['items'] as $item): ?>
                                        <li><?php echo esc_html($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Share & Tags -->
                    <div class="blog-single-footer reveal">
                        <div class="blog-tags">
                            <span class="blog-tag"><?php echo esc_html($post['category']); ?></span>
                            <span class="blog-tag">Aneja Hospitals</span>
                            <span class="blog-tag">Healthcare</span>
                        </div>
                        <div class="blog-share">
                            <span>Share:</span>
                            <a href="#" class="blog-share-btn" aria-label="Share on Facebook">FB</a>
                            <a href="#" class="blog-share-btn" aria-label="Share on Twitter">X</a>
                            <a href="https://wa.me/?text=<?php echo urlencode($post['title'] . ' - Aneja Hospitals'); ?>" target="_blank" class="blog-share-btn" aria-label="Share on WhatsApp">WA</a>
                        </div>
                    </div>

                    <!-- Author Card -->
                    <div class="blog-author-card reveal">
                        <div class="blog-author-card-avatar"><?php echo $post['icon']; ?></div>
                        <div class="blog-author-card-info">
                            <h4><?php echo esc_html($post['author']); ?></h4>
                            <p class="blog-author-card-role"><?php echo esc_html($post['author_role']); ?></p>
                            <p>An experienced specialist at Aneja Bhogal Multispeciality Hospital, dedicated to providing compassionate and expert medical care to every patient.</p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="blog-single-sidebar">
                    <!-- CTA Card -->
                    <div class="blog-sidebar-card blog-sidebar-cta reveal">
                        <div class="blog-sidebar-cta-icon">CARE</div>
                        <h4>Need Expert Advice?</h4>
                        <p>Book an appointment with our specialists for personalized medical guidance.</p>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta" style="width: 100%; justify-content: center; border: none; font-size: 0.85rem;">Book Appointment →</a>
                    </div>

                    <!-- Recent Posts -->
                    <div class="blog-sidebar-card reveal">
                        <h4>Recent Articles</h4>
                        <?php 
                        $count = 0;
                        foreach ($all_posts as $s => $p): 
                            if ($s === $slug || $count >= 4) continue;
                            $count++;
                        ?>
                            <a href="<?php echo esc_url(home_url('/blog/' . $s . '/')); ?>" class="blog-sidebar-post">
                                <span class="blog-sidebar-post-icon"><?php echo $p['icon']; ?></span>
                                <div>
                                    <h5><?php echo esc_html($p['title']); ?></h5>
                                    <span><?php echo esc_html($p['date']); ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Contact Info -->
                    <div class="blog-sidebar-card reveal">
                        <h4>Emergency</h4>
                        <p style="margin-bottom: 0.8rem;">Our team is available 24/7 for emergencies.</p>
                        <p><strong>Phone:</strong> <a href="tel:+919812591077" style="color: var(--primary); font-weight: 600;">+91-9812591077</a></p>
                        <p><strong>Phone:</strong> <a href="tel:+918901523993" style="color: var(--primary); font-weight: 600;">+91-8901523993</a></p>
                    </div>
                </aside>
            </div>
        </div>
    </article>

    <!-- Related Posts -->
    <?php if (!empty($related_posts)): ?>
    <section class="section-padding" style="background: var(--bg-surface);">
        <div class="container">
            <div class="section-header">
                <div class="section-label reveal">Keep Reading</div>
                <h2 class="reveal">Related Articles</h2>
            </div>
            <div class="blog-related-grid">
                <?php $ri = 1; foreach ($related_posts as $rel_slug => $rel_post): ?>
                    <article class="blog-card reveal stagger-<?php echo $ri; ?>">
                        <div class="blog-card-image">
                            <span class="blog-card-icon"><?php echo $rel_post['icon']; ?></span>
                            <span class="blog-card-category"><?php echo esc_html($rel_post['category']); ?></span>
                        </div>
                        <div class="blog-card-body">
                            <div class="blog-card-meta">
                                <span class="blog-card-date">Date: <?php echo esc_html($rel_post['date']); ?></span>
                                <span class="blog-card-readtime">Read: <?php echo esc_html($rel_post['read_time']); ?></span>
                            </div>
                            <h3 class="font-heading">
                                <a href="<?php echo esc_url(home_url('/blog/' . $rel_slug . '/')); ?>">
                                    <?php echo esc_html($rel_post['title']); ?>
                                </a>
                            </h3>
                            <a href="<?php echo esc_url(home_url('/blog/' . $rel_slug . '/')); ?>" class="blog-read-more">
                                Read Full Article <span>→</span>
                            </a>
                        </div>
                    </article>
                <?php $ri++; endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
