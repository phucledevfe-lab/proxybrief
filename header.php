<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="wrapper">
            <div class="header">
                <a href="<?php echo home_url('/'); ?>" class="header-left">
                    <div class="header-logo"></div>
                    <div class="header-name">ProxyFlow</div>
                </a>

                <div class="header-menu">
                    <nav>
                        <?php
                        if (has_nav_menu('primary-menu')) {
                            wp_nav_menu(array(
                                'theme_location' => 'primary-menu',
                                'container'      => false,
                                'menu_class'     => 'header-menu-list',
                                'fallback_cb'    => false,
                                'depth'          => 1
                            ));
                        } else {
                            echo '<ul class="header-menu-list">';
                            echo '<li><a href="' . home_url('/') . '">proxies</a></li>';
                            echo '<li><a href="' . home_url('/reviews') . '">reviews</a></li>';
                            echo '<li><a href="' . home_url('/blog') . '">blog</a></li>';
                            echo '<li><a href="#">licenses</a></li>';
                            echo '<li><a href="#">compliance</a></li>';
                            echo '</ul>';
                        }
                        ?>
                    </nav>
                </div>

                <div class="header-right">
                    <!-- Desktop Search - Nằm trong header-right -->
                    <div class="header-search desktop-search">
                        <form action="<?php echo home_url('/'); ?>" method="get" class="search-form" autocomplete="off">
                            <input
                                type="text"
                                name="s"
                                placeholder="Search..."
                                class="search-input"
                                autocomplete="off"
                                value="<?php echo get_search_query(); ?>">
                            <button type="button" class="search-button">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </form>
                    </div>
                    
                    <a href="#" class="btn btn-sign-in">sign in</a>
                    <a href="#" class="btn btn-start-free">Start Free Trial</a>
                </div>

                <!-- Mobile Search - Next to hamburger icon -->
                <div class="header-search mobile-search">
                    <form action="<?php echo home_url('/'); ?>" method="get" class="search-form" autocomplete="off">
                        <input
                            type="text"
                            name="s"
                            placeholder="Search proxies, articles..."
                            class="search-input"
                            autocomplete="off"
                            value="<?php echo get_search_query(); ?>">
                        <button type="button" class="search-button">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </div>

                <!-- Mobile Menu Icon -->
                <div class="icon-menu-mobile" onclick="toggleMobileMenu()">
                    <i class="menu-icon fa-solid fa-bars"></i>
                    <i class="close-icon fa-solid fa-xmark"></i>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Sidebar -->
        <div class="mobile-menu" id="mobileMenu">
            <nav>
                <?php
                if (has_nav_menu('primary-menu')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'header-menu-list',
                        'fallback_cb'    => false,
                        'depth'          => 1
                    ));
                } else {
                    echo '<ul class="header-menu-list">';
                    echo '<li><a onclick="closeMobileMenu()" href="' . home_url('/') . '">proxies</a></li>';
                    echo '<li><a onclick="closeMobileMenu()" href="' . home_url('/reviews') . '">reviews</a></li>';
                    echo '<li><a onclick="closeMobileMenu()" href="' . home_url('/blog') . '">blog</a></li>';
                    echo '</ul>';
                }
                ?>
            </nav>
            <div class="mobile-menu-buttons">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-sign-in">sign in</a>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-start-free">Start Free Trial</a>
            </div>
        </div>
    </header>

    <style>
        /* Mobile search - hidden by default */
        .mobile-search {
            display: none;
        }

        @media (max-width: 1024px) {
            /* Show mobile search on tablet/mobile */
            .mobile-search {
                display: flex !important;
            }
        }
    </style>
</body>

</html>