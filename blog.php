<?php
/**
 * Template Name: Blog
 * Description: Blog listing page for Aneja Hospitals
 */
$page_title = "Health Blog";
include 'includes/header.php';

// Check if Elementor is active and built this page
$elementor_active = function_exists('aneja_is_built_with_elementor') && aneja_is_built_with_elementor();

if ($elementor_active) {
    echo '<main>';
    the_content();
    echo '</main>';
    include 'includes/footer.php';
    exit;
}

$wp_posts_available = class_exists('WP_Query') && function_exists('get_permalink') && function_exists('get_query_var');
$blog_posts = array();
$categories = array('all' => 'All');
$paged = 1;
$blog_query = null;

if ($wp_posts_available) {
    $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
    $blog_query = new WP_Query(array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 9,
        'paged'               => $paged,
        'ignore_sticky_posts' => true,
    ));

    if ($blog_query->have_posts()) {
        while ($blog_query->have_posts()) {
            $blog_query->the_post();
            $post_id = get_the_ID();
            $post_categories = function_exists('get_the_category') ? get_the_category($post_id) : array();
            $primary_category = !empty($post_categories) ? $post_categories[0] : null;
            $category_slug = $primary_category ? $primary_category->slug : 'uncategorized';
            $category_name = $primary_category ? $primary_category->name : 'Uncategorized';

            $categories[$category_slug] = $category_name;
            $post_content = get_post_field('post_content', $post_id);

            $blog_posts[] = array(
                'id'            => $post_id,
                'title'         => get_the_title(),
                'excerpt'       => get_the_excerpt(),
                'category'      => $category_name,
                'category_slug' => $category_slug,
                'date'          => get_the_date('F j, Y'),
                'read_time'     => aneja_blog_read_time($post_content),
                'icon'          => aneja_blog_icon_from_text($category_name),
                'link'          => get_permalink($post_id),
                'image'         => function_exists('get_the_post_thumbnail_url') ? get_the_post_thumbnail_url($post_id, 'blog-card') : '',
            );
        }
        wp_reset_postdata();
    }
}
?>

<main>
    <!-- Page Hero -->
    <section class="blog-hero">
        <div class="container">
            <div class="blog-hero-content reveal">
                <div class="section-label" style="justify-content: flex-start;">Our Blog</div>
                <h1 class="font-heading">Health <span style="color: var(--primary); font-style: italic;">Insights</span> & Expert Advice</h1>
                <p>Stay informed with the latest health tips, medical breakthroughs, and wellness advice from our expert team at Aneja Hospitals.</p>
            </div>
        </div>
    </section>

    <!-- Category Filter -->
    <section class="blog-filter-section">
        <div class="container">
            <div class="blog-filter reveal">
                <?php foreach ($categories as $cat_slug => $cat_label): ?>
                    <button class="blog-filter-btn <?php echo $cat_slug === 'all' ? 'active' : ''; ?>" data-category="<?php echo esc_attr($cat_slug); ?>">
                        <?php echo esc_html($cat_label); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="section-padding" style="padding-top: 2rem;">
        <div class="container">
            <?php if (!empty($blog_posts)): ?>
                <div class="blog-grid">
                    <?php foreach ($blog_posts as $index => $post): ?>
                        <article class="blog-card reveal stagger-<?php echo ($index % 4) + 1; ?>" data-category="<?php echo esc_attr($post['category_slug']); ?>">
                            <div class="blog-card-image">
                                <?php if (!empty($post['image'])): ?>
                                    <img src="<?php echo esc_url($post['image']); ?>" alt="<?php echo esc_attr($post['title']); ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="blog-card-icon"><?php echo esc_html($post['icon']); ?></span>
                                <?php endif; ?>
                                <span class="blog-card-category"><?php echo esc_html($post['category']); ?></span>
                            </div>
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    <span class="blog-card-date">Date: <?php echo esc_html($post['date']); ?></span>
                                    <span class="blog-card-readtime">Read: <?php echo esc_html($post['read_time']); ?></span>
                                </div>
                                <h3 class="font-heading">
                                    <a href="<?php echo esc_url($post['link']); ?>">
                                        <?php echo esc_html($post['title']); ?>
                                    </a>
                                </h3>
                                <p><?php echo esc_html($post['excerpt']); ?></p>
                                <a href="<?php echo esc_url($post['link']); ?>" class="blog-read-more">
                                    Read Full Article <span>→</span>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($wp_posts_available && $blog_query instanceof WP_Query && $blog_query->max_num_pages > 1): ?>
                    <?php
                    $pagination_links = paginate_links(array(
                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'    => '?paged=%#%',
                        'current'   => $paged,
                        'total'     => (int) $blog_query->max_num_pages,
                        'type'      => 'array',
                        'prev_text' => 'Prev',
                        'next_text' => 'Next',
                    ));
                    ?>
                    <?php if (!empty($pagination_links)): ?>
                        <div class="blog-pagination reveal">
                            <?php foreach ($pagination_links as $pagination_link): ?>
                                <?php if (strpos($pagination_link, 'current') !== false): ?>
                                    <span class="blog-page active"><?php echo esc_html(strip_tags($pagination_link)); ?></span>
                                <?php else: ?>
                                    <?php
                                    $extra_class = (strpos($pagination_link, 'prev') !== false || strpos($pagination_link, 'next') !== false)
                                        ? ' blog-page-next'
                                        : '';
                                    $pagination_link = preg_replace('/class="([^"]+)"/', 'class="$1 blog-page' . $extra_class . '"', $pagination_link, 1);
                                    echo $pagination_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <div class="card reveal" style="text-align:center; max-width: 680px; margin: 0 auto;">
                    <h3 class="font-heading" style="margin-bottom: 0.8rem;">No Blog Posts Published Yet</h3>
                    <p style="color: var(--text-dim); margin: 0;">Publish posts in WordPress and they will appear here automatically.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="section-padding" style="background: var(--cream);">
        <div class="container" style="text-align: center;">
            <div class="section-label reveal">Stay Updated</div>
            <h2 class="reveal" style="margin-bottom: 1rem;">Subscribe to Our Health Newsletter</h2>
            <p class="reveal" style="color: var(--text-dim); max-width: 530px; margin: 0 auto 2rem;">
                Get the latest health tips, hospital updates, and expert advice delivered directly to your inbox.
            </p>
            <div class="reveal newsletter-form-wrap">
                <form class="newsletter-form" action="#" method="post">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit" class="btn-cta" style="border: none;">Subscribe →</button>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.blog-filter-btn');
    const blogCards = document.querySelectorAll('.blog-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const category = btn.dataset.category;

            blogCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = '';
                    card.style.animation = 'blogCardIn 0.5s ease forwards';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
