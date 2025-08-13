<?php
/**
 * Footer template for CCCM Cluster Somalia Theme
 * Domain: https://som-imcccmcluster.com/
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            
            <!-- Footer Widgets -->
            <?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) || is_active_sidebar( 'footer-4' ) ) : ?>
                <div class="footer-widgets">
                    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-1' ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-2' ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-3' ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar( 'footer-4' ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <!-- Default Footer Content -->
                <div class="footer-content">
                    
                    <!-- Footer Info -->
                    <div class="footer-section footer-info">
                        <div class="footer-logo">
                            <img src="https://imagizer.imageshack.com/img924/7584/JRSYYh.png" 
                                 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" 
                                 class="footer-logo-img">
                        </div>
                        <div class="footer-description">
                            <h3><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h3>
                            <p><?php esc_html_e( 'Coordinating humanitarian response and camp management across Somalia.', 'cccm-somalia' ); ?></p>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-section footer-links">
                        <h4><?php esc_html_e( 'Quick Links', 'cccm-somalia' ); ?></h4>
                        <ul class="footer-menu">
                            <li><a href="<?php echo esc_url( home_url( '/reports' ) ); ?>"><?php esc_html_e( 'Reports', 'cccm-somalia' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/dashboards' ) ); ?>"><?php esc_html_e( 'Dashboards', 'cccm-somalia' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/updates' ) ); ?>"><?php esc_html_e( 'Progress Updates', 'cccm-somalia' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/resources' ) ); ?>"><?php esc_html_e( 'Resources', 'cccm-somalia' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'cccm-somalia' ); ?></a></li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="footer-section footer-contact">
                        <h4><?php esc_html_e( 'Contact Information', 'cccm-somalia' ); ?></h4>
                        <div class="contact-details">
                            <p><strong><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong></p>
                            <p><?php esc_html_e( 'Email: info@som-imcccmcluster.com', 'cccm-somalia' ); ?></p>
                            <p><?php esc_html_e( 'Website: som-imcccmcluster.com', 'cccm-somalia' ); ?></p>
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="footer-section footer-newsletter">
                        <h4><?php esc_html_e( 'Stay Updated', 'cccm-somalia' ); ?></h4>
                        <p><?php esc_html_e( 'Subscribe to receive the latest updates and reports.', 'cccm-somalia' ); ?></p>
                        <form class="newsletter-form" method="post" action="">
                            <input type="email" name="newsletter_email" placeholder="<?php esc_attr_e( 'Enter your email', 'cccm-somalia' ); ?>" required>
                            <button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'cccm-somalia' ); ?></button>
                            <?php wp_nonce_field( 'newsletter_signup', 'newsletter_nonce' ); ?>
                        </form>
                    </div>

                </div>
            <?php endif; ?>

            <!-- Partner Logos Section -->
            <div class="footer-partners">
                <h4><?php esc_html_e( 'Our Partners', 'cccm-somalia' ); ?></h4>
                <div class="partner-logos">
                    <!-- Partner logos will be added here -->
                    <div class="partner-placeholder">
                        <p><?php esc_html_e( 'Partner logos will be displayed here', 'cccm-somalia' ); ?></p>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>
                        <?php
                        /* translators: %s is the current year */
                        printf( esc_html__( '&copy; %s CCCM Cluster Somalia. All rights reserved.', 'cccm-somalia' ), esc_html( wp_date( 'Y' ) ) );
                        ?>
                    </p>
                </div>
                <div class="footer-legal">
                    <a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'cccm-somalia' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/terms-of-service' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'cccm-somalia' ); ?></a>
                </div>
            </div>

        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>