<?php

/**
 * Home Page Sections Manager
 * Quản lý ẩn/hiện các section trên trang chủ
 */

// 1. Tạo menu settings trong admin
add_action('admin_menu', 'add_home_sections_settings_page');
function add_home_sections_settings_page()
{
    add_options_page(
        'Home Page Sections',           // Page title
        'Home Sections',                // Menu title
        'manage_options',               // Capability
        'home-sections-settings',       // Menu slug
        'render_home_sections_settings_page' // Callback function
    );
}

// 2. Register settings
add_action('admin_init', 'register_home_sections_settings');
function register_home_sections_settings()
{
    register_setting(
        'home_sections_group',
        'home_sections_visibility',
        'sanitize_home_sections_visibility' // Thêm callback để xử lý
    );
}

// Sanitize callback - xử lý việc unchecked checkboxes
function sanitize_home_sections_visibility($input)
{
    // Danh sách tất cả sections
    $all_sections = array('hero', 'best-proxy', 'about', 'directory', 'guides', 'partners', 'faqs');

    $sanitized = array();

    // Duyệt qua tất cả sections
    foreach ($all_sections as $section) {
        // Nếu checkbox được tick, set = 1, không thì = 0
        $sanitized[$section] = isset($input[$section]) ? 1 : 0;
    }

    return $sanitized;
}

// 3. Render settings page
function render_home_sections_settings_page()
{
    // Get current settings
    $sections_visibility = get_option('home_sections_visibility', array());

    // Default sections
    $available_sections = array(
        'hero' => array(
            'title' => 'Hero Section',
            'description' => 'Banner chính với tiêu đề và CTA buttons'
        ),
        'best-proxy' => array(
            'title' => 'Best Proxy Providers',
            'description' => 'Slider hiển thị top 10 nhà cung cấp proxy tốt nhất'
        ),
        'about' => array(
            'title' => 'About Us',
            'description' => 'Giới thiệu về website'
        ),
        'directory' => array(
            'title' => 'Proxy Services Directory',
            'description' => 'Danh mục các dịch vụ proxy theo category'
        ),
        'guides' => array(
            'title' => 'Featured Articles',
            'description' => 'Slider hiển thị 10 bài viết nổi bật'
        ),
        'partners' => array(
            'title' => 'What Our Partners Say',
            'description' => 'Testimonials từ đối tác'
        ),
        'faqs' => array(
            'title' => 'Frequently Asked Questions',
            'description' => 'Câu hỏi thường gặp'
        )
    );
?>

    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p>Bật/tắt hiển thị các section trên trang chủ. Section nào không được chọn sẽ bị ẩn.</p>

        <form method="post" action="options.php">
            <?php
            settings_fields('home_sections_group');
            do_settings_sections('home_sections_group');
            ?>

            <table class="form-table" role="presentation">
                <tbody>
                    <tr>
                        <th scope="row">
                            <label>Danh sách Sections</label>
                        </th>
                        <td>
                            <fieldset>
                                <p class="description">Chọn các section bạn muốn hiển thị trên trang chủ. Section nào không được chọn sẽ bị ẩn.</p>
                                <br>

                                <?php foreach ($available_sections as $key => $section): ?>
                                    <?php
                                    $is_checked = isset($sections_visibility[$key]) ? $sections_visibility[$key] : true;
                                    ?>
                                    <label style="display: block; margin-bottom: 15px; padding: 12px; background: #f8f9fa; border-left: 3px solid #2271b1; border-radius: 4px;">
                                        <input
                                            type="checkbox"
                                            name="home_sections_visibility[<?php echo esc_attr($key); ?>]"
                                            value="1"
                                            <?php checked($is_checked, 1); ?>>
                                        <strong style="font-size: 14px;"><?php echo esc_html($section['title']); ?></strong>
                                        <br>
                                        <span style="color: #666; font-size: 13px; margin-left: 24px;">
                                            <?php echo esc_html($section['description']); ?>
                                        </span>
                                    </label>
                                <?php endforeach; ?>

                            </fieldset>
                        </td>
                    </tr>
                </tbody>
            </table>

            <?php submit_button('Lưu thay đổi'); ?>
        </form>
    </div>

    <style>
        .form-table label {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .form-table label:hover {
            background: #e8f4f8 !important;
            border-left-color: #0073aa !important;
        }

        .form-table input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            vertical-align: middle;
        }
    </style>
<?php
}

// 4. Helper function để check xem section có được hiển thị không
function is_home_section_visible($section_key)
{
    $sections_visibility = get_option('home_sections_visibility', array());

    // Nếu chưa có settings (lần đầu), mặc định hiển thị tất cả
    if (empty($sections_visibility)) {
        return true;
    }

    // Check xem section có được tick không
    // Nếu key tồn tại và = 1 thì hiển thị, ngược lại ẩn
    return isset($sections_visibility[$section_key]) && $sections_visibility[$section_key] === 1;
}

// 5. Thêm link "Settings" vào admin bar (optional)
add_action('admin_bar_menu', 'add_home_sections_to_admin_bar', 100);
function add_home_sections_to_admin_bar($wp_admin_bar)
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $wp_admin_bar->add_node(array(
        'id'    => 'home-sections',
        'title' => '<span class="ab-icon dashicons dashicons-admin-home"></span> Home Sections',
        'href'  => admin_url('options-general.php?page=home-sections-settings'),
        'meta'  => array(
            'title' => 'Quản lý sections trang chủ',
        ),
    ));
}
