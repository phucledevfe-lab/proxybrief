<?php

/**
 * Provider Meta Boxes - Updated Version
 * Thêm URLs cho buttons và layout mới
 */

// ===================== BANNER CONTENT META BOX =====================
function add_provider_banner_metabox()
{
    add_meta_box(
        'provider_banner',
        '🎯 Provider Banner',
        'render_provider_banner_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_provider_banner_metabox');

function render_provider_banner_metabox($post)
{
    if (!should_show_provider_meta_boxes()) {
        echo '<p>Chọn "Provider Review" category để hiển thị các trường này.</p>';
        return;
    }

    wp_nonce_field('provider_banner_nonce', 'provider_banner_nonce_field');

    $data = get_post_meta($post->ID, '_provider_banner', true);
    $data = $data ? maybe_unserialize($data) : array();

    $logo = isset($data['logo']) ? $data['logo'] : '';
    $thumbnail = isset($data['thumbnail']) ? $data['thumbnail'] : '';
    $summary = isset($data['summary']) ? $data['summary'] : '';
    $rating = isset($data['rating']) ? $data['rating'] : '5.0';
    $review_count = isset($data['review_count']) ? $data['review_count'] : '1250';
    $stats = isset($data['stats']) ? $data['stats'] : array('', '', '');

    // THÊM MỚI: URLs cho 2 buttons
    $visit_url = isset($data['visit_url']) ? $data['visit_url'] : '';
    $trial_url = isset($data['trial_url']) ? $data['trial_url'] : '';
?>

    <style>
        .provider-field {
            margin-bottom: 15px;
        }

        .provider-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .provider-field input[type="text"],
        .provider-field input[type="url"],
        .provider-field input[type="number"],
        .provider-field textarea {
            width: 100%;
        }

        .provider-field textarea {
            height: 80px;
        }

        .provider-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .upload-btn {
            margin-top: 5px;
        }

        .image-preview {
            max-width: 200px;
            margin-top: 10px;
        }

        .image-preview img {
            max-width: 100%;
            height: auto;
        }

        .provider-section-title {
            font-size: 14px;
            font-weight: 600;
            margin: 20px 0 10px 0;
            padding: 10px;
            background: #f0f0f1;
            border-left: 4px solid #2271b1;
        }

        .provider-button-urls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }
    </style>

    <!-- Logo -->
    <div class="provider-field">
        <label>Logo URL:</label>
        <input type="url" name="provider_banner[logo]" value="<?php echo esc_attr($logo); ?>">
        <button type="button" class="button upload-btn" data-target="provider_banner[logo]">Upload Image</button>
        <?php if ($logo): ?>
            <div class="image-preview"><img src="<?php echo esc_url($logo); ?>" alt="Logo"></div>
        <?php endif; ?>
    </div>

    <!-- Thumbnail -->
    <div class="provider-field">
        <label>Thumbnail URL:</label>
        <input type="url" name="provider_banner[thumbnail]" value="<?php echo esc_attr($thumbnail); ?>">
        <button type="button" class="button upload-btn" data-target="provider_banner[thumbnail]">Upload Image</button>
        <?php if ($thumbnail): ?>
            <div class="image-preview"><img src="<?php echo esc_url($thumbnail); ?>" alt="Thumbnail"></div>
        <?php endif; ?>
    </div>

    <!-- Summary -->
    <div class="provider-field">
        <label>Summary:</label>
        <textarea name="provider_banner[summary]"><?php echo esc_textarea($summary); ?></textarea>
    </div>

    <!-- Rating & Review Count -->
    <div class="provider-field">
        <label>Rating (0-5):</label>
        <input type="number" step="0.1" min="0" max="5" name="provider_banner[rating]" value="<?php echo esc_attr($rating); ?>">
    </div>

    <div class="provider-field">
        <label>Review Count (số lượng reviews, VD: 1250):</label>
        <input type="text" name="provider_banner[review_count]" value="<?php echo esc_attr($review_count); ?>" placeholder="1250">
        <small>Số này sẽ hiển thị như: "Based on 1,250 reviews"</small>
    </div>

    <!-- Stats (3 items) -->
    <div class="provider-field">
        <label>Stats (3 items - hiển thị bên trong thumbnail):</label>
        <div class="provider-stats">
            <div>
                <input type="text" name="provider_banner[stats][]" value="<?php echo esc_attr($stats[0] ?? ''); ?>" placeholder="195+ Countries">
                <small>VD: 195+ Countries</small>
            </div>
            <div>
                <input type="text" name="provider_banner[stats][]" value="<?php echo esc_attr($stats[1] ?? ''); ?>" placeholder="99.9% Uptime">
                <small>VD: 99.9% Uptime</small>
            </div>
            <div>
                <input type="text" name="provider_banner[stats][]" value="<?php echo esc_attr($stats[2] ?? ''); ?>" placeholder="24/7 Support">
                <small>VD: 24/7 Support</small>
            </div>
        </div>
    </div>

    <!-- Button URLs Section -->
    <div class="provider-section-title">
        🔗 Button URLs (Redirect Links)
    </div>

    <div class="provider-button-urls">
        <div class="provider-field">
            <label>"Visit [Provider]" Button URL:</label>
            <input type="url" name="provider_banner[visit_url]" value="<?php echo esc_attr($visit_url); ?>" placeholder="https://provider.com/?ref=yoursite">
            <small>URL khi click nút "Visit Oxylabs"</small>
        </div>

        <div class="provider-field">
            <label>"Start Free Trial" Button URL:</label>
            <input type="url" name="provider_banner[trial_url]" value="<?php echo esc_attr($trial_url); ?>" placeholder="https://provider.com/trial?ref=yoursite">
            <small>URL khi click nút "Start Free Trial"</small>
        </div>
    </div>

    <script>
        jQuery(document).ready(function($) {
            $('.upload-btn').click(function(e) {
                e.preventDefault();
                var button = $(this);
                var targetInput = $('input[name="' + button.data('target') + '"]');

                var frame = wp.media({
                    title: 'Select or Upload Image',
                    button: {
                        text: 'Use this image'
                    },
                    multiple: false
                });

                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    targetInput.val(attachment.url);
                    button.siblings('.image-preview').remove();
                    button.after('<div class="image-preview"><img src="' + attachment.url + '"></div>');
                });

                frame.open();
            });
        });
    </script>
<?php
}

function save_provider_banner_metabox($post_id)
{
    if (
        !isset($_POST['provider_banner_nonce_field']) ||
        !wp_verify_nonce($_POST['provider_banner_nonce_field'], 'provider_banner_nonce') ||
        !should_show_provider_meta_boxes()
    ) {
        return;
    }

    if (isset($_POST['provider_banner'])) {
        $data = array(
            'logo' => sanitize_text_field($_POST['provider_banner']['logo']),
            'thumbnail' => sanitize_text_field($_POST['provider_banner']['thumbnail']),
            'summary' => sanitize_textarea_field($_POST['provider_banner']['summary']),
            'rating' => floatval($_POST['provider_banner']['rating']),
            'review_count' => sanitize_text_field($_POST['provider_banner']['review_count']),
            'stats' => array_map('sanitize_text_field', $_POST['provider_banner']['stats']),
            'visit_url' => esc_url_raw($_POST['provider_banner']['visit_url']),
            'trial_url' => esc_url_raw($_POST['provider_banner']['trial_url'])
        );
        update_post_meta($post_id, '_provider_banner', maybe_serialize($data));
    }
}
add_action('save_post', 'save_provider_banner_metabox');

// ===================== PRICING META BOX =====================
function add_provider_pricing_metabox()
{
    add_meta_box(
        'provider_pricing',
        '💰 Pricing Plans',
        'render_provider_pricing_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_provider_pricing_metabox');

function render_provider_pricing_metabox($post)
{
    if (!should_show_provider_meta_boxes()) {
        echo '<p>Chọn "Provider Review" để hiển thị.</p>';
        return;
    }

    wp_nonce_field('provider_pricing_nonce', 'provider_pricing_nonce_field');

    $plans = get_post_meta($post->ID, '_provider_pricing', true);
    $plans = $plans ? maybe_unserialize($plans) : array();
?>

    <style>
        .pricing-plan {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
        }

        .pricing-plan h4 {
            margin-top: 0;
        }

        .pricing-field {
            margin-bottom: 10px;
        }

        .pricing-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .pricing-field input {
            width: 100%;
        }

        .features-list {
            margin-top: 10px;
        }

        .feature-item {
            margin-bottom: 5px;
        }

        .remove-plan {
            color: red;
            cursor: pointer;
            float: right;
        }

        .recommended-badge {
            display: inline-block;
            padding: 3px 8px;
            background: #2271b1;
            color: white;
            border-radius: 3px;
            font-size: 11px;
            margin-left: 10px;
        }
    </style>

    <div id="pricing-plans-container">
        <?php if (!empty($plans)): ?>
            <?php foreach ($plans as $index => $plan): ?>
                <div class="pricing-plan">
                    <span class="remove-plan" onclick="this.parentElement.remove()">✕ Remove</span>
                    <h4>
                        Plan <?php echo $index + 1; ?>
                        <?php if (isset($plan['is_recommended']) && $plan['is_recommended']): ?>
                            <span class="recommended-badge">RECOMMENDED</span>
                        <?php endif; ?>
                    </h4>

                    <div class="pricing-field">
                        <label>Plan Name:</label>
                        <input type="text" name="provider_pricing[<?php echo $index; ?>][title]" value="<?php echo esc_attr($plan['title'] ?? ''); ?>">
                    </div>

                    <div class="pricing-field">
                        <label>Price (chỉ số, vd: 8):</label>
                        <input type="text" name="provider_pricing[<?php echo $index; ?>][price]" value="<?php echo esc_attr($plan['price'] ?? ''); ?>">
                    </div>

                    <div class="pricing-field">
                        <label>Minimum (vd: 5GB):</label>
                        <input type="text" name="provider_pricing[<?php echo $index; ?>][min]" value="<?php echo esc_attr($plan['min'] ?? ''); ?>">
                    </div>

                    <div class="pricing-field">
                        <label>
                            <input type="checkbox" name="provider_pricing[<?php echo $index; ?>][is_recommended]" value="1" <?php checked(isset($plan['is_recommended']) && $plan['is_recommended'], 1); ?>>
                            Mark as Recommended Plan (hiển thị trong banner)
                        </label>
                    </div>

                    <div class="pricing-field">
                        <label>Features (mỗi dòng 1 feature):</label>
                        <textarea name="provider_pricing[<?php echo $index; ?>][features]" rows="5"><?php echo esc_textarea(implode("\n", $plan['features'] ?? array())); ?></textarea>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button type="button" class="button button-primary" id="add-pricing-plan">+ Add Plan</button>

    <script>
        jQuery(document).ready(function($) {
            var planIndex = <?php echo count($plans); ?>;

            $('#add-pricing-plan').click(function() {
                var html = '<div class="pricing-plan">' +
                    '<span class="remove-plan" onclick="this.parentElement.remove()">✕ Remove</span>' +
                    '<h4>Plan ' + (planIndex + 1) + '</h4>' +
                    '<div class="pricing-field"><label>Plan Name:</label><input type="text" name="provider_pricing[' + planIndex + '][title]"></div>' +
                    '<div class="pricing-field"><label>Price:</label><input type="text" name="provider_pricing[' + planIndex + '][price]"></div>' +
                    '<div class="pricing-field"><label>Minimum:</label><input type="text" name="provider_pricing[' + planIndex + '][min]"></div>' +
                    '<div class="pricing-field"><label><input type="checkbox" name="provider_pricing[' + planIndex + '][is_recommended]" value="1"> Mark as Recommended</label></div>' +
                    '<div class="pricing-field"><label>Features:</label><textarea name="provider_pricing[' + planIndex + '][features]" rows="5"></textarea></div>' +
                    '</div>';

                $('#pricing-plans-container').append(html);
                planIndex++;
            });
        });
    </script>
<?php
}

function save_provider_pricing_metabox($post_id)
{
    if (
        !isset($_POST['provider_pricing_nonce_field']) ||
        !wp_verify_nonce($_POST['provider_pricing_nonce_field'], 'provider_pricing_nonce') ||
        !should_show_provider_meta_boxes()
    ) {
        return;
    }

    if (isset($_POST['provider_pricing'])) {
        $plans = array();
        foreach ($_POST['provider_pricing'] as $plan) {
            $features = explode("\n", $plan['features']);
            $features = array_map('trim', $features);
            $features = array_filter($features);

            $plans[] = array(
                'title' => sanitize_text_field($plan['title']),
                'price' => sanitize_text_field($plan['price']),
                'min' => sanitize_text_field($plan['min']),
                'is_recommended' => isset($plan['is_recommended']) ? true : false,
                'features' => $features
            );
        }
        update_post_meta($post_id, '_provider_pricing', maybe_serialize($plans));
    }
}
add_action('save_post', 'save_provider_pricing_metabox');

// ===================== PERFECT FOR META BOX =====================
function add_provider_perfect_metabox()
{
    add_meta_box(
        'provider_perfect',
        '⭐ Perfect For',
        'render_provider_perfect_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_provider_perfect_metabox');

function render_provider_perfect_metabox($post)
{
    if (!should_show_provider_meta_boxes()) {
        echo '<p>Chọn "Provider Review" để hiển thị.</p>';
        return;
    }

    wp_nonce_field('provider_perfect_nonce', 'provider_perfect_nonce_field');

    $items = get_post_meta($post->ID, '_provider_perfect', true);
    $items = $items ? maybe_unserialize($items) : array();
?>

    <style>
        .perfect-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
        }

        .perfect-field {
            margin-bottom: 10px;
        }

        .perfect-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .perfect-field input,
        .perfect-field textarea {
            width: 100%;
        }
    </style>

    <div id="perfect-items-container">
        <?php if (!empty($items)): ?>
            <?php foreach ($items as $index => $item): ?>
                <div class="perfect-item">
                    <span class="remove-plan" onclick="this.parentElement.remove()" style="color: red; cursor: pointer; float: right;">✕</span>

                    <div class="perfect-field">
                        <label>Icon Class (vd: fa-solid fa-chart-line):</label>
                        <input type="text" name="provider_perfect[<?php echo $index; ?>][icon]" value="<?php echo esc_attr($item['icon'] ?? ''); ?>">
                    </div>

                    <div class="perfect-field">
                        <label>Title:</label>
                        <input type="text" name="provider_perfect[<?php echo $index; ?>][title]" value="<?php echo esc_attr($item['title'] ?? ''); ?>">
                    </div>

                    <div class="perfect-field">
                        <label>Summary:</label>
                        <input type="text" name="provider_perfect[<?php echo $index; ?>][summary]" value="<?php echo esc_attr($item['summary'] ?? ''); ?>">
                    </div>

                    <div class="perfect-field">
                        <label>Description:</label>
                        <textarea name="provider_perfect[<?php echo $index; ?>][desc]" rows="3"><?php echo esc_textarea($item['desc'] ?? ''); ?></textarea>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button type="button" class="button button-primary" id="add-perfect-item">+ Add Item</button>

    <script>
        jQuery(document).ready(function($) {
            var itemIndex = <?php echo count($items); ?>;

            $('#add-perfect-item').click(function() {
                var html = '<div class="perfect-item">' +
                    '<span class="remove-plan" onclick="this.parentElement.remove()" style="color: red; cursor: pointer; float: right;">✕</span>' +
                    '<div class="perfect-field"><label>Icon Class:</label><input type="text" name="provider_perfect[' + itemIndex + '][icon]"></div>' +
                    '<div class="perfect-field"><label>Title:</label><input type="text" name="provider_perfect[' + itemIndex + '][title]"></div>' +
                    '<div class="perfect-field"><label>Summary:</label><input type="text" name="provider_perfect[' + itemIndex + '][summary]"></div>' +
                    '<div class="perfect-field"><label>Description:</label><textarea name="provider_perfect[' + itemIndex + '][desc]" rows="3"></textarea></div>' +
                    '</div>';

                $('#perfect-items-container').append(html);
                itemIndex++;
            });
        });
    </script>
<?php
}

function save_provider_perfect_metabox($post_id)
{
    if (
        !isset($_POST['provider_perfect_nonce_field']) ||
        !wp_verify_nonce($_POST['provider_perfect_nonce_field'], 'provider_perfect_nonce') ||
        !should_show_provider_meta_boxes()
    ) {
        return;
    }

    if (isset($_POST['provider_perfect'])) {
        $items = array();
        foreach ($_POST['provider_perfect'] as $item) {
            $items[] = array(
                'icon' => sanitize_text_field($item['icon']),
                'title' => sanitize_text_field($item['title']),
                'summary' => sanitize_text_field($item['summary']),
                'desc' => sanitize_textarea_field($item['desc'])
            );
        }
        update_post_meta($post_id, '_provider_perfect', maybe_serialize($items));
    }
}
add_action('save_post', 'save_provider_perfect_metabox');

// ===================== FAQ META BOX =====================
function add_provider_faq_metabox()
{
    add_meta_box(
        'provider_faq',
        '❓ FAQ',
        'render_provider_faq_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_provider_faq_metabox');

function render_provider_faq_metabox($post)
{
    if (!should_show_provider_meta_boxes()) {
        echo '<p>Chọn "Provider Review" để hiển thị.</p>';
        return;
    }

    wp_nonce_field('provider_faq_nonce', 'provider_faq_nonce_field');

    $faqs = get_post_meta($post->ID, '_provider_faq', true);
    $faqs = $faqs ? maybe_unserialize($faqs) : array();
?>

    <style>
        .faq-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
        }

        .faq-field {
            margin-bottom: 10px;
        }

        .faq-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .faq-field input,
        .faq-field textarea {
            width: 100%;
        }
    </style>

    <div id="faq-items-container">
        <?php if (!empty($faqs)): ?>
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <span class="remove-plan" onclick="this.parentElement.remove()" style="color: red; cursor: pointer; float: right;">✕</span>

                    <div class="faq-field">
                        <label>Question:</label>
                        <input type="text" name="provider_faq[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question'] ?? ''); ?>">
                    </div>

                    <div class="faq-field">
                        <label>Answer:</label>
                        <textarea name="provider_faq[<?php echo $index; ?>][answer]" rows="4"><?php echo esc_textarea($faq['answer'] ?? ''); ?></textarea>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button type="button" class="button button-primary" id="add-faq-item">+ Add FAQ</button>

    <script>
        jQuery(document).ready(function($) {
            var faqIndex = <?php echo count($faqs); ?>;

            $('#add-faq-item').click(function() {
                var html = '<div class="faq-item">' +
                    '<span class="remove-plan" onclick="this.parentElement.remove()" style="color: red; cursor: pointer; float: right;">✕</span>' +
                    '<div class="faq-field"><label>Question:</label><input type="text" name="provider_faq[' + faqIndex + '][question]"></div>' +
                    '<div class="faq-field"><label>Answer:</label><textarea name="provider_faq[' + faqIndex + '][answer]" rows="4"></textarea></div>' +
                    '</div>';

                $('#faq-items-container').append(html);
                faqIndex++;
            });
        });
    </script>
<?php
}

function save_provider_faq_metabox($post_id)
{
    if (
        !isset($_POST['provider_faq_nonce_field']) ||
        !wp_verify_nonce($_POST['provider_faq_nonce_field'], 'provider_faq_nonce') ||
        !should_show_provider_meta_boxes()
    ) {
        return;
    }

    if (isset($_POST['provider_faq'])) {
        $faqs = array();
        foreach ($_POST['provider_faq'] as $faq) {
            $faqs[] = array(
                'question' => sanitize_text_field($faq['question']),
                'answer' => sanitize_textarea_field($faq['answer'])
            );
        }
        update_post_meta($post_id, '_provider_faq', maybe_serialize($faqs));
    }
}
add_action('save_post', 'save_provider_faq_metabox');
