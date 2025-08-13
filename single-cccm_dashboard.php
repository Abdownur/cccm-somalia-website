<?php
/**
 * Single Dashboard template - CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main single-dashboard">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <a href="<?php echo home_url('/dashboards'); ?>">Dashboards</a>
                    <span class="separator"> / </span>
                    <span class="current"><?php the_title(); ?></span>
                </nav>
            </div>
            
            <!-- Dashboard Header -->
            <header class="dashboard-header">
                <div class="dashboard-meta">
                    <?php
                    $dashboard_type = get_post_meta(get_the_ID(), '_cccm_dashboard_type', true);
                    $last_updated = get_the_modified_date();
                    ?>
                    
                    <?php if ($dashboard_type) : ?>
                        <span class="dashboard-type type-<?php echo esc_attr($dashboard_type); ?>">
                            <?php echo esc_html(ucfirst($dashboard_type)); ?>
                        </span>
                    <?php endif; ?>
                    
                    <span class="dashboard-updated">Last Updated: <?php echo esc_html($last_updated); ?></span>
                </div>
                
                <h1 class="dashboard-title"><?php the_title(); ?></h1>
                
                <?php if (get_the_excerpt()) : ?>
                    <div class="dashboard-description">
                        <?php the_excerpt(); ?>
                    </div>
                <?php endif; ?>
            </header>
            
            <!-- Dashboard Controls -->
            <div class="dashboard-controls">
                <div class="control-group">
                    <button id="fullscreen-btn" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M8 3H5C3.89543 3 3 3.89543 3 5V8" stroke="currentColor" stroke-width="2"/>
                            <path d="M21 8V5C21 3.89543 20.1046 3 19 3H16" stroke="currentColor" stroke-width="2"/>
                            <path d="M16 21H19C20.1046 21 21 20.1046 21 19V16" stroke="currentColor" stroke-width="2"/>
                            <path d="M3 16V19C3 20.1046 3.89543 21 5 21H8" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Fullscreen
                    </button>
                    
                    <button id="refresh-btn" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M1 4V10H7" stroke="currentColor" stroke-width="2"/>
                            <path d="M23 20V14H17" stroke="currentColor" stroke-width="2"/>
                            <path d="M20.49 9C19.9828 7.56678 19.1209 6.28392 17.9845 5.27493C16.8482 4.26595 15.4745 3.56905 13.9917 3.24575C12.5089 2.92246 10.9652 2.98546 9.51691 3.42597C8.06861 3.86648 6.76071 4.66949 5.64 5.76L1 10" stroke="currentColor" stroke-width="2"/>
                            <path d="M3.51 15C4.01722 16.4332 4.87906 17.7161 6.01547 18.7251C7.15189 19.7341 8.52547 20.431 10.0083 20.7542C11.4911 21.0775 13.0348 21.0145 14.4831 20.574C15.9314 20.1335 17.2393 19.3305 18.36 18.24L23 14" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Refresh
                    </button>
                    
                    <?php
                    $dashboard_url = get_post_meta(get_the_ID(), '_cccm_dashboard_url', true);
                    if ($dashboard_url) :
                    ?>
                        <a href="<?php echo esc_url($dashboard_url); ?>" target="_blank" rel="noopener" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M18 13V19C18 20.1 17.1 21 16 21H5C3.9 21 3 20.1 3 19V8C3 6.9 3.9 6 5 6H11" stroke="currentColor" stroke-width="2"/>
                                <path d="M15 3H21V9" stroke="currentColor" stroke-width="2"/>
                                <path d="M10 14L21 3" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Open in New Tab
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="responsive-controls">
                    <label for="dashboard-size">View Size:</label>
                    <select id="dashboard-size" class="size-select">
                        <option value="desktop">Desktop (100%)</option>
                        <option value="tablet">Tablet (768px)</option>
                        <option value="mobile">Mobile (375px)</option>
                    </select>
                </div>
            </div>
            
            <!-- Dashboard Container -->
            <div class="dashboard-container" id="dashboard-container">
                <?php if ($dashboard_url) : ?>
                    
                    <div class="iframe-wrapper" id="iframe-wrapper">
                        <div class="loading-overlay" id="loading-overlay">
                            <div class="spinner"></div>
                            <p>Loading dashboard...</p>
                        </div>
                        
                        <?php
                        $iframe_height = get_post_meta(get_the_ID(), '_cccm_iframe_height', true);
                        $iframe_height = $iframe_height ? intval($iframe_height) : 600;
                        ?>
                        
                        <iframe 
                            id="dashboard-iframe"
                            src="<?php echo esc_url($dashboard_url); ?>"
                            width="100%"
                            height="<?php echo esc_attr($iframe_height); ?>"
                            frameborder="0"
                            allowfullscreen
                            sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-presentation"
                            loading="lazy"
                            title="<?php echo esc_attr(get_the_title()); ?> Dashboard">
                        </iframe>
                        
                        <div class="iframe-error" id="iframe-error" style="display: none;">
                            <div class="error-content">
                                <h3>Dashboard Loading Error</h3>
                                <p>Unable to load the dashboard. This may be due to:</p>
                                <ul>
                                    <li>Network connectivity issues</li>
                                    <li>Dashboard server maintenance</li>
                                    <li>Browser security restrictions</li>
                                </ul>
                                <button onclick="reloadDashboard()" class="btn btn-primary">Try Again</button>
                                <a href="<?php echo esc_url($dashboard_url); ?>" target="_blank" class="btn btn-secondary">Open Direct Link</a>
                            </div>
                        </div>
                    </div>
                    
                <?php else : ?>
                    
                    <div class="no-dashboard-url">
                        <div class="error-content">
                            <h3>Dashboard URL Not Available</h3>
                            <p>The dashboard URL has not been configured for this item. Please contact the administrator.</p>
                            <a href="<?php echo home_url('/dashboards'); ?>" class="btn btn-primary">Back to Dashboards</a>
                        </div>
                    </div>
                    
                <?php endif; ?>
            </div>
            
            <!-- Dashboard Content -->
            <?php if (get_the_content()) : ?>
                <div class="dashboard-content-section section">
                    <div class="content-wrapper">
                        <h2>About This Dashboard</h2>
                        <div class="dashboard-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Dashboard Information -->
            <div class="dashboard-info-section section">
                <div class="info-grid">
                    
                    <div class="info-item">
                        <h4>Dashboard Type</h4>
                        <p><?php echo $dashboard_type ? esc_html(ucfirst($dashboard_type)) : 'Not specified'; ?></p>
                    </div>
                    
                    <div class="info-item">
                        <h4>Last Updated</h4>
                        <p><?php echo get_the_modified_date('F j, Y \a\t g:i A'); ?></p>
                    </div>
                    
                    <div class="info-item">
                        <h4>Published</h4>
                        <p><?php echo get_the_date('F j, Y'); ?></p>
                    </div>
                    
                    <?php if ($dashboard_url) : ?>
                        <div class="info-item">
                            <h4>Direct Access</h4>
                            <p><a href="<?php echo esc_url($dashboard_url); ?>" target="_blank" rel="noopener">Open in new window</a></p>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
        <?php endwhile; ?>
        
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const iframe = document.getElementById('dashboard-iframe');
    const loadingOverlay = document.getElementById('loading-overlay');
    const iframeError = document.getElementById('iframe-error');
    const fullscreenBtn = document.getElementById('fullscreen-btn');
    const refreshBtn = document.getElementById('refresh-btn');
    const sizeSelect = document.getElementById('dashboard-size');
    const dashboardContainer = document.getElementById('dashboard-container');
    
    // Handle iframe loading
    if (iframe) {
        iframe.addEventListener('load', function() {
            loadingOverlay.style.display = 'none';
        });
        
        iframe.addEventListener('error', function() {
            loadingOverlay.style.display = 'none';
            iframeError.style.display = 'block';
        });
        
        // Timeout for loading
        setTimeout(function() {
            if (loadingOverlay.style.display !== 'none') {
                loadingOverlay.style.display = 'none';
                // Don't show error immediately, user might have slow connection
            }
        }, 15000); // 15 seconds timeout
    }
    
    // Fullscreen functionality
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', function() {
            if (dashboardContainer.requestFullscreen) {
                dashboardContainer.requestFullscreen();
            } else if (dashboardContainer.webkitRequestFullscreen) {
                dashboardContainer.webkitRequestFullscreen();
            } else if (dashboardContainer.msRequestFullscreen) {
                dashboardContainer.msRequestFullscreen();
            }
        });
    }
    
    // Refresh functionality
    if (refreshBtn && iframe) {
        refreshBtn.addEventListener('click', function() {
            loadingOverlay.style.display = 'flex';
            iframeError.style.display = 'none';
            iframe.src = iframe.src;
        });
    }
    
    // Responsive size controls
    if (sizeSelect) {
        sizeSelect.addEventListener('change', function() {
            const size = this.value;
            const wrapper = document.getElementById('iframe-wrapper');
            
            wrapper.classList.remove('size-desktop', 'size-tablet', 'size-mobile');
            wrapper.classList.add('size-' + size);
        });
    }
    
    // Handle fullscreen changes
    document.addEventListener('fullscreenchange', function() {
        if (document.fullscreenElement) {
            fullscreenBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 3H5C3.89543 3 3 3.89543 3 5V8" stroke="currentColor" stroke-width="2"/><path d="M21 8V5C21 3.89543 20.1046 3 19 3H16" stroke="currentColor" stroke-width="2"/><path d="M16 21H19C20.1046 21 21 20.1046 21 19V16" stroke="currentColor" stroke-width="2"/><path d="M3 16V19C3 20.1046 3.89543 21 5 21H8" stroke="currentColor" stroke-width="2"/></svg> Exit Fullscreen';
        } else {
            fullscreenBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M8 3H5C3.89543 3 3 3.89543 3 5V8" stroke="currentColor" stroke-width="2"/><path d="M21 8V5C21 3.89543 20.1046 3 19 3H16" stroke="currentColor" stroke-width="2"/><path d="M16 21H19C20.1046 21 21 20.1046 21 19V16" stroke="currentColor" stroke-width="2"/><path d="M3 16V19C3 20.1046 3.89543 21 5 21H8" stroke="currentColor" stroke-width="2"/></svg> Fullscreen';
        }
    });
});

// Global function for error retry
function reloadDashboard() {
    const iframe = document.getElementById('dashboard-iframe');
    const loadingOverlay = document.getElementById('loading-overlay');
    const iframeError = document.getElementById('iframe-error');
    
    if (iframe) {
        loadingOverlay.style.display = 'flex';
        iframeError.style.display = 'none';
        iframe.src = iframe.src;
    }
}
</script>

<?php get_footer(); ?>