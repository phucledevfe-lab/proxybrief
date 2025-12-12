<?php

/**
 * Single Post Template - New Layout
 */

get_header();

// Kiểm tra xem có phải Provider Review không
$is_provider_review = is_provider_review(get_the_ID());

// Nếu là Provider Review
if ($is_provider_review) {
    // Lấy dữ liệu banner
    $banner_data = get_post_meta(get_the_ID(), '_provider_banner', true);
    $banner_data = maybe_unserialize($banner_data);

    $logo = isset($banner_data['logo']) ? $banner_data['logo'] : '';
    $thumbnail = isset($banner_data['thumbnail']) ? $banner_data['thumbnail'] : '';
    $summary = isset($banner_data['summary']) ? $banner_data['summary'] : '';
    $rating = isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0;
    $review_count = isset($banner_data['review_count']) ? $banner_data['review_count'] : '1250';
    $stats = isset($banner_data['stats']) && is_array($banner_data['stats']) ? $banner_data['stats'] : array();
    $visit_url = isset($banner_data['visit_url']) ? $banner_data['visit_url'] : '#';
    $trial_url = isset($banner_data['trial_url']) ? $banner_data['trial_url'] : '#';

    // Lấy Perfect For items
    $perfect_data = get_post_meta(get_the_ID(), '_provider_perfect', true);
    $perfect_items = $perfect_data ? maybe_unserialize($perfect_data) : array();

    // Lấy Recommended Plan
    $pricing_data = get_post_meta(get_the_ID(), '_provider_pricing', true);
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

        /* Stats trong thumbnail */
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
            /* background: rgba(255, 255, 255, 0.95); */
            padding: 20px;
            border-radius: 12px;
            /* box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); */
        }

        .thumbnail-stats .stat-item {
            text-align: center;
            background: #ffffffb9;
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

        /* Perfect For Section (chỉ titles) */
        .perfect-for-banner {
            margin-top: 20px;
        }

        .perfect-for-banner h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 600;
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

        /* Recommended Plan Box */
        .recommended-plan-box {
            padding: 10px;
            background: linear-gradient(135deg, #FA812F 0%, rgba(250, 177, 47, 1) 50%, rgba(254, 243, 226, 1) 100%);
            border-radius: 12px;
            color: white;
            /* border: 2px solid #2271b1; */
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

        .recommended-plan-box .plan-badge {
            display: inline-block;
            padding: 4px 12px;
            background: rgb(255 255 255);
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            /* margin-bottom: 10px; */
            /* position: absolute; */
            /* top: -12px; */
            color: #000;
            border: 2px solid #2271b1;
        }

        .recommended-plan-box .plan-name {
            font-size: 20px;
            font-weight: 700;
        }

        .recommended-plan-box .plan-price {
            font-size: 20px;
            font-weight: 700;
        }

        .recommended-plan-box .plan-price .currency {
            font-size: 20px;
            font-weight: 500;
        }

        .recommended-plan-box .plan-unit {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .recommended-plan-box .plan-min {
            font-size: 16px;
            opacity: 0.85;
        }

        .recommended-plan-box .plan-features li {
            padding: 5px 0;
            font-size: 14px;
            opacity: 0.95;
        }

        .recommended-plan-box .plan-features li i {
            margin-right: 8px;
        }

        /* Buttons */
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
            if (function_exists("rank_math_the_breadcrumbs")) {
                // Custom breadcrumb cho Reviews page và single provider review
                add_filter('rank_math/frontend/breadcrumb/items', 'custom_reviews_breadcrumb', 10, 2);
                function custom_reviews_breadcrumb($crumbs, $class)
                {
                    $new_crumbs = array();

                    foreach ($crumbs as $key => $crumb) {
                        // Giữ Home breadcrumb
                        if ($key === 0) {
                            $new_crumbs[] = $crumb;
                            continue;
                        }

                        // Check nếu là "Provider Review" category
                        if (
                            isset($crumb[0]) &&
                            ($crumb[0] === 'Provider Review' ||
                                $crumb[0] === 'provider-review' ||
                                (isset($crumb[1]) && strpos($crumb[1], '/reviews/') !== false))
                        ) {
                            // Thay thế bằng "Reviews"
                            $new_crumbs[] = array(
                                'Reviews',
                                home_url('/reviews/'),
                                false
                            );
                        } else {
                            // Giữ nguyên các breadcrumb khác
                            $new_crumbs[] = $crumb;
                        }
                    }

                    return $new_crumbs;
                }

                rank_math_the_breadcrumbs();

                // Remove filter sau khi dùng xong
                remove_filter('rank_math/frontend/breadcrumb/items', 'custom_reviews_breadcrumb', 10);
            }
            ?>

            <div class="card-wrapper">
                <div class="left-section">
                    <div class="badges">
                        <?php
                        // Lấy categories của post hiện tại
                        $categories = get_the_terms(get_the_ID(), 'category');

                        // Lấy ID của category cha "Provider Review"
                        $parent_category = get_category_by_slug('provider-review');
                        $parent_id = $parent_category ? $parent_category->term_id : 0;

                        // Định nghĩa màu cho từng category
                        $category_colors = array(
                            'premium' => '#FFC50F',
                            'budget' => '#B6771D',
                            'mid-range' => '#B6CEB4'
                        );

                        if ($categories && !is_wp_error($categories)) {
                            foreach ($categories as $category) {
                                // Chỉ hiển thị category con của "Provider Review"
                                if ($category->parent == $parent_id) {
                                    $slug = $category->slug;
                                    $bg_color = isset($category_colors[$slug]) ? $category_colors[$slug] : '#cccccc';
                        ?>
                                    <div class="badge badge-category" style="background-color: <?php echo esc_attr($bg_color); ?>;">
                                        <span><?php echo esc_html($category->name); ?></span>
                                    </div>
                        <?php
                                }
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

                    <!-- Perfect For Section (Titles Only) -->
                    <?php if (!empty($perfect_items)): ?>
                        <div class="perfect-for-banner">
                            <h3>Perfect For:</h3>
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

                    <!-- Buttons with URLs -->
                    <div class="action-buttons">
                        <!-- Recommended Plan Box -->
                        <?php if ($recommended_plan): ?>
                            <div class="recommended-plan-box">
                                <div class="box-pricing-header-banner">
                                    <div class="plan-price">
                                        <?php
                                        $price_value = $recommended_plan['price'];

                                        // Tách số và đơn vị (60.34 / GB hoặc 60 / IP)
                                        if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $price_value, $matches)) {
                                            $number = trim($matches[1]); // Số tiền
                                            $unit = trim($matches[2]); // Đơn vị
                                            echo '<span class="currency">' . esc_html($number) . '$</span> / ' . esc_html($unit);
                                        } else {
                                            // Nếu không có format x / y, hiển thị bình thường
                                            echo '<span class="currency">' . esc_html($price_value) . '$</span>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($trial_url); ?>" class="btn btn-secondary" target="_blank" rel="nofollow noopener">
                            Start Free Trial
                        </a>
                    </div>


                    <a href="<?php echo esc_url($visit_url); ?>" class="btn btn-primary-provider" target="_blank" rel="nofollow noopener">
                        Visit <?php the_title(); ?>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <?php if (!empty($thumbnail)): ?>
                    <div class="right-section">
                        <div class="right-section-image">
                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title(); ?>">
                        </div>

                        <!-- Stats inside thumbnail -->
                        <?php if (!empty($stats) && count(array_filter($stats)) > 0): ?>
                            <div class="thumbnail-stats">
                                <?php foreach ($stats as $stat):
                                    if (empty($stat)) continue;

                                    // Parse stat (format: "195+ Countries")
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

    <!-- Main Content (giữ nguyên phần còn lại) -->
    <main class="review-summary">
        <div class="review-container">
            <!-- Sidebar -->
            <aside class="review-sidebar">
                <ul id="sidebar-menu">
                    <!-- Menu items sẽ được generate tự động từ JavaScript -->
                </ul>
            </aside>

            <style>
                /* Ẩn scrollbar của sidebar */
                .review-sidebar {
                    overflow-y: auto;
                    scrollbar-width: none;
                    -ms-overflow-style: none;
                }

                .review-sidebar::-webkit-scrollbar {
                    display: none;
                }

                #sidebar-menu {
                    list-style: none;
                    padding-left: 0;
                }

                /* Style cho H2 - Main headings */
                #sidebar-menu li:not(.sidebar-sub) a {
                    display: block;
                    padding: 10px 15px;
                    text-decoration: none;
                    font-weight: 600;
                    font-size: 15px;
                    border-radius: 6px;
                    transition: all 0.2s;
                }

                /* Style cho H3 - Sub headings (thụt vào) */
                #sidebar-menu li.sidebar-sub {
                    padding-left: 10px;
                    /* Thụt vào 20px */
                }

                #sidebar-menu li.sidebar-sub a {
                    display: block;
                    padding: 8px 15px;
                    color: #666;
                    text-decoration: none;
                    font-weight: 400;
                    font-size: 14px;
                    /* Chữ nhỏ hơn H2 */
                    border-radius: 6px;
                    transition: all 0.2s;
                }

                /* Icon cho H3 (optional) */
                #sidebar-menu li.sidebar-sub a::before {
                    content: "└ ";
                    color: #999;
                    margin-right: 5px;
                }

                /* Hover states */
                #sidebar-menu li:not(.sidebar-sub) a:hover,
                #sidebar-menu li.sidebar-sub a:hover {
                    background: #f0f6fc;
                    color: #2271b1;
                }

                /* Active state */
                #sidebar-menu a.active-reviews {
                    background: #2271b1;
                    color: white;
                }

                #sidebar-menu li.sidebar-sub a.active-reviews {
                    background: #449df0;
                    color: white;
                }

                /* Smooth scroll */
                html {
                    scroll-behavior: smooth;
                }

                /* Offset cho heading khi scroll */
                .review-content h2,
                .review-content h3 {
                    scroll-margin-top: 120px;
                    font-weight: 500;
                }

                p {
                    margin: 10px 0;
                    line-height: 25px;
                    font-size: 14px;
                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Lấy container chứa content
                    const contentArea = document.querySelector('.review-content');

                    // Lấy cả H2 và H3
                    const headings = contentArea.querySelectorAll('h2, h3');

                    // Lấy sidebar menu
                    const sidebarMenu = document.getElementById('sidebar-menu');

                    // Clear menu hiện tại
                    sidebarMenu.innerHTML = '';

                    // Generate menu items từ headings
                    headings.forEach((heading, index) => {
                        const level = heading.tagName.toLowerCase();
                        const text = heading.textContent.trim();

                        // Tạo ID cho heading nếu chưa có
                        if (!heading.id) {
                            heading.id = text.toLowerCase().replace(/[^a-z0-9]+/g, '-');
                        }

                        // Tạo menu item
                        const li = document.createElement('li');
                        const a = document.createElement('a');
                        a.href = '#' + heading.id;
                        a.textContent = text;

                        // ✅ Add class 'sidebar-sub' cho H3
                        if (level === 'h3') {
                            li.className = 'sidebar-sub';
                        }

                        // Thêm class active cho item đầu tiên (chỉ H2)
                        if (index === 0 && level === 'h2') {
                            a.classList.add('active-reviews');
                        }

                        li.appendChild(a);
                        sidebarMenu.appendChild(li);
                    });

                    // Thêm FAQ ở cuối
                    const faqLi = document.createElement('li');
                    const faqA = document.createElement('a');
                    faqA.href = '#faq';
                    faqA.textContent = 'FAQ';
                    faqLi.appendChild(faqA);
                    sidebarMenu.appendChild(faqLi);

                    // Xử lý click để smooth scroll
                    const menuLinks = sidebarMenu.querySelectorAll('a');
                    menuLinks.forEach(link => {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();

                            const targetId = this.getAttribute('href').substring(1);
                            const targetElement = document.getElementById(targetId);

                            if (targetElement) {
                                const headerOffset = 80;
                                const elementPosition = targetElement.getBoundingClientRect().top;
                                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                                window.scrollTo({
                                    top: offsetPosition,
                                    behavior: 'smooth'
                                });

                                // Update active class
                                menuLinks.forEach(l => l.classList.remove('active-reviews'));
                                this.classList.add('active-reviews');
                            }
                        });
                    });

                    // Xử lý scroll để active menu item tương ứng
                    window.addEventListener('scroll', function() {
                        let current = '';

                        headings.forEach(heading => {
                            const sectionTop = heading.offsetTop - 150;
                            if (window.pageYOffset >= sectionTop) {
                                current = heading.id;
                            }
                        });

                        const faqSection = document.getElementById('faq');
                        if (faqSection && window.pageYOffset >= faqSection.offsetTop - 150) {
                            current = 'faq';
                        }

                        menuLinks.forEach(link => {
                            link.classList.remove('active-reviews');
                            if (link.getAttribute('href') === '#' + current) {
                                link.classList.add('active-reviews');
                            }
                        });
                    });
                });
            </script>

            <!-- Content -->
            <div class="content-right">
                <!-- Overview Section -->
                <section class="review-content">
                    <div class="content-post">
                        <?php the_content(); ?>
                    </div>
                </section>

                <!-- FAQ Section -->
                <?php
                $faq_data = get_post_meta(get_the_ID(), '_provider_faq', true);
                $faq_items = $faq_data ? maybe_unserialize($faq_data) : array();

                if (!empty($faq_items)): ?>
                    <section id="faq" class="oxyl-faq oxyl-card">
                        <h2><span class="icon"><i class="fa-regular fa-circle-question"></i></span>Frequently Asked Questions</h2>

                        <div class="oxyl-faq-list">
                            <?php foreach ($faq_items as $faq): ?>
                                <article class="oxyl-faq-item">
                                    <h3 class="oxyl-faq-question">
                                        <span><?php echo esc_html($faq['question']); ?></span>
                                        <span class="toggle-icon">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </span>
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

                <!-- CTA Section -->
                <section class="oxyl-cta oxyl-card">
                    <h2 class="oxyl-cta-title">Ready to get started with <?php the_title(); ?>?</h2>
                    <p class="oxyl-cta-subtitle">Join thousands of satisfied customers and experience the best proxy service in the industry</p>

                    <div class="oxyl-cta-buttons">
                        <a href="<?php echo esc_url($trial_url); ?>" class="oxyl-btn oxyl-btn-primary" target="_blank" rel="nofollow">
                            <span>Start Free Trial</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <a href="<?php echo esc_url($visit_url); ?>" class="oxyl-btn oxyl-btn-secondary" target="_blank" rel="nofollow">
                            <span>Visit Website</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Related Provider Reviews Section -->
    <section class="related-reviews-section">
        <div class="wrapper">
            <div class="related-reviews-header">
                <h2>Related Provider Reviews</h2>
                <p>Explore similar proxy providers that might interest you</p>
            </div>

            <?php
            // Lấy categories của post hiện tại
            $current_post_id = get_the_ID();
            $current_categories = wp_get_post_categories($current_post_id);

            // Lấy ID của category "Provider Review"
            $provider_review_cat = get_category_by_slug('provider-review');
            $provider_cat_id = $provider_review_cat ? $provider_review_cat->term_id : 0;

            // Lọc để chỉ lấy category con của Provider Review (Budget, Premium, Mid-range)
            $related_cat_ids = array();
            foreach ($current_categories as $cat_id) {
                $cat = get_category($cat_id);
                if ($cat && $cat->parent == $provider_cat_id) {
                    $related_cat_ids[] = $cat_id;
                }
            }

            // Query để lấy các bài review liên quan
            $related_args = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post__not_in' => array($current_post_id), // Loại trừ bài hiện tại
                'category__in' => array($provider_cat_id), // Phải có category Provider Review
                'orderby' => 'rand', // Random để đa dạng
            );

            // Nếu có category con, ưu tiên lấy cùng category
            if (!empty($related_cat_ids)) {
                $related_args['category__and'] = array_merge(array($provider_cat_id), array($related_cat_ids[0]));
                unset($related_args['category__in']);
            }

            $related_query = new WP_Query($related_args);

            if ($related_query->have_posts()): ?>
                <div class="related-providers-grid">
                    <?php while ($related_query->have_posts()): $related_query->the_post(); ?>
                        <?php
                        // Get provider meta data
                        $banner_data = get_post_meta(get_the_ID(), '_provider_banner', true);
                        $banner_data = maybe_unserialize($banner_data);

                        $logo = isset($banner_data['logo']) ? $banner_data['logo'] : 'https://via.placeholder.com/48x48';
                        $rating = isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0;
                        $review_count = isset($banner_data['review_count']) ? $banner_data['review_count'] : '0';
                        $stats = isset($banner_data['stats']) && is_array($banner_data['stats']) ? $banner_data['stats'] : array();

                        // Lấy Pricing Plans để tìm recommended plan
                        $pricing_data = get_post_meta(get_the_ID(), '_provider_pricing', true);
                        $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
                        $recommended_price = 'Contact for pricing';

                        foreach ($pricing_plans as $plan) {
                            if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                                $recommended_price = '$' . $plan['price'];
                                break;
                            }
                        }

                        // Lấy Perfect For items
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

                        // Category badge với mapping màu
                        $category_colors = array(
                            'premium' => '#FFC50F',
                            'budget' => '#B6771D',
                            'mid-range' => '#B6CEB4'
                        );

                        $badge_color = '#B6771D';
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

                            <?php if (!empty($perfect_items) && count($perfect_items) >= 2):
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

                            <?php if (!empty($stats) && count(array_filter($stats)) > 0): ?>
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
                                <div class="features">
                                    <?php for ($i = 0; $i < 3 && $i < count($perfect_items); $i++): ?>
                                        <span class="feature-tag"><?php echo esc_html($perfect_items[$i]['title']); ?></span>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>

                            <div class="card-footer">
                                <div class="pricing">
                                    <div class="starting-label">Starting at</div>
                                    <div class="price"><?php echo esc_html($recommended_price); ?></div>
                                </div>
                                <p>
                                    <button class="view-details-btn">
                                        View Details
                                        <span>→</span>
                                    </button>
                                </p>
                            </div>
                        </a>

                    <?php endwhile; ?>
                </div>

                <div class="view-all-reviews">
                    <a href="<?php echo home_url('/reviews'); ?>" class="btn-view-all">
                        View All Provider Reviews
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            <?php else: ?>
                <p style="text-align: center; color: #666;">No related provider reviews found.</p>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </div>
    </section>

    <style>
        /* Related Reviews Section - Fixed */
        .related-reviews-section {
            padding: 60px 0;
            width: 100%;
            overflow: hidden;
            /* Ngăn tràn */
        }

        .related-reviews-section .wrapper {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .related-reviews-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .related-reviews-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .related-reviews-header p {
            font-size: 16px;
            color: #666;
        }

        .related-providers-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
            width: 100%;
        }

        /* Provider Card - Đảm bảo không tràn */
        .provider-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            min-width: 0;
            /* Quan trọng: cho phép card co lại */
            overflow: hidden;
            /* Ngăn nội dung tràn */
        }

        .provider-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        /* Responsive breakpoints */
        @media (max-width: 1200px) {
            .related-providers-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .related-reviews-section {
                padding: 40px 0;
            }

            .related-reviews-section .wrapper {
                padding: 0 16px;
            }

            .related-providers-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .related-reviews-header h2 {
                font-size: 24px;
            }

            .related-reviews-header p {
                font-size: 14px;
            }
        }

        /* View All Button */
        .view-all-reviews {
            text-align: center;
            margin-top: 30px;
        }

        .btn-view-all {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            background: #2271b1;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-view-all:hover {
            background: #135e96;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.3);
        }

        /* Card internal elements - Ngăn tràn */
        .card-header,
        .rating-section,
        .stats-grid,
        .features,
        .card-footer {
            width: 100%;
            box-sizing: border-box;
        }

        .provider-name {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .feature-tag {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
    </style>

    <script>
        // Smooth scrolling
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

        // Scroll spy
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

        // FAQ Accordion
        document.querySelectorAll('.oxyl-faq-question').forEach((question) => {
            question.addEventListener('click', function() {
                const faqItem = this.closest('.oxyl-faq-item');
                faqItem.classList.toggle('active_faq');
            });
        });
    </script>

<?php
} else {
    // Blog Post thông thường
    get_template_part('template-parts/content', 'blog');
}

get_footer();
?>