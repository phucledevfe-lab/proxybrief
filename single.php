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
        }

        .thumbnail-stats .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #000;
            margin-bottom: 5px;
        }

        .thumbnail-stats .stat-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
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

        .recommended-plan-box .plan-features {
            list-style: none;
            padding: 0;
            margin: 15px 0 0 0;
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
            grid-template-columns: 200px 1fr;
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
            <nav class="breadcrumb">
                <a href="<?php echo home_url('/'); ?>" style="color: black; text-decoration: none;">ProxyFlow</a> /
                <a href="<?php echo home_url('/reviews'); ?>" style="color: black; text-decoration: none;">Reviews</a> /
                <span style="color: black;"><?php the_title(); ?></span>
            </nav>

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
                                    <!-- <div class="plan-badge">Professional</div> -->
                                    <div class="plan-price">
                                        <span class="currency"></span><?php echo esc_html($recommended_plan['price']); ?>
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
                                        <div class="stat-value"><?php echo esc_html($value); ?></div>
                                        <?php if (!empty($label)): ?>
                                            <div class="stat-label"><?php echo esc_html($label); ?></div>
                                        <?php endif; ?>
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
                <h4>On this page</h4>
                <ul>
                    <li><a href="#overview" class="active-reviews"><i class="fa-regular fa-file"></i> Overview</a></li>
                    <li><a href="#pricing"><i class="fa-solid fa-dollar-sign"></i> Pricing</a></li>
                    <li><a href="#perfect-for"><i class="fa-solid fa-star"></i> Perfect For</a></li>
                    <li><a href="#faq"><i class="fa-regular fa-circle-question"></i> FAQ</a></li>
                </ul>
            </aside>

            <!-- Content -->
            <div class="content-right">
                <!-- Overview Section -->
                <section id="overview" class="review-content">
                    <h2><span class="icon"><i class="fa-regular fa-file"></i></span>Overview</h2>
                    <div class="content-post">
                        <?php the_content(); ?>
                    </div>
                </section>

                <!-- Pricing Section -->
                <?php if (!empty($pricing_plans)): ?>
                    <section id="pricing" class="oxyl-pricing oxyl-card">
                        <h2><span class="icon"><i class="fa-solid fa-dollar-sign"></i></span>Pricing Plans</h2>
                        <p class="oxyl-pricing-desc">Choose the plan that fits your needs. All plans include core features with varying bandwidth limits.</p>

                        <div class="oxyl-pricing-grid">
                            <?php foreach ($pricing_plans as $index => $plan):
                                $plan_class = 'oxyl-plan';
                                if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                                    $plan_class .= ' oxyl-plan-professional';
                                } elseif ($index === 0) {
                                    $plan_class .= ' oxyl-plan-starter';
                                } else {
                                    $plan_class .= ' oxyl-plan-enterprise';
                                }
                            ?>
                                <article class="<?php echo $plan_class; ?>">
                                    <?php if (isset($plan['is_recommended']) && $plan['is_recommended']): ?>
                                        <div class="oxyl-plan-badge">Recommended</div>
                                    <?php endif; ?>

                                    <h4 class="oxyl-plan-name"><?php echo esc_html($plan['title']); ?></h4>
                                    <div class="oxyl-plan-price">
                                        <span class="oxyl-price-amount">$<?php echo esc_html($plan['price']); ?></span>
                                        <span class="oxyl-price-unit">/ per GB</span>
                                    </div>
                                    <p class="oxyl-plan-min">Min: <?php echo esc_html($plan['min']); ?></p>

                                    <ul class="oxyl-plan-feat">
                                        <?php foreach ($plan['features'] as $feature): ?>
                                            <li><i class="fa-regular fa-circle-check"></i> <?php echo esc_html($feature); ?></li>
                                        <?php endforeach; ?>
                                    </ul>

                                    <a class="oxyl-btn <?php echo (isset($plan['is_recommended']) && $plan['is_recommended']) ? 'oxyl-btn-primary' : 'oxyl-btn-outline'; ?>" href="<?php echo esc_url($visit_url); ?>" target="_blank" rel="nofollow">
                                        Get Started
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Perfect For Section (Full Details) -->
                <?php if (!empty($perfect_items)): ?>
                    <section id="perfect-for" class="oxyl-perfect oxyl-card">
                        <h2><span class="icon"></span>Perfect For</h2>

                        <div class="oxyl-perfect-grid">
                            <?php foreach ($perfect_items as $item): ?>
                                <article class="oxyl-use-case">
                                    <div class="oxyl-use-case-icon">
                                        <i class="<?php echo esc_attr($item['icon']); ?>"></i>
                                    </div>
                                    <h3 class="oxyl-use-case-title"><?php echo esc_html($item['title']); ?></h3>
                                    <p class="oxyl-use-case-desc"><?php echo esc_html($item['summary']); ?></p>
                                    <p class="oxyl-use-case-detail"><?php echo esc_html($item['desc']); ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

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