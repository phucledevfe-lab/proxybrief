<?php

/**
 * Category Template - Hubpage cho từng blog category
 * URL: /[cat-slug]/ → hiển thị các bài thuộc category đó
 * Không có filter, không có "All", mỗi category là một hubpage riêng
 *
 * Loại trừ: providers, provider-review, proxies và children của chúng
 * (providers → category-providers.php, proxies → page-proxies.php)
 */

get_header();

$paged    = (get_query_var('paged')) ? get_query_var('paged') : 1;
$category = get_queried_object(); // WP_Term object của category hiện tại

// Safety: nếu không có category object thì redirect về home
if (!$category || !is_a($category, 'WP_Term')) {
    wp_redirect(home_url('/'));
    exit;
}

// Query bài viết thuộc đúng category này
$args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'paged'          => $paged,
    'tax_query'      => array(
        array(
            'taxonomy'         => 'category',
            'field'            => 'term_id',
            'terms'            => $category->term_id,
            'include_children' => false,
        ),
    ),
);

$cat_query = new WP_Query($args);

?>

<main class="main-blog">
    <div class="head_content">
        <div class="wrapper_archive_review">
            <?php
            if (function_exists('rank_math_the_breadcrumbs')) {
                add_filter('rank_math/frontend/breadcrumb/items', function ($crumbs) use ($category) {
                    $home = isset($crumbs[0]) ? $crumbs[0] : ['Home', home_url('/'), false];
                    return array(
                        $home,
                        [$category->name, get_category_link($category->term_id), true],
                    );
                }, 10);
                rank_math_the_breadcrumbs();
            }
            ?>

            <h1 class="main-heading"><?php echo esc_html($category->name); ?></h1>

            <?php if (!empty($category->description)): ?>
                <p class="description"><?php echo esc_html($category->description); ?></p>
            <?php else: ?>
                <p class="description">
                    Browse all articles in <strong><?php echo esc_html($category->name); ?></strong>.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="wrapper_archive_review">
        <div class="content-cate">
            <div class="blog-grid">
                <?php if ($cat_query->have_posts()): ?>
                    <?php while ($cat_query->have_posts()): $cat_query->the_post(); ?>
                        <?php get_template_part('template-parts/card', 'common'); ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
                        <p>No articles found in this category.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($cat_query->max_num_pages > 1): ?>
                <div class="pagination">
                    <?php if ($paged > 1): ?>
                        <a href="<?php echo esc_url(get_pagenum_link($paged - 1)); ?>" class="prev">
                            <span>Previous</span>
                        </a>
                    <?php else: ?>
                        <button class="prev" disabled><span>Previous</span></button>
                    <?php endif; ?>

                    <div class="page-numbers">
                        <?php for ($i = 1; $i <= $cat_query->max_num_pages; $i++): ?>
                            <a href="<?php echo esc_url(get_pagenum_link($i)); ?>"
                                class="<?php echo ($i == $paged) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>

                    <?php if ($paged < $cat_query->max_num_pages): ?>
                        <a href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>" class="next">
                            <span>Next</span>
                        </a>
                    <?php else: ?>
                        <button class="next" disabled><span>Next</span></button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

            <?php soaplite_render_category_seo_content($category->term_id); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>  