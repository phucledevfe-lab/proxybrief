<?php
/**
 * Author Archive Template
 *
 * URL: /authors/{username}/          (base changed via $wp_rewrite->author_base)
 * URL: /authors/{username}/page/{N}/ (pagination — main query, posts_per_page=9)
 *
 * Uses the WordPress main query (set to 9 posts/page via pre_get_posts)
 * so pagination max_num_pages is always correct and never 404s.
 */

get_header();

// ── Author data ──────────────────────────────────────────────────────────────
$author_obj  = get_queried_object();   // WP_User object
$author_id   = $author_obj ? (int) $author_obj->ID : 0;
$author_data = soaplite_get_author_data($author_id);

if (!$author_data) {
    echo '<p style="text-align:center;padding:80px 20px;color:#9ca3af;">Author not found.</p>';
    get_footer();
    exit;
}

$registered_ts = strtotime($author_data['registered']);
$joined_text   = ($registered_ts > 0 && $registered_ts < 2147483647)
    ? date('M Y', $registered_ts) : 'Recently';

// Save main-query max pages before the loop
global $wp_query;
$paged     = max(1, get_query_var('paged'));
$max_pages = (int) $wp_query->max_num_pages;
?>

<div class="author-detail-page-wrapper">
    <div class="author-detail-page">
        <div class="author-detail-breadcrumb rank-math-breadcrumb">
            <p>
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="separator"> / </span>
                <a href="<?php echo esc_url(home_url('/authors/')); ?>">Authors</a>
                <span class="separator"> / </span>
                <span><?php echo esc_html($author_data['name']); ?></span>
            </p>
        </div>

        <!-- ════════════════════════════════════════════════
             AUTHOR PROFILE — 2 columns
             Left:  avatar + name + position + stats
             Right: bio / about section
        ════════════════════════════════════════════════ -->
        <div class="author-detail-profile">

            <!-- Left column -->
            <div class="author-detail-left">
                <img class="author-detail-avatar"
                    src="<?php echo esc_url($author_data['avatar']); ?>"
                    alt="<?php echo esc_attr($author_data['name']); ?>">

                <h1 class="author-detail-name"><?php echo esc_html($author_data['name']); ?></h1>

                <?php if (!empty($author_data['position'])): ?>
                    <div class="author-detail-position"><?php echo esc_html($author_data['position']); ?></div>
                <?php endif; ?>

                <!-- <div class="author-detail-stats">
                    <span class="author-detail-stat">
                        <i class="fa-solid fa-newspaper"></i>
                        <?php echo number_format($author_data['posts_count']); ?> articles published
                    </span>
                    <span class="author-detail-stat">
                        <i class="fa-solid fa-calendar"></i>
                        Joined <?php echo esc_html($joined_text); ?>
                    </span>
                </div> -->
            </div>

            <!-- Right column: bio -->
            <?php if (!empty($author_data['bio'])): ?>
                <div class="author-detail-right">
                    <h2 class="author-detail-bio-title">About <?php echo esc_html($author_data['name']); ?></h2>
                    <p class="author-detail-bio"><?php echo nl2br(esc_html($author_data['bio'])); ?></p>
                </div>
            <?php endif; ?>

        </div>

        <!-- ════════════════════════════════════════════════
             POSTS SECTION — uses WordPress main query
        ════════════════════════════════════════════════ -->
        <div class="author-posts-section">
            <div class="author-posts-header">
                <h2>Articles by <?php echo esc_html($author_data['name']); ?></h2>
                <span class="author-posts-count-badge">
                    <?php echo number_format($author_data['posts_count']); ?>
                </span>
            </div>

            <?php if (have_posts()): ?>
                <div class="author-posts-grid">
                    <?php while (have_posts()):
                        the_post();
                        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                        // Fallback: provider review posts store their image in _provider_banner meta
                        if (!$thumbnail) {
                            $banner_raw = get_post_meta(get_the_ID(), '_provider_banner', true);
                            $banner     = maybe_unserialize($banner_raw);
                            if (!empty($banner['thumbnail'])) {
                                $thumbnail = $banner['thumbnail'];
                            }
                        }
                        $tags      = get_the_tags();

                        // Excerpt: manual first, then first ~20 words of content
                        $excerpt = get_the_excerpt();
                        if (empty($excerpt)) {
                            $raw     = strip_tags(strip_shortcodes(get_the_content()));
                            $words   = preg_split('/\s+/', trim($raw), -1, PREG_SPLIT_NO_EMPTY);
                            $excerpt = count($words) > 20
                                ? implode(' ', array_slice($words, 0, 20)) . '...'
                                : implode(' ', $words);
                        }
                        $read_time = max(1, (int) ceil(str_word_count(strip_tags(get_the_content())) / 200));
                    ?>
                        <a href="<?php the_permalink(); ?>" class="author-post-card">

                            <?php if ($thumbnail): ?>
                                <img src="<?php echo esc_url($thumbnail); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                    class="author-post-img" loading="lazy">
                            <?php else: ?>
                                <div class="author-post-img-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            <?php endif; ?>

                            <div class="author-post-info">
                                <?php if ($tags): ?>
                                    <div class="author-post-tags">
                                        <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                                            <span class="author-post-tag"><?php echo esc_html($tag->name); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="author-post-title"><?php the_title(); ?></div>
                                <div class="author-post-excerpt"><?php echo esc_html($excerpt); ?></div>

                                <div class="author-post-meta">
                                    <span><i class="fa-regular fa-calendar"></i><?php echo get_the_date(); ?></span>
                                    <span><i class="fa-regular fa-clock"></i><?php echo $read_time; ?> min read</span>
                                </div>
                            </div>

                        </a>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination (uses main query — always correct) -->
                <?php if ($max_pages > 1):
                    $pagination = paginate_links([
                        'base'      => get_author_posts_url($author_id) . '%_%',
                        'format'    => 'page/%#%/',
                        'current'   => $paged,
                        'total'     => $max_pages,
                        'mid_size'  => 2,
                        'end_size'  => 1,
                        'prev_text' => '<i class="fa-solid fa-chevron-left"></i>',
                        'next_text' => '<i class="fa-solid fa-chevron-right"></i>',
                    ]);
                    if ($pagination): ?>
                        <div class="author-posts-pagination">
                            <?php echo $pagination; ?>
                        </div>
                    <?php endif;
                endif; ?>

            <?php else: ?>
                <div class="author-no-posts">
                    <i class="fa-regular fa-newspaper"></i>
                    <p>No articles published yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php get_footer(); ?>
