<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-shell">
    <header class="site-header">
        <div class="wrap site-header-inner">
            <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="site-brand-mark">IT</span>
                <span class="site-brand-text">
                    <strong>Irish Tradespeople Ireland</strong>
                    <small>Trusted Trades Across Every County</small>
                </span>
            </a>

            <input type="checkbox" id="site-nav-toggle" class="site-nav-toggle" aria-hidden="true">
            <label for="site-nav-toggle" class="site-nav-button">Menu</label>

            <nav class="site-nav" aria-label="Primary Navigation">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'primary-menu',
                        'fallback_cb'    => 'irishtrades_menu_fallback',
                    )
                );
                ?>
            </nav>
        </div>
    </header>

    <main class="site-main">
