    <!-- Footer -->
    <footer>
        <div class="wrapper">
            <div class="footer-top">
                <nav>
                    <div class="footer-menu-title">Product</div>
                    <ul>
                        <li><a href="#">features</a></li>
                        <li><a href="#">pricing</a></li>
                        <li><a href="#">security</a></li>
                        <li><a href="#">roadmap</a></li>
                        <li><a href="#">changelog</a></li>
                    </ul>
                </nav>
                <nav>
                    <div class="footer-menu-title">Company</div>
                    <ul>
                        <li><a href="#">about</a></li>
                        <li><a href="#">blog</a></li>
                        <li><a href="#">careers</a></li>
                        <li><a href="#">press</a></li>
                        <li><a href="#">partners</a></li>
                    </ul>
                </nav>
                <nav>
                    <div class="footer-menu-title">Resources</div>
                    <ul>
                        <li><a href="#">documentation</a></li>
                        <li><a href="#">API reference</a></li>
                        <li><a href="#">guides</a></li>
                        <li><a href="#">community</a></li>
                        <li><a href="#">support</a></li>
                    </ul>
                </nav>
                <nav>
                    <div class="footer-menu-title">Legal</div>
                    <ul>
                        <li><a href="#">privacy</a></li>
                        <li><a href="#">terms</a></li>
                        <li><a href="#">cookie policy</a></li>
                        <li><a href="#">licenses</a></li>
                        <li><a href="#">compliance </a></li>
                    </ul>
                </nav>
            </div>
            <div class="footer-bottom">
                <div class="logo-footer">
                    <a href="<?= home_url('/'); ?>" class="header-left">
                    <div class="footer-logo"></div>
                    <div class="footer-name">TechFlow</div>
                </a>
                </div>
                <div class="footer-copyright">
                    © 2025 TechFlow. All rights reserved.
                </div>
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