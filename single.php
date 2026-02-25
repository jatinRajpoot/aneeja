<?php
/**
 * Single Post Template
 *
 * @package Aneja_Hospitals
 */

$wp_posts_available = class_exists('WP_Query') && function_exists('have_posts') && function_exists('the_post') && function_exists('get_permalink');

if ($wp_posts_available && have_posts()) {
    the_post();
}

$page_title = $wp_posts_available ? get_the_title() : 'Blog Post';
include 'includes/header.php';

$elementor_active = $wp_posts_available && function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();
?>

<main>
<?php if (!$wp_posts_available): ?>
    <section class="section-padding">
        <div class="container">
            <div class="card reveal" style="text-align:center; max-width: 680px; margin: 0 auto;">
                <h2 class="font-heading" style="margin-bottom: 0.8rem;">Single Post Preview</h2>
                <p style="color: var(--text-dim); margin: 0;">This template renders published WordPress posts on a live WordPress site.</p>
            </div>
        </div>
    </section>
<?php elseif ($elementor_active): ?>
    <?php the_content(); ?>
<?php else: ?>
    <?php
    $current_post_id = get_the_ID();
    $post_categories = function_exists('get_the_category') ? get_the_category($current_post_id) : array();
    $primary_category = !empty($post_categories) ? $post_categories[0] : null;
    $category_name = $primary_category ? $primary_category->name : 'General';
    $category_icon = aneja_blog_icon_from_text($category_name);
    $post_date = get_the_date('F j, Y', $current_post_id);
    $read_time = aneja_blog_read_time(get_post_field('post_content', $current_post_id));
    $author_name = get_the_author();
    $author_initials = aneja_blog_initials($author_name);
    $author_bio = trim((string) get_the_author_meta('description'));
    if ($author_bio === '') {
        $author_bio = 'An experienced specialist at Aneja Bhogal Multispeciality Hospital, dedicated to compassionate and expert medical care.';
    }
    $featured_image = has_post_thumbnail($current_post_id) ? get_the_post_thumbnail_url($current_post_id, 'blog-featured') : '';
    $post_link = get_permalink($current_post_id);
    $facebook_share = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($post_link);
    $twitter_share = 'https://twitter.com/intent/tweet?url=' . rawurlencode($post_link) . '&text=' . rawurlencode(get_the_title($current_post_id));
    $whatsapp_share = 'https://wa.me/?text=' . rawurlencode(get_the_title($current_post_id) . ' - ' . $post_link);

    $recent_posts_query = new WP_Query(array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 4,
        'post__not_in'        => array($current_post_id),
        'ignore_sticky_posts' => true,
    ));

    $related_args = array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 3,
        'post__not_in'        => array($current_post_id),
        'ignore_sticky_posts' => true,
    );

    if ($primary_category) {
        $related_args['category__in'] = array($primary_category->term_id);
    }

    $related_posts_query = new WP_Query($related_args);
    ?>

    <!-- Breadcrumb -->
    <section class="blog-breadcrumb">
        <div class="container">
            <nav class="breadcrumb-nav reveal">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="breadcrumb-sep">›</span>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
                <span class="breadcrumb-sep">›</span>
                <span class="breadcrumb-current"><?php echo esc_html($category_name); ?></span>
            </nav>
        </div>
    </section>

    <!-- Article -->
    <article class="blog-single-article">
        <div class="container">
            <div class="blog-single-layout">
                <!-- Main Content -->
                <div class="blog-single-main">
                    <header class="blog-single-header reveal">
                        <span class="blog-single-category"><?php echo esc_html($category_name); ?></span>
                        <h1 class="font-heading"><?php echo esc_html(get_the_title($current_post_id)); ?></h1>
                        <div class="blog-single-meta">
                            <div class="blog-single-author">
                                <div class="blog-author-avatar"><?php echo esc_html($author_initials); ?></div>
                                <div>
                                    <strong><?php echo esc_html($author_name); ?></strong>
                                    <span>Aneja Hospitals Team</span>
                                </div>
                            </div>
                            <div class="blog-single-info">
                                <span>Date: <?php echo esc_html($post_date); ?></span>
                                <span>Read: <?php echo esc_html($read_time); ?></span>
                            </div>
                        </div>
                    </header>

                    <div class="blog-single-featured reveal">
                        <?php if (!empty($featured_image)): ?>
                            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title($current_post_id)); ?>">
                        <?php else: ?>
                            <span class="blog-featured-icon"><?php echo esc_html($category_icon); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="blog-single-content reveal">
                        <?php the_content(); ?>
                    </div>

                    <div class="blog-single-footer reveal">
                        <div class="blog-tags">
                            <?php if (!empty($post_categories)): ?>
                                <?php foreach ($post_categories as $category): ?>
                                    <span class="blog-tag"><?php echo esc_html($category->name); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="blog-tag">Healthcare</span>
                            <?php endif; ?>
                        </div>
                        <div class="blog-share">
                            <span>Share:</span>
                            <a href="<?php echo esc_url($facebook_share); ?>" target="_blank" rel="noopener noreferrer" class="blog-share-btn" aria-label="Share on Facebook">FB</a>
                            <a href="<?php echo esc_url($twitter_share); ?>" target="_blank" rel="noopener noreferrer" class="blog-share-btn" aria-label="Share on Twitter">X</a>
                            <a href="<?php echo esc_url($whatsapp_share); ?>" target="_blank" rel="noopener noreferrer" class="blog-share-btn" aria-label="Share on WhatsApp">WA</a>
                        </div>
                    </div>

                    <div class="blog-author-card reveal">
                        <div class="blog-author-card-avatar"><?php echo esc_html($author_initials); ?></div>
                        <div class="blog-author-card-info">
                            <h4><?php echo esc_html($author_name); ?></h4>
                            <p class="blog-author-card-role">Aneja Hospitals Team</p>
                            <p><?php echo esc_html($author_bio); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="blog-single-sidebar">
                    <div class="blog-sidebar-card blog-sidebar-cta reveal">
                        <div class="blog-sidebar-cta-icon">CARE</div>
                        <h4>Need Expert Advice?</h4>
                        <p>Book an appointment with our specialists for personalized medical guidance.</p>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn-cta" style="width: 100%; justify-content: center; border: none; font-size: 0.85rem;">Book Appointment →</a>
                    </div>

                    <div class="blog-sidebar-card reveal">
                        <h4>Recent Articles</h4>
                        <?php if ($recent_posts_query->have_posts()): ?>
                            <?php while ($recent_posts_query->have_posts()): $recent_posts_query->the_post(); ?>
                                <?php
                                $recent_categories = get_the_category(get_the_ID());
                                $recent_primary = !empty($recent_categories) ? $recent_categories[0] : null;
                                $recent_icon = aneja_blog_icon_from_text($recent_primary ? $recent_primary->name : 'Blog');
                                ?>
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="blog-sidebar-post">
                                    <span class="blog-sidebar-post-icon"><?php echo esc_html($recent_icon); ?></span>
                                    <div>
                                        <h5><?php echo esc_html(get_the_title()); ?></h5>
                                        <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php else: ?>
                            <p style="margin: 0; color: var(--text-dim);">No recent posts available.</p>
                        <?php endif; ?>
                    </div>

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

    <?php if ($related_posts_query->have_posts()): ?>
        <section class="section-padding" style="background: var(--bg-surface);">
            <div class="container">
                <div class="section-header">
                    <div class="section-label reveal">Keep Reading</div>
                    <h2 class="reveal">Related Articles</h2>
                </div>
                <div class="blog-related-grid">
                    <?php $related_index = 1; ?>
                    <?php while ($related_posts_query->have_posts()): $related_posts_query->the_post(); ?>
                        <?php
                        $related_categories = get_the_category(get_the_ID());
                        $related_primary = !empty($related_categories) ? $related_categories[0] : null;
                        $related_category_name = $related_primary ? $related_primary->name : 'General';
                        $related_icon = aneja_blog_icon_from_text($related_category_name);
                        $related_image = has_post_thumbnail(get_the_ID()) ? get_the_post_thumbnail_url(get_the_ID(), 'blog-card') : '';
                        $related_read_time = aneja_blog_read_time(get_post_field('post_content', get_the_ID()));
                        ?>
                        <article class="blog-card reveal stagger-<?php echo esc_attr($related_index); ?>">
                            <div class="blog-card-image">
                                <?php if (!empty($related_image)): ?>
                                    <img src="<?php echo esc_url($related_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="blog-card-icon"><?php echo esc_html($related_icon); ?></span>
                                <?php endif; ?>
                                <span class="blog-card-category"><?php echo esc_html($related_category_name); ?></span>
                            </div>
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    <span class="blog-card-date">Date: <?php echo esc_html(get_the_date('F j, Y')); ?></span>
                                    <span class="blog-card-readtime">Read: <?php echo esc_html($related_read_time); ?></span>
                                </div>
                                <h3 class="font-heading">
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo esc_html(get_the_title()); ?>
                                    </a>
                                </h3>
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="blog-read-more">
                                    Read Full Article <span>→</span>
                                </a>
                            </div>
                        </article>
                        <?php $related_index++; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
