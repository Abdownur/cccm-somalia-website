<?php
/**
 * Archive template for Dashboards - CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main dashboards-archive">
    <div class="container">
        
        <!-- Archive Header -->
        <header class="archive-header">
            <h1 class="archive-title">Live Dashboards</h1>
            <p class="archive-description">Access interactive dashboards featuring real-time humanitarian data from Power BI, R Shiny, and ArcGIS platforms.</p>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <span class="current">Dashboards</span>
                </nav>
            </div>
        </header>

        <!-- Dashboard Type Filter -->
        <div class="archive-filters">
            <div class="filter-group">
                <label for="dashboard-type-filter">Filter by Platform:</label>
                <select id="dashboard-type-filter" class="filter-select">
                    <option value="">All Platforms</option>
                    <?php
                    $dashboard_types = get_terms(array(
                        'taxonomy' => 'dashboard_type',
                        'hide_empty' => false,
                    ));
                    foreach ($dashboard_types as $type) :
                    ?>
                        <option value="<?php echo esc_attr($type->slug); ?>" <?php selected(get_query_var('dashboard_type'), $type->slug); ?>>
                            <?php echo esc_html($type->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <div class="search-filter">
                    <input type="search" id="dashboard-search" placeholder="Search dashboards..." class="search-input">
                    <button type="button" class="search-btn">Search</button>
                </div>
            </div>
        </div>

        <!-- Dashboards Grid -->
        <div class="dashboards-grid" id="dashboards-container">
            
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article class="dashboard-card card" data-types="<?php echo esc_attr(implode(' ', wp_get_object_terms(get_the_ID(), 'dashboard_type', array('fields' => 'slugs')))); ?>">
                        
                        <div class="dashboard-header">
                            <div class="dashboard-meta">
                                <?php
                                $dashboard_types = get_the_terms(get_the_ID(), 'dashboard_type');
                                if ($dashboard_types && !is_wp_error($dashboard_types)) :
                                    foreach ($dashboard_types as $type) :
                                ?>
                                    <span class="dashboard-type type-<?php echo esc_attr($type->slug); ?>">
                                        <?php echo esc_html($type->name); ?>
                                    </span>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                                <span class="dashboard-updated">Updated: <?php echo get_the_modified_date(); ?></span>
                            </div>
                            
                            <h2 class="dashboard-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                        </div>
                        
                        <!-- Dashboard Preview -->
                        <div class="dashboard-preview">
                            <?php
                            $iframe_url = get_post_meta(get_the_ID(), 'dashboard_iframe_url', true);
                            $preview_image = get_the_post_thumbnail_url(get_the_ID(), 'dashboard-thumbnail');
                            
                            if ($preview_image) :
                            ?>
                                <div class="dashboard-thumbnail">
                                    <img src="<?php echo esc_url($preview_image); ?>" alt="<?php the_title(); ?> Preview">
                                    <div class="preview-overlay">
                                        <a href="<?php the_permalink(); ?>" class="preview-btn">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z" stroke="currentColor" stroke-width="2"/>
                                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                                            </svg>
                                            View Dashboard
                                        </a>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="dashboard-placeholder">
                                    <div class="placeholder-icon">
                                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 3V21H21V3H3ZM9 17H7V10H9V17ZM13 17H11V7H13V17ZM17 17H15V13H17V17Z" fill="var(--cccm-blue-accent)"/>
                                        </svg>
                                    </div>
                                    <p>Interactive Dashboard</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="dashboard-content">
                            <div class="dashboard-description">
                                <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                            </div>
                            
                            <div class="dashboard-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M18 13V19C18 20.1 17.1 21 16 21H5C3.9 21 3 20.1 3 19V8C3 6.9 3.9 6 5 6H11" stroke="currentColor" stroke-width="2"/>
                                        <path d="M15 3H21V9" stroke="currentColor" stroke-width="2"/>
                                        <path d="M10 14L21 3" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Open Dashboard
                                </a>
                                
                                <?php if ($iframe_url) : ?>
                                    <a href="<?php echo esc_url($iframe_url); ?>" class="btn btn-secondary" target="_blank" rel="noopener">
                                        Direct Link
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            <?php else : ?>
                
                <div class="no-dashboards">
                    <div class="no-content-message">
                        <h3>No Dashboards Available</h3>
                        <p>There are currently no dashboards available. Please check back later or contact us for more information.</p>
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
                    'prev_text' => __('← Previous Dashboards', 'cccm-somalia'),
                    'next_text' => __('Next Dashboards →', 'cccm-somalia'),
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . __('Page', 'cccm-somalia') . ' </span>',
                ));
                ?>
            </div>
        <?php endif; ?>

        <!-- Dashboard Information -->
        <div class="dashboard-info-section section">
            <div class="info-cards">
                
                <div class="info-card card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            <path d="M2 17L12 22L22 17" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            <path d="M2 12L12 17L22 12" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3>Power BI Dashboards</h3>
                    <p>Interactive business intelligence dashboards with real-time data visualization and analytics capabilities.</p>
                </div>
                
                <div class="info-card card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M21 16V8C20.9996 7.64927 20.9071 7.30481 20.7315 7.00116C20.556 6.69751 20.3037 6.44536 20 6.27L13 2.27C12.696 2.09446 12.3511 2.00205 12 2.00205C11.6489 2.00205 11.304 2.09446 11 2.27L4 6.27C3.69626 6.44536 3.44398 6.69751 3.26846 7.00116C3.09294 7.30481 3.00036 7.64927 3 8V16C3.00036 16.3507 3.09294 16.6952 3.26846 16.9988C3.44398 17.3025 3.69626 17.5546 4 17.73L11 21.73C11.304 21.9055 11.6489 21.9979 12 21.9979C12.3511 21.9979 12.696 21.9055 13 21.73L20 17.73C20.3037 17.5546 20.556 17.3025 20.7315 16.9988C20.9071 16.6952 20.9996 16.3507 21 16Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3>R Shiny Applications</h3>
                    <p>Statistical analysis and data visualization applications built with R programming language for advanced analytics.</p>
                </div>
                
                <div class="info-card card">
                    <div class="info-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            <path d="M2 12H22" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            <path d="M12 2C14.5013 4.73835 15.9228 8.29203 16 12C15.9228 15.708 14.5013 19.2616 12 22C9.49872 19.2616 8.07725 15.708 8 12C8.07725 8.29203 9.49872 4.73835 12 2Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                        </svg>
                    </div>
                    <h3>ArcGIS Dashboards</h3>
                    <p>Geographic information system dashboards with mapping capabilities and spatial data analysis tools.</p>
                </div>
                
            </div>
        </div>

    </div>
</main>

<script>
// Dashboard filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const typeFilter = document.getElementById('dashboard-type-filter');
    const searchInput = document.getElementById('dashboard-search');
    const searchBtn = document.querySelector('.search-btn');
    const dashboardsContainer = document.getElementById('dashboards-container');
    const dashboardCards = document.querySelectorAll('.dashboard-card');

    function filterDashboards() {
        const selectedType = typeFilter.value;
        const searchTerm = searchInput.value.toLowerCase();

        dashboardCards.forEach(card => {
            const types = card.dataset.types;
            const title = card.querySelector('.dashboard-title').textContent.toLowerCase();
            const description = card.querySelector('.dashboard-description').textContent.toLowerCase();

            let showCard = true;

            // Type filter
            if (selectedType && !types.includes(selectedType)) {
                showCard = false;
            }

            // Search filter
            if (searchTerm && !title.includes(searchTerm) && !description.includes(searchTerm)) {
                showCard = false;
            }

            card.style.display = showCard ? 'block' : 'none';
        });

        // Show no results message if no cards are visible
        const visibleCards = Array.from(dashboardCards).filter(card => card.style.display !== 'none');
        const noDashboardsMessage = document.querySelector('.no-dashboards');
        
        if (visibleCards.length === 0 && dashboardCards.length > 0) {
            if (!noDashboardsMessage) {
                const noResultsDiv = document.createElement('div');
                noResultsDiv.className = 'no-dashboards';
                noResultsDiv.innerHTML = '<div class="no-content-message"><h3>No Dashboards Match Your Filters</h3><p>Try adjusting your search criteria or clearing the filters.</p></div>';
                dashboardsContainer.appendChild(noResultsDiv);
            }
        } else if (noDashboardsMessage && visibleCards.length > 0) {
            noDashboardsMessage.remove();
        }
    }

    // Event listeners
    typeFilter.addEventListener('change', filterDashboards);
    searchInput.addEventListener('input', filterDashboards);
    searchBtn.addEventListener('click', filterDashboards);
    
    // Enter key for search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            filterDashboards();
        }
    });
});
</script>

<?php get_footer(); ?>