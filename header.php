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
                        <ul>
                            <li><a href="<?php echo home_url('/'); ?>">proxies</a></li>
                            <li><a href="<?php echo home_url('/reviews'); ?>">reviews</a></li>
                            <li><a href="<?php echo home_url('/blog'); ?>">blog</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="header-search">
                    <form action="<?php echo home_url('/'); ?>" method="get" class="search-form" autocomplete="off">
                        <input
                            type="text"
                            name="s"
                            placeholder="Search..."
                            class="search-input"
                            autocomplete="off"
                            value="<?php echo get_search_query(); ?>">
                        <button type="submit" class="search-button">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </div>

                <div class="header-right">
                    <a href="#" class="btn btn-sign-in">sign in</a>
                    <a href="#" class="btn btn-start-free">Start Free Trial</a>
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
                <ul>
                    <li><a onclick="closeMobileMenu()" href="<?php echo esc_url(home_url('/')) ?>">proxies</a></li>
                    <li><a onclick="closeMobileMenu()" href="<?php echo esc_url(home_url('/reviews')) ?>">reviews</a></li>
                    <li><a onclick="closeMobileMenu()" href="<?php echo home_url('/blog'); ?>">blog</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-buttons">
                <a href="<?php echo esc_url(home_url('/')) ?>" class="btn btn-sign-in">sign in</a>
                <a href="<?php echo esc_url(home_url('/')) ?>" class="btn btn-start-free">Start Free Trial</a>
            </div>
        </div>
    </header>