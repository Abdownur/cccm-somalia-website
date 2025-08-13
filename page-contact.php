<?php
/**
 * Contact Page Template - CCCM Cluster Somalia
 * Domain: https://som-imcccmcluster.com/
 */

get_header(); ?>

<main id="main" class="site-main contact-page">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <!-- Breadcrumbs -->
            <div class="breadcrumbs">
                <nav>
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="separator"> / </span>
                    <span class="current"><?php the_title(); ?></span>
                </nav>
            </div>
            
            <!-- Page Header -->
            <header class="page-header">
                <h1 class="page-title"><?php the_title(); ?></h1>
                <?php if (get_the_excerpt()) : ?>
                    <div class="page-description">
                        <?php the_excerpt(); ?>
                    </div>
                <?php endif; ?>
            </header>
            
            <div class="contact-content">
                
                <!-- Contact Form Section -->
                <div class="contact-form-section section">
                    <div class="form-wrapper">
                        <h2>Send us a Message</h2>
                        <p>Have questions about CCCM activities in Somalia? Need access to specific reports or data? We're here to help.</p>
                        
                        <form id="contact-form" class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                            <?php wp_nonce_field('cccm_contact_form', 'contact_nonce'); ?>
                            <input type="hidden" name="action" value="cccm_contact_form">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contact-name">Full Name *</label>
                                    <input type="text" id="contact-name" name="contact_name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact-email">Email Address *</label>
                                    <input type="email" id="contact-email" name="contact_email" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contact-organization">Organization</label>
                                    <input type="text" id="contact-organization" name="contact_organization">
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact-subject">Subject *</label>
                                    <select id="contact-subject" name="contact_subject" required>
                                        <option value="">Select a subject</option>
                                        <option value="general">General Inquiry</option>
                                        <option value="reports">Report Request</option>
                                        <option value="data">Data Access</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="technical">Technical Support</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact-message">Message *</label>
                                <textarea id="contact-message" name="contact_message" rows="6" required placeholder="Please provide details about your inquiry..."></textarea>
                            </div>
                            
                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="contact_newsletter" value="1">
                                    <span class="checkmark"></span>
                                    Subscribe to our newsletter for updates
                                </label>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M22 2L11 13" stroke="currentColor" stroke-width="2"/>
                                        <path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Send Message
                                </button>
                            </div>
                        </form>
                        
                        <div id="form-messages" class="form-messages"></div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="contact-info-section section">
                    <div class="info-grid">
                        
                        <div class="info-card card">
                            <div class="info-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                    <path d="M21 10C21 17 12 23 12 23C12 23 3 17 3 10C3 7.61305 3.94821 5.32387 5.63604 3.63604C7.32387 1.94821 9.61305 1 12 1C14.3869 1 16.6761 1.94821 18.3639 3.63604C20.0518 5.32387 21 7.61305 21 10Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                    <circle cx="12" cy="10" r="3" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Office Location</h3>
                            <p>CCCM Cluster Somalia<br>
                            Mogadishu, Somalia<br>
                            <em>Specific address available upon request</em></p>
                        </div>
                        
                        <div class="info-card card">
                            <div class="info-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                    <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7293C21.7209 20.9845 21.5573 21.2136 21.3521 21.4019C21.1468 21.5901 20.9046 21.7335 20.6407 21.8227C20.3769 21.9119 20.0974 21.9451 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77382 17.3147 6.72533 15.2662 5.18999 12.85C3.49997 10.2412 2.44824 7.27099 2.11999 4.18C2.095 3.90347 2.12787 3.62476 2.21649 3.36162C2.30512 3.09849 2.44756 2.85669 2.63476 2.65162C2.82196 2.44655 3.0498 2.28271 3.30379 2.17052C3.55777 2.05833 3.83233 2.00026 4.10999 2H7.10999C7.59531 1.99522 8.06579 2.16708 8.43376 2.48353C8.80173 2.79999 9.04207 3.23945 9.10999 3.72C9.23662 4.68007 9.47144 5.62273 9.80999 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.65088C9.81415 8.02485 9.62886 8.36811 9.35999 8.64L8.08999 9.91C9.51355 12.4135 11.5865 14.4864 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5775C21.8437 15.9518 22.0122 16.4296 22 16.92Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Phone</h3>
                            <p>+252 XX XXX XXXX<br>
                            <em>Available during business hours</em><br>
                            Sunday - Thursday: 8:00 AM - 5:00 PM</p>
                        </div>
                        
                        <div class="info-card card">
                            <div class="info-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                    <path d="M22 6L12 13L2 6" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Email</h3>
                            <p><a href="mailto:info@som-imcccmcluster.com">info@som-imcccmcluster.com</a><br>
                            <em>We respond within 24-48 hours</em></p>
                        </div>
                        
                        <div class="info-card card">
                            <div class="info-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                    <path d="M12 6V12L16 14" stroke="var(--cccm-blue-accent)" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3>Business Hours</h3>
                            <p>Sunday - Thursday<br>
                            8:00 AM - 5:00 PM (EAT)<br>
                            <em>Closed on Fridays and Saturdays</em></p>
                        </div>
                        
                    </div>
                </div>
                
                <!-- Page Content -->
                <?php if (get_the_content()) : ?>
                    <div class="page-content-section section">
                        <div class="content-wrapper">
                            <?php the_content(); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
            
        <?php endwhile; ?>
        
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');
    const formMessages = document.getElementById('form-messages');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="spinner-small"></div> Sending...';
            formMessages.innerHTML = '';
            
            // Submit form via AJAX
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    formMessages.innerHTML = '<div class="message success">' + data.data.message + '</div>';
                    contactForm.reset();
                } else {
                    formMessages.innerHTML = '<div class="message error">' + (data.data.message || 'An error occurred. Please try again.') + '</div>';
                }
            })
            .catch(error => {
                formMessages.innerHTML = '<div class="message error">Network error. Please check your connection and try again.</div>';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                formMessages.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    }
});
</script>

<?php get_footer(); ?>