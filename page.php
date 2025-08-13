<?php
/**
 * Page template for CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                
                <!-- Page Header -->
                <header class="page-header">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                    
                    <?php if (function_exists('yoast_breadcrumb')) : ?>
                        <div class="breadcrumbs">
                            <?php yoast_breadcrumb('<nav id="breadcrumbs">', '</nav>'); ?>
                        </div>
                    <?php else : ?>
                        <div class="breadcrumbs">
                            <nav>
                                <a href="<?php echo home_url(); ?>">Home</a>
                                <span class="separator"> / </span>
                                <span class="current"><?php the_title(); ?></span>
                            </nav>
                        </div>
                    <?php endif; ?>
                </header>

                <!-- Page Content -->
                <div class="page-content-wrapper">
                    
                    <div class="page-main-content">
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="page-featured-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="page-content">
                            <?php
                            the_content();
                            
                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'cccm-somalia'),
                                'after'  => '</div>',
                            ));
                            ?>
                        </div>
                        
                    </div>

                    <?php if (is_active_sidebar('sidebar-1')) : ?>
                        <aside class="page-sidebar">
                            <?php dynamic_sidebar('sidebar-1'); ?>
                        </aside>
                    <?php endif; ?>
                    
                </div>

                <!-- Page Footer -->
                <?php if (comments_open() || get_comments_number()) : ?>
                    <footer class="page-footer">
                        <?php comments_template(); ?>
                    </footer>
                <?php endif; ?>

            </article>
            
        <?php endwhile; ?>
        
    </div>
</main>

<?php get_footer(); ?>