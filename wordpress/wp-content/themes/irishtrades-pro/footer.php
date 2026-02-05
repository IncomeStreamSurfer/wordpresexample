<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <section>
                <h2>Irish Tradespeople Ireland</h2>
                <p>Connecting homeowners, landlords, and businesses with qualified Irish tradespeople across the country.</p>
                <p><strong>Phone:</strong> +353 1 555 0147<br><strong>Email:</strong> hello@irishtrades.ie</p>
            </section>
            <section>
                <h2>Popular Services</h2>
                <ul>
                    <li><a href="<?php echo esc_url(irishtrades_get_page_link('electrical-services')); ?>">Electrical Services</a></li>
                    <li><a href="<?php echo esc_url(irishtrades_get_page_link('plumbing-services')); ?>">Plumbing Services</a></li>
                    <li><a href="<?php echo esc_url(irishtrades_get_page_link('heating-boiler-services')); ?>">Heating &amp; Boilers</a></li>
                    <li><a href="<?php echo esc_url(irishtrades_get_page_link('bathroom-renovations')); ?>">Bathroom Renovations</a></li>
                    <li><a href="<?php echo esc_url(irishtrades_get_page_link('extensions-conversions')); ?>">Extensions &amp; Conversions</a></li>
                </ul>
            </section>
            <section>
                <h2>Quick Links</h2>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu',
                        'fallback_cb'    => 'irishtrades_menu_fallback',
                    )
                );
                ?>
            </section>
        </div>
        <div class="wrap footer-bottom">
            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> Irish Tradespeople Ireland. All rights reserved.</p>
            <p><a href="<?php echo esc_url(irishtrades_get_page_link('privacy-policy')); ?>">Privacy</a> · <a href="<?php echo esc_url(irishtrades_get_page_link('terms-conditions')); ?>">Terms</a> · <a href="<?php echo esc_url(irishtrades_get_page_link('cookie-policy')); ?>">Cookies</a></p>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
