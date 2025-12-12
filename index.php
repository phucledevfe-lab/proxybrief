<?php
/*
Template Name: Home Page
*/
?>
<?php get_header(); ?>

<?php
// Get Hero Section Data
$hero_data = get_hero_section_data();

// Default values if no hero section created yet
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

$hero_data = wp_parse_args($hero_data, $defaults);
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container-home">
        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-tag">
                    <i class="icon-start fa-regular fa-star"></i>
                    <?php echo esc_html($hero_data['tag_text']); ?>
                    <i class="icon-bolt fa-solid fa-bolt"></i>
                </div>
                <h1 class="text-xs"><?php echo esc_html($hero_data['main_title']); ?></h1>
                <p><?php echo esc_html($hero_data['description']); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo esc_url($hero_data['btn1_url']); ?>" class="btn-primary animate-glow-ring">
                        <?php echo esc_html($hero_data['btn1_text']); ?>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo esc_url($hero_data['btn2_url']); ?>" class="btn-home btn-outline">
                        <?php echo esc_html($hero_data['btn2_text']); ?>
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <i class="<?php echo esc_attr($hero_data['stat1_icon']); ?>"></i>
                        <?php echo esc_html($hero_data['stat1_text']); ?>
                    </div>
                    <div class="hero-stat">
                        <i class="<?php echo esc_attr($hero_data['stat2_icon']); ?>"></i>
                        <?php echo esc_html($hero_data['stat2_text']); ?>
                    </div>
                    <div class="hero-stat">
                        <i class="<?php echo esc_attr($hero_data['stat3_icon']); ?>"></i>
                        <?php echo esc_html($hero_data['stat3_text']); ?>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <div class="hero-card">
                    <img src="<?php echo esc_url($hero_data['hero_image']); ?>"
                        alt="<?php echo esc_attr($hero_data['main_title']); ?>" class="hero-card-img">

                    <div class="hero-badge live">
                        <i class="fa-solid fa-circle"></i> <?php echo esc_html($hero_data['badge_text']); ?><i class="fa-solid fa-ellipsis"></i>
                    </div>

                    <div class="hero-stats-bottom">
                        <div class="stat-box">
                            <span class="stat-label"><?php echo esc_html($hero_data['metric1_label']); ?></span>
                            <span class="stat-value-home"><?php echo esc_html($hero_data['metric1_value']); ?></span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-label"><?php echo esc_html($hero_data['metric2_label']); ?></span>
                            <span class="stat-value-home"><?php echo esc_html($hero_data['metric2_value']); ?></span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-label"><?php echo esc_html($hero_data['metric3_label']); ?></span>
                            <span class="stat-value-home"><?php echo esc_html($hero_data['metric3_value']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BEST PROXY PROVIDERS -->
<section class="best-proxy">
    <div class="container-home">
        <div class="section-header">
            <!-- <span class="section-tag"><i class="fa-solid fa-chart-line"></i>Top Rated Providers</span> -->
            <h1>Best Proxy Providers <span>2025</span></h1>
            <p>Compare the top-rated proxy providers based on performance, features, and customer reviews.</p>
        </div>

        <?php
        // QUERY TOP 5 PROVIDERS FROM DATABASE
        $provider_cat = get_category_by_slug('provider-review');
        $provider_cat_id = $provider_cat ? $provider_cat->term_id : 0;

        $args = array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => 5, // Limit to 5 providers only
            'category__in' => array($provider_cat_id),
            'meta_key' => '_provider_rating',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        );

        $providers_query = new WP_Query($args);
        ?>

        <!-- Slider Wrapper -->
        <div class="proxy-slider-container">
            <!-- Navigation Buttons -->
            <button class="slider-nav prev">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="proxy-list">
                <?php if ($providers_query->have_posts()) : ?>
                    <?php $index = 0; ?>
                    <?php while ($providers_query->have_posts()) : $providers_query->the_post(); ?>
                        <?php
                        // Get provider data
                        $banner_data = get_post_meta(get_the_ID(), '_provider_banner', true);
                        $banner_data = $banner_data ? maybe_unserialize($banner_data) : array();

                        $pricing_data = get_post_meta(get_the_ID(), '_provider_pricing', true);
                        $pricing_plans = $pricing_data ? maybe_unserialize($pricing_data) : array();

                        $perfect_data = get_post_meta(get_the_ID(), '_provider_perfect', true);
                        $perfect_items = $perfect_data ? maybe_unserialize($perfect_data) : array();

                        // Extract data
                        $logo = isset($banner_data['logo']) ? $banner_data['logo'] : 'https://via.placeholder.com/150';
                        $title = get_the_title();
                        $summary = isset($banner_data['summary']) ? $banner_data['summary'] : 'No description available';
                        $rating = isset($banner_data['rating']) ? floatval($banner_data['rating']) : 0;

                        // Get price from recommended plan - CẬP NHẬT PHẦN NÀY
                        $price = '';
                        $price_unit = '';

                        if (is_array($pricing_plans)) {
                            foreach ($pricing_plans as $plan) {
                                if (isset($plan['is_recommended']) && $plan['is_recommended']) {
                                    if (isset($plan['price']) && !empty($plan['price'])) {
                                        // Lấy nguyên giá trị như user nhập
                                        $full_price = $plan['price'];

                                        // Tách số và đơn vị (60.34 / GB hoặc 60 / IP)
                                        if (preg_match('/^([\d,.]+)\s*\/\s*(.+)$/i', $full_price, $matches)) {
                                            $price = trim($matches[1]); // Số tiền
                                            $price_unit = trim($matches[2]); // Đơn vị
                                        } else {
                                            // Nếu không có format x / y, lấy toàn bộ
                                            $price = trim($full_price);
                                            $price_unit = 'GB'; // Default
                                        }
                                    }
                                    break;
                                }
                            }
                        }

                        // Get tags from categories (excluding Provider Review)
                        $categories = get_the_category();
                        $tags = array();
                        foreach ($categories as $cat) {
                            if ($cat->slug !== 'provider-review') {
                                $tags[] = $cat->name;
                            }
                        }

                        // Get advanced features from Perfect For (first 2 items)
                        $advanced = array();
                        if (is_array($perfect_items) && !empty($perfect_items)) {
                            $limited_items = array_slice($perfect_items, 0, 2);
                            foreach ($limited_items as $item) {
                                if (isset($item['title'])) {
                                    $advanced[] = $item['title'];
                                }
                            }
                        }

                        // Generate tags HTML
                        $tagsHTML = '';
                        foreach (array_slice($tags, 0, 1) as $tag) {
                            $badge_class = 'badge-best';
                            if (stripos($tag, 'premium') !== false) {
                                $badge_class = 'badge-flexible';
                            }
                            $tagsHTML .= '<span class="badge ' . $badge_class . '"><i class="fa-solid fa-medal"></i> ' . esc_html($tag) . '</span>';
                        }

                        // Generate advanced features HTML
                        $advancedHTML = '';
                        foreach ($advanced as $feature) {
                            $advancedHTML .= '<div class="feature-item"><i class="fa-solid fa-circle-check"></i> ' . esc_html($feature) . '</div>';
                        }

                        // Generate stars
                        $fullStars = floor($rating);
                        $starsHTML = str_repeat('★', $fullStars) . str_repeat('☆', 5 - $fullStars);

                        // Get post URL
                        $post_url = get_permalink();

                        $index++;
                        ?>

                        <div class="proxy-item" data-index="<?php echo $index; ?>">
                            <!-- Header với rank & logo -->
                            <div class="proxy-header">
                                <div class="proxy-rank-logo">
                                    <div class="proxy-rank">#<?php echo $index; ?></div>
                                </div>
                                <div class="proxy-logo-center">
                                    <i class="proxy-rank-star fa-solid fa-star"></i>
                                    <div class="proxy-logo">
                                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($title); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Body với content -->
                            <div class="proxy-body">
                                <div class="proxy-title">
                                    <h3><?php echo esc_html($title); ?></h3>
                                    <div class="proxy-badges"><?php echo $tagsHTML; ?></div>
                                </div>
                                <div class="proxy-rating-box">
                                    <div class="proxy-rating-top">
                                        <span class="stars"><?php echo $starsHTML; ?></span>
                                        <span class="rating-score"><?php echo number_format($rating, 1); ?></span>
                                    </div>
                                    <div class="rating-text">Based on reviews</div>
                                </div>

                                <div class="proxy-features">
                                    <?php echo $advancedHTML; ?>
                                </div>
                            </div>

                            <!-- Footer với price & button -->
                            <div class="proxy-footer">
                                <div class="proxy-price-box">
                                    <div class="price-label">STARTING FROM</div>
                                    <div class="price-value">
                                        <?php
                                        if (!empty($price)) {
                                            echo esc_html($price) . '$ / ' . esc_html($price_unit);
                                        } else {
                                            echo 'Contact';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <a href="<?php echo esc_url($post_url); ?>" class="btn-visit">
                                    Visit Provider
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>

                                <div class="verified-badge">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Verified Provider
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p style="color: #666; text-align: center; padding: 40px;">No providers found.</p>
                <?php endif; ?>
            </div>

            <button class="slider-nav next">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- Slider Dots -->
        <div class="slider-dots"></div>

        <div class="view-all">
            <a href="<?php echo esc_url(home_url('/reviews')) ?>" class="btn-view-all">
                See All Providers
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="about-us">
    <?php
    // Render About section from CPT
    if (function_exists('render_about_section')) {
        render_about_section();
    }
    ?>
</section>

<!-- DIRECTORY SECTION -->
<section class="directory">
    <div class="container-home">
        <div class="section-header">
            <!-- <span class="section-tag"><i class="fa-solid fa-globe"></i></i>Complete Directory</span> -->
            <h1>Proxy Services <span>Directory</span></h1>
            <p>Browse our comprehensive directory of proxy services organized by category and use case.</p>
        </div>

        <div class="directory-grid">
            <!-- Card 1 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <h3>Free Residential Proxies</h3>
                <p>Discover the best free residential proxy services for basic web scraping and browsing needs.</p>
                <ul class="directory-list">
                    <li>ProxyScrape</li>
                    <li>FreeProxyList</li>
                    <li>HideMy.name</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Free</span>
                    <span class="tag">Residential</span>
                    <span class="tag">Basic</span>
                </div>
                <button class="btn-load">Load 45 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>

            <!-- Card 2 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h3>Premium Residential Proxies</h3>
                <p>High-quality residential proxies with large IP pools and advanced targeting capabilities.</p>
                <ul class="directory-list">
                    <li>Oxylabs</li>
                    <li>Bright Data</li>
                    <li>Smartproxy</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Premium</span>
                    <span class="tag">High-Speed</span>
                    <span class="tag">24/7 Support</span>
                </div>
                <button class="btn-load">Load 38 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>

            <!-- Card 3 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-database"></i>
                </div>
                <h3>Datacenter Proxies</h3>
                <p>Fast and affordable datacenter proxies perfect for high-volume scraping and automation.</p>
                <ul class="directory-list">
                    <li>MyPrivateProxy</li>
                    <li>HighProxies</li>
                    <li>Proxy6.net</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Fast</span>
                    <span class="tag">Affordable</span>
                    <span class="tag">High Volume</span>
                </div>
                <button class="btn-load">Load 29 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>

            <!-- Card 4 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-network-wired"></i>
                </div>
                <h3>ISP Proxies</h3>
                <p>Static residential proxies combining datacenter speed with legitimacy of residential IPs.</p>
                <ul class="directory-list">
                    <li>Oxylabs ISP</li>
                    <li>Smartproxy ISP</li>
                    <li>Soax ISP</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Static</span>
                    <span class="tag">Fast</span>
                    <span class="tag">Reliable</span>
                </div>
                <button class="btn-load">Load 18 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>

            <!-- Card 5 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <h3>Mobile Proxies</h3>
                <p>Mobile device IPs for app testing, automation, and mobile-specific browsing activities.</p>
                <ul class="directory-list">
                    <li>Bright Data Mobile</li>
                    <li>Soax Mobile</li>
                    <li>IPRoyal Mobile</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Mobile</span>
                    <span class="tag">4G</span>
                    <span class="tag">Dynamic</span>
                </div>
                <button class="btn-load">Load 22 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>

            <!-- Card 6 -->
            <div class="directory-card">
                <div class="directory-icon">
                    <i class="fa-solid fa-piggy-bank"></i>
                </div>
                <h3>Budget-Friendly Proxies</h3>
                <p>Affordable proxy solutions that balance performance, uptime, and price.</p>
                <ul class="directory-list">
                    <li>Proxy-Cheap</li>
                    <li>Webshare</li>
                    <li>ProxyScrape</li>
                </ul>
                <div class="directory-tags">
                    <span class="tag">Budget</span>
                    <span class="tag">Stable</span>
                    <span class="tag">Shared</span>
                </div>
                <button class="btn-load">Load 15 Sites <i class="fa-solid fa-arrow-trend-up"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- GUIDES SECTION -->
<section class="guides">
    <div class="container-home">
        <div class="section-header">
            <!-- <span class="section-tag"><i class="fa-solid fa-book"></i> Featured Guides</span> -->
            <h1>Featured <span>Articles</span></h1>
            <p>Everything you need to know about proxies, VPNs, and web scraping from basics to advanced techniques.</p>
        </div>

        <?php
        // Get provider category ID to exclude
        $provider_cat = get_category_by_slug('provider-review');
        $provider_cat_id = $provider_cat ? $provider_cat->term_id : 0;

        // STEP 1: Get featured posts
        $featured_args = array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => 10,
            'category__not_in' => array($provider_cat_id),
            'meta_query' => array(
                array(
                    'key' => '_is_featured',
                    'value' => '1',
                    'compare' => '='
                )
            ),
            'orderby' => 'date',
            'order' => 'DESC'
        );

        $featured_query = new WP_Query($featured_args);
        $featured_posts = array();
        $featured_ids = array();

        if ($featured_query->have_posts()) {
            while ($featured_query->have_posts()) {
                $featured_query->the_post();
                $featured_posts[] = $post;
                $featured_ids[] = get_the_ID();
            }
            wp_reset_postdata();
        }

        $remaining_count = 10 - count($featured_posts);

        // STEP 2: If we need more posts, get by view count
        if ($remaining_count > 0) {
            $popular_args = array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => $remaining_count,
                'category__not_in' => array($provider_cat_id),
                'post__not_in' => $featured_ids, // Exclude already fetched featured posts
                'meta_key' => '_post_views_count',
                'orderby' => 'meta_value_num',
                'order' => 'DESC'
            );

            $popular_query = new WP_Query($popular_args);

            if ($popular_query->have_posts()) {
                while ($popular_query->have_posts()) {
                    $popular_query->the_post();
                    $featured_posts[] = $post;
                }
                wp_reset_postdata();
            }
        }

        // STEP 3: If still not enough, get latest posts
        $final_remaining = 10 - count($featured_posts);
        if ($final_remaining > 0) {
            $all_fetched_ids = array_merge($featured_ids, wp_list_pluck($featured_posts, 'ID'));

            $latest_args = array(
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => $final_remaining,
                'category__not_in' => array($provider_cat_id),
                'post__not_in' => $all_fetched_ids,
                'orderby' => 'date',
                'order' => 'DESC'
            );

            $latest_query = new WP_Query($latest_args);

            if ($latest_query->have_posts()) {
                while ($latest_query->have_posts()) {
                    $latest_query->the_post();
                    $featured_posts[] = $post;
                }
                wp_reset_postdata();
            }
        }
        ?>

        <?php if (!empty($featured_posts)): ?>
            <!-- Guides Slider Container -->
            <div class="guides-slider-container">
                <!-- Navigation Buttons -->
                <button class="guides-slider-nav prev" onclick="moveGuidesSlide(-1)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="guides-slider-wrapper">
                    <div class="guides-slider-track" id="guidesSliderTrack">
                        <?php foreach ($featured_posts as $guide_post):
                            $categories = get_the_category($guide_post->ID);
                            $tags_array = array();
                            foreach ($categories as $cat) {
                                if ($cat->slug !== 'provider-review') {
                                    $tags_array[] = $cat->name;
                                }
                            }

                            $featured_image = get_the_post_thumbnail_url($guide_post->ID, 'large');
                            if (!$featured_image) {
                                $featured_image = 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&q=80';
                            }

                            $is_featured = get_post_meta($guide_post->ID, '_is_featured', true) === '1';
                            $view_count = get_post_views($guide_post->ID);
                        ?>
                            <div class="guides-slide">
                                <a href="<?php echo esc_url(get_permalink($guide_post->ID)); ?>" class="guide-card">
                                    <?php if ($is_featured): ?>
                                        <div class="guide-featured-badge">
                                            <i class="fa-solid fa-star"></i> Featured
                                        </div>
                                    <?php endif; ?>

                                    <img src="<?php echo esc_url($featured_image); ?>"
                                        alt="<?php echo esc_attr($guide_post->post_title); ?>"
                                        class="guide-image">

                                    <div class="guide-content">
                                        <div class="guide-meta">
                                            <?php if (!empty($tags_array)): ?>
                                                <span class="guide-tag"><?php echo esc_html($tags_array[0]); ?></span>
                                            <?php endif; ?>
                                            <span class="guide-time"><?php echo get_the_date('M d, Y', $guide_post->ID); ?></span>
                                        </div>

                                        <h3><?php echo esc_html($guide_post->post_title); ?></h3>

                                        <p><?php echo esc_html(wp_trim_words($guide_post->post_excerpt ? $guide_post->post_excerpt : $guide_post->post_content, 15)); ?></p>

                                        <div class="guide-footer">
                                            <span class="guide-link">
                                                Read guide
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                            <?php if ($view_count > 0): ?>
                                                <span class="guide-views">
                                                    <i class="fa-solid fa-eye"></i> <?php echo number_format($view_count); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button class="guides-slider-nav next" onclick="moveGuidesSlide(1)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- Slider Dots -->
            <div class="guides-slider-dots" id="guidesSliderDots"></div>

        <?php else: ?>
            <p style="text-align: center; color: #666; padding: 40px 0;">No featured articles available yet.</p>
        <?php endif; ?>

        <div class="view-all">
            <a href="<?php echo esc_url(home_url('/blog')); ?>" class="btn-view-all">
                See All Guides
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>
    </div>
</section>

<script>
    // Guides Slider JavaScript - FIXED
    (function() {
        const track = document.getElementById('guidesSliderTrack');
        const dotsContainer = document.getElementById('guidesSliderDots');

        if (!track || !dotsContainer) return;

        const slides = track.querySelectorAll('.guides-slide');
        const totalSlides = slides.length;

        let currentSlide = 0;
        let slidesPerView = 3;

        // Detect slides per view based on screen width
        function updateSlidesPerView() {
            const width = window.innerWidth;

            if (width <= 639) {
                slidesPerView = 1;
            } else if (width <= 1023) {
                slidesPerView = 2;
            } else {
                slidesPerView = 3;
            }

            // Reset to valid slide position
            const maxSlide = getTotalPages() - 1;
            if (currentSlide > maxSlide) {
                currentSlide = maxSlide;
            }

            updateSlider();
            createDots();
        }

        // Calculate total pages
        function getTotalPages() {
            return Math.ceil(totalSlides / slidesPerView);
        }

        // Create dots
        function createDots() {
            dotsContainer.innerHTML = '';
            const totalPages = getTotalPages();

            if (totalPages <= 1) {
                return;
            }

            for (let i = 0; i < totalPages; i++) {
                const dot = document.createElement('button');
                dot.classList.add('slider-dot');
                if (i === currentSlide) dot.classList.add('active');
                dot.setAttribute('data-slide', i);
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
            }
        }

        // Update slider position - FIXED CALCULATION
        function updateSlider() {
            // Calculate slide width including gap
            const gap = slidesPerView === 3 ? 28 : (slidesPerView === 2 ? 20 : 0);
            const totalGap = (slidesPerView - 1) * gap;
            const slideWidth = (100 - (totalGap / track.offsetWidth * 100)) / slidesPerView;

            // Calculate offset: move by (slideWidth + gap%) per slide viewed
            const gapPercent = (gap / track.offsetWidth) * 100;
            const moveDistance = (slideWidth + gapPercent) * slidesPerView;
            const offset = currentSlide * moveDistance;

            track.style.transform = `translateX(-${offset}%)`;

            // Update dots
            const dots = dotsContainer.querySelectorAll('.slider-dot');
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });

            // Update navigation buttons
            updateNavButtons();
        }

        // Update navigation button states
        function updateNavButtons() {
            const prevBtn = document.querySelector('.guides-slider-nav.prev');
            const nextBtn = document.querySelector('.guides-slider-nav.next');
            const totalPages = getTotalPages();

            if (prevBtn) {
                prevBtn.disabled = currentSlide === 0;
                prevBtn.style.display = totalPages <= 1 ? 'none' : 'flex';
            }
            if (nextBtn) {
                nextBtn.disabled = currentSlide >= totalPages - 1;
                nextBtn.style.display = totalPages <= 1 ? 'none' : 'flex';
            }
        }

        // Go to specific slide
        function goToSlide(index) {
            const totalPages = getTotalPages();
            currentSlide = Math.max(0, Math.min(index, totalPages - 1));
            updateSlider();
        }

        // Move slide function (global scope)
        window.moveGuidesSlide = function(direction) {
            goToSlide(currentSlide + direction);
        };

        // Initialize
        updateSlidesPerView();

        // Handle window resize with debounce
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                updateSlidesPerView();
            }, 150);
        });

        // Touch/Swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        let isDragging = false;

        const wrapper = track.parentElement;

        wrapper.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            isDragging = true;
        }, {
            passive: true
        });

        wrapper.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            touchEndX = e.changedTouches[0].screenX;
        }, {
            passive: true
        });

        wrapper.addEventListener('touchend', (e) => {
            if (!isDragging) return;
            isDragging = false;
            handleSwipe();
        }, {
            passive: true
        });

        function handleSwipe() {
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    moveGuidesSlide(1);
                } else {
                    moveGuidesSlide(-1);
                }
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                moveGuidesSlide(-1);
            } else if (e.key === 'ArrowRight') {
                moveGuidesSlide(1);
            }
        });
    })();
</script>

<!-- PARTNERS SECTION -->
<section class="partners">
    <div class="container-home">
        <div class="section-header">
            <!-- <span class="section-tag"><i class="fa-solid fa-comment"></i> Customer Reviews</span> -->
            <h1>What Our <span>Partners Say</span></h1>
            <p>Trusted by leading proxy providers worldwide</p>
        </div>

        <?php
        // Get testimonials from database
        $testimonials = get_testimonials_data();
        ?>

        <div class="testimonials-slider">
            <button class="slider-nav prev" onclick="moveSlide(-1)">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="slider-wrapper">
                <div class="slider-track" id="sliderTrack">
                    <?php if (!empty($testimonials)): ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <?php
                            $rating = isset($testimonial['rating']) ? intval($testimonial['rating']) : 5;
                            $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                            $author_initial = substr($testimonial['author_name'], 0, 1);
                            ?>
                            <div class="slide">
                                <div class="testimonial-card">
                                    <div class="testimonial-stars"><?php echo $stars; ?></div>
                                    <p class="testimonial-text">"<?php echo esc_html($testimonial['comment']); ?>"</p>
                                    <div class="testimonial-author">
                                        <div class="author-avatar"><?php echo esc_html($author_initial); ?></div>
                                        <div class="author-info">
                                            <div><?php echo esc_html($testimonial['author_name']); ?></div>
                                            <p><?php echo esc_html($testimonial['author_role']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default testimonials nếu chưa có data -->
                        <div class="slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">★★★★★</div>
                                <p class="testimonial-text">"Outstanding service! The proxy solutions provided have significantly improved our data collection efficiency."</p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">J</div>
                                    <div class="author-info">
                                        <h4>John Doe</h4>
                                        <p>CEO at TechCorp</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <button class="slider-nav next" onclick="moveSlide(1)">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="slider-dots" id="sliderDots"></div>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="faqs-section">
    <div class="container-home">
        <?php
        // Get all FAQs from CPT
        $all_faqs = get_all_faqs();

        if (!empty($all_faqs)):
        ?>
            <div class="faq-section-wrapper">
                <!-- Left: Header -->
                <div class="faq-section-left">
                    <!-- <span class="section-tag"><i class="fa-solid fa-circle-question"></i> FAQs</span> -->
                    <h1>Frequently Asked <span style="color: #449df0;">Questions</span></h1>
                    <p>Have questions? Our FAQ section has you covered with quick answers to the most common inquiries.</p>
                </div>

                <!-- Right: FAQ List -->
                <div class="faq-section-right">
                    <div class="oxyl-faq-list">
                        <?php foreach ($all_faqs as $faq): ?>
                            <article class="oxyl-faq-item">
                                <h3 class="oxyl-faq-question">
                                    <span><?php echo esc_html($faq['question']); ?></span>
                                    <span class="toggle-icon">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </span>
                                </h3>
                                <div class="oxyl-faq-answer-container">
                                    <div class="oxyl-faq-answer-content">
                                        <div class="oxyl-faq-answer"><?php echo nl2br(esc_html($faq['answer'])); ?></div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666; padding: 40px 0;">No FAQs available at the moment.</p>
            <?php endif; ?>
            </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.oxyl-faq-question').forEach((question) => {
            question.addEventListener('click', function() {
                const faqItem = this.closest('.oxyl-faq-item');
                faqItem.classList.toggle('active_faq');
            });
        });
    });
</script>

<?php get_footer(); ?>