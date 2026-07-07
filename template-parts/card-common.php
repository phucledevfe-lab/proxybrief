<?php
// Xác định loại content
$is_proxies = is_proxies_post(get_the_ID());

if ($is_proxies) {
    // ✅ PROXIES: Luôn lấy từ content, giống blog
    $card_title = get_the_title();

    // Lấy 25 words đầu từ content
    $content = get_the_content();
    $content = strip_tags($content);
    $content = strip_shortcodes($content);
    $content = trim($content);
    $words = preg_split('/\s+/', $content);

    if (count($words) > 25) {
        $card_description = implode(' ', array_slice($words, 0, 25)) . '...';
    } else {
        $card_description = implode(' ', $words);
    }

    // Lấy badges từ meta (này vẫn dùng meta)
    $home_data = get_post_meta(get_the_ID(), '_proxies_home_display', true);
    $home_data = $home_data ? maybe_unserialize($home_data) : array();
    $tags_or_badges = isset($home_data['badges']) ? $home_data['badges'] : array();
    $use_badges = true;
} else {
    // Blog post - dùng title và excerpt thông thường
    $card_title = get_the_title();

    // Lấy 25 words đầu từ content
    $content = get_the_content();
    $content = strip_tags($content);
    $content = strip_shortcodes($content);
    $content = trim($content);
    $words = preg_split('/\s+/', $content);

    if (count($words) > 25) {
        $card_description = implode(' ', array_slice($words, 0, 25)) . '...';
    } else {
        $card_description = implode(' ', $words);
    }

    $tags_or_badges = get_the_tags(); // Blog dùng tags
    $use_badges = false;
}

// Lấy featured image
$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
if (!$featured_image) {
    $featured_image = 'https://via.placeholder.com/400x250';
}

// Lấy primary category
$categories = get_the_category();
$primary_category = null;

if ($is_proxies) {
    // Proxies: skip parent 'proxies' category
    foreach ($categories as $cat) {
        if ($cat->slug !== 'proxies' && $cat->parent != 0) {
            $primary_category = $cat;
            break;
        }
    }
} else {
    // Blog: lấy category đầu tiên
    $primary_category = !empty($categories) ? $categories[0] : null;
}

$read_time = ceil(str_word_count(strip_tags(get_the_content())) / 200);
?>

<div class="blog-card">
    <a href="<?php the_permalink(); ?>">
        <div class="blog-image">
            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr($card_title); ?>" />

            <!-- Category tag ở góc trên phải -->
            <?php if ($primary_category): ?>
                <div class="category-tag">
                    <?php echo esc_html($primary_category->name); ?>
                </div>
            <?php endif; ?>

            <!-- Tags/Badges ở góc dưới trái -->
            <div class="tag-list">
                <?php if ($use_badges): ?>
                    <!-- Proxies: Show badges -->
                    <?php
                    if (!empty($tags_or_badges) && is_array($tags_or_badges)) {
                        foreach ($tags_or_badges as $badge_name => $is_active) {
                            if ($is_active) {
                                echo '<div class="tag-blog">' . esc_html($badge_name) . '</div>';
                            }
                        }
                    }
                    ?>
                <?php else: ?>
                    <!-- Blog: Show tags (max 2) -->
                    <?php
                    if ($tags_or_badges && !is_wp_error($tags_or_badges)) {
                        $displayed_tags = array_slice($tags_or_badges, 0, 2);
                        foreach ($displayed_tags as $tag) {
                            echo '<div class="tag-blog">' . esc_html($tag->name) . '</div>';
                        }
                    }
                    ?>
                <?php endif; ?>
            </div>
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
            <h3 class="text-line-clamp blog-title"><?php echo esc_html($card_title); ?></h3>
            <p class="text-line-clamp blog-description"><?php echo esc_html($card_description); ?></p>
            <div class="blog-footer">
                <span class="blog-author">By <?php the_author(); ?></span>
                <span class="read-more">Read more</span>
            </div>
        </div>
    </a>
</div>