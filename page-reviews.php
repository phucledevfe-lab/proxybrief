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
// CHỈ set sort_by khi có tham số sort trong URL
$sort_by = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : null;

// Lấy ID của category "Provider Review"
$provider_review_cat = get_category_by_slug('provider-review');
$provider_cat_id = $provider_review_cat ? $provider_review_cat->term_id : 0;

// Lấy tất cả category con của Provider Review
$provider_children = get_term_children($provider_cat_id, 'category');

// CHỈ LẤY CÁC CATEGORY CON CỦA PROVIDER REVIEW (loại bỏ Provider Review chính)
$categories = array();
if (!empty($provider_children)) {
  foreach ($provider_children as $child_id) {
    $cat = get_category($child_id);
    if ($cat && !is_wp_error($cat)) {
      $categories[] = $cat;
    }
  }
}

// Query args - KHÔNG phân trang trước nếu sort by rating
if ($sort_by === 'highest-rated') {
  // Lấy TẤT CẢ posts để sort trước
  $args = array(
    'post_type' => 'post',
    'posts_per_page' => -1, // Lấy tất cả
    'tax_query' => array(
      array(
        'taxonomy' => 'category',
        'field' => 'term_id',
        'terms' => $provider_cat_id,
        'include_children' => true,
      )
    ),
    'orderby' => 'date',
    'order' => 'DESC'
  );
} else {
  // Mặc định hoặc sort by date - dùng WP_Query pagination bình thường
  $args = array(
    'post_type' => 'post',
    'posts_per_page' => 6,
    'paged' => $paged,
    'tax_query' => array(
      array(
        'taxonomy' => 'category',
        'field' => 'term_id',
        'terms' => $provider_cat_id,
        'include_children' => true,
      )
    ),
    'orderby' => 'date',
    'order' => 'DESC'
  );
}

// Add category filter
if ($selected_category > 0 && in_array($selected_category, $provider_children)) {
  $args['tax_query'][] = array(
    'taxonomy' => 'category',
    'field' => 'term_id',
    'terms' => $selected_category,
  );
}

$reviews_query = new WP_Query($args);

// Nếu sort by rating: Sort tất cả → Phân trang thủ công
if ($sort_by === 'highest-rated' && $reviews_query->have_posts()) {
  $all_posts = $reviews_query->posts;

  // Sort tất cả posts theo rating
  usort($all_posts, function ($a, $b) {
    $rating_a = floatval(get_post_meta($a->ID, '_provider_rating', true));
    $rating_b = floatval(get_post_meta($b->ID, '_provider_rating', true));
    $rating_a = $rating_a ?: 0;
    $rating_b = $rating_b ?: 0;
    return $rating_b <=> $rating_a;
  });

  // Tính pagination thủ công
  $posts_per_page = 6;
  $total_posts = count($all_posts);
  $max_pages = ceil($total_posts / $posts_per_page);
  $offset = ($paged - 1) * $posts_per_page;

  // Lấy posts cho page hiện tại
  $reviews_query->posts = array_slice($all_posts, $offset, $posts_per_page);
  $reviews_query->post_count = count($reviews_query->posts);
  $reviews_query->found_posts = $total_posts;
  $reviews_query->max_num_pages = $max_pages;
}

?>

<main class="reviews-archive">
  <div class="content">
    <!-- Header content -->
    <div class="head_content">
      <div class="wrapper_archive_review">
        <!-- Breadcrumb -->
        <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>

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
                $sort_options = array(
                  'date-desc' => 'Newest First',
                  'highest-rated' => 'Highest Rated',
                );

                foreach ($sort_options as $value => $label):
                  $base_url = home_url('/reviews'); // Reset về page 1
                  $query_args = array();

                  // Chỉ thêm cat nếu đã chọn category
                  if ($selected_category > 0 && in_array($selected_category, $provider_children)) {
                    $query_args['cat'] = $selected_category;
                  }

                  // Chỉ thêm sort nếu khác mặc định (date-desc)
                  if ($value !== 'date-desc') {
                    $query_args['sort'] = $value;
                  }

                  if (!empty($query_args)) {
                    $sort_url = add_query_arg($query_args, $base_url);
                  } else {
                    $sort_url = $base_url;
                  }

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
                $review_count = isset($banner_data['review_count']) ? $banner_data['review_count'] : '0';
                $summary = isset($banner_data['summary']) ? $banner_data['summary'] : '';
                $stats = isset($banner_data['stats']) && is_array($banner_data['stats']) ? $banner_data['stats'] : array();

                // Lấy Pricing Plans để tìm recommended plan
                $pricing_data = get_post_meta(get_the_ID(), '_provider_pricing', true);
                $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
                $recommended_price = 'Contact for pricing';

                foreach ($pricing_plans as $plan) {
                  if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                    $recommended_price = $plan['price'];
                    break;
                  }
                }

                // Lấy Perfect For items để hiển thị thay Success Rate và Response Time
                $perfect_data = get_post_meta(get_the_ID(), '_provider_perfect', true);
                $perfect_items = $perfect_data ? maybe_unserialize($perfect_data) : array();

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

                // Category badge class với mapping màu
                $category_colors = array(
                  'premium' => '#FFC50F',
                  'budget' => '#B6771D',
                  'mid-range' => '#B6CEB4'
                );

                $badge_class = 'budget';
                $badge_color = '#B6771D';
                $cat_slug = '';

                foreach ($post_categories as $cat) {
                  if ($cat->slug !== 'provider-review' && $cat->parent != 0) {
                    $cat_slug = $cat->slug;
                    if (isset($category_colors[$cat_slug])) {
                      $badge_color = $category_colors[$cat_slug];
                    }
                    break;
                  }
                }

                // Generate stars
                $fullStars = floor($rating);
                $emptyStars = 5 - $fullStars;
                $starsHTML = str_repeat('★', $fullStars) . str_repeat('☆', $emptyStars);
                ?>

                <a href="<?php the_permalink(); ?>" class="provider-card">
                  <div class="card-header">
                    <div class="provider-logo">
                      <img src="<?php echo esc_url($logo); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="provider-info">
                      <h3 class="provider-name"><?php the_title(); ?></h3>
                      <div class="provider-category" style="background-color: <?php echo esc_attr($badge_color); ?>; color: white; padding: 4px 12px; border-radius: 7px; font-size: 12px; display: inline-block;">
                        <?php echo esc_html($category_name); ?>
                      </div>
                    </div>
                  </div>

                  <div class="rating-section">
                    <div class="stars"><?php echo $starsHTML; ?></div>
                    <span class="rating-score"><?php echo number_format($rating, 1); ?></span>
                    <span class="review-count">(<?php echo number_format(intval($review_count)); ?> reviews)</span>
                  </div>
                  <?php
                  // HIỂN THỊ 3 PERFECT FOR TITLES (có thể điều chỉnh style để có 3 boxes)
                  if (!empty($perfect_items) && count($perfect_items) >= 2):
                  ?>
                    <div class="perfect-for-section">
                      <div class="perfect-for-label">Perfect For:</div>
                      <div class="stats-grid-provider-box">
                        <?php
                        // Hiển thị tối đa 3 Perfect For items
                        for ($i = 0; $i < 3 && $i < count($perfect_items); $i++):
                        ?>
                          <div class="stat-item-provider">
                            <div class="stat-label-provider"><?php echo esc_html($perfect_items[$i]['title']); ?></div>
                          </div>
                        <?php endfor; ?>
                      </div>
                    </div>
                  <?php endif; ?>
                  <?php
                  // 3 BOX MÀU XANH Ở DƯỚI: Hiển thị 3 Stats items
                  if (!empty($stats) && count(array_filter($stats)) > 0):
                  ?>
                    <div class="features">
                      <?php
                      $displayed_stats = array_filter($stats);
                      $stat_count = 0;
                      foreach ($displayed_stats as $stat):
                        if ($stat_count >= 3) break;
                      ?>
                        <span class="feature-tag"><?php echo esc_html(trim($stat)); ?></span>
                      <?php
                        $stat_count++;
                      endforeach;
                      ?>
                    </div>
                  <?php elseif (!empty($perfect_items)): ?>
                    <!-- Fallback: Hiển thị Perfect For nếu không có stats -->
                    <div class="features">
                      <?php for ($i = 0; $i < 3 && $i < count($perfect_items); $i++): ?>
                        <span class="feature-tag"><?php echo esc_html($perfect_items[$i]['title']); ?></span>
                      <?php endfor; ?>
                    </div>
                  <?php endif; ?>

                  <div class="card-footer">
                    <div class="pricing">
                      <div class="starting-label">Starting at</div>
                      <div class="price">
                        <?php
                        // Tách số và đơn vị từ recommended_price
                        if (!empty($recommended_price)) {
                          // Kiểm tra format "số / đơn vị"
                          if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $recommended_price, $matches)) {
                            $number = trim($matches[1]); // Số tiền
                            $unit = trim($matches[2]); // Đơn vị
                            echo esc_html($number) . '$ / ' . esc_html($unit);
                          } else {
                            // Nếu không có format x / y, thêm $ vào cuối
                            echo esc_html($recommended_price) . '$';
                          }
                        } else {
                          echo 'Contact';
                        }
                        ?>
                      </div>
                    </div>
                    <div href="<?php the_permalink(); ?>">
                      <button class="view-details-btn">
                        View Details
                        <span>→</span>
                      </button>
                    </div>
                  </div>
                </a>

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
              // Helper function để build URL sạch
              function build_pagination_url($page_num, $selected_cat, $sort)
              {
                $base_url = home_url('/reviews');

                // Thêm page number nếu không phải trang 1
                if ($page_num > 1) {
                  $base_url .= '/page/' . $page_num;
                }

                $query_args = array();

                // Chỉ thêm cat nếu đã chọn category
                if ($selected_cat > 0) {
                  $query_args['cat'] = $selected_cat;
                }

                // Chỉ thêm sort nếu khác mặc định (highest-rated)
                if ($sort !== 'highest-rated') {
                  $query_args['sort'] = $sort;
                }

                // Thêm query args nếu có
                if (!empty($query_args)) {
                  $base_url = add_query_arg($query_args, $base_url);
                }

                return $base_url;
              }

              // Previous button
              if ($paged > 1):
                $prev_url = build_pagination_url($paged - 1, $selected_category, $sort_by);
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
                  $page_url = build_pagination_url($i, $selected_category, $sort_by);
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
                $next_url = build_pagination_url($paged + 1, $selected_category, $sort_by);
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