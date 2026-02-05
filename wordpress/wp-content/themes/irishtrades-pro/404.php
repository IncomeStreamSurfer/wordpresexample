<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="page-hero">
    <div class="wrap">
        <h1>Page Not Found</h1>
        <p>The page you requested has moved or no longer exists.</p>
        <div class="hero-cta-row">
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Back to Homepage</a>
            <a class="btn btn-secondary" href="<?php echo esc_url(irishtrades_get_page_link('contact')); ?>">Contact Support</a>
        </div>
    </div>
</section>
<?php
get_footer();
