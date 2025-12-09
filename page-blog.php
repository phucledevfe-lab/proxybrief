<?php

/**
 * Template Name: Blog Archive
 * Excludes posts with "Provider Review" category
 */
get_header();

// Pagination
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

// Get filters from URL
$selected_category = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

// Lấy ID của category "Provider Review"
$provider_review_cat = get_category_by_slug('provider-review');
$provider_cat_id = $provider_review_cat ? $provider_review_cat->term_id : 0;

// Lấy tất cả category con của Provider Review
$provider_children = get_term_children($provider_cat_id, 'category');
$exclude_cats = array_merge(array($provider_cat_id), $provider_children);

// Query args - LOẠI TRỪ Provider Review và các category con
$args = array(
  'post_type' => 'post',
  'posts_per_page' => 9,
  'paged' => $paged,
  'category__not_in' => $exclude_cats, // LOẠI TRỪ Provider Review và con
);

// Add category filter nếu có chọn
if ($selected_category > 0) {
  $args['cat'] = $selected_category;
}

$blog_query = new WP_Query($args);

// Get categories - LOẠI TRỪ Provider Review và các con
$categories = get_categories(array(
  'hide_empty' => true,
  'exclude' => $exclude_cats // Loại trừ Provider Review và tất cả con
));
?>

<!-- Main content -->
<main class="main-blog">
  <div class="head_content">
    <div class="head_wrapper" style="max-width: 1400px; margin: auto; padding: 0 20px;">
      <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>
      <div class="content-header">
        <h1 class="content-tiltle">Blog</h1>
        <p class="content-description">
          Stay updated with the latest news, tutorials, and insights about proxies, VPNs, and web scraping.
        </p>
      </div>
    </div>
  </div>
  <div class="wrapper">

    <div class="content-cate">
      <div class="content-title">Categories:</div>
      <div class="content-btn">
        <!-- All button -->
        <a href="<?php echo home_url('/blog'); ?>" class="btn-cate <?php echo ($selected_category == 0) ? 'active' : ''; ?>">
          All
        </a>

        <?php
        foreach ($categories as $category):
          $cat_url = add_query_arg('cat', $category->term_id, home_url('/blog'));
          $is_active = ($selected_category == $category->term_id) ? 'active' : '';
        ?>
          <a href="<?php echo esc_url($cat_url); ?>" class="btn-cate <?php echo $is_active; ?>">
            <?php echo esc_html($category->name); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="blog-grid">
        <?php if ($blog_query->have_posts()): ?>
          <?php while ($blog_query->have_posts()): $blog_query->the_post(); ?>
            <?php
            // Get post data
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            if (!$featured_image) {
              $featured_image = 'https://via.placeholder.com/400x250';
            }

            $tags = get_the_tags();
            $excerpt = get_the_excerpt();

            // Truncate excerpt
            $excerpt_words = str_word_count($excerpt);
            if ($excerpt_words > 25) {
              $words = explode(' ', $excerpt);
              $excerpt = implode(' ', array_slice($words, 0, 25)) . '...';
            }

            $read_time = ceil(str_word_count(strip_tags(get_the_content())) / 200);

            // Get primary category
            $categories = get_the_category();
            $primary_category = !empty($categories) ? $categories[0] : null;
            ?>

            <div class="blog-card">
              <a href="<?php the_permalink(); ?>">
                <div class="blog-image">
                  <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title(); ?>" />

                  <!-- Category tag ở góc trên bên phải -->
                  <?php if ($primary_category): ?>
                    <div class="category-tag">
                      <?php echo esc_html($primary_category->name); ?>
                    </div>
                  <?php endif; ?>

                  <!-- Tags ở góc dưới bên trái -->
                  <?php if ($tags): ?>
                    <div class="tag-list">
                      <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                        <div class="tag-blog"><?php echo esc_html($tag->name); ?></div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="blog-content">
                  <div class="blog-meta">
                    <span class="date">
                      <i class="icon fa-regular fa-calendar"></i>
                      <?php echo get_the_date(); ?>
                    </span>
                    <span class="read-time">
                      <i class="icon fa-regular fa-clock"></i>
                      <?php echo $read_time; ?> min read
                    </span>
                  </div>
                  <h3 class="text-line-clamp blog-title"><?php the_title(); ?></h3>
                  <p class="text-line-clamp blog-description"><?php echo esc_html($excerpt); ?></p>
                  <div class="blog-footer">
                    <span class="blog-author">By <?php the_author(); ?></span>
                    <span class="read-more">Read more</span>
                  </div>
                </div>
              </a>
            </div>

          <?php endwhile; ?>
        <?php else: ?>
          <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
            <p>No blog posts found.</p>
            <p style="font-size: 14px; color: #666; margin-top: 10px;">
              All posts with "Provider Review" category are shown on the Reviews page.
            </p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if ($blog_query->max_num_pages > 1): ?>
        <div class="pagination">
          <?php
          // Previous button
          if ($paged > 1):
            $prev_url = ($selected_category > 0)
              ? add_query_arg(array('cat' => $selected_category, 'paged' => ($paged - 1)), home_url('/blog'))
              : get_pagenum_link($paged - 1);
          ?>
            <a href="<?php echo esc_url($prev_url); ?>" class="prev">
              <span>Previous</span>
            </a>
          <?php else: ?>
            <button class="prev" disabled><span>Previous</span></button>
          <?php endif; ?>

          <?php
          // Page numbers
          for ($i = 1; $i <= $blog_query->max_num_pages; $i++):
            $page_url = ($selected_category > 0)
              ? add_query_arg(array('cat' => $selected_category, 'paged' => $i), home_url('/blog'))
              : get_pagenum_link($i);

            $active_class = ($i == $paged) ? 'active' : '';
          ?>
            <a href="<?php echo esc_url($page_url); ?>" class="<?php echo $active_class; ?>">
              <?php echo $i; ?>
            </a>
          <?php endfor; ?>

          <?php
          // Next button
          if ($paged < $blog_query->max_num_pages):
            $next_url = ($selected_category > 0)
              ? add_query_arg(array('cat' => $selected_category, 'paged' => ($paged + 1)), home_url('/blog'))
              : get_pagenum_link($paged + 1);
          ?>
            <a href="<?php echo esc_url($next_url); ?>" class="next">
              <span>Next</span>
            </a>
          <?php else: ?>
            <button class="next" disabled><span>Next</span></button>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php wp_reset_postdata(); ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>