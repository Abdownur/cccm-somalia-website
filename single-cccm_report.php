<?php
/**
 * Single Report template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main single-report">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('report-single'); ?>>
                
                <!-- Report Header -->
                <header class="report-header">
                    
                    <!-- Breadcrumbs -->
                    <div class="breadcrumbs">
                        <nav>
                            <a href="<?php echo home_url(); ?>">Home</a>
                            <span class="separator"> / </span>
                            <a href="<?php echo home_url('/reports'); ?>">Reports</a>
                            <span class="separator"> / </span>
                            <span class="current"><?php the_title(); ?></span>
                        </nav>
                    </div>
                    
                    <div class="report-meta">
                        <span class="report-date">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3Z" stroke="currentColor" stroke-width="2"/>
                                <path d="M16 1V5" stroke="currentColor" stroke-width="2"/>
                                <path d="M8 1V5" stroke="currentColor" stroke-width="2"/>
                                <path d="M3 9H21" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Published: <?php echo get_the_date(); ?>
                        </span>
                        
                        <?php
                        $categories = get_the_terms(get_the_ID(), 'report_category');
                        if ($categories && !is_wp_error($categories)) :
                        ?>
                            <div class="report-categories">
                                <?php foreach ($categories as $category) : ?>
                                    <span class="report-category category-<?php echo esc_attr($category->slug); ?>">
                                        <?php echo esc_html($category->name); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="report-title"><?php the_title(); ?></h1>
                    
                </header>

                <!-- Report Content -->
                <div class="report-content-wrapper">
                    
                    <div class="report-main-content">
                        
                        <!-- Report Summary -->
                        <?php if (has_excerpt()) : ?>
                            <div class="report-summary card">
                                <h3>Executive Summary</h3>
                                <div class="summary-content">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Report Content -->
                        <div class="report-content">
                            <?php the_content(); ?>
                        </div>
                        
                        <!-- Report Attachments -->
                        <?php
                        $file_url = get_post_meta(get_the_ID(), 'report_file_url', true);
                        $file_size = get_post_meta(get_the_ID(), 'report_file_size', true);
                        $file_type = get_post_meta(get_the_ID(), 'report_file_type', true);
                        $additional_files = get_post_meta(get_the_ID(), 'additional_files', true);
                        
                        if ($file_url || $additional_files) :
                        ?>
                            <div class="report-downloads card">
                                <h3>Download Report</h3>
                                
                                <?php if ($file_url) : ?>
                                    <div class="primary-download">
                                        <div class="download-info">
                                            <div class="file-icon">
                                                <?php if ($file_type === 'pdf') : ?>
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" fill="#E74C3C"/>
                                                        <path d="M14 2V8H20" stroke="white" stroke-width="2"/>
                                                    </svg>
                                                <?php elseif (in_array($file_type, ['xlsx', 'xls'])) : ?>
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" fill="#27AE60"/>
                                                        <path d="M14 2V8H20" stroke="white" stroke-width="2"/>
                                                    </svg>
                                                <?php else : ?>
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2Z" fill="#3C84BC"/>
                                                        <path d="M14 2V8H20" stroke="white" stroke-width="2"/>
                                                    </svg>
                                                <?php endif; ?>
                                            </div>
                                            <div class="file-details">
                                                <h4><?php the_title(); ?></h4>
                                                <div class="file-meta">
                                                    <?php if ($file_type) : ?>
                                                        <span class="file-type"><?php echo strtoupper(esc_html($file_type)); ?> File</span>
                                                    <?php endif; ?>
                                                    <?php if ($file_size) : ?>
                                                        <span class="file-size"><?php echo esc_html($file_size); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="<?php echo esc_url($file_url); ?>" class="btn btn-primary download-btn" target="_blank">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M21 15V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V15" stroke="currentColor" stroke-width="2"/>
                                                <path d="M7 10L12 15L17 10" stroke="currentColor" stroke-width="2"/>
                                                <path d="M12 15V3" stroke="currentColor" stroke-width="2"/>
                                            </svg>
                                            Download Report
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($additional_files && is_array($additional_files)) : ?>
                                    <div class="additional-downloads">
                                        <h4>Additional Files</h4>
                                        <?php foreach ($additional_files as $file) : ?>
                                            <div class="additional-file">
                                                <span class="file-name"><?php echo esc_html($file['name']); ?></span>
                                                <a href="<?php echo esc_url($file['url']); ?>" class="btn btn-secondary btn-small" target="_blank">Download</a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>

                    <!-- Report Sidebar -->
                    <aside class="report-sidebar">
                        
                        <!-- Report Information -->
                        <div class="sidebar-widget card">
                            <h4>Report Information</h4>
                            <div class="report-info">
                                <div class="info-item">
                                    <strong>Publication Date:</strong>
                                    <span><?php echo get_the_date('F j, Y'); ?></span>
                                </div>
                                
                                <?php if ($categories && !is_wp_error($categories)) : ?>
                                    <div class="info-item">
                                        <strong>Category:</strong>
                                        <span>
                                            <?php 
                                            $category_names = array();
                                            foreach ($categories as $category) {
                                                $category_names[] = $category->name;
                                            }
                                            echo implode(', ', $category_names);
                                            ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="info-item">
                                    <strong>Last Updated:</strong>
                                    <span><?php echo get_the_modified_date('F j, Y'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Share Report -->
                        <div class="sidebar-widget card">
                            <h4>Share This Report</h4>
                            <div class="share-buttons">
                                <a href="mailto:?subject=<?php echo urlencode(get_the_title()); ?>&body=<?php echo urlencode(get_permalink()); ?>" class="share-btn email-share">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2"/>
                                        <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Email
                                </a>
                                <button class="share-btn copy-link" onclick="copyToClipboard('<?php echo get_permalink(); ?>')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M10 13C10.4295 13.5741 10.9774 14.0491 11.6066 14.3929C12.2357 14.7367 12.9315 14.9411 13.6467 14.9923C14.3618 15.0435 15.0796 14.9403 15.7513 14.6897C16.4231 14.4392 17.0331 14.047 17.54 13.54L20.54 10.54C21.4508 9.59695 21.9548 8.33394 21.9434 7.02296C21.932 5.71198 21.4061 4.45791 20.4791 3.53087C19.5521 2.60383 18.298 2.07799 16.987 2.0666C15.676 2.0552 14.413 2.55918 13.47 3.47L11.75 5.18" stroke="currentColor" stroke-width="2"/>
                                        <path d="M14 11C13.5705 10.4259 13.0226 9.95085 12.3934 9.60706C11.7643 9.26327 11.0685 9.05885 10.3533 9.00763C9.63819 8.95641 8.92037 9.05963 8.24864 9.31018C7.5769 9.56073 6.9669 9.95295 6.46 10.46L3.46 13.46C2.54918 14.403 2.04520 15.6661 2.05660 16.977C2.06801 18.288 2.59385 19.5421 3.52089 20.4691C4.44793 21.3962 5.70200 21.922 7.01298 21.9334C8.32396 21.9448 9.58697 21.4408 10.53 20.53L12.24 18.82" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Copy Link
                                </button>
                            </div>
                        </div>

                        <!-- Related Reports -->
                        <?php
                        $related_reports = new WP_Query(array(
                            'post_type' => 'cccm_report',
                            'posts_per_page' => 3,
                            'post__not_in' => array(get_the_ID()),
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'report_category',
                                    'field' => 'term_id',
                                    'terms' => wp_get_post_terms(get_the_ID(), 'report_category', array('fields' => 'ids')),
                                ),
                            ),
                        ));
                        
                        if ($related_reports->have_posts()) :
                        ?>
                            <div class="sidebar-widget card">
                                <h4>Related Reports</h4>
                                <div class="related-reports">
                                    <?php while ($related_reports->have_posts()) : $related_reports->the_post(); ?>
                                        <div class="related-report">
                                            <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                            <span class="related-date"><?php echo get_the_date(); ?></span>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>

                    </aside>
                    
                </div>

                <!-- Report Navigation -->
                <nav class="report-navigation">
                    <div class="nav-links">
                        <?php
                        $prev_post = get_previous_post(true, '', 'report_category');
                        $next_post = get_next_post(true, '', 'report_category');
                        ?>
                        
                        <?php if ($prev_post) : ?>
                            <div class="nav-previous">
                                <a href="<?php echo get_permalink($prev_post->ID); ?>" class="nav-link">
                                    <span class="nav-direction">← Previous Report</span>
                                    <span class="nav-title"><?php echo get_the_title($prev_post->ID); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($next_post) : ?>
                            <div class="nav-next">
                                <a href="<?php echo get_permalink($next_post->ID); ?>" class="nav-link">
                                    <span class="nav-direction">Next Report →</span>
                                    <span class="nav-title"><?php echo get_the_title($next_post->ID); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="back-to-archive">
                        <a href="<?php echo home_url('/reports'); ?>" class="btn btn-secondary">
                            ← Back to All Reports
                        </a>
                    </div>
                </nav>

            </article>
            
        <?php endwhile; ?>
        
    </div>
</main>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const button = event.target.closest('.copy-link');
        const originalText = button.innerHTML;
        button.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2"/></svg> Copied!';
        button.style.background = 'var(--cccm-green)';
        
        setTimeout(function() {
            button.innerHTML = originalText;
            button.style.background = '';
        }, 2000);
    });
}
</script>

<?php get_footer(); ?>