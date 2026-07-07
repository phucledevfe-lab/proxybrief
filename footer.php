    <!-- Footer -->
    <footer>
        <div class="wrapper">
            <div class="footer-top">
                <nav>
                    <div class="logo-footer">
                        <a href="<?php echo home_url('/'); ?>" class="header-left">
                            <div class="footer-logo">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/Proxybrief primary logo.png" alt="Proxybrief">
                            </div>
                        </a>
                        <div class="logo-description"></div>
                    </div>
                </nav>

                <nav>
                    <div class="footer-menu-title">Proxybrief</div>
                    <?php
                    if (has_nav_menu('footer-proxies-menu-soaplite')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer-proxies-menu-soaplite',
                            'container'      => false,
                            'menu_class'     => 'footer-proxies-list',
                            'fallback_cb'    => false,
                            'depth'          => 1
                        ));
                    } else {
                        // Fallback nếu chưa assign menu
                        echo '<ul class="footer-proxies-list">';
                        echo '<li> <li><a href="#">About</a></li>';
                        echo '<li><a href="#">Blog</a></li>';
                        echo '<li><a href="#">Reviews</a></li>';
                        echo '<li><a href="#">licenses</a></li>';
                        echo '<li><a href="#">compliance </a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>

                <nav>
                    <div class="footer-menu-title">Best</div>

                    <?php
                    if (has_nav_menu('footer-proxies-menu-proxies')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer-proxies-menu-proxies',
                            'container'      => false,
                            'menu_class'     => 'footer-proxies-list',
                            'fallback_cb'    => false,
                            'depth'          => 1
                        ));
                    } else {
                        // Fallback nếu chưa assign menu
                        echo '<ul class="footer-proxies-list">';
                        echo '<li><a href="#">Free Residential Proxies</a></li>';
                        echo '<li><a href="#">Premium Residential Proxies</a></li>';
                        echo '<li><a href="#">Datacenter Proxies</a></li>';
                        echo '<li><a href="#">ISP Proxies</a></li>';
                        echo '<li><a href="#">Mobile Proxies</a></li>';
                        echo '<li><a href="#">Budget-Friendly Proxies</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>
                <nav>
                    <div class="footer-menu-title">Providers</div>

                    <?php
                    if (has_nav_menu('footer-proxies-menu-reviews')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer-proxies-menu-reviews',
                            'container'      => false,
                            'menu_class'     => 'footer-proxies-list',
                            'fallback_cb'    => false,
                            'depth'          => 1
                        ));
                    } else {
                        // Fallback nếu chưa assign menu
                        echo '<ul class="footer-proxies-list">';
                        echo '<li><a href="#">Decodo Review</a></li>';
                        echo '<li><a href="#">Oxylabs Review</a></li>';
                        echo '<li><a href="#">Bright Data Review</a></li>';
                        echo '<li><a href="#">Webshare Review</a></li>';
                        echo '<li><a href="#">Read More Review</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>
            </div>
            <div class="footer-bottom">
                © 2026 Proxybrief. All rights reserved.
            </div>
        </div>
    </footer>
    <script>
        const WP_HOME = "<?= home_url(); ?>";
        const WP_REVIEWS = "<?= home_url('/reviews'); ?>";
    </script>
    <!-- Nhúng file Script -->
    <?php wp_footer(); ?>
    </body>

    </html>