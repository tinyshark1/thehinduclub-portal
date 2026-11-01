<?php
/**
 * Template Name: Standalone Computer Based Test (CBT) Exam Shell
 * Description: Zero-distraction, full-screen examination environment for mock tests, quizzes, typing, and steno dictation.
 * Strictly self-contained: no site header, footer, navigation, ads, or tracking scripts.
 *
 * @package TheHinduClub
 * @version 2.4.2
 */

// Security & SEO Headers
header('X-Robots-Tag: noindex, nofollow', true);

// Resolve Test Identifier
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$path = trim(parse_url($request_uri, PHP_URL_PATH), '/');
$parts = explode('/', $path);

$test_id = 'ssc-cgl-tier1';
if (isset($parts[1]) && !empty($parts[1])) {
    $test_id = sanitize_key($parts[1]);
} elseif (isset($_GET['test']) && !empty($_GET['test'])) {
    $test_id = sanitize_key($_GET['test']);
}

// Canonical Aliases
if ($test_id === 'cpt' || $test_id === 'computer-proficiency') {
    $test_id = 'cpt-test';
} elseif ($test_id === 'typing' || $test_id === 'dest') {
    $test_id = 'typing-test';
} elseif ($test_id === 'steno' || $test_id === 'dictation') {
    $test_id = 'steno-dictation';
}

// Map Test ID to Metadata & Mode
$test_catalog = array(
    'ssc-cgl-tier1' => array(
        'title'      => 'SSC CGL Tier-I Official All-India Full Mock Test 2026',
        'duration'   => 60, // minutes
        'total_q'    => 25,
        'max_marks'  => 50.00,
        'pos_marks'  => 2.00,
        'neg_marks'  => 0.50,
        'mode'       => 'cbt',
        'sections'   => array('General Intelligence', 'General Awareness', 'Quantitative Aptitude', 'English Comprehension')
    ),
    'upsc-prelims-gs1' => array(
        'title'      => 'UPSC Civil Services Prelims Paper-I (GS) National Mock Test 2026',
        'duration'   => 120,
        'total_q'    => 20,
        'max_marks'  => 40.00,
        'pos_marks'  => 2.00,
        'neg_marks'  => 0.66,
        'mode'       => 'cbt',
        'sections'   => array('Polity & Governance', 'Economy & Development', 'History & Art', 'Environment & Science')
    ),
    'ibps-po-prelims' => array(
        'title'      => 'IBPS PO / SBI PO Prelims Speed & Accuracy Drill 2026',
        'duration'   => 60,
        'total_q'    => 20,
        'max_marks'  => 20.00,
        'pos_marks'  => 1.00,
        'neg_marks'  => 0.25,
        'mode'       => 'cbt',
        'sections'   => array('English Language', 'Quantitative Aptitude', 'Reasoning Ability')
    ),
    'rrb-ntpc-cbt1' => array(
        'title'      => 'RRB NTPC Stage-1 CBT Comprehensive Practice Test 2026',
        'duration'   => 90,
        'total_q'    => 20,
        'max_marks'  => 20.00,
        'pos_marks'  => 1.00,
        'neg_marks'  => 0.33,
        'mode'       => 'cbt',
        'sections'   => array('General Awareness', 'Mathematics', 'General Intelligence')
    ),
    'daily-quiz' => array(
        'title'      => 'Daily Current Affairs & Editorial Mastery Quiz 2026',
        'duration'   => 15,
        'total_q'    => 10,
        'max_marks'  => 20.00,
        'pos_marks'  => 2.00,
        'neg_marks'  => 0.50,
        'mode'       => 'cbt',
        'sections'   => array('Current Affairs & PIB', 'Editorial Concept Drill')
    ),
    'typing-test' => array(
        'title'      => 'Official 15-Minute DEST Typing Speed & Accuracy Simulator',
        'duration'   => 15,
        'total_q'    => 1,
        'max_marks'  => 100,
        'pos_marks'  => 0,
        'neg_marks'  => 0,
        'mode'       => 'typing',
        'sections'   => array('Typing Passage')
    ),
    'steno-dictation' => array(
        'title'      => 'Official Shorthand Dictation & Transcription Simulator (80/100 WPM)',
        'duration'   => 50,
        'total_q'    => 1,
        'max_marks'  => 100,
        'pos_marks'  => 0,
        'neg_marks'  => 0,
        'mode'       => 'steno',
        'sections'   => array('Audio Dictation & Transcription')
    ),
    'cpt-test' => array(
        'title'      => 'Official Computer Proficiency Test (CPT) & CKT Qualifying Simulator',
        'duration'   => 15,
        'total_q'    => 20,
        'max_marks'  => 60.00,
        'pos_marks'  => 3.00,
        'neg_marks'  => 1.00,
        'mode'       => 'cbt',
        'sections'   => array('Computer Basics', 'MS Word & Processing', 'Spreadsheets & Excel', 'Cybersecurity & Networking')
    )
);

$current_test = $test_catalog[$test_id] ?? $test_catalog['ssc-cgl-tier1'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?php echo esc_html($current_test['title']); ?> | Examination Console</title>
  <style>
    /* Reset & Base System Fonts */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px; color: #1e293b; background-color: #f8fafc; -webkit-tap-highlight-color: transparent; }
    
    /* CSS Variables for TCS iON Theme & Palette States */
    :root {
      --cbt-navy: #0f172a;
      --cbt-blue: #1e40af;
      --cbt-blue-hover: #1d4ed8;
      --cbt-header: #1e293b;
      --cbt-bg: #f1f5f9;
      --cbt-border: #cbd5e1;
      
      /* Palette 5 States */
      --pal-unvisited: #94a3b8; /* Grey */
      --pal-not-ans: #ef4444;   /* Red */
      --pal-answered: #10b981;  /* Green */
      --pal-review: #8b5cf6;   /* Purple */
      --pal-ans-review: #7c3aed; /* Purple + Green Indicator */
    }

    /* Top Bar */
    .cbt-top-bar { background-color: var(--cbt-header); color: #ffffff; padding: 10px 16px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #334155; position: sticky; top: 0; z-index: 40; }
    .cbt-top-bar .test-title { font-size: 15px; font-weight: 700; letter-spacing: -0.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 60vw; }
    .cbt-timer-box { background-color: #0f172a; padding: 6px 14px; border-radius: 6px; border: 1px solid #475569; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 15px; font-weight: 700; color: #38bdf8; display: inline-flex; align-items: center; gap: 6px; }

    /* Screen Layouts */
    .screen-container { min-height: 100vh; display: flex; flex-direction: column; }
    .cbt-main-body { flex: 1; display: flex; flex-direction: row; height: calc(100vh - 54px - 56px); overflow: hidden; }

    /* Left/Center Content Area */
    .cbt-content-area { flex: 1; display: flex; flex-direction: column; background: #ffffff; border-right: 1px solid var(--cbt-border); overflow-y: auto; -webkit-overflow-scrolling: touch; }
    
    /* Section Tabs */
    .cbt-section-bar { background-color: #f8fafc; border-bottom: 1px solid var(--cbt-border); padding: 6px 12px; display: flex; gap: 6px; overflow-x: auto; white-space: nowrap; }
    .cbt-sec-tab { padding: 6px 12px; font-size: 12px; font-weight: 600; background: #e2e8f0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; color: #475569; transition: all 0.15s ease; }
    .cbt-sec-tab.active { background: var(--cbt-blue); color: #ffffff; border-color: var(--cbt-blue); }

    /* Question Box */
    .cbt-question-header { padding: 12px 20px; background: #f8fafc; border-bottom: 1px solid var(--cbt-border); display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 700; }
    .cbt-question-body { padding: 24px 20px; flex: 1; overflow-y: auto; font-size: 15px; line-height: 1.6; color: #0f172a; }
    .cbt-question-text { margin-bottom: 20px; font-weight: 600; white-space: pre-wrap; }
    
    /* Options List */
    .cbt-options-list { display: flex; flex-direction: column; gap: 10px; margin-top: 14px; }
    .cbt-option-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-size: 14px; transition: all 0.15s ease; user-select: none; }
    .cbt-option-item:hover { border-color: #94a3b8; background-color: #f8fafc; }
    .cbt-option-item.selected { border-color: var(--cbt-blue); background-color: #eff6ff; font-weight: 600; }
    .cbt-opt-badge { width: 26px; height: 26px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; color: #334155; shrink: 0; }
    .cbt-option-item.selected .cbt-opt-badge { background: var(--cbt-blue); color: #ffffff; }

    /* Bottom Action Toolbar */
    .cbt-bottom-bar { background-color: #ffffff; border-top: 1px solid var(--cbt-border); padding: 10px 16px; display: flex; align-items: center; justify-content: space-between; height: 56px; z-index: 30; }
    .cbt-btn { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid transparent; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 6px; }
    .cbt-btn-primary { background: var(--cbt-blue); color: #ffffff; border-color: var(--cbt-blue); }
    .cbt-btn-primary:hover { background: var(--cbt-blue-hover); }
    .cbt-btn-secondary { background: #f1f5f9; color: #334155; border-color: #cbd5e1; }
    .cbt-btn-secondary:hover { background: #e2e8f0; }
    .cbt-btn-review { background: #f3e8ff; color: #6b21a8; border-color: #d8b4fe; }
    .cbt-btn-review:hover { background: #e9d5ff; }
    .cbt-btn-submit { background: #059669; color: #ffffff; border-color: #059669; }
    .cbt-btn-submit:hover { background: #047857; }

    /* Right Palette Panel */
    .cbt-palette-panel { width: 340px; background: #f8fafc; display: flex; flex-direction: column; overflow-y: auto; border-left: 1px solid var(--cbt-border); }
    .cbt-candidate-box { padding: 14px; border-bottom: 1px solid var(--cbt-border); display: flex; align-items: center; gap: 12px; background: #ffffff; }
    .cbt-candidate-avatar { width: 44px; height: 44px; border-radius: 6px; background: #cbd5e1; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #475569; }
    .cbt-candidate-info { display: flex; flex-direction: column; font-size: 12px; }
    .cbt-candidate-name { font-weight: 700; font-size: 14px; color: #0f172a; }

    /* Palette Summary Legend */
    .cbt-legend-grid { padding: 10px 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 11px; background: #f1f5f9; border-bottom: 1px solid var(--cbt-border); }
    .cbt-legend-item { display: flex; align-items: center; gap: 6px; font-weight: 600; }
    .cbt-badge-box { width: 22px; height: 22px; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: #ffffff; shrink: 0; }
    .bg-unvisited { background-color: var(--pal-unvisited); }
    .bg-not-ans { background-color: var(--pal-not-ans); }
    .bg-answered { background-color: var(--pal-answered); }
    .bg-review { background-color: var(--pal-review); }
    .bg-ans-review { background-color: var(--pal-ans-review); position: relative; }
    .bg-ans-review::after { content: "✓"; position: absolute; bottom: -2px; right: -2px; font-size: 8px; background: #10b981; color: #fff; border-radius: 50%; width: 10px; height: 10px; display: flex; align-items: center; justify-content: center; }

    /* Palette Buttons Grid */
    .cbt-palette-grid { padding: 14px; display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; flex: 1; align-content: start; }
    .cbt-pal-btn { height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 700; font-size: 13px; cursor: pointer; transition: transform 0.1s; display: flex; align-items: center; justify-content: center; color: #ffffff; }
    .cbt-pal-btn:hover { transform: scale(1.05); }
    .cbt-pal-btn.current { outline: 2px solid #0284c7; outline-offset: 2px; }

    /* Mobile Drawer & Toggle */
    .cbt-palette-toggle { display: none; }
    @media (max-width: 768px) {
      .cbt-palette-panel { position: fixed; right: 0; top: 54px; bottom: 0; z-index: 50; width: 290px; transform: translateX(100%); transition: transform 0.25s ease; box-shadow: -4px 0 16px rgba(0,0,0,0.15); }
      .cbt-palette-panel.open { transform: translateX(0); }
      .cbt-palette-toggle { display: inline-flex; }
      .cbt-top-bar .test-title { max-width: 45vw; font-size: 13px; }
      .cbt-main-body { height: calc(100vh - 54px - 56px); }
    }

    /* Modal Styling */
    .cbt-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); display: flex; align-items: center; justify-content: center; z-index: 100; backdrop-filter: blur(2px); }
    .cbt-modal { background: #ffffff; border-radius: 12px; width: 92%; max-width: 580px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
    .cbt-modal h3 { font-size: 18px; font-weight: 700; margin-bottom: 12px; color: #0f172a; }
    .cbt-summary-table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 12px; }
    .cbt-summary-table th, .cbt-summary-table td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: center; }
    .cbt-summary-table th { background: #f1f5f9; font-weight: 700; }

    /* Login Screen */
    .cbt-login-card { max-width: 440px; margin: 40px auto; background: #ffffff; padding: 32px; border-radius: 12px; border: 1px solid var(--cbt-border); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .cbt-input { width: 100%; padding: 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 14px; margin-top: 6px; margin-bottom: 16px; outline: none; }
    .cbt-input:focus { border-color: var(--cbt-blue); }

    /* Results Dashboard */
    .cbt-result-wrap { max-width: 900px; margin: 24px auto; padding: 24px; background: #ffffff; border-radius: 12px; border: 1px solid var(--cbt-border); }
    .cbt-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin: 18px 0; }
    .cbt-kpi-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; text-align: center; }
    .cbt-kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; margin-top: 4px; }
    .cbt-review-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 14px; }
    .cbt-review-card.correct { border-left: 5px solid #10b981; }
    .cbt-review-card.wrong { border-left: 5px solid #ef4444; }
    .cbt-review-card.skipped { border-left: 5px solid #94a3b8; }
  </style>
</head>
<body>

  <div id="cbtAppRoot" class="screen-container">
    <!-- Rendered Dynamically by JavaScript -->
  </div>

  <script>
    // Embedded Self-Contained Examination Data & Engine
    const TEST_CONFIG = <?php echo json_encode($current_test); ?>;
    const TEST_ID = <?php echo json_encode($test_id); ?>;

    // High-Yield Seeded Question Bank
    const QUESTION_BANK = {
      'ssc-cgl-tier1': [
        {
          id: 1,
          section: 'General Intelligence',
          q: 'Select the option that is related to the third term in the same way as the second term is related to the first term:\n\nThermometer : Temperature :: Hygrometer : ?',
          options: ['Pressure', 'Humidity', 'Density', 'Electric Current'],
          ans: 1, // B (Humidity)
          exp: 'A thermometer is an instrument used for measuring temperature. Similarly, a hygrometer is used to measure the moisture content or humidity in the atmosphere.'
        },
        {
          id: 2,
          section: 'General Intelligence',
          q: 'If in a code language, PAINT is written as 74128 and EXCEL is written as 93596, then how will ACCEPT be written in that language?',
          options: ['455978', '455798', '554978', '733961'],
          ans: 0, // A
          exp: 'Direct letter-to-digit substitution: A=4, C=5, C=5, E=9, P=7, T=8. Therefore, ACCEPT is coded as 455978.'
        },
        {
          id: 3,
          section: 'General Awareness',
          q: 'Under which Article of the Constitution of India can the Supreme Court issue writs for the enforcement of Fundamental Rights?',
          options: ['Article 32', 'Article 226', 'Article 131', 'Article 143'],
          ans: 0, // A
          exp: 'Article 32 confers the right to move the Supreme Court by appropriate proceedings for the enforcement of fundamental rights (Habeas Corpus, Mandamus, Prohibition, Quo-Warranto, Certiorari). Article 226 confers writ jurisdiction on High Courts.'
        },
        {
          id: 4,
          section: 'General Awareness',
          q: 'Who among the following was the founder of the Vikramashila University in ancient India?',
          options: ['Dharampala', 'Gopala', 'Devapala', 'Mahipala I'],
          ans: 0, // A
          exp: 'Vikramashila University was established by the Pala King Dharmapala in the late 8th or early 9th century in modern-day Bhagalpur, Bihar, as a premier Buddhist learning centre.'
        },
        {
          id: 5,
          section: 'Quantitative Aptitude',
          q: 'If x + (1/x) = 5, find the numerical value of x³ + (1/x³).',
          options: ['110', '125', '140', '115'],
          ans: 0, // A (110)
          exp: 'Formula: If x + 1/x = k, then x³ + 1/x³ = k³ - 3k. Here k = 5. Therefore, 5³ - 3(5) = 125 - 15 = 110.'
        },
        {
          id: 6,
          section: 'Quantitative Aptitude',
          q: 'A sum of money invested at compound interest doubles itself in 4 years. In how many years will it become 8 times of itself at the same rate of interest?',
          options: ['12 years', '16 years', '8 years', '24 years'],
          ans: 0, // A (12 years)
          exp: 'In compound interest: 2 = (1+r)⁴. For the amount to become 8 times (2³), time required = 3 × 4 = 12 years.'
        },
        {
          id: 7,
          section: 'English Comprehension',
          q: 'Choose the most appropriate synonym for the underlined word:\n\nThe judge delivered an <u>impartial</u> verdict based strictly on material evidence.',
          options: ['Biased', 'Prejudiced', 'Objective', 'Subjective'],
          ans: 2, // C (Objective)
          exp: 'Impartial means treating all rivals or disputants equally; fair and just. Objective is the precise synonym.'
        },
        {
          id: 8,
          section: 'English Comprehension',
          q: 'Identify the segment in the sentence which contains a grammatical error:\n\nNeither the supervisor nor the engineers was able to locate the mechanical fault.',
          options: ['Neither the supervisor', 'nor the engineers', 'was able to locate', 'the mechanical fault'],
          ans: 2, // C
          exp: 'Rule of Proximity: When two subjects are connected by "neither... nor", the verb agrees with the subject closest to it. "engineers" is plural, so the verb must be "were able to locate".'
        }
      ],
      'upsc-prelims-gs1': [
        {
          id: 1,
          section: 'Polity & Governance',
          q: 'Consider the following statements regarding the Attorney-General for India:\n1. He is appointed by the President upon the recommendation of the Union Cabinet.\n2. He has the right of audience in all courts in the territory of India.\n3. He is entitled to all the privileges and immunities available to a Member of Parliament.\nWhich of the statements given above are correct?',
          options: ['1 and 2 only', '2 and 3 only', '1 and 3 only', '1, 2 and 3'],
          ans: 3, // D
          exp: 'Under Article 76 and Article 105(4) of the Constitution, all three statements are correct: appointed by President, right of audience in all courts, and enjoys MP privileges.'
        },
        {
          id: 2,
          section: 'Economy & Development',
          q: 'With reference to the Standing Deposit Facility (SDF) of the Reserve Bank of India, consider the following:\n1. It allows the RBI to absorb liquidity without offering government securities as collateral.\n2. It forms the floor of the LAF (Liquidity Adjustment Facility) corridor.\nWhich of the statements given above is/are correct?',
          options: ['1 only', '2 only', 'Both 1 and 2', 'Neither 1 nor 2'],
          ans: 2, // C
          exp: 'SDF empowers RBI to absorb uncollateralized liquidity from commercial banks, acting as the operational floor of the LAF corridor (25 bps below the policy repo rate).'
        }
      ],
      'daily-quiz': [
        {
          id: 1,
          section: 'Current Affairs & PIB',
          q: 'Under Article 280 of the Constitution of India, who among the following is empowered to constitute the Finance Commission?',
          options: ['The Prime Minister', 'The President of India', 'The Union Finance Minister', 'The Parliament by Law'],
          ans: 1, // B
          exp: 'Article 280 mandates that the President of India shall, within two years from the commencement of this Constitution and thereafter at the expiration of every fifth year, constitute a Finance Commission.'
        },
        {
          id: 2,
          section: 'Editorial Concept Drill',
          q: 'The principle of "Bail is the rule, Jail is the exception" was emphatically codified by the Supreme Court in which landmark criminal jurisprudence case?',
          options: ['State of Rajasthan v. Balchand (1977)', 'Maneka Gandhi v. Union of India (1978)', 'Kesavananda Bharati case (1973)', 'Vishaka v. State of Rajasthan (1997)'],
          ans: 0, // A
          exp: 'Justice V.R. Krishna Iyer laid down the foundational doctrine "Bail is the rule and jail is the exception" in State of Rajasthan v. Balchand (1977).'
        }
      ],
      'cpt-test': [
        {
          id: 1,
          section: 'Computer Basics',
          q: 'Which component of the Central Processing Unit (CPU) is responsible for coordinating and controlling all computer activities and operations?',
          options: ['Control Unit (CU)', 'Arithmetic Logic Unit (ALU)', 'Primary Storage (RAM)', 'Bus Interface'],
          ans: 0,
          exp: 'The Control Unit (CU) directs the operation of the processor by extracting, decoding, and executing instructions from memory.'
        },
        {
          id: 2,
          section: 'Computer Basics',
          q: 'Which type of computer memory is non-volatile, high-speed, and holds the firmware bootstrap routines needed to start up the computer?',
          options: ['ROM (BIOS/UEFI)', 'DRAM', 'SRAM Cache', 'Virtual Memory'],
          ans: 0,
          exp: 'ROM (Read-Only Memory) chips hold firmware such as the BIOS or UEFI bootloader, which persists even when power is turned off.'
        },
        {
          id: 3,
          section: 'MS Word & Processing',
          q: 'In Microsoft Word, what is the default keyboard shortcut to create a "Hanging Indent" in a paragraph?',
          options: ['Ctrl + T', 'Ctrl + M', 'Ctrl + H', 'Ctrl + Shift + T'],
          ans: 0,
          exp: 'Ctrl + T creates a hanging indent (indenting all lines except the first). Ctrl + M indents the whole paragraph.'
        },
        {
          id: 4,
          section: 'MS Word & Processing',
          q: 'In word processing, which feature enables generating personalized mass mailings, certificates, or envelopes by merging a spreadsheet table with a template document?',
          options: ['Mail Merge', 'Macros', 'AutoFormat', 'Track Changes'],
          ans: 0,
          exp: 'Mail Merge links a Main Document template with a structured Data Source (like Excel) to create personalized outputs.'
        },
        {
          id: 5,
          section: 'Spreadsheets & Excel',
          q: 'In Microsoft Excel, which symbol is prefixed to both row number and column letter (e.g. $A$1) to create an absolute cell reference?',
          options: ['Dollar sign ($)', 'Ampersand (&)', 'Hash (#)', 'At-sign (@)'],
          ans: 0,
          exp: 'The dollar sign ($) locks the column and row coordinate, ensuring the reference remains fixed when copied or dragged.'
        },
        {
          id: 6,
          section: 'Spreadsheets & Excel',
          q: 'In Microsoft Excel, which function is used to lookup a value in the leftmost column of a table and return a corresponding value from a specified column?',
          options: ['VLOOKUP', 'HLOOKUP', 'MATCH', 'OFFSET'],
          ans: 0,
          exp: 'VLOOKUP searches vertically in the leftmost column of a range and retrieves data from a specified column in the same row.'
        },
        {
          id: 7,
          section: 'Cybersecurity & Networking',
          q: 'What is the length of an Internet Protocol Version 6 (IPv6) address in bits?',
          options: ['128 bits', '32 bits', '64 bits', '256 bits'],
          ans: 0,
          exp: 'An IPv6 address is 128 bits in length (represented in 8 groups of 4 hexadecimal digits), whereas IPv4 is 32 bits.'
        },
        {
          id: 8,
          section: 'Cybersecurity & Networking',
          q: 'Which standard network protocol operates over Port 443 to provide encrypted, authenticated web communication?',
          options: ['HTTPS', 'HTTP', 'FTP', 'SSH'],
          ans: 0,
          exp: 'HTTPS (Hypertext Transfer Protocol Secure) encrypts web traffic using TLS/SSL and operates over TCP port 443.'
        }
      ]
    };

    // State Management (LocalStorage Backed)
    let questions = QUESTION_BANK[TEST_ID] || QUESTION_BANK['ssc-cgl-tier1'];
    let state = {
      screen: 'login', // 'login' | 'instructions' | 'exam' | 'result'
      candidateName: 'Candidate',
      currentIdx: 0,
      activeSection: questions[0].section,
      answers: {},        // { qIndex: optionIndex }
      paletteStatus: {},  // { qIndex: 'unvisited' | 'not-answered' | 'answered' | 'review' | 'ans-review' }
      timeRemaining: (TEST_CONFIG.duration || 60) * 60,
      startedAt: null,
      submittedAt: null
    };

    // Initialize State from Storage if Present
    const STORAGE_KEY = `thc_cbt_session_${TEST_ID}`;
    const savedState = localStorage.getItem(STORAGE_KEY);
    if (savedState) {
      try {
        const parsed = JSON.parse(savedState);
        if (parsed && parsed.screen) {
          state = Object.assign(state, parsed);
        }
      } catch (e) {
        console.warn('Unable to load session cache', e);
      }
    }

    // Save State Helper
    function persistState() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    }

    // Timer Interval Reference
    let timerInterval = null;

    // --- SCREEN 1: LOGIN SIMULATION ---
    function renderLoginScreen() {
      const root = document.getElementById('cbtAppRoot');
      root.innerHTML = `
        <header class="cbt-top-bar">
          <div class="test-title">${TEST_CONFIG.title}</div>
          <div class="cbt-timer-box">⏱️ CBT Portal v2.4.2</div>
        </header>
        <main style="flex:1; display:flex; align-items:center; justify-content:center; padding:16px;">
          <div class="cbt-login-card">
            <div style="text-align:center; margin-bottom:20px;">
              <div style="font-size:32px;">🏛️</div>
              <h2 style="font-size:18px; font-weight:800; color:#0f172a; margin-top:8px;">Standard CBT Examination Node</h2>
              <p style="font-size:12px; color:#64748b; margin-top:4px;">Official Computer Based Test Candidate Authentication</p>
            </div>
            
            <div style="background:#f1f5f9; padding:12px; border-radius:6px; font-size:12px; margin-bottom:16px;">
              <div><strong>System Name:</strong> C001 (Ready)</div>
              <div><strong>Paper / Test:</strong> ${TEST_CONFIG.title}</div>
              <div><strong>Duration:</strong> ${TEST_CONFIG.duration} Minutes</div>
            </div>

            <label style="font-size:12px; font-weight:700; color:#334155;">Candidate Roll Name / ID (Optional)</label>
            <input type="text" id="candidateNameInput" class="cbt-input" value="${escapeHtml(state.candidateName)}" placeholder="e.g. Candidate">

            <button onclick="handleLogin()" class="cbt-btn cbt-btn-primary" style="width:100%; justify-content:center; padding:12px; font-size:14px;">
              Sign In to Examination &rarr;
            </button>
            <p style="font-size:11px; color:#94a3b8; text-align:center; margin-top:12px;">Zero server transmissions. All calculations run strictly in your browser sandbox.</p>
          </div>
        </main>
      `;
    }

    function handleLogin() {
      const input = document.getElementById('candidateNameInput');
      if (input && input.value.trim()) {
        state.candidateName = input.value.trim();
      }
      state.screen = 'instructions';
      persistState();
      renderInstructionsScreen();
    }

    // --- SCREEN 2: INSTRUCTIONS ---
    function renderInstructionsScreen() {
      const root = document.getElementById('cbtAppRoot');
      root.innerHTML = `
        <header class="cbt-top-bar">
          <div class="test-title">${TEST_CONFIG.title}</div>
          <div class="cbt-timer-box">Duration: ${TEST_CONFIG.duration} Mins</div>
        </header>
        <main style="max-width:850px; margin:24px auto; background:#ffffff; border:1px solid #cbd5e1; border-radius:10px; padding:28px; line-height:1.7;">
          <h2 style="font-size:20px; font-weight:800; border-bottom:2px solid #e2e8f0; padding-bottom:10px; margin-bottom:16px;">
            General Instructions for the Candidate
          </h2>
          <div style="font-size:13px; color:#334155; space-y-3;">
            <p>1. The total duration of the examination is <strong>${TEST_CONFIG.duration} minutes</strong>.</p>
            <p>2. The clock will be set at the server. The countdown timer at the top right of the screen will display the remaining time available for you to complete the examination.</p>
            <p>3. Marking Scheme: Each correct answer carries <strong>+${TEST_CONFIG.pos_marks} marks</strong>. Each incorrect answer attracts a penalty of <strong>-${TEST_CONFIG.neg_marks} marks</strong>.</p>
            
            <h4 style="font-size:14px; font-weight:700; margin-top:16px; margin-bottom:8px;">Question Palette Symbol Legend:</h4>
            <div style="display:flex; flex-direction:column; gap:8px; background:#f8fafc; padding:14px; border-radius:8px; border:1px solid #e2e8f0;">
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-unvisited">1</span> You have not visited the question yet.</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-not-ans">2</span> You have not answered the question.</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-answered">3</span> You have answered the question.</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-review">4</span> You have NOT answered the question, but have marked it for review.</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-ans-review">5</span> The question is answered and marked for review (will be evaluated).</div>
            </div>

            <div style="margin-top:20px; padding:14px; background:#fffbeb; border:1px solid #fde68a; border-radius:8px;">
              <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; font-weight:600; font-size:13px; color:#78350f;">
                <input type="checkbox" id="instrCheck" onchange="toggleBeginButton()" style="margin-top:3px; width:18px; height:18px;">
                <span>I have read and understood the instructions. All computer hardware allotted to me is in proper working condition. I agree that in case of not adhering to the rules, I will be debarred from the examination.</span>
              </label>
            </div>
          </div>

          <div style="margin-top:24px; display:flex; justify-content:space-between; align-items:center;">
            <button onclick="state.screen='login'; renderLoginScreen();" class="cbt-btn cbt-btn-secondary">&larr; Back</button>
            <button id="btnReadyToBegin" onclick="startExamination()" class="cbt-btn cbt-btn-primary" disabled style="opacity:0.5; cursor:not-allowed; padding:10px 24px;">
              I am ready to begin &rarr;
            </button>
          </div>
        </main>
      `;
    }

    function toggleBeginButton() {
      const cb = document.getElementById('instrCheck');
      const btn = document.getElementById('btnReadyToBegin');
      if (cb && btn) {
        btn.disabled = !cb.checked;
        btn.style.opacity = cb.checked ? '1' : '0.5';
        btn.style.cursor = cb.checked ? 'pointer' : 'not-allowed';
      }
    }

    function startExamination() {
      state.screen = 'exam';
      if (!state.startedAt) state.startedAt = Date.now();
      
      // Seed unvisited palette state if empty
      questions.forEach((q, idx) => {
        if (!state.paletteStatus[idx]) {
          state.paletteStatus[idx] = 'unvisited';
        }
      });
      state.paletteStatus[0] = (state.answers[0] !== undefined) ? 'answered' : 'not-answered';
      
      persistState();
      renderExamScreen();
      startTimer();
    }

    // --- SCREEN 3: EXAM INTERFACE ---
    function renderExamScreen() {
      const q = questions[state.currentIdx];
      const root = document.getElementById('cbtAppRoot');

      // Sections Bar
      const sections = TEST_CONFIG.sections || ['General Studies'];
      let sectionsHtml = '';
      sections.forEach(sec => {
        const isActive = sec === q.section;
        sectionsHtml += `<button onclick="switchSection('${sec}')" class="cbt-sec-tab ${isActive ? 'active' : ''}">${sec}</button>`;
      });

      // Palette grid buttons
      let palGridHtml = '';
      questions.forEach((item, idx) => {
        const st = state.paletteStatus[idx] || 'unvisited';
        const isCur = idx === state.currentIdx;
        palGridHtml += `
          <button onclick="jumpToQuestion(${idx})" class="cbt-pal-btn bg-${st} ${isCur ? 'current' : ''}">
            ${idx + 1}
          </button>
        `;
      });

      // Legend counts
      let counts = { 'unvisited': 0, 'not-ans': 0, 'answered': 0, 'review': 0, 'ans-review': 0 };
      questions.forEach((_, idx) => {
        const s = state.paletteStatus[idx] || 'unvisited';
        if (counts[s] !== undefined) counts[s]++;
      });

      // Options html
      let optionsHtml = '';
      const letters = ['A', 'B', 'C', 'D'];
      const currentAns = state.answers[state.currentIdx];
      q.options.forEach((opt, optIdx) => {
        const isSel = currentAns === optIdx;
        optionsHtml += `
          <div onclick="selectOption(${optIdx})" class="cbt-option-item ${isSel ? 'selected' : ''}">
            <div class="cbt-opt-badge">${letters[optIdx]}</div>
            <div>${escapeHtml(opt)}</div>
          </div>
        `;
      });

      root.innerHTML = `
        <header class="cbt-top-bar">
          <div class="test-title">${TEST_CONFIG.title}</div>
          <div style="display:flex; align-items:center; gap:10px;">
            <div class="cbt-timer-box" id="timerBox">⏱️ <span id="timeVal">${formatTime(state.timeRemaining)}</span></div>
            <button onclick="togglePaletteDrawer()" class="cbt-btn cbt-btn-secondary cbt-palette-toggle">Palette</button>
          </div>
        </header>

        <div class="cbt-section-bar">
          ${sectionsHtml}
        </div>

        <div class="cbt-main-body">
          <!-- Center Content Area -->
          <div class="cbt-content-area">
            <div class="cbt-question-header">
              <span>Question No. ${state.currentIdx + 1}</span>
              <span style="font-size:12px; font-weight:600; color:#059669;">
                Marks: +${TEST_CONFIG.pos_marks} | -${TEST_CONFIG.neg_marks}
              </span>
            </div>

            <div class="cbt-question-body">
              <div class="cbt-question-text">${escapeHtml(q.q)}</div>
              <div class="cbt-options-list">
                ${optionsHtml}
              </div>
            </div>

            <div class="cbt-bottom-bar">
              <div style="display:flex; gap:8px;">
                <button onclick="markForReviewAndNext()" class="cbt-btn cbt-btn-review">Mark for Review & Next</button>
                <button onclick="clearResponse()" class="cbt-btn cbt-btn-secondary">Clear Response</button>
                <button onclick="prevQuestion()" class="cbt-btn cbt-btn-secondary" ${state.currentIdx === 0 ? 'disabled style="opacity:0.4;"' : ''}>&larr; Previous</button>
              </div>
              <div style="display:flex; gap:8px;">
                <button onclick="saveAndNext()" class="cbt-btn cbt-btn-primary">Save & Next &rarr;</button>
                <button onclick="promptSubmit()" class="cbt-btn cbt-btn-submit">Submit Test</button>
              </div>
            </div>
          </div>

          <!-- Right Palette Panel -->
          <div class="cbt-palette-panel" id="cbtPaletteDrawer">
            <div class="cbt-candidate-box">
              <div class="cbt-candidate-avatar">👤</div>
              <div class="cbt-candidate-info">
                <span class="cbt-candidate-name">${escapeHtml(state.candidateName)}</span>
                <span style="color:#64748b;">Roll: THC-2026-${state.currentIdx + 101}</span>
              </div>
            </div>

            <div class="cbt-legend-grid">
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-answered">${counts['answered']}</span> Answered</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-not-ans">${counts['not-ans']}</span> Not Answered</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-unvisited">${counts['unvisited']}</span> Not Visited</div>
              <div class="cbt-legend-item"><span class="cbt-badge-box bg-review">${counts['review']}</span> Marked Review</div>
              <div class="cbt-legend-item" style="grid-column: span 2;"><span class="cbt-badge-box bg-ans-review">${counts['ans-review']}</span> Ans & Marked (Evaluated)</div>
            </div>

            <div style="padding:10px 14px 4px 14px; font-weight:700; font-size:12px; color:#475569;">
              Question Palette:
            </div>
            <div class="cbt-palette-grid">
              ${palGridHtml}
            </div>
          </div>
        </div>
      `;
    }

    function togglePaletteDrawer() {
      const d = document.getElementById('cbtPaletteDrawer');
      if (d) d.classList.toggle('open');
    }

    function selectOption(optIdx) {
      state.answers[state.currentIdx] = optIdx;
      persistState();
      renderExamScreen();
    }

    function clearResponse() {
      delete state.answers[state.currentIdx];
      state.paletteStatus[state.currentIdx] = 'not-answered';
      persistState();
      renderExamScreen();
    }

    function saveAndNext() {
      const cur = state.currentIdx;
      if (state.answers[cur] !== undefined) {
        state.paletteStatus[cur] = 'answered';
      } else {
        state.paletteStatus[cur] = 'not-answered';
      }

      if (cur < questions.length - 1) {
        state.currentIdx++;
        if (state.paletteStatus[state.currentIdx] === 'unvisited') {
          state.paletteStatus[state.currentIdx] = 'not-answered';
        }
      }
      persistState();
      renderExamScreen();
    }

    function markForReviewAndNext() {
      const cur = state.currentIdx;
      if (state.answers[cur] !== undefined) {
        state.paletteStatus[cur] = 'ans-review';
      } else {
        state.paletteStatus[cur] = 'review';
      }

      if (cur < questions.length - 1) {
        state.currentIdx++;
        if (state.paletteStatus[state.currentIdx] === 'unvisited') {
          state.paletteStatus[state.currentIdx] = 'not-answered';
        }
      }
      persistState();
      renderExamScreen();
    }

    function prevQuestion() {
      if (state.currentIdx > 0) {
        state.currentIdx--;
        persistState();
        renderExamScreen();
      }
    }

    function jumpToQuestion(idx) {
      // Mark current before jumping if unvisited
      if (state.paletteStatus[state.currentIdx] === 'unvisited') {
        state.paletteStatus[state.currentIdx] = 'not-answered';
      }
      state.currentIdx = idx;
      if (state.paletteStatus[idx] === 'unvisited') {
        state.paletteStatus[idx] = 'not-answered';
      }
      persistState();
      renderExamScreen();
      const d = document.getElementById('cbtPaletteDrawer');
      if (d && d.classList.contains('open')) d.classList.remove('open');
    }

    function switchSection(secName) {
      const targetIdx = questions.findIndex(q => q.section === secName);
      if (targetIdx !== -1) {
        jumpToQuestion(targetIdx);
      }
    }

    // Timer management
    function startTimer() {
      if (timerInterval) clearInterval(timerInterval);
      timerInterval = setInterval(() => {
        if (state.timeRemaining > 0) {
          state.timeRemaining--;
          const el = document.getElementById('timeVal');
          if (el) el.innerText = formatTime(state.timeRemaining);
          if (state.timeRemaining % 10 === 0) persistState();
        } else {
          clearInterval(timerInterval);
          alert('Time has expired! Submitting your examination automatically.');
          submitFinalExam();
        }
      }, 1000);
    }

    function formatTime(sec) {
      const h = Math.floor(sec / 3600);
      const m = Math.floor((sec % 3600) / 60);
      const s = sec % 60;
      return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    // --- SCREEN 4: SUBMIT CONFIRMATION MODAL ---
    function promptSubmit() {
      let answered = 0, notAns = 0, review = 0, ansReview = 0, unvisited = 0;
      questions.forEach((_, idx) => {
        const st = state.paletteStatus[idx] || 'unvisited';
        if (st === 'answered') answered++;
        else if (st === 'not-ans') notAns++;
        else if (st === 'review') review++;
        else if (st === 'ans-review') ansReview++;
        else unvisited++;
      });

      const modal = document.createElement('div');
      modal.className = 'cbt-modal-backdrop';
      modal.id = 'submitConfirmModal';
      modal.innerHTML = `
        <div class="cbt-modal">
          <h3>Confirm Final Submission</h3>
          <p style="font-size:13px; color:#475569;">Please review your attempt status before concluding your examination session:</p>
          <table class="cbt-summary-table">
            <thead>
              <tr>
                <th>Total Questions</th>
                <th>Answered</th>
                <th>Not Answered</th>
                <th>Marked for Review</th>
                <th>Answered & Marked</th>
                <th>Not Visited</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>${questions.length}</td>
                <td style="color:#10b981; font-weight:700;">${answered}</td>
                <td style="color:#ef4444; font-weight:700;">${notAns}</td>
                <td style="color:#8b5cf6; font-weight:700;">${review}</td>
                <td style="color:#7c3aed; font-weight:700;">${ansReview}</td>
                <td style="color:#94a3b8; font-weight:700;">${unvisited}</td>
              </tr>
            </tbody>
          </table>
          <p style="font-size:12px; font-weight:600; color:#b91c1c; margin-bottom:16px;">
            Are you sure you wish to submit? No changes can be made once submitted.
          </p>
          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <button onclick="closeSubmitModal()" class="cbt-btn cbt-btn-secondary">No, Resume Test</button>
            <button onclick="submitFinalExam()" class="cbt-btn cbt-btn-submit">Yes, Submit Examination</button>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
    }

    function closeSubmitModal() {
      const m = document.getElementById('submitConfirmModal');
      if (m) m.remove();
    }

    // --- SCREEN 5: RESULT DASHBOARD ---
    function submitFinalExam() {
      if (timerInterval) clearInterval(timerInterval);
      closeSubmitModal();
      state.screen = 'result';
      state.submittedAt = Date.now();
      persistState();
      renderResultScreen();
    }

    function renderResultScreen() {
      const root = document.getElementById('cbtAppRoot');

      let correct = 0;
      let wrong = 0;
      let unattempted = 0;

      questions.forEach((q, idx) => {
        const ans = state.answers[idx];
        if (ans !== undefined) {
          if (ans === q.ans) correct++;
          else wrong++;
        } else {
          unattempted++;
        }
      });

      const pos = TEST_CONFIG.pos_marks || 2.0;
      const neg = TEST_CONFIG.neg_marks || 0.5;
      const netScore = Math.max(0, (correct * pos) - (wrong * neg)).toFixed(2);
      const totalAttempted = correct + wrong;
      const accuracy = totalAttempted > 0 ? Math.round((correct / totalAttempted) * 100) : 0;
      const timeSpent = Math.max(1, Math.round(((TEST_CONFIG.duration * 60) - state.timeRemaining) / 60));

      // Build Review Cards
      let reviewHtml = '';
      const letters = ['A', 'B', 'C', 'D'];
      questions.forEach((q, idx) => {
        const candidateAns = state.answers[idx];
        const isAttempted = candidateAns !== undefined;
        const isCorrect = isAttempted && (candidateAns === q.ans);
        const cardClass = !isAttempted ? 'skipped' : (isCorrect ? 'correct' : 'wrong');
        const statusLabel = !isAttempted 
          ? '<span style="color:#64748b; font-weight:700;">UNATTEMPTED (0 Marks)</span>'
          : (isCorrect 
              ? `<span style="color:#059669; font-weight:700;">CORRECT (+${pos} Marks)</span>`
              : `<span style="color:#dc2626; font-weight:700;">INCORRECT (-${neg} Marks)</span>`);

        let optList = '';
        q.options.forEach((opt, oIdx) => {
          let mark = '';
          let bg = '#ffffff';
          let border = '#cbd5e1';
          if (oIdx === q.ans) {
            bg = '#ecfdf5';
            border = '#10b981';
            mark = ' <strong style="color:#059669;">✓ Official Correct Option</strong>';
          }
          if (oIdx === candidateAns && candidateAns !== q.ans) {
            bg = '#fef2f2';
            border = '#ef4444';
            mark = ' <strong style="color:#dc2626;">✗ Your Selection</strong>';
          } else if (oIdx === candidateAns && candidateAns === q.ans) {
            mark = ' <strong style="color:#059669;">✓ Your Selection (Correct)</strong>';
          }
          optList += `
            <div style="padding:8px 12px; margin-bottom:6px; border-radius:6px; border:1px solid ${border}; background:${bg}; font-size:13px;">
              <strong>(${letters[oIdx]})</strong> ${escapeHtml(opt)} ${mark}
            </div>
          `;
        });

        reviewHtml += `
          <div class="cbt-review-card ${cardClass}">
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:12px; font-family:monospace;">
              <span><strong>Q${idx + 1}</strong> [${q.section}]</span>
              ${statusLabel}
            </div>
            <div style="font-weight:600; font-size:14px; margin-bottom:12px; color:#0f172a;">
              ${escapeHtml(q.q)}
            </div>
            <div>${optList}</div>
            <div style="margin-top:10px; padding:10px; background:#f8fafc; border-radius:6px; font-size:12px; color:#334155; line-height:1.5;">
              <strong>💡 Solution / Explanation:</strong><br>${escapeHtml(q.exp)}
            </div>
          </div>
        `;
      });

      root.innerHTML = `
        <header class="cbt-top-bar">
          <div class="test-title">${TEST_CONFIG.title} — Official Scorecard</div>
          <button onclick="window.print()" class="cbt-btn cbt-btn-secondary" style="font-size:12px;">🖨️ Print Result</button>
        </header>

        <main class="cbt-result-wrap">
          <div style="text-align:center; border-bottom:2px solid #e2e8f0; padding-bottom:14px; margin-bottom:18px;">
            <div style="font-size:24px;">🎯</div>
            <h2 style="font-size:22px; font-weight:800; color:#0f172a;">Official CBT Examination Scorecard</h2>
            <p style="font-size:13px; color:#64748b; margin-top:4px;">Candidate Name: <strong>${escapeHtml(state.candidateName)}</strong> | Session Concluded</p>
          </div>

          <div class="cbt-kpi-grid">
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">NET SCORE</span>
              <div class="cbt-kpi-val" style="color:#2563eb;">${netScore} <span style="font-size:12px; color:#64748b;">/ ${TEST_CONFIG.max_marks}</span></div>
            </div>
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">ACCURACY</span>
              <div class="cbt-kpi-val" style="color:#059669;">${accuracy}%</div>
            </div>
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">CORRECT</span>
              <div class="cbt-kpi-val" style="color:#059669;">${correct}</div>
            </div>
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">INCORRECT</span>
              <div class="cbt-kpi-val" style="color:#dc2626;">${wrong}</div>
            </div>
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">UNATTEMPTED</span>
              <div class="cbt-kpi-val" style="color:#64748b;">${unattempted}</div>
            </div>
            <div class="cbt-kpi-card">
              <span style="font-size:11px; font-weight:700; color:#64748b;">TIME SPENT</span>
              <div class="cbt-kpi-val" style="color:#7c3aed;">${timeSpent}m</div>
            </div>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; margin:24px 0 16px 0;">
            <h3 style="font-size:16px; font-weight:700;">Question-by-Question Solution & Analysis</h3>
            <button onclick="retakeExam()" class="cbt-btn cbt-btn-primary">Retake Examination</button>
          </div>

          <div>
            ${reviewHtml}
          </div>

          <div style="text-align:center; margin-top:24px; padding-top:16px; border-top:1px solid #e2e8f0;">
            <button onclick="window.close()" class="cbt-btn cbt-btn-secondary" style="padding:10px 24px;">Close Test Window</button>
          </div>
        </main>
      `;
    }

    function retakeExam() {
      if (confirm('Are you sure you want to retake this test? All previous responses will be cleared.')) {
        localStorage.removeItem(STORAGE_KEY);
        state.screen = 'instructions';
        state.currentIdx = 0;
        state.answers = {};
        state.paletteStatus = {};
        state.timeRemaining = (TEST_CONFIG.duration || 60) * 60;
        state.startedAt = null;
        state.submittedAt = null;
        persistState();
        renderInstructionsScreen();
      }
    }

    // Safety Prompt on Accidental Tab Close
    window.addEventListener('beforeunload', (e) => {
      if (state.screen === 'exam') {
        e.preventDefault();
        e.returnValue = '';
      }
    });

    // Helper HTML Escape
    function escapeHtml(text) {
      if (!text) return '';
      return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    // Router Boot
    if (state.screen === 'result') {
      renderResultScreen();
    } else if (state.screen === 'exam') {
      renderExamScreen();
      startTimer();
    } else if (state.screen === 'instructions') {
      renderInstructionsScreen();
    } else {
      renderLoginScreen();
    }
  </script>
</body>
</html>
