<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="page-hero">
    <div class="wrap">
        <?php irishtrades_render_breadcrumbs(); ?>
        <h1><?php the_title(); ?></h1>
        <p>Published <?php echo esc_html(get_the_date('j F Y')); ?> · <?php echo esc_html(get_the_author()); ?></p>
    </div>
</section>

<section class="section">
    <div class="wrap prose-block">
        <?php
        while (have_posts()) {
            the_post();
            the_content();
        }
        ?>
    </div>
</section>
<?php
get_footer();
