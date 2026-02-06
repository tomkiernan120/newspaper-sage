<?php

namespace App\Commands;

use WP_CLI;

/**
 * Generate fake content for the Newspaper Sage theme
 */
class GenerateContent
{
    /**
     * Categories to create
     */
    private $categories = [
        'Politics' => 'Breaking political news, government updates, and policy analysis',
        'Business' => 'Financial markets, economy, and corporate news',
        'Technology' => 'Latest tech innovations, gadgets, and digital trends',
        'Sports' => 'Sports coverage, scores, and athlete profiles',
        'Culture' => 'Arts, entertainment, lifestyle, and cultural commentary'
    ];

    /**
     * Author names and details
     */
    private $authors = [
        ['name' => 'Eleanor Wright', 'bio' => 'Senior correspondent with 15 years of experience in investigative journalism.'],
        ['name' => 'Marcus Johnson', 'bio' => 'Award-winning political analyst and former Washington correspondent.'],
        ['name' => 'Sophia Chen', 'bio' => 'Technology reporter specializing in AI and emerging tech trends.'],
        ['name' => 'James Mitchell', 'bio' => 'Business editor covering global markets and economic policy.'],
        ['name' => 'Isabella Rodriguez', 'bio' => 'Culture critic and features writer with a passion for the arts.'],
        ['name' => 'Oliver Bennett', 'bio' => 'Sports editor and former professional athlete turned journalist.'],
        ['name' => 'Emma Thompson', 'bio' => 'Investigative reporter known for groundbreaking exposés.'],
        ['name' => 'Noah Williams', 'bio' => 'Foreign correspondent reporting from conflict zones worldwide.'],
        ['name' => 'Ava Martinez', 'bio' => 'Environmental journalist covering climate change and sustainability.'],
        ['name' => 'Liam Anderson', 'bio' => 'Digital media strategist and social trends analyst.']
    ];

    /**
     * Sample titles for different categories
     */
    private $titleTemplates = [
        'Politics' => [
            'Senate Passes Landmark %s Bill',
            'President Announces New %s Policy',
            'Political Tensions Rise Over %s',
            'Historic Vote on %s Legislation',
            'Opposition Party Challenges %s Reform',
            'New Coalition Forms Around %s',
            'Governor Unveils %s Initiative',
            'Debate Intensifies Over %s',
            'Poll Shows Shifting Views on %s',
            'Cabinet Reshuffle Impacts %s',
            'International Summit Addresses %s',
            'Local Leaders Unite on %s',
            'Campaign Trail Heats Up Over %s',
            'Bipartisan Support Grows for %s',
            'Controversial %s Proposal Sparks Outrage',
            'Major Policy Shift on %s Announced',
            'Urban Development Plans Unveiled for %s',
            'Election Results Impact %s',
            'Investigation Launched into %s',
            'Advisory Committee Reviews %s'
        ],
        'Business' => [
            '%s Company Reports Record Profits',
            'Market Surge Driven by %s',
            'New Startup Disrupts %s Industry',
            'Economic Forecast Predicts %s',
            'Trade Agreement Affects %s',
            'Stock Market Rally Continues with %s',
            'Corporate Merger Reshapes %s',
            'Venture Capital Floods into %s',
            'Consumer Confidence Rises in %s',
            'Banking Sector Embraces %s',
            'Retail Giant Expands into %s',
            'Manufacturing Revival in %s',
            'Supply Chain Issues Impact %s',
            'Cryptocurrency Market Volatility in %s',
            'Real Estate Boom Continues in %s',
            'Labor Market Trends Show %s',
            'Investment Strategy Focuses on %s',
            'Quarterly Earnings Beat Expectations in %s',
            'Industry Leaders Discuss %s',
            'Economic Sanctions Target %s'
        ],
        'Technology' => [
            'New %s Technology Revolutionizes Industry',
            'Tech Giant Unveils %s Platform',
            'Breakthrough in %s Research',
            'Cybersecurity Threats Target %s',
            'Social Media Transforms %s',
            'AI Advances Promise %s',
            'Silicon Valley Invests in %s',
            'Data Privacy Concerns Over %s',
            'Mobile App Dominates %s',
            'Cloud Computing Enables %s',
            'Robotics Innovation in %s',
            'Quantum Computing Breakthrough for %s',
            'Virtual Reality Expands into %s',
            'Blockchain Application for %s',
            'Smart Devices Integrate %s',
            '5G Network Launches Enable %s',
            'Software Update Improves %s',
            'Open Source Project Tackles %s',
            'Tech Conference Highlights %s',
            'Developer Community Builds %s'
        ],
        'Sports' => [
            'Championship Victory for %s',
            'Record-Breaking Performance in %s',
            'Star Athlete Signs with %s',
            'Playoff Race Heats Up in %s',
            'Coaching Change Impacts %s',
            'Underdog Triumph in %s',
            'Season Preview: What to Expect in %s',
            'Injury Report Affects %s',
            'Historic Milestone Reached in %s',
            'Rivalry Game Determines %s',
            'Draft Pick Analysis for %s',
            'Training Camp Opens for %s',
            'Medal Count Update from %s',
            'Sportsmanship Award Goes to %s',
            'Controversial Call Decides %s',
            'Fan Favorites Return to %s',
            'Stadium Plans Announced for %s',
            'Sponsorship Deal Shakes Up %s',
            'Tournament Bracket Set for %s',
            'Athletic Performance Data Shows %s'
        ],
        'Culture' => [
            'New Exhibition Opens at %s',
            'Film Festival Highlights %s',
            'Musical Performance Captivates with %s',
            'Literary Award Goes to %s',
            'Fashion Week Showcases %s',
            'Theater Production Explores %s',
            'Documentary Examines %s',
            'Art Installation Challenges %s',
            'Cultural Celebration Honors %s',
            'Museum Acquisition of %s',
            'Dance Company Premieres %s',
            'Photography Series Documents %s',
            'Architecture Prize Awarded for %s',
            'Culinary Trends Feature %s',
            'Design Innovation in %s',
            'Street Art Movement Embraces %s',
            'Classical Concert Series Presents %s',
            'Bestselling Author Discusses %s',
            'Gallery Retrospective of %s',
            'Creative Community Launches %s'
        ]
    ];

    private $keywords = [
        'Politics' => ['Healthcare', 'Education', 'Immigration', 'Climate', 'Infrastructure', 'Tax', 'Defense', 'Foreign Affairs', 'Budget', 'Justice'],
        'Business' => ['Tech', 'Finance', 'Energy', 'Automotive', 'Healthcare', 'Retail', 'Real Estate', 'Banking', 'Manufacturing', 'E-commerce'],
        'Technology' => ['AI', 'Machine Learning', '5G', 'Cloud', 'Blockchain', 'IoT', 'Cybersecurity', 'Big Data', 'Mobile', 'Web3'],
        'Sports' => ['Football', 'Basketball', 'Baseball', 'Soccer', 'Tennis', 'Golf', 'Hockey', 'Olympics', 'UFC', 'Motorsports'],
        'Culture' => ['Contemporary Art', 'Classical Music', 'Jazz', 'Theater', 'Cinema', 'Literature', 'Architecture', 'Fashion', 'Design', 'Photography']
    ];

    /**
     * Generate all fake content
     *
     * ## OPTIONS
     *
     * [--posts=<number>]
     * : Number of posts per category
     * ---
     * default: 20
     * ---
     *
     * ## EXAMPLES
     *
     *     wp newspaper generate
     *     wp newspaper generate --posts=25
     *
     * @when after_wp_load
     */
    public function __invoke($args, $assoc_args)
    {
        $posts_per_category = $assoc_args['posts'] ?? 20;

        WP_CLI::line('');
        WP_CLI::line('🗞️  Starting Newspaper Sage Content Generation...');
        WP_CLI::line('');

        // Create authors
        WP_CLI::line('👥 Creating authors...');
        $author_ids = $this->create_authors();
        WP_CLI::success(sprintf('Created %d authors', count($author_ids)));
        WP_CLI::line('');

        // Create categories
        WP_CLI::line('📁 Creating categories...');
        $category_ids = $this->create_categories();
        WP_CLI::success(sprintf('Created %d categories', count($category_ids)));
        WP_CLI::line('');

        // Create posts
        WP_CLI::line('📝 Creating posts...');
        $total_posts = 0;
        foreach ($category_ids as $category_name => $category_id) {
            WP_CLI::line(sprintf('  Creating posts for %s...', $category_name));
            $count = $this->create_posts($category_id, $category_name, $author_ids, $posts_per_category);
            $total_posts += $count;
            WP_CLI::line(sprintf('  ✓ Created %d posts', $count));
        }
        WP_CLI::success(sprintf('Created %d total posts', $total_posts));
        WP_CLI::line('');

        // Create static pages
        WP_CLI::line('📄 Creating static pages...');
        $this->create_static_pages();
        WP_CLI::success('Created static pages');
        WP_CLI::line('');

        WP_CLI::success('✨ All content generated successfully!');
        WP_CLI::line('');
        WP_CLI::line('Next steps:');
        WP_CLI::line('1. Go to Settings > Reading and set a static front page');
        WP_CLI::line('2. Go to Appearance > Menus to create navigation menus');
        WP_CLI::line('3. Customize your theme colors and fonts via the Site Editor');
        WP_CLI::line('');
    }

    /**
     * Add thumbnails to all posts without featured images
     *
     * ## OPTIONS
     *
     * [--force]
     * : Replace existing featured images
     *
     * [--limit=<number>]
     * : Limit number of posts to process (for testing)
     *
     * [--verbose]
     * : Show detailed debugging information
     *
     * ## EXAMPLES
     *
     *     wp newspaper add-thumbnails
     *     wp newspaper add-thumbnails --force
     *     wp newspaper add-thumbnails --limit=5 --verbose
     *
     * @when after_wp_load
     */
    public function add_thumbnails($args, $assoc_args)
    {
        $force = isset($assoc_args['force']);
        $limit = isset($assoc_args['limit']) ? intval($assoc_args['limit']) : -1;
        $verbose = isset($assoc_args['verbose']);

        WP_CLI::line('');
        WP_CLI::line('🖼️  Adding Featured Images to Posts...');
        WP_CLI::line('');

        // Get all posts
        $query_args = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'fields' => 'ids'
        ];

        $post_ids = get_posts($query_args);
        $total = count($post_ids);
        $updated = 0;
        $skipped = 0;
        $failed = 0;

        WP_CLI::line(sprintf('Found %d posts', $total));
        
        if ($verbose) {
            WP_CLI::line(sprintf('Force mode: %s', $force ? 'Yes' : 'No'));
        }
        
        WP_CLI::line('');

        $progress = $verbose ? null : \WP_CLI\Utils\make_progress_bar('Processing posts', $total);

        foreach ($post_ids as $index => $post_id) {
            if ($verbose) {
                WP_CLI::line(sprintf('Processing post %d/%d (ID: %d)', $index + 1, $total, $post_id));
            }
            
            // Check if post already has thumbnail
            $has_thumbnail = has_post_thumbnail($post_id);
            
            if ($verbose) {
                WP_CLI::line("Has thumbnail: " . ($has_thumbnail ? 'Yes' : 'No'));
            }
            
            // Skip if post already has thumbnail and force is not set
            if ($has_thumbnail && !$force) {
                $skipped++;
                if ($progress) {
                    $progress->tick();
                }
                continue;
            }

            // Get post category
            $categories = wp_get_post_categories($post_id);
            $category_name = 'Technology'; // Default

            if (!empty($categories)) {
                $category = get_category($categories[0]);
                if ($category && isset($this->categories[$category->name])) {
                    $category_name = $category->name;
                }
            }

            if ($verbose) {
                WP_CLI::line("Category: {$category_name}");
            }

            // Set featured image
            $result = $this->set_featured_image($post_id, $category_name, $verbose);

            if ($result) {
                $updated++;
            } else {
                $failed++;
            }

            if ($progress) {
                $progress->tick();
            }

            // Add a small delay to avoid overwhelming the server
            usleep(300000); // 0.3 seconds
        }

        if ($progress) {
            $progress->finish();
        }

        WP_CLI::line('');
        WP_CLI::success(sprintf('Updated %d posts with featured images', $updated));
        if ($skipped > 0) {
            WP_CLI::line(sprintf('Skipped %d posts (already had thumbnails)', $skipped));
        }
        if ($failed > 0) {
            WP_CLI::warning(sprintf('%d posts failed to get thumbnails', $failed));
        }
        WP_CLI::line('');
    }

    /**
     * Create authors
     */
    private function create_authors()
    {
        $author_ids = [];

        foreach ($this->authors as $author_data) {
            // Check if user already exists
            $username = sanitize_title($author_data['name']);
            $existing_user = get_user_by('login', $username);

            if ($existing_user) {
                $author_ids[] = $existing_user->ID;
                continue;
            }

            $user_id = wp_insert_user([
                'user_login' => $username,
                'user_pass' => wp_generate_password(),
                'user_email' => $username . '@newspaper-sage.test',
                'first_name' => explode(' ', $author_data['name'])[0],
                'last_name' => explode(' ', $author_data['name'])[1] ?? '',
                'display_name' => $author_data['name'],
                'description' => $author_data['bio'],
                'role' => 'author'
            ]);

            if (!is_wp_error($user_id)) {
                $author_ids[] = $user_id;
            }
        }

        return $author_ids;
    }

    /**
     * Create categories
     */
    private function create_categories()
    {
        $category_ids = [];

        foreach ($this->categories as $name => $description) {
            // Check if category already exists
            $existing_cat = get_term_by('name', $name, 'category');

            if ($existing_cat) {
                $category_ids[$name] = $existing_cat->term_id;
                continue;
            }

            $cat_id = wp_insert_term($name, 'category', [
                'description' => $description,
                'slug' => sanitize_title($name)
            ]);

            if (!is_wp_error($cat_id)) {
                $category_ids[$name] = $cat_id['term_id'];
            }
        }

        return $category_ids;
    }

    /**
     * Create posts for a category
     */
    private function create_posts($category_id, $category_name, $author_ids, $count)
    {
        $created = 0;

        for ($i = 0; $i < $count; $i++) {
            // Generate title
            $title_template = $this->titleTemplates[$category_name][array_rand($this->titleTemplates[$category_name])];
            $keyword = $this->keywords[$category_name][array_rand($this->keywords[$category_name])];
            $title = sprintf($title_template, $keyword);

            // Generate content
            $content = $this->generate_post_content($title, $category_name);

            // Random author
            $author_id = $author_ids[array_rand($author_ids)];

            // Random date in the last 90 days
            $days_ago = rand(0, 90);
            $post_date = date('Y-m-d H:i:s', strtotime("-{$days_ago} days"));

            // Create post
            $post_id = wp_insert_post([
                'post_title' => $title,
                'post_content' => $content,
                'post_excerpt' => $this->generate_excerpt($title),
                'post_status' => 'publish',
                'post_author' => $author_id,
                'post_category' => [$category_id],
                'post_date' => $post_date,
                'post_type' => 'post'
            ]);

            if (!is_wp_error($post_id)) {
                // Add tags
                $tags = $this->generate_tags($category_name);
                wp_set_post_tags($post_id, $tags);

                // Add featured image
                $this->set_featured_image($post_id, $category_name);

                // Mark first post as featured (optional)
                if ($i === 0) {
                    update_post_meta($post_id, 'featured_post', true);
                }

                $created++;
            }
        }

        return $created;
    }

    /**
     * Generate post content
     */
    private function generate_post_content($title, $category)
    {
        $paragraphs = [];

        // Intro paragraph
        $paragraphs[] = sprintf(
            '<p class="lead">In a significant development, %s has captured widespread attention across the %s sector. Experts and stakeholders alike are closely monitoring the situation as it continues to unfold.</p>',
            strtolower($title),
            strtolower($category)
        );

        // Main content paragraphs (5-8 paragraphs)
        $num_paragraphs = rand(5, 8);
        for ($i = 0; $i < $num_paragraphs; $i++) {
            $paragraphs[] = '<p>' . $this->generate_paragraph($category) . '</p>';
        }

        // Add a quote
        $paragraphs[] = sprintf(
            '<blockquote class="wp-block-quote"><p>"This represents a pivotal moment for our industry. The implications of these developments will be felt for years to come."</p><cite>Industry Expert</cite></blockquote>'
        );

        // More content
        $num_paragraphs = rand(3, 5);
        for ($i = 0; $i < $num_paragraphs; $i++) {
            $paragraphs[] = '<p>' . $this->generate_paragraph($category) . '</p>';
        }

        // Conclusion
        $paragraphs[] = '<p>As the situation continues to develop, stakeholders remain committed to finding innovative solutions and addressing the challenges ahead. Further updates are expected in the coming weeks.</p>';

        return implode("\n\n", $paragraphs);
    }

    /**
     * Generate a paragraph of text
     */
    private function generate_paragraph($category)
    {
        $sentences = [
            'The recent developments have sparked considerable debate among industry leaders and analysts.',
            'According to sources familiar with the matter, discussions are ongoing at the highest levels.',
            'This marks a significant shift in the landscape, with far-reaching implications.',
            'Observers note that the timing of these events is particularly noteworthy.',
            'Key stakeholders have expressed both optimism and concern about the path forward.',
            'Initial reactions from the community have been mixed, with varying perspectives emerging.',
            'Analysts suggest that multiple factors have contributed to this outcome.',
            'The situation reflects broader trends that have been developing over recent months.',
            'Industry insiders predict that more announcements may be forthcoming.',
            'These developments underscore the dynamic nature of the current environment.',
            'Experts emphasize the importance of considering the long-term ramifications.',
            'The response from regulatory bodies has been closely watched by all parties.',
            'Market participants are adjusting their strategies in light of these changes.',
            'Historical precedents offer some guidance, though each situation is unique.',
            'Technology continues to play an increasingly central role in shaping outcomes.',
            'Collaboration between various stakeholders will be essential moving forward.'
        ];

        $selected = array_rand($sentences, rand(3, 5));
        $paragraph_sentences = [];
        foreach ($selected as $index) {
            $paragraph_sentences[] = $sentences[$index];
        }

        return implode(' ', $paragraph_sentences);
    }

    /**
     * Generate excerpt
     */
    private function generate_excerpt($title)
    {
        $templates = [
            'A comprehensive look at %s and its implications for the future.',
            'Breaking news: %s - what you need to know right now.',
            'An in-depth analysis of %s and its broader significance.',
            'Everything you need to know about %s in this developing story.',
            'Expert insights on %s and what it means moving forward.'
        ];

        $template = $templates[array_rand($templates)];
        return sprintf($template, strtolower($title));
    }

    /**
     * Generate tags
     */
    private function generate_tags($category)
    {
        $all_tags = [
            'breaking news',
            'analysis',
            'featured',
            'trending',
            'exclusive',
            'investigation',
            'update',
            'opinion'
        ];

        $category_tags = array_map('strtolower', $this->keywords[$category] ?? []);
        $available_tags = array_merge($all_tags, $category_tags);

        $num_tags = rand(2, 4);
        $selected_tags = array_rand(array_flip($available_tags), $num_tags);

        return is_array($selected_tags) ? $selected_tags : [$selected_tags];
    }

    /**
     * Set featured image for a post
     */
    private function set_featured_image($post_id, $category, $verbose = false)
    {
        $width = 1200;
        $height = 800;
        
        // Use Lorem Picsum with random endpoint and seed for consistent images per post
        // This ensures the API always returns a valid image
        $seed = $post_id . '-' . $category;
        $image_url = "https://picsum.photos/seed/{$seed}/{$width}/{$height}";

        if ($verbose) {
            WP_CLI::line("Category: {$category}");
            WP_CLI::line("Seed: {$seed}");
            WP_CLI::line("Downloading image from: {$image_url}");
        }

        // Include WordPress functions
        if (!function_exists('download_url')) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
        }
        if (!function_exists('media_handle_sideload')) {
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');
        }
        
        // Download the image
        $tmp = download_url($image_url);

        if (is_wp_error($tmp)) {
            if ($verbose) {
                WP_CLI::warning("Download failed for post {$post_id}: " . $tmp->get_error_message());
            }
            return false;
        }

        if ($verbose) {
            WP_CLI::line("Downloaded to temporary file: {$tmp}");
        }

        // Get the file name and type from the temporary file
        $file_array = [
            'name' => 'featured-' . sanitize_title($category) . '-' . $post_id . '.jpg',
            'tmp_name' => $tmp
        ];

        // Do the validation and storage of the file
        $id = media_handle_sideload($file_array, $post_id);

        // If error storing permanently, unlink
        if (is_wp_error($id)) {
            @unlink($file_array['tmp_name']);
            if ($verbose) {
                WP_CLI::warning("Media sideload failed for post {$post_id}: " . $id->get_error_message());
            }
            return false;
        }

        if ($verbose) {
            WP_CLI::line("Media attachment created with ID: {$id}");
        }

        // Set as featured image
        $result = set_post_thumbnail($post_id, $id);
        
        if ($verbose) {
            if ($result) {
                WP_CLI::success("Successfully set thumbnail {$id} for post {$post_id}");
            } else {
                WP_CLI::warning("set_post_thumbnail returned false for post {$post_id}");
            }
        }

        return $result;
    }

    /**
     * Create static pages
     */
    private function create_static_pages()
    {
        $pages = [
            'Home' => [
                'content' => $this->get_home_content(),
                'template' => 'front-page'
            ],
            'About' => [
                'content' => $this->get_about_content(),
                'template' => ''
            ],
            'Contact' => [
                'content' => $this->get_contact_content(),
                'template' => ''
            ],
            'Terms and Conditions' => [
                'content' => $this->get_terms_content(),
                'template' => ''
            ],
            'Privacy Policy' => [
                'content' => $this->get_privacy_content(),
                'template' => ''
            ]
        ];

        foreach ($pages as $title => $page_data) {
            // Check if page already exists
            $existing_page = get_page_by_title($title);

            if ($existing_page) {
                continue;
            }

            $page_id = wp_insert_post([
                'post_title' => $title,
                'post_content' => $page_data['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_author' => 1
            ]);

            if (!is_wp_error($page_id) && $page_data['template']) {
                update_post_meta($page_id, '_wp_page_template', $page_data['template']);
            }
        }
    }

    /**
     * Get home page content
     */
    private function get_home_content()
    {
        return <<<HTML
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"backgroundColor":"cream","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:0;padding-bottom:0">
<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"3.5rem","fontWeight":"700"}}} -->
<h1 class="has-text-align-center" style="font-size:3.5rem;font-weight:700">Welcome to Newspaper Sage</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.25rem"}}} -->
<p class="has-text-align-center" style="font-size:1.25rem">Your trusted source for news, analysis, and insights</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML;
    }

    /**
     * Get about page content
     */
    private function get_about_content()
    {
        return <<<HTML
<!-- wp:heading -->
<h2>About Newspaper Sage</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Newspaper Sage is a modern digital publication dedicated to delivering high-quality journalism across multiple sectors. Founded on the principles of accuracy, integrity, and independence, we strive to keep our readers informed about the issues that matter most.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Our Mission</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our mission is to provide comprehensive, unbiased news coverage that empowers readers to make informed decisions. We believe in the power of journalism to hold institutions accountable, give voice to the underrepresented, and foster meaningful public discourse.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Our Team</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our newsroom is staffed by experienced journalists, editors, and analysts who bring decades of combined experience across various beats including politics, business, technology, sports, and culture. We are committed to maintaining the highest standards of journalistic ethics and accuracy.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Editorial Standards</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We adhere to strict editorial guidelines that ensure fairness, accuracy, and transparency in all our reporting. Our fact-checking process is rigorous, and we are committed to correcting any errors promptly and prominently.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Contact Us</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We welcome feedback, story tips, and inquiries from our readers. Please visit our Contact page for more information on how to reach us.</p>
<!-- /wp:paragraph -->
HTML;
    }

    /**
     * Get contact page content
     */
    private function get_contact_content()
    {
        return <<<HTML
<!-- wp:heading -->
<h2>Get in Touch</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We value your feedback and inquiries. Please use the information below to contact our team.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>General Inquiries</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Email: <a href="mailto:info@newspaper-sage.com">info@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>News Tips</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Have a story tip? Contact our newsroom at <a href="mailto:tips@newspaper-sage.com">tips@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Editorial</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>For editorial inquiries: <a href="mailto:editor@newspaper-sage.com">editor@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Advertising</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Interested in advertising opportunities? Contact: <a href="mailto:advertising@newspaper-sage.com">advertising@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>We aim to respond to all inquiries within 24-48 hours during business days.</p>
<!-- /wp:paragraph -->
HTML;
    }

    /**
     * Get terms and conditions content
     */
    private function get_terms_content()
    {
        return <<<HTML
<!-- wp:heading -->
<h2>Terms and Conditions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><em>Last updated: February 5, 2026</em></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>1. Acceptance of Terms</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>By accessing and using Newspaper Sage, you accept and agree to be bound by the terms and provision of this agreement.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>2. Use License</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Permission is granted to temporarily access the materials on Newspaper Sage's website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>3. Content</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>All content published on this website is protected by copyright and other intellectual property rights. Content may not be reproduced, distributed, or transmitted without prior written permission.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>4. User Comments</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Readers may post comments on our articles. By posting comments, you grant us the right to use, reproduce, and publish those comments. We reserve the right to remove any comments that violate our community guidelines.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>5. Disclaimer</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The materials on Newspaper Sage are provided on an 'as is' basis. We make no warranties, expressed or implied, and hereby disclaim all other warranties.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>6. Limitations</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>In no event shall Newspaper Sage or its suppliers be liable for any damages arising out of the use or inability to use the materials on our website.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>7. Links</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We have not reviewed all of the sites linked to our website and are not responsible for the contents of any such linked site.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>8. Modifications</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Newspaper Sage may revise these terms of service at any time without notice. By using this website, you agree to be bound by the current version of these terms.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>For questions about these terms, please contact us at <a href="mailto:legal@newspaper-sage.com">legal@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->
HTML;
    }

    /**
     * Get privacy policy content
     */
    private function get_privacy_content()
    {
        return <<<HTML
<!-- wp:heading -->
<h2>Privacy Policy</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><em>Last updated: February 5, 2026</em></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>At Newspaper Sage, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Information We Collect</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We may collect information about you in a variety of ways, including:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li><strong>Personal Data:</strong> Name, email address, and other contact information you voluntarily provide</li>
<li><strong>Usage Data:</strong> Information about how you use our website, including IP address, browser type, and pages visited</li>
<li><strong>Cookies:</strong> Data collected through cookies and similar tracking technologies</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>How We Use Your Information</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We use the information we collect to:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>Provide, operate, and maintain our website</li>
<li>Improve and personalize your experience</li>
<li>Send newsletters and promotional materials (with your consent)</li>
<li>Respond to your inquiries and provide customer support</li>
<li>Analyze usage patterns and improve our content</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Data Sharing and Disclosure</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We do not sell, trade, or rent your personal information to third parties. We may share information with:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>Service providers who assist in operating our website</li>
<li>Law enforcement when required by law</li>
<li>Other parties with your explicit consent</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Cookies and Tracking</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We use cookies and similar tracking technologies to track activity on our website. You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Data Security</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We implement appropriate technical and organizational security measures to protect your personal information. However, no method of transmission over the internet is 100% secure.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Your Rights</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>You have the right to:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>Access your personal data</li>
<li>Correct inaccurate data</li>
<li>Request deletion of your data</li>
<li>Object to processing of your data</li>
<li>Request data portability</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Children's Privacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our website is not intended for children under 13. We do not knowingly collect personal information from children under 13.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Changes to This Policy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>For questions about this privacy policy, contact us at <a href="mailto:privacy@newspaper-sage.com">privacy@newspaper-sage.com</a></p>
<!-- /wp:paragraph -->
HTML;
    }
}
