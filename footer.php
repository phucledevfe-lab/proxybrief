    <!-- Footer -->
    <footer>
        <div class="wrapper">
            <div class="footer-top">
                <nav>
                    <div class="logo-footer">
                        <a href="<?php echo home_url('/'); ?>" class="header-left">
                            <div class="header-logo"></div>
                            <div class="header-name">ProxyFlow</div>
                        </a>
                        <div class="logo-description">Make the right proxy decisions with our honest provider reviews, data-driven research</div>
                    </div>
                    <!-- Social Media Boxes -->
                    <div class="footer-social-boxes">
                        <a href="https://twitter.com/yourprofile" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="Twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="https://youtube.com/@yourchannel" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="https://discord.gg/yourinvite" target="_blank" rel="noopener noreferrer" class="social-box" aria-label="Discord">
                            <i class="fa-brands fa-discord"></i>
                        </a>
                    </div>
                </nav>

                <nav>
                    <div class="footer-menu-title">Soaplite</div>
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
                    <div class="footer-menu-title">Proxies</div>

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
                    <div class="footer-menu-title">Reviews</div>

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
                © 2025 TechFlow. All rights reserved.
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