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
                <h3>
                    <i class="fa-solid fa-list" style="color: blue"></i>&nbsp;&nbsp;Table of Contents
                </h3>
                <ul id="toc-list">
                    <!-- Will be populated by JavaScript -->
                </ul>
            </div>
        </aside>

        <!-- Article -->
        <article class="right-content">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="<?php echo home_url('/'); ?>" style="color: black; text-decoration: none;">Home</a> /
                <a href="<?php echo home_url('/blog'); ?>" style="color: black; text-decoration: none;">Blog</a> /
                <span style="color: black"><?php the_title(); ?></span>
            </div>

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

            <div class="share-buttons">
                <button>
                    <i class="fa-brands fa-facebook-f"></i><span>&nbsp;&nbsp;&nbsp;Share Article</span>
                </button>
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

            <div class="back-btn">
                <a href="<?php echo home_url('/blog'); ?>" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>&nbsp;&nbsp;&nbsp;Back to Blog
                </a>
            </div>
        </article>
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

<script>
    // Generate Table of Contents
    function generateTOC() {
        const tocListDesktop = document.querySelector('#toc-list');
        const tocListMobile = document.querySelector('#toc-list-mobile');
        const article = document.querySelector('.article-body');

        if (!article || !tocListDesktop || !tocListMobile) return;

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

            const id = heading.id || text
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '') + '-' + index;
            heading.id = id;

            const li = document.createElement('li');
            li.className = level === 'h3' ? 'toc-sub' : '';
            li.innerHTML = `<a href="#${id}">${text}</a>`;

            tocListDesktop.appendChild(li.cloneNode(true));
            tocListMobile.appendChild(li);
        });
    }

    // Toggle TOC mobile
    document.addEventListener('DOMContentLoaded', function() {
        generateTOC();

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