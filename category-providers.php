<?php

/**
 * Template for category: providers
 * WordPress auto-loads this file for /category/providers/
 * Filter & Sort by Tags (replaces Budget/Mid-Range/Premium sub-categories)
 */
get_header();

// Pagination - chuẩn WordPress
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

// Get filters from URL
$selected_tags   = isset($_GET['tags'])    ? array_filter(array_map('sanitize_text_field', explode(',', $_GET['tags'])))    : array();
$selected_ratings = isset($_GET['ratings']) ? array_filter(array_map('sanitize_text_field', explode(',', $_GET['ratings']))) : array();
$sort_by          = isset($_GET['sort'])    ? sanitize_text_field($_GET['sort']) : 'rating-desc';

// Get Providers category
$providers_cat = get_category_by_slug('providers');
$providers_cat_id = $providers_cat ? $providers_cat->term_id : 0;

// Get tags used by posts in this category (for filter UI)
// Fetch all provider posts to get their tags
$all_args = array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'tax_query'      => array(
        array(
            'taxonomy'         => 'category',
            'field'            => 'term_id',
            'terms'            => $providers_cat_id,
            'include_children' => false,
        ),
    ),
);
$all_post_ids = get_posts($all_args);

// Get unique tags used in provider posts
$provider_tags = array();
if (!empty($all_post_ids)) {
    $tags_result = wp_get_object_terms($all_post_ids, 'post_tag', array('orderby' => 'name', 'order' => 'ASC'));
    if (!is_wp_error($tags_result)) {
        $seen = array();
        foreach ($tags_result as $tag) {
            if (!isset($seen[$tag->term_id])) {
                $provider_tags[]          = $tag;
                $seen[$tag->term_id] = true;
            }
        }
    }
}

// Base query
$query_args = array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'tax_query'      => array(
        array(
            'taxonomy'         => 'category',
            'field'            => 'term_id',
            'terms'            => $providers_cat_id,
            'include_children' => false,
        ),
    ),
);

// Add tag filter to query if selected
if (!empty($selected_tags)) {
    $query_args['tax_query'][] = array(
        'taxonomy' => 'post_tag',
        'field'    => 'slug',
        'terms'    => $selected_tags,
        'operator' => 'IN',
    );
}

$providers_query = new WP_Query($query_args);

// Apply rating filter + sorting in PHP
if ($providers_query->have_posts()) {
    $all_posts = $providers_query->posts;

    // Filter by rating range
    if (!empty($selected_ratings)) {
        $all_posts = array_filter($all_posts, function ($post) use ($selected_ratings) {
            $rating = floatval(get_post_meta($post->ID, '_provider_rating', true));
            foreach ($selected_ratings as $range) {
                if ($range === '5' && $rating >= 5.0)              return true;
                if ($range === '4' && $rating >= 4.0 && $rating < 5.0) return true;
                if ($range === '3' && $rating >= 3.0 && $rating < 4.0) return true;
                if ($range === '2' && $rating >= 2.0 && $rating < 3.0) return true;
                if ($range === '1' && $rating >= 1.0 && $rating < 2.0) return true;
            }
            return false;
        });
    }

    // Sort
    usort($all_posts, function ($a, $b) use ($sort_by) {
        // Pin 9Proxy first
        $is_9proxy_a = (stripos(get_the_title($a->ID), '9proxy') !== false);
        $is_9proxy_b = (stripos(get_the_title($b->ID), '9proxy') !== false);
        if ($is_9proxy_a && !$is_9proxy_b) return -1;
        if (!$is_9proxy_a && $is_9proxy_b) return 1;

        switch ($sort_by) {
            case 'date-desc':
                return strtotime($b->post_date) <=> strtotime($a->post_date);
            case 'date-asc':
                return strtotime($a->post_date) <=> strtotime($b->post_date);

            case 'rating-asc':
            case 'rating-desc':
                $ra = floatval(get_post_meta($a->ID, '_provider_rating', true));
                $rb = floatval(get_post_meta($b->ID, '_provider_rating', true));
                $result = ($sort_by === 'rating-desc') ? ($rb <=> $ra) : ($ra <=> $rb);
                if ($result === 0) {
                    $ba = maybe_unserialize(get_post_meta($a->ID, '_provider_banner', true));
                    $bb = maybe_unserialize(get_post_meta($b->ID, '_provider_banner', true));
                    $va = isset($ba['review_count']) ? intval(str_replace(',', '', $ba['review_count'])) : 0;
                    $vb = isset($bb['review_count']) ? intval(str_replace(',', '', $bb['review_count'])) : 0;
                    return ($sort_by === 'rating-desc') ? ($vb <=> $va) : ($va <=> $vb);
                }
                return $result;

            case 'price-desc':
            case 'price-asc':
                $pa = providers_get_recommended_price($a->ID);
                $pb = providers_get_recommended_price($b->ID);
                return ($sort_by === 'price-desc') ? ($pb <=> $pa) : ($pa <=> $pb);

            case 'views-desc':
            case 'views-asc':
                $ba = maybe_unserialize(get_post_meta($a->ID, '_provider_banner', true));
                $bb = maybe_unserialize(get_post_meta($b->ID, '_provider_banner', true));
                $va = isset($ba['review_count']) ? intval(str_replace(',', '', $ba['review_count'])) : 0;
                $vb = isset($bb['review_count']) ? intval(str_replace(',', '', $bb['review_count'])) : 0;
                $res = ($sort_by === 'views-desc') ? ($vb <=> $va) : ($va <=> $vb);
                if ($res === 0) return strtotime($b->post_date) <=> strtotime($a->post_date);
                return $res;

            default:
                $ra = floatval(get_post_meta($a->ID, '_provider_rating', true));
                $rb = floatval(get_post_meta($b->ID, '_provider_rating', true));
                if ($ra != $rb) return $rb <=> $ra;
                $ba = maybe_unserialize(get_post_meta($a->ID, '_provider_banner', true));
                $bb = maybe_unserialize(get_post_meta($b->ID, '_provider_banner', true));
                $va = isset($ba['review_count']) ? intval(str_replace(',', '', $ba['review_count'])) : 0;
                $vb = isset($bb['review_count']) ? intval(str_replace(',', '', $bb['review_count'])) : 0;
                return $vb <=> $va;
        }
    });

    // Manual pagination
    $posts_per_page = 6;
    $total_posts    = count($all_posts);
    $max_pages      = ceil($total_posts / $posts_per_page);
    if ($paged > $max_pages && $max_pages > 0) $paged = 1;
    $offset = ($paged - 1) * $posts_per_page;

    $providers_query->posts      = array_slice($all_posts, $offset, $posts_per_page);
    $providers_query->post_count = count($providers_query->posts);
    $providers_query->found_posts   = $total_posts;
    $providers_query->max_num_pages = $max_pages;
}

// Helper: recommended price
function providers_get_recommended_price($post_id)
{
    $pricing_data  = get_post_meta($post_id, '_provider_pricing', true);
    $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
    if (empty($pricing_plans)) return 0;
    foreach ($pricing_plans as $plan) {
        if (!empty($plan['is_recommended']) && !empty($plan['price'])) {
            preg_match('/[\d.]+/', $plan['price'], $m);
            return isset($m[0]) ? floatval($m[0]) : 0;
        }
    }
    if (!empty($pricing_plans[0]['price'])) {
        preg_match('/[\d.]+/', $pricing_plans[0]['price'], $m);
        return isset($m[0]) ? floatval($m[0]) : 0;
    }
    return 0;
}

// Helper: build pagination URL chuẩn WordPress /page/N/
function providers_build_pagination_url($page_num, $tags, $ratings, $sort)
{
    $term     = get_category_by_slug('providers');
    $base_url = $term ? trailingslashit(get_category_link($term->term_id)) : home_url('/providers/');

    if ($page_num > 1) {
        $base_url = trailingslashit($base_url) . 'page/' . $page_num . '/';
    }

    $parts = array();
    if (!empty($tags))    $parts[] = 'tags='    . implode(',', array_map('urlencode', $tags));
    if (!empty($ratings)) $parts[] = 'ratings=' . implode(',', array_map('urlencode', $ratings));
    if (!empty($sort) && $sort !== 'rating-desc') $parts[] = 'sort=' . urlencode($sort);
    if (!empty($parts))   $base_url .= '?' . implode('&', $parts);

    return $base_url;
}
?>

<main class="reviews-archive">
    <div class="content">
        <!-- Header -->
        <div class="head_content">
            <div class="wrapper_archive_review">
                <?php if (function_exists('rank_math_the_breadcrumbs')) rank_math_the_breadcrumbs(); ?>
                <h1 class="main-heading"><?php single_cat_title(); ?></h1>
                <?php
                $providers_category = get_queried_object();
                $providers_description = ($providers_category && !empty($providers_category->description))
                    ? $providers_category->description
                    : '';
                ?>
                <?php if (!empty($providers_description)): ?>
                    <div class="description"><?php echo wp_kses_post(wpautop($providers_description)); ?></div>
                <?php else: ?>
                    <p class="description">
                        Compare the best proxy providers with detailed reviews, performance metrics, and real user feedback.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main content -->
        <div class="main_content">
            <div class="wrapper_archive_review">
                <div class="main_top">
                    <!-- Filter + Sort -->
                    <div class="filter-sort-section">
                        <!-- Filter Button -->
                        <button class="filter-toggle-btn" id="filterToggleBtn">
                            <span class="filter-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18M7 12h10M11 18h2" />
                                </svg>
                            </span>
                            <span class="filter-label">Filter</span>
                            <span class="filter-count" style="display: none;"></span>
                            <span class="filter-arrow"><i class="fa-solid fa-angle-down"></i></span>
                        </button>

                        <!-- Sort Dropdown -->
                        <div class="sort-dropdown-wrapper">
                            <button class="sort-toggle-btn" id="sortToggleBtn">
                                <span class="sort-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18M3 12h15M3 18h12" />
                                    </svg>
                                </span>
                                <span class="sort-label">Sort:
                                    <?php
                                    $sort_labels = array(
                                        'date-desc'   => 'Newest First',
                                        'date-asc'    => 'Oldest First',
                                        'rating-desc' => 'Highest Rated',
                                        'rating-asc'  => 'Lowest Rated',
                                        'price-desc'  => 'Highest Price',
                                        'price-asc'   => 'Lowest Price',
                                        'views-desc'  => 'Most Viewed',
                                        'views-asc'   => 'Least Viewed',
                                    );
                                    echo $sort_labels[$sort_by] ?? 'Highest Rated';
                                    ?>
                                </span>
                                <span class="sort-arrow"><i class="fa-solid fa-angle-down"></i></span>
                            </button>

                            <div class="sort-dropdown-menu" id="sortDropdownMenu">
                                <div class="sort-menu-body">
                                    <?php
                                    $sort_options = array(
                                        'Date'   => array('date-desc'  => 'Newest First',   'date-asc'   => 'Oldest First'),
                                        'Rating' => array('rating-desc' => 'Highest Rated', 'rating-asc' => 'Lowest Rated'),
                                        'Price'  => array('price-desc'  => 'Highest Price', 'price-asc'  => 'Lowest Price'),
                                        'Views'  => array('views-desc'  => 'Most Viewed',   'views-asc'  => 'Least Viewed'),
                                    );
                                    foreach ($sort_options as $group => $options): ?>
                                        <div class="sort-group">
                                            <div class="sort-group-title"><?php echo $group; ?></div>
                                            <?php foreach ($options as $value => $label): ?>
                                                <label class="sort-option">
                                                    <input type="radio" name="sort_option" value="<?php echo $value; ?>"
                                                        <?php checked($sort_by, $value); ?>>
                                                    <span class="sort-option-label"><?php echo $label; ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Dropdown -->
                    <div class="filter-dropdown-menu" id="filterDropdownMenu">
                        <div class="filter-menu-header">
                            <span>Filter Options</span>
                            <button class="filter-reset-btn" id="filterResetBtn">Clear all</button>
                        </div>

                        <div class="filter-menu-body">
                            <!-- Tags Filter (replaces Budget/Mid-Range/Premium categories) -->
                            <?php if (!empty($provider_tags)): ?>
                                <div class="filter-group">
                                    <div class="filter-group-title">Categories</div>
                                    <div class="filter-options-grid">
                                        <?php foreach ($provider_tags as $tag): ?>
                                            <label class="filter-option">
                                                <input type="checkbox" name="tag_filter" value="<?php echo esc_attr($tag->slug); ?>"
                                                    data-slug="<?php echo esc_attr($tag->slug); ?>"
                                                    <?php echo in_array($tag->slug, $selected_tags) ? 'checked' : ''; ?>>
                                                <span class="filter-option-label"><?php echo esc_html($tag->name); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Rating Filter -->
                            <div class="filter-group">
                                <div class="filter-group-title">Rating</div>
                                <div class="filter-options-grid">
                                    <?php
                                    $rating_options = array(
                                        '5' => 5,
                                        '4' => 4,
                                        '3' => 3,
                                        '2' => 2,
                                        '1' => 1,
                                    );
                                    foreach ($rating_options as $value => $stars):
                                        $stars_html = str_repeat('★', $stars) . str_repeat('☆', 5 - $stars);
                                    ?>
                                        <label class="filter-option">
                                            <input type="checkbox" name="rating_filter" value="<?php echo $value; ?>"
                                                <?php echo in_array($value, $selected_ratings) ? 'checked' : ''; ?>>
                                            <span class="filter-option-label">
                                                <span class="rating-stars"><?php echo $stars_html; ?></span>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="filter-menu-footer">
                            <button class="filter-apply-btn" id="filterApplyBtn">
                                <span>Apply Filters</span>
                                <span class="filter-apply-count"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="main_box">
                    <div class="results-count">
                        Showing <?php echo $providers_query->post_count; ?> of <?php echo $providers_query->found_posts; ?> providers
                    </div>

                    <div class="providers-grid">
                        <?php if ($providers_query->have_posts()): ?>
                            <?php while ($providers_query->have_posts()): $providers_query->the_post();
                                $banner_data     = maybe_unserialize(get_post_meta(get_the_ID(), '_provider_banner', true));
                                $logo            = isset($banner_data['logo'])      ? $banner_data['logo']      : 'https://via.placeholder.com/80x80';
                                $thumbnail       = isset($banner_data['thumbnail']) ? $banner_data['thumbnail'] : 'https://via.placeholder.com/600x220';
                                $rating          = isset($banner_data['rating'])    ? floatval($banner_data['rating']) : 0;
                                $review_count    = isset($banner_data['review_count']) ? $banner_data['review_count'] : '0';

                                $pricing_data    = get_post_meta(get_the_ID(), '_provider_pricing', true);
                                $pricing_plans   = $pricing_data ? maybe_unserialize($pricing_data) : array();
                                $recommended_price = '';
                                foreach ($pricing_plans as $plan) {
                                    if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                                        $recommended_price = $plan['price'];
                                        break;
                                    }
                                }

                                // Badge from tags (Budget / Mid Range / Premium / etc.)
                                $post_tags      = wp_get_post_tags(get_the_ID());
                                $badge_name     = '';
                                $badge_class    = 'budget';
                                $tag_class_map  = array(
                                    'premium'   => 'premium',
                                    'mid-range' => 'mid-range',
                                    'budget'    => 'budget',
                                );
                                if (!empty($post_tags)) {
                                    $badge_name  = $post_tags[0]->name;
                                    $badge_class = isset($tag_class_map[$post_tags[0]->slug]) ? $tag_class_map[$post_tags[0]->slug] : 'budget';
                                }

                                $fullStars = floor($rating);
                                $starsHTML = str_repeat('★', $fullStars) . str_repeat('☆', 5 - $fullStars);
                            ?>
                                <a href="<?php the_permalink(); ?>" class="provider-card">
                                    <div class="card-header">
                                        <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title_attribute(); ?>" class="card-thumbnail">
                                        <?php if ($badge_name): ?>
                                            <span class="category-badge <?php echo esc_attr($badge_class); ?>">
                                                <?php echo esc_html($badge_name); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-body">
                                        <h3 class="provider-name"><?php the_title(); ?></h3>
                                        <div class="rating-section-reviews">
                                            <div class="stars"><?php echo $starsHTML; ?></div>
                                            <span class="-review"><?php echo number_format($rating, 1); ?></span>
                                            <span class="review-count">(<?php echo number_format(intval($review_count)); ?> reviews)</span>
                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <div class="pricing">
                                            <div class="price">
                                                <?php
                                                if (!empty($recommended_price)) {
                                                    if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $recommended_price, $m)) {
                                                        echo esc_html(trim($m[1])) . '$/<span class="price-unit">' . esc_html(trim($m[2])) . '</span>';
                                                    } else {
                                                        echo esc_html($recommended_price) . '$';
                                                    }
                                                } else {
                                                    echo '<span class="price-unit">Contact</span>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <button class="view-details-btn">
                                            View detail
                                            <i class="fa-solid fa-angles-right"></i>
                                        </button>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="loading" style="grid-column: 1/-1; text-align: center; padding: 40px;">
                                <p>No provider reviews found matching your filters.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($providers_query->max_num_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($paged > 1):
                                $prev_url = providers_build_pagination_url($paged - 1, $selected_tags, $selected_ratings, $sort_by); ?>
                                <a href="<?php echo esc_url($prev_url); ?>" class="prev"><span>Previous</span></a>
                            <?php else: ?>
                                <button class="prev" disabled><span>Previous</span></button>
                            <?php endif; ?>

                            <div class="page-numbers">
                                <?php for ($i = 1; $i <= $providers_query->max_num_pages; $i++):
                                    $page_url = providers_build_pagination_url($i, $selected_tags, $selected_ratings, $sort_by); ?>
                                    <a href="<?php echo esc_url($page_url); ?>" class="<?php echo ($i == $paged) ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </div>

                            <?php if ($paged < $providers_query->max_num_pages):
                                $next_url = providers_build_pagination_url($paged + 1, $selected_tags, $selected_ratings, $sort_by); ?>
                                <a href="<?php echo esc_url($next_url); ?>" class="next"><span>Next</span></a>
                            <?php else: ?>
                                <button class="next" disabled><span>Next</span></button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php wp_reset_postdata(); ?>
                </div>

                <?php
                // SEO Content block dưới pagination
                $providers_cat_obj = get_queried_object();
                soaplite_render_category_seo_content($providers_cat_obj ? $providers_cat_obj->term_id : 0);
                ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
