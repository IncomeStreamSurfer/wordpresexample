<?php

return (static function () {
    $locations = array(
        'dublin' => array(
            'name' => 'Dublin',
            'areas' => 'Dublin 1-24, Swords, Malahide, and Dun Laoghaire',
            'property_focus' => 'period terraces, apartments, modern estates, and mixed-use units',
            'climate_note' => 'high occupancy homes and older wiring/plumbing stock make planned maintenance essential',
            'demand_note' => 'fast-response demand is high for urgent faults and tenant turnaround work',
        ),
        'cork' => array(
            'name' => 'Cork',
            'areas' => 'Cork City, Ballincollig, Carrigaline, Midleton, and Cobh',
            'property_focus' => 'urban homes, suburban family houses, and coastal properties',
            'climate_note' => 'wind and coastal moisture can accelerate exterior wear and gutter issues',
            'demand_note' => 'project demand is strongest for heating reliability and envelope repairs',
        ),
        'galway' => array(
            'name' => 'Galway',
            'areas' => 'Galway City, Oranmore, Tuam, and surrounding commuter towns',
            'property_focus' => 'family homes, rentals, and weather-exposed detached properties',
            'climate_note' => 'Atlantic rain and wind put pressure on roofing, drainage, and exterior finishes',
            'demand_note' => 'homeowners typically prioritise weather resilience and winter readiness',
        ),
        'limerick' => array(
            'name' => 'Limerick',
            'areas' => 'Limerick City, Raheen, Dooradoyle, Castletroy, and county commuter routes',
            'property_focus' => 'owner-occupied housing, student lets, and light commercial units',
            'climate_note' => 'older services in high-turnover rentals need proactive inspection cycles',
            'demand_note' => 'multi-trade renovation and fit-out demand is increasing year on year',
        ),
        'waterford' => array(
            'name' => 'Waterford',
            'areas' => 'Waterford City, Tramore, Dunmore East, and nearby county villages',
            'property_focus' => 'coastal homes, suburban developments, and mixed-age stock',
            'climate_note' => 'salt air and heavy rain can affect roofs, gutters, and exterior joinery',
            'demand_note' => 'maintenance planning and staged upgrades are common homeowner priorities',
        ),
        'kilkenny' => array(
            'name' => 'Kilkenny',
            'areas' => 'Kilkenny City, Thomastown, Callan, and surrounding towns',
            'property_focus' => 'historic homes, newer estates, and rental portfolio properties',
            'climate_note' => 'older structures often require careful sequencing for modern service upgrades',
            'demand_note' => 'bathroom, kitchen, and electrical safety upgrades are highly requested',
        ),
        'sligo' => array(
            'name' => 'Sligo',
            'areas' => 'Sligo Town, Strandhill, Rosses Point, and wider county catchment areas',
            'property_focus' => 'coastal housing, rural homes, and small commercial premises',
            'climate_note' => 'wind-driven rain increases demand for roofing, sealing, and damp prevention',
            'demand_note' => 'customers regularly request preventive checks before winter weather periods',
        ),
    );

    $services = array(
        'electrical-services' => array(
            'name' => 'Electrical Services',
            'profile_title' => 'Senior Electrician',
            'profile_slug' => 'electrician',
            'intro' => 'Safe and well-scoped electrical work for occupied homes, rentals, and commercial spaces.',
            'tasks' => array(
                'Fault finding for recurring trips and intermittent outages',
                'Consumer unit and distribution board upgrades',
                'Lighting, socket, and circuit additions for refurbishments',
                'Inspection support for sales, lettings, and compliance planning',
                'Smart control integration and surge protection planning',
            ),
            'warning_signs' => array(
                'Frequent breaker trips or hot electrical accessories',
                'Lights dimming when appliances start',
                'Visible cable deterioration in older areas',
                'Insufficient sockets causing overload extension usage',
            ),
            'quote_factors' => array(
                'Age and condition of the existing board and circuits',
                'Accessibility of cable routes and ceiling voids',
                'Need for making-good after invasive work',
                'Testing and documentation requirements at completion',
            ),
            'projects' => array(
                'Full consumer unit replacement with circuit labelling',
                'Kitchen lighting redesign with under-cabinet task lighting',
                'Landlord safety upgrade package before new tenancy',
            ),
        ),
        'plumbing-services' => array(
            'name' => 'Plumbing Services',
            'profile_title' => 'Lead Plumber',
            'profile_slug' => 'plumber',
            'intro' => 'Practical plumbing support for leak control, fixture reliability, and water system performance.',
            'tasks' => array(
                'Leak tracing in bathrooms, kitchens, and utility rooms',
                'Pipework replacement and pressure balancing',
                'Toilet, shower, and tap repair or replacement',
                'Cylinder and hot-water feed diagnostics',
                'Preventive maintenance planning for rental portfolios',
            ),
            'warning_signs' => array(
                'Persistent drop in pressure at multiple outlets',
                'Slow leak marks around fittings or behind cabinetry',
                'Noisy pipes or repeated air-lock symptoms',
                'Hot-water inconsistency at peak usage times',
            ),
            'quote_factors' => array(
                'Access to affected pipe runs and service ducts',
                'Extent of hidden moisture damage and making-good',
                'Fixture specification and material quality level',
                'Whether phased work is needed to keep occupancy active',
            ),
            'projects' => array(
                'Emergency leak isolation and follow-up permanent repair',
                'Bathroom first-fix and second-fix plumbing package',
                'Pressure improvement works for multi-storey homes',
            ),
        ),
        'heating-boiler-services' => array(
            'name' => 'Heating & Boiler Services',
            'profile_title' => 'Heating Engineer',
            'profile_slug' => 'heating-engineer',
            'intro' => 'Heating reliability, diagnostics, and efficiency-focused improvement support.',
            'tasks' => array(
                'Boiler servicing and performance checks',
                'Heating control calibration and zoning review',
                'Radiator balancing and cold-spot resolution',
                'Pump, valve, and circulation diagnostics',
                'Seasonal readiness checks before winter demand',
            ),
            'warning_signs' => array(
                'Rooms heating unevenly despite long run times',
                'Boiler lockouts or repeated pressure drops',
                'Frequent manual reset requirements',
                'High fuel use with no comfort improvement',
            ),
            'quote_factors' => array(
                'Boiler age, condition, and service history',
                'Control type and zoning complexity',
                'Distribution pipe condition and balancing effort',
                'Need for supporting electrical or plumbing adjustments',
            ),
            'projects' => array(
                'Full heating diagnostic and rebalance programme',
                'Control upgrade for room-by-room scheduling',
                'Pre-winter performance and reliability package',
            ),
        ),
        'gas-engineering-rgi' => array(
            'name' => 'Gas Engineering (RGI)',
            'profile_title' => 'RGI Gas Specialist',
            'profile_slug' => 'gas-specialist',
            'intro' => 'Gas system support focused on safe operation, diagnostics, and clear documentation.',
            'tasks' => array(
                'Gas boiler servicing and fault diagnostics',
                'Gas safety checks and remedial planning',
                'Performance checks for poor heating output',
                'Pre-replacement consultation for aging systems',
                'Client guidance on safe usage and response steps',
            ),
            'warning_signs' => array(
                'Unusual burner behaviour or frequent lockouts',
                'Odour concerns or unusual appliance operation',
                'Heat output drop despite unchanged settings',
                'Long gaps since last professional service',
            ),
            'quote_factors' => array(
                'Appliance type, age, and known fault history',
                'Access requirements for testing and service zones',
                'Any linked heating controls needing adjustment',
                'Scope of remedial works discovered during checks',
            ),
            'projects' => array(
                'Annual gas appliance safety and service package',
                'Fault-led diagnostics with documented action plan',
                'Boiler performance tune and controls review',
            ),
        ),
        'carpentry-joinery' => array(
            'name' => 'Carpentry & Joinery',
            'profile_title' => 'Carpentry Specialist',
            'profile_slug' => 'carpenter',
            'intro' => 'Precise joinery and carpentry work for upgrades, repairs, and finish quality improvements.',
            'tasks' => array(
                'Door fitting, adjustment, and ironmongery alignment',
                'Custom storage and shelving fabrication',
                'Skirting, architrave, and trim renewal',
                'Timber floor and frame repairs',
                'First-fix and second-fix carpentry coordination',
            ),
            'warning_signs' => array(
                'Door frames or floors shifting with seasonal moisture',
                'Storage solutions not meeting current usage needs',
                'Visible timber deterioration around wet zones',
                'Poor trim alignment after earlier renovation works',
            ),
            'quote_factors' => array(
                'Material choice and joinery detailing level',
                'Accuracy of site dimensions and tolerance requirements',
                'Integration with electrical, tiling, or painting works',
                'Finish standard and protective treatment scope',
            ),
            'projects' => array(
                'Bespoke alcove storage with integrated lighting prep',
                'Complete door set replacement for rental refresh',
                'Timber repair and trim upgrade in period property',
            ),
        ),
        'roofing-gutters' => array(
            'name' => 'Roofing & Gutters',
            'profile_title' => 'Roofing Technician',
            'profile_slug' => 'roofer',
            'intro' => 'Roof integrity and rainwater management support to prevent repeated weather damage.',
            'tasks' => array(
                'Leak investigation and repair planning',
                'Gutter, downpipe, and outlet restoration',
                'Ridge, flashing, and edge detail repairs',
                'Storm response and temporary weatherproofing',
                'Preventive roof condition inspections',
            ),
            'warning_signs' => array(
                'Recurring damp patches after heavy rainfall',
                'Overflowing gutters in moderate rain',
                'Loose or displaced ridge and edge elements',
                'Moss build-up blocking drainage routes',
            ),
            'quote_factors' => array(
                'Roof pitch, access, and safety setup requirements',
                'Extent of hidden substrate or membrane damage',
                'Material compatibility for repair longevity',
                'Need for staged works around weather windows',
            ),
            'projects' => array(
                'Leak source isolation and targeted repair package',
                'Full gutterline renewal with drainage testing',
                'Storm season preventive inspection and risk report',
            ),
        ),
        'bathroom-renovations' => array(
            'name' => 'Bathroom Renovations',
            'profile_title' => 'Bathroom Renovation Lead',
            'profile_slug' => 'bathroom-renovator',
            'intro' => 'Multi-trade bathroom delivery from planning and strip-out through finishing and handover.',
            'tasks' => array(
                'Survey, layout planning, and fixture selection',
                'Strip-out, first-fix, and substrate preparation',
                'Waterproofing, tiling, and coordinated second-fix work',
                'Lighting and ventilation integration',
                'Snag close-out and maintenance handover guidance',
            ),
            'warning_signs' => array(
                'Persistent condensation and poor extraction',
                'Leaking seals and damp around shower zones',
                'Layout inefficiency reducing usable floor area',
                'Outdated services creating repeated repair spend',
            ),
            'quote_factors' => array(
                'Fixture specification and tile format choices',
                'Condition of hidden substrates and pipework',
                'Scope overlap between trades and sequencing needs',
                'Lead times for specialist materials and fittings',
            ),
            'projects' => array(
                'Compact ensuite redesign with improved storage',
                'Full family bathroom renewal with underfloor heating prep',
                'Rental-grade bathroom refit with durable finishes',
            ),
        ),
        'kitchen-renovations' => array(
            'name' => 'Kitchen Renovations',
            'profile_title' => 'Kitchen Renovation Lead',
            'profile_slug' => 'kitchen-renovator',
            'intro' => 'Kitchen renovation support with clear sequencing across design, services, and installation.',
            'tasks' => array(
                'Space planning and cabinet layout optimisation',
                'Electrical and plumbing first-fix preparation',
                'Cabinet, worktop, and appliance integration',
                'Lighting and socket strategy for task zones',
                'Finishing works and snag resolution',
            ),
            'warning_signs' => array(
                'Insufficient prep and storage for household usage',
                'Aging circuits and plumbing limiting appliance upgrades',
                'Workflow bottlenecks in cooking and cleaning zones',
                'Surface wear causing repeat maintenance',
            ),
            'quote_factors' => array(
                'Cabinet quality tier and worktop materials',
                'Extent of hidden first-fix upgrades required',
                'Appliance package and integration complexity',
                'Coordination with flooring, decorating, and joinery',
            ),
            'projects' => array(
                'Open-plan kitchen refresh with improved task lighting',
                'Galley kitchen conversion for better circulation',
                'Full kitchen replacement in occupied family home',
            ),
        ),
        'extensions-conversions' => array(
            'name' => 'Extensions & Conversions',
            'profile_title' => 'Extension Project Lead',
            'profile_slug' => 'extension-specialist',
            'intro' => 'Structured support for large projects that need phased planning and coordinated trade delivery.',
            'tasks' => array(
                'Scope definition and staged works planning',
                'Trade sequence planning around critical milestones',
                'Budget range control and variation tracking',
                'Quality checkpoints during handover stages',
                'Post-completion snag management workflow',
            ),
            'warning_signs' => array(
                'Undefined scope causing quote mismatch',
                'No clear owner for sequencing decisions',
                'Insufficient contingency for hidden conditions',
                'Late-stage specification changes affecting schedule',
            ),
            'quote_factors' => array(
                'Project scale and structural complexity',
                'Material lead time and supplier availability',
                'Number of trades and overlap windows',
                'Access, occupancy, and protection requirements',
            ),
            'projects' => array(
                'Rear extension fit-out with coordinated multi-trade schedule',
                'Attic conversion upgrade with staged handover points',
                'Two-phase remodelling plan for occupied property',
            ),
        ),
        'emergency-callouts' => array(
            'name' => 'Emergency Callouts',
            'profile_title' => 'Emergency Response Technician',
            'profile_slug' => 'emergency-technician',
            'intro' => 'Rapid trade response for urgent faults where delay can increase risk or property damage.',
            'tasks' => array(
                'Initial risk containment and temporary make-safe actions',
                'Emergency diagnostics for electrical, plumbing, and heating faults',
                'Rapid callout routing and escalation planning',
                'Short-term stabilisation before permanent repair scheduling',
                'Follow-up repair scope with photo-based records',
            ),
            'warning_signs' => array(
                'Active leak spread or water ingress near electrics',
                'No heat during severe cold conditions',
                'Burning smell or severe power instability',
                'Storm damage affecting roof integrity',
            ),
            'quote_factors' => array(
                'Urgency level and out-of-hours call timing',
                'Need for temporary versus permanent corrective works',
                'Access and safety constraints at arrival',
                'Secondary damage discovered during containment',
            ),
            'projects' => array(
                'Late-night water ingress containment and next-day repair plan',
                'Emergency heating restore and temporary system balancing',
                'Storm damage make-safe followed by permanent roofing fix',
            ),
        ),
    );

    $render_string_list_items = static function (array $items) {
        $output = '';
        foreach ($items as $item) {
            $output .= '<li>' . $item . '</li>';
        }

        return $output;
    };

    $render_link_list_items = static function (array $links) {
        $output = '';
        foreach ($links as $link) {
            $output .= '<li><a href="' . $link['path'] . '">' . $link['title'] . '</a></li>';
        }

        return $output;
    };

    $location_service_pages = array();
    $location_service_links = array();
    $service_location_links = array();

    foreach ($locations as $location_slug => $location) {
        foreach ($services as $service_slug => $service) {
            $combo_slug = $service_slug . '-' . $location_slug;
            $combo_path = '/' . $location_slug . '/' . $combo_slug . '/';
            $service_path = '/services/' . $service_slug . '/';
            $location_path = '/' . $location_slug . '/';

            $location_service_links[$location_slug][] = array(
                'title' => $service['name'] . ' in ' . $location['name'],
                'path'  => $combo_path,
            );

            $service_location_links[$service_slug][] = array(
                'title' => $location['name'],
                'path'  => $combo_path,
            );

            $service_tasks = $render_string_list_items(array_slice($service['tasks'], 0, 4));
            $warning_signs = $render_string_list_items(array_slice($service['warning_signs'], 0, 3));
            $quote_factors = $render_string_list_items(array_slice($service['quote_factors'], 0, 4));

            $content =
                '<h2>' . $service['name'] . ' in ' . $location['name'] . '</h2>' .
                '<p>This page is built for property owners looking for ' . strtolower($service['name']) . ' in ' . $location['name'] . '. We focus on practical scope clarity, realistic response times, and clean handover standards.</p>' .
                '<p>Local context: ' . ucfirst($location['climate_note']) . '. Typical property mix includes ' . $location['property_focus'] . '.</p>' .
                '<h3>What this service usually includes</h3>' .
                '<ul>' . $service_tasks . '</ul>' .
                '<h3>When to call this trade in ' . $location['name'] . '</h3>' .
                '<ul>' . $warning_signs . '</ul>' .
                '<h3>Quote and planning checklist</h3>' .
                '<ul>' . $quote_factors . '</ul>' .
                '<h3>How to book with confidence</h3>' .
                '<ol>' .
                '<li>Share photos, measurements, and urgency level.</li>' .
                '<li>Request a written scope with exclusions and timeline milestones.</li>' .
                '<li>Confirm documentation and aftercare notes before close-out.</li>' .
                '</ol>' .
                '<p>Need wider guidance first? Read the full <a href="' . $service_path . '">' . $service['name'] . ' service guide</a> and the <a href="' . $location_path . '">' . $location['name'] . ' location page</a>, or <a href="/request-a-quote/">request a quote now</a>.</p>';

            $location_service_pages[] = array(
                'slug' => $combo_slug,
                'title' => $service['name'] . ' in ' . $location['name'],
                'parent' => $location_slug,
                'excerpt' => 'Local ' . strtolower($service['name']) . ' support in ' . $location['name'] . ' with practical scope planning and transparent quote routes.',
                'seo' => 'Trusted ' . strtolower($service['name']) . ' in ' . $location['name'] . ', Ireland. Compare scope, response times, and local booking options.',
                'content' => $content,
            );
        }
    }

    $profile_names = array(
        'Sean Murphy',
        'Aoife Kelly',
        'Declan Byrne',
        'Ciara Nolan',
        'Eoin Walsh',
        'Niamh Daly',
        'Conor Brennan',
        'Maeve Kavanagh',
        'Liam OConnor',
        'Sinead Ryan',
        'Patrick Doyle',
        'Rachel Healy',
        'Darragh Quinn',
        'Aisling Moran',
        'Cillian Flynn',
        'Grainne Ward',
        'Michael Reilly',
        'Orla Fitzpatrick',
        'Shane Cullen',
        'Hannah Keane',
        'James McCarthy',
        'Fiona ONeill',
        'Adam McGrath',
        'Sarah Larkin',
        'Brian Maguire',
        'Louise Sheridan',
        'Kevin Roche',
        'Emma Gallagher',
        'Robert Higgins',
        'Claire Noonan',
        'Thomas Donnelly',
        'Megan Brady',
        'Daniel Sheehan',
        'Laura Gannon',
        'David Barrett',
        'Chloe Curran',
        'Paul OBrien',
        'Kate McMahon',
        'Neil Thornton',
        'Ellen Power',
    );

    $profile_service_cycle = array(
        'electrical-services',
        'plumbing-services',
        'heating-boiler-services',
        'carpentry-joinery',
        'roofing-gutters',
        'bathroom-renovations',
        'kitchen-renovations',
    );

    $profiles_per_location = 5;
    $profile_name_index = 0;
    $location_index = 0;
    $tradespeople_pages = array();
    $profiles_by_location = array();
    $profiles_by_service = array();

    foreach ($locations as $location_slug => $location) {
        for ($i = 0; $i < $profiles_per_location; $i++) {
            $name = $profile_names[$profile_name_index % count($profile_names)];
            $profile_name_index++;

            $service_slug = $profile_service_cycle[($location_index + $i) % count($profile_service_cycle)];
            $service = $services[$service_slug];

            $name_slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)));
            $name_slug = trim($name_slug, '-');
            $profile_slug = $name_slug . '-' . $service['profile_slug'] . '-' . $location_slug;
            $profile_path = '/trade-directory/tradespeople/' . $profile_slug . '/';
            $local_service_path = '/' . $location_slug . '/' . $service_slug . '-' . $location_slug . '/';

            $years_experience = 7 + (($location_index * 3 + $i) % 14);
            $core_specialties = $render_string_list_items(array_slice($service['tasks'], 0, 4));
            $recent_projects = $render_string_list_items(array_slice($service['projects'], 0, 3));

            $profile_content =
                '<h2>' . $name . ' - ' . $service['profile_title'] . ' in ' . $location['name'] . '</h2>' .
                '<p>' . $name . ' supports homeowners, landlords, and small businesses across ' . $location['areas'] . '. This profile focuses on ' . strtolower($service['name']) . ' projects with a practical first-time-fix approach.</p>' .
                '<p>Experience profile: approximately ' . $years_experience . ' years in active trade delivery, with strong focus on safety, communication, and clear scope management.</p>' .
                '<h3>Core specialties</h3>' .
                '<ul>' . $core_specialties . '</ul>' .
                '<h3>Recent project types</h3>' .
                '<ul>' . $recent_projects . '</ul>' .
                '<h3>Service area and workflow</h3>' .
                '<p>Regular coverage includes ' . $location['areas'] . '. Typical workflow is initial brief review, written scope confirmation, then milestone-led delivery and handover notes.</p>' .
                '<h3>Need this service now?</h3>' .
                '<p>View <a href="' . $local_service_path . '">' . $service['name'] . ' in ' . $location['name'] . '</a> for local guidance, or <a href="/request-a-quote/">request a quote</a> for scheduling support.</p>' .
                '<p><em>Before appointment, always confirm current credentials, insurance, and final written scope.</em></p>';

            $tradespeople_pages[] = array(
                'slug' => $profile_slug,
                'title' => $name . ' - ' . $service['profile_title'] . ' (' . $location['name'] . ')',
                'parent' => 'tradespeople',
                'excerpt' => $name . ' provides ' . strtolower($service['name']) . ' support in ' . $location['name'] . ' with clear scope and dependable delivery standards.',
                'seo' => $name . ' - ' . $service['profile_title'] . ' in ' . $location['name'] . '. View specialties, project types, and local booking options.',
                'content' => $profile_content,
            );

            $profile_link = array(
                'title' => $name . ' - ' . $service['profile_title'],
                'path' => $profile_path,
            );

            $profiles_by_location[$location_slug][] = $profile_link;
            $profiles_by_service[$service_slug][] = $profile_link;
        }

        $location_index++;
    }

    $enhanced_location_pages = array();
    foreach ($locations as $location_slug => $location) {
        $services_html = $render_link_list_items($location_service_links[$location_slug] ?? array());
        $profiles_html = $render_link_list_items($profiles_by_location[$location_slug] ?? array());

        $location_content =
            '<h2>Trade services in ' . $location['name'] . '</h2>' .
            '<p>Our ' . $location['name'] . ' coverage is designed for ' . $location['property_focus'] . '. We prioritise practical planning, written scopes, and transparent scheduling for both urgent and planned work.</p>' .
            '<p>Local operating note: ' . ucfirst($location['demand_note']) . '. Coverage areas include ' . $location['areas'] . '.</p>' .
            '<h3>Location + service pages in ' . $location['name'] . '</h3>' .
            '<ul>' . $services_html . '</ul>' .
            '<h3>Featured tradespeople serving ' . $location['name'] . '</h3>' .
            '<ul>' . $profiles_html . '</ul>' .
            '<h3>Booking guidance for this county</h3>' .
            '<ol>' .
            '<li>Bundle related jobs in one brief to reduce repeat visits.</li>' .
            '<li>Share access limits, parking constraints, and occupancy details early.</li>' .
            '<li>Request milestone updates for projects longer than one day.</li>' .
            '</ol>' .
            '<p>Start your request through <a href="/request-a-quote/">Request a Quote</a> and include photos plus target dates.</p>';

        $enhanced_location_pages[] = array(
            'slug' => $location_slug,
            'title' => $location['name'],
            'parent' => 'locations',
            'excerpt' => 'County-level trade support in ' . $location['name'] . ' with linked service pages, local specialists, and structured booking guidance.',
            'seo' => $location['name'] . ' trade services in Ireland: local electricians, plumbers, heating engineers, renovators, and booking guidance.',
            'content' => $location_content,
        );
    }

    $enhanced_service_pages = array();
    foreach ($services as $service_slug => $service) {
        $locations_html = $render_link_list_items($service_location_links[$service_slug] ?? array());
        $profiles_html = $render_link_list_items($profiles_by_service[$service_slug] ?? array());

        $task_html = $render_string_list_items(array_slice($service['tasks'], 0, 5));
        $warning_html = $render_string_list_items(array_slice($service['warning_signs'], 0, 4));
        $quote_html = $render_string_list_items(array_slice($service['quote_factors'], 0, 4));

        $service_content =
            '<h2>' . $service['name'] . ' across Ireland</h2>' .
            '<p>' . $service['intro'] . ' This category page is designed to help you scope work properly before requesting quotes.</p>' .
            '<h3>What this category typically covers</h3>' .
            '<ul>' . $task_html . '</ul>' .
            '<h3>Common triggers for this service</h3>' .
            '<ul>' . $warning_html . '</ul>' .
            '<h3>How to compare quotes for ' . strtolower($service['name']) . '</h3>' .
            '<ul>' . $quote_html . '</ul>' .
            '<h3>Location + service pages</h3>' .
            '<ul>' . $locations_html . '</ul>' .
            '<h3>Featured specialists</h3>' .
            '<ul>' . $profiles_html . '</ul>' .
            '<p>For urgent works, include risk details and access constraints in your <a href="/request-a-quote/">quote request</a>. You can also browse every county combination in the <a href="/locations/location-service-guides/">location service guides</a>.</p>';

        $enhanced_service_pages[] = array(
            'slug' => $service_slug,
            'title' => $service['name'],
            'parent' => 'services',
            'excerpt' => 'Detailed ' . strtolower($service['name']) . ' category guidance with location pages, specialist profiles, and quote comparison tips.',
            'seo' => $service['name'] . ' in Ireland: scope checklists, local service pages, and trusted specialist profiles.',
            'content' => $service_content,
        );
    }

    $location_guide_sections = '';
    foreach ($locations as $location_slug => $location) {
        $location_guide_sections .=
            '<h3>' . $location['name'] . '</h3>' .
            '<ul>' . $render_link_list_items($location_service_links[$location_slug] ?? array()) . '</ul>';
    }

    $tradespeople_sections = '';
    foreach ($locations as $location_slug => $location) {
        $tradespeople_sections .=
            '<h3>' . $location['name'] . ' profiles</h3>' .
            '<ul>' . $render_link_list_items($profiles_by_location[$location_slug] ?? array()) . '</ul>';
    }

    $hub_pages = array(
        array(
            'slug' => 'location-service-guides',
            'title' => 'Location Service Guides',
            'parent' => 'locations',
            'excerpt' => 'Browse every county + service SEO page for electrical, plumbing, heating, roofing, renovation, and emergency support.',
            'seo' => 'Location and service guides for Irish trades: county pages for electricians, plumbers, heating engineers, roofers, and renovations.',
            'content' =>
                '<h2>All location + service pages</h2>' .
                '<p>This hub links every county and service combination so customers and search engines can navigate directly to specific intent pages.</p>' .
                '<p>Each page includes practical checklists, local context, and booking guidance tailored to property types in that county.</p>' .
                $location_guide_sections .
                '<p>Need help choosing quickly? Use <a href="/request-a-quote/">Request a Quote</a> and we will route your brief to the right trade pathway.</p>',
        ),
        array(
            'slug' => 'tradespeople',
            'title' => 'Tradespeople Profiles',
            'parent' => 'trade-directory',
            'excerpt' => 'Individual tradespeople profile pages for Irish counties covering key specialties and project types.',
            'seo' => 'Tradespeople profiles in Ireland: individual electrician, plumber, heating, roofing, and renovation specialists by county.',
            'content' =>
                '<h2>Individual tradespeople pages</h2>' .
                '<p>Use this directory to review specialist focus areas, project types, and county coverage before shortlisting for your job.</p>' .
                '<p>Profiles are structured for launch-ready SEO and include internal links to matching location + service pages.</p>' .
                $tradespeople_sections .
                '<p>When you are ready, submit your requirements through <a href="/request-a-quote/">Request a Quote</a> for response and scheduling support.</p>',
        ),
    );

    return array_merge(
        $enhanced_location_pages,
        $enhanced_service_pages,
        $hub_pages,
        $location_service_pages,
        $tradespeople_pages
    );
})();
