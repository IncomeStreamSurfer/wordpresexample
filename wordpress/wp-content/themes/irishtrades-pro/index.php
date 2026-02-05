<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="page-hero">
    <div class="wrap">
        <?php irishtrades_render_breadcrumbs(); ?>
        <h1><?php echo is_home() ? 'News & Insights' : 'Articles'; ?></h1>
        <p>Advice, compliance updates, and practical trade guidance for Irish homes and businesses.</p>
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
                <h2>No posts yet</h2>
                <p>Insights will appear here once articles are published.</p>
            </article>
        <?php endif; ?>
    </div>
    <div class="wrap pagination-wrap">
        <?php the_posts_pagination(); ?>
    </div>
</section>
<?php
get_footer();
