<?php
/**
 * Search Results template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main search-results">
    <div class="container">
        
        <!-- Search Header -->
        <header class="search-header">
            <h1 class="search-title">
                <?php
                printf(
                    esc_html__('Search Results for: %s', 'cccm-somalia'),
                    '<span class="search-term">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
            
            <?php if (have_posts()) : ?>
                <p class="search-count">
                    <?php
                    global $wp_query;
                    printf(
                        esc_html(_n(
                            'Found %d result',
                            'Found %d results',
                            $wp_query->found_posts,
                            'cccm-somalia'
                        )),
                        $wp_query->found_posts
                    );
                    ?>
                </p>
            <?php endif; ?>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <span class="current">Search Results</span>
                </nav>
            </div>
        </header>

        <!-- Search Form -->
        <div class="search-form-container">
            <div class="search-form-wrapper card">
                <h3>Refine Your Search</h3>
                <?php get_search_form(); ?>
            </div>
        </div>

        <!-- Search Results -->
        <div class="search-results-container">
            
            <?php if (have_posts()) : ?>
                
                <!-- Results Filter -->
                <div class="results-filter">
                    <div class="filter-group">
                        <label for="content-type-filter">Filter by Content Type:</label>
                        <select id="content-type-filter" class="filter-select">
                            <option value="">All Content</option>
                            <option value="page">Pages</option>
                            <option value="post">Posts</option>
                            <option value="cccm_report">Reports</option>
                            <option value="cccm_dashboard">Dashboards</option>
                            <option value="cccm_update">Progress Updates</option>
                            <option value="cccm_resource">Resources</option>
                        </select>
                    </div>
                </div>
                
                <div class="search-results-list" id="search-results">
                    
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article class="search-result-item card" data-post-type="<?php echo get_post_type(); ?>">
                            
                            <div class="result-header">
                                <div class="result-meta">
                                    <span class="result-type">
                                        <?php
                                        $post_type = get_post_type();
                                        switch ($post_type) {
                                            case 'cccm_report':
                                                echo 'Report';
                                                break;
                                            case 'cccm_dashboard':
                                                echo 'Dashboard';
                                                break;
                                            case 'cccm_update':
                                                echo 'Progress Update';
                                                break;
                                            case 'cccm_resource':
                                                echo 'Resource';
                                                break;
                                            case 'page':
                                                echo 'Page';
                                                break;
                                            default:
                                                echo 'Post';
                                        }
                                        ?>
                                    </span>
                                    <span class="result-date"><?php echo get_the_date(); ?></span>
                                </div>
                                
                                <h2 class="result-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </div>
                            
                            <div class="result-content">
                                <div class="result-excerpt">
                                    <?php
                                    $excerpt = get_the_excerpt();
                                    $search_query = get_search_query();
                                    
                                    // Highlight search terms in excerpt
                                    if ($search_query) {
                                        $excerpt = preg_replace(
                                            '/(' . preg_quote($search_query, '/') . ')/i',
                                            '<mark>$1</mark>',
                                            $excerpt
                                        );
                                    }
                                    
                                    echo $excerpt;
                                    ?>
                                </div>
                                
                                <!-- Additional metadata based on post type -->
                                <?php if (get_post_type() === 'cccm_report') : ?>
                                    <div class="result-additional-info">
                                        <?php
                                        $categories = get_the_terms(get_the_ID(), 'report_category');
                                        if ($categories && !is_wp_error($categories)) :
                                        ?>
                                            <div class="result-categories">
                                                <?php foreach ($categories as $category) : ?>
                                                    <span class="result-category"><?php echo esc_html($category->name); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif (get_post_type() === 'cccm_dashboard') : ?>
                                    <div class="result-additional-info">
                                        <?php
                                        $dashboard_types = get_the_terms(get_the_ID(), 'dashboard_type');
                                        if ($dashboard_types && !is_wp_error($dashboard_types)) :
                                        ?>
                                            <div class="result-categories">
                                                <?php foreach ($dashboard_types as $type) : ?>
                                                    <span class="result-category dashboard-type"><?php echo esc_html($type->name); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif (get_post_type() === 'cccm_resource') : ?>
                                    <div class="result-additional-info">
                                        <?php
                                        $resource_categories = get_the_terms(get_the_ID(), 'resource_category');
                                        if ($resource_categories && !is_wp_error($resource_categories)) :
                                        ?>
                                            <div class="result-categories">
                                                <?php foreach ($resource_categories as $category) : ?>
                                                    <span class="result-category resource-type"><?php echo esc_html($category->name); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="result-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                    <?php
                                    switch (get_post_type()) {
                                        case 'cccm_report':
                                            echo 'View Report';
                                            break;
                                        case 'cccm_dashboard':
                                            echo 'Open Dashboard';
                                            break;
                                        case 'cccm_update':
                                            echo 'Read Update';
                                            break;
                                        case 'cccm_resource':
                                            echo 'Access Resource';
                                            break;
                                        default:
                                            echo 'Read More';
                                    }
                                    ?>
                                </a>
                                
                                <div class="result-url">
                                    <small><?php echo esc_url(get_permalink()); ?></small>
                                </div>
                            </div>
                            
                        </article>
                        
                    <?php endwhile; ?>
                    
                </div>
                
                <!-- Pagination -->
                <div class="search-pagination">
                    <?php
                    the_posts_pagination(array(
                        'prev_text' => __('← Previous Results', 'cccm-somalia'),
                        'next_text' => __('Next Results →', 'cccm-somalia'),
                        'before_page_number' => '<span class="meta-nav screen-reader-text">' . __('Page', 'cccm-somalia') . ' </span>',
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                
                <div class="no-search-results">
                    <div class="no-results-message card">
                        <div class="no-results-icon">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="8" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M21 21L16.65 16.65" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                <path d="M8 11H14" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                            </svg>
                        </div>
                        <h3>No Results Found</h3>
                        <p>Sorry, we couldn't find any content matching "<strong><?php echo get_search_query(); ?></strong>".</p>
                        
                        <div class="search-suggestions">
                            <h4>Try these suggestions:</h4>
                            <ul>
                                <li>Check your spelling and try again</li>
                                <li>Use different or more general keywords</li>
                                <li>Browse our content categories below</li>
                            </ul>
                        </div>
                        
                        <div class="alternative-search">
                            <h4>Search Again</h4>
                            <?php get_search_form(); ?>
                        </div>
                    </div>
                </div>
                
            <?php endif; ?>
            
        </div>

        <!-- Browse Categories -->
        <div class="browse-categories-section section">
            <h3>Browse by Category</h3>
            <div class="category-links">
                <a href="<?php echo home_url('/reports'); ?>" class="category-link card">
                    <div class="category-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h4>Reports</h4>
                    <p>Monthly, quarterly, and annual reports</p>
                </a>
                
                <a href="<?php echo home_url('/dashboards'); ?>" class="category-link card">
                    <div class="category-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M3 3V21H21V3H3ZM9 17H7V10H9V17ZM13 17H11V7H13V17ZM17 17H15V13H17V17Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h4>Dashboards</h4>
                    <p>Interactive data visualizations</p>
                </a>
                
                <a href="<?php echo home_url('/updates'); ?>" class="category-link card">
                    <div class="category-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h4>Progress Updates</h4>
                    <p>Latest cluster activities and news</p>
                </a>
                
                <a href="<?php echo home_url('/resources'); ?>" class="category-link card">
                    <div class="category-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                            <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3Z" fill="var(--cccm-blue-accent)"/>
                        </svg>
                    </div>
                    <h4>Resources</h4>
                    <p>Training materials and guidelines</p>
                </a>
            </div>
        </div>

    </div>
</main>

<script>
// Search results filtering
document.addEventListener('DOMContentLoaded', function() {
    const contentTypeFilter = document.getElementById('content-type-filter');
    const searchResults = document.querySelectorAll('.search-result-item');

    if (contentTypeFilter) {
        contentTypeFilter.addEventListener('change', function() {
            const selectedType = this.value;
            
            searchResults.forEach(result => {
                const postType = result.dataset.postType;
                
                if (selectedType === '' || postType === selectedType) {
                    result.style.display = 'block';
                } else {
                    result.style.display = 'none';
                }
            });
            
            // Update results count
            const visibleResults = Array.from(searchResults).filter(result => result.style.display !== 'none');
            const countElement = document.querySelector('.search-count');
            if (countElement) {
                countElement.textContent = `Showing ${visibleResults.length} result${visibleResults.length !== 1 ? 's' : ''}`;
            }
        });
    }
});
</script>

<?php get_footer(); ?>