<?php
/**
 * Archive template for Reports - CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main reports-archive">
    <div class="container">
        
        <!-- Archive Header -->
        <header class="archive-header">
            <h1 class="archive-title">Reports</h1>
            <p class="archive-description">Access comprehensive reports including monthly updates, quarterly assessments, annual reviews, and thematic analyses from CCCM Cluster Somalia.</p>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <span class="current">Reports</span>
                </nav>
            </div>
        </header>

        <!-- Filters Section -->
        <div class="archive-filters">
            <div class="filter-group">
                <label for="report-category-filter">Filter by Category:</label>
                <select id="report-category-filter" class="filter-select">
                    <option value="">All Categories</option>
                    <?php
                    $categories = get_terms(array(
                        'taxonomy' => 'report_category',
                        'hide_empty' => false,
                    ));
                    foreach ($categories as $category) :
                    ?>
                        <option value="<?php echo esc_attr($category->slug); ?>" <?php selected(get_query_var('report_category'), $category->slug); ?>>
                            <?php echo esc_html($category->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="report-year-filter">Filter by Year:</label>
                <select id="report-year-filter" class="filter-select">
                    <option value="">All Years</option>
                    <?php
                    global $wpdb;
                    $years = $wpdb->get_results("
                        SELECT DISTINCT YEAR(post_date) as year 
                        FROM {$wpdb->posts} 
                        WHERE post_type = 'cccm_report' 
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
                <div class="search-filter">
                    <input type="search" id="report-search" placeholder="Search reports..." class="search-input">
                    <button type="button" class="search-btn">Search</button>
                </div>
            </div>
        </div>

        <!-- Reports Grid -->
        <div class="reports-grid" id="reports-container">
            
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article class="report-card card" data-categories="<?php echo esc_attr(implode(' ', wp_get_object_terms(get_the_ID(), 'report_category', array('fields' => 'slugs')))); ?>" data-year="<?php echo get_the_date('Y'); ?>">
                        
                        <div class="report-meta">
                            <span class="report-date"><?php echo get_the_date(); ?></span>
                            <?php
                            $categories = get_the_terms(get_the_ID(), 'report_category');
                            if ($categories && !is_wp_error($categories)) :
                                foreach ($categories as $category) :
                            ?>
                                <span class="report-category category-<?php echo esc_attr($category->slug); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </span>
                            <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                        
                        <h2 class="report-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <div class="report-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <div class="report-actions">
                            <?php
                            // Get file attachment
                            $file_url = get_post_meta(get_the_ID(), 'report_file_url', true);
                            $file_size = get_post_meta(get_the_ID(), 'report_file_size', true);
                            $file_type = get_post_meta(get_the_ID(), 'report_file_type', true);
                            
                            if ($file_url) :
                            ?>
                                <a href="<?php echo esc_url($file_url); ?>" class="btn btn-primary download-btn" target="_blank">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M21 15V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V15" stroke="currentColor" stroke-width="2"/>
                                        <path d="M7 10L12 15L17 10" stroke="currentColor" stroke-width="2"/>
                                        <path d="M12 15V3" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Download
                                    <?php if ($file_type) : ?>
                                        <span class="file-type"><?php echo strtoupper(esc_html($file_type)); ?></span>
                                    <?php endif; ?>
                                    <?php if ($file_size) : ?>
                                        <span class="file-size">(<?php echo esc_html($file_size); ?>)</span>
                                    <?php endif; ?>
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">View Details</a>
                            <?php endif; ?>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            <?php else : ?>
                
                <div class="no-reports">
                    <div class="no-content-message">
                        <h3>No Reports Found</h3>
                        <p>There are currently no reports available. Please check back later or contact us for more information.</p>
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
                    'prev_text' => __('← Previous Reports', 'cccm-somalia'),
                    'next_text' => __('Next Reports →', 'cccm-somalia'),
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . __('Page', 'cccm-somalia') . ' </span>',
                ));
                ?>
            </div>
        <?php endif; ?>

        <!-- Loading Indicator -->
        <div id="loading-indicator" class="loading-indicator" style="display: none;">
            <div class="spinner"></div>
            <p>Loading reports...</p>
        </div>

    </div>
</main>

<script>
// Reports filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const categoryFilter = document.getElementById('report-category-filter');
    const yearFilter = document.getElementById('report-year-filter');
    const searchInput = document.getElementById('report-search');
    const searchBtn = document.querySelector('.search-btn');
    const reportsContainer = document.getElementById('reports-container');
    const reportCards = document.querySelectorAll('.report-card');

    function filterReports() {
        const selectedCategory = categoryFilter.value;
        const selectedYear = yearFilter.value;
        const searchTerm = searchInput.value.toLowerCase();

        reportCards.forEach(card => {
            const categories = card.dataset.categories;
            const year = card.dataset.year;
            const title = card.querySelector('.report-title').textContent.toLowerCase();
            const excerpt = card.querySelector('.report-excerpt').textContent.toLowerCase();

            let showCard = true;

            // Category filter
            if (selectedCategory && !categories.includes(selectedCategory)) {
                showCard = false;
            }

            // Year filter
            if (selectedYear && year !== selectedYear) {
                showCard = false;
            }

            // Search filter
            if (searchTerm && !title.includes(searchTerm) && !excerpt.includes(searchTerm)) {
                showCard = false;
            }

            card.style.display = showCard ? 'block' : 'none';
        });

        // Show no results message if no cards are visible
        const visibleCards = Array.from(reportCards).filter(card => card.style.display !== 'none');
        const noReportsMessage = document.querySelector('.no-reports');
        
        if (visibleCards.length === 0 && reportCards.length > 0) {
            if (!noReportsMessage) {
                const noResultsDiv = document.createElement('div');
                noResultsDiv.className = 'no-reports';
                noResultsDiv.innerHTML = '<div class="no-content-message"><h3>No Reports Match Your Filters</h3><p>Try adjusting your search criteria or clearing the filters.</p></div>';
                reportsContainer.appendChild(noResultsDiv);
            }
        } else if (noReportsMessage && visibleCards.length > 0) {
            noReportsMessage.remove();
        }
    }

    // Event listeners
    categoryFilter.addEventListener('change', filterReports);
    yearFilter.addEventListener('change', filterReports);
    searchInput.addEventListener('input', filterReports);
    searchBtn.addEventListener('click', filterReports);
    
    // Enter key for search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            filterReports();
        }
    });
});
</script>

<?php get_footer(); ?>