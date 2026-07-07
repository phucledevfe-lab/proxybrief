<?php

/**
 * Testimonial Section Custom Post Type & Meta Box
 * Path: inc/testimonial-section.php
 */

// ===================== REGISTER TESTIMONIAL CPT =====================
function register_testimonial_cpt()
{
    $labels = array(
        'name' => 'Testimonials',
        'singular_name' => 'Testimonial',
        'menu_name' => 'Testimonials',
        'add_new' => 'Add New Review',
        'add_new_item' => 'Add New Testimonial',
        'edit_item' => 'Edit Testimonial',
        'new_item' => 'New Testimonial',
        'view_item' => 'View Testimonial',
        'search_items' => 'Search Testimonials',
        'not_found' => 'No testimonials found',
        'not_found_in_trash' => 'No testimonials found in trash'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-star-half',
        'supports' => array('title'),
        'has_archive' => false,
        'publicly_queryable' => false,
        'capability_type' => 'post',
    );

    register_post_type('testimonial', $args);
}
add_action('init', 'register_testimonial_cpt');

// ===================== TESTIMONIAL META BOX =====================
function add_testimonial_metabox()
{
    add_meta_box(
        'testimonial_meta',
        '⭐ Testimonial Content',
        'render_testimonial_metabox',
        'testimonial',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_testimonial_metabox');

function render_testimonial_metabox($post)
{
    wp_nonce_field('testimonial_nonce', 'testimonial_nonce_field');

    $data = get_post_meta($post->ID, '_testimonial_data', true);
    $data = $data ? maybe_unserialize($data) : array();

    // Default values
    $defaults = array(
        'author_name' => 'John Doe',
        'author_role' => 'CEO at TechCorp',
        'rating' => '5',
        'comment' => 'Outstanding service! The proxy solutions provided have significantly improved our data collection efficiency. Highly recommended!',
        'date' => date('Y-m-d')
    );

    $data = wp_parse_args($data, $defaults);
?>

    <style>
        .testimonial-meta-wrapper {
            background: #f9f9f9;
            padding: 25px;
            border-radius: 12px;
        }

        .testimonial-section-group {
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
            border-bottom: 3px solid #188ffe;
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
        .form-field input[type="number"],
        .form-field input[type="date"],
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
            border-color: #188ffe;
            outline: none;
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        }

        .form-field textarea {
            min-height: 120px;
            resize: vertical;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
        }

        .helper-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .rating-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            font-size: 24px;
            color: #fbbf24;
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

        .testimonial-preview {
            background: linear-gradient(135deg, #f0f6fc 0%, #e3f2fd 100%);
            border: 2px solid #188ffe;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .preview-title {
            font-size: 14px;
            font-weight: 700;
            color: #188ffe;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .preview-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .preview-stars {
            color: #fbbf24;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .preview-comment {
            color: #4a4a4a;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 16px;
            font-style: italic;
        }

        .preview-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .preview-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #449df0, #3285d1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .preview-info h4 {
            font-size: 15px;
            color: #1a1a1a;
            margin-bottom: 2px;
        }

        .preview-info p {
            font-size: 13px;
            color: #9ca3af;
        }
    </style>

    <div class="testimonial-meta-wrapper">
        <div class="save-reminder">
            💡 After editing, scroll to the right sidebar and click "<strong>Publish</strong>" button to save changes!
        </div>

        <!-- AUTHOR INFO SECTION -->
        <div class="testimonial-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-admin-users"></i>
                Author Information
            </h3>
            <div class="form-grid">
                <div class="form-field">
                    <label>
                        <i class="dashicons dashicons-businessman"></i>
                        Author Name:
                    </label>
                    <input type="text"
                        name="testimonial_data[author_name]"
                        value="<?php echo esc_attr($data['author_name']); ?>"
                        required>
                    <span class="helper-text">Full name of the person giving the review</span>
                </div>

                <div class="form-field">
                    <label>
                        <i class="dashicons dashicons-id"></i>
                        Author Role/Position:
                    </label>
                    <input type="text"
                        name="testimonial_data[author_role]"
                        value="<?php echo esc_attr($data['author_role']); ?>"
                        required>
                    <span class="helper-text">Job title and company (e.g., CEO at TechCorp)</span>
                </div>
            </div>
        </div>

        <!-- RATING & DATE SECTION -->
        <div class="testimonial-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-star-filled"></i>
                Rating & Date
            </h3>
            <div class="form-grid">
                <div class="form-field">
                    <label>
                        <i class="dashicons dashicons-star-filled"></i>
                        Rating (1-5 stars):
                    </label>
                    <input type="number"
                        name="testimonial_data[rating]"
                        value="<?php echo esc_attr($data['rating']); ?>"
                        min="1"
                        max="5"
                        step="1"
                        required
                        id="rating_input">
                    <div class="rating-preview" id="rating_preview"></div>
                    <span class="helper-text">Enter a number between 1 and 5</span>
                </div>

                <div class="form-field">
                    <label>
                        <i class="dashicons dashicons-calendar"></i>
                        Review Date:
                    </label>
                    <input type="date"
                        name="testimonial_data[date]"
                        value="<?php echo esc_attr($data['date']); ?>"
                        required>
                    <span class="helper-text">Date when the review was given</span>
                </div>
            </div>
        </div>

        <!-- COMMENT SECTION -->
        <div class="testimonial-section-group">
            <h3 class="section-title">
                <i class="dashicons dashicons-format-quote"></i>
                Review Comment
            </h3>
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>
                        <i class="dashicons dashicons-text"></i>
                        Comment/Review Text:
                    </label>
                    <textarea name="testimonial_data[comment]"
                        rows="5"
                        required
                        id="comment_input"><?php echo esc_textarea($data['comment']); ?></textarea>
                    <span class="helper-text">The actual review text (keep it under 200 characters for best display)</span>
                </div>
            </div>
        </div>

        <!-- LIVE PREVIEW -->
        <div class="testimonial-preview">
            <div class="preview-title">
                <i class="dashicons dashicons-visibility"></i>
                Live Preview
            </div>
            <div class="preview-content">
                <div class="preview-stars" id="preview_stars"></div>
                <p class="preview-comment" id="preview_comment"><?php echo esc_html($data['comment']); ?></p>
                <div class="preview-author">
                    <div class="preview-avatar" id="preview_avatar">
                        <?php echo esc_html(substr($data['author_name'], 0, 1)); ?>
                    </div>
                    <div class="preview-info">
                        <h4 id="preview_name"><?php echo esc_html($data['author_name']); ?></h4>
                        <p id="preview_role"><?php echo esc_html($data['author_role']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        jQuery(document).ready(function($) {
            // Rating preview
            function updateRatingPreview() {
                const rating = parseInt($('#rating_input').val()) || 0;
                const stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                $('#rating_preview').html(stars);
                $('#preview_stars').html(stars);
            }

            // Live preview updates
            function updateLivePreview() {
                const authorName = $('input[name="testimonial_data[author_name]"]').val();
                const authorRole = $('input[name="testimonial_data[author_role]"]').val();
                const comment = $('#comment_input').val();

                $('#preview_name').text(authorName);
                $('#preview_role').text(authorRole);
                $('#preview_comment').text('"' + comment + '"');
                $('#preview_avatar').text(authorName.charAt(0).toUpperCase());
            }

            // Event listeners
            $('#rating_input').on('input', updateRatingPreview);
            $('input[name="testimonial_data[author_name]"]').on('input', updateLivePreview);
            $('input[name="testimonial_data[author_role]"]').on('input', updateLivePreview);
            $('#comment_input').on('input', updateLivePreview);

            // Initial preview
            updateRatingPreview();
            updateLivePreview();
        });
    </script>
<?php
}

// ===================== SAVE META BOX DATA =====================
function save_testimonial_metabox($post_id)
{
    // Security checks
    if (!isset($_POST['testimonial_nonce_field']) || !wp_verify_nonce($_POST['testimonial_nonce_field'], 'testimonial_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Kiểm tra post type
    if (get_post_type($post_id) !== 'testimonial') {
        return;
    }

    // Save data
    if (isset($_POST['testimonial_data'])) {
        $testimonial_data = array(
            'author_name' => sanitize_text_field(
                wp_unslash($_POST['testimonial_data']['author_name'])
            ),
            'author_role' => sanitize_text_field(
                wp_unslash($_POST['testimonial_data']['author_role'])
            ),
            'rating' => intval($_POST['testimonial_data']['rating']),
            'comment' => wp_kses_post(
                wp_unslash($_POST['testimonial_data']['comment'])
            ),
            'date' => sanitize_text_field(
                wp_unslash($_POST['testimonial_data']['date'])
            )
        );

        update_post_meta($post_id, '_testimonial_data', $testimonial_data);


        update_post_meta($post_id, '_testimonial_data', maybe_serialize($testimonial_data));
    }
}
add_action('save_post', 'save_testimonial_metabox');

// ===================== HELPER FUNCTION TO GET TESTIMONIALS =====================
function get_testimonials_data($limit = -1)
{
    $args = array(
        'post_type' => 'testimonial',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $query = new WP_Query($args);
    $testimonials = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $data = get_post_meta(get_the_ID(), '_testimonial_data', true);
            if ($data) {
                $testimonials[] = maybe_unserialize($data);
            }
        }
        wp_reset_postdata();
    }

    return $testimonials;
}
