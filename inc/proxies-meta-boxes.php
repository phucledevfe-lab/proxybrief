<?php

/**
 * Proxies Meta Boxes - FULLY FIXED VERSION
 * ✅ Fix: Correct post ID handling
 * ✅ Add: Dofollow/Nofollow options for buttons
 * ✅ Fix: Dofollow = only "dofollow", Nofollow = "nofollow noopener"
 */

// ===================== HELPER FUNCTION =====================
function is_proxies_post($post_id = null)
{
    if (!$post_id) {
        global $post;
        $post_id = $post->ID ?? 0;
    }

    if (!$post_id) return false;

    $categories = get_the_category($post_id);
    if (empty($categories)) return false;

    $proxies_cat = get_category_by_slug('best');
    if (!$proxies_cat) return false;

    foreach ($categories as $cat) {
        if ($cat->term_id == $proxies_cat->term_id || $cat->parent == $proxies_cat->term_id) {
            return true;
        }
    }

    return false;
}

// ===================== HOME DISPLAY META BOX =====================
function add_proxies_home_display_metabox()
{
    add_meta_box(
        'proxies_home_display',
        '🏠 Home Page Display',
        'render_proxies_home_display_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_proxies_home_display_metabox');

function render_proxies_home_display_metabox($post)
{
    if (!is_proxies_post($post->ID)) {
        echo '<p>Chọn category "Proxies" để hiển thị các trường này.</p>';
        return;
    }

    wp_nonce_field('proxies_home_display_nonce', 'proxies_home_display_nonce_field');

    $data = get_post_meta($post->ID, '_proxies_home_display', true);
    $data = $data ? maybe_unserialize($data) : array();

    $home_title = isset($data['home_title']) ? $data['home_title'] : '';
    $home_description = isset($data['home_description']) ? $data['home_description'] : '';
    $text_lines = isset($data['text_lines']) ? $data['text_lines'] : array('');
    $badges = isset($data['badges']) ? $data['badges'] : array('');
    $icon = isset($data['icon']) ? $data['icon'] : '';
?>

    <style>
        .proxies-field {
            margin-bottom: 20px;
        }

        .proxies-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .proxies-field input[type="text"],
        .proxies-field textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .proxies-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .text-lines-container,
        .badges-container-dynamic {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .text-line-item,
        .badge-item {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .text-line-item input,
        .badge-item input {
            flex: 1;
        }

        .btn-remove-line,
        .btn-remove-badge {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-remove-line:hover,
        .btn-remove-badge:hover {
            background: #c82333;
        }

        .btn-add-line,
        .btn-add-badge {
            background: #188ffe;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }

        .btn-add-line:hover,
        .btn-add-badge:hover {
            background: #135e96;
        }

        .icon-input-wrapper {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .icon-preview {
            font-size: 32px;
            padding: 10px;
            background: #f0f6fc;
            border-radius: 8px;
            min-width: 60px;
            text-align: center;
        }

        .icon-input-wrapper input {
            flex: 1;
        }

        .post-id-indicator {
            background: #e7f3ff;
            border-left: 4px solid #188ffe;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 12px;
            font-weight: 600;
            color: #188ffe;
        }
    </style>

    <div class="post-id-indicator">
        📌 Editing Post ID: <?php echo $post->ID; ?> - "<?php echo esc_html(get_the_title($post->ID)); ?>"
    </div>

    <div class="proxies-field">
        <label>Title for Home Page:</label>
        <input type="text"
            name="proxies_home[home_title]"
            value="<?php echo esc_attr($home_title); ?>"
            placeholder="Enter title to display on homepage">
        <small style="color: #666; display: block; margin-top: 5px;">Tiêu đề hiển thị ở trang chủ</small>
    </div>

    <div class="proxies-field">
        <label>Description for Home Page:</label>
        <textarea name="proxies_home[home_description]" placeholder="Enter description for homepage"><?php echo esc_textarea($home_description); ?></textarea>
    </div>

    <div class="proxies-field">
        <label>Icon (FontAwesome class):</label>
        <div class="icon-input-wrapper">
            <div class="icon-preview" id="iconPreview">
                <?php if (!empty($icon)): ?>
                    <i class="<?php echo esc_attr($icon); ?>"></i>
                <?php else: ?>
                    <i class="fa-solid fa-gift"></i>
                <?php endif; ?>
            </div>
            <input type="text"
                id="iconInput"
                name="proxies_home[icon]"
                value="<?php echo esc_attr($icon); ?>"
                placeholder="fa-solid fa-gift"
                oninput="updateIconPreview(this.value)">
        </div>
        <small style="color: #666; display: block; margin-top: 5px;">
            Nhập class FontAwesome (ví dụ: fa-solid fa-gift).
            <a href="https://fontawesome.com/icons" target="_blank">Tìm icon tại đây</a>
        </small>
    </div>

    <div class="proxies-field">
        <label>Text Lines (Features/Benefits):</label>
        <div class="text-lines-container" id="textLinesContainer">
            <?php foreach ($text_lines as $index => $line): ?>
                <div class="text-line-item">
                    <input type="text" name="proxies_home[text_lines][]" value="<?php echo esc_attr($line); ?>" placeholder="Enter text line">
                    <button type="button" class="btn-remove-line" onclick="this.parentElement.remove()">✕ Remove</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn-add-line" onclick="addTextLine()">+ Add Line</button>
    </div>

    <div class="proxies-field">
        <label>Badges:</label>
        <div class="badges-container-dynamic" id="badgesContainer">
            <?php foreach ($badges as $index => $badge): ?>
                <div class="badge-item">
                    <input type="text" name="proxies_home[badges][]" value="<?php echo esc_attr($badge); ?>" placeholder="Enter badge name">
                    <button type="button" class="btn-remove-badge" onclick="this.parentElement.remove()">✕ Remove</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn-add-badge" onclick="addBadge()">+ Add Badge</button>
    </div>

    <script>
        function addTextLine() {
            const container = document.getElementById('textLinesContainer');
            const newLine = document.createElement('div');
            newLine.className = 'text-line-item';
            newLine.innerHTML = `
                <input type="text" name="proxies_home[text_lines][]" placeholder="Enter text line">
                <button type="button" class="btn-remove-line" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(newLine);
        }

        function addBadge() {
            const container = document.getElementById('badgesContainer');
            const newBadge = document.createElement('div');
            newBadge.className = 'badge-item';
            newBadge.innerHTML = `
                <input type="text" name="proxies_home[badges][]" placeholder="Enter badge name">
                <button type="button" class="btn-remove-badge" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(newBadge);
        }

        function updateIconPreview(iconClass) {
            const preview = document.getElementById('iconPreview');
            if (iconClass.trim() === '') {
                preview.innerHTML = '<i class="fa-solid fa-gift"></i>';
            } else {
                preview.innerHTML = '<i class="' + iconClass + '"></i>';
            }
        }
    </script>
<?php
}

function save_proxies_home_display_metabox($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['proxies_home_display_nonce_field']) ||
        !wp_verify_nonce($_POST['proxies_home_display_nonce_field'], 'proxies_home_display_nonce')
    ) {
        return;
    }

    if (!is_proxies_post($post_id)) {
        return;
    }

    if (isset($_POST['proxies_home'])) {
        $text_lines = array();
        if (isset($_POST['proxies_home']['text_lines']) && is_array($_POST['proxies_home']['text_lines'])) {
            $text_lines = array_map('sanitize_text_field', array_map('wp_unslash', $_POST['proxies_home']['text_lines']));
            $text_lines = array_filter($text_lines);
        }

        $badges = array();
        if (isset($_POST['proxies_home']['badges']) && is_array($_POST['proxies_home']['badges'])) {
            $badges = array_map('sanitize_text_field', array_map('wp_unslash', $_POST['proxies_home']['badges']));
            $badges = array_filter($badges);
        }

        $data = array(
            'home_title' => sanitize_text_field(wp_unslash($_POST['proxies_home']['home_title'])),
            'home_description' => sanitize_textarea_field(wp_unslash($_POST['proxies_home']['home_description'])),
            'icon' => sanitize_text_field(wp_unslash($_POST['proxies_home']['icon'])),
            'text_lines' => array_values($text_lines),
            'badges' => array_values($badges)
        );

        update_post_meta($post_id, '_proxies_home_display', $data);
        error_log("✅ Saved Home Display for Post ID: {$post_id}");
    }
}
add_action('save_post', 'save_proxies_home_display_metabox');

// ===================== PROVIDER BOXES META BOX =====================
function add_proxies_provider_boxes_metabox()
{
    add_meta_box(
        'proxies_provider_boxes',
        '📦 Provider Boxes (Shortcodes)',
        'render_proxies_provider_boxes_metabox',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_proxies_provider_boxes_metabox');

function render_proxies_provider_boxes_metabox($post)
{
    if (!is_proxies_post($post->ID)) {
        echo '<p>Chọn category "Proxies" để hiển thị.</p>';
        return;
    }

    wp_nonce_field('proxies_provider_boxes_nonce', 'proxies_provider_boxes_nonce_field');

    $boxes = get_post_meta($post->ID, '_proxies_provider_boxes', true);
    $boxes = $boxes ? maybe_unserialize($boxes) : array();
?>

    <style>
        .provider-box-item {
            background: #f9f9f9;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
        }

        .provider-box-item:hover {
            border-color: #188ffe;
        }

        .box-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ddd;
        }

        .box-header h3 {
            margin: 0;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .shortcode-display {
            background: #2271b1;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 13px;
            cursor: pointer;
        }

        .shortcode-display:hover {
            background: #135e96;
        }

        .btn-remove-box {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-remove-box:hover {
            background: #c82333;
        }

        .box-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .box-form-group {
            display: flex;
            flex-direction: column;
        }

        .box-form-group.full-width {
            grid-column: 1 / -1;
        }

        .box-form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .box-form-group input,
        .box-form-group textarea,
        .box-form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            width: 100%;
        }

        .box-form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .upload-logo-btn {
            margin-top: 8px;
            padding: 8px 16px;
            background: #188ffe;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .upload-logo-btn:hover {
            background: #135e96;
        }

        .logo-preview {
            max-width: 150px;
            margin-top: 10px;
        }

        .logo-preview img {
            max-width: 100%;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .features-inputs {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-add-box {
            background: #188ffe;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
        }

        .btn-add-box:hover {
            background: #135e96;
        }

        .post-id-indicator {
            background: #e7f3ff;
            border-left: 4px solid #188ffe;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 12px;
            font-weight: 600;
            color: #188ffe;
        }

        .link-rel-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .link-rel-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .link-rel-option input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .link-rel-option label {
            margin: 0 !important;
            cursor: pointer;
            font-weight: 500;
        }
    </style>

    <div class="post-id-indicator">
        📌 Editing Post ID: <?php echo $post->ID; ?> - "<?php echo esc_html(get_the_title($post->ID)); ?>"
    </div>

    <div id="providerBoxesContainer">
        <?php foreach ($boxes as $index => $box): ?>
            <div class="provider-box-item">
                <div class="box-header">
                    <h3>
                        Provider Box <?php echo ($index + 1); ?>
                        <span class="shortcode-display" onclick="copyToClipboard('[provider_box id=<?php echo $index; ?>]')" title="Click to copy">
                            [provider_box id=<?php echo $index; ?>]
                        </span>
                    </h3>
                    <button type="button" class="btn-remove-box" onclick="this.closest('.provider-box-item').remove()">
                        ✕ Remove
                    </button>
                </div>

                <div class="box-form-grid">
                    <div class="box-form-group full-width">
                        <label>Logo URL:</label>
                        <input type="url" name="provider_boxes[<?php echo $index; ?>][logo]" value="<?php echo esc_attr($box['logo'] ?? ''); ?>" placeholder="https://...">
                        <button type="button" class="upload-logo-btn" onclick="uploadProviderLogo(this, <?php echo $index; ?>)">Upload Logo</button>
                        <?php if (!empty($box['logo'])): ?>
                            <div class="logo-preview">
                                <img src="<?php echo esc_url($box['logo']); ?>" alt="Logo">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="box-form-group full-width">
                        <label>3 Tính năng nổi bật:</label>
                        <div class="features-inputs">
                            <input type="text" name="provider_boxes[<?php echo $index; ?>][features][]" value="<?php echo esc_attr($box['features'][0] ?? ''); ?>" placeholder="Feature 1">
                            <input type="text" name="provider_boxes[<?php echo $index; ?>][features][]" value="<?php echo esc_attr($box['features'][1] ?? ''); ?>" placeholder="Feature 2">
                            <input type="text" name="provider_boxes[<?php echo $index; ?>][features][]" value="<?php echo esc_attr($box['features'][2] ?? ''); ?>" placeholder="Feature 3">
                        </div>
                    </div>

                    <div class="box-form-group full-width">
                        <label>Điểm đặc biệt (mỗi dòng 1 điểm):</label>
                        <textarea name="provider_boxes[<?php echo $index; ?>][special_points]" placeholder="• Proxy pool: 115 million&#10;• Protocols: HTTP, HTTPS"><?php echo esc_textarea($box['special_points'] ?? ''); ?></textarea>
                    </div>

                    <div class="box-form-group">
                        <label>Button Title:</label>
                        <input type="text" name="provider_boxes[<?php echo $index; ?>][button_title]" value="<?php echo esc_attr($box['button_title'] ?? ''); ?>" placeholder="Learn More">
                    </div>

                    <div class="box-form-group">
                        <label>Button URL:</label>
                        <input type="url" name="provider_boxes[<?php echo $index; ?>][button_url]" value="<?php echo esc_attr($box['button_url'] ?? ''); ?>" placeholder="https://...">
                    </div>

                    <div class="box-form-group full-width">
                        <label>Link Relationship (SEO):</label>
                        <div class="link-rel-group">
                            <div class="link-rel-option">
                                <input type="radio"
                                    id="rel_nofollow_<?php echo $index; ?>"
                                    name="provider_boxes[<?php echo $index; ?>][link_rel]"
                                    value="nofollow"
                                    <?php checked(($box['link_rel'] ?? 'nofollow'), 'nofollow'); ?>>
                                <label for="rel_nofollow_<?php echo $index; ?>">🚫 Nofollow (không truyền link juice)</label>
                            </div>
                            <div class="link-rel-option">
                                <input type="radio"
                                    id="rel_dofollow_<?php echo $index; ?>"
                                    name="provider_boxes[<?php echo $index; ?>][link_rel]"
                                    value="dofollow"
                                    <?php checked(($box['link_rel'] ?? 'nofollow'), 'dofollow'); ?>>
                                <label for="rel_dofollow_<?php echo $index; ?>">✅ Dofollow (truyền link juice)</label>
                            </div>
                        </div>
                        <small style="color: #666; margin-top: 8px; display: block;">
                            Chọn "Dofollow" cho link quan trọng, "Nofollow" cho link affiliate/quảng cáo
                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="btn-add-box" onclick="addProviderBox()">+ Add Provider Box</button>

    <script>
        let boxIndex = <?php echo count($boxes); ?>;

        function addProviderBox() {
            const container = document.getElementById('providerBoxesContainer');
            const html = `
                <div class="provider-box-item">
                    <div class="box-header">
                        <h3>
                            Provider Box ${boxIndex + 1}
                            <span class="shortcode-display" onclick="copyToClipboard('[provider_box id=${boxIndex}]')" title="Click to copy">
                                [provider_box id=${boxIndex}]
                            </span>
                        </h3>
                        <button type="button" class="btn-remove-box" onclick="this.closest('.provider-box-item').remove()">
                            ✕ Remove
                        </button>
                    </div>

                    <div class="box-form-grid">
                        <div class="box-form-group full-width">
                            <label>Logo URL:</label>
                            <input type="url" name="provider_boxes[${boxIndex}][logo]" placeholder="https://...">
                            <button type="button" class="upload-logo-btn" onclick="uploadProviderLogo(this, ${boxIndex})">Upload Logo</button>
                        </div>

                        <div class="box-form-group full-width">
                            <label>3 Tính năng nổi bật:</label>
                            <div class="features-inputs">
                                <input type="text" name="provider_boxes[${boxIndex}][features][]" placeholder="Feature 1">
                                <input type="text" name="provider_boxes[${boxIndex}][features][]" placeholder="Feature 2">
                                <input type="text" name="provider_boxes[${boxIndex}][features][]" placeholder="Feature 3">
                            </div>
                        </div>

                        <div class="box-form-group full-width">
                            <label>Điểm đặc biệt (mỗi dòng 1 điểm):</label>
                            <textarea name="provider_boxes[${boxIndex}][special_points]" placeholder="• Proxy pool: 115 million&#10;• Protocols: HTTP, HTTPS"></textarea>
                        </div>

                        <div class="box-form-group">
                            <label>Button Title:</label>
                            <input type="text" name="provider_boxes[${boxIndex}][button_title]" placeholder="Learn More">
                        </div>

                        <div class="box-form-group">
                            <label>Button URL:</label>
                            <input type="url" name="provider_boxes[${boxIndex}][button_url]" placeholder="https://...">
                        </div>

                        <div class="box-form-group full-width">
                            <label>Link Relationship (SEO):</label>
                            <div class="link-rel-group">
                                <div class="link-rel-option">
                                    <input type="radio" id="rel_nofollow_${boxIndex}" name="provider_boxes[${boxIndex}][link_rel]" value="nofollow" checked>
                                    <label for="rel_nofollow_${boxIndex}">🚫 Nofollow</label>
                                </div>
                                <div class="link-rel-option">
                                    <input type="radio" id="rel_dofollow_${boxIndex}" name="provider_boxes[${boxIndex}][link_rel]" value="dofollow">
                                    <label for="rel_dofollow_${boxIndex}">✅ Dofollow</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            boxIndex++;
        }

        function uploadProviderLogo(button, index) {
            const frame = wp.media({
                title: 'Select Logo',
                button: {
                    text: 'Use this logo'
                },
                multiple: false
            });

            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                const input = button.previousElementSibling;
                input.value = attachment.url;

                const oldPreview = button.nextElementSibling;
                if (oldPreview && oldPreview.classList.contains('logo-preview')) {
                    oldPreview.remove();
                }

                button.insertAdjacentHTML('afterend', `
                    <div class="logo-preview">
                        <img src="${attachment.url}" alt="Logo">
                    </div>
                `);
            });

            frame.open();
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Shortcode copied to clipboard!');
            });
        }
    </script>
<?php
}

function save_proxies_provider_boxes_metabox($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['proxies_provider_boxes_nonce_field']) ||
        !wp_verify_nonce($_POST['proxies_provider_boxes_nonce_field'], 'proxies_provider_boxes_nonce')
    ) {
        return;
    }

    if (!is_proxies_post($post_id)) {
        return;
    }

    if (isset($_POST['provider_boxes'])) {
        $boxes = array();

        foreach ($_POST['provider_boxes'] as $box) {
            $features = array();
            if (isset($box['features']) && is_array($box['features'])) {
                $features = array_map('sanitize_text_field', array_map('wp_unslash', $box['features']));
            }

            $boxes[] = array(
                'logo' => esc_url_raw(wp_unslash($box['logo'])),
                'features' => $features,
                'special_points' => sanitize_textarea_field(wp_unslash($box['special_points'])),
                'button_title' => sanitize_text_field(wp_unslash($box['button_title'])),
                'button_url' => esc_url_raw(wp_unslash($box['button_url'])),
                'link_rel' => sanitize_text_field(wp_unslash($box['link_rel'] ?? 'nofollow'))
            );
        }

        update_post_meta($post_id, '_proxies_provider_boxes', $boxes);
        error_log("✅ Saved Provider Boxes for Post ID: {$post_id}");
    }
}
add_action('save_post', 'save_proxies_provider_boxes_metabox');

// ===================== SHORTCODE HANDLER =====================
function proxies_provider_box_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'id' => 0
    ), $atts);

    global $post;
    $boxes = get_post_meta($post->ID, '_proxies_provider_boxes', true);
    $boxes = $boxes ? maybe_unserialize($boxes) : array();

    $box_id = intval($atts['id']);

    if (!isset($boxes[$box_id])) {
        return '<p style="color: red;">Provider box not found!</p>';
    }

    $box = $boxes[$box_id];

    $is_dofollow = isset($box['link_rel']) && $box['link_rel'] === 'dofollow';

    if ($is_dofollow) {
        $rel_attr = 'dofollow';
        $target_attr = ' target="_blank"'; // vẫn mở tab mới
    } else {
        $rel_attr = 'nofollow noopener';
        $target_attr = ' target="_blank"';
    }


    ob_start();
?>
    <div class="provider-box-content" style="
            padding: 0;
            margin: 30px 0;
            overflow: hidden;
        ">
        <div style="display: flex; gap: 0; align-items: stretch; flex-wrap: wrap;">
            <?php if (!empty($box['logo'])): ?>
                <div style="
                        flex: 0 0 30%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border: 1px solid;
                        border-color: #99999980;
                        border-radius: 20px;
                    ">
                    <img src="<?php echo esc_url($box['logo']); ?>"
                        alt="Logo"
                        style="
                                max-width: 100%;
                                width: 100%;
                                max-height: 200px;
                                object-fit: contain;
                                display: block;
                            ">
                </div>
            <?php endif; ?>

            <div style="flex: 0 0 70%; padding: 20px; display: flex; flex-direction: column; justify-content: center;">
                <?php if (!empty($box['features'])): ?>
                    <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
                        <?php foreach (array_filter($box['features']) as $feature): ?>
                            <span style="
                                    background: #e3f2fd;
                                    padding: 8px 16px;
                                    border-radius: 20px;
                                    font-size: 14px;
                                    color: #1976d2;
                                    font-weight: 500;
                                    border: 1px solid #bbdefb;
                                ">
                                <?php echo esc_html($feature); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($box['special_points'])): ?>
                    <div style="
                            margin-bottom: 15px;
                            line-height: 1.8;
                            color: #333;
                            font-size: 15px;
                        ">
                        <?php
                        $points = explode("\n", $box['special_points']);
                        foreach ($points as $point) {
                            $point = trim($point);
                            if (!empty($point)) {
                                echo '<div style="margin-bottom: 8px;">';
                                echo '<i class="fa-regular fa-circle-check" style="color: #28a745; margin-right: 8px;"></i>';
                                echo esc_html($point);
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($box['button_title']) && !empty($box['button_url'])): ?>
                    <a href="<?php echo esc_url($box['button_url']); ?>"
                        <?php echo $target_attr; ?>
                        <?php if (!empty($rel_attr)) : ?>
                        rel="<?php echo esc_attr($rel_attr); ?>"
                        <?php endif; ?>
                        style="
        display: inline-block;
        background: #ffd700;
        color: white;
        padding: 14px 32px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        align-self: flex-start;
   ">
                        <?php echo esc_html($box['button_title']); ?>
                    </a>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            .provider-box-content>div {
                flex-direction: column !important;
            }

            .provider-box-content>div>div {
                flex: 0 0 100% !important;
                border-right: none !important;
                border-bottom: 1px solid #e9ecef;
            }

            .provider-box-content>div>div:last-child {
                border-bottom: none !important;
            }
        }
    </style>
<?php
    return ob_get_clean();
}
add_shortcode('provider_box', 'proxies_provider_box_shortcode');


// ===================== HOME DISPLAY ORDER META BOX =====================

function add_proxies_home_order_metabox()
{
    add_meta_box(
        'proxies_home_order',
        '🏠 Home Display Order',
        'render_proxies_home_order_metabox',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'add_proxies_home_order_metabox');

function render_proxies_home_order_metabox($post)
{
    if (!is_proxies_post($post->ID)) {
        echo '<p style="color: #999;">Only for Proxies category posts</p>';
        return;
    }

    wp_nonce_field('proxies_home_order_nonce', 'proxies_home_order_nonce_field');

    $current_post_id = $post->ID;
    $current_order = get_post_meta($current_post_id, '_proxies_home_order', true);
    $is_enabled = !empty($current_order);

    $current_slots = get_proxies_home_slots_safe($current_post_id);
?>
    <style>
        .home-order-box {
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .order-checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .order-checkbox-wrap:hover {
            border-color: #188ffe;
        }

        .order-checkbox-wrap input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .order-checkbox-wrap label {
            margin: 0;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .order-select-wrap {
            margin-top: 10px;
        }

        .order-select-wrap label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .order-select-wrap select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #188ffe;
            background: white;
        }

        .order-select-wrap select:disabled {
            background: #f5f5f5;
            color: #999;
            cursor: not-allowed;
        }

        .order-info {
            margin-top: 15px;
            padding: 12px;
            background: #e7f3ff;
            border-left: 4px solid #188ffe;
            border-radius: 4px;
            font-size: 12px;
            line-height: 1.6;
        }

        .order-info strong {
            color: #188ffe;
        }

        .current-slots {
            margin-top: 10px;
            padding: 10px;
            background: white;
            border-radius: 6px;
            font-size: 12px;
        }

        .slot-item {
            padding: 6px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .slot-item:last-child {
            border-bottom: none;
        }

        .slot-number {
            font-weight: 700;
            color: #188ffe;
            background: #e7f3ff;
            padding: 4px 10px;
            border-radius: 4px;
            min-width: 30px;
            text-align: center;
        }

        .slot-title {
            flex: 1;
            margin-left: 10px;
            color: #333;
        }

        .slot-current {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding-left: 8px;
        }
    </style>

    <div class="home-order-box">
        <div class="order-checkbox-wrap">
            <input type="checkbox"
                id="enable_home_display"
                name="enable_home_display"
                value="1"
                <?php checked($is_enabled); ?>
                onchange="toggleOrderSelect(this)">
            <label for="enable_home_display">
                📌 Display on Home
            </label>
        </div>

        <div class="order-select-wrap">
            <label for="home_order_position">Display Position:</label>
            <select id="home_order_position"
                name="home_order_position"
                <?php echo !$is_enabled ? 'disabled' : ''; ?>>
                <option value="">-- Select Position --</option>
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php selected($current_order, $i); ?>>
                        Position <?php echo $i; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="order-info">
            <strong>ℹ️ How it works:</strong><br>
            • Check "Display on Home" to enable<br>
            • Select position 1-6<br>
            • Only 6 posts can be displayed<br>
            • Unchecked posts won't show on home
        </div>

        <?php if (!empty($current_slots)): ?>
            <div class="current-slots">
                <strong>📋 Current Home Slots:</strong>
                <?php foreach ($current_slots as $slot): ?>
                    <div class="slot-item <?php echo ($slot['id'] == $current_post_id) ? 'slot-current' : ''; ?>">
                        <span class="slot-number"><?php echo $slot['order']; ?></span>
                        <span class="slot-title"><?php echo esc_html($slot['title']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleOrderSelect(checkbox) {
            const select = document.getElementById('home_order_position');
            select.disabled = !checkbox.checked;

            if (!checkbox.checked) {
                select.value = '';
            }
        }
    </script>
<?php
}

function save_proxies_home_order_metabox($post_id)
{
    if (
        !isset($_POST['proxies_home_order_nonce_field']) ||
        !wp_verify_nonce($_POST['proxies_home_order_nonce_field'], 'proxies_home_order_nonce') ||
        !is_proxies_post($post_id)
    ) {
        return;
    }

    if (isset($_POST['enable_home_display']) && !empty($_POST['home_order_position'])) {
        $order = intval($_POST['home_order_position']);

        $existing_post = get_post_by_home_order_safe($order, $post_id);

        if ($existing_post && $existing_post != $post_id) {
            delete_post_meta($existing_post, '_proxies_home_order');
        }

        update_post_meta($post_id, '_proxies_home_order', $order);
    } else {
        delete_post_meta($post_id, '_proxies_home_order');
    }
}
add_action('save_post', 'save_proxies_home_order_metabox');

function get_post_by_home_order_safe($order, $exclude_post_id = 0)
{
    global $wpdb;

    $sql = $wpdb->prepare(
        "SELECT p.ID 
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
        INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
        INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
        WHERE p.post_status = 'publish'
        AND p.post_type = 'post'
        AND pm.meta_key = '_proxies_home_order'
        AND pm.meta_value = %d
        AND t.slug = 'best'
        AND p.ID != %d
        LIMIT 1",
        $order,
        $exclude_post_id
    );

    $result = $wpdb->get_var($sql);

    return $result ? intval($result) : null;
}

function get_proxies_home_slots_safe($current_post_id = 0)
{
    global $wpdb;

    $sql = "SELECT p.ID, p.post_title, pm.meta_value as display_order
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
            INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
            WHERE p.post_status = 'publish'
            AND p.post_type = 'post'
            AND pm.meta_key = '_proxies_home_order'
            AND t.slug = 'best'
            ORDER BY CAST(pm.meta_value AS UNSIGNED) ASC
            LIMIT 6";

    $results = $wpdb->get_results($sql);

    $slots = array();
    if ($results) {
        foreach ($results as $row) {
            $slots[] = array(
                'id' => intval($row->ID),
                'title' => $row->post_title,
                'order' => intval($row->display_order)
            );
        }
    }

    return $slots;
}

function get_proxies_home_slots()
{
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'meta_key' => '_proxies_home_order',
        'orderby' => 'meta_value_num',
        'order' => 'ASC',
        'category_name' => 'best'
    );

    $query = new WP_Query($args);
    $slots = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $slots[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'order' => get_post_meta(get_the_ID(), '_proxies_home_order', true)
            );
        }
        wp_reset_postdata();
    }

    return $slots;
}

function get_proxies_for_home_display()
{
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 6,
        'meta_key' => '_proxies_home_order',
        'orderby' => 'meta_value_num',
        'order' => 'ASC',
        'category_name' => 'best'
    );

    $query = new WP_Query($args);
    $proxies = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $data = get_post_meta(get_the_ID(), '_proxies_home_display', true);
            $data = $data ? maybe_unserialize($data) : array();

            $proxies[] = array(
                'id' => get_the_ID(),
                'title' => isset($data['home_title']) ? $data['home_title'] : get_the_title(),
                'description' => isset($data['home_description']) ? $data['home_description'] : '',
                'icon' => isset($data['icon']) ? $data['icon'] : 'fa-solid fa-gift',
                'text_lines' => isset($data['text_lines']) ? $data['text_lines'] : array(),
                'badges' => isset($data['badges']) ? $data['badges'] : array(),
                'link' => get_permalink(),
                'order' => get_post_meta(get_the_ID(), '_proxies_home_order', true)
            );
        }
        wp_reset_postdata();
    }

    return $proxies;
}

function add_proxies_home_order_column($columns)
{
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['home_order'] = '🏠 Home';
        }
    }
    return $new_columns;
}
add_filter('manage_posts_columns', 'add_proxies_home_order_column');

function display_proxies_home_order_column($column, $post_id)
{
    if ($column === 'home_order' && is_proxies_post($post_id)) {
        $order = get_post_meta($post_id, '_proxies_home_order', true);
        $nonce = wp_create_nonce('quick_edit_order_' . $post_id);

        echo '<div class="home-order-inline-edit" data-post-id="' . $post_id . '" data-nonce="' . $nonce . '">';

        if (!empty($order)) {
            echo '<input type="number" 
                    class="order-input-inline" 
                    value="' . esc_attr($order) . '" 
                    min="1" 
                    step="1"
                    data-original="' . esc_attr($order) . '"
                    style="
                        width: 60px;
                        padding: 6px;
                        text-align: center;
                        border: 2px solid #188ffe;
                        border-radius: 6px;
                        font-weight: 700;
                        font-size: 14px;
                        color: #188ffe;
                        background: #e7f3ff;
                    ">';
            echo '<button class="btn-remove-order" 
                    style="
                        margin-left: 5px;
                        padding: 4px 8px;
                        background: #dc3545;
                        color: white;
                        border: none;
                        border-radius: 4px;
                        cursor: pointer;
                        font-size: 11px;
                    ">✕</button>';
        } else {
            echo '<button class="btn-add-order" 
                    style="
                        padding: 6px 12px;
                        background: #188ffe;
                        color: white;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        font-size: 12px;
                        font-weight: 600;
                    ">+ Add</button>';
        }

        echo '</div>';
    }
}
add_action('manage_posts_custom_column', 'display_proxies_home_order_column', 10, 2);

function make_home_order_column_sortable($columns)
{
    $columns['home_order'] = 'home_order';
    return $columns;
}
add_filter('manage_edit-post_sortable_columns', 'make_home_order_column_sortable');

function home_order_column_orderby($query)
{
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ($query->get('orderby') === 'home_order') {
        $query->set('meta_key', '_proxies_home_order');
        $query->set('orderby', 'meta_value_num');
    }
}
add_action('pre_get_posts', 'home_order_column_orderby');

function add_home_order_inline_edit_script()
{
    global $pagenow;
    if ($pagenow !== 'edit.php') return;

?>
    <script>
        jQuery(document).ready(function($) {
            $(document).on('change', '.order-input-inline', function() {
                var $input = $(this);
                var $wrapper = $input.closest('.home-order-inline-edit');
                var postId = $wrapper.data('post-id');
                var nonce = $wrapper.data('nonce');
                var newOrder = $input.val();
                var originalOrder = $input.data('original');

                if (newOrder === originalOrder) return;

                $wrapper.css('opacity', '0.5');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'update_proxies_home_order',
                        post_id: postId,
                        order: newOrder,
                        nonce: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            $input.data('original', newOrder);
                            $input.css('border-color', '#28a745');
                            setTimeout(function() {
                                $input.css('border-color', '#188ffe');
                            }, 1000);
                        } else {
                            alert('Error: ' + (response.data || 'Unknown error'));
                            $input.val(originalOrder);
                        }
                    },
                    error: function() {
                        alert('Failed to update order');
                        $input.val(originalOrder);
                    },
                    complete: function() {
                        $wrapper.css('opacity', '1');
                    }
                });
            });

            $(document).on('click', '.btn-add-order', function() {
                var $btn = $(this);
                var $wrapper = $btn.closest('.home-order-inline-edit');
                var postId = $wrapper.data('post-id');
                var nonce = $wrapper.data('nonce');
                var newOrder = prompt('Enter display order (1-6):');

                if (!newOrder || isNaN(newOrder) || newOrder < 1) {
                    return;
                }

                $wrapper.css('opacity', '0.5');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'update_proxies_home_order',
                        post_id: postId,
                        order: newOrder,
                        nonce: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + (response.data || 'Unknown error'));
                        }
                    },
                    error: function() {
                        alert('Failed to add order');
                    },
                    complete: function() {
                        $wrapper.css('opacity', '1');
                    }
                });
            });

            $(document).on('click', '.btn-remove-order', function() {
                if (!confirm('Remove from home display?')) return;

                var $btn = $(this);
                var $wrapper = $btn.closest('.home-order-inline-edit');
                var postId = $wrapper.data('post-id');
                var nonce = $wrapper.data('nonce');

                $wrapper.css('opacity', '0.5');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'remove_proxies_home_order',
                        post_id: postId,
                        nonce: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + (response.data || 'Unknown error'));
                        }
                    },
                    error: function() {
                        alert('Failed to remove order');
                    },
                    complete: function() {
                        $wrapper.css('opacity', '1');
                    }
                });
            });
        });
    </script>
    <style>
        .order-input-inline:hover {
            border-color: #135e96 !important;
        }

        .btn-remove-order:hover {
            background: #c82333 !important;
        }

        .btn-add-order:hover {
            background: #135e96 !important;
        }
    </style>
<?php
}
add_action('admin_footer', 'add_home_order_inline_edit_script');

function ajax_update_proxies_home_order()
{
    $post_id = intval($_POST['post_id']);
    $nonce = $_POST['nonce'];

    if (!wp_verify_nonce($nonce, 'quick_edit_order_' . $post_id)) {
        wp_send_json_error('Invalid nonce');
    }

    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error('Permission denied');
    }

    $order = intval($_POST['order']);

    if ($order < 1) {
        wp_send_json_error('Order must be >= 1');
    }

    update_post_meta($post_id, '_proxies_home_order', $order);

    wp_send_json_success(array(
        'post_id' => $post_id,
        'order' => $order
    ));
}
add_action('wp_ajax_update_proxies_home_order', 'ajax_update_proxies_home_order');

function ajax_remove_proxies_home_order()
{
    $post_id = intval($_POST['post_id']);
    $nonce = $_POST['nonce'];

    if (!wp_verify_nonce($nonce, 'quick_edit_order_' . $post_id)) {
        wp_send_json_error('Invalid nonce');
    }

    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error('Permission denied');
    }

    delete_post_meta($post_id, '_proxies_home_order');

    wp_send_json_success(array(
        'post_id' => $post_id
    ));
}
add_action('wp_ajax_remove_proxies_home_order', 'ajax_remove_proxies_home_order');
