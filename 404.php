<?php

/**
 * Template Name: 404 Not Found Page
 */
?>

<?php get_header(); ?>

<!-- Main content -->
<main class="main-404">
    <div class="error-404-container">

        <!-- 404 Hero Section (Image + Text) -->
        <div class="error-404-hero">
            <!-- 404 Illustration -->
            <div class="error-404-illustration">
                <img src="<?php echo get_template_directory_uri(); ?>/images/404-illustration-removebg-preview.png" alt="404 Not Found">
            </div>

            <!-- Error Text -->
            <div class="error-404-text">
                <h1 class="error-404-title">OOPS!</h1>
                <h2 class="error-404-subtitle">Page not found</h2>
                <p class="error-404-description">
                    We couldn't find what you're looking for.<br>
                    Let's find a better place for you to go.
                </p>
            </div>
        </div>

        <!-- Search Box -->
        <div class="error-404-search">
            <form class="error-search-form" role="search" method="get">
                <input
                    type="text"
                    class="error-search-input"
                    placeholder="Search for articles, providers..."
                    name="s"
                    autocomplete="off" />
                <button type="submit" class="error-search-button" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                <!-- Search dropdown will be injected here by JS -->
            </form>
        </div>

        <!-- Category Buttons -->
        <div class="error-404-categories">
            <a href="<?php echo home_url('/category/provider-review/'); ?>" class="error-category-btn">
                <i class="fa-solid fa-star"></i>
                Provider Reviews
            </a>
            <a href="<?php echo home_url('/blog/'); ?>" class="error-category-btn">
                <i class="fa-solid fa-newspaper"></i>
                Blog Articles
            </a>
            <a href="<?php echo home_url('/about/'); ?>" class="error-category-btn">
                <i class="fa-solid fa-circle-info"></i>
                About Us
            </a>
        </div>

        <!-- Go Back Home Button -->
        <div class="error-404-home">
            <a href="<?php echo home_url('/'); ?>" class="error-home-btn">
                <i class="fa-solid fa-house"></i>
                Go back home
            </a>
        </div>

    </div>
</main>

<!-- Initialize 404 Search (reuses ProxySearch logic) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Wait for ProxySearch to be available
        function init404Search() {
            if (typeof ProxySearch === 'undefined') {
                setTimeout(init404Search, 50);
                return;
            }

            // Create ProxySearch instance for 404 page
            const search404 = new ProxySearch();

            // Override cacheElements to use 404 form
            search404.cacheElements = function() {
                const errorSearchForm = document.querySelector('.error-search-form');

                if (!errorSearchForm) {
                    console.error('404 search form not found!');
                    return;
                }

                this.searchInput = errorSearchForm.querySelector('.error-search-input');
                this.searchForm = errorSearchForm;
                this.searchButton = errorSearchForm.querySelector('.error-search-button');

                if (!this.searchInput || !this.searchForm) {
                    console.error('404 search elements not found!');
                    return;
                }

                console.log('✅ 404 Search initialized');
                this.createDropdown();
            };

            // Disable toggle behavior on 404 page (search is always visible)
            search404.toggleSearchForm = function() {
                // Do nothing - search form is always expanded on 404
            };

            // Re-initialize with 404 elements
            search404.cacheElements();
            search404.attachEvents();
        }

        init404Search();
    });
</script>

<?php get_footer(); ?>