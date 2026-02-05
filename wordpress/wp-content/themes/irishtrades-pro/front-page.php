<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$featured_services = array(
    array(
        'slug'        => 'electrical-services',
        'title'       => 'Electrical Services',
        'description' => 'Safe Electric registered contractors for rewires, fuse boards, testing, and smart-home upgrades.',
    ),
    array(
        'slug'        => 'plumbing-services',
        'title'       => 'Plumbing Services',
        'description' => 'Leak repair, hot-water systems, bathroom plumbing, and preventative maintenance for homes and rentals.',
    ),
    array(
        'slug'        => 'heating-boiler-services',
        'title'       => 'Heating & Boiler',
        'description' => 'Boiler servicing, controls optimisation, heating faults, and seasonal readiness checks.',
    ),
    array(
        'slug'        => 'gas-engineering-rgi',
        'title'       => 'RGI Gas Engineering',
        'description' => 'Registered Gas Installer support for gas boiler service, repairs, and safe compliance checks.',
    ),
    array(
        'slug'        => 'carpentry-joinery',
        'title'       => 'Carpentry & Joinery',
        'description' => 'Custom storage, door fitting, skirting, timber repairs, and precision finishing work.',
    ),
    array(
        'slug'        => 'roofing-gutters',
        'title'       => 'Roofing & Gutters',
        'description' => 'Roof inspections, leak tracing, ridge tile repair, soffit and fascia maintenance, and gutter clear-outs.',
    ),
    array(
        'slug'        => 'bathroom-renovations',
        'title'       => 'Bathroom Renovations',
        'description' => 'Design-to-install bathroom transformations including plumbing, tiling, electrics, and ventilation.',
    ),
    array(
        'slug'        => 'kitchen-renovations',
        'title'       => 'Kitchen Renovations',
        'description' => 'Full kitchen projects with cabinetry, appliances, worktops, lighting, and coordinated trades.',
    ),
);

$county_links = array(
    'Dublin',
    'Cork',
    'Galway',
    'Limerick',
    'Waterford',
    'Kilkenny',
    'Sligo',
);

$resource_links = array(
    array('slug' => 'hiring-checklist', 'title' => 'Hiring Checklist'),
    array('slug' => 'trade-certification-guide', 'title' => 'Certification Guide'),
    array('slug' => 'grants-in-ireland', 'title' => 'Grants in Ireland'),
    array('slug' => 'cost-guides', 'title' => 'Cost Guides'),
    array('slug' => 'maintenance-calendar', 'title' => 'Maintenance Calendar'),
    array('slug' => 'ber-explained', 'title' => 'BER Explained'),
);

$recent_posts = get_posts(
    array(
        'post_type'      => 'post',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    )
);

$resource_descriptions = array();
foreach ($resource_links as $resource_link) {
    $resource_page = get_page_by_path($resource_link['slug']);
    if ($resource_page instanceof WP_Post) {
        $resource_descriptions[$resource_link['slug']] = get_the_excerpt($resource_page);
    }
}
?>
<section class="home-hero">
    <div class="wrap home-hero-grid">
        <div class="home-hero-copy">
            <p class="eyebrow">Built For Ireland</p>
            <h1>One trusted platform for Irish tradespeople, homeowners, and property managers.</h1>
            <p>Book qualified professionals, compare service options, and access practical Irish guidance on safety, grants, compliance, and renovation planning.</p>
            <div class="hero-cta-row">
                <a class="btn btn-primary" href="<?php echo esc_url(irishtrades_get_page_link('request-a-quote')); ?>">Get a Free Quote</a>
                <a class="btn btn-secondary" href="<?php echo esc_url(irishtrades_get_page_link('trade-directory')); ?>">Browse Trade Directory</a>
            </div>
            <ul class="hero-highlights">
                <li>Certified and insured professionals</li>
                <li>Coverage across major Irish counties</li>
                <li>Emergency and planned works</li>
            </ul>
        </div>
        <aside class="home-hero-panel">
            <h2>Fast Job Matching</h2>
            <p>Tell us the job, location, and timeline. We match you with relevant Irish trades in a single workflow.</p>
            <ul>
                <li><strong>2 hrs:</strong> Typical first response window</li>
                <li><strong>24/7:</strong> Emergency call-out availability</li>
                <li><strong>100%:</strong> Written quote before work starts</li>
            </ul>
            <a class="btn btn-dark" href="<?php echo esc_url(irishtrades_get_page_link('contact')); ?>">Talk To Our Team</a>
        </aside>
    </div>
</section>

<section class="trust-strip">
    <div class="wrap trust-strip-grid">
        <article><strong>Safe Electric</strong><span>Electrical work by registered contractors.</span></article>
        <article><strong>RGI Alignment</strong><span>Gas work delivered by Registered Gas Installers.</span></article>
        <article><strong>SEAI Ready</strong><span>Upgrade routes built around grant-ready improvements.</span></article>
        <article><strong>Irish Standards</strong><span>Approach informed by Irish regulations and best practice.</span></article>
    </div>
</section>

<section class="section">
    <div class="wrap section-head">
        <p class="eyebrow">Core Services</p>
        <h2>Professional trade services for every stage of home ownership</h2>
        <p>From urgent repairs to major renovation projects, every service line is designed with practical advice, county coverage, and clear delivery standards.</p>
    </div>
    <div class="wrap card-grid card-grid-services">
        <?php foreach ($featured_services as $service) : ?>
            <article class="card service-card">
                <h3><?php echo esc_html($service['title']); ?></h3>
                <p><?php echo esc_html($service['description']); ?></p>
                <a href="<?php echo esc_url(irishtrades_get_page_link($service['slug'])); ?>">View service</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="wrap split-grid">
        <article>
            <p class="eyebrow">Where We Work</p>
            <h2>County-level support across Ireland</h2>
            <p>Dedicated pages for major counties include service coverage, emergency contacts, and the best route to schedule a qualified professional.</p>
            <div class="county-chip-grid">
                <?php foreach ($county_links as $county) : ?>
                    <?php $slug = strtolower($county); ?>
                    <a class="county-chip" href="<?php echo esc_url(irishtrades_get_page_link($slug)); ?>"><?php echo esc_html($county); ?></a>
                <?php endforeach; ?>
            </div>
            <a class="text-link" href="<?php echo esc_url(irishtrades_get_page_link('locations')); ?>">Explore all locations</a>
        </article>
        <article class="process-panel">
            <p class="eyebrow">How It Works</p>
            <h3>Simple process, strong outcomes</h3>
            <ol>
                <li><strong>Share your brief</strong> with photos, address, and urgency level.</li>
                <li><strong>Review scope and quotes</strong> with transparent work breakdowns.</li>
                <li><strong>Confirm schedule and start</strong> with clear milestones and sign-off.</li>
                <li><strong>Receive aftercare guidance</strong> for maintenance and compliance.</li>
            </ol>
        </article>
    </div>
</section>

<section class="section">
    <div class="wrap section-head">
        <p class="eyebrow">Resource Centre</p>
        <h2>Practical Irish guidance for hiring, safety, and energy upgrades</h2>
        <p>Use these pages to plan the right work scope, avoid common contractor mistakes, and make decisions with confidence.</p>
    </div>
    <div class="wrap card-grid card-grid-resources">
        <?php foreach ($resource_links as $resource) : ?>
            <article class="card resource-card">
                <h3><?php echo esc_html($resource['title']); ?></h3>
                <p><?php echo esc_html(irishtrades_trim_words($resource_descriptions[$resource['slug']] ?? '', 18)); ?></p>
                <a href="<?php echo esc_url(irishtrades_get_page_link($resource['slug'])); ?>">Read guide</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="wrap">
        <div class="section-head">
            <p class="eyebrow">Latest Insights</p>
            <h2>News and advice from Irish trades professionals</h2>
        </div>
        <div class="card-grid card-grid-posts">
            <?php foreach ($recent_posts as $post_item) : ?>
                <article class="card post-card">
                    <p class="post-meta"><?php echo esc_html(get_the_date('j M Y', $post_item->ID)); ?></p>
                    <h3><a href="<?php echo esc_url(get_permalink($post_item->ID)); ?>"><?php echo esc_html(get_the_title($post_item->ID)); ?></a></h3>
                    <p><?php echo esc_html(irishtrades_trim_words(get_the_excerpt($post_item->ID), 22)); ?></p>
                    <a href="<?php echo esc_url(get_permalink($post_item->ID)); ?>">Continue reading</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section home-body-copy">
    <div class="wrap prose-block">
        <?php
        while (have_posts()) {
            the_post();
            the_content();
        }
        ?>
    </div>
</section>

<section class="section final-cta">
    <div class="wrap final-cta-box">
        <h2>Ready to book a trusted Irish tradesperson?</h2>
        <p>Tell us what you need and we will route your request to the right specialist team for your county and job type.</p>
        <div class="hero-cta-row">
            <a class="btn btn-primary" href="<?php echo esc_url(irishtrades_get_page_link('request-a-quote')); ?>">Start My Quote</a>
            <a class="btn btn-secondary" href="<?php echo esc_url(irishtrades_get_page_link('contact')); ?>">Speak To An Advisor</a>
        </div>
    </div>
</section>
<?php
get_footer();
