<?php
/**
 * Template Name: All Authors
 *
 * Assign this template to a WordPress page (slug: authors).
 * URL: /authors/
 */

get_header();

$authors = get_users([
    'who'                 => 'authors',
    'has_published_posts' => ['post'],
    'orderby'             => 'display_name',
    'order'               => 'ASC',
]);
?>

<div class="authors-page-wrapper">
    <div class="authors-page">
        <div class="authors-page-breadcrumb rank-math-breadcrumb">
            <p>
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="separator"> / </span>
                <span><?php echo esc_html(get_the_title()); ?></span>
            </p>
        </div>

        <!-- Page Header -->
        <div class="authors-page-header">
            <h1>Meet Our Authors</h1>
            <p>Our team of expert writers brings you in-depth analysis, detailed reviews,
                and practical insights about proxies, VPNs, and web scraping tools.</p>
        </div>

        <!-- Authors List (horizontal cards) -->
        <?php if (!empty($authors)): ?>
            <div class="authors-grid">
                <?php foreach ($authors as $user):
                    $author_data = soaplite_get_author_data($user->ID);
                    if (!$author_data || $author_data['posts_count'] === 0) continue;
                    $registered_ts = strtotime($author_data['registered']);
                    $joined_text   = ($registered_ts > 0 && $registered_ts < 2147483647)
                        ? date('M Y', $registered_ts) : 'Recently';
                ?>
                    <div class="author-card">

                        <!-- Identity: avatar + name + position -->
                        <div class="author-card-identity">
                            <img class="author-card-avatar"
                                src="<?php echo esc_url($author_data['avatar']); ?>"
                                alt="<?php echo esc_attr($author_data['name']); ?>"
                                loading="lazy">
                            <div class="author-card-name"><?php echo esc_html($author_data['name']); ?></div>
                            <?php if (!empty($author_data['position'])): ?>
                                <div class="author-card-position"><?php echo esc_html($author_data['position']); ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Body: bio + meta -->
                        <div class="author-card-body">
                            <?php if (!empty($author_data['bio'])): ?>
                                <p class="author-card-bio"><?php echo esc_html($author_data['bio']); ?></p>
                            <?php endif; ?>
                            <div class="author-card-meta">
                                <span>
                                    <i class="fa-solid fa-newspaper"></i>
                                    <?php echo number_format($author_data['posts_count']); ?> Articles
                                </span>
                                <span>
                                    <i class="fa-solid fa-calendar"></i>
                                    Joined <?php echo esc_html($joined_text); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Action: learn more button -->
                        <div class="author-card-action">
                            <a href="<?php echo esc_url($author_data['url']); ?>" class="author-card-btn">
                                Learn more →
                            </a>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align:center;color:#9ca3af;padding:60px 0;">No authors found.</p>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
