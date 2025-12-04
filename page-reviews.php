<?php

/**
 * Template Name: Reviews Archive
 * Only shows posts with "Provider Review" category
 */
get_header();

// Pagination
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

// Get filters from URL
$selected_category = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
$sort_by = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : 'rating-desc';

// Lấy ID của category "Provider Review"
$provider_review_cat = get_category_by_slug('provider-review');
$provider_cat_id = $provider_review_cat ? $provider_review_cat->term_id : 0;

// Query args - CHỈ LẤY POSTS CÓ CATEGORY "PROVIDER REVIEW"
$args = array(
  'post_type' => 'post',
  'posts_per_page' => 6,
  'paged' => $paged,
  'category__in' => array($provider_cat_id), // CHỈ LẤY PROVIDER REVIEW
);

// Add category filter nếu có chọn thêm
if ($selected_category > 0 && $selected_category != $provider_cat_id) {
  // Lấy cả provider review VÀ category được chọn
  $args['category__and'] = array($provider_cat_id, $selected_category);
  unset($args['category__in']);
}

// Add sorting
switch ($sort_by) {
  case 'rating-desc':
  case 'highest-rated':
    $args['meta_key'] = '_provider_banner';
    $args['orderby'] = 'meta_value_num';
    $args['order'] = 'DESC';
    break;
  case 'rating-asc':
    $args['meta_key'] = '_provider_banner';
    $args['orderby'] = 'meta_value_num';
    $args['order'] = 'ASC';
    break;
  case 'date-desc':
    $args['orderby'] = 'date';
    $args['order'] = 'DESC';
    break;
}

$reviews_query = new WP_Query($args);

// Get categories - LOẠI TRỪ CATEGORY "PROVIDER REVIEW"
$categories = get_categories(array(
  'hide_empty' => true,
  'exclude' => array($provider_cat_id) // Không hiển thị Provider Review trong filter
));
?>

<main class="reviews-archive">
  <div class="content">
    <!-- Header content -->
    <div class="head_content">
      <div class="wrapper_archive_review">
        <!-- Breadcrumb -->
        <div class="text-line-clamp breadcrumb">
          <a href="<?php echo home_url(); ?>" style="color: black; text-decoration: none;">ProxyFlow</a>
          <span>/</span>
          <span style="color: black; text-decoration: none;">Reviews</span>
        </div>

        <!-- Updated Badge -->
        <div class="updated-badge">
          <i class="fa-solid fa-up-right-from-square"></i> Updated Daily
        </div>

        <!-- Main Heading -->
        <h1 class="main-heading">Provider Reviews</h1>

        <!-- Description -->
        <p class="description">
          Compare the best proxy providers with detailed reviews, performance metrics, and real user feedback.
          Make informed decisions for your business.
        </p>
      </div>
    </div>

    <!-- Main content -->
    <div class="main_content">
      <div class="wrapper_archive_review">
        <div class="main_top">
          <!-- Filter Section -->
          <div class="filter-section">
            <button class="filter-toggle" aria-label="Toggle filters">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M3 8h18M3 12h18M3 16h18M3 20h18" />
              </svg>
            </button>

            <div class="filter-buttons" id="filterButtons">
              <!-- All button -->
              <a href="<?php echo home_url('/reviews'); ?>"
                class="filter-btn <?php echo ($selected_category == 0) ? 'active' : ''; ?>">
                All
              </a>

              <?php foreach ($categories as $category):
                $cat_url = add_query_arg('cat', $category->term_id, home_url('/reviews'));
                $is_active = ($selected_category == $category->term_id) ? 'active' : '';
              ?>
                <a href="<?php echo esc_url($cat_url); ?>"
                  class="filter-btn <?php echo $is_active; ?>">
                  <?php echo esc_html($category->name); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Sort Section -->
          <div class="sort-section" id="sortSelect">
            <label class="sort-label">Sort by:</label>
            <div class="sort-dropdown">
              <select class="sort-select" onchange="window.location.href=this.value">
                <?php
                $base_url = ($selected_category > 0)
                  ? add_query_arg('cat', $selected_category, home_url('/reviews'))
                  : home_url('/reviews');

                $sort_options = array(
                  'highest-rated' => 'Highest Rated',
                  'date-desc' => 'Newest First',
                );

                foreach ($sort_options as $value => $label):
                  $sort_url = add_query_arg('sort', $value, $base_url);
                  $selected = ($sort_by == $value) ? 'selected' : '';
                ?>
                  <option value="<?php echo esc_url($sort_url); ?>" <?php echo $selected; ?>>
                    <?php echo esc_html($label); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="main_box">
          <div class="results-count" id="resultsCount">
            Showing <?php echo $reviews_query->post_count; ?> of <?php echo $reviews_query->found_posts; ?> providers
          </div>

          <div class="providers-grid" id="providersGrid">
            <?php if ($reviews_query->have_posts()): ?>
              <?php while ($reviews_query->have_posts()): $reviews_query->the_post(); ?>
                <?php
                // Get provider meta data
                $banner_data = get_post_meta(get_the_ID(), '_provider_banner', true);
                $banner_data = maybe_unserialize($banner_data);

                $logo = isset($banner_data['logo']) ? $banner_data['logo'] : 'https://via.placeholder.com/48x48';
                $rating = isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0;
                $summary = isset($banner_data['summary']) ? $banner_data['summary'] : '';
                $stats = isset($banner_data['stats']) ? $banner_data['stats'] : array();

                // Get categories
                $post_categories = get_the_category();
                $category_name = 'Uncategorized';

                // Lấy category đầu tiên không phải "Provider Review"
                foreach ($post_categories as $cat) {
                  if ($cat->slug !== 'provider-review') {
                    $category_name = $cat->name;
                    break;
                  }
                }

                // Category badge class
                $badge_class = 'budget';
                $cat_lower = strtolower($category_name);
                if (strpos($cat_lower, 'premium') !== false) {
                  $badge_class = 'premium';
                } elseif (strpos($cat_lower, 'mid') !== false) {
                  $badge_class = 'mid-range';
                }

                // Generate stars
                $fullStars = floor($rating);
                $emptyStars = 5 - $fullStars;
                $starsHTML = str_repeat('★', $fullStars) . str_repeat('☆', $emptyStars);

                // Random review count
                $review_count = rand(500, 5000);
                ?>

                <div class="provider-card">
                  <div class="card-header">
                    <div class="provider-logo">
                      <img src="<?php echo esc_url($logo); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="provider-info">
                      <h3 class="provider-name"><?php the_title(); ?></h3>
                      <div class="provider-category <?php echo $badge_class; ?>">
                        <?php echo esc_html($category_name); ?>
                      </div>
                    </div>
                  </div>

                  <div class="rating-section">
                    <div class="stars"><?php echo $starsHTML; ?></div>
                    <span class="rating-score"><?php echo number_format($rating, 1); ?></span>
                    <span class="review-count">(<?php echo number_format($review_count); ?> reviews)</span>
                  </div>

                  <?php if (!empty($stats) && count($stats) >= 2): ?>
                    <div class="stats-grid">
                      <div class="stat-item">
                        <div class="stat-label">Success Rate</div>
                        <div class="stat-value"><?php echo esc_html($stats[0] ?? 'N/A'); ?></div>
                      </div>
                      <div class="stat-item">
                        <div class="stat-label">Response Time</div>
                        <div class="stat-value"><?php echo esc_html($stats[1] ?? 'N/A'); ?></div>
                      </div>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($summary)): ?>
                    <div class="features">
                      <span class="feature-tag"><?php echo esc_html(wp_trim_words($summary, 5)); ?></span>
                    </div>
                  <?php endif; ?>

                  <div class="card-footer">
                    <div class="pricing">
                      <div class="starting-label">Starting at</div>
                      <div class="price">Contact for pricing</div>
                    </div>
                    <a href="<?php the_permalink(); ?>">
                      <button class="view-details-btn">
                        View Details
                        <span>→</span>
                      </button>
                    </a>
                  </div>
                </div>

              <?php endwhile; ?>
            <?php else: ?>
              <div class="loading" style="grid-column: 1/-1; text-align: center; padding: 40px;">
                <p>No provider reviews found.</p>
                <p style="font-size: 14px; color: #666; margin-top: 10px;">
                  Create posts and assign them the "Provider Review" category to display them here.
                </p>
              </div>
            <?php endif; ?>
          </div>

          <!-- Pagination -->
          <?php if ($reviews_query->max_num_pages > 1): ?>
            <div class="pagination" id="pagination">
              <?php
              // Previous button
              if ($paged > 1):
                $prev_url = add_query_arg(array(
                  'cat' => $selected_category,
                  'sort' => $sort_by,
                  'paged' => ($paged - 1)
                ), home_url('/reviews'));
              ?>
                <a href="<?php echo esc_url($prev_url); ?>" class="prev" id="prevBtn">
                  <span>Previous</span>
                </a>
              <?php else: ?>
                <button class="prev" id="prevBtn" disabled><span>Previous</span></button>
              <?php endif; ?>

              <div class="page-numbers">
                <?php
                for ($i = 1; $i <= $reviews_query->max_num_pages; $i++):
                  $page_url = add_query_arg(array(
                    'cat' => $selected_category,
                    'sort' => $sort_by,
                    'paged' => $i
                  ), home_url('/reviews'));

                  $active_class = ($i == $paged) ? 'active' : '';
                ?>
                  <a href="<?php echo esc_url($page_url); ?>" class="<?php echo $active_class; ?>">
                    <?php echo $i; ?>
                  </a>
                <?php endfor; ?>
              </div>

              <?php
              // Next button
              if ($paged < $reviews_query->max_num_pages):
                $next_url = add_query_arg(array(
                  'cat' => $selected_category,
                  'sort' => $sort_by,
                  'paged' => ($paged + 1)
                ), home_url('/reviews'));
              ?>
                <a href="<?php echo esc_url($next_url); ?>" class="next" id="nextBtn">
                  <span>Next</span>
                </a>
              <?php else: ?>
                <button class="next" id="nextBtn" disabled><span>Next</span></button>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php wp_reset_postdata(); ?>
        </div>
      </div>
    </div>

    <!-- Footer content -->
    <div class="footer_content">
      <div class="wrapper_archive_reivew">
        <div class="footer_box">
          <!-- Badge -->
          <div class="help-badge">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Need Help Choosing?
          </div>

          <!-- Main Heading -->
          <h2 class="help-heading">
            Not sure which proxy is right for you?
          </h2>

          <!-- Description -->
          <p class="help-description">
            Our experts can help you find the perfect proxy solution for your specific needs and budget.
          </p>

          <!-- CTA Buttons -->
          <div class="cta-buttons">
            <button class="btn btn-primary btn-page-reviews">
              Get Expert Advice
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>

            <a href="#" class="btn btn-secondary">
              Compare All Features
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>