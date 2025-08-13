<?php
/**
 * Homepage template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main homepage">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">CCCM Cluster Somalia</h1>
                    <p class="hero-subtitle">Coordinating humanitarian response and camp management across Somalia</p>
                    <p class="hero-description">Access the latest reports, dashboards, and resources from the Camp Coordination and Camp Management Cluster in Somalia.</p>
                    <div class="hero-actions">
                        <a href="<?php echo esc_url( home_url( '/reports' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'View Reports', 'cccm-somalia' ); ?></a>
                        <a href="<?php echo esc_url( home_url( '/dashboards' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Live Dashboards', 'cccm-somalia' ); ?></a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://imagizer.imageshack.com/img924/7584/JRSYYh.png" alt="CCCM Cluster Somalia" class="hero-logo">
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="quick-links-section section">
        <div class="container">
            <h2 class="section-title">Quick Access</h2>
            <div class="quick-links-grid">
                
                <div class="quick-link-card card">
                    <div class="card-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                            <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h3>Reports</h3>
                    <p>Access monthly, quarterly, and annual reports with detailed humanitarian data and analysis.</p>
                    <a href="<?php echo esc_url( home_url( '/reports' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Reports', 'cccm-somalia' ); ?></a>
                </div>

                <div class="quick-link-card card">
                    <div class="card-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                            <path d="M3 3V21H21V3H3ZM9 17H7V10H9V17ZM13 17H11V7H13V17ZM17 17H15V13H17V17Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h3>Live Dashboards</h3>
                    <p>Interactive Power BI, R Shiny, and ArcGIS dashboards with real-time humanitarian data.</p>
                    <a href="<?php echo home_url('/dashboards'); ?>" class="btn btn-primary">View Dashboards</a>
                </div>

                <div class="quick-link-card card">
                    <div class="card-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h3>Progress Updates</h3>
                    <p>Latest cluster activities, meeting minutes, and coordination updates from the field.</p>
                    <a href="<?php echo home_url('/updates'); ?>" class="btn btn-primary">Read Updates</a>
                </div>

                <div class="quick-link-card card">
                    <div class="card-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19Z" stroke="currentColor" stroke-width="2" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h3>Resources</h3>
                    <p>Training materials, SOPs, guidelines, and tools for humanitarian coordination.</p>
                    <a href="<?php echo home_url('/resources'); ?>" class="btn btn-primary">Access Resources</a>
                </div>

            </div>
        </div>
    </section>

    <!-- Latest Content Section -->
    <section class="latest-content-section section">
        <div class="container">
            
            <!-- Latest Reports -->
            <div class="content-block">
                <div class="content-header">
                    <h2>Latest Reports</h2>
                    <a href="<?php echo home_url('/reports'); ?>" class="view-all-link">View All Reports →</a>
                </div>
                <div class="content-grid">
                    <?php
                    $latest_reports = new WP_Query(array(
                        'post_type' => 'cccm_report',
                        'posts_per_page' => 3,
                        'post_status' => 'publish'
                    ));
                    
                    if ($latest_reports->have_posts()) :
                        while ($latest_reports->have_posts()) : $latest_reports->the_post();
                    ?>
                        <div class="content-card card">
                            <div class="card-meta">
                                <span class="card-date"><?php echo get_the_date(); ?></span>
                                <?php
                                $categories = get_the_terms(get_the_ID(), 'report_category');
                                if ($categories && !is_wp_error($categories)) :
                                    foreach ($categories as $category) :
                                ?>
                                    <span class="card-category"><?php echo esc_html($category->name); ?></span>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-small">Download</a>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <div class="no-content">
                            <p>No reports available yet. <a href="<?php echo admin_url('post-new.php?post_type=cccm_report'); ?>">Add the first report</a>.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Latest Dashboards -->
            <div class="content-block">
                <div class="content-header">
                    <h2>Featured Dashboards</h2>
                    <a href="<?php echo home_url('/dashboards'); ?>" class="view-all-link">View All Dashboards →</a>
                </div>
                <div class="content-grid">
                    <?php
                    $latest_dashboards = new WP_Query(array(
                        'post_type' => 'cccm_dashboard',
                        'posts_per_page' => 3,
                        'post_status' => 'publish'
                    ));
                    
                    if ($latest_dashboards->have_posts()) :
                        while ($latest_dashboards->have_posts()) : $latest_dashboards->the_post();
                    ?>
                        <div class="content-card card">
                            <div class="card-meta">
                                <?php
                                $dashboard_types = get_the_terms(get_the_ID(), 'dashboard_type');
                                if ($dashboard_types && !is_wp_error($dashboard_types)) :
                                    foreach ($dashboard_types as $type) :
                                ?>
                                    <span class="card-category dashboard-type"><?php echo esc_html($type->name); ?></span>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-small">View Dashboard</a>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <div class="no-content">
                            <p>No dashboards available yet. <a href="<?php echo admin_url('post-new.php?post_type=cccm_dashboard'); ?>">Add the first dashboard</a>.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Latest Updates -->
            <div class="content-block">
                <div class="content-header">
                    <h2>Recent Updates</h2>
                    <a href="<?php echo home_url('/updates'); ?>" class="view-all-link">View All Updates →</a>
                </div>
                <div class="updates-list">
                    <?php
                    $latest_updates = new WP_Query(array(
                        'post_type' => 'cccm_update',
                        'posts_per_page' => 4,
                        'post_status' => 'publish'
                    ));
                    
                    if ($latest_updates->have_posts()) :
                        while ($latest_updates->have_posts()) : $latest_updates->the_post();
                    ?>
                        <div class="update-item">
                            <div class="update-date">
                                <span class="date-day"><?php echo get_the_date('d'); ?></span>
                                <span class="date-month"><?php echo get_the_date('M'); ?></span>
                            </div>
                            <div class="update-content">
                                <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            </div>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <div class="no-content">
                            <p>No updates available yet. <a href="<?php echo admin_url('post-new.php?post_type=cccm_update'); ?>">Add the first update</a>.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Stay Connected</h2>
                <p>Subscribe to our newsletter for the latest updates and reports from CCCM Cluster Somalia.</p>
                <form class="newsletter-form-inline" method="post" action="">
                    <input type="email" name="newsletter_email" placeholder="Enter your email address" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                    <?php wp_nonce_field('newsletter_signup', 'newsletter_nonce'); ?>
                </form>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>