<?php
/**
 * 404 Error Page template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main error-404">
    <div class="container">
        
        <div class="error-404-content">
            
            <!-- Error Icon and Message -->
            <div class="error-header">
                <div class="error-icon">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        <path d="M15 9L9 15" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        <path d="M9 9L15 15" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                    </svg>
                </div>
                
                <h1 class="error-title">404 - Page Not Found</h1>
                <p class="error-description">
                    Sorry, the page you are looking for could not be found. It may have been moved, deleted, or you may have entered an incorrect URL.
                </p>
            </div>

            <!-- Search Section -->
            <div class="error-search-section">
                <div class="search-card card">
                    <h3>Search Our Site</h3>
                    <p>Try searching for what you're looking for:</p>
                    <?php get_search_form(); ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="error-quick-links">
                <h3>Popular Pages</h3>
                <div class="quick-links-grid">
                    
                    <a href="<?php echo home_url(); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M9 22V12H15V22" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Home</h4>
                        <p>Return to the homepage</p>
                    </a>
                    
                    <a href="<?php echo home_url('/reports'); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M14 2V8H20" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M16 13H8" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M16 17H8" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M10 9H9H8" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Reports</h4>
                        <p>Browse our latest reports</p>
                    </a>
                    
                    <a href="<?php echo home_url('/dashboards'); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M3 3V21H21V3H3ZM9 17H7V10H9V17ZM13 17H11V7H13V17ZM17 17H15V13H17V17Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Dashboards</h4>
                        <p>View interactive dashboards</p>
                    </a>
                    
                    <a href="<?php echo home_url('/updates'); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Progress Updates</h4>
                        <p>Read the latest updates</p>
                    </a>
                    
                    <a href="<?php echo home_url('/resources'); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M9 7H15" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M9 11H15" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M9 15H10" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Resources</h4>
                        <p>Access training materials</p>
                    </a>
                    
                    <a href="<?php echo home_url('/contact'); ?>" class="quick-link-item card">
                        <div class="link-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M22 6L12 13L2 6" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h4>Contact</h4>
                        <p>Get in touch with us</p>
                    </a>
                    
                </div>
            </div>

            <!-- Recent Content -->
            <div class="error-recent-content">
                <h3>Recent Content</h3>
                <div class="recent-content-grid">
                    
                    <!-- Recent Reports -->
                    <div class="recent-section">
                        <h4>Latest Reports</h4>
                        <?php
                        $recent_reports = new WP_Query(array(
                            'post_type' => 'cccm_report',
                            'posts_per_page' => 3,
                            'post_status' => 'publish'
                        ));
                        
                        if ($recent_reports->have_posts()) :
                        ?>
                            <ul class="recent-list">
                                <?php while ($recent_reports->have_posts()) : $recent_reports->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <span class="recent-date"><?php echo get_the_date(); ?></span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <?php wp_reset_postdata(); ?>
                        <?php else : ?>
                            <p>No reports available.</p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Recent Updates -->
                    <div class="recent-section">
                        <h4>Latest Updates</h4>
                        <?php
                        $recent_updates = new WP_Query(array(
                            'post_type' => 'cccm_update',
                            'posts_per_page' => 3,
                            'post_status' => 'publish'
                        ));
                        
                        if ($recent_updates->have_posts()) :
                        ?>
                            <ul class="recent-list">
                                <?php while ($recent_updates->have_posts()) : $recent_updates->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <span class="recent-date"><?php echo get_the_date(); ?></span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <?php wp_reset_postdata(); ?>
                        <?php else : ?>
                            <p>No updates available.</p>
                        <?php endif; ?>
                    </div>
                    
                </div>
            </div>

            <!-- Help Section -->
            <div class="error-help-section">
                <div class="help-card card">
                    <h3>Need Help?</h3>
                    <p>If you believe this is an error or you need assistance finding specific information, please don't hesitate to contact us.</p>
                    <div class="help-actions">
                        <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary">Contact Support</a>
                        <a href="<?php echo home_url(); ?>" class="btn btn-secondary">Go to Homepage</a>
                    </div>
                </div>
            </div>

        </div>
        
    </div>
</main>

<?php get_footer(); ?>