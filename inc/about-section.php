<?php

/**
 * About Section Custom Post Type
 * File: inc/about-section.php
 */

// ===================== REGISTER CPT ABOUT SECTION =====================
function register_about_section_cpt()
{
    register_post_type('about_section', array(
        'labels' => array(
            'name' => 'About Section',
            'singular_name' => 'About Section',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New About Section',
            'edit_item' => 'Edit About Section',
            'view_item' => 'View About Section',
        ),
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-info-outline',
        'supports' => array('title'),
        'has_archive' => false,
        'publicly_queryable' => false,
        'show_in_menu' => true,
        'menu_position' => 25,
    ));
}
add_action('init', 'register_about_section_cpt');

// ===================== ENQUEUE MEDIA UPLOADER =====================
function about_section_enqueue_media()
{
    global $post_type;
    if ('about_section' === $post_type) {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'about_section_enqueue_media');

// ===================== META BOXES =====================
function add_about_section_meta_boxes()
{
    add_meta_box(
        'about_section_content',
        '📝 About Section Content',
        'render_about_section_content_meta_box',
        'about_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_about_section_meta_boxes');

// ===================== RENDER META BOX =====================
function render_about_section_content_meta_box($post)
{
    wp_nonce_field('save_about_section_meta', 'about_section_nonce');

    $data = get_post_meta($post->ID, '_about_section_data', true);
    $data = $data ? maybe_unserialize($data) : array();

    // Default values
    $defaults = array(
        'main_title' => 'Smart Proxy Management, Made Effortless',
        'description' => 'Configure, rotate, and monitor up to 20,000 ports in one place. Set auto-refresh, manage proxies by location, and track every connection in real time - all from a secure, unified dashboard.',
        'feature1' => 'Optimize Every Port In Seconds',
        'feature2' => 'Geo-Based Port & Session Control',
        'feature3' => 'Built-In Auto-Refresh & Rotation',
        'btn_text' => 'Go to About Us',
        'btn_url' => '#',
        'image' => ''
    );

    $data = wp_parse_args($data, $defaults);
?>

    <style>
        .about-meta-box {
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
        }

        .about-field {
            margin-bottom: 20px;
        }

        .about-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        .about-field input[type="text"],
        .about-field input[type="url"],
        .about-field textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        .about-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .about-field small {
            display: block;
            margin-top: 4px;
            color: #6b7280;
            font-size: 13px;
        }

        .about-image-upload {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .about-image-preview {
            flex-shrink: 0;
        }

        .about-image-preview img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
        }

        .about-image-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-upload,
        .btn-remove {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-upload {
            background: #449df0;
            color: white;
        }

        .btn-upload:hover {
            background: #3285d1;
        }

        .btn-remove {
            background: #ef4444;
            color: white;
        }

        .btn-remove:hover {
            background: #dc2626;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        @media (max-width: 1200px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="about-meta-box">
        <!-- Main Title -->
        <div class="about-field">
            <label>📌 Main Title</label>
            <input type="text"
                name="about_main_title"
                value="<?php echo esc_attr($data['main_title']); ?>"
                placeholder="e.g., Smart Proxy Management, Made Effortless">
            <small>Main headline for the About section</small>
        </div>

        <!-- Description -->
        <div class="about-field">
            <label>📄 Description</label>
            <textarea name="about_description"
                placeholder="Enter detailed description..."><?php echo esc_textarea($data['description']); ?></textarea>
            <small>Detailed description (supports line breaks)</small>
        </div>

        <!-- Features (3 items) -->
        <div class="about-field">
            <label>⭐ Features (3 items with checkmark icons)</label>
            <div class="features-grid">
                <div>
                    <input type="text"
                        name="about_feature1"
                        value="<?php echo esc_attr($data['feature1']); ?>"
                        placeholder="Feature 1">
                </div>
                <div>
                    <input type="text"
                        name="about_feature2"
                        value="<?php echo esc_attr($data['feature2']); ?>"
                        placeholder="Feature 2">
                </div>
                <div>
                    <input type="text"
                        name="about_feature3"
                        value="<?php echo esc_attr($data['feature3']); ?>"
                        placeholder="Feature 3">
                </div>
            </div>
            <small>3 key features with checkmark icons</small>
        </div>

        <!-- Button -->
        <div class="about-field">
            <label>🔗 Button Text</label>
            <input type="text"
                name="about_btn_text"
                value="<?php echo esc_attr($data['btn_text']); ?>"
                placeholder="e.g., Go to About Us">
        </div>

        <div class="about-field">
            <label>🔗 Button URL</label>
            <input type="url"
                name="about_btn_url"
                value="<?php echo esc_url($data['btn_url']); ?>"
                placeholder="https://...">
            <small>Link destination for the button</small>
        </div>

        <!-- Image Upload -->
        <div class="about-field">
            <label>🖼️ Dashboard Image (Right Side)</label>
            <div class="about-image-upload">
                <div class="about-image-preview">
                    <?php if (!empty($data['image'])): ?>
                        <img src="<?php echo esc_url($data['image']); ?>"
                            id="about_image_preview"
                            alt="Preview">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/400x300?text=No+Image"
                            id="about_image_preview"
                            alt="No image">
                    <?php endif; ?>
                </div>

                <div class="about-image-buttons">
                    <button type="button" class="btn-upload" id="about_upload_image_btn">
                        📤 Upload Image
                    </button>
                    <button type="button" class="btn-remove" id="about_remove_image_btn">
                        🗑️ Remove Image
                    </button>
                    <small>Recommended: 800x600px dashboard screenshot</small>
                </div>

                <input type="hidden"
                    name="about_image"
                    id="about_image_url"
                    value="<?php echo esc_url($data['image']); ?>">
            </div>
        </div>
    </div>

    <script>
        jQuery(document).ready(function($) {
            var frame;

            // Upload Image Button
            $('#about_upload_image_btn').on('click', function(e) {
                e.preventDefault();

                // If the media frame already exists, reopen it.
                if (frame) {
                    frame.open();
                    return;
                }

                // Create a new media frame
                frame = wp.media({
                    title: 'Select or Upload Dashboard Image',
                    button: {
                        text: 'Use this image'
                    },
                    multiple: false,
                    library: {
                        type: 'image'
                    }
                });

                // When an image is selected in the media frame
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();

                    // Update hidden input
                    $('#about_image_url').val(attachment.url);

                    // Update preview image
                    $('#about_image_preview').attr('src', attachment.url).show();

                    console.log('Image selected:', attachment.url);
                });

                // Finally, open the modal
                frame.open();
            });

            // Remove Image Button
            $('#about_remove_image_btn').on('click', function(e) {
                e.preventDefault();

                if (confirm('Are you sure you want to remove this image?')) {
                    $('#about_image_url').val('');
                    $('#about_image_preview').attr('src', 'https://via.placeholder.com/400x300?text=No+Image');
                    console.log('Image removed');
                }
            });
        });
    </script>
<?php
}

// ===================== SAVE META BOX =====================
function save_about_section_meta($post_id)
{
    if (
        !isset($_POST['about_section_nonce']) ||
        !wp_verify_nonce($_POST['about_section_nonce'], 'save_about_section_meta')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $data = array(
        'main_title' => sanitize_text_field($_POST['about_main_title']),
        'description' => sanitize_textarea_field($_POST['about_description']),
        'feature1' => sanitize_text_field($_POST['about_feature1']),
        'feature2' => sanitize_text_field($_POST['about_feature2']),
        'feature3' => sanitize_text_field($_POST['about_feature3']),
        'btn_text' => sanitize_text_field($_POST['about_btn_text']),
        'btn_url' => esc_url_raw($_POST['about_btn_url']),
        'image' => esc_url_raw($_POST['about_image'])
    );

    update_post_meta($post_id, '_about_section_data', maybe_serialize($data));
}
add_action('save_post_about_section', 'save_about_section_meta');

// ===================== HELPER FUNCTION =====================
function get_about_section_data()
{
    $args = array(
        'post_type' => 'about_section',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $query->the_post();
        $data = get_post_meta(get_the_ID(), '_about_section_data', true);
        wp_reset_postdata();
        return $data ? maybe_unserialize($data) : array();
    }

    return array();
}

// ===================== RENDER ABOUT SECTION FOR HOME PAGE =====================
function render_about_section()
{
    $data = get_about_section_data();

    if (empty($data)) {
        return; // Don't show if no data
    }

    // Default values
    $defaults = array(
        'main_title' => 'Smart Proxy Management, Made Effortless',
        'description' => 'Configure, rotate, and monitor up to 20,000 ports in one place. Set auto-refresh, manage proxies by location, and track every connection in real time - all from a secure, unified dashboard.',
        'feature1' => 'Optimize Every Port In Seconds',
        'feature2' => 'Geo-Based Port & Session Control',
        'feature3' => 'Built-In Auto-Refresh & Rotation',
        'btn_text' => 'Go to About Us',
        'btn_url' => '#',
        'image' => 'https://via.placeholder.com/800x600?text=Dashboard+Preview'
    );

    $data = wp_parse_args($data, $defaults);
?>

    <section class="about-section">
        <div class="container-home-about" style="padding: 50px;">
            <div class="about-content">
                <!-- Left Side: Text Content -->
                <div class="about-left">
                    <h2><?php echo esc_html($data['main_title']); ?></h2>
                    <p class="about-description"><?php echo nl2br(esc_html($data['description'])); ?></p>

                    <div class="about-features">
                        <?php if (!empty($data['feature1'])): ?>
                            <div class="about-feature-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><?php echo esc_html($data['feature1']); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($data['feature2'])): ?>
                            <div class="about-feature-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><?php echo esc_html($data['feature2']); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($data['feature3'])): ?>
                            <div class="about-feature-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><?php echo esc_html($data['feature3']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="view-all-about">
                        <a href="<?php echo esc_url($data['btn_url']); ?>" class="btn-view-all-about">
                            <?php echo esc_html($data['btn_text']); ?>
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Side: Dashboard Image -->
                <div class="about-right">
                    <div class="about-image-wrapper">
                        <img src="<?php echo esc_url($data['image']); ?>"
                            alt="<?php echo esc_attr($data['main_title']); ?>"
                            class="about-dashboard-image">

                        <!-- Decorative Elements -->
                        <div class="about-decoration decoration-1"></div>
                        <div class="about-decoration decoration-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .about-section {
            background: linear-gradient(135deg, #449df0 30%, #fff 100%);
            position: relative;
            overflow: hidden;
        }

        .about-section::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(68, 157, 240, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        /* Left Side - Text Content */
        .about-left {
            padding-right: 20px;
        }

        .about-left h2 {
            font-size: 42px;
            color: white;
            margin-bottom: 24px;
            font-weight: 600;
            line-height: 1.2;
        }

        .about-description {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
            margin-bottom: 32px;
        }

        .about-features {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 40px;
        }

        .about-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 16px;
            font-weight: 500;
        }

        .about-feature-item i {
            color: #f0ff19ff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .btn-about-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 40px;
            background: #449df0;
            color: white;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(68, 157, 240, 0.3);
        }

        .btn-about-primary:hover {
            background: #3285d1;
            transform: translateY(-3px);
            box-shadow: 0 6px 30px rgba(68, 157, 240, 0.5);
        }

        /* Right Side - Dashboard Image */
        .about-right {
            position: relative;
        }

        .about-image-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            transition: transform 0.5s ease;
        }

        /* .about-image-wrapper:hover {
            transform: scale(1.02) rotate(1deg);
        } */

        .about-dashboard-image {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 20px;
        }

        /* Decorative Elements */
        .about-decoration {
            position: absolute;
            border-radius: 50%;
            z-index: -1;
        }

        .decoration-1 {
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, #449df0, #68b5f5);
            top: -50px;
            right: -50px;
            opacity: 0.2;
            filter: blur(40px);
        }

        .decoration-2 {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #8b5cf6, #a78bfa);
            bottom: -30px;
            left: -30px;
            opacity: 0.2;
            filter: blur(40px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .about-content {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .about-left {
                padding-right: 0;
                text-align: center;
            }

            .about-left h2 {
                font-size: 38px;
            }

            .about-features {
                align-items: center;
            }

            .about-feature-item {
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .about-left h2 {
                font-size: 32px;
            }

            .about-description {
                font-size: 16px;
            }

            .about-feature-item {
                font-size: 15px;
            }

            .about-features {
                gap: 14px;
                margin-bottom: 30px;
            }

            .btn-about-primary {
                padding: 14px 32px;
                font-size: 15px;
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .about-content {
                gap: 10px;
            }

            .about-left h2 {
                font-size: 28px;
            }

            .about-description {
                font-size: 15px;
            }

            .about-feature-item {
                font-size: 14px;
            }

            .about-feature-item i {
                font-size: 18px;
            }
        }
    </style>
<?php
}
