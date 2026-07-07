<?php

/**
 * Hero Section Custom Post Type & Meta Box
 * Add this to functions.php or create a new file: inc/hero-section.php
 */

// ===================== REGISTER HERO SECTION CPT =====================
function register_hero_section_cpt()
{
    $labels = array(
        'name' => 'Hero Sections',
        'singular_name' => 'Hero Section',
        'menu_name' => 'Hero Section',
        'add_new' => 'Add New Hero',
        'add_new_item' => 'Add New Hero Section',
        'edit_item' => 'Edit Hero Section',
        'new_item' => 'New Hero Section',
        'view_item' => 'View Hero Section',
        'search_items' => 'Search Hero Sections',
        'not_found' => 'No hero sections found',
        'not_found_in_trash' => 'No hero sections found in trash'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-star-filled',
        'supports' => array('title'),
        'has_archive' => false,
        'publicly_queryable' => false,
        'capability_type' => 'post',
    );

    register_post_type('hero_section', $args);
}
add_action('init', 'register_hero_section_cpt');

// ===================== HERO SECTION META BOX =====================
function add_hero_section_metabox()
{
    add_meta_box(
        'hero_section_meta',
        '🎯 Hero Section Content',
        'render_hero_section_metabox',
        'hero_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_hero_section_metabox');

function render_hero_section_metabox($post)
{
    wp_nonce_field('hero_section_nonce', 'hero_section_nonce_field');

    $data = get_post_meta($post->ID, '_hero_section_data', true);
    $data = $data ? maybe_unserialize($data) : array();

    // Default values
    $defaults = array(
        'tag_text' => '175M+ Residential Proxies – Trusted by 4000+ Clients',
        'main_title' => 'Your Trusted Guide to All Things Proxy',
        'description' => 'Make the right proxy decisions with our honest provider reviews, data-driven research, and in-depth educational content on everything related to proxy servers.',
        'btn1_text' => 'Get Started Free',
        'btn1_url' => '#',
        'btn2_text' => 'View Proxy Reviews',
        'btn2_url' => '/reviews',
        'stat1_icon' => 'fa-solid fa-circle-check',
        'stat1_text' => '99.9% Success Rate',
        'stat2_icon' => 'fa-solid fa-globe',
        'stat2_text' => '195 Countries',
        'stat3_icon' => 'fa-solid fa-headset',
        'stat3_text' => '24/7 Support',
        'hero_image' => 'https://static.vecteezy.com/system/resources/previews/019/804/587/original/modern-technology-world-map-globe-crop-out-png.png',
        'badge_text' => 'LIVE NETWORK',
        'metric1_label' => 'UPTIME',
        'metric1_value' => '99.9%',
        'metric2_label' => 'NODES',
        'metric2_value' => '175M+',
        'metric3_label' => 'LATENCY',
        'metric3_value' => '~120ms'
    );

    $data = wp_parse_args($data, $defaults);
?>

    <style>
        .hero-meta-wrapper {
            background: #f9f9f9;
            padding: 25px;
            border-radius: 12px;
        }

        .hero-section-group {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1d2327;
            margin: 0 0 20px 0;
            padding-bottom: 15px;
            border-bottom: 3px solid #0e88f9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
        }

        .form-field.full-width {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #1d2327;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-field input[type="text"],
        .form-field input[type="url"],
        .form-field textarea {
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
            width: 100%;
        }

        .form-field input:focus,
        .form-field textarea:focus {
            border-color: #0e88f9;
            outline: none;
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        }

        .form-field textarea {
            min-height: 100px;
            resize: vertical;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
        }

        .helper-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .icon-preview {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f0f6fc;
            border-radius: 8px;
            font-size: 20px;
            color: #0e88f9;
            margin-top: 8px;
        }

        .image-preview-wrapper {
            margin-top: 10px;
        }

        .image-preview-wrapper img {
            max-width: 300px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }

        .upload-btn {
            margin-top: 8px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .metric-item {
            background: linear-gradient(135deg, #f0f6fc 0%, #e3f2fd 100%);
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #0e88f9;
        }

        .save-reminder {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }
    </style>

    <div class="hero-meta-wrapper">
        <div class="save-reminder">
            💡 After editing, scroll to the right sidebar and click "<strong>Publish</strong>" button to save changes!
        </div>

        <!-- TOP TAG SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-tag"></i>
                Top Tag Banner
            </h3>
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>
                        <i class="dashicons dashicons-text"></i>
                        Tag Text:
                    </label>
                    <input type="text" name="hero_data[tag_text]" value="<?php echo esc_attr($data['tag_text']); ?>">
                    <span class="helper-text">Text hiển thị ở banner trên cùng</span>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-edit"></i>
                Main Content (Left Side)
            </h3>
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>
                        <i class="dashicons dashicons-heading"></i>
                        Main Title (H1):
                    </label>
                    <input type="text" name="hero_data[main_title]" value="<?php echo esc_attr($data['main_title']); ?>">
                </div>

                <div class="form-field full-width">
                    <label>
                        <i class="dashicons dashicons-text-page"></i>
                        Description:
                    </label>
                    <textarea name="hero_data[description]" rows="3"><?php echo esc_textarea($data['description']); ?></textarea>
                </div>
            </div>
        </div>

        <!-- BUTTONS SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-button"></i>
                Call-to-Action Buttons
            </h3>
            <div class="form-grid">
                <div class="form-field">
                    <label>Button 1 Text:</label>
                    <input type="text" name="hero_data[btn1_text]" value="<?php echo esc_attr($data['btn1_text']); ?>">
                </div>

                <div class="form-field">
                    <label>Button 1 URL:</label>
                    <input type="url" name="hero_data[btn1_url]" value="<?php echo esc_attr($data['btn1_url']); ?>">
                </div>

                <div class="form-field">
                    <label>Button 2 Text:</label>
                    <input type="text" name="hero_data[btn2_text]" value="<?php echo esc_attr($data['btn2_text']); ?>">
                </div>

                <div class="form-field">
                    <label>Button 2 URL:</label>
                    <input type="url" name="hero_data[btn2_url]" value="<?php echo esc_attr($data['btn2_url']); ?>">
                </div>
            </div>
        </div>

        <!-- STATS SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-chart-line"></i>
                Statistics (Bottom Left)
            </h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="form-field">
                        <label>Stat 1 Icon:</label>
                        <input type="text" name="hero_data[stat1_icon]" value="<?php echo esc_attr($data['stat1_icon']); ?>">
                        <div class="icon-preview"><i class="<?php echo esc_attr($data['stat1_icon']); ?>"></i></div>
                    </div>
                    <div class="form-field" style="margin-top: 15px;">
                        <label>Stat 1 Text:</label>
                        <input type="text" name="hero_data[stat1_text]" value="<?php echo esc_attr($data['stat1_text']); ?>">
                    </div>
                </div>

                <div class="stat-item">
                    <div class="form-field">
                        <label>Stat 2 Icon:</label>
                        <input type="text" name="hero_data[stat2_icon]" value="<?php echo esc_attr($data['stat2_icon']); ?>">
                        <div class="icon-preview"><i class="<?php echo esc_attr($data['stat2_icon']); ?>"></i></div>
                    </div>
                    <div class="form-field" style="margin-top: 15px;">
                        <label>Stat 2 Text:</label>
                        <input type="text" name="hero_data[stat2_text]" value="<?php echo esc_attr($data['stat2_text']); ?>">
                    </div>
                </div>

                <div class="stat-item">
                    <div class="form-field">
                        <label>Stat 3 Icon:</label>
                        <input type="text" name="hero_data[stat3_icon]" value="<?php echo esc_attr($data['stat3_icon']); ?>">
                        <div class="icon-preview"><i class="<?php echo esc_attr($data['stat3_icon']); ?>"></i></div>
                    </div>
                    <div class="form-field" style="margin-top: 15px;">
                        <label>Stat 3 Text:</label>
                        <input type="text" name="hero_data[stat3_text]" value="<?php echo esc_attr($data['stat3_text']); ?>">
                    </div>
                </div>
            </div>
            <span class="helper-text" style="margin-top: 10px; display: block;">
                Icon classes from Font Awesome: fa-solid fa-icon-name
            </span>
        </div>

        <!-- RIGHT SIDE IMAGE SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-format-image"></i>
                Hero Image (Right Side)
            </h3>
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>
                        <i class="dashicons dashicons-admin-media"></i>
                        Hero Image URL:
                    </label>
                    <input type="url" name="hero_data[hero_image]" value="<?php echo esc_attr($data['hero_image']); ?>" id="hero_image_url">
                    <button type="button" class="button upload-btn" id="upload_hero_image">Upload Image</button>
                    <div class="image-preview-wrapper">
                        <?php if (!empty($data['hero_image'])): ?>
                            <img src="<?php echo esc_url($data['hero_image']); ?>" alt="Hero Image">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-field full-width">
                    <label>Badge Text (Live Network):</label>
                    <input type="text" name="hero_data[badge_text]" value="<?php echo esc_attr($data['badge_text']); ?>">
                </div>
            </div>
        </div>

        <!-- METRICS SECTION -->
        <div class="hero-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-dashboard"></i>
                Bottom Metrics (Inside Image Card)
            </h3>
            <div class="metrics-grid">
                <div class="metric-item">
                    <div class="form-field">
                        <label>Metric 1 Label:</label>
                        <input type="text" name="hero_data[metric1_label]" value="<?php echo esc_attr($data['metric1_label']); ?>">
                    </div>
                    <div class="form-field" style="margin-top: 10px;">
                        <label>Metric 1 Value:</label>
                        <input type="text" name="hero_data[metric1_value]" value="<?php echo esc_attr($data['metric1_value']); ?>">
                    </div>
                </div>

                <div class="metric-item">
                    <div class="form-field">
                        <label>Metric 2 Label:</label>
                        <input type="text" name="hero_data[metric2_label]" value="<?php echo esc_attr($data['metric2_label']); ?>">
                    </div>
                    <div class="form-field" style="margin-top: 10px;">
                        <label>Metric 2 Value:</label>
                        <input type="text" name="hero_data[metric2_value]" value="<?php echo esc_attr($data['metric2_value']); ?>">
                    </div>
                </div>

                <div class="metric-item">
                    <div class="form-field">
                        <label>Metric 3 Label:</label>
                        <input type="text" name="hero_data[metric3_label]" value="<?php echo esc_attr($data['metric3_label']); ?>">
                    </div>
                    <div class="form-field" style="margin-top: 10px;">
                        <label>Metric 3 Value:</label>
                        <input type="text" name="hero_data[metric3_value]" value="<?php echo esc_attr($data['metric3_value']); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        jQuery(document).ready(function($) {
            // Image upload
            $('#upload_hero_image').click(function(e) {
                e.preventDefault();

                var frame = wp.media({
                    title: 'Select Hero Image',
                    button: {
                        text: 'Use this image'
                    },
                    multiple: false
                });

                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#hero_image_url').val(attachment.url);
                    $('.image-preview-wrapper').html('<img src="' + attachment.url + '" alt="Hero Image">');
                });

                frame.open();
            });
        });
    </script>
<?php
}

// ===================== SAVE META BOX DATA =====================
function save_hero_section_metabox($post_id)
{
    if (
        !isset($_POST['hero_section_nonce_field']) ||
        !wp_verify_nonce($_POST['hero_section_nonce_field'], 'hero_section_nonce')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (get_post_type($post_id) !== 'hero_section') return;

    if (!isset($_POST['hero_data'])) return;

    $hero_data = array(
        'tag_text'      => sanitize_text_field(wp_unslash($_POST['hero_data']['tag_text'])),
        'main_title'    => sanitize_text_field(wp_unslash($_POST['hero_data']['main_title'])),

        // TEXT DÀI → KHÔNG DÙNG sanitize_textarea_field
        'description'   => wp_kses_post(wp_unslash($_POST['hero_data']['description'])),

        'btn1_text'     => sanitize_text_field(wp_unslash($_POST['hero_data']['btn1_text'])),
        'btn1_url'      => esc_url_raw(wp_unslash($_POST['hero_data']['btn1_url'])),
        'btn2_text'     => sanitize_text_field(wp_unslash($_POST['hero_data']['btn2_text'])),
        'btn2_url'      => esc_url_raw(wp_unslash($_POST['hero_data']['btn2_url'])),

        'stat1_icon'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat1_icon'])),
        'stat1_text'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat1_text'])),
        'stat2_icon'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat2_icon'])),
        'stat2_text'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat2_text'])),
        'stat3_icon'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat3_icon'])),
        'stat3_text'    => sanitize_text_field(wp_unslash($_POST['hero_data']['stat3_text'])),

        'hero_image'    => esc_url_raw(wp_unslash($_POST['hero_data']['hero_image'])),
        'badge_text'    => sanitize_text_field(wp_unslash($_POST['hero_data']['badge_text'])),

        'metric1_label' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric1_label'])),
        'metric1_value' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric1_value'])),
        'metric2_label' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric2_label'])),
        'metric2_value' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric2_value'])),
        'metric3_label' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric3_label'])),
        'metric3_value' => sanitize_text_field(wp_unslash($_POST['hero_data']['metric3_value'])),
    );

    // ❌ KHÔNG maybe_serialize
    update_post_meta($post_id, '_hero_section_data', $hero_data);
}
add_action('save_post', 'save_hero_section_metabox');

// ===================== HELPER FUNCTION TO GET HERO DATA =====================
function get_hero_section_data()
{
    $args = array(
        'post_type' => 'hero_section',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $query->the_post();
        $data = get_post_meta(get_the_ID(), '_hero_section_data', true);
        wp_reset_postdata();
        return $data ? maybe_unserialize($data) : array();
    }

    return array();
}
