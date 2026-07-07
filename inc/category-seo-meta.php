<?php

/**
 * Category SEO Content Meta
 * - Thêm WP Editor đầy đủ vào trang Edit Category (admin)
 * - Lưu nội dung vào term meta _category_seo_content
 * - Helper function render ra front-end dạng "Xem thêm"
 */

if (!defined('ABSPATH')) exit;

// ===================== ADMIN: HIỂN THỊ EDITOR TRONG EDIT CATEGORY =====================

/**
 * Thêm field SEO content vào form Edit Category (tất cả taxonomy category)
 */
function soaplite_category_seo_edit_form($term)
{
    $seo_content = get_term_meta($term->term_id, '_category_seo_content', true);
    $editor_id   = 'category_seo_content';
    $field_name  = 'category_seo_content';
    $nonce_field = 'soaplite_category_seo_nonce';

    wp_nonce_field('soaplite_save_category_seo_' . $term->term_id, $nonce_field);
?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="<?php echo esc_attr($editor_id); ?>">
                <?php _e('SEO Content (Hiển thị dưới trang danh mục)', 'soaplite'); ?>
            </label>
        </th>
        <td>
            <p class="description" style="margin-bottom: 10px; color: #666;">
                Nội dung này sẽ hiển thị phía dưới danh sách bài viết/providers, sau phân trang, dạng "Xem thêm". Hỗ trợ đầy đủ HTML và shortcode.
            </p>
            <?php
            wp_editor(
                wp_kses_post($seo_content),
                $editor_id,
                array(
                    'textarea_name' => $field_name,
                    'textarea_rows' => 20,
                    'media_buttons' => true,
                    'teeny'         => false,
                    'quicktags'     => true,
                    'tinymce'       => array(
                        'toolbar1' => 'formatselect,bold,italic,underline,strikethrough,|,bullist,numlist,blockquote,|,alignleft,aligncenter,alignright,alignjustify,|,link,unlink,|,spellchecker,fullscreen,wp_adv',
                        'toolbar2' => 'pastetext,removeformat,charmap,|,outdent,indent,|,undo,redo,|,wp_help',
                    ),
                )
            );
            ?>
            <p class="description" style="margin-top: 8px; color: #999; font-size: 12px;">
                💡 Tip: Dùng heading H2/H3 để tối ưu SEO. Nội dung sẽ bị ẩn bớt trên front-end và hiện ra khi nhấn "Xem thêm".
            </p>
        </td>
    </tr>
<?php
}
add_action('category_edit_form_fields', 'soaplite_category_seo_edit_form', 99);


// ===================== ADMIN: LƯU META KHI SAVE CATEGORY =====================

function soaplite_save_category_seo_meta($term_id)
{
    // Verify nonce
    if (
        !isset($_POST['soaplite_category_seo_nonce']) ||
        !wp_verify_nonce($_POST['soaplite_category_seo_nonce'], 'soaplite_save_category_seo_' . $term_id)
    ) {
        return;
    }

    // Kiểm tra quyền
    if (!current_user_can('manage_categories')) {
        return;
    }

    if (isset($_POST['category_seo_content'])) {
        $content = wp_kses_post($_POST['category_seo_content']);
        update_term_meta($term_id, '_category_seo_content', $content);
    }
}
add_action('edited_category', 'soaplite_save_category_seo_meta', 10, 1);


// ===================== FRONT-END: RENDER SEO CONTENT =====================

/**
 * Render SEO content block dưới pagination
 * Gọi hàm này trong category.php và category-providers.php
 *
 * @param int|null $term_id  Term ID của category. Nếu null thì tự lấy queried object.
 */
function soaplite_render_category_seo_content($term_id = null)
{
    if (!$term_id) {
        $queried = get_queried_object();
        $term_id = ($queried && isset($queried->term_id)) ? $queried->term_id : 0;
    }

    if (!$term_id) return;

    $seo_content = get_term_meta($term_id, '_category_seo_content', true);

    if (empty(trim(strip_tags($seo_content)))) return;

    // Wrap nội dung, dùng JS để ẩn/hiện
?>
    <div class="category-seo-wrapper">
        <div class="category-seo-content article-body content-post" id="categorySeoContent">
            <?php echo wp_kses_post(wpautop($seo_content)); ?>
        </div>
        <div class="category-seo-toggle" id="categorySeoToggle">
            <button class="category-seo-btn" id="categorySeoBtn" onclick="toggleCategorySeo(this)" aria-expanded="false">
                <span class="btn-text">Read more</span>
                <svg class="btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <style>
        .category-seo-wrapper {
            max-width: 100%;
            margin: 48px auto 0;
            padding: 0 0 40px;
            border-top: 1px solid #e8ecf0;
        }

        .category-seo-content {
            max-height: 220px;
            overflow: hidden;
            position: relative;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            padding-top: 40px;
        }

        .category-seo-content.expanded {
            max-height: 9999px;
        }

        /* Gradient fade khi collapsed */
        .category-seo-content:not(.expanded)::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, #fff);
            pointer-events: none;
        }

        /* Typography cho nội dung SEO */
        .category-seo-content h2 {
            font-size: 32px;
            font-weight: 500;
            color: #111827;
            margin: 15px 0;
            line-height: 1.3;
        }

        .category-seo-content h3 {
            font-size: 24px;
            font-weight: 500;
            color: #111827;
            margin: 15px 0;
            line-height: 1.35;
        }

        .category-seo-content h4 {
            font-size: 14px;
            font-weight: 500;
            color: #111827;
            margin: 15px 0 8px;
        }

        .category-seo-content p {
            margin: 10px 0;
            line-height: 22px;
            font-size: 14px;
            font-weight: 300;
        }

        .category-seo-content ul,
        .category-seo-content ol {
            margin: 0 0 20px;
            padding-left: 24px;
        }

        .category-seo-content li {
            margin: 5px 0;
            line-height: 1.7;
        }
		
		.category-seo-content li b {
            font-weight: 510;
        }

        .category-seo-content a {
            color: #188ffe;
        }

        .category-seo-content strong {
            font-weight: 500;
        }

        .category-seo-content img {
            max-width: 75%;
            height: auto;
            display: block;
            margin: 24px auto;
            border-radius: 12px;
        }

        .category-seo-content figure {
            margin: 24px auto;
        }

        .category-seo-content blockquote {
            margin: 24px auto;
            padding: 16px 20px;
            border-left: 4px solid #188ffe;
            background: #f8fbff;
            color: #374151;
            border-radius: 0 12px 12px 0;
        }

        .category-seo-content table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 28px 0;
            font-size: 14px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
            border: 1px solid #e5e7eb;
        }

        .category-seo-content table thead {
            background: linear-gradient(135deg, #2b7fff 0%, #00b8db 100%);
        }

        .category-seo-content table thead th {
            color: #ffffff;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.4px;
            padding: 14px 18px;
            text-align: left;
            white-space: nowrap;
            border: none;
        }

        .category-seo-content table thead th:first-child {
            border-radius: 12px 0 0 0;
        }

        .category-seo-content table thead th:last-child {
            border-radius: 0 12px 0 0;
        }

        .category-seo-content table tbody tr:nth-child(odd) {
            background: #f8faff;
        }

        .category-seo-content table tbody tr:nth-child(even) {
            background: #ffffff;
        }

        .category-seo-content table tbody tr:hover {
            background: #eef6ff;
        }

        .category-seo-content table tbody td {
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 300;
            color: #374151;
            border-bottom: 1px solid #f0f3f8;
            vertical-align: middle;
            line-height: 1.5;
        }

        .category-seo-content table tbody td:first-child {
            font-weight: 500;
            color: #1a1a1a;
        }

        .category-seo-content table tbody tr:last-child td {
            border-bottom: none;
        }

        .category-seo-content .wp-block-table {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 28px 0;
        }

        .category-seo-content .wp-block-table table {
            margin: 0;
            min-width: 480px;
        }

        /* Toggle button */
        .category-seo-toggle {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .category-seo-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            color: #188ffe;
            border: 2px solid #188ffe;
            border-radius: 999px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .category-seo-btn:hover {
            background: #188ffe;
            color: #fff;
        }

        .category-seo-btn .btn-icon {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }

        .category-seo-btn[aria-expanded="true"] .btn-icon {
            transform: rotate(180deg);
        }

        @media (max-width: 768px) {
            .category-seo-content h2 {
                font-size: 28px;
            }

            .category-seo-content h3 {
                font-size: 22px;
            }

            .category-seo-content table {
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                white-space: nowrap;
            }

            .category-seo-content table thead th {
                padding: 11px 14px;
                font-size: 12px;
            }

            .category-seo-content table tbody td {
                padding: 10px 14px;
                font-size: 13px;
            }
        }
    </style>

    <script>
        function toggleCategorySeo(btn) {
            var content = document.getElementById('categorySeoContent');
            var isExpanded = btn.getAttribute('aria-expanded') === 'true';

            if (isExpanded) {
                content.classList.remove('expanded');
                btn.setAttribute('aria-expanded', 'false');
                btn.querySelector('.btn-text').textContent = 'Rread more';
                // Scroll về đầu block
                content.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                content.classList.add('expanded');
                btn.setAttribute('aria-expanded', 'true');
                btn.querySelector('.btn-text').textContent = 'Collapse';
            }
        }
    </script>
<?php
}
