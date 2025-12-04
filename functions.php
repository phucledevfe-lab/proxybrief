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

    $css_files = ['blog', 'post', 'review', 'home', 'style', 'functions', 'provider'];
    foreach ($css_files as $file) {
        wp_enqueue_style("proxyflow-{$file}", get_template_directory_uri() . "/css/{$file}.css", array(), filemtime(get_stylesheet_directory() . "/css/{$file}.css"));
    }

    // JS
    $js_files = ['blog', 'home', 'reviews', 'search'];
    foreach ($js_files as $file) {
        $deps = ($file === 'search') ? array() : array('jquery');
        wp_enqueue_script("proxyflow-{$file}", get_template_directory_uri() . "/js/{$file}.js", $deps, filemtime(get_template_directory() . "/js/{$file}.js"), true);
    }
}
add_action('wp_enqueue_scripts', 'proxyflow_theme_enqueue_assets');

// ===================== TỰ ĐỘNG TẠO 2 CATEGORIES =====================
function setup_default_categories()
{
    // Tạo category "Provider Review" nếu chưa có
    if (!term_exists('Provider Review', 'category')) {
        wp_insert_term('Provider Review', 'category', array(
            'description' => 'Proxy provider reviews with pricing, features, and FAQ',
            'slug' => 'provider-review'
        ));
    }
}
add_action('after_setup_theme', 'setup_default_categories');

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

// ===================== SHORTCODE FOR PRICING =====================
function pricing_shortcode($atts)
{
    global $post;

    $pricing_data = get_post_meta($post->ID, '_provider_pricing', true);
    $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();

    if (empty($pricing_plans)) {
        return '<p>No pricing plans available.</p>';
    }

    ob_start();
?>
    <div class="oxyl-pricing-grid" style="margin: 30px 0;">
        <?php foreach ($pricing_plans as $index => $plan):
            $plan_class = 'oxyl-plan';
            if ($index === 1 && count($pricing_plans) >= 3) {
                $plan_class .= ' oxyl-plan-professional';
            } elseif ($index === 0) {
                $plan_class .= ' oxyl-plan-starter';
            } else {
                $plan_class .= ' oxyl-plan-enterprise';
            }
        ?>
            <article class="<?php echo $plan_class; ?>">
                <?php if ($index === 1 && count($pricing_plans) >= 3): ?>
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

                <a class="oxyl-btn <?php echo ($index === 1) ? 'oxyl-btn-primary' : 'oxyl-btn-outline'; ?>" href="#">
                    Get Started
                </a>
            </article>
        <?php endforeach; ?>
    </div>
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
    <div class="oxyl-perfect-grid" style="margin: 30px 0;">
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

// ===================== CUSTOM REWRITE RULES =====================
function proxyflow_custom_rewrite_rules()
{
    // Blog page
    add_rewrite_rule('^blog/?$', 'index.php?pagename=blog', 'top');
    add_rewrite_rule('^blog/page/([0-9]{1,})/?$', 'index.php?pagename=blog&paged=$matches[1]', 'top');

    // Reviews page
    add_rewrite_rule('^reviews/?$', 'index.php?pagename=reviews', 'top');
    add_rewrite_rule('^reviews/page/([0-9]{1,})/?$', 'index.php?pagename=reviews&paged=$matches[1]', 'top');
}
add_action('init', 'proxyflow_custom_rewrite_rules');

// Flush rewrite rules on theme activation
function proxyflow_activate()
{
    setup_default_categories();
    proxyflow_custom_rewrite_rules();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'proxyflow_activate');
