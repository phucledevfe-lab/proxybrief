<?php

/**
 * FAQ Custom Post Type
 * Tạo CPT FAQ với metabox giống hệt FAQ trong provider-meta-boxes.php
 */

// ===================== REGISTER FAQ CPT =====================
function register_faq_cpt()
{
    $labels = array(
        'name'               => 'FAQs',
        'singular_name'      => 'FAQ',
        'menu_name'          => 'FAQs',
        'add_new'            => 'Add New FAQ',
        'add_new_item'       => 'Add New FAQ',
        'edit_item'          => 'Edit FAQ',
        'new_item'           => 'New FAQ',
        'view_item'          => 'View FAQ',
        'search_items'       => 'Search FAQs',
        'not_found'          => 'No FAQs found',
        'not_found_in_trash' => 'No FAQs found in Trash'
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 25,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => array('title'),
        'show_in_rest'        => false,
        'rewrite'             => false
    );

    register_post_type('faq', $args);
}
add_action('init', 'register_faq_cpt');

// ===================== FAQ ITEMS META BOX =====================
function add_faq_items_metabox()
{
    add_meta_box(
        'faq_items',
        '❓ FAQ Items',
        'render_faq_items_metabox',
        'faq',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_faq_items_metabox');

function render_faq_items_metabox($post)
{
    wp_nonce_field('faq_items_nonce', 'faq_items_nonce_field');

    // Bỏ maybe_unserialize vì WordPress tự động unserialize
    $faqs = get_post_meta($post->ID, '_faq_items', true);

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
                        <input type="text" name="faq_items[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question'] ?? ''); ?>" placeholder="Enter your question here">
                    </div>

                    <div class="faq-field">
                        <label>Answer:</label>
                        <textarea name="faq_items[<?php echo $index; ?>][answer]" rows="4" placeholder="Enter your answer here"><?php echo esc_textarea($faq['answer'] ?? ''); ?></textarea>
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
                    '<button type="button" class="remove-faq" onclick="this.closest(\'.faq-item\').remove()">✕ Remove</button>' +
                    '<div class="faq-field"><label>Question:</label><input type="text" name="faq_items[' + faqIndex + '][question]" placeholder="Enter your question here"></div>' +
                    '<div class="faq-field"><label>Answer:</label><textarea name="faq_items[' + faqIndex + '][answer]" rows="4" placeholder="Enter your answer here"></textarea></div>' +
                    '</div>';

                $('#faq-items-container').append(html);
                faqIndex++;
            });
        });
    </script>
<?php
}

function save_faq_items_metabox($post_id)
{
    // Security checks
    if (
        !isset($_POST['faq_items_nonce_field']) ||
        !wp_verify_nonce($_POST['faq_items_nonce_field'], 'faq_items_nonce')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // ✅ GIẢI PHÁP: Dùng stripslashes_deep() thay vì wp_unslash()
    if (isset($_POST['faq_items']) && is_array($_POST['faq_items'])) {

        // Strip slashes cho toàn bộ array một lần
        $faq_items_clean = stripslashes_deep($_POST['faq_items']);

        $faqs = array();

        foreach ($faq_items_clean as $faq) {
            $question = isset($faq['question']) ? trim($faq['question']) : '';
            $answer = isset($faq['answer']) ? trim($faq['answer']) : '';

            // Sanitize KHÔNG làm mất dấu nháy
            if (!empty($question) && !empty($answer)) {
                $faqs[] = array(
                    'question' => sanitize_text_field($question),
                    'answer' => sanitize_textarea_field($answer)
                );
            }
        }

        // Lưu hoặc xóa
        if (!empty($faqs)) {
            update_post_meta($post_id, '_faq_items', $faqs);
        } else {
            delete_post_meta($post_id, '_faq_items');
        }
    } else {
        // Không có data -> xóa meta
        delete_post_meta($post_id, '_faq_items');
    }
}
add_action('save_post_faq', 'save_faq_items_metabox');

// ===================== HELPER FUNCTION =====================
/**
 * Get all FAQs for display
 * @return array Array of FAQ items
 */
function get_all_faqs()
{
    $args = array(
        'post_type' => 'faq',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC'
    );

    $faq_query = new WP_Query($args);
    $all_faqs = array();

    if ($faq_query->have_posts()) {
        while ($faq_query->have_posts()) {
            $faq_query->the_post();
            $faq_items = get_post_meta(get_the_ID(), '_faq_items', true);
            $faq_items = $faq_items ? maybe_unserialize($faq_items) : array();

            if (!empty($faq_items)) {
                $all_faqs = array_merge($all_faqs, $faq_items);
            }
        }
        wp_reset_postdata();
    }

    return $all_faqs;
}
