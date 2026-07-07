<?php

/**
 * Single Post Template - Hỗ trợ 3 loại posts
 * 1. Blog Posts (normal)
 * 2. Provider Reviews
 * 3. Proxies Posts
 */

get_header();

// ============================================
// DETECT POST TYPE
// ============================================
$current_post_id = get_the_ID();

$is_provider_review = is_provider_review($current_post_id);
$is_proxies = is_proxies_post($current_post_id);

// ============================================
// CASE 1: PROVIDER REVIEW
// ============================================
if ($is_provider_review) {

    $post_title = get_the_title();
    $is_9proxy = (stripos($post_title, '9proxy') !== false);
    $rel_attribute = $is_9proxy ? 'dofollow' : 'nofollow noopener';

    // Get banner data
    $banner_data = get_post_meta($current_post_id, '_provider_banner', true);
    $banner_data = maybe_unserialize($banner_data);

    $logo = isset($banner_data['logo']) ? $banner_data['logo'] : '';
    $thumbnail = isset($banner_data['thumbnail']) ? $banner_data['thumbnail'] : '';
    $summary = isset($banner_data['summary']) ? $banner_data['summary'] : '';
    $rating = isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0;
    $review_count = isset($banner_data['review_count']) ? $banner_data['review_count'] : '1250';
    $stats = isset($banner_data['stats']) && is_array($banner_data['stats']) ? $banner_data['stats'] : array();
    $visit_url = isset($banner_data['visit_url']) ? $banner_data['visit_url'] : '#';
    $trial_url = isset($banner_data['trial_url']) ? $banner_data['trial_url'] : '#';

    // Get Perfect For items
    $perfect_data = get_post_meta($current_post_id, '_provider_perfect', true);
    $perfect_items = $perfect_data ? maybe_unserialize($perfect_data) : array();

    // Get Recommended Plan
    $pricing_data = get_post_meta($current_post_id, '_provider_pricing', true);
    $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
    $recommended_plan = null;
    foreach ($pricing_plans as $plan) {
        if (isset($plan['is_recommended']) && $plan['is_recommended']) {
            $recommended_plan = $plan;
            break;
        }
    }
?>

    <style>
        .box-pricing-header-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
        }

        .right-section {
            position: relative;
        }

        .thumbnail-stats {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 20px;
            border-radius: 12px;
        }

        .thumbnail-stats .stat-item {
            text-align: center;
            background: #f4f4f4;
            border-radius: 10px;
        }

        .thumbnail-stats .stat-value {
            display: block;
            font-size: 15px;
            font-weight: 600;
            color: #0084ff;
        }

        .thumbnail-stats .stat-label {
            display: block;
            font-size: 14px;
            color: #000000;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .perfect-for-banner {
            margin-top: 20px;
        }

        .perfect-for-banner div {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 510;
        }

        .perfect-for-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .perfect-tag {
            padding: 8px 16px;
            background: #f0f6fc;
            color: #2271b1;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid #d0e7ff;
        }

        .recommended-plan-box {
            padding: 10px;
            background: linear-gradient(135deg, #FA812F 0%, rgba(250, 177, 47, 1) 50%, rgba(254, 243, 226, 1) 100%);
            border-radius: 12px;
            color: white;
            position: relative;
        }

        .recommended-plan-box::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            animation: pulse-glow-gradient 2s ease-out infinite;
        }

        @keyframes pulse-glow-gradient {
            0% {
                box-shadow: 0 0 0 0 rgba(250, 129, 47, 1);
            }

            70% {
                box-shadow: 0 0 20px 5px rgba(250, 177, 47, 1);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(254, 243, 226, 1);
            }
        }

        .recommended-plan-box .plan-price {
            font-size: 20px;
            font-weight: 700;
        }

        .recommended-plan-box .plan-price .currency {
            font-size: 20px;
            font-weight: 500;
        }

        .action-buttons {
            margin: 25px 0;
            display: grid;
            grid-template-columns: 190px 1fr;
            align-items: center;
            column-gap: 20px;
        }

        .action-buttons .btn {
            flex: 1;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
        }

        .action-buttons .btn-primary {
            background: #2271b1;
            color: white;
        }

        .action-buttons .btn-primary:hover {
            background: #135e96;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.3);
        }

        .action-buttons .btn-secondary {
            background: white;
            color: #2271b1;
            box-shadow: 0 3px 5px #66666617;
        }

        .action-buttons .btn-secondary:hover {
            background: #f0f6fc;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .thumbnail-stats {
                grid-template-columns: 1fr;
                gap: 10px;
                padding: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .recommended-plan-box .plan-price {
                font-size: 28px;
            }
        }

        .badges {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .badge-category {
            padding: 5px 15px;
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }
    </style>

    <!-- Banner Content -->
    <div class="banner-content">
        <div class="wrapper">
            <!-- Breadcrumb -->
            <?php
            // Breadcrumb thủ công — không dùng Rank Math filter để tránh bị override
            if (is_singular('post')) {
                $post_title = get_the_title();

                if (has_category('provider-review') || has_category('providers')) {
                    // Provider post: Home / Providers / [Post title]
                    $mid_label = 'Providers';
                    $providers_cat_obj = get_category_by_slug('providers');
                    $mid_url = $providers_cat_obj ? get_category_link($providers_cat_obj->term_id) : home_url('/category/providers/');
                } elseif (is_proxies_post(get_the_ID())) {
                    // Proxies post: Home / [Sub-cate] / [Tên bài]
                    $cats = get_the_category(get_the_ID());
                    $proxies_cat = get_category_by_slug('proxies');
                    $mid_label = 'Proxies';
                    $mid_url   = home_url('/proxies/');
                    if (!empty($cats) && $proxies_cat) {
                        foreach ($cats as $c) {
                            if ($c->parent == $proxies_cat->term_id) {
                                $mid_label = $c->name;
                                $mid_url   = home_url('/' . $c->slug . '/');
                                break;
                            }
                        }
                    }
                } else {
                    // Blog post: Home / [Cate] / [Tên bài]
                    $cats = get_the_category(get_the_ID());
                    $mid_label = 'Blog';
                    $mid_url   = home_url('/blog/');
                    if (!empty($cats)) {
                        $mid_label = $cats[0]->name;
                        $mid_url   = home_url('/' . $cats[0]->slug . '/');
                    }
                }

                echo '<div class="rank-math-breadcrumb"><p>';
                echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';
                echo '<span class="separator"> / </span>';
                echo '<a href="' . esc_url($mid_url) . '">' . esc_html($mid_label) . '</a>';
                echo '<span class="separator"> / </span>';
                echo '<span>' . esc_html($post_title) . '</span>';
                echo '</p></div>';
            }
            ?>

            <div class="card-wrapper">
                <div class="left-section">
                    <div class="badges">
                        <?php
                        // Badge from tags (replaces sub-categories Budget/Mid-Range/Premium)
                        $tag_colors = array(
                            'premium'   => '#FFC50F',
                            'budget'    => '#B6771D',
                            'mid-range' => '#B6CEB4',
                        );
                        $post_tags = wp_get_post_tags($current_post_id);

                        if (!empty($post_tags)) {
                            foreach ($post_tags as $tag) {
                                $bg_color = isset($tag_colors[$tag->slug]) ? $tag_colors[$tag->slug] : '#cccccc';
                        ?>
                                <div class="badge badge-category" style="background-color: <?php echo esc_attr($bg_color); ?>;">
                                    <span><?php echo esc_html($tag->name); ?></span>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>

                    <div class="product-header">
                        <?php if (!empty($logo)): ?>
                            <div class="logo-container">
                                <img src="<?php echo esc_url($logo); ?>" alt="<?php the_title(); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="product-info">
                            <h1><?php the_title(); ?></h1>
                            <?php if (!empty($summary)): ?>
                                <p><?php echo esc_html($summary); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="rating-section">
                        <div class="stars">
                            <?php
                            $fullStars = floor($rating);
                            $emptyStars = 5 - $fullStars;
                            echo str_repeat('<span class="star">★</span>', $fullStars);
                            echo str_repeat('<span class="star empty">★</span>', $emptyStars);
                            ?>
                        </div>
                        <span class="rating-number"><?php echo number_format($rating, 1); ?></span>
                        <span class="review-count">Based on <?php echo number_format(intval($review_count)); ?> reviews</span>
                    </div>

                    <?php if (!empty($perfect_items)): ?>
                        <div class="perfect-for-banner">
                            <div>Perfect For:</div>
                            <div class="perfect-for-tags">
                                <?php foreach ($perfect_items as $item): ?>
                                    <span class="perfect-tag">
                                        <?php if (!empty($item['icon'])): ?>
                                            <i class="<?php echo esc_attr($item['icon']); ?>"></i>
                                        <?php endif; ?>
                                        <?php echo esc_html($item['title']); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="action-buttons">
                        <?php if ($recommended_plan): ?>
                            <div class="recommended-plan-box">
                                <div class="box-pricing-header-banner">
                                    <div class="plan-price">
                                        <?php
                                        $price_value = $recommended_plan['price'];
                                        if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $price_value, $matches)) {
                                            $number = trim($matches[1]);
                                            $unit = trim($matches[2]);
                                            echo '<span class="currency">' . esc_html($number) . '$</span> / ' . esc_html($unit);
                                        } else {
                                            echo '<span class="currency">' . esc_html($price_value) . '$</span>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($trial_url); ?>" class="btn btn-secondary" target="_blank" rel="<?php echo esc_attr($rel_attribute); ?>">
                            Start Free Trial
                        </a>
                    </div>

                    <a href="<?php echo esc_url($visit_url); ?>" class="btn btn-primary-provider" target="_blank" rel="<?php echo esc_attr($rel_attribute); ?>">
                        Visit <?php the_title(); ?>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <?php if (!empty($thumbnail)): ?>
                    <div class="right-section">
                        <div class="right-section-image">
                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title(); ?>">
                        </div>

                        <?php if (!empty($stats) && count(array_filter($stats)) > 0): ?>
                            <div class="thumbnail-stats">
                                <?php foreach ($stats as $stat):
                                    if (empty($stat)) continue;
                                    preg_match('/^([^\s]+)\s+(.+)$/', $stat, $matches);
                                    $value = isset($matches[1]) ? $matches[1] : $stat;
                                    $label = isset($matches[2]) ? $matches[2] : '';
                                ?>
                                    <div class="stat-item">
                                        <?php if (!empty($label)): ?>
                                            <div class="stat-label"><?php echo esc_html($label); ?></div>
                                        <?php endif; ?>
                                        <div class="stat-value"><?php echo esc_html($value); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="review-summary">
        <div class="review-container">
            <aside class="review-sidebar">
                <div class="toc">
                    <div class="toc-title">
                        <i class="fa-solid fa-list" style="color: #188ffe"></i>Table of Contents
                    </div>
                    <ul id="sidebar-menu"></ul>
                </div>
            </aside>

            <div class="content-right">
                <section class="review-content">
                    <div class="content-post">
                        <?php the_content(); ?>
                    </div>
                </section>

                <?php
                $faq_data = get_post_meta($current_post_id, '_provider_faq', true);
                $faq_items = $faq_data ? maybe_unserialize($faq_data) : array();

                if (!empty($faq_items)): ?>
                    <section id="faq" class="oxyl-faq oxyl-card">
                        <h2><span class="icon"><i class="fa-regular fa-circle-question"></i></span>Frequently Asked Questions</h2>
                        <div class="oxyl-faq-list">
                            <?php foreach ($faq_items as $faq): ?>
                                <article class="oxyl-faq-item">
                                    <h3 class="oxyl-faq-question">
                                        <span><?php echo esc_html($faq['question']); ?></span>
                                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                                    </h3>
                                    <div class="oxyl-faq-answer-container">
                                        <div class="oxyl-faq-answer-content">
                                            <p class="oxyl-faq-answer"><?php echo esc_html($faq['answer']); ?></p>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Author Box (after FAQ) -->
                <?php
                $review_author_data = soaplite_get_author_data(get_the_author_meta('ID'));
                if ($review_author_data):
                    $rev_registered_ts = strtotime($review_author_data['registered']);
                    $rev_joined        = ($rev_registered_ts > 0 && $rev_registered_ts < 2147483647) ? date('M Y', $rev_registered_ts) : 'Recently';
                ?>
                <div class="author-box">
                    <div class="author-box-content">
                        <div class="author-avatar-single">
                            <a href="<?php echo esc_url($review_author_data['url']); ?>">
                                <img src="<?php echo esc_url($review_author_data['avatar']); ?>"
                                    alt="<?php echo esc_attr($review_author_data['name']); ?>">
                            </a>
                        </div>
                        <div class="author-info">
                            <a href="<?php echo esc_url($review_author_data['url']); ?>" class="author-name">
                                <?php echo esc_html($review_author_data['name']); ?>
                            </a>
                            <?php if (!empty($review_author_data['position'])): ?>
                                <div class="author-role"><?php echo esc_html($review_author_data['position']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($review_author_data['bio'])): ?>
                                <p class="author-bio"><?php echo esc_html($review_author_data['bio']); ?></p>
                            <?php endif; ?>
                            <!-- <div class="author-meta">
                                <span class="meta-item">
                                    <i class="fa-solid fa-newspaper"></i>
                                    <?php echo number_format($review_author_data['posts_count']); ?> Articles
                                </span>
                                <span class="meta-item">
                                    <i class="fa-solid fa-calendar"></i>
                                    Joined <?php echo esc_html($rev_joined); ?>
                                </span>
                            </div> -->
                            <a href="<?php echo esc_url($review_author_data['url']); ?>" class="author-learn-more">
                                Learn more about <?php echo esc_html($review_author_data['name']); ?> →
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <section class="oxyl-cta oxyl-card">
                    <h2 class="oxyl-cta-title">Ready to get started with <?php the_title(); ?>?</h2>
                    <p class="oxyl-cta-subtitle">Join thousands of satisfied customers and experience the best proxy service in the industry</p>
                    <div class="oxyl-cta-buttons">
                        <a href="<?php echo esc_url($trial_url); ?>" class="oxyl-btn oxyl-btn-primary" target="_blank" rel="<?php echo esc_attr($rel_attribute); ?>">
                            <span>Start Free Trial</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <a href="<?php echo esc_url($visit_url); ?>" class="oxyl-btn oxyl-btn-secondary" target="_blank" rel="<?php echo esc_attr($rel_attribute); ?>">
                            <span>Visit Website</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        document.querySelectorAll('.review-sidebar a[href^="#"]').forEach((link) => {
            link.addEventListener("click", function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 100,
                        behavior: "smooth",
                    });
                }
            });
        });

        const sections = document.querySelectorAll("section[id]");
        const navLinks = document.querySelectorAll(".review-sidebar a");

        window.addEventListener("scroll", () => {
            let current = "";
            sections.forEach((section) => {
                const sectionTop = section.offsetTop - 120;
                const sectionHeight = section.offsetHeight;
                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    current = section.getAttribute("id");
                }
            });

            navLinks.forEach((link) => {
                link.classList.remove("active-reviews");
                if (link.getAttribute("href") === `#${current}`) {
                    link.classList.add("active-reviews");
                }
            });
        });

        document.querySelectorAll('.oxyl-faq-question').forEach((question) => {
            question.addEventListener('click', function() {
                const faqItem = this.closest('.oxyl-faq-item');
                faqItem.classList.toggle('active_faq');
            });
        });
    </script>

<?php

    // ============================================
    // CASE 2: PROXIES POST
    // ============================================
} elseif ($is_proxies) {

    // Use content-best-proxies.php template
    get_template_part('template-parts/content', 'best-proxies');

    // ============================================
    // CASE 3: NORMAL BLOG POST
    // ============================================
} else {

    // Use content-blog.php template
    get_template_part('template-parts/content', 'blog');
}

get_footer();
?>