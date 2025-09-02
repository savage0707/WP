<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Demo_Theme
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-widget">
                    <h3><?php _e( 'About Us', 'demo-theme' ); ?></h3>
                    <p><?php _e( 'This is a demo WordPress theme showcasing modern web design principles and best practices.', 'demo-theme' ); ?></p>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Quick Links', 'demo-theme' ); ?></h3>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer-menu',
                        'menu_class'     => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Contact Info', 'demo-theme' ); ?></h3>
                    <p><?php _e( 'Email: info@example.com', 'demo-theme' ); ?></p>
                    <p><?php _e( 'Phone: (555) 123-4567', 'demo-theme' ); ?></p>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Follow Us', 'demo-theme' ); ?></h3>
                    <div class="social-links">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Twitter</a>
                        <a href="#" class="social-link">Instagram</a>
                    </div>
                </div>
            </div>

            <div class="site-info">
                <p>
                    &copy; <?php echo date( 'Y' ); ?> 
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>. 
                    <?php _e( 'All rights reserved.', 'demo-theme' ); ?>
                </p>
                <p>
                    <?php _e( 'Powered by', 'demo-theme' ); ?> 
                    <a href="<?php echo esc_url( __( 'https://wordpress.org/', 'demo-theme' ) ); ?>">
                        <?php _e( 'WordPress', 'demo-theme' ); ?>
                    </a>
                </p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
