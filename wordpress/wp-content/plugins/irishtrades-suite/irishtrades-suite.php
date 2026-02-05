<?php
/**
 * Plugin Name: Irish Trades Suite
 * Description: Seeds a complete Irish trades website and adds core SEO tooling.
 * Version: 1.0.0
 * Author: Codex
 */

if (!defined('ABSPATH')) {
    exit;
}

final class IrishTrades_Suite {
    private const SEED_OPTION = 'irishtrades_seed_version';
    private const SEED_VERSION = '2026-02-05-3';
    private const META_KEY = '_irishtrades_meta_description';

    public static function init() {
        register_activation_hook(__FILE__, array(__CLASS__, 'activate'));

        add_action('irishtrades_seed_now', array(__CLASS__, 'seed_now'));
        add_action('init', array(__CLASS__, 'register_sitemap_route'));
        add_action('template_redirect', array(__CLASS__, 'render_sitemap'));
        add_filter('query_vars', array(__CLASS__, 'register_query_vars'));
        add_filter('robots_txt', array(__CLASS__, 'filter_robots_txt'), 20, 2);
        add_action('wp_head', array(__CLASS__, 'render_meta_tags'), 1);
        add_shortcode('irishtrades_quote_form', array(__CLASS__, 'render_quote_form'));
        add_action('init', array(__CLASS__, 'handle_quote_form_submission'));
    }

    public static function activate() {
        self::seed_site(true);
        self::register_sitemap_route();
        flush_rewrite_rules();
    }

    public static function seed_now() {
        self::seed_site(true);
    }

    private static function seed_site($force = false) {
        $current_seed = (string) get_option(self::SEED_OPTION, '');

        if (!$force && $current_seed === self::SEED_VERSION) {
            return;
        }

        $pages = include plugin_dir_path(__FILE__) . 'seed/pages.php';
        $posts = include plugin_dir_path(__FILE__) . 'seed/posts.php';
        $programmatic_pages = include plugin_dir_path(__FILE__) . 'seed/programmatic-pages.php';

        if (is_array($programmatic_pages) && !empty($programmatic_pages)) {
            $pages = array_merge($pages, $programmatic_pages);
        }

        $page_map = self::upsert_pages($pages);
        self::upsert_posts($posts);
        self::cleanup_default_content();
        self::configure_site_options($page_map);
        self::configure_menus($page_map);

        update_option(self::SEED_OPTION, self::SEED_VERSION);
    }

    private static function upsert_pages(array $pages) {
        $page_map = array();

        foreach ($pages as $page) {
            $existing = self::find_post_by_slug($page['slug'], 'page');
            $postarr = array(
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_excerpt' => $page['excerpt'],
                'post_content' => $page['content'],
            );

            if (!empty($page['parent']) && isset($page_map[$page['parent']])) {
                $postarr['post_parent'] = $page_map[$page['parent']];
            }

            if ($existing) {
                $postarr['ID'] = $existing;
                $post_id = wp_update_post(wp_slash($postarr), true);
            } else {
                $post_id = wp_insert_post(wp_slash($postarr), true);
            }

            if (is_wp_error($post_id)) {
                continue;
            }

            $page_map[$page['slug']] = (int) $post_id;

            if (!empty($page['seo'])) {
                update_post_meta($post_id, self::META_KEY, sanitize_text_field($page['seo']));
            }
        }

        return $page_map;
    }

    private static function upsert_posts(array $posts) {
        foreach ($posts as $post_data) {
            $existing = self::find_post_by_slug($post_data['slug'], 'post');

            $category_id = self::ensure_category($post_data['category']);
            $postarr = array(
                'post_type'    => 'post',
                'post_status'  => 'publish',
                'post_title'   => $post_data['title'],
                'post_name'    => $post_data['slug'],
                'post_excerpt' => $post_data['excerpt'],
                'post_content' => $post_data['content'],
                'post_category' => array($category_id),
            );

            if ($existing) {
                $postarr['ID'] = $existing;
                $post_id = wp_update_post(wp_slash($postarr), true);
            } else {
                $post_id = wp_insert_post(wp_slash($postarr), true);
            }

            if (is_wp_error($post_id)) {
                continue;
            }

            update_post_meta($post_id, self::META_KEY, sanitize_text_field($post_data['seo']));
        }
    }

    private static function ensure_category($category_name) {
        $term = term_exists($category_name, 'category');

        if ($term && !is_wp_error($term)) {
            return (int) $term['term_id'];
        }

        $created = wp_insert_term($category_name, 'category');

        if (is_wp_error($created)) {
            return (int) get_option('default_category');
        }

        return (int) $created['term_id'];
    }

    private static function cleanup_default_content() {
        $default_post_id = self::find_post_by_slug('hello-world', 'post');
        if ($default_post_id > 0) {
            wp_delete_post($default_post_id, true);
        }

        $default_page_id = self::find_post_by_slug('sample-page', 'page');
        if ($default_page_id > 0) {
            wp_delete_post($default_page_id, true);
        }
    }

    private static function configure_site_options(array $page_map) {
        if (!empty($page_map['home'])) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_map['home']);
        }

        if (!empty($page_map['news-insights'])) {
            update_option('page_for_posts', $page_map['news-insights']);
        }

        update_option('blogname', 'Irish Tradespeople Ireland');
        update_option('blogdescription', 'Professional trade services, resources, and local coverage across Ireland');
    }

    private static function configure_menus(array $page_map) {
        $primary = array(
            'home',
            'services',
            'trade-directory',
            'locations',
            'resource-centre',
            'news-insights',
            'request-a-quote',
            'contact',
        );

        $footer = array(
            'about-us',
            'careers',
            'partnerships',
            'faqs',
            'privacy-policy',
            'terms-conditions',
            'cookie-policy',
        );

        $primary_id = self::sync_menu('Primary Menu', $primary, $page_map);
        $footer_id = self::sync_menu('Footer Menu', $footer, $page_map);

        $locations = get_theme_mod('nav_menu_locations', array());
        if ($primary_id > 0) {
            $locations['primary'] = $primary_id;
        }
        if ($footer_id > 0) {
            $locations['footer'] = $footer_id;
        }
        set_theme_mod('nav_menu_locations', $locations);
    }

    private static function sync_menu($menu_name, array $slugs, array $page_map) {
        $menu = wp_get_nav_menu_object($menu_name);

        if (!$menu) {
            $menu_id = wp_create_nav_menu($menu_name);
        } else {
            $menu_id = (int) $menu->term_id;
        }

        if (is_wp_error($menu_id)) {
            return 0;
        }

        $existing_items = wp_get_nav_menu_items($menu_id);

        if (!empty($existing_items)) {
            foreach ($existing_items as $item) {
                wp_delete_post($item->ID, true);
            }
        }

        $order = 1;

        foreach ($slugs as $slug) {
            if (empty($page_map[$slug])) {
                continue;
            }

            wp_update_nav_menu_item(
                $menu_id,
                0,
                array(
                    'menu-item-title'     => get_the_title($page_map[$slug]),
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page_map[$slug],
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $order,
                )
            );

            $order++;
        }

        return $menu_id;
    }

    private static function find_post_by_slug($slug, $post_type) {
        $query = new WP_Query(
            array(
                'post_type'              => $post_type,
                'name'                   => sanitize_title($slug),
                'posts_per_page'         => 1,
                'post_status'            => array('publish', 'draft', 'pending', 'private'),
                'ignore_sticky_posts'    => true,
                'no_found_rows'          => true,
                'fields'                 => 'ids',
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            )
        );

        if (!empty($query->posts)) {
            return (int) $query->posts[0];
        }

        return 0;
    }

    public static function register_sitemap_route() {
        add_rewrite_tag('%irishtrades_sitemap%', '1');
        add_rewrite_rule('^sitemap\.xml$', 'index.php?irishtrades_sitemap=1', 'top');
    }

    public static function register_query_vars($vars) {
        $vars[] = 'irishtrades_sitemap';

        return $vars;
    }

    public static function render_sitemap() {
        if ((int) get_query_var('irishtrades_sitemap') !== 1) {
            return;
        }

        $items = get_posts(
            array(
                'post_type'      => array('page', 'post'),
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'orderby'        => 'modified',
                'order'          => 'DESC',
            )
        );

        nocache_headers();
        header('Content-Type: application/xml; charset=UTF-8');

        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        echo '<url><loc>' . esc_url(home_url('/')) . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';

        foreach ($items as $item) {
            $loc = esc_url(get_permalink($item));
            $last_modified = get_post_modified_time('c', true, $item);
            echo '<url><loc>' . $loc . '</loc><lastmod>' . esc_html($last_modified) . '</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>';
        }

        echo '</urlset>';
        exit;
    }

    public static function filter_robots_txt($output, $public) {
        if ((string) $public === '0') {
            return "User-agent: *\nDisallow: /\n";
        }

        $lines = array(
            'User-agent: *',
            'Disallow: /wp-admin/',
            'Allow: /wp-admin/admin-ajax.php',
            'Sitemap: ' . home_url('/sitemap.xml'),
        );

        return implode("\n", $lines) . "\n";
    }

    public static function render_meta_tags() {
        if (is_admin() || is_feed() || is_robots() || is_trackback() || is_search()) {
            return;
        }

        $title = wp_get_document_title();
        $description = self::get_meta_description();

        if ($description === '') {
            return;
        }

        $request_path = isset($GLOBALS['wp']->request) ? trim((string) $GLOBALS['wp']->request, '/') : '';
        $canonical = is_singular() ? get_permalink() : home_url($request_path === '' ? '/' : '/' . $request_path . '/');

        echo '<meta name="description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<link rel="canonical" href="' . esc_url($canonical) . '" />' . "\n";
        echo '<meta property="og:type" content="' . (is_singular('post') ? 'article' : 'website') . '" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($canonical) . '" />' . "\n";
        echo '<meta property="og:site_name" content="Irish Tradespeople Ireland" />' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";

        self::render_schema();
    }

    private static function render_schema() {
        $schema = array(
            '@context' => 'https://schema.org',
            '@graph'   => array(
                array(
                    '@type' => 'Organization',
                    'name'  => 'Irish Tradespeople Ireland',
                    'url'   => home_url('/'),
                    'telephone' => '+35315550147',
                    'email' => 'hello@irishtrades.ie',
                    'areaServed' => 'Ireland',
                ),
                array(
                    '@type' => 'WebSite',
                    'name'  => 'Irish Tradespeople Ireland',
                    'url'   => home_url('/'),
                    'inLanguage' => 'en-IE',
                ),
            ),
        );

        if (is_singular('post')) {
            $schema['@graph'][] = array(
                '@type' => 'Article',
                'headline' => get_the_title(),
                'datePublished' => get_the_date('c'),
                'dateModified' => get_the_modified_date('c'),
                'author' => array(
                    '@type' => 'Organization',
                    'name' => 'Irish Tradespeople Editorial Team',
                ),
                'mainEntityOfPage' => get_permalink(),
            );
        }

        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }

    private static function get_meta_description() {
        if (is_front_page()) {
            return 'Irish Tradespeople Ireland connects you with trusted electricians, plumbers, heating engineers, carpenters, roofers, and renovation specialists across Ireland.';
        }

        if (is_singular()) {
            $post_id = get_the_ID();
            $stored = trim((string) get_post_meta($post_id, self::META_KEY, true));

            if ($stored !== '') {
                return $stored;
            }

            $excerpt = trim((string) get_the_excerpt($post_id));
            if ($excerpt !== '') {
                return wp_trim_words(wp_strip_all_tags($excerpt), 28, '...');
            }

            $content = trim((string) get_post_field('post_content', $post_id));
            if ($content !== '') {
                return wp_trim_words(wp_strip_all_tags($content), 28, '...');
            }
        }

        if (is_home()) {
            return 'News, advice, compliance updates, and renovation guidance from experienced Irish trades professionals.';
        }

        return '';
    }

    public static function render_quote_form() {
        $status = isset($_GET['quote_status']) ? sanitize_key($_GET['quote_status']) : '';

        ob_start();

        if ($status === 'sent') {
            echo '<p class="irishtrades-form-notice success">Thanks, your quote request has been sent. Our team will follow up shortly.</p>';
        } elseif ($status === 'failed') {
            echo '<p class="irishtrades-form-notice error">Sorry, we could not send your request. Please email hello@irishtrades.ie.</p>';
        }
        ?>
        <form class="irishtrades-quote-form" method="post" action="<?php echo esc_url(get_permalink()); ?>">
            <input type="hidden" name="irishtrades_quote_form" value="1">
            <?php wp_nonce_field('irishtrades_quote_request', 'irishtrades_quote_nonce'); ?>

            <p>
                <label for="qf-name">Full Name</label>
                <input id="qf-name" type="text" name="name" required>
            </p>
            <p>
                <label for="qf-email">Email</label>
                <input id="qf-email" type="email" name="email" required>
            </p>
            <p>
                <label for="qf-phone">Phone</label>
                <input id="qf-phone" type="text" name="phone" required>
            </p>
            <p>
                <label for="qf-county">County</label>
                <input id="qf-county" type="text" name="county" placeholder="e.g. Dublin" required>
            </p>
            <p>
                <label for="qf-trade">Trade Needed</label>
                <select id="qf-trade" name="trade" required>
                    <option value="">Select a trade</option>
                    <option>Electrical</option>
                    <option>Plumbing</option>
                    <option>Heating / Boiler</option>
                    <option>Gas (RGI)</option>
                    <option>Carpentry</option>
                    <option>Roofing</option>
                    <option>Renovation</option>
                    <option>Emergency Callout</option>
                </select>
            </p>
            <p>
                <label for="qf-message">Project Details</label>
                <textarea id="qf-message" name="message" rows="6" required></textarea>
            </p>
            <p>
                <button type="submit">Send Request</button>
            </p>
        </form>
        <?php

        return ob_get_clean();
    }

    public static function handle_quote_form_submission() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['irishtrades_quote_form'])) {
            return;
        }

        if (!isset($_POST['irishtrades_quote_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['irishtrades_quote_nonce'])), 'irishtrades_quote_request')) {
            return;
        }

        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
        $county = sanitize_text_field(wp_unslash($_POST['county'] ?? ''));
        $trade = sanitize_text_field(wp_unslash($_POST['trade'] ?? ''));
        $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $trade === '' || $message === '') {
            return;
        }

        $subject = sprintf('New Quote Request: %s (%s)', $trade, $county);
        $body = "Name: {$name}\n";
        $body .= "Email: {$email}\n";
        $body .= "Phone: {$phone}\n";
        $body .= "County: {$county}\n";
        $body .= "Trade: {$trade}\n\n";
        $body .= "Project Details:\n{$message}\n";

        $headers = array('Reply-To: ' . $name . ' <' . $email . '>');
        $sent = wp_mail(get_option('admin_email'), $subject, $body, $headers);

        $redirect = wp_get_referer();
        if (!$redirect) {
            $redirect = home_url('/request-a-quote/');
        }

        $redirect = add_query_arg('quote_status', $sent ? 'sent' : 'failed', $redirect);
        wp_safe_redirect($redirect);
        exit;
    }
}

IrishTrades_Suite::init();
