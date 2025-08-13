<?php
/**
 * Archive template for Progress Updates - CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main updates-archive">
    <div class="container">
        
        <!-- Archive Header -->
        <header class="archive-header">
            <h1 class="archive-title">Progress Updates</h1>
            <p class="archive-description">Stay informed with the latest cluster activities, meeting minutes, and coordination updates from CCCM Somalia field operations.</p>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <span class="current">Progress Updates</span>
                </nav>
            </div>
        </header>

        <!-- Filters Section -->
        <div class="archive-filters">
            <div class="filter-group">
                <label for="update-year-filter">Filter by Year:</label>
                <select id="update-year-filter" class="filter-select">
                    <option value="">All Years</option>
                    <?php
                    global $wpdb;
                    $years = $wpdb->get_results("
                        SELECT DISTINCT YEAR(post_date) as year 
                        FROM {$wpdb->posts} 
                        WHERE post_type = 'cccm_update' 
                        AND post_status = 'publish' 
                        ORDER BY year DESC
                    ");
                    foreach ($years as $year) :
                    ?>
                        <option value="<?php echo esc_attr($year->year); ?>"><?php echo esc_html($year->year); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="update-month-filter">Filter by Month:</label>
                <select id="update-month-filter" class="filter-select">
                    <option value="">All Months</option>
                    <?php
                    $months = array(
                        '01' => 'January', '02' => 'February', '03' => 'March',
                        '04' => 'April', '05' => 'May', '06' => 'June',
                        '07' => 'July', '08' => 'August', '09' => 'September',
                        '10' => 'October', '11' => 'November', '12' => 'December'
                    );
                    foreach ($months as $num => $name) :
                    ?>
                        <option value="<?php echo $num; ?>"><?php echo $name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <div class="search-filter">
                    <input type="search" id="update-search" placeholder="Search updates..." class="search-input">
                    <button type="button" class="search-btn">Search</button>
                </div>
            </div>
        </div>

        <!-- Updates Timeline -->
        <div class="updates-timeline" id="updates-container">
            
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article class="update-timeline-item" data-year="<?php echo get_the_date('Y'); ?>" data-month="<?php echo get_the_date('m'); ?>">
                        
                        <div class="timeline-marker">
                            <div class="timeline-date">
                                <span class="timeline-day"><?php echo get_the_date('d'); ?></span>
                                <span class="timeline-month"><?php echo get_the_date('M'); ?></span>
                                <span class="timeline-year"><?php echo get_the_date('Y'); ?></span>
                            </div>
                        </div>
                        
                        <div class="timeline-content card">
                            
                            <div class="update-header">
                                <div class="update-meta">
                                    <span class="update-date">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3Z" stroke="currentColor" stroke-width="2"/>
                                            <path d="M16 1V5" stroke="currentColor" stroke-width="2"/>
                                            <path d="M8 1V5" stroke="currentColor" stroke-width="2"/>
                                            <path d="M3 9H21" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <?php echo get_the_date('F j, Y'); ?>
                                    </span>
                                    
                                    <?php if (get_the_modified_date() !== get_the_date()) : ?>
                                        <span class="update-modified">
                                            Updated: <?php echo get_the_modified_date('F j, Y'); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <h2 class="update-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </div>
                            
                            <div class="update-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <div class="update-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">Read Full Update</a>
                                
                                <?php
                                // Check for attachments
                                $attachments = get_attached_media('', get_the_ID());
                                if ($attachments) :
                                ?>
                                    <span class="attachment-indicator">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                            <path d="M21.44 11.05L12.25 20.24C11.1242 21.3658 9.59722 21.9983 8.005 21.9983C6.41278 21.9983 4.88583 21.3658 3.76 20.24C2.63417 19.1142 2.00166 17.5872 2.00166 15.995C2.00166 14.4028 2.63417 12.8758 3.76 11.75L12.33 3.18C13.1258 2.38417 14.2092 1.93417 15.34 1.93417C16.4708 1.93417 17.5542 2.38417 18.35 3.18C19.1458 3.97583 19.5958 5.05917 19.5958 6.19C19.5958 7.32083 19.1458 8.40417 18.35 9.2L10.28 17.27C9.88167 17.6683 9.34833 17.8933 8.79 17.8933C8.23167 17.8933 7.69833 17.6683 7.3 17.27C6.90167 16.8717 6.67667 16.3383 6.67667 15.78C6.67667 15.2217 6.90167 14.6883 7.3 14.29L15.07 6.52" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <?php echo count($attachments); ?> attachment<?php echo count($attachments) > 1 ? 's' : ''; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            <?php else : ?>
                
                <div class="no-updates">
                    <div class="no-content-message">
                        <h3>No Updates Found</h3>
                        <p>There are currently no progress updates available. Please check back later or contact us for more information.</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary">Contact Us</a>
                    </div>
                </div>
                
            <?php endif; ?>
            
        </div>

        <!-- Pagination -->
        <?php if (have_posts()) : ?>
            <div class="archive-pagination">
                <?php
                the_posts_pagination(array(
                    'prev_text' => __('← Previous Updates', 'cccm-somalia'),
                    'next_text' => __('Next Updates →', 'cccm-somalia'),
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . __('Page', 'cccm-somalia') . ' </span>',
                ));
                ?>
            </div>
        <?php endif; ?>

        <!-- Subscribe Section -->
        <div class="updates-subscribe-section section">
            <div class="subscribe-card card">
                <div class="subscribe-content">
                    <h3>Stay Updated</h3>
                    <p>Subscribe to receive notifications when new progress updates are published.</p>
                    <form class="newsletter-form" method="post" action="">
                        <div class="form-group">
                            <input type="email" name="newsletter_email" placeholder="Enter your email address" required>
                            <button type="submit" class="btn btn-primary">Subscribe to Updates</button>
                        </div>
                        <?php wp_nonce_field('newsletter_signup', 'newsletter_nonce'); ?>
                    </form>
                </div>
                <div class="subscribe-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                        <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        <path d="M22 6L12 13L2 6" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
// Updates filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const yearFilter = document.getElementById('update-year-filter');
    const monthFilter = document.getElementById('update-month-filter');
    const searchInput = document.getElementById('update-search');
    const searchBtn = document.querySelector('.search-btn');
    const updatesContainer = document.getElementById('updates-container');
    const updateItems = document.querySelectorAll('.update-timeline-item');

    function filterUpdates() {
        const selectedYear = yearFilter.value;
        const selectedMonth = monthFilter.value;
        const searchTerm = searchInput.value.toLowerCase();

        updateItems.forEach(item => {
            const year = item.dataset.year;
            const month = item.dataset.month;
            const title = item.querySelector('.update-title').textContent.toLowerCase();
            const excerpt = item.querySelector('.update-excerpt').textContent.toLowerCase();

            let showItem = true;

            // Year filter
            if (selectedYear && year !== selectedYear) {
                showItem = false;
            }

            // Month filter
            if (selectedMonth && month !== selectedMonth) {
                showItem = false;
            }

            // Search filter
            if (searchTerm && !title.includes(searchTerm) && !excerpt.includes(searchTerm)) {
                showItem = false;
            }

            item.style.display = showItem ? 'flex' : 'none';
        });

        // Show no results message if no items are visible
        const visibleItems = Array.from(updateItems).filter(item => item.style.display !== 'none');
        const noUpdatesMessage = document.querySelector('.no-updates');
        
        if (visibleItems.length === 0 && updateItems.length > 0) {
            if (!noUpdatesMessage) {
                const noResultsDiv = document.createElement('div');
                noResultsDiv.className = 'no-updates';
                noResultsDiv.innerHTML = '<div class="no-content-message"><h3>No Updates Match Your Filters</h3><p>Try adjusting your search criteria or clearing the filters.</p></div>';
                updatesContainer.appendChild(noResultsDiv);
            }
        } else if (noUpdatesMessage && visibleItems.length > 0) {
            noUpdatesMessage.remove();
        }
    }

    // Event listeners
    yearFilter.addEventListener('change', filterUpdates);
    monthFilter.addEventListener('change', filterUpdates);
    searchInput.addEventListener('input', filterUpdates);
    searchBtn.addEventListener('click', filterUpdates);
    
    // Enter key for search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            filterUpdates();
        }
    });
});
</script>

<?php get_footer(); ?>