<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="page-hero">
    <div class="wrap">
        <?php irishtrades_render_breadcrumbs(); ?>
        <h1><?php the_archive_title(); ?></h1>
        <?php $archive_description = get_the_archive_description(); ?>
        <?php if ($archive_description !== '') : ?>
            <p><?php echo wp_kses_post($archive_description); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="wrap card-grid card-grid-posts">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="card post-card">
                    <p class="post-meta"><?php echo esc_html(get_the_date('j M Y')); ?></p>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p><?php echo esc_html(irishtrades_trim_words(get_the_excerpt(), 26)); ?></p>
                    <a href="<?php the_permalink(); ?>">Read article</a>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <article class="card post-card">
                <h2>No entries found</h2>
                <p>Try browsing another section from the main menu.</p>
            </article>
        <?php endif; ?>
    </div>
    <div class="wrap pagination-wrap">
        <?php the_posts_pagination(); ?>
    </div>
</section>
<?php
get_footer();
