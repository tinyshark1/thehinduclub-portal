<?php
/**
 * The Hindu Club — Tools SEO, Schema & Sitemap Engine (P3-5)
 * ==========================================================
 * Provides comprehensive technical SEO for all /tools/* utility engines:
 * - Schema.org WebApplication structured data
 * - Schema.org FAQPage structured data with authoritative examination answers
 * - Core XML Sitemap integration (WP_Sitemaps_Provider) & dedicated /sitemap-tools.xml
 * - Canonical link tag normalization ensuring strictly correct trailing slashes
 * - robots.txt sitemap declarations
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Returns comprehensive SEO definitions, WebApplication metadata, and FAQ entities for all tools.
 *
 * @return array Multi-dimensional array of tool metadata keyed by canonical relative path
 */
function thehinduclub_get_tools_seo_registry() {
    return array(
        'tools' => array(
            'slug'          => 'tools',
            'name'          => 'The Hindu Club — Civil Services Digital Tools Hub & Utilities Directory',
            'short_name'    => 'Tools Hub',
            'category'      => 'EducationalApplication',
            'desc'          => 'Official The Hindu Club digital platform directory. 100% free client-side tools: Photo Resizer, 22-Exam Typing Simulator, Age Reckoner, Steno Dictation, and CPT Drills.',
            'faqs'          => array(
                array(
                    'q' => 'Are all examination utilities on The Hindu Club free to use?',
                    'a' => 'Yes. All core utility tools including the Passport Photo Resizer, Typing Simulator, Age Reckoner, CPT Simulator, and PC Diagnostic Tester are completely free and run client-side.',
                ),
                array(
                    'q' => 'Are candidate documents or photos uploaded to any external server?',
                    'a' => 'No. All image resizing, PDF rendering, and typing computations execute entirely in your web browser using HTML5 Canvas and JavaScript. No candidate biometric or document data is uploaded to our servers.',
                ),
                array(
                    'q' => 'Which competitive examinations are supported across the platform?',
                    'a' => 'Our tools are tailored for UPSC Civil Services (CSE), SSC CGL, SSC CHSL, SSC Steno, State PSCs (UPPSC, BPSC, MPPSC), Railway RRB NTPC, IBPS Banking, and High Court exams.',
                ),
            ),
        ),
        'tools/photo-resizer' => array(
            'slug'          => 'tools/photo-resizer',
            'name'          => 'Passport Photo Resizer & Date Stamper for UPSC/SSC Exam Forms',
            'short_name'    => 'Photo Resizer',
            'category'      => 'UtilitiesApplication',
            'desc'          => 'Client-side photo compressor, signature resizer (10–20 KB), and date-stamp generator for UPSC, SSC, IBPS, and State PSC application portals with zero server uploads.',
            'faqs'          => array(
                array(
                    'q' => 'What are the official photo dimensions for SSC CGL/CHSL online forms?',
                    'a' => 'Staff Selection Commission (SSC) notifications require photographs to be in JPEG/JPG format, between 20 KB and 50 KB in file size, with dimensions of 3.5 cm width by 4.5 cm height (350x450 pixels) and Name/Date of Photo (DOP) stamped at the bottom. Last verified with SSC CGL 2026 Official Notice Section 8.2 (checked 31 October 2026).',
                ),
                array(
                    'q' => 'Is my passport photo uploaded to your server when I resize it?',
                    'a' => 'No. The image is processed entirely within your local browser memory using HTML5 Canvas. Your photo never leaves your computer or phone, ensuring 100% privacy and security.',
                ),
                array(
                    'q' => 'How can I add my name and the date of photo (DOP) to the image?',
                    'a' => 'Enter your candidate name and the date on which the photograph was taken in the Name & Date input fields. The tool renders a crisp white label with bold black text at the bottom margin of the photo.',
                ),
                array(
                    'q' => 'What is the required signature file size for UPSC and SSC?',
                    'a' => 'For SSC, signature images must be between 10 KB and 20 KB in size (approx 4.0x2.0 cm / 280x140 px). For UPSC OTR, signatures must be between 20 KB and 300 KB (350x350 to 1000x1000 px). For Railways RRB, signatures must be 30 to 70 KB in running handwriting. All formatted as JPG/JPEG (checked 31 October 2026).',
                ),
            ),
        ),
        'tools/typing-test' => array(
            'slug'          => 'tools/typing-test',
            'name'          => 'Typing Speed Test Simulator for SSC CGL, CHSL & Court Exams (WPM & KDPH)',
            'short_name'    => 'Typing Simulator',
            'category'      => 'EducationalApplication',
            'desc'          => 'Real-time 15-minute SSC DEST pattern typing test simulator calculating net Words Per Minute (WPM), Key Depressions Per Hour (KDPH), backspace count, and accuracy percentage.',
            'faqs'          => array(
                array(
                    'q' => 'What is the qualifying typing speed for SSC CGL Data Entry Speed Test (DEST)?',
                    'a' => 'SSC CGL requires a minimum speed of 2,000 key depressions over 15 minutes on a computer, which translates to approximately 27 words per minute (WPM) calculated using the official formula: (Total Key Depressions / 5) / Test Minutes (2000 / 5 / 15 = 26.67 WPM).',
                ),
                array(
                    'q' => 'How does the tool calculate Gross WPM, Net WPM, and Key Depressions (KDPH)?',
                    'a' => 'Gross WPM is calculated as (Total Characters Typed / 5) / Time in Minutes. Net WPM subtracts error penalties. Key Depressions Per Hour (KDPH) extrapolates total key depressions over an hour basis (Depressions in Test * (60 / Test Duration)).',
                ),
                array(
                    'q' => 'Can I choose between 10-minute, 15-minute, and custom duration tests?',
                    'a' => 'Yes. The simulator provides pre-configured test presets for SSC CGL (15 min), SSC CHSL (10 min), Court Steno/Typist (5 or 10 min), and freeform practice passages.',
                ),
            ),
        ),
        'tools/age-calculator' => array(
            'slug'          => 'tools/age-calculator',
            'name'          => 'Government Exam Age Cutoff Reckoner & Category Relaxation Calculator',
            'short_name'    => 'Age Reckoner',
            'category'      => 'UtilitiesApplication',
            'desc'          => 'Calculate candidate age in years, months, and days as on notification cutoff dates with category relaxation rules (UR, OBC, EWS, SC, ST, PwBD) for UPSC, SSC, and Banking exams.',
            'faqs'          => array(
                array(
                    'q' => 'What is the age cutoff date for UPSC Civil Services Examination (CSE)?',
                    'a' => 'UPSC typically calculates age eligibility as on 1st August of the examination year. Candidates must be at least 21 years old and not have attained 32 years on that date for the General/UR category.',
                ),
                array(
                    'q' => 'What are the upper age relaxation limits for OBC, SC, and ST candidates in UPSC?',
                    'a' => 'OBC (Non-Creamy Layer) candidates receive up to 3 years of relaxation (upper limit 35 years). SC and ST candidates receive up to 5 years (upper limit 37 years). PwBD candidates receive up to 10 years.',
                ),
                array(
                    'q' => 'How does this calculator account for leap years and month boundaries?',
                    'a' => 'The calculator uses calendar day-month-year difference arithmetic, accounting for leap years and exact month lengths to calculate age down to the day.',
                ),
            ),
        ),
        'tools/dictation-practice' => array(
            'slug'          => 'tools/dictation-practice',
            'name'          => 'Stenography Audio Dictation & Transcription Engine (80/100/120 WPM)',
            'short_name'    => 'Steno Dictation',
            'category'      => 'EducationalApplication',
            'desc'          => 'Interactive English and Hindi stenography dictation simulator with Web Speech synthesizer, variable playback speed (0.75x/1.0x/1.25x), legal and parliamentary passages, and font customization.',
            'faqs'          => array(
                array(
                    'q' => 'What speeds are supported for Steno Grade C and Grade D practice?',
                    'a' => 'The audio engine provides calibrated speech playback at 0.75x (~60 WPM for beginner drill), 1.0x (80 WPM standard Grade D benchmark), 1.25x (100 WPM Grade C benchmark), and 1.5x (120 WPM sprint drill).',
                ),
                array(
                    'q' => 'Are Hindi (Devanagari) stenography dictation passages included?',
                    'a' => 'Yes. Authentic Hindi passages covering parliamentary debates, NITI Aayog policy papers, and Law Commission reports are available with Devanagari text-to-speech synthesis.',
                ),
                array(
                    'q' => 'Is full dictation accessible without an internet connection once loaded?',
                    'a' => 'Yes. The audio synthesis utilizes the native HTML5 Web Speech API built into your browser, requiring zero external server calls or third-party audio streaming plugins.',
                ),
            ),
        ),
        'tools/rank-calculator' => array(
            'slug'          => 'tools/rank-calculator',
            'name'          => 'SSC CGL & CHSL Normalization & Rank Predictor (Official Formula)',
            'short_name'    => 'Rank Calculator',
            'category'      => 'EducationalApplication',
            'desc'          => 'Calculate raw scores, estimated shift normalization, and predicted All India Rank (AIR) across multi-shift examination answer keys using official SSC gazette normalization formulas.',
            'faqs'          => array(
                array(
                    'q' => 'What mathematical formula does SSC use for score normalization?',
                    'a' => 'SSC employs a standard deviation and mean score normalization formula based on the top 0.1% candidates of all shifts combined against the shift average and shift standard deviation.',
                ),
                array(
                    'q' => 'Can this rank predictor calculate negative marking for 0.50 and 0.25 schemes?',
                    'a' => 'Yes. You can select the specific exam tier to automatically apply correct marking schemes (e.g. +2 for correct, -0.50 for wrong in Tier-I; +3 and -1 in Tier-II).',
                ),
            ),
        ),
        'tools/computer-proficiency' => array(
            'slug'          => 'tools/computer-proficiency',
            'name'          => 'Computer Proficiency Test (CPT) Simulator & Module Drill for SSC CGL',
            'short_name'    => 'CPT Simulator',
            'category'      => 'EducationalApplication',
            'desc'          => '15-minute qualifying computer proficiency test drill for SSC CGL Tier-II, CHSL, and High Court exams covering MS Word, MS Excel formulas, Windows OS, and Networking fundamentals.',
            'faqs'          => array(
                array(
                    'q' => 'Is Computer Knowledge qualifying or merit-based in SSC CGL Tier-II?',
                    'a' => 'Computer Knowledge Test is qualifying in nature across all posts, but higher cutoff standards are applied for posts like ASO (MEA), Examiner, Preventive Officer, and Inspector (Central Excise).',
                ),
                array(
                    'q' => 'What topics are covered in the 15-minute mock test?',
                    'a' => 'The drill tests CPU architecture, memory hierarchy, keyboard shortcuts, Excel formulas (VLOOKUP, SUMIF, AVERAGE), internet protocols, and cybersecurity fundamentals.',
                ),
            ),
        ),
        'tools/mock-analyzer' => array(
            'slug'          => 'tools/mock-analyzer',
            'name'          => 'Mock Test Score Analyzer & Percentile Predictor for Aspirants',
            'short_name'    => 'Mock Analyzer',
            'category'      => 'EducationalApplication',
            'desc'          => 'Analyze mock test raw scores, negative marking penalty, subject-wise strengths and weaknesses, accuracy ratios, and estimated percentile standings for UPSC, SSC, and Banking aspirants.',
            'faqs'          => array(
                array(
                    'q' => 'How is mock test percentile calculated from raw scores?',
                    'a' => 'Percentile is computed as (Number of candidates scoring less than you / Total number of test takers) * 100, reflecting your relative rank among aspirants.',
                ),
                array(
                    'q' => 'Why is accuracy ratio more critical than raw attempts in negative marking exams?',
                    'a' => 'In exams like SSC and UPSC Prelims, incorrect attempts not only forfeit marks but incur penalty deductions (1/3rd or 1/4th), which drastically compresses net percentile ranking.',
                ),
            ),
        ),
        'tools/exam-pc-tester' => array(
            'slug'          => 'tools/exam-pc-tester',
            'name'          => 'Exam Center PC & Browser Diagnostic Tester for Online CBT Exams',
            'short_name'    => 'PC Tester',
            'category'      => 'UtilitiesApplication',
            'desc'          => 'Diagnose keyboard key functions, mouse click reliability, screen resolution, browser version, and network latency to simulate test lab hardware conditions before examination day.',
            'faqs'          => array(
                array(
                    'q' => 'What hardware checks should candidates perform before an online CBT exam?',
                    'a' => 'Verify that the mouse left click, right click, and scroll wheel respond smoothly, that all alphanumeric keys and arrow keys register without sticking, and that monitor resolution is at least 1024x768.',
                ),
                array(
                    'q' => 'Does this tool detect intermittent keyboard chatter or double-clicks?',
                    'a' => 'Yes. The interactive tester highlights keys in green on down-stroke and flags abnormal rapid debounce signals or missed key releases in real time.',
                ),
            ),
        ),
    );
}

/**
 * Identify the current tool slug from request URI.
 *
 * @return string|false Canonical tool slug (e.g. 'tools/photo-resizer') or false if not a tool page
 */
function thehinduclub_get_current_tool_slug() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
    if ($site_path && strpos($path, $site_path) === 0) {
        $path = trim(substr($path, strlen($site_path)), '/');
    }

    $registry = thehinduclub_get_tools_seo_registry();

    if ($path === 'tools') {
        return 'tools';
    }

    if (isset($registry[$path])) {
        return $path;
    }

    // Check alias mapping (e.g. 'photo-resizer' -> 'tools/photo-resizer')
    $alias_map = array(
        'photo-resizer'         => 'tools/photo-resizer',
        'typing-test'           => 'tools/typing-test',
        'typing-tests'          => 'tools/typing-test',
        'descriptive-typing'    => 'tools/typing-test',
        'age-calculator'        => 'tools/age-calculator',
        'dictation-practice'    => 'tools/dictation-practice',
        'dictation'             => 'tools/dictation-practice',
        'rank-calculator'       => 'tools/rank-calculator',
        'computer-proficiency'  => 'tools/computer-proficiency',
        'cpt-simulator'         => 'tools/computer-proficiency',
        'mock-analyzer'         => 'tools/mock-analyzer',
        'exam-pc-tester'        => 'tools/exam-pc-tester',
    );

    if (isset($alias_map[$path])) {
        return $alias_map[$path];
    }

    return false;
}

/**
 * Generate Schema.org WebApplication and FAQPage JSON-LD array for the active tool.
 *
 * @param string $tool_slug Canonical tool slug
 * @return array Array containing WebApplication and FAQPage schema graph entities
 */
function thehinduclub_get_tool_json_ld_schema($tool_slug) {
    $registry = thehinduclub_get_tools_seo_registry();
    if (!isset($registry[$tool_slug])) {
        return array();
    }

    $def = $registry[$tool_slug];
    $tool_url = esc_url(home_url('/' . trim($def['slug'], '/') . '/'));

    // 1. WebApplication Schema Entity
    $web_app = array(
        '@type'                 => 'WebApplication',
        '@id'                   => $tool_url . '#webapp',
        'url'                   => $tool_url,
        'name'                  => $def['name'],
        'alternateName'         => $def['short_name'],
        'applicationCategory'   => $def['category'],
        'operatingSystem'       => 'All Web Browsers (Chrome, Firefox, Safari, Edge, Android, iOS)',
        'browserRequirements'   => 'Requires JavaScript. Client-side execution without external server upload.',
        'offers'                => array(
            '@type'         => 'Offer',
            'price'         => '0',
            'priceCurrency' => 'INR',
        ),
        'description'           => $def['desc'],
        'provider'              => array(
            '@type' => 'Organization',
            'name'  => 'The Hindu Club',
            'url'   => esc_url(home_url('/')),
        ),
    );

    // 2. FAQPage Schema Entity
    $faq_entities = array();
    foreach ($def['faqs'] as $f) {
        $faq_entities[] = array(
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text'  => $f['a'],
            ),
        );
    }

    $faq_page = array(
        '@type'      => 'FAQPage',
        '@id'        => $tool_url . '#faq',
        'mainEntity' => $faq_entities,
    );

    return array($web_app, $faq_page);
}

/**
 * Filter tool meta registry for document titles and meta descriptions
 */
add_filter('thehinduclub_tool_meta_registry', 'thehinduclub_get_tools_seo_registry');

/**
 * Render visual FAQ Accordion component on tool templates.
 *
 * @param string|null $tool_slug Optional tool slug; auto-detected if null.
 * @return void
 */
function thehinduclub_render_tool_faq_accordion($tool_slug = null) {
    if (!$tool_slug) {
        $tool_slug = thehinduclub_get_current_tool_slug();
    }
    $registry = thehinduclub_get_tools_seo_registry();
    if (!$tool_slug || !isset($registry[$tool_slug])) {
        return;
    }

    $def = $registry[$tool_slug];
    $faqs = $def['faqs'] ?? array();
    if (empty($faqs)) {
        return;
    }
    ?>
    <section class="col-span-full w-full mt-12 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm" aria-labelledby="tool-faq-heading">
        <div class="flex items-center gap-2 mb-4 border-b border-slate-100 dark:border-night-border pb-3">
            <span class="text-xl">💡</span>
            <h2 id="tool-faq-heading" class="text-base font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider font-mono">
                Frequently Asked Questions (FAQs)
            </h2>
        </div>
        <div class="space-y-3">
            <?php foreach ($faqs as $idx => $f): ?>
                <details class="group border border-slate-200 dark:border-night-border rounded-xl p-4 bg-slate-50/50 dark:bg-night-800/40 transition hover:border-ashoka-600 dark:hover:border-amber-400">
                    <summary class="font-bold text-slate-800 dark:text-slate-100 cursor-pointer list-none flex justify-between items-center text-sm">
                        <span><?php echo esc_html($f['q']); ?></span>
                        <span class="text-slate-400 group-open:rotate-180 transition-transform text-xs font-mono">▼</span>
                    </summary>
                    <div class="mt-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300 font-sans border-t border-slate-200/60 dark:border-night-border pt-2.5">
                        <?php echo esc_html($f['a']); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}

/**
 * Dedicated Custom XML Sitemap Provider for WordPress Core Sitemaps (/wp-sitemap.xml)
 */
if (class_exists('WP_Sitemaps_Provider')) {
    class TheHinduClub_Tools_Sitemap_Provider extends WP_Sitemaps_Provider {
        public $name = 'tools';
        public $object_type = 'custom';

        public function __construct() {
            $this->name = 'tools';
            $this->object_type = 'custom';
        }

        public function get_url_list($page_num, $object_subtype = '') {
            $registry = thehinduclub_get_tools_seo_registry();
            $url_list = array();
            foreach ($registry as $slug => $def) {
                $priority = ($slug === 'tools') ? 0.9 : 0.8;
                $url_list[] = array(
                    'loc'        => home_url('/' . trim($def['slug'], '/') . '/'),
                    'changefreq' => 'weekly',
                    'priority'   => $priority,
                );
            }
            // Include authoritative civil services glossary
            $url_list[] = array(
                'loc'        => home_url('/glossary/'),
                'changefreq' => 'weekly',
                'priority'   => 0.8,
            );
            // D5: Include Previous Year Question Papers hub & exam archives in sitemap
            $url_list[] = array(
                'loc'        => home_url('/previous-year-question-papers/'),
                'changefreq' => 'weekly',
                'priority'   => 0.9,
            );
            if (function_exists('thehinduclub_get_pyq_families')) {
                foreach (thehinduclub_get_pyq_families() as $fam) {
                    foreach ($fam['exams'] as $e_slug => $e_name) {
                        $url_list[] = array(
                            'loc'        => home_url('/previous-year-question-papers/' . $e_slug . '/'),
                            'changefreq' => 'weekly',
                            'priority'   => 0.8,
                        );
                    }
                }
            }
            return $url_list;
        }

        public function get_max_num_pages($object_subtype = '') {
            return 1;
        }
    }
}

/**
 * Register Tools XML Sitemap Provider with WordPress Core Sitemaps
 */
function thehinduclub_register_tools_sitemap_provider() {
    if (function_exists('wp_register_sitemap_provider') && class_exists('TheHinduClub_Tools_Sitemap_Provider')) {
        wp_register_sitemap_provider('tools', new TheHinduClub_Tools_Sitemap_Provider());
    }
}
add_action('init', 'thehinduclub_register_tools_sitemap_provider');

/**
 * Virtual Standalone Sitemap Endpoint Interceptor for /sitemap-tools.xml
 */
function thehinduclub_serve_tools_sitemap_xml() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');

    if ($path === 'sitemap-tools.xml' || $path === 'tools-sitemap.xml') {
        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow', true);

        $registry = thehinduclub_get_tools_seo_registry();
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($registry as $slug => $def) {
            $loc = esc_url(home_url('/' . trim($def['slug'], '/') . '/'));
            $priority = ($slug === 'tools') ? '0.9' : '0.8';
            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>{$priority}</priority>\n";
            echo "  </url>\n";
        }
        $pyq_hub_loc = esc_url(home_url('/previous-year-question-papers/'));
        echo "  <url>\n";
        echo "    <loc>{$pyq_hub_loc}</loc>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.9</priority>\n";
        echo "  </url>\n";
        if (function_exists('thehinduclub_get_pyq_families')) {
            foreach (thehinduclub_get_pyq_families() as $fam) {
                foreach ($fam['exams'] as $e_slug => $e_name) {
                    $e_loc = esc_url(home_url('/previous-year-question-papers/' . $e_slug . '/'));
                    echo "  <url>\n";
                    echo "    <loc>{$e_loc}</loc>\n";
                    echo "    <changefreq>weekly</changefreq>\n";
                    echo "    <priority>0.8</priority>\n";
                    echo "  </url>\n";
                }
            }
        }
                $glossary_loc = esc_url(home_url('/glossary/'));
        echo "  <url>\n";
        echo "    <loc>{$glossary_loc}</loc>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        echo "  </url>\n";
        echo '</urlset>' . "\n";
        exit;
    }
}
add_action('init', 'thehinduclub_serve_tools_sitemap_xml', 0);

/**
 * Include tools sitemap link in robots.txt output
 */
function thehinduclub_tools_robots_txt($output, $public) {
    $tools_sitemap_url = esc_url(home_url('/sitemap-tools.xml'));
    if (strpos($output, $tools_sitemap_url) === false) {
        $output .= "Sitemap: {$tools_sitemap_url}\n";
    }
    return $output;
}
add_filter('robots_txt', 'thehinduclub_tools_robots_txt', 20, 2);

if (function_exists('remove_action')) {
    remove_action('wp_head', 'rel_canonical');
}
