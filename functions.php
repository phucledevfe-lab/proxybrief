<?php

/**
 * ProxyFlow Theme Functions
 * Using Categories to separate Blog and Provider Reviews
 */

// ===================== BASIC SETUP =====================
add_filter('show_admin_bar', '__return_false');
add_theme_support('post-thumbnails');

// ===================== ENQUEUE ASSETS =====================
function proxyflow_theme_enqueue_assets()
{
    // CSS
    wp_enqueue_style('main-style', get_stylesheet_directory_uri() . '/style.css', array(), filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_style('font-icon', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', array(), '1.0', 'all');
    wp_enqueue_style('font-text', '//fonts.googleapis.com', array(), '1.0', 'all');

    $css_files = ['blog', 'post', 'review', 'home', 'provider', 'about', '404', 'search'];
    foreach ($css_files as $file) {
        wp_enqueue_style("proxyflow-{$file}", get_template_directory_uri() . "/css/{$file}.css", array(), filemtime(get_stylesheet_directory() . "/css/{$file}.css"));
    }

    // JS
    $js_files = ['blog', 'home', 'reviews', 'search', 'header'];
    foreach ($js_files as $file) {
        $deps = ($file === 'search') ? array() : array('jquery');
        wp_enqueue_script("proxyflow-{$file}", get_template_directory_uri() . "/js/{$file}.js", $deps, filemtime(get_template_directory() . "/js/{$file}.js"), true);
    }

    // LOCALIZE SEARCH SCRIPT
    wp_localize_script('proxyflow-search', 'proxyflowSearch', array(
        'apiUrl' => rest_url('proxyflow/v1/search'),
        'nonce' => wp_create_nonce('wp_rest')
    ));
}
add_action('wp_enqueue_scripts', 'proxyflow_theme_enqueue_assets');

// ===================== TỰ ĐỘNG TẠO 2 CATEGORIES =====================
// function setup_default_categories()
// {
//     // Tạo category "Provider Review" nếu chưa có
//     if (!term_exists('Provider Review', 'category')) {
//         wp_insert_term('Provider Review', 'category', array(
//             'description' => 'Proxy provider reviews with pricing, features, and FAQ',
//             'slug' => 'provider-review'
//         ));
//     }
// }
// add_action('after_setup_theme', 'setup_default_categories');

// ===================== HELPER FUNCTIONS =====================
/**
 * Kiểm tra xem post có phải Provider Review không
 */
function is_provider_review($post_id = null)
{
    if (!$post_id) {
        global $post;
        if (!$post) return false;
        $post_id = $post->ID;
    }

    return has_category('provider-review', $post_id);
}

/**
 * Kiểm tra có nên hiển thị Provider meta boxes không
 */
function should_show_provider_meta_boxes()
{
    global $post;
    if (!$post || $post->post_status === 'auto-draft') {
        return false;
    }

    return is_provider_review($post->ID);
}

// ===================== CATEGORY INDICATOR META BOX =====================
function category_indicator_metabox()
{
    add_meta_box(
        'category_indicator',
        '📂 Post Type Indicator',
        'category_indicator_callback',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'category_indicator_metabox');

function category_indicator_callback($post)
{
    $is_provider = is_provider_review($post->ID);
    $is_new_post = ($post->post_status === 'auto-draft');
?>
    <style>
        .category-indicator-box {
            padding: 15px;
            border-radius: 8px;
            margin: 0;
        }

        .category-indicator-box.provider-mode {
            background: #d4edda;
            border: 2px solid #28a745;
        }

        .category-indicator-box.blog-mode {
            background: #fff3cd;
            border: 2px solid #ffc107;
        }

        .category-indicator-box.new-post {
            background: #e7f3ff;
            border: 2px solid #0073aa;
        }

        .indicator-title {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .indicator-icon {
            font-size: 20px;
        }

        .indicator-desc {
            font-size: 13px;
            margin: 5px 0;
            line-height: 1.5;
        }

        .indicator-steps {
            margin-top: 10px;
            padding-left: 20px;
            font-size: 12px;
        }

        .indicator-steps li {
            margin-bottom: 5px;
        }
    </style>

    <?php if ($is_new_post): ?>
        <!-- New Post -->
        <div class="category-indicator-box new-post">
            <div class="indicator-title">
                <span class="indicator-icon">ℹ️</span>
                <span>New Post</span>
            </div>
            <div class="indicator-desc">
                <strong>Select the category to set post type:</strong>
            </div>
            <ul class="indicator-steps">
                <li>✏️ For <strong>Blog Post</strong>: Select any category EXCEPT "Provider Review"</li>
                <li>⭐ For <strong>Provider Review</strong>: Check "Provider Review" category below</li>
                <li>💾 Click "Save Draft" to enable meta boxes</li>
            </ul>
        </div>

    <?php elseif ($is_provider): ?>
        <!-- Provider Review Mode -->
        <div class="category-indicator-box provider-mode">
            <div class="indicator-title">
                <span class="indicator-icon">⭐</span>
                <span>Provider Review Mode</span>
            </div>
            <div class="indicator-desc">
                ✅ Provider meta boxes are visible below:
                <ul class="indicator-steps">
                    <li>🎯 Provider Banner</li>
                    <li>💰 Pricing Plans</li>
                    <li>⭐ Perfect For</li>
                    <li>❓ FAQ</li>
                </ul>
            </div>
            <div class="indicator-desc" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #28a745;">
                <strong>💡 To switch to Blog Post:</strong><br>
                Uncheck "Provider Review" category, save, and reload.
            </div>
        </div>

    <?php else: ?>
        <!-- Blog Post Mode -->
        <div class="category-indicator-box blog-mode">
            <div class="indicator-title">
                <span class="indicator-icon">📝</span>
                <span>Blog Post Mode</span>
            </div>
            <div class="indicator-desc">
                This is a standard blog post.<br>
                Provider meta boxes are hidden.
            </div>
            <div class="indicator-desc" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ffc107;">
                <strong>💡 To switch to Provider Review:</strong><br>
                Check "Provider Review" category below, save, and reload.
            </div>
        </div>
    <?php endif; ?>

    <script>
        jQuery(document).ready(function($) {
            // Lắng nghe thay đổi category
            $('#categorychecklist input[type="checkbox"]').on('change', function() {
                var providerCheckbox = $('#categorychecklist input[value="<?php echo get_cat_ID('Provider Review'); ?>"]');
                var isProviderChecked = providerCheckbox.is(':checked');
                var wasProvider = <?php echo $is_provider ? 'true' : 'false'; ?>;

                // Nếu có thay đổi từ blog sang provider hoặc ngược lại
                if (isProviderChecked !== wasProvider) {
                    var message = isProviderChecked ?
                        '⭐ Switch to Provider Review mode?\n\nProvider meta boxes will appear after saving.' :
                        '📝 Switch to Blog Post mode?\n\nProvider meta boxes will be hidden after saving.';

                    if (confirm(message)) {
                        // Hiển thị loading
                        $('.category-indicator-box').html('<p style="text-align:center;">💾 Saving and reloading...</p>');

                        // Auto save và reload
                        $('#save-post').trigger('click');

                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        // Revert checkbox
                        $(this).prop('checked', !$(this).is(':checked'));
                    }
                }
            });
        });
    </script>
<?php
}

// ===================== PROVIDER META BOXES =====================
require_once get_template_directory() . '/inc/provider-meta-boxes.php';

// ===================== SHORTCODE FOR PRICING WITH SLIDER =====================
function pricing_shortcode($atts)
{
    global $post;

    $pricing_data = get_post_meta($post->ID, '_provider_pricing', true);
    $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();

    if (empty($pricing_plans)) {
        return '';
    }

    $plan_count = count($pricing_plans);
    $use_slider = $plan_count > 3;

    ob_start();
?>
    <section id="pricing" class="oxyl-pricing oxyl-card" style="padding: 0; background: transparent; box-shadow: none;">
        <?php if ($use_slider): ?>
            <!-- Desktop Slider Controls -->
            <div class="slider-controls desktop-only">
                <button class="slider-btn prev-btn" aria-label="Previous">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button class="slider-btn next-btn" aria-label="Next">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="<?php echo $use_slider ? 'oxyl-pricing-slider' : 'oxyl-pricing-grid'; ?>">
            <div class="pricing-track">
                <?php foreach ($pricing_plans as $index => $plan):
                    $plan_class = 'oxyl-plan';
                    if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                        $plan_class .= ' oxyl-plan-professional';
                    } elseif ($index === 0) {
                        $plan_class .= ' oxyl-plan-starter';
                    } else {
                        $plan_class .= ' oxyl-plan-enterprise';
                    }

                    $get_started_url = isset($plan['get_started_url']) && !empty($plan['get_started_url'])
                        ? $plan['get_started_url']
                        : '#';
                ?>
                    <article class="<?php echo $plan_class; ?>">
                        <?php if (isset($plan['is_recommended']) && $plan['is_recommended']): ?>
                            <div class="oxyl-plan-badge">Recommended</div>
                        <?php endif; ?>

                        <h4 class="oxyl-plan-name"><?php echo esc_html($plan['title']); ?></h4>
                        <div class="oxyl-plan-price">
                            <span class="oxyl-price-amount">
                                <?php
                                $price_value = $plan['price'];

                                // Tách số và đơn vị (60.34 / GB hoặc 60 / IP)
                                if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $price_value, $matches)) {
                                    $number = trim($matches[1]); // Số tiền
                                    $unit = trim($matches[2]); // Đơn vị
                                    echo esc_html($number) . '$ / ' . esc_html($unit);
                                } else {
                                    // Nếu không có format x / y, thêm $ vào cuối
                                    echo esc_html($price_value) . '$';
                                }
                                ?>
                            </span>
                        </div>
                        <p class="oxyl-plan-min"><?php echo esc_html($plan['min']); ?></p>

                        <ul class="oxyl-plan-feat">
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li><i class="fa-regular fa-circle-check"></i> <?php echo esc_html($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a class="oxyl-btn <?php echo (isset($plan['is_recommended']) && $plan['is_recommended']) ? 'oxyl-btn-primary' : 'oxyl-btn-outline'; ?>"
                            href="<?php echo esc_url($get_started_url); ?>"
                            target="_blank"
                            rel="nofollow">
                            Get Started
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($use_slider): ?>
            <!-- Desktop Slider Dots -->
            <div class="slider-dots desktop-only">
                <?php
                $total_slides = ceil($plan_count / 3);
                for ($i = 0; $i < $total_slides; $i++):
                ?>
                    <button class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </section>

    <style>
        /* ============================================
           GRID MODE (≤3 plans) - Desktop 
           ============================================ */
        .oxyl-pricing-grid {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: stretch;
            min-height: 520px;
        }

        .oxyl-pricing-grid .pricing-track {
            display: flex;
            gap: 24px;
            justify-content: center;
            align-items: stretch;
            width: 100%;
            max-width: 1200px;
            /* Giới hạn độ rộng tối đa */
        }

        .oxyl-pricing-grid .oxyl-plan {
            flex: 1 1 0;
            min-width: 280px;
            max-width: 380px;
        }

        /* ============================================
           SLIDER MODE (>3 plans) - Desktop
           ============================================ */
        .oxyl-pricing {
            position: relative;
        }

        .oxyl-pricing-slider {
            width: 100%;
            position: relative;
            height: 520px;
            display: flex;
            align-items: center;
        }

        .oxyl-pricing-slider .pricing-track {
            display: flex;
            gap: 24px;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .oxyl-pricing-slider .oxyl-plan {
            flex: 0 0 calc(33.333% - 16px);
            min-width: 0;
        }

        /* Desktop Slider Controls */
        .slider-controls {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            pointer-events: none;
            z-index: 10;
            padding: 0 10px;
        }

        .slider-btn {
            pointer-events: all;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .slider-btn:hover {
            background: #2271b1;
            border-color: #2271b1;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.3);
        }

        .slider-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            pointer-events: none;
        }

        .slider-btn i {
            font-size: 18px;
        }

        /* Desktop Slider Dots */
        .slider-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #e0e0e0;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
        }

        .slider-dot:hover {
            background: #2271b1;
            transform: scale(1.2);
        }

        .slider-dot.active {
            background: #2271b1;
            width: 32px;
            border-radius: 6px;
        }

        /* ============================================
           MOBILE/TABLET: Luôn scroll ngang
           ============================================ */
        @media (max-width: 1024px) {
            .desktop-only {
                display: none !important;
            }

            /* Grid mode mobile */
            .oxyl-pricing-grid {
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                scroll-snap-type: x mandatory;
                scroll-behavior: smooth;
                padding: 0 20px;
                height: 670px;
                display: flex;
                align-items: center;
                justify-content: flex-start;
            }

            .oxyl-pricing-grid .pricing-track {
                gap: 20px;
                justify-content: flex-start;
            }

            .oxyl-pricing-grid .oxyl-plan {
                flex: 0 0 85%;
                scroll-snap-align: center;
                max-width: 400px;
                min-width: 280px;
            }

            /* Slider mode mobile */
            .oxyl-pricing-slider {
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                scroll-snap-type: x mandatory;
                scroll-behavior: smooth;
                padding: 0 20px;
                height: 670px;
                display: flex;
                align-items: center;
            }

            .oxyl-pricing-slider .pricing-track {
                transform: translateX(0) !important;
                transition: none;
                gap: 20px;
            }

            .oxyl-pricing-slider .oxyl-plan {
                flex: 0 0 85%;
                scroll-snap-align: center;
                max-width: 400px;
            }

            /* Hide scrollbar but keep functionality */
            .oxyl-pricing-grid::-webkit-scrollbar,
            .oxyl-pricing-slider::-webkit-scrollbar {
                display: none;
            }

            .oxyl-pricing-grid,
            .oxyl-pricing-slider {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            /* Compact design on mobile */
            .oxyl-plan {
                padding: 20px 16px !important;
            }

            .oxyl-plan-name {
                font-size: 18px !important;
            }

            .oxyl-plan-price {
                margin: 12px 0 !important;
            }

            .oxyl-price-amount {
                font-size: 28px !important;
            }

            .oxyl-plan-min {
                font-size: 13px !important;
                margin-bottom: 15px !important;
            }

            .oxyl-plan-feat {
                margin: 15px 0 !important;
            }

            .oxyl-plan-feat li {
                font-size: 13px !important;
                padding: 6px 0 !important;
                line-height: 1.4 !important;
            }

            .oxyl-btn {
                padding: 12px 20px !important;
                font-size: 14px !important;
            }

            .oxyl-plan-badge {
                font-size: 10px !important;
                padding: 4px 10px !important;
            }
        }

        /* Extra small phones */
        @media (max-width: 430px) {

            .oxyl-pricing-grid,
            .oxyl-pricing-slider {
                padding: 0 15px;
                height: 645px;
            }

            .oxyl-pricing-grid .oxyl-plan,
            .oxyl-pricing-slider .oxyl-plan {
                flex: 0 0 90%;
                max-width: 300px;
            }

            .oxyl-plan {
                padding: 16px 12px !important;
            }

            .oxyl-plan-name {
                font-size: 16px !important;
            }

            .oxyl-price-amount {
                font-size: 24px !important;
            }

            .oxyl-plan-feat li {
                font-size: 12px !important;
            }
        }
    </style>

    <?php if ($use_slider): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const slider = document.querySelector('.oxyl-pricing-slider');
                if (!slider) return;

                const track = slider.querySelector('.pricing-track');
                const plans = slider.querySelectorAll('.oxyl-plan');
                const prevBtn = document.querySelector('.prev-btn');
                const nextBtn = document.querySelector('.next-btn');
                const dots = document.querySelectorAll('.slider-dot');
                const sliderControls = document.querySelector('.slider-controls');
                const sliderDots = document.querySelector('.slider-dots');

                let currentSlide = 0;
                const slidesPerView = 3;
                const totalSlides = Math.ceil(plans.length / slidesPerView);
                let isDesktop = window.innerWidth > 1024;

                function updateSlider() {
                    if (!isDesktop) return; // Don't update if in scroll mode

                    const slideWidth = 100 / slidesPerView;
                    const offset = currentSlide * slideWidth * slidesPerView;
                    track.style.transform = `translateX(-${offset}%)`;

                    // Update dots
                    dots.forEach((dot, index) => {
                        dot.classList.toggle('active', index === currentSlide);
                    });

                    // Update buttons
                    if (prevBtn && nextBtn) {
                        prevBtn.disabled = currentSlide === 0;
                        nextBtn.disabled = currentSlide >= totalSlides - 1;
                    }
                }

                function switchMode() {
                    const wasDesktop = isDesktop;
                    isDesktop = window.innerWidth > 1024;

                    if (wasDesktop !== isDesktop) {
                        if (isDesktop) {
                            // Switch to SLIDER mode
                            if (sliderControls) sliderControls.style.display = 'flex';
                            if (sliderDots) sliderDots.style.display = 'flex';
                            slider.style.overflowX = 'hidden';
                            slider.scrollLeft = 0; // Reset scroll position
                            currentSlide = 0;
                            updateSlider();
                        } else {
                            // Switch to SCROLL mode
                            if (sliderControls) sliderControls.style.display = 'none';
                            if (sliderDots) sliderDots.style.display = 'none';
                            slider.style.overflowX = 'auto';
                            track.style.transform = 'translateX(0)'; // Reset transform
                        }
                    }
                }

                // Previous slide
                if (prevBtn) {
                    prevBtn.addEventListener('click', function() {
                        if (currentSlide > 0) {
                            currentSlide--;
                            updateSlider();
                        }
                    });
                }

                // Next slide
                if (nextBtn) {
                    nextBtn.addEventListener('click', function() {
                        if (currentSlide < totalSlides - 1) {
                            currentSlide++;
                            updateSlider();
                        }
                    });
                }

                // Dot navigation
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', function() {
                        currentSlide = index;
                        updateSlider();
                    });
                });

                // Handle window resize with debounce
                let resizeTimer;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(switchMode, 100);
                });

                // Initialize
                switchMode();
            });
        </script>
    <?php endif; ?>
<?php
    return ob_get_clean();
}
add_shortcode('pricing', 'pricing_shortcode');

// ===================== SHORTCODE FOR PERFECT FOR =====================
function perfect_for_shortcode($atts)
{
    global $post;

    $perfect_data = get_post_meta($post->ID, '_provider_perfect', true);
    $perfect_items = $perfect_data ? maybe_unserialize($perfect_data) : array();

    if (empty($perfect_items)) {
        return '<p>No items available.</p>';
    }

    ob_start();
?>
    <section id="perfect-for" class="oxyl-perfect oxyl-card">
        <h2><span class="icon"><i class="fa-solid fa-star"></i></span>Perfect For</h2>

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
<?php
    return ob_get_clean();
}
add_shortcode('perfect_for', 'perfect_for_shortcode');

// ===================== SHORTCODE FOR FAQ =====================
function faq_shortcode($atts)
{
    global $post;

    $faq_data = get_post_meta($post->ID, '_provider_faq', true);
    $faq_items = $faq_data ? maybe_unserialize($faq_data) : array();

    if (empty($faq_items)) {
        return '<p>No FAQs available.</p>';
    }

    ob_start();
?>
    <div class="oxyl-faq-list" style="margin: 30px 0;">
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

    <script>
        document.querySelectorAll('.oxyl-faq-question').forEach((question) => {
            question.addEventListener('click', function() {
                const faqItem = this.closest('.oxyl-faq-item');
                faqItem.classList.toggle('active_faq');
            });
        });
    </script>
<?php
    return ob_get_clean();
}
add_shortcode('faq', 'faq_shortcode');

// ===================== CUSTOM SEARCH API ENDPOINT =====================
// Priority: Register early to ensure endpoint is available
add_action('rest_api_init', 'proxyflow_register_search_endpoint', 10);

function proxyflow_register_search_endpoint()
{
    register_rest_route('proxyflow/v1', '/search', array(
        'methods' => 'GET',
        'callback' => 'proxyflow_search_handler',
        'permission_callback' => '__return_true',
        'args' => array(
            'query' => array(
                'required' => true,
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
            ),
        ),
    ));
}

function proxyflow_search_handler($request)
{
    $query = $request->get_param('query');

    // Log for debugging
    error_log('ProxyFlow Search Query: ' . $query);

    if (empty($query) || strlen($query) < 3) {
        return new WP_REST_Response(array(
            'providers' => array(),
            'blogs' => array(),
            'message' => 'Query too short'
        ), 200);
    }

    // ✅ Search Providers (posts with "Provider Review" category)
    $provider_cat = get_category_by_slug('provider-review');
    $provider_cat_id = $provider_cat ? $provider_cat->term_id : 0;

    $provider_args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 5,
        's' => $query,
        'category__in' => array($provider_cat_id)
    );

    $provider_query = new WP_Query($provider_args);
    $providers = array();

    if ($provider_query->have_posts()) {
        while ($provider_query->have_posts()) {
            $provider_query->the_post();

            $banner_data = get_post_meta(get_the_ID(), '_provider_banner', true);
            $banner_data = maybe_unserialize($banner_data);

            $pricing_data = get_post_meta(get_the_ID(), '_provider_pricing', true);
            $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
            $price = 0;

            // Get price from recommended plan
            if (is_array($pricing_plans)) {
                foreach ($pricing_plans as $plan) {
                    if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                        // Extract number from price string (e.g., "15$/20GB" -> 15)
                        if (isset($plan['price'])) {
                            preg_match('/\d+/', $plan['price'], $matches);
                            $price = isset($matches[0]) ? intval($matches[0]) : 0;
                        }
                        break;
                    }
                }
            }

            // Get price from recommended plan
            $price = ''; // Default rỗng
            if (is_array($pricing_plans)) {
                foreach ($pricing_plans as $plan) {
                    if (!empty($plan['is_recommended'])) {

                        if (!empty($plan['price'])) {
                            $price_value = trim($plan['price']);

                            // Tách số và đơn vị
                            // Ví dụ: "25 / GB" → ["25", "GB"]
                            $parts = preg_split('/\/|\s\/\s/', $price_value);

                            $number = trim($parts[0] ?? '');
                            $unit   = trim($parts[1] ?? '');

                            // Thêm dấu $
                            if ($number !== '') {
                                // Nếu số đã có $, không thêm nữa
                                $number = str_replace('$', '', $number);
                                $number = $number . '$';
                            }

                            // Ghép lại thành "60.34$ / GB"
                            if ($unit !== '') {
                                $price = "{$number} / {$unit}";
                            } else {
                                // Trường hợp không có đơn vị
                                $price = $number;
                            }
                        }

                        break;
                    }
                }
            }


            $providers[] = array(
                'title' => get_the_title(),
                'link' => get_permalink(),
                'logo' => isset($banner_data['logo']) ? $banner_data['logo'] : '',
                'summary' => isset($banner_data['summary']) ? $banner_data['summary'] : '',
                'rating' => isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0,
                'price' => $price,
                'category' => proxyflow_get_provider_category(get_the_ID())
            );
        }
        wp_reset_postdata();
    }

    // ✅ Search Blog Posts (posts WITHOUT "Provider Review" category)
    $blog_args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 5,
        's' => $query,
        'category__not_in' => array($provider_cat_id)
    );

    $blog_query = new WP_Query($blog_args);
    $blogs = array();

    if ($blog_query->have_posts()) {
        while ($blog_query->have_posts()) {
            $blog_query->the_post();

            $blogs[] = array(
                'title' => get_the_title(),
                'link' => get_permalink(),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'medium'),
                'excerpt' => wp_trim_words(get_the_excerpt(), 15),
                'author' => get_the_author(),
                'date' => get_the_date('M d, Y')
            );
        }
        wp_reset_postdata();
    }

    error_log('ProxyFlow Search Results - Providers: ' . count($providers) . ', Blogs: ' . count($blogs));

    return new WP_REST_Response(array(
        'providers' => $providers,
        'blogs' => $blogs,
        'total' => count($providers) + count($blogs)
    ), 200);
}

// ===================== HELPER FUNCTION - GET PROVIDER CATEGORY =====================
function proxyflow_get_provider_category($post_id)
{
    $categories = get_the_category($post_id);

    if (empty($categories)) {
        return '';
    }

    foreach ($categories as $cat) {
        $slug = $cat->slug;

        // Map category slug to display name
        if ($slug === 'premium') return 'Premium';
        if ($slug === 'mid-range') return 'Mid-Range';
        if ($slug === 'budget') return 'Budget';
    }

    return ''; // No matching category found
}

// ===================== DEBUG: Show available REST routes =====================
// Temporary - Remove after testing
add_action('admin_notices', 'proxyflow_show_rest_route_debug');

function proxyflow_show_rest_route_debug()
{
    if (current_user_can('manage_options')) {
        $routes = rest_get_server()->get_routes();
        if (isset($routes['/proxyflow/v1/search'])) {
            echo '<div class="notice notice-success"><p>✅ ProxyFlow Search API is registered!</p></div>';
        } else {
            echo '<div class="notice notice-error"><p>❌ ProxyFlow Search API NOT found! Try flushing permalinks.</p></div>';
        }
    }
}

// ===================== INCLUDE HERO SECTION CPT =====================
// Add this line to your functions.php (near the top, after opening <?php tag)

require_once get_template_directory() . '/inc/hero-section.php';

// Debug Hero Section
add_action('save_post_hero_section', function ($post_id, $post, $update) {
    error_log('Hero Section Saved - ID: ' . $post_id . ' | Status: ' . $post->post_status);
}, 10, 3);


// ===================== INCLUDE TESTIMONIAL SECTION CPT =====================
require_once get_template_directory() . '/inc/testimonial-section.php';


// ===================== FORCE FLUSH REWRITE RULES (Temporary) =====================
add_action('init', 'proxyflow_force_flush_once', 999);
function proxyflow_force_flush_once()
{
    $flushed = get_option('proxyflow_permalinks_flushed');
    if (!$flushed) {
        flush_rewrite_rules();
        update_option('proxyflow_permalinks_flushed', true);
        error_log('✅ ProxyFlow: Permalinks flushed!');
    }
}

// ===================== DEBUG REST API =====================
add_action('rest_api_init', 'proxyflow_debug_rest_api', 999);
function proxyflow_debug_rest_api()
{
    error_log('🔍 REST API Init - Checking routes...');

    $routes = rest_get_server()->get_routes();
    if (isset($routes['/proxyflow/v1/search'])) {
        error_log('✅ /proxyflow/v1/search route EXISTS');
    } else {
        error_log('❌ /proxyflow/v1/search route NOT FOUND!');
        error_log('Available routes: ' . print_r(array_keys($routes), true));
    }
}

// ===================== Version tối ưu hơn - clear cache user trước khi get data =====================
add_filter('the_author', 'force_fresh_author_name', 10, 1);
function force_fresh_author_name($display_name)
{
    // Chỉ chạy ở frontend và single post
    if (is_admin() || !is_singular()) {
        return $display_name;
    }

    global $post;
    if (!empty($post->post_author)) {
        // Clear cache của user này
        clean_user_cache($post->post_author);

        // Get fresh data
        $user = get_userdata($post->post_author);
        if ($user) {
            // Ưu tiên: display_name → user_nicename → user_login
            if (!empty($user->display_name)) {
                return $user->display_name;
            } elseif (!empty($user->user_nicename)) {
                return $user->user_nicename;
            } else {
                return $user->user_login;
            }
        }
    }
    return $display_name;
}

// Fix cho author box và các nơi khác
add_filter('get_the_author_display_name', 'force_fresh_author_name');
add_filter('the_author_display_name', 'force_fresh_author_name');

// ===================== add title in page SEO =====================
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
});

// ===================== FEATURED POST FUNCTIONALITY =====================

// 1. Add Featured meta box to post editor
function featured_post_meta_box()
{
    add_meta_box(
        'featured_post_box',
        '⭐ Nổi bật',
        'featured_post_callback',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'featured_post_meta_box');

function featured_post_callback($post)
{
    wp_nonce_field('save_featured_post', 'featured_post_nonce');
    $is_featured = get_post_meta($post->ID, '_is_featured', true);
?>
    <style>
        .featured-meta-box {
            padding: 10px 0;
        }

        .featured-checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 6px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .featured-checkbox-wrap:hover {
            border-color: #ffc107;
            background: #fffbf0;
        }

        .featured-checkbox-wrap input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .featured-checkbox-wrap label {
            margin: 0;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .featured-icon {
            font-size: 18px;
        }
    </style>
    <div class="featured-meta-box">
        <div class="featured-checkbox-wrap">
            <input type="checkbox"
                id="is_featured"
                name="is_featured"
                value="1"
                <?php checked($is_featured, '1'); ?>>
            <label for="is_featured">
                <span class="featured-icon">⭐</span>
                <span>Đánh dấu bài viết nổi bật</span>
            </label>
        </div>
        <p style="margin: 10px 0 0; font-size: 12px; color: #666;">
            Bài viết nổi bật sẽ được ưu tiên hiển thị trên trang chủ và danh sách.
        </p>
    </div>
    <?php
}

// 2. Save featured status
function save_featured_post($post_id)
{
    // Security checks
    if (
        !isset($_POST['featured_post_nonce']) ||
        !wp_verify_nonce($_POST['featured_post_nonce'], 'save_featured_post')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save featured status
    if (isset($_POST['is_featured'])) {
        update_post_meta($post_id, '_is_featured', '1');
    } else {
        delete_post_meta($post_id, '_is_featured');
    }
}
add_action('save_post', 'save_featured_post');

// 3. Add Featured column to post list
function add_featured_column($columns)
{
    // Insert Featured column after checkbox (before title)
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'cb') {
            $new_columns['featured'] = '<span title="Nổi bật">⭐</span>';
        }
    }
    return $new_columns;
}
add_filter('manage_posts_columns', 'add_featured_column');

// 4. Display featured status in column
function display_featured_column($column, $post_id)
{
    if ($column === 'featured') {
        $is_featured = get_post_meta($post_id, '_is_featured', true);

        // AJAX nonce for quick toggle
        $nonce = wp_create_nonce('toggle_featured_' . $post_id);

        echo '<div class="featured-toggle-wrap" data-post-id="' . esc_attr($post_id) . '" data-nonce="' . esc_attr($nonce) . '">';

        if ($is_featured === '1') {
            echo '<span class="featured-star active" title="Bài viết nổi bật - Click để bỏ">⭐</span>';
        } else {
            echo '<span class="featured-star" title="Click để đánh dấu nổi bật">☆</span>';
        }

        echo '</div>';
    }
}
add_action('manage_posts_custom_column', 'display_featured_column', 10, 2);

// 5. Make featured column sortable
function make_featured_column_sortable($columns)
{
    $columns['featured'] = 'featured';
    return $columns;
}
add_filter('manage_edit-post_sortable_columns', 'make_featured_column_sortable');

// 6. Handle sorting by featured status
function featured_column_orderby($query)
{
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ($query->get('orderby') === 'featured') {
        $query->set('meta_key', '_is_featured');
        $query->set('orderby', 'meta_value');
    }
}
add_action('pre_get_posts', 'featured_column_orderby');

// 7. Add admin styles and AJAX script
function featured_post_admin_scripts()
{
    global $pagenow;
    if ($pagenow === 'edit.php') {
    ?>
        <style>
            .column-featured {
                width: 60px;
                text-align: center;
            }

            .featured-toggle-wrap {
                display: flex;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                padding: 4px;
            }

            .featured-star {
                font-size: 20px;
                transition: all 0.3s ease;
                display: inline-block;
            }

            .featured-star:hover {
                transform: scale(1.3);
                filter: drop-shadow(0 0 3px rgba(255, 193, 7, 0.6));
            }

            .featured-star.active {
                color: #ffc107;
                animation: pulse 2s infinite;
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.1);
                }
            }

            .featured-toggle-wrap.loading {
                opacity: 0.5;
                pointer-events: none;
            }
        </style>

        <script>
            jQuery(document).ready(function($) {
                $('.featured-toggle-wrap').on('click', function(e) {
                    e.preventDefault();

                    var $wrap = $(this);
                    var postId = $wrap.data('post-id');
                    var nonce = $wrap.data('nonce');
                    var $star = $wrap.find('.featured-star');
                    var isActive = $star.hasClass('active');

                    // Add loading state
                    $wrap.addClass('loading');

                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'toggle_featured_post',
                            post_id: postId,
                            nonce: nonce,
                            featured: isActive ? '0' : '1'
                        },
                        success: function(response) {
                            if (response.success) {
                                // Toggle star state
                                if (isActive) {
                                    $star.removeClass('active').text('☆').attr('title', 'Click để đánh dấu nổi bật');
                                } else {
                                    $star.addClass('active').text('⭐').attr('title', 'Bài viết nổi bật - Click để bỏ');
                                }
                            } else {
                                alert('Có lỗi xảy ra: ' + (response.data || 'Unknown error'));
                            }
                        },
                        error: function() {
                            alert('Không thể kết nối đến server');
                        },
                        complete: function() {
                            $wrap.removeClass('loading');
                        }
                    });
                });
            });
        </script>
    <?php
    }
}
add_action('admin_head', 'featured_post_admin_scripts');

// 8. AJAX handler for quick toggle
function ajax_toggle_featured_post()
{
    // Verify nonce
    $post_id = intval($_POST['post_id']);
    $nonce = $_POST['nonce'];

    if (!wp_verify_nonce($nonce, 'toggle_featured_' . $post_id)) {
        wp_send_json_error('Invalid nonce');
    }

    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error('Permission denied');
    }

    // Toggle featured status
    $featured = $_POST['featured'];
    if ($featured === '1') {
        update_post_meta($post_id, '_is_featured', '1');
    } else {
        delete_post_meta($post_id, '_is_featured');
    }

    wp_send_json_success(array(
        'post_id' => $post_id,
        'featured' => $featured
    ));
}
add_action('wp_ajax_toggle_featured_post', 'ajax_toggle_featured_post');

// 9. Add filter dropdown for featured posts
function add_featured_filter_dropdown()
{
    global $typenow;

    if ($typenow === 'post') {
        $selected = isset($_GET['featured_filter']) ? $_GET['featured_filter'] : '';
    ?>
        <select name="featured_filter">
            <option value="">Tất cả bài viết</option>
            <option value="featured" <?php selected($selected, 'featured'); ?>>⭐ Nổi bật</option>
            <option value="not_featured" <?php selected($selected, 'not_featured'); ?>>Không nổi bật</option>
        </select>
<?php
    }
}
add_action('restrict_manage_posts', 'add_featured_filter_dropdown');

// 10. Apply featured filter
function apply_featured_filter($query)
{
    global $pagenow, $typenow;

    if ($pagenow === 'edit.php' && $typenow === 'post' && isset($_GET['featured_filter'])) {
        $filter = $_GET['featured_filter'];

        if ($filter === 'featured') {
            $query->set('meta_key', '_is_featured');
            $query->set('meta_value', '1');
        } elseif ($filter === 'not_featured') {
            $query->set('meta_query', array(
                'relation' => 'OR',
                array(
                    'key' => '_is_featured',
                    'compare' => 'NOT EXISTS'
                ),
                array(
                    'key' => '_is_featured',
                    'value' => '1',
                    'compare' => '!='
                )
            ));
        }
    }
}
add_action('pre_get_posts', 'apply_featured_filter');

// 11. Helper function to check if post is featured
function is_featured_post($post_id = null)
{
    if (!$post_id) {
        global $post;
        if (!$post) return false;
        $post_id = $post->ID;
    }

    return get_post_meta($post_id, '_is_featured', true) === '1';
}

// 12. Modify main query to prioritize featured posts (optional)
function prioritize_featured_posts($query)
{
    // Only on frontend, main query, and not single post
    if (is_admin() || !$query->is_main_query() || is_singular()) {
        return;
    }

    // Apply to home page and archives
    if (is_home() || is_archive()) {
        $query->set('meta_key', '_is_featured');
        $query->set('orderby', array(
            'meta_value' => 'DESC',
            'date' => 'DESC'
        ));
    }
}
// Uncomment the line below to enable featured posts priority on frontend
// add_action('pre_get_posts', 'prioritize_featured_posts');

// ===================== POST VIEW COUNT SYSTEM =====================

// Track post views
function track_post_views($post_id)
{
    if (!is_single()) return;
    if (empty($post_id)) return;

    // Don't count views from bots or admins previewing
    if (is_user_logged_in() && current_user_can('edit_posts')) return;

    $count_key = '_post_views_count';
    $count = get_post_meta($post_id, $count_key, true);

    if ($count == '') {
        $count = 0;
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
    } else {
        $count++;
        update_post_meta($post_id, $count_key, $count);
    }
}

// Hook to track views
add_action('wp_head', 'track_post_views_on_load');
function track_post_views_on_load()
{
    if (is_single()) {
        global $post;
        track_post_views($post->ID);
    }
}

// Function to get post views
function get_post_views($post_id)
{
    $count = get_post_meta($post_id, '_post_views_count', true);
    return $count ? $count : 0;
}


// ===================== INCLUDE CPT FAQ =====================
require_once get_template_directory() . '/inc/faq-section.php';

// ===================== REGISTER MENUS =====================
function proxyflow_register_menus()
{
    register_nav_menus(array(
        'primary-menu' => 'Primary Menu (Header)',
        'footer-proxies-menu-proxies' => 'Footer menu (Proxies list)',
        'footer-proxies-menu-reviews' => 'Footer menu (Reviews list)',
        'footer-proxies-menu-soaplite' => 'Footer menu (Soaplite list)',
        // Thêm các menu khác nếu cần
    ));
}
add_action('after_setup_theme', 'proxyflow_register_menus');

// Thêm onclick vào menu links
function add_onclick_to_mobile_menu($atts, $item, $args)
{
    // Chỉ áp dụng cho primary-menu
    if (isset($args->theme_location) && $args->theme_location == 'primary-menu') {
        $atts['onclick'] = 'closeMobileMenu()';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_onclick_to_mobile_menu', 10, 3);

// Tắt canonical mặc định của WordPress
remove_action('wp_head', 'rel_canonical');

// Thêm canonical custom
function add_custom_canonical()
{
    if (is_singular()) {
        $canonical = get_permalink();
    } elseif (is_front_page()) {
        $canonical = home_url('/');
    } elseif (is_category()) {
        $canonical = get_category_link(get_queried_object_id());
    } elseif (is_tag()) {
        $canonical = get_tag_link(get_queried_object_id());
    } else {
        global $wp;
        $canonical = home_url(add_query_arg(array(), $wp->request));
    }

    echo '<link rel="canonical" href="' . esc_url($canonical) . '" />' . "\n";
}
add_action('wp_head', 'add_custom_canonical', 1);


// ===================== INCLUDE CPT ABOUT SECTION =====================
require_once get_template_directory() . '/inc/about-section.php';
