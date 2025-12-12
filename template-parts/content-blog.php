<?php

/**
 * Template part for displaying blog posts
 */
?>

<!-- Main content -->
<section class="main-content">
    <div class="container">
        <!-- Table of Contents -->
        <aside class="left-content">
            <div class="toc">
                <div class="toc-title">
                    <i class="fa-solid fa-list" style="color: #449df0"></i>&nbsp;&nbsp;Table of Contents
                </div>
                <ul id="toc-list">
                    <!-- Will be populated by JavaScript -->
                </ul>
            </div>
        </aside>

        <!-- Article -->
        <article class="right-content">
            <!-- Breadcrumb -->
            <!-- Breadcrumb -->
            <?php
            if (function_exists("rank_math_the_breadcrumbs")) {
                // Get original breadcrumbs
                add_filter('rank_math/frontend/breadcrumb/items', 'custom_blog_breadcrumb_only', 10, 2);
                function custom_blog_breadcrumb_only($crumbs, $class)
                {
                    // Chỉ xử lý trong context này
                    static $processed = false;
                    if ($processed) {
                        return $crumbs;
                    }
                    $processed = true;

                    $new_crumbs = array();
                    $blog_added = false;

                    foreach ($crumbs as $key => $crumb) {
                        // Giữ Home
                        if ($key === 0) {
                            $new_crumbs[] = $crumb;
                            continue;
                        }

                        // Check if category
                        $is_category = false;
                        if (isset($crumb[1])) {
                            $is_category = (
                                strpos($crumb[1], '/category/') !== false ||
                                strpos($crumb[1], '/proxy/') !== false ||
                                strpos($crumb[1], '/provider-review/') !== false
                            );
                        }

                        // Replace category with Blog
                        if ($is_category && !$blog_added) {
                            $new_crumbs[] = array('Blog', home_url('/blog/'), false);
                            $blog_added = true;
                        } elseif (!$is_category) {
                            $new_crumbs[] = $crumb;
                        }
                    }

                    return $new_crumbs;
                }

                rank_math_the_breadcrumbs();

                // Remove filter sau khi dùng xong
                remove_filter('rank_math/frontend/breadcrumb/items', 'custom_blog_breadcrumb_only', 10);
            }
            ?>

            <div class="single-header">
                <?php
                // Get tags
                $tags = get_the_tags();
                if ($tags && !is_wp_error($tags)) {
                    echo '<div class="tag-list">';
                    foreach ($tags as $tag) {
                        echo '<div class="article-tag">' . esc_html($tag->name) . '</div>';
                    }
                    echo '</div>';
                }
                ?>
                <h1 class="article-title"><?php the_title(); ?></h1>
                <div class="meta">
                    <span class="author"><i class="fa-regular fa-user"></i> <?php the_author(); ?></span>
                    <span class="date"><i class="fa-regular fa-calendar"></i> <?php echo get_the_date(); ?></span>
                    <span class="read-time"><i class="fa-regular fa-clock"></i> <?php echo ceil(str_word_count(strip_tags(get_the_content())) / 200); ?> min read</span>
                </div>
            </div>

            <div class="toc-mobile">
                <button class="toc-toggle">
                    <i class="fa-solid fa-list"></i> Show Table of Contents
                </button>
                <div class="toc-content">
                    <ul id="toc-list-mobile">
                        <!-- Will be populated by JavaScript -->
                    </ul>
                </div>
            </div>

            <div class="article-body">
                <?php the_content(); ?>
            </div>

            <!-- Author Box (Simple Version) -->
            <?php
            global $post;
            $author_id = $post->post_author; // Lấy trực tiếp từ post

            // Clear cache user trước
            clean_user_cache($author_id);

            // Get fresh data
            $user = get_userdata($author_id);
            $author_name = $user ? ($user->display_name ?: $user->user_login) : 'Unknown';
            $author_bio = get_the_author_meta('description', $author_id);
            $author_avatar = get_avatar_url($author_id, ['size' => 80]);

            // Count posts - force fresh query
            $author_posts_count = count_user_posts($author_id, 'post', true);

            // Get user registered date - fix Unix epoch issue
            $user_registered = $user->user_registered;
            if (empty($user_registered) || $user_registered == '0000-00-00 00:00:00') {
                $user_registered = current_time('mysql'); // Fallback to current time
            }
            ?>

            <div class="author-box">
                <div class="author-box-content">
                    <div class="author-avatar">
                        <img src="<?php echo esc_url($author_avatar); ?>" alt="<?php echo esc_attr($author_name); ?>">
                    </div>
                    <div class="author-info">
                        <h3 class="author-name"><?php echo esc_html($author_name); ?></h3>
                        <p class="author-bio"><?php echo esc_html($author_bio); ?></p>
                        <div class="author-meta">
                            <span class="meta-item">
                                <i class="fa-solid fa-newspaper"></i>
                                <?php echo number_format($author_posts_count); ?> Articles
                            </span>
                            <span class="meta-item">
                                <i class="fa-solid fa-calendar"></i>
                                Joined <?php
                                        $registered = strtotime($user_registered);
                                        if ($registered > 0 && $registered < 2147483647) { // Valid Unix timestamp
                                            echo date('M Y', $registered);
                                        } else {
                                            echo 'Recently'; // Fallback
                                        }
                                        ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                /* Author Box - Simple & Compact */
                .author-box {
                    margin: 40px 0;
                    padding: 25px;
                    background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%);
                    border: 2px solid #e0f2fe;
                    border-radius: 12px;
                    position: relative;
                    overflow: hidden;
                }

                .author-box::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                    background: linear-gradient(90deg, #449df0 0%, #64b5f6 100%);
                }

                .author-box-content {
                    display: flex;
                    gap: 20px;
                    align-items: flex-start;
                }

                .author-avatar {
                    flex-shrink: 0;
                }

                .author-avatar img {
                    width: 80px;
                    height: 48px;
                    border-radius: 50%;
                    border: 3px solid #449df0;
                    box-shadow: 0 4px 12px rgba(68, 157, 240, 0.15);
                    object-fit: cover;
                }

                .author-info {
                    flex: 1;
                }

                .author-name {
                    font-size: 20px;
                    font-weight: 700;
                    color: #1a1a1a;
                    margin: 0 0 3px 0;
                    line-height: 1.2;
                }

                .author-role {
                    font-size: 13px;
                    color: #449df0;
                    font-weight: 600;
                    margin: 0 0 12px 0;
                }

                .author-bio {
                    margin: 0 0 12px 0;
                    line-height: 1.6;
                    color: #555;
                    font-size: 14px;
                }

                .author-meta {
                    display: flex;
                    gap: 15px;
                    flex-wrap: wrap;
                }

                .meta-item {
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                    font-size: 13px;
                    color: #666;
                }

                .meta-item i {
                    color: #449df0;
                    font-size: 14px;
                }

                /* Responsive */
                @media (max-width: 768px) {
                    .author-box {
                        padding: 20px;
                    }

                    .author-box-content {
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                    }

                    .author-name {
                        font-size: 18px;
                    }

                    .author-meta {
                        justify-content: center;
                    }
                }
            </style>

            <!-- FAQ Section cho Blog -->
            <?php
            $faq_data = get_post_meta(get_the_ID(), '_provider_faq', true);
            $faq_items = $faq_data ? maybe_unserialize($faq_data) : array();

            if (!empty($faq_items)): ?>
                <div class="blog-faq-section" style="margin-top: 40px;">
                    <h2 style="font-size: 28px; margin-bottom: 20px;">
                        <i class="fa-regular fa-circle-question" style="color: #449df0;"></i>
                        Frequently Asked Questions
                    </h2>

                    <div class="blog-faq-list">
                        <?php foreach ($faq_items as $faq): ?>
                            <article class="blog-faq-item">
                                <h3 class="blog-faq-question">
                                    <span><?php echo esc_html($faq['question']); ?></span>
                                    <span class="blog-toggle-icon">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </span>
                                </h3>
                                <div class="blog-faq-answer-container">
                                    <div class="blog-faq-answer-content">
                                        <p class="blog-faq-answer"><?php echo esc_html($faq['answer']); ?></p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <style>
                    /* Blog FAQ Styles */
                    .blog-faq-section {
                        padding: 30px 0;
                        border-top: 1px solid #e0e0e0;
                    }

                    .blog-faq-list {
                        display: flex;
                        flex-direction: column;
                        gap: 15px;
                    }

                    .blog-faq-item {
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        overflow: hidden;
                        transition: all 0.3s ease;
                    }

                    .blog-faq-item:hover {
                        border-color: #449df0;
                        box-shadow: 0 2px 8px rgba(68, 157, 240, 0.1);
                    }

                    .blog-faq-question {
                        padding: 20px;
                        margin: 0;
                        cursor: pointer;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        font-size: 18px;
                        font-weight: 600;
                        background: #f9f9f9;
                        transition: all 0.3s ease;
                    }

                    .blog-faq-question:hover {
                        background: #f0f6fc;
                        color: #449df0;
                    }

                    .blog-toggle-icon {
                        transition: transform 0.3s ease;
                        color: #449df0;
                    }

                    .blog-faq-item.active-faq .blog-toggle-icon {
                        transform: rotate(180deg);
                    }

                    .blog-faq-answer-container {
                        max-height: 0;
                        overflow: hidden;
                        transition: max-height 0.3s ease;
                    }

                    .blog-faq-item.active-faq .blog-faq-answer-container {
                        max-height: 500px;
                    }

                    .blog-faq-answer-content {
                        padding: 20px;
                        background: white;
                    }

                    .blog-faq-answer {
                        margin: 0;
                        line-height: 1.6;
                        color: #333;
                    }
                </style>

                <script>
                    document.querySelectorAll('.blog-faq-question').forEach((question) => {
                        question.addEventListener('click', function() {
                            const faqItem = this.closest('.blog-faq-item');
                            faqItem.classList.toggle('active-faq');
                        });
                    });
                </script>
            <?php endif; ?>

            <div class="back-btn">
                <a href="<?php echo home_url('/blog'); ?>" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>&nbsp;&nbsp;&nbsp;Back to Blog
                </a>
            </div>
        </article>
    </div>
</section>
</div>
</section>

<!-- Related Articles -->
<section class="related-articles">
    <h2>Related Articles</h2>
    <p class="section-desc">
        Continue exploring our insights on proxies, VPNs, and web scraping
    </p>

    <div class="articles-grid">
        <?php
        // Get related posts
        $current_post_id = get_the_ID();
        $categories = wp_get_post_categories($current_post_id);

        if ($categories) {
            $related_args = array(
                'category__in' => $categories,
                'post__not_in' => array($current_post_id),
                'posts_per_page' => 3,
                'orderby' => 'rand'
            );

            $related_query = new WP_Query($related_args);

            if ($related_query->have_posts()) {
                while ($related_query->have_posts()) {
                    $related_query->the_post();

                    $tags = get_the_tags();
                    $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    if (!$featured_image) {
                        $featured_image = 'https://via.placeholder.com/400x250';
                    }

                    // Truncate excerpt
                    $excerpt = get_the_excerpt();
                    $excerpt_words = str_word_count($excerpt);
                    if ($excerpt_words > 25) {
                        $words = explode(' ', $excerpt);
                        $excerpt = implode(' ', array_slice($words, 0, 25)) . '...';
                    }
        ?>
                    <div class="article-card">
                        <a href="<?php the_permalink(); ?>">
                            <div class="article-image">
                                <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title(); ?>">
                                <?php if ($tags): ?>
                                    <div class="tag-list">
                                        <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                                            <span class="tag"><?php echo esc_html($tag->name); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="article-content">
                                <h3><?php the_title(); ?></h3>
                                <p class="text-line-clamp"><?php echo esc_html($excerpt); ?></p>
                                <span class="date">
                                    <i class="fa-regular fa-calendar"></i> <?php echo get_the_date(); ?>
                                </span>
                                <span class="read-time">
                                    <i class="fa-regular fa-clock"></i> <?php echo ceil(str_word_count(strip_tags(get_the_content())) / 200); ?> min read
                                </span>
                            </div>
                        </a>
                    </div>
        <?php
                }
                wp_reset_postdata();
            }
        }
        ?>
    </div>
</section>

<style>
    /* TOC Styling - Phân cấp H2 và H3 */
    #toc-list li,
    #toc-list-mobile li {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    /* H2 - Main headings */
    #toc-list li:not(.toc-sub),
    #toc-list-mobile li:not(.toc-sub) {
        padding: 8px 0;
        font-size: 15px;
        font-weight: 600;
    }

    #toc-list li:not(.toc-sub) a,
    #toc-list-mobile li:not(.toc-sub) a {
        color: #1d2327;
        text-decoration: none;
        transition: color 0.2s;
        display: block;
    }

    #toc-list li:not(.toc-sub) a:hover,
    #toc-list-mobile li:not(.toc-sub) a:hover {
        color: #449df0;
    }

    /* H3 - Sub headings (thụt vào, chữ nhỏ hơn) */
    #toc-list li.toc-sub,
    #toc-list-mobile li.toc-sub {
        padding: 6px 0 6px 6px;
        /* Thụt vào 20px */
        font-size: 13px;
        /* Chữ nhỏ hơn H2 */
        font-weight: 400;
        /* Font weight nhẹ hơn */
    }

    #toc-list li.toc-sub a,
    #toc-list-mobile li.toc-sub a {
        color: #666;
        text-decoration: none;
        transition: color 0.2s;
        display: block;
    }

    #toc-list li.toc-sub a:hover,
    #toc-list-mobile li.toc-sub a:hover {
        color: #449df0;
    }

    /* Icon cho H3 (optional) */
    #toc-list li.toc-sub a::before,
    #toc-list-mobile li.toc-sub a::before {
        content: "└ ";
        color: #999;
        margin-right: 5px;
    }
</style>

<script>
    // Generate Table of Contents - Bao gồm H2 và H3
    function generateTOC() {
        const tocListDesktop = document.querySelector('#toc-list');
        const tocListMobile = document.querySelector('#toc-list-mobile');
        const article = document.querySelector('.article-body');

        if (!article || !tocListDesktop || !tocListMobile) return;

        // Lấy cả H2 và H3
        const headings = article.querySelectorAll('h2, h3');

        if (headings.length === 0) {
            tocListDesktop.innerHTML = '<li>No headings found</li>';
            tocListMobile.innerHTML = '<li>No headings found</li>';
            return;
        }

        tocListDesktop.innerHTML = '';
        tocListMobile.innerHTML = '';

        headings.forEach((heading, index) => {
            const level = heading.tagName.toLowerCase();
            const text = heading.textContent.trim();

            // Generate unique ID
            const id = heading.id || text
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '') + '-' + index;
            heading.id = id;

            // Create list item
            const li = document.createElement('li');

            // Add class 'toc-sub' cho H3
            if (level === 'h3') {
                li.className = 'toc-sub';
            }

            li.innerHTML = `<a href="#${id}">${text}</a>`;

            // Add to both desktop and mobile TOC
            tocListDesktop.appendChild(li.cloneNode(true));
            tocListMobile.appendChild(li);
        });

        // GỌI SMOOTH SCROLL SAU KHI GENERATE TOC XONG
        initSmoothScroll();
    }

    // Smooth scroll function
    function initSmoothScroll() {
        document.querySelectorAll('#toc-list a, #toc-list-mobile a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    // Tính toán offset (điều chỉnh nếu có header sticky)
                    const offset = 80; // Khoảng cách từ top (px)
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });

                    // Đóng mobile TOC sau khi click
                    const tocContent = document.querySelector('.toc-content');
                    const tocBtn = document.querySelector('.toc-toggle');
                    if (tocContent && tocContent.classList.contains('show')) {
                        tocContent.classList.remove('show');
                        if (tocBtn) {
                            tocBtn.innerHTML = '<i class="fa-solid fa-list"></i> Show Table of Contents';
                        }
                    }
                }
            });
        });
    }

    // Toggle TOC mobile
    document.addEventListener('DOMContentLoaded', function() {
        generateTOC(); // Này sẽ tự động gọi initSmoothScroll() bên trong

        const tocBtn = document.querySelector('.toc-toggle');
        const tocContent = document.querySelector('.toc-content');

        if (tocBtn && tocContent) {
            tocBtn.addEventListener('click', () => {
                tocContent.classList.toggle('show');
                const isVisible = tocContent.classList.contains('show');
                tocBtn.innerHTML = isVisible ?
                    '<i class="fa-solid fa-list"></i> Hide Table of Contents' :
                    '<i class="fa-solid fa-list"></i> Show Table of Contents';
            });
        }
    });
</script>