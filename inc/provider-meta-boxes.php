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
            border-left: 4px solid #188ffe;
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
        <button type="button" class="button upload-btn" data-target="provider_banner[logo]" style="margin-top: 10px;">Upload Image</button>
        <?php if ($logo): ?>
            <div class="image-preview"><img src="<?php echo esc_url($logo); ?>" alt="Logo"></div>
        <?php endif; ?>
    </div>

    <!-- Thumbnail -->
    <div class="provider-field">
        <label>Thumbnail URL:</label>
        <input type="url" name="provider_banner[thumbnail]" value="<?php echo esc_attr($thumbnail); ?>">
        <button type="button" class="button upload-btn" data-target="provider_banner[thumbnail]" style="margin-top: 10px;">Upload Image</button>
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
            'logo'        => esc_url_raw(wp_unslash($_POST['provider_banner']['logo'])),
            'thumbnail'   => esc_url_raw(wp_unslash($_POST['provider_banner']['thumbnail'])),

            // TEXT DÀI
            'summary'     => wp_kses_post(wp_unslash($_POST['provider_banner']['summary'])),

            'rating'      => floatval($_POST['provider_banner']['rating']),
            'review_count' => sanitize_text_field(wp_unslash($_POST['provider_banner']['review_count'])),

            'stats'       => array_map(
                fn($v) => sanitize_text_field(wp_unslash($v)),
                $_POST['provider_banner']['stats']
            ),

            'visit_url'   => esc_url_raw(wp_unslash($_POST['provider_banner']['visit_url'])),
            'trial_url'   => esc_url_raw(wp_unslash($_POST['provider_banner']['trial_url']))
        );

        update_post_meta($post_id, '_provider_banner', $data);

        // ✅ THÊM 2 DÒNG NÀY: Save rating riêng để sort
        $rating = floatval($data['rating']);
        update_post_meta($post_id, '_provider_rating', $rating);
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

    wp_nonce_field('provider_pricing_meta', 'provider_pricing_nonce');
    $pricing_data = get_post_meta($post->ID, '_provider_pricing', true);
    $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();
?>
    <style>
        .pricing-meta-wrapper {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }

        .pricing-plan-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            transition: all 0.3s ease;
        }

        .pricing-plan-item:hover {
            border-color: #188ffe;
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.1);
        }

        .pricing-plan-item.recommended {
            border-color: #188ffe;
            background: linear-gradient(135deg, #f0f6fc 0%, #ffffff 100%);
        }

        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .plan-header h3 {
            margin: 0;
            font-size: 18px;
            color: #1d2327;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recommended-badge {
            background: #188ffe;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .plan-remove {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .plan-remove:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #1d2327;
            font-size: 14px;
        }

        .form-group input[type="text"],
        .form-group input[type="url"],
        .form-group textarea {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
            width: 100%;
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="url"]:focus,
        .form-group textarea:focus {
            border-color: #188ffe;
            outline: none;
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            font-family: monospace;
        }

        .form-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            cursor: pointer;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            padding: 12px;
            background: #f0f6fc;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .checkbox-wrapper:hover {
            background: #d0e7ff;
        }

        .checkbox-wrapper label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
        }

        .add-plan-btn {
            background: #188ffe;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            margin-top: 10px;
        }

        .add-plan-btn:hover {
            background: #135e96;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(34, 113, 177, 0.2);
        }

        .helper-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .url-input-wrapper {
            position: relative;
        }

        .url-input-wrapper input {
            padding-right: 40px;
        }

        .url-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }
    </style>

    <div class="pricing-meta-wrapper">
        <div id="pricing-plans-container">
            <?php foreach ($pricing_plans as $index => $plan): ?>
                <div class="pricing-plan-item <?php echo (isset($plan['is_recommended']) && $plan['is_recommended']) ? 'recommended' : ''; ?>">
                    <div class="plan-header">
                        <h3>
                            Plan <?php echo ($index + 1); ?>
                            <?php if (isset($plan['is_recommended']) && $plan['is_recommended']): ?>
                                <span class="recommended-badge">Recommended</span>
                            <?php endif; ?>
                        </h3>
                        <button type="button" class="plan-remove" onclick="removePlan(this)">
                            <i class="fa-solid fa-trash"></i> Remove
                        </button>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Plan Name:</label>
                            <input type="text" name="pricing_plans[<?php echo $index; ?>][title]"
                                value="<?php echo esc_attr($plan['title']); ?>"
                                placeholder="e.g., Professional" required>
                        </div>

                        <div class="form-group">
                            <label>Price:</label>
                            <input type="text" name="pricing_plans[<?php echo $index; ?>][price]"
                                value="<?php echo esc_attr($plan['price']); ?>"
                                placeholder="e.g., 15$/20GB" required>
                        </div>

                        <div class="form-group">
                            <label>Minimum:</label>
                            <input type="text" name="pricing_plans[<?php echo $index; ?>][min]"
                                value="<?php echo esc_attr($plan['min']); ?>"
                                placeholder="e.g., Min: 10GB" required>
                        </div>

                        <div class="form-group">
                            <label>Get Started URL:</label>
                            <div class="url-input-wrapper">
                                <input type="url" name="pricing_plans[<?php echo $index; ?>][get_started_url]"
                                    value="<?php echo esc_attr(isset($plan['get_started_url']) ? $plan['get_started_url'] : ''); ?>"
                                    placeholder="https://example.com/signup">
                                <i class="fa-solid fa-link url-icon"></i>
                            </div>
                            <span class="helper-text">URL for "Get Started" button (optional)</span>
                        </div>

                        <div class="form-group full-width">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="recommended_<?php echo $index; ?>"
                                    name="pricing_plans[<?php echo $index; ?>][is_recommended]"
                                    value="1" <?php checked(isset($plan['is_recommended']) && $plan['is_recommended']); ?>>
                                <label for="recommended_<?php echo $index; ?>">
                                    <i class="fa-solid fa-star"></i> Mark as Recommended Plan (hiển thị trong banner)
                                </label>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>Features (one per line):</label>
                            <textarea name="pricing_plans[<?php echo $index; ?>][features]" placeholder="10GB bandwidth&#10;Residential IPs&#10;Country targeting&#10;Email support&#10;API access"><?php echo esc_textarea(implode("\n", $plan['features'])); ?></textarea>
                            <span class="helper-text">Mỗi dòng là một feature</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="button" class="add-plan-btn" onclick="addPlan()">
            <i class="fa-solid fa-plus"></i> Add New Plan
        </button>
    </div>

    <script>
        let planIndex = <?php echo count($pricing_plans); ?>;

        function addPlan() {
            const container = document.getElementById('pricing-plans-container');
            const planHtml = `
                <div class="pricing-plan-item">
                    <div class="plan-header">
                        <h3>Plan ${planIndex + 1}</h3>
                        <button type="button" class="plan-remove" onclick="removePlan(this)">
                            <i class="fa-solid fa-trash"></i> Remove
                        </button>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Plan Name:</label>
                            <input type="text" name="pricing_plans[${planIndex}][title]" placeholder="e.g., Professional" required>
                        </div>
                        <div class="form-group">
                            <label>Price (only number, no $):</label>
                            <input type="text" name="pricing_plans[${planIndex}][price]" placeholder="e.g., 15$/20GB" required>
                        </div>
                        <div class="form-group">
                            <label>Minimum:</label>
                            <input type="text" name="pricing_plans[${planIndex}][min]" placeholder="e.g., Min: 10GB" required>
                        </div>
                        <div class="form-group">
                            <label>Get Started URL:</label>
                            <div class="url-input-wrapper">
                                <input type="url" name="pricing_plans[${planIndex}][get_started_url]" placeholder="https://example.com/signup">
                                <i class="fa-solid fa-link url-icon"></i>
                            </div>
                            <span class="helper-text">URL for "Get Started" button (optional)</span>
                        </div>
                        <div class="form-group full-width">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="recommended_${planIndex}" name="pricing_plans[${planIndex}][is_recommended]" value="1">
                                <label for="recommended_${planIndex}">
                                    <i class="fa-solid fa-star"></i> Mark as Recommended Plan
                                </label>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label>Features (one per line):</label>
                            <textarea name="pricing_plans[${planIndex}][features]" placeholder="10GB bandwidth&#10;Residential IPs&#10;Country targeting"></textarea>
                            <span class="helper-text">Mỗi dòng là một feature</span>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', planHtml);
            planIndex++;
        }

        function removePlan(button) {
            if (confirm('Are you sure you want to remove this plan?')) {
                button.closest('.pricing-plan-item').remove();
            }
        }
    </script>
<?php
}

function save_provider_pricing_metabox($post_id)
{
    if (!isset($_POST['provider_pricing_nonce']) || !wp_verify_nonce($_POST['provider_pricing_nonce'], 'provider_pricing_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (!should_show_provider_meta_boxes()) {
        return;
    }

    $pricing_plans = array();

    if (isset($_POST['pricing_plans']) && is_array($_POST['pricing_plans'])) {
        foreach ($_POST['pricing_plans'] as $plan) {
            if (!empty($plan['title']) && !empty($plan['price']) && !empty($plan['min'])) {
                // Xử lý features
                $features = explode("\n", wp_unslash($plan['features']));
                $features = array_map('sanitize_text_field', $features);
                $features = array_filter($features);

                $pricing_plans[] = array(
                    'title' => sanitize_text_field(wp_unslash($plan['title'])),
                    'price' => sanitize_text_field(wp_unslash($plan['price'])),
                    'min'   => sanitize_text_field(wp_unslash($plan['min'])),
                    'get_started_url' => esc_url_raw(wp_unslash($plan['get_started_url'])),
                    'features' => $features,
                    'is_recommended' => !empty($plan['is_recommended'])
                );
            }
        }
    }

    update_post_meta($post_id, '_provider_pricing', $pricing_plans);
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
            var itemIndex = <?php echo is_array($items) ? count($items) : 0; ?>;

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
                'desc'    => wp_kses_post(wp_unslash($item['desc']))
            );
        }
        update_post_meta($post_id, '_provider_perfect', $items);

    }
}
add_action('save_post', 'save_provider_perfect_metabox');

// ===================== FAQ META BOX (CHO CẢ BLOG & PROVIDER) =====================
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
    // ✅ BỎ CHECK - Cho phép hiển thị cho tất cả post types
    // if (!should_show_provider_meta_boxes()) {
    //     echo '<p>Chọn "Provider Review" để hiển thị.</p>';
    //     return;
    // }

    wp_nonce_field('provider_faq_nonce', 'provider_faq_nonce_field');

    $faqs = get_post_meta($post->ID, '_provider_faq', true);
    // Đảm bảo $faqs là array
    if (!is_array($faqs)) {
        $faqs = array();
    }
?>

    <style>
        .faq-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .faq-field {
            margin-bottom: 10px;
        }

        .faq-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .faq-field input,
        .faq-field textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .faq-item .remove-faq {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            float: right;
            font-size: 12px;
        }

        .faq-item .remove-faq:hover {
            background: #c82333;
        }
    </style>

    <div id="faq-items-container">
        <?php if (!empty($faqs)): ?>
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <button type="button" class="remove-faq" onclick="this.closest('.faq-item').remove()">✕ Remove</button>

                    <div class="faq-field">
                        <label>Question:</label>
                        <input type="text" name="provider_faq[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question'] ?? ''); ?>" placeholder="Enter your question here">
                    </div>

                    <div class="faq-field">
                        <label>Answer:</label>
                        <textarea name="provider_faq[<?php echo $index; ?>][answer]" rows="4" placeholder="Enter your answer here"><?php echo esc_textarea($faq['answer'] ?? ''); ?></textarea>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button type="button" class="button button-primary" id="add-faq-item">+ Add FAQ</button>

    <script>
        jQuery(document).ready(function($) {
            var faqIndex = <?php echo is_array($faqs) ? count($faqs) : 0; ?>;

            $('#add-faq-item').click(function() {
                var html = '<div class="faq-item">' +
                    '<button type="button" class="remove-faq" onclick="this.closest(\'.faq-item\').remove()">✕ Remove</button>' +
                    '<div class="faq-field"><label>Question:</label><input type="text" name="provider_faq[' + faqIndex + '][question]" placeholder="Enter your question here"></div>' +
                    '<div class="faq-field"><label>Answer:</label><textarea name="provider_faq[' + faqIndex + '][answer]" rows="4" placeholder="Enter your answer here"></textarea></div>' +
                    '</div>';

                $('#faq-items-container').append(html);
                faqIndex++;
            });
        });
    </script>
<?php
}

// ===================== FAQ META BOX (FIXED VERSION) =====================
function save_provider_faq_metabox($post_id)
{
    // Security checks
    if (
        !isset($_POST['provider_faq_nonce_field']) ||
        !wp_verify_nonce($_POST['provider_faq_nonce_field'], 'provider_faq_nonce')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // ✅ Xử lý lưu FAQ
    if (isset($_POST['provider_faq']) && is_array($_POST['provider_faq'])) {

        $faqs = array();

        foreach ($_POST['provider_faq'] as $faq) {
            $question = isset($faq['question']) ? stripslashes(trim($faq['question'])) : '';
            $answer = isset($faq['answer']) ? stripslashes(trim($faq['answer'])) : '';

            if (!empty($question) && !empty($answer)) {
                $faqs[] = array(
                    'question' => wp_kses_post($question),
                    'answer' => wp_kses_post($answer)
                );
            }
        }

        if (!empty($faqs)) {
            update_post_meta($post_id, '_provider_faq', $faqs);  
        } else {
            delete_post_meta($post_id, '_provider_faq');
        }
    } else {
        delete_post_meta($post_id, '_provider_faq');
    }
}
add_action('save_post', 'save_provider_faq_metabox');
