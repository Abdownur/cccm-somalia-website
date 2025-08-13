<?php
/**
 * Sidebar template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar">
    
    <?php dynamic_sidebar('sidebar-1'); ?>
    
    <!-- Default widgets if no widgets are added -->
    <?php if (!dynamic_sidebar('sidebar-1')) : ?>
        
        <!-- Search Widget -->
        <div class="widget widget-search">
            <h3 class="widget-title">Search</h3>
            <?php get_search_form(); ?>
        </div>
        
        <!-- Recent Reports Widget -->
        <div class="widget widget-recent-reports">
            <h3 class="widget-title">Recent Reports</h3>
            <?php
            $recent_reports = new WP_Query(array(
                'post_type' => 'cccm_report',
                'posts_per_page' => 5,
                'post_status' => 'publish'
            ));
            
            if ($recent_reports->have_posts()) :
            ?>
                <ul class="widget-list">
                    <?php while ($recent_reports->have_posts()) : $recent_reports->the_post(); ?>
                        <li>
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            <span class="widget-date"><?php echo get_the_date(); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No reports available.</p>
            <?php endif; ?>
        </div>
        
        <!-- Recent Updates Widget -->
        <div class="widget widget-recent-updates">
            <h3 class="widget-title">Recent Updates</h3>
            <?php
            $recent_updates = new WP_Query(array(
                'post_type' => 'cccm_update',
                'posts_per_page' => 5,
                'post_status' => 'publish'
            ));
            
            if ($recent_updates->have_posts()) :
            ?>
                <ul class="widget-list">
                    <?php while ($recent_updates->have_posts()) : $recent_updates->the_post(); ?>
                        <li>
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            <span class="widget-date"><?php echo get_the_date(); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No updates available.</p>
            <?php endif; ?>
        </div>
        
        <!-- Categories Widget -->
        <div class="widget widget-categories">
            <h3 class="widget-title">Report Categories</h3>
            <?php
            $report_categories = get_terms(array(
                'taxonomy' => 'report_category',
                'hide_empty' => true,
            ));
            
            if ($report_categories && !is_wp_error($report_categories)) :
            ?>
                <ul class="widget-list">
                    <?php foreach ($report_categories as $category) : ?>
                        <li>
                            <a href="<?php echo get_term_link($category); ?>">
                                <?php echo esc_html($category->name); ?>
                                <span class="category-count">(<?php echo $category->count; ?>)</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p>No categories available.</p>
            <?php endif; ?>
        </div>
        
        <!-- Newsletter Widget -->
        <div class="widget widget-newsletter">
            <h3 class="widget-title">Stay Updated</h3>
            <p>Subscribe to receive the latest updates and reports.</p>
            <form class="widget-newsletter-form" method="post" action="">
                <input type="email" name="newsletter_email" placeholder="Your email address" required>
                <button type="submit" class="btn btn-primary btn-small">Subscribe</button>
                <?php wp_nonce_field('newsletter_signup', 'newsletter_nonce'); ?>
            </form>
        </div>
        
    <?php endif; ?>
    
</aside>