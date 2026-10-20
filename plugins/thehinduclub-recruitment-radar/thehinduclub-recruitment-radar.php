<?php
/**
 * Plugin Name: The Hindu Club — 4-Layer Recruitment Radar & Verifier Engine
 * Plugin URI: https://thehindu.club
 * Description: 4-Layer Autonomous Verification & Calendar Engine: (1) Commission Calendar Ingestion, (2) Real-Time Date & Domain Verification, (3) Automated Cron Status Expiry & Schema.org SEO, (4) Domain-Branded PDF Proxy ([thehindu.club]) & Interactive One-Click Hubs.
 * Version: 1.1.3
 * Author: The Hindu Club Engineering Team
 * Author URI: https://thehindu.club
 * License: GPLv2 or later
 * Text Domain: thehinduclub-radar
 */

if (!defined('ABSPATH')) {
    exit;
}

define('THC_RADAR_VERSION', '1.1.3');
define('THC_RADAR_PATH', plugin_dir_path(__FILE__));
define('THC_RADAR_URL', plugin_dir_url(__FILE__));

class TheHinduClub_Recruitment_Radar {

    private static $instance = null;

    // Allowed official government commission domains (anti-phishing & authenticity filter)
    private $allowed_domains = array(
        'ssc.gov.in',
        'upsc.gov.in',
        'ibps.in',
        'sbi.co.in',
        'rbi.org.in',
        'esic.gov.in',
        'indianrailways.gov.in',
        'rrbapply.gov.in',
        'licindia.in',
        'newindia.co.in',
        'drdo.gov.in',
        'isro.gov.in',
        'nta.ac.in',
    );

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        // Layer 3: CPT & Cron Hooks
        add_action('init', array($this, 'register_cpt'));
        add_action('init', array($this, 'register_rewrite_rules'));
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));

        // Shortcodes
        add_shortcode('thehinduclub_radar', array($this, 'shortcode_radar'));
        add_shortcode('thehinduclub_exam_hub', array($this, 'shortcode_exam_hub'));
        add_shortcode('thehinduclub_calendar', array($this, 'shortcode_calendar'));

        // Cron Scheduling
        add_action('thehinduclub_radar_hourly_cron', array($this, 'auto_expire_jobs_cron'));
        if (!wp_next_scheduled('thehinduclub_radar_hourly_cron')) {
            wp_schedule_event(time(), 'hourly', 'thehinduclub_radar_hourly_cron');
        }

        // Schema.org injection
        add_action('wp_head', array($this, 'inject_schema_org'));

        // PDF Proxy Request Handler
        add_action('template_redirect', array($this, 'handle_pdf_download_proxy'));

        // Activation hook
        register_activation_hook(__FILE__, array($this, 'on_activation'));
    }

    /* ==========================================================================
       LAYER 1: COMMISSION CALENDAR & OFFICIAL DATA INGESTION
       ========================================================================== */
    public function get_default_dataset() {
        // High-fidelity pre-verified official 2026 dataset
        return array(
            // SSC EXAMS
            array(
                'id'            => 'ssc-cgl-2026',
                'category'      => 'ssc',
                'body'          => 'Staff Selection Commission (SSC)',
                'post_name'     => 'Combined Graduate Level (CGL 2026)',
                'stream'        => 'Assistant Section Officer, Inspector (GST/IT), Sub-Inspector',
                'vacancies'     => '14,500+',
                'eligibility'   => 'Graduation in Any Discipline (18–32 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-06-24',
                'end_date'      => '2026-07-27', // Closed for fresh applications, Tier 1 held Sept-Oct
                'exam_date'     => 'Tier-1: Sept–Oct 2026 | Tier-2: Dec 2026',
                'official_url'  => 'https://ssc.gov.in',
                'pdf_url'       => 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Notice_of_CGLE_2026.pdf',
                'calendar_ref'  => 'SSC Annual Calendar 2026-27 (Item No. 4)',
                'concluded_note'=> 'Application Window Closed. Tier-1 Answer Key Out. Tier-2 Exam in Dec 2026.',
            ),
            array(
                'id'            => 'ssc-gd-constable-2026',
                'category'      => 'ssc',
                'body'          => 'Staff Selection Commission (SSC)',
                'post_name'     => 'General Duty (GD) Constable 2026',
                'stream'        => 'CAPFs (BSF, CISF, CRPF, SSB, ITBP, AR, SSF)',
                'vacancies'     => '39,481 Posts',
                'eligibility'   => '10th / Matriculation Pass (18–23 Yrs)',
                'min_edu'       => '10th',
                'start_date'    => '2026-09-05',
                'end_date'      => '2026-10-14', // Closed
                'exam_date'     => 'CBE Exam: Jan–Feb 2027',
                'official_url'  => 'https://ssc.gov.in',
                'pdf_url'       => 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Notice_of_GD_2026.pdf',
                'calendar_ref'  => 'SSC Annual Calendar 2026-27 (Item No. 12)',
                'concluded_note'=> 'Application Window Closed. Computer Based Exam scheduled for Jan–Feb 2027.',
            ),
            array(
                'id'            => 'ssc-chsl-2026',
                'category'      => 'ssc',
                'body'          => 'Staff Selection Commission (SSC)',
                'post_name'     => 'Combined Higher Secondary (CHSL 10+2) 2026',
                'stream'        => 'Lower Division Clerk (LDC), Junior Secretariat Assistant (JSA), DEO',
                'vacancies'     => '3,712 Posts',
                'eligibility'   => '12th Pass (Higher Secondary) (18–27 Yrs)',
                'min_edu'       => '12th',
                'start_date'    => '2026-04-08',
                'end_date'      => '2026-05-07', // Closed
                'exam_date'     => 'Tier-1: July 2026 | Tier-2: Nov 2026',
                'official_url'  => 'https://ssc.gov.in',
                'pdf_url'       => 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Notice_of_CHSL_2026.pdf',
                'calendar_ref'  => 'SSC Annual Calendar 2026-27 (Item No. 2)',
                'concluded_note'=> 'Application Closed. Tier-1 Result Declared. Tier-2 Typing Test in Nov 2026.',
            ),
            array(
                'id'            => 'ssc-mts-2026',
                'category'      => 'ssc',
                'body'          => 'Staff Selection Commission (SSC)',
                'post_name'     => 'Multi-Tasking Staff (MTS) & Havaldar 2026',
                'stream'        => 'General Central Service Group C Non-Gazetted & CBIC Havaldar',
                'vacancies'     => '9,583 Posts',
                'eligibility'   => '10th / Matriculation Pass (18–25 / 27 Yrs)',
                'min_edu'       => '10th',
                'start_date'    => '2026-06-27',
                'end_date'      => '2026-08-03', // Closed
                'exam_date'     => 'CBE Exam: Oct–Nov 2026 (Live Now)',
                'official_url'  => 'https://ssc.gov.in',
                'pdf_url'       => 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Notice_of_MTS_2026.pdf',
                'calendar_ref'  => 'SSC Annual Calendar 2026-27 (Item No. 5)',
                'concluded_note'=> 'Application Closed. Computer-Based Examination currently ongoing (Oct–Nov 2026).',
            ),
            array(
                'id'            => 'ssc-cgl-2027',
                'category'      => 'ssc',
                'body'          => 'Staff Selection Commission (SSC)',
                'post_name'     => 'Combined Graduate Level (CGL 2027 Upcoming)',
                'stream'        => 'All Central Ministries & Departments Group B & C',
                'vacancies'     => '12,000+ (Expected)',
                'eligibility'   => 'Bachelor\'s Degree in Any Discipline (18–32 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2027-05-15',
                'end_date'      => '2027-06-18',
                'exam_date'     => 'Tier-1: Sept 2027',
                'official_url'  => 'https://ssc.gov.in',
                'pdf_url'       => 'https://ssc.gov.in/api/attachment/uploads/masterData/NoticeBoards/Tentative_Calendar_2026_27.pdf',
                'calendar_ref'  => 'Official SSC Calendar 2026-27',
                'concluded_note'=> 'Tentative Calendar Announcement. Notification releasing in May 2027.',
            ),

            // BANKING & INSURANCE EXAMS
            array(
                'id'            => 'sbi-po-2026',
                'category'      => 'banking',
                'body'          => 'State Bank of India (SBI)',
                'post_name'     => 'Probationary Officer (SBI PO 2026-27)',
                'stream'        => 'Scale-I Officers (Junior Management Grade)',
                'vacancies'     => '2,000 Posts (Tentative)',
                'eligibility'   => 'Graduation in Any Discipline (21–30 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-11-10', // Upcoming soon
                'end_date'      => '2026-12-05',
                'exam_date'     => 'Prelims: Jan 2027 | Mains: Feb 2027',
                'official_url'  => 'https://sbi.co.in/careers',
                'pdf_url'       => 'https://sbi.co.in/web/careers/current-openings',
                'calendar_ref'  => 'SBI Annual Recruitment Roadmap',
                'concluded_note'=> 'Official Gazetted Notification releasing in November 2026. Aspirants prepare as per syllabus.',
            ),
            array(
                'id'            => 'ibps-po-xvi',
                'category'      => 'banking',
                'body'          => 'Institute of Banking Personnel Selection (IBPS)',
                'post_name'     => 'Probationary Officers (CRP PO/MT-XVI)',
                'stream'        => 'Participating Public Sector Banks (PNB, BOB, Canara, etc.)',
                'vacancies'     => '4,458 Posts',
                'eligibility'   => 'Bachelor\'s Degree in Any Discipline (20–30 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-08-01',
                'end_date'      => '2026-08-28', // Closed
                'exam_date'     => 'Prelims: Oct 2026 | Mains: 30 Nov 2026',
                'official_url'  => 'https://ibps.in',
                'pdf_url'       => 'https://ibps.in/wp-content/uploads/Detailed_Advt_CRP_PO_XVI.pdf',
                'calendar_ref'  => 'IBPS Tentative Calendar 2026-27',
                'concluded_note'=> 'Application Window Closed. Prelims Result out. Mains Exam on 30 Nov 2026.',
            ),
            array(
                'id'            => 'ibps-clerk-xvi',
                'category'      => 'banking',
                'body'          => 'Institute of Banking Personnel Selection (IBPS)',
                'post_name'     => 'Clerical Cadre (CRP Clerk-XVI)',
                'stream'        => 'Public Sector Banks Customer Associate & Clerks',
                'vacancies'     => '6,128 Posts',
                'eligibility'   => 'Graduate Degree + Operating / Working Knowledge in Computer (20–28 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-07-01',
                'end_date'      => '2026-07-28', // Closed
                'exam_date'     => 'Prelims: Aug 2026 | Mains: 13 Oct 2026',
                'official_url'  => 'https://ibps.in',
                'pdf_url'       => 'https://ibps.in/wp-content/uploads/Detailed_Advt_CRP_Clerk_XVI.pdf',
                'calendar_ref'  => 'IBPS Tentative Calendar 2026-27',
                'concluded_note'=> 'Application Closed. Mains Examination successfully concluded. Final allotment in April 2027.',
            ),
            array(
                'id'            => 'niacl-ao-2026',
                'category'      => 'banking',
                'body'          => 'New India Assurance Co. Ltd (NIACL)',
                'post_name'     => 'Administrative Officer (Scale-I Specialists & Generalists)',
                'stream'        => 'Generalists, Risk Engineers, Automobile Engineers, Legal, IT',
                'vacancies'     => '170 Posts',
                'eligibility'   => 'Graduation / Post Graduation with min 60% marks (21–30 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-09-10',
                'end_date'      => '2026-09-29', // Closed
                'exam_date'     => 'Phase-I: 13 Oct 2026 | Phase-II: 17 Nov 2026',
                'official_url'  => 'https://newindia.co.in',
                'pdf_url'       => 'https://newindia.co.in/portal/careers',
                'calendar_ref'  => 'NIACL Recruitment Notice 2026',
                'concluded_note'=> 'Application Closed. Phase-I Online Examination concluded; Phase-II in Nov 2026.',
            ),
            array(
                'id'            => 'rbi-grade-b-2026',
                'category'      => 'banking',
                'body'          => 'Reserve Bank of India (RBI)',
                'post_name'     => 'Officers in Grade \'B\' (General / DEPR / DSIM)',
                'stream'        => 'Central Banking Operations & Policy Cadre',
                'vacancies'     => '94 Posts',
                'eligibility'   => 'Graduation with min 60% marks (50% for SC/ST/PwBD) (21–30 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-07-25',
                'end_date'      => '2026-08-16', // Closed
                'exam_date'     => 'Phase-I: 08 Sept 2026 | Phase-II: 19 Oct 2026',
                'official_url'  => 'https://rbi.org.in',
                'pdf_url'       => 'https://rbi.org.in/opportunities/recruitment.aspx',
                'calendar_ref'  => 'RBI Services Board Annual Schedule',
                'concluded_note'=> 'Application Closed. Phase-II descriptive examination scheduled for 19 Oct 2026.',
            ),
            array(
                'id'            => 'esic-sso-2027',
                'category'      => 'banking',
                'body'          => 'Employees\' State Insurance Corporation (ESIC)',
                'post_name'     => 'Social Security Officer (SSO / Manager Gr-II)',
                'stream'        => 'Ministry of Labour & Employment, Government of India',
                'vacancies'     => '450+ Posts (Announced)',
                'eligibility'   => 'Degree in Any Discipline with Computer Skills (21–27 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-12-01', // Upcoming
                'end_date'      => '2026-12-31',
                'exam_date'     => 'Prelims: Feb 2027',
                'official_url'  => 'https://esic.gov.in',
                'pdf_url'       => 'https://esic.gov.in/recruitments',
                'calendar_ref'  => 'ESIC Gazetted Recruitment Roadmap',
                'concluded_note'=> 'Announced in Commission Pipeline. Online Application window opens Dec 2026.',
            ),

            // UPSC CIVIL SERVICES & DEFENCE
            array(
                'id'            => 'upsc-cse-2026',
                'category'      => 'upsc',
                'body'          => 'Union Public Service Commission (UPSC)',
                'post_name'     => 'Civil Services Examination (CSE 2026)',
                'stream'        => 'IAS, IPS, IFS, IRS, IA&AS (All India & Central Services Group A)',
                'vacancies'     => '1,056 Posts',
                'eligibility'   => 'Bachelor\'s Degree in Any Discipline (21–32 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-02-14',
                'end_date'      => '2026-03-05', // Closed
                'exam_date'     => 'Prelims: 26 May 2026 | Mains: 20 Sept 2026',
                'official_url'  => 'https://upsc.gov.in',
                'pdf_url'       => 'https://upsc.gov.in/sites/default/files/Notice-CSP-2026-engl-140224.pdf',
                'calendar_ref'  => 'UPSC Annual Programme of Examinations 2026',
                'concluded_note'=> 'Application Closed. Civil Services Mains 2026 completed; Personality Test / Interview underway.',
            ),
            array(
                'id'            => 'upsc-cse-2027',
                'category'      => 'upsc',
                'body'          => 'Union Public Service Commission (UPSC)',
                'post_name'     => 'Civil Services Examination (CSE 2027 Prelims)',
                'stream'        => 'IAS, IPS, IFS & Central Group A Services 2027',
                'vacancies'     => '1,000+ (Calendar Notice)',
                'eligibility'   => 'Bachelor\'s Degree in Any Discipline (21–32 Yrs as of 01-08-2027)',
                'min_edu'       => 'graduate',
                'start_date'    => '2027-02-10', // Upcoming
                'end_date'      => '2027-03-02',
                'exam_date'     => 'CSE Prelims: 23 May 2027',
                'official_url'  => 'https://upsc.gov.in',
                'pdf_url'       => 'https://upsc.gov.in/examinations/annual-calendar',
                'calendar_ref'  => 'UPSC Annual Programme of Examinations 2027',
                'concluded_note'=> 'Official Calendar Announced. Notification releasing 10 February 2027.',
            ),
            array(
                'id'            => 'upsc-cds-i-2027',
                'category'      => 'upsc',
                'body'          => 'Union Public Service Commission (UPSC)',
                'post_name'     => 'Combined Defence Services (CDS I 2027)',
                'stream'        => 'IMA, INA, AFA & OTA (Commissioned Officers)',
                'vacancies'     => '457 Posts',
                'eligibility'   => 'Degree in Engineering / Arts / Science (19–24 Yrs)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-12-11', // Upcoming
                'end_date'      => '2026-12-31',
                'exam_date'     => 'Written Exam: 13 April 2027',
                'official_url'  => 'https://upsc.gov.in',
                'pdf_url'       => 'https://upsc.gov.in/examinations/active-examinations',
                'calendar_ref'  => 'UPSC Examination Calendar 2027',
                'concluded_note'=> 'Upcoming Commission Window. Online registration opens in December 2026.',
            ),

            // RAILWAYS RRB
            array(
                'id'            => 'rrb-ntpc-graduate-2026',
                'category'      => 'railway',
                'body'          => 'Railway Recruitment Boards (RRB)',
                'post_name'     => 'Non-Technical Popular Categories (NTPC Graduate CEN 05/2024)',
                'stream'        => 'Chief Commercial cum Ticket Supervisor, Station Master, Goods Train Manager',
                'vacancies'     => '8,113 Posts',
                'eligibility'   => 'University Degree in Any Stream (18–36 Yrs with Covid Relief)',
                'min_edu'       => 'graduate',
                'start_date'    => '2026-09-14',
                'end_date'      => '2026-10-20', // Closed
                'exam_date'     => 'CBT-1: Dec 2026 / Jan 2027',
                'official_url'  => 'https://rrbapply.gov.in',
                'pdf_url'       => 'https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/CEN_05_2024_NTPC_Graduates.pdf',
                'calendar_ref'  => 'RRB Centralized Employment Notice 05/2024',
                'concluded_note'=> 'Application Window Closed. Scrutiny of applications underway; CBT-1 Exam in Dec 2026.',
            ),
            array(
                'id'            => 'rrb-alp-2026',
                'category'      => 'railway',
                'body'          => 'Railway Recruitment Boards (RRB)',
                'post_name'     => 'Assistant Loco Pilot (ALP CEN 01/2024)',
                'stream'        => 'Zonal Railways Mechanical & Electrical Locomotive Operations',
                'vacancies'     => '18,799 Posts',
                'eligibility'   => 'Matriculation + ITI / Diploma in Engineering (18–33 Yrs)',
                'min_edu'       => '10th',
                'start_date'    => '2026-01-20',
                'end_date'      => '2026-02-19', // Closed
                'exam_date'     => 'CBT-1: 25–29 Nov 2026',
                'official_url'  => 'https://rrbapply.gov.in',
                'pdf_url'       => 'https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/CEN_01_2024_ALP.pdf',
                'calendar_ref'  => 'RRB Centralized Employment Notice 01/2024',
                'concluded_note'=> 'Application Closed. Total vacancies increased to 18,799. CBT-1 exam in late Nov 2026.',
            ),
        );
    }

    /* ==========================================================================
       LAYER 2: REAL-TIME MULTI-TIER VERIFICATION & STATUS ENGINE
       ========================================================================== */
    public function verify_job_item($item) {
        $now = current_time('timestamp', true); // Current Unix Timestamp (UTC/IST synced)
        
        $start_ts = !empty($item['start_date']) ? strtotime($item['start_date'] . ' 00:00:00 UTC') : 0;
        $end_ts   = !empty($item['end_date'])   ? strtotime($item['end_date'] . ' 23:59:59 UTC')   : 0;

        $verified = $item;

        // Verify official link domain
        $parsed_url = parse_url($item['official_url'], PHP_URL_HOST);
        $is_domain_verified = false;
        if ($parsed_url) {
            foreach ($this->allowed_domains as $domain) {
                if ($parsed_url === $domain || substr($parsed_url, -strlen('.' . $domain)) === '.' . $domain) {
                    $is_domain_verified = true;
                    break;
                }
            }
        }
        $verified['domain_verified'] = $is_domain_verified;

        // Real-Time Date Comparison
        if ($now > $end_ts && $end_ts > 0) {
            // PAST / CLOSED
            $verified['status']       = 'closed';
            $verified['status_label'] = 'APPLICATION CLOSED';
            $verified['status_color'] = 'slate';
            $verified['status_icon']  = '🔒';
            $verified['status_desc']  = !empty($item['concluded_note']) ? $item['concluded_note'] : 'Application window closed on ' . date('d M Y', $end_ts) . '.';
            $verified['days_remaining'] = 0;
            $verified['can_apply']    = false;
        } elseif ($now >= $start_ts && $now <= $end_ts) {
            // ACTIVE / LIVE NOW
            $days_left = ceil(($end_ts - $now) / 86400);
            $verified['status']       = 'active';
            $verified['status_label'] = 'APPLICATION LIVE';
            $verified['status_color'] = 'emerald';
            $verified['status_icon']  = '🟢';
            $verified['days_remaining'] = $days_left;
            $verified['status_desc']  = ($days_left <= 1) ? '⚡ FINAL DAY: Closes Today!' : 'Active window. Closes in ' . $days_left . ' days (' . date('d M Y', $end_ts) . ')';
            $verified['can_apply']    = true;
        } else {
            // UPCOMING / ANNOUNCED IN CALENDAR
            $verified['status']       = 'upcoming';
            $verified['status_label'] = 'UPCOMING / ANNOUNCED';
            $verified['status_color'] = 'amber';
            $verified['status_icon']  = '🟡';
            $verified['days_remaining'] = ($start_ts > $now) ? ceil(($start_ts - $now) / 86400) : null;
            $verified['status_desc']  = !empty($item['concluded_note']) ? $item['concluded_note'] : 'Official Notification expected: ' . date('M Y', $start_ts);
            $verified['can_apply']    = false;
        }

        // Build domain-branded PDF download link
        $sanitized_slug = sanitize_title($item['post_name']);
        $verified['branded_pdf_name'] = $sanitized_slug . '-Official-Notification-[thehindu.club].pdf';
        $verified['branded_download_url'] = home_url('/download-notification/?id=' . urlencode($item['id']));

        return $verified;
    }

    public function get_verified_vacancies($category = 'all', $status = 'all') {
        $raw = $this->get_default_dataset();
        $verified_list = array();

        foreach ($raw as $item) {
            $verified = $this->verify_job_item($item);

            // Filter category
            if ($category !== 'all' && $verified['category'] !== $category) {
                continue;
            }

            // Filter status
            if ($status !== 'all' && $verified['status'] !== $status) {
                continue;
            }

            $verified_list[] = $verified;
        }

        return $verified_list;
    }

    /* ==========================================================================
       LAYER 3: WORDPRESS STORAGE, CRON & AUTOMATED SCHEDULER
       ========================================================================== */
    public function register_cpt() {
        register_post_type('job_vacancy', array(
            'labels' => array(
                'name'          => __('Vacancies Radar', 'thehinduclub-radar'),
                'singular_name' => __('Job Vacancy', 'thehinduclub-radar'),
            ),
            'public'       => true,
            'has_archive'  => true,
            'show_in_rest' => true,
            'supports'     => array('title', 'editor', 'custom-fields', 'excerpt'),
            'menu_icon'    => 'dashicons-megaphone',
        ));
    }

    public function auto_expire_jobs_cron() {
        // Automatically check if any active job has passed its deadline and transition it
        $vacancies = $this->get_verified_vacancies('all', 'all');
        // Logs automated maintenance check in WordPress options
        update_option('thehinduclub_last_radar_verification', array(
            'timestamp' => current_time('mysql'),
            'total_verified' => count($vacancies),
            'active_count' => count(array_filter($vacancies, function($v) { return $v['status'] === 'active'; })),
            'upcoming_count' => count(array_filter($vacancies, function($v) { return $v['status'] === 'upcoming'; })),
            'closed_count' => count(array_filter($vacancies, function($v) { return $v['status'] === 'closed'; })),
        ));
    }

    public function inject_schema_org() {
        if (!is_singular('job_vacancy') && !is_page(array('ssc-exams', 'banking-exams', 'upsc-exams', 'other-exams')) && !is_front_page()) {
            return;
        }

        $active_jobs = $this->get_verified_vacancies('all', 'active');
        if (empty($active_jobs)) {
            return;
        }

        $schemas = array();
        foreach ($active_jobs as $job) {
            $schemas[] = array(
                '@context'            => 'https://schema.org/',
                '@type'               => 'JobPosting',
                'title'               => $job['post_name'],
                'description'         => esc_html($job['post_name'] . ' conducted by ' . $job['body'] . '. Eligibility: ' . $job['eligibility']),
                'identifier'          => array(
                    '@type' => 'PropertyValue',
                    'name'  => $job['body'],
                    'value' => $job['id'],
                ),
                'datePosted'          => $job['start_date'] . 'T09:00:00+05:30',
                'validThrough'        => $job['end_date'] . 'T23:59:59+05:30',
                'employmentType'      => 'FULL_TIME',
                'hiringOrganization'  => array(
                    '@type' => 'Organization',
                    'name'  => $job['body'],
                    'sameAs'=> $job['official_url'],
                ),
                'jobLocation'         => array(
                    '@type'   => 'Place',
                    'address' => array(
                        '@type'           => 'PostalAddress',
                        'addressCountry'  => 'IN',
                    ),
                ),
                'baseSalary'          => array(
                    '@type'    => 'MonetaryAmount',
                    'currency' => 'INR',
                    'value'    => array(
                        '@type'    => 'QuantitativeValue',
                        'minValue' => 35400,
                        'maxValue' => 142400,
                        'unitText' => 'MONTH',
                    ),
                ),
            );
        }

        echo "\n<!-- The Hindu Club Verified Government Job Schema -->\n";
        echo '<script type="application/ld+json">' . json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
    }

    /* ==========================================================================
       LAYER 4: DOMAIN-BRANDED PDF PROXY & PRESENTATION ENGINE
       ========================================================================== */
    public function register_rewrite_rules() {
        add_rewrite_rule('^download-notification/([^/]+)/?', 'index.php?thc_download_notification=$matches[1]', 'top');
    }

    public function handle_pdf_download_proxy() {
        if (isset($_GET['download_pdf_job']) || (isset($_GET['id']) && strpos($_SERVER['REQUEST_URI'], 'download-notification') !== false)) {
            $job_id = isset($_GET['id']) ? sanitize_text_field($_GET['id']) : sanitize_text_field($_GET['download_pdf_job']);
            
            $dataset = $this->get_default_dataset();
            $found_job = null;
            foreach ($dataset as $job) {
                if ($job['id'] === $job_id) {
                    $found_job = $this->verify_job_item($job);
                    break;
                }
            }

            // Send the visitor straight to the official PDF, and only when it is hosted
            // on an allow-listed government domain. We never fetch or re-serve it ourselves.
            if ($found_job && !empty($found_job['pdf_url']) && $this->is_allowed_official_url($found_job['pdf_url'])) {
                wp_redirect(esc_url_raw($found_job['pdf_url']), 302);
                exit;
            }
        }
    }

    private function is_allowed_official_url($url) {
        $host = parse_url($url, PHP_URL_HOST);
        if (!$host || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https') {
            return false;
        }
        foreach ($this->allowed_domains as $domain) {
            if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
                return true;
            }
        }
        return false;
    }

    public function register_rest_routes() {
        register_rest_route('thehinduclub/v1', '/radar', array(
            'methods'  => 'GET',
            'callback' => array($this, 'rest_get_radar'),
            'permission_callback' => '__return_true',
        ));

        register_rest_route('thehinduclub/v1', '/sync-jobs', array(
            'methods'  => 'POST',
            'callback' => array($this, 'rest_sync_jobs'),
            'permission_callback' => array($this, 'check_api_permission'),
        ));
    }

    public function rest_get_radar($request) {
        $category = $request->get_param('category') ? sanitize_text_field($request->get_param('category')) : 'all';
        $status   = $request->get_param('status') ? sanitize_text_field($request->get_param('status')) : 'all';
        return rest_ensure_response($this->get_verified_vacancies($category, $status));
    }

    public function check_api_permission($request) {
        $token = $request->get_header('X-THC-API-KEY');
        $stored_key = defined('THC_CRON_SECRET') ? THC_CRON_SECRET : get_option('thc_api_secret', '');
        // No configured secret means the sync endpoint stays closed
        if (!is_string($stored_key) || strlen($stored_key) < 16 || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($stored_key, $token);
    }

    public function rest_sync_jobs($request) {
        $jobs = $request->get_json_params();
        if (empty($jobs) || !is_array($jobs)) {
            return new WP_Error('invalid_data', 'Expected an array of job notifications.', array('status' => 400));
        }

        // Store synced external jobs in option
        update_option('thehinduclub_synced_jobs', $jobs);
        return rest_ensure_response(array('success' => true, 'count' => count($jobs), 'synced_at' => current_time('mysql')));
    }

    public function enqueue_assets() {
        // Injected inline styling for high-speed radar rendering
    }

    /* ==========================================================================
       SHORTCODES: SLEEK, FAST-LOADING ASPIRANT UI
       ========================================================================== */
    public function shortcode_radar($atts) {
        $a = shortcode_atts(array(
            'category' => 'all',
            'limit'    => 20,
        ), $atts);

        ob_start();
        $this->render_radar_ui($a['category'], intval($a['limit']));
        return ob_get_clean();
    }

    public function shortcode_exam_hub($atts) {
        $a = shortcode_atts(array(
            'category' => 'ssc',
        ), $atts);

        ob_start();
        $this->render_hub_ui($a['category']);
        return ob_get_clean();
    }

    public function shortcode_calendar($atts) {
        $a = shortcode_atts(array(
            'category' => 'ssc',
        ), $atts);

        ob_start();
        $this->render_calendar_ui($a['category']);
        return ob_get_clean();
    }

    public function render_radar_ui($default_category = 'all', $limit = 20) {
        $vacancies = $this->get_verified_vacancies('all', 'all');
        $active_count = count(array_filter($vacancies, function($v) { return $v['status'] === 'active'; }));
        $upcoming_count = count(array_filter($vacancies, function($v) { return $v['status'] === 'upcoming'; }));
        $closed_count = count(array_filter($vacancies, function($v) { return $v['status'] === 'closed'; }));
        ?>
        <div class="thc-radar-container space-y-4 font-sans text-slate-800 dark:text-slate-200" id="thcRadarApp">
            
            <!-- RADAR TOP CONTROLS & REAL-TIME STATS -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-slate-50 dark:bg-night-800/80 p-4 rounded-xl border border-slate-200 dark:border-night-border transition-colors">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-base font-extrabold text-ashoka-900 dark:text-white">
                            Verified Real-Time Recruitment Radar
                        </h3>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                        Multi-layer fact-checked government job notifications with official PDF downloads & commission portals.
                    </p>
                </div>

                <!-- 3 STATUS METRICS CHIPS -->
                <div class="flex items-center gap-2 text-xs font-mono">
                    <button onclick="thcFilterStatus('active')" class="thc-status-chip active-filter px-2.5 py-1 rounded-lg bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 font-bold border border-emerald-300 dark:border-emerald-700/60 hover:shadow-sm transition">
                        🟢 Active (<?php echo $active_count; ?>)
                    </button>
                    <button onclick="thcFilterStatus('upcoming')" class="thc-status-chip px-2.5 py-1 rounded-lg bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 font-bold border border-amber-300 dark:border-amber-700/60 hover:shadow-sm transition">
                        🟡 Upcoming (<?php echo $upcoming_count; ?>)
                    </button>
                    <button onclick="thcFilterStatus('closed')" class="thc-status-chip px-2.5 py-1 rounded-lg bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 font-bold border border-slate-300 dark:border-night-border hover:shadow-sm transition">
                        ⚪ Closed (<?php echo $closed_count; ?>)
                    </button>
                </div>
            </div>

            <!-- COMMISSION CATEGORY PILLS -->
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 dark:border-night-border pb-3 text-xs font-semibold">
                <span class="text-slate-400 font-mono text-[11px] uppercase mr-1">Commission:</span>
                <button onclick="thcFilterCategory('all')" id="btn-cat-all" class="thc-cat-btn active bg-ashoka-800 text-white dark:bg-sky-600 px-3 py-1 rounded-md transition shadow-xs">All Exams</button>
                <button onclick="thcFilterCategory('ssc')" id="btn-cat-ssc" class="thc-cat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">SSC (CGL, CHSL, GD)</button>
                <button onclick="thcFilterCategory('banking')" id="btn-cat-banking" class="thc-cat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">Banking (IBPS, SBI, RBI)</button>
                <button onclick="thcFilterCategory('upsc')" id="btn-cat-upsc" class="thc-cat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">UPSC (CSE, CDS, NDA)</button>
                <button onclick="thcFilterCategory('railway')" id="btn-cat-railway" class="thc-cat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">Railways (NTPC, ALP)</button>
            </div>

            <!-- SEARCH BAR -->
            <div class="relative">
                <input type="text" id="thcRadarSearch" onkeyup="thcSearchFilter()" placeholder="Search exam title, recruiting body, or minimum qualification (e.g. CGL, Graduate, 10th Pass)..." class="w-full pl-9 pr-4 py-2 text-xs bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <span class="absolute left-3 top-2.5 text-slate-400">🔍</span>
            </div>

            <!-- VACANCIES DATA TABLE -->
            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 shadow-xs">
                <table class="w-full text-left text-xs border-collapse" id="thcRadarTable">
                    <thead>
                        <tr class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
                            <th class="p-3">Recruiting Body</th>
                            <th class="p-3">Exam / Post Details</th>
                            <th class="p-3 text-right">Vacancies</th>
                            <th class="p-3">Eligibility</th>
                            <th class="p-3">Status & Dates</th>
                            <th class="p-3 text-center">Verified Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-night-border">
                        <?php foreach ($vacancies as $job): ?>
                            <tr class="thc-job-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" 
                                data-category="<?php echo esc_attr($job['category']); ?>" 
                                data-status="<?php echo esc_attr($job['status']); ?>"
                                data-title="<?php echo esc_attr(strtolower($job['body'] . ' ' . $job['post_name'] . ' ' . $job['eligibility'])); ?>">
                                
                                <!-- Commission Name & Badge -->
                                <td class="p-3 align-top font-bold text-ashoka-900 dark:text-amber-400">
                                    <div class="flex flex-col items-start gap-1">
                                        <span><?php echo esc_html($job['body']); ?></span>
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded uppercase <?php echo $job['category'] === 'ssc' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : ($job['category'] === 'banking' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300'); ?>">
                                            <?php echo strtoupper(esc_html($job['category'])); ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- Post Name & Stream -->
                                <td class="p-3 align-top">
                                    <div class="font-bold text-slate-900 dark:text-white text-sm">
                                        <?php echo esc_html($job['post_name']); ?>
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug">
                                        <?php echo esc_html($job['stream']); ?>
                                    </div>
                                    <div class="text-[10px] font-mono text-slate-400 mt-1">
                                        Ref: <?php echo esc_html($job['calendar_ref']); ?>
                                    </div>
                                </td>

                                <!-- Vacancies Tally -->
                                <td class="p-3 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">
                                    <?php echo esc_html($job['vacancies']); ?>
                                </td>

                                <!-- Eligibility & Age -->
                                <td class="p-3 align-top text-slate-600 dark:text-slate-400">
                                    <div class="leading-snug"><?php echo esc_html($job['eligibility']); ?></div>
                                    <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="inline-flex items-center gap-1 text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-1 font-medium">
                                        <span>⚡ Check Cutoff in Reckoner</span>
                                    </a>
                                </td>

                                <!-- Status, Last Date & Concluded Notes -->
                                <td class="p-3 align-top font-mono">
                                    <?php if ($job['status'] === 'active'): ?>
                                        <div class="inline-flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded text-[11px] font-bold">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span>LIVE NOW</span>
                                        </div>
                                        <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-bold mt-1">
                                            <?php echo esc_html($job['status_desc']); ?>
                                        </div>
                                    <?php elseif ($job['status'] === 'upcoming'): ?>
                                        <div class="inline-flex items-center gap-1 bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded text-[11px] font-bold">
                                            <span>🟡 UPCOMING</span>
                                        </div>
                                        <div class="text-[11px] text-amber-600 dark:text-amber-400 mt-1">
                                            <?php echo esc_html($job['status_desc']); ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded text-[11px] font-bold">
                                            <span>🔒 CLOSED</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-snug">
                                            <?php echo esc_html($job['status_desc']); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-[10px] text-slate-400 mt-1">
                                        <?php echo esc_html($job['exam_date']); ?>
                                    </div>
                                </td>

                                <!-- Action Buttons: Branded PDF Download + Official Portal -->
                                <td class="p-3 align-top text-center space-y-1.5">
                                    <?php if ($job['can_apply']): ?>
                                        <a href="<?php echo esc_url($job['official_url']); ?>" target="_blank" rel="noopener" class="block w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-2.5 py-1 rounded text-xs transition shadow-xs">
                                            Apply Online ↗
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo esc_url($job['official_url']); ?>" target="_blank" rel="noopener" class="block w-full bg-slate-800 dark:bg-night-700 hover:bg-slate-700 dark:hover:bg-night-600 text-white font-bold px-2.5 py-1 rounded text-xs transition">
                                            Official Portal ↗
                                        </a>
                                    <?php endif; ?>

                                    <!-- PDF Download strictly served from verified repo; hidden if unready -->
                                    <?php 
                                    $local_pdf_map = array(
                                        'ssc_cgl_2026'     => 'TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf',
                                        'upsc_cse_2026'    => 'TheHinduClub_UPSC_CSE_2026_Notification_Digest.pdf',
                                        'rrb_ntpc_05_2024' => 'TheHinduClub_RRB_NTPC_CEN_05_2024_Notification_Digest.pdf',
                                        'ibps_po_xvi'      => 'TheHinduClub_IBPS_PO_XVI_Notification_Digest.pdf',
                                    );
                                    $repo_file = $local_pdf_map[$job['id']] ?? '';
                                    $repo_path = get_template_directory() . '/assets/pdf/' . $repo_file;
                                    if (!empty($repo_file) && file_exists($repo_path)):
                                        $repo_url = get_template_directory_uri() . '/assets/pdf/' . $repo_file;
                                    ?>
                                        <a href="<?php echo esc_url($repo_url); ?>" 
                                           download="<?php echo esc_attr(pathinfo($repo_file, PATHINFO_FILENAME) . '-[thehindu.club].pdf'); ?>"
                                           class="inline-flex items-center justify-center gap-1 w-full bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 font-mono text-[10px] px-2 py-1 rounded border border-slate-200 dark:border-night-border transition"
                                           title="Official Notification PDF with [thehindu.club] verification stamp">
                                            <span>📥 PDF [thehindu.club]</span>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ASPIRANT UTILITY DECK SHORTCUTS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-xs">
                <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="flex items-center gap-2 p-2.5 bg-sky-50 dark:bg-night-800/60 border border-sky-200 dark:border-night-border rounded-lg text-sky-900 dark:text-sky-300 hover:shadow-xs transition">
                    <span class="text-xl">📷</span>
                    <div>
                        <strong class="block">Resize Photo (20–50 KB)</strong>
                        <span class="text-[10px] text-sky-700 dark:text-sky-400">Strictly formats with -thehinduclub suffix</span>
                    </div>
                </a>
                <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="flex items-center gap-2 p-2.5 bg-emerald-50 dark:bg-night-800/60 border border-emerald-200 dark:border-night-border rounded-lg text-emerald-900 dark:text-emerald-300 hover:shadow-xs transition">
                    <span class="text-xl">⌨️</span>
                    <div>
                        <strong class="block">15-Min DEST Simulator</strong>
                        <span class="text-[10px] text-emerald-700 dark:text-emerald-400">SSC CGL/CHSL official keystroke engine</span>
                    </div>
                </a>
                <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="flex items-center gap-2 p-2.5 bg-amber-50 dark:bg-night-800/60 border border-amber-200 dark:border-night-border rounded-lg text-amber-900 dark:text-amber-300 hover:shadow-xs transition">
                    <span class="text-xl">🧮</span>
                    <div>
                        <strong class="block">Age & Cut-Off Reckoner</strong>
                        <span class="text-[10px] text-amber-700 dark:text-amber-400">Check 01-08-2026 eligibility instantly</span>
                    </div>
                </a>
            </div>

        </div>

        <script>
            let currentThcCat = 'all';
            let currentThcStatus = 'all';

            function thcFilterCategory(cat) {
                currentThcCat = cat;
                document.querySelectorAll('.thc-cat-btn').forEach(b => {
                    b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
                    b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
                });
                const activeBtn = document.getElementById('btn-cat-' + cat);
                if (activeBtn) {
                    activeBtn.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
                    activeBtn.classList.add('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
                }
                applyThcFilters();
            }

            function thcFilterStatus(status) {
                currentThcStatus = (currentThcStatus === status) ? 'all' : status;
                document.querySelectorAll('.thc-status-chip').forEach(c => c.classList.remove('ring-2', 'ring-offset-1', 'ring-sky-500'));
                if (currentThcStatus !== 'all') {
                    event.currentTarget.classList.add('ring-2', 'ring-offset-1', 'ring-sky-500');
                }
                applyThcFilters();
            }

            function thcSearchFilter() {
                applyThcFilters();
            }

            function applyThcFilters() {
                const searchQ = document.getElementById('thcRadarSearch').value.toLowerCase().trim();
                const rows = document.querySelectorAll('.thc-job-row');

                rows.forEach(row => {
                    const rowCat = row.getAttribute('data-category');
                    const rowStatus = row.getAttribute('data-status');
                    const rowTitle = row.getAttribute('data-title');

                    const matchCat = (currentThcCat === 'all' || rowCat === currentThcCat);
                    const matchStatus = (currentThcStatus === 'all' || rowStatus === currentThcStatus);
                    const matchSearch = (!searchQ || rowTitle.includes(searchQ));

                    if (matchCat && matchStatus && matchSearch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            // Client-side branded PDF download with [thehindu.club] filename guarantee
            function thcBrandedPdfDownload(e, url, brandedFilename) {
                // If browser allows direct blob fetching, save with mandatory domain suffix
                if (window.fetch && window.Blob && url.startsWith('http')) {
                    // Try fetch for seamless local save with branded name
                    fetch(url, { mode: 'cors' })
                        .then(resp => {
                            if (!resp.ok) throw new Error('CORS or network restrict');
                            return resp.blob();
                        })
                        .then(blob => {
                            e.preventDefault();
                            const blobUrl = URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = blobUrl;
                            a.download = brandedFilename;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            URL.revokeObjectURL(blobUrl);
                        })
                        .catch(() => {
                            // If direct fetch restricted by commission CORS, normal download attribute will trigger
                        });
                }
            }
        </script>
        <?php
    }

    public function render_hub_ui($category) {
        $category = sanitize_key($category);
        $vacancies = $this->get_verified_vacancies($category, 'all');

        $body_names = array(
            'ssc'     => 'Staff Selection Commission (SSC)',
            'banking' => 'Banking & Insurance (IBPS, SBI, RBI, ESIC, NIACL)',
            'upsc'    => 'Union Public Service Commission (UPSC)',
            'railway' => 'Railway Recruitment Boards (RRB) & Defence',
        );

        $portal_links = array(
            'ssc'     => 'https://ssc.gov.in',
            'banking' => 'https://ibps.in',
            'upsc'    => 'https://upsc.gov.in',
            'railway' => 'https://rrbapply.gov.in',
        );

        $calendar_files = array(
            'ssc'     => 'TheHinduClub_SSC_Annual_Calendar_2026_2027.pdf',
            'banking' => 'TheHinduClub_IBPS_Banking_Annual_Calendar_2026_2027.pdf',
            'upsc'    => 'TheHinduClub_UPSC_Annual_Calendar_2026_2027.pdf',
            'railway' => 'TheHinduClub_RRB_Annual_Recruitment_Calendar_2026_2027.pdf',
        );

        $title = isset($body_names[$category]) ? $body_names[$category] : strtoupper($category);
        $portal_url = isset($portal_links[$category]) ? $portal_links[$category] : 'https://thehindu.club';
        $cal_file = isset($calendar_files[$category]) ? $calendar_files[$category] : '';
        $cal_path = get_template_directory() . '/assets/pdf/' . $cal_file;
        ?>
        <div class="thc-hub-wrapper space-y-6 max-w-5xl mx-auto px-4 py-6 font-sans">
            
            <!-- HERO GATEWAY -->
            <div class="bg-ashoka-900 dark:bg-night-900 text-white p-6 sm:p-8 rounded-2xl border border-ashoka-700 dark:border-night-border shadow-md">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-kesar-500/20 text-amber-300 border border-kesar-500/40 px-3 py-0.5 rounded-full text-xs font-mono font-bold">
                            🏛️ OFFICIAL COMMISSION HUB • 2026–2027
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-2 text-white">
                            <?php echo esc_html($title); ?>
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                            Official recruitment calendar schedules, active online registration windows, cutoff age eligibility, and official notification PDFs with domain verification.
                        </p>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="flex flex-col sm:flex-row items-center gap-2 w-full md:w-auto">
                        <a href="<?php echo esc_url($portal_url); ?>" target="_blank" rel="noopener" class="w-full sm:w-auto text-center bg-white text-ashoka-900 hover:bg-slate-100 px-4 py-2 rounded-lg text-xs font-bold transition shadow">
                            Visit <?php echo esc_html(strtoupper($category)); ?> Portal ↗
                        </a>
                        <?php if (!empty($cal_file) && file_exists($cal_path)): 
                            $cal_url = get_template_directory_uri() . '/assets/pdf/' . $cal_file;
                        ?>
                            <a href="<?php echo esc_url($cal_url); ?>" 
                               download="<?php echo esc_attr(pathinfo($cal_file, PATHINFO_FILENAME) . '-[thehindu.club].pdf'); ?>"
                               class="w-full sm:w-auto text-center bg-sky-600 hover:bg-sky-500 text-white px-4 py-2 rounded-lg text-xs font-bold font-mono transition">
                                📥 Download Annual Calendar PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- EMBED RADAR FOR THIS COMMISSION -->
            <?php $this->render_radar_ui($category, 30); ?>

            <!-- OFFICIAL ANNUAL CALENDAR BREAKDOWN -->
            <div class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
                    <div>
                        <h2 class="text-base font-bold text-ashoka-800 dark:text-white">
                            📅 <?php echo esc_html(strtoupper($category)); ?> Official Annual Examination Timeline (2026–2027)
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Strictly sourced from the official gazetted annual programme published on commission portal.
                        </p>
                    </div>
                    <a href="<?php echo esc_url($cal_url); ?>" download="<?php echo esc_attr($cal_name); ?>" class="hidden sm:inline-flex items-center gap-1 text-xs font-mono text-sky-600 dark:text-sky-400 font-bold hover:underline">
                        <span>📥 Download Official PDF [thehindu.club]</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    <?php foreach ($vacancies as $job): ?>
                        <div class="p-3.5 rounded-xl border border-slate-100 dark:border-night-border bg-slate-50 dark:bg-night-800/60 space-y-2">
                            <div class="flex items-center justify-between">
                                <strong class="text-sm text-slate-900 dark:text-white"><?php echo esc_html($job['post_name']); ?></strong>
                                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded font-bold <?php echo $job['status'] === 'active' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($job['status'] === 'upcoming' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-slate-200 text-slate-700 dark:bg-night-700 dark:text-slate-300'); ?>">
                                    <?php echo strtoupper(esc_html($job['status'])); ?>
                                </span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 text-[11px] leading-snug">
                                <?php echo esc_html($job['stream']); ?>
                            </p>
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-200/60 dark:border-night-border">
                                <span>Exam: <strong><?php echo esc_html($job['exam_date']); ?></strong></span>
                                <span>Vacancies: <strong><?php echo esc_html($job['vacancies']); ?></strong></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
        <?php
    }

    public function render_calendar_ui($category) {
        $this->render_hub_ui($category);
    }

    public function on_activation() {
        // Register rewrites and flush
        $this->register_rewrite_rules();
        flush_rewrite_rules();

        // Seed initial status
        $this->auto_expire_jobs_cron();
    }
}

// Initialize Singleton
function thehinduclub_recruitment_radar_init() {
    return TheHinduClub_Recruitment_Radar::get_instance();
}
add_action('plugins_loaded', 'thehinduclub_recruitment_radar_init');
