<?php
/**
 * The Hindu Club — Authoritative Examination Document & Photo Specifications Matrix
 *
 * Single source of truth for photo, signature, declaration, and thumb impression
 * upload specifications across all competitive examinations:
 * - UPSC (Civil Services CSE, NDA, CDS, OTR Portal)
 * - Staff Selection Commission (SSC CGL, CHSL, MTS, Steno, GD)
 * - Railways Recruitment Board (RRB ALP, NTPC, Tech, Group D)
 * - Banking (IBPS PO/Clerk, SBI PO/Clerk)
 *
 * Used uniformly by:
 * 1. Document Resizer Studio (/tools/photo-resizer/)
 * 2. Tools SEO Schema & FAQPage Entities (/inc/tools-seo.php)
 * 3. Exam Hubs (/upsc-exams/, /ssc-exams/, /banking-exams/, /other-exams/)
 *
 * @package TheHinduClub
 * @version 2.4.2
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Authoritative specifications array.
 * Each entry cites its official gazette/notification source and last checked date.
 *
 * @return array
 */
function thehinduclub_get_photo_specs() {
    return array(
        array(
            'id'           => 'rrb_photo',
            'commission'   => 'Railways (RRB ALP / NTPC / Tech / Group D)',
            'group'        => 'rrb',
            'document'     => 'Passport Photo',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '30 to 70 KB',
            'min_kb'       => 30,
            'max_kb'       => 70,
            'dimensions'   => '35mm x 45mm (350x450 px)',
            'width_px'     => 350,
            'height_px'    => 450,
            'rules'        => 'Plain white background, straight frontal face. No sunglasses, tinted glasses or caps. High-contrast lighting. Strict CEN size band.',
            'notice'       => 'RRB CEN 01/2024 & CEN 05/2024 Central Employment Notices',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'rrb_sign',
            'commission'   => 'Railways (RRB ALP / NTPC / Tech / Group D)',
            'group'        => 'rrb',
            'document'     => 'Signature',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '30 to 70 KB',
            'min_kb'       => 30,
            'max_kb'       => 70,
            'dimensions'   => '50mm x 20mm (280x112 px)',
            'width_px'     => 280,
            'height_px'    => 112,
            'rules'        => 'RUNNING HANDWRITING ONLY. Signatures in CAPITAL / BLOCK letters are strictly rejected without refund.',
            'notice'       => 'RRB CEN 01/2024 Section 15.1 Guidelines',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'upsc_photo',
            'commission'   => 'UPSC OTR (Civil Services CSE / NDA / CDS / CMS)',
            'group'        => 'upsc',
            'document'     => 'Passport Photo',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '20 to 300 KB',
            'min_kb'       => 20,
            'max_kb'       => 300,
            'dimensions'   => '350x350 to 1000x1000 px (1:1 Ratio)',
            'width_px'     => 350,
            'height_px'    => 350,
            'rules'        => 'MANDATORY: Candidate Name and Date of Photo (taken within 10 days of application start) stamped at bottom margin. 3/4th face coverage.',
            'notice'       => 'UPSC CSE 2026 Official Notification & OTR Manual',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'upsc_sign',
            'commission'   => 'UPSC OTR (CSE / NDA / CDS / CAPF / IES)',
            'group'        => 'upsc',
            'document'     => 'Signature',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '20 to 300 KB',
            'min_kb'       => 20,
            'max_kb'       => 300,
            'dimensions'   => '350x350 to 1000x1000 px (Square Aspect)',
            'width_px'     => 350,
            'height_px'    => 350,
            'rules'        => 'Clear black ink pen on clean white unruled paper. Avoid blurry scans or shadows.',
            'notice'       => 'UPSC Online OTR Instructions (upsconline.nic.in)',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'ssc_photo',
            'commission'   => 'SSC (CGL / CHSL / MTS / GD / Steno)',
            'group'        => 'ssc',
            'document'     => 'Passport Photo',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '20 to 50 KB',
            'min_kb'       => 20,
            'max_kb'       => 50,
            'dimensions'   => '3.5 x 4.5 cm (350x450 px)',
            'width_px'     => 350,
            'height_px'    => 450,
            'rules'        => 'Frontal view with plain light/white background. Both ears visible. No spectacles, masks, or caps. Name and DOP recommended.',
            'notice'       => 'SSC CGL 2026 Official Gazette Notice (Section 8.2)',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'ssc_sign',
            'commission'   => 'SSC (CGL / CHSL / MTS / GD / Steno)',
            'group'        => 'ssc',
            'document'     => 'Signature',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '10 to 20 KB',
            'min_kb'       => 10,
            'max_kb'       => 20,
            'dimensions'   => '4.0 x 2.0 cm (280x140 px)',
            'width_px'     => 280,
            'height_px'    => 140,
            'rules'        => 'Dark black or blue ink on plain white paper. Must fit within 4.0x2.0 cm bounding box.',
            'notice'       => 'SSC CGL 2026 Notification Document Guidelines',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'ibps_declaration',
            'commission'   => 'IBPS / SBI (PO & Clerk)',
            'group'        => 'banking',
            'document'     => 'Handwritten Declaration',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '50 to 100 KB',
            'min_kb'       => 50,
            'max_kb'       => 100,
            'dimensions'   => '800 x 400 px (10x5 cm)',
            'width_px'     => 800,
            'height_px'    => 400,
            'rules'        => 'Must be hand-written by candidate in English on white paper with black ink. Declarations in ALL CAPITAL letters are rejected.',
            'notice'       => 'IBPS CRP PO/MT-XIV & SBI PO 2026 Detailed Advertisement',
            'last_checked' => '31 October 2026',
        ),
        array(
            'id'           => 'ibps_thumb',
            'commission'   => 'IBPS / SBI (PO & Clerk)',
            'group'        => 'banking',
            'document'     => 'Left Thumb Impression (LTI)',
            'file_format'  => 'JPG / JPEG',
            'size_kb'      => '20 to 50 KB',
            'min_kb'       => 20,
            'max_kb'       => 50,
            'dimensions'   => '240 x 240 px (3x3 cm)',
            'width_px'     => 240,
            'height_px'    => 240,
            'rules'        => 'Blue or black ink pad impression on clean white paper. Ensure fingerprint ridges are distinct without smudging.',
            'notice'       => 'IBPS CRP PO/MT-XIV Annexure Guidelines',
            'last_checked' => '31 October 2026',
        ),
    );
}

/**
 * Render the official responsive examination photo specifications matrix table.
 * Shared across the Resizer tool, FAQ sections, and Exam Hubs.
 */
function thehinduclub_render_photo_specs_table() {
    $specs = thehinduclub_get_photo_specs();
    ?>
    <div class="overflow-x-auto text-xs">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase border-b border-slate-200 dark:border-night-border text-[11px]">
            <th class="p-2.5">Exam Commission</th>
            <th class="p-2.5">Document</th>
            <th class="p-2.5">Allowed Size</th>
            <th class="p-2.5">Dimensions</th>
            <th class="p-2.5">Mandatory Rules & Pitfalls</th>
            <th class="p-2.5">Official Notice & Last Checked</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          <?php foreach ($specs as $s):
            $row_class = '';
            if ($s['group'] === 'rrb') {
              $row_class = 'bg-amber-50/30 dark:bg-amber-950/20';
            } elseif ($s['group'] === 'upsc') {
              $row_class = 'bg-purple-50/30 dark:bg-purple-950/20';
            }
          ?>
            <tr class="hover:bg-slate-50 dark:hover:bg-night-850 <?php echo esc_attr($row_class); ?>">
              <td class="p-2.5 font-bold font-mono text-slate-900 dark:text-slate-100">
                <?php echo esc_html($s['commission']); ?>
              </td>
              <td class="p-2.5 font-bold">
                <?php echo esc_html($s['document']); ?>
              </td>
              <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold whitespace-nowrap">
                <?php echo esc_html($s['size_kb']); ?>
              </td>
              <td class="p-2.5 font-mono whitespace-nowrap">
                <?php echo esc_html($s['dimensions']); ?>
              </td>
              <td class="p-2.5 text-slate-600 dark:text-slate-300 max-w-xs">
                <?php echo esc_html($s['rules']); ?>
              </td>
              <td class="p-2.5 text-[11px] font-mono text-slate-500 dark:text-slate-400 whitespace-nowrap">
                <div><?php echo esc_html($s['notice']); ?></div>
                <div class="text-emerald-600 dark:text-emerald-400 font-bold">Verified: <?php echo esc_html($s['last_checked']); ?></div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php
}

/**
 * Single source of truth for Stenography Examination Skill Test Cutoff Limits
 *
 * Official Staff Selection Commission (SSC), High Court, and State Commission
 * statutory error percentage limits for stenography transcription tests.
 *
 * @return array
 */
function thehinduclub_get_steno_error_limits() {
    return array(
        'ssc_c' => array(
            'label'                      => 'SSC Stenographer Grade C',
            'speed_wpm'                  => 100,
            'max_error_percent'          => 5.0, // UR limit: 5%
            'ur_max_error_percent'       => 5.0,
            'reserved_max_error_percent' => 7.0,
            'duration_min'               => 10,
            'transcription_time_en'      => 40,
            'transcription_time_hi'      => 55,
            'notice'                     => 'SSC Stenographer Grade C & D Examination Scheme',
        ),
        'ssc_d' => array(
            'label'                      => 'SSC Stenographer Grade D',
            'speed_wpm'                  => 80,
            'max_error_percent'          => 7.0, // UR limit: 7%
            'ur_max_error_percent'       => 7.0,
            'reserved_max_error_percent' => 10.0,
            'duration_min'               => 10,
            'transcription_time_en'      => 50,
            'transcription_time_hi'      => 65,
            'notice'                     => 'SSC Stenographer Grade C & D Examination Scheme',
        ),
        'high_court' => array(
            'label'                      => 'High Court / District Court Steno',
            'speed_wpm'                  => 100,
            'max_error_percent'          => 5.0,
            'ur_max_error_percent'       => 5.0,
            'reserved_max_error_percent' => 5.0,
            'duration_min'               => 5,
            'transcription_time_en'      => 30,
            'transcription_time_hi'      => 45,
            'notice'                     => 'High Court Judicial Service Rules',
        ),
        'police' => array(
            'label'                      => 'Police ASI / Head Constable Ministerial',
            'speed_wpm'                  => 80,
            'max_error_percent'          => 10.0,
            'ur_max_error_percent'       => 10.0,
            'reserved_max_error_percent' => 10.0,
            'duration_min'               => 10,
            'transcription_time_en'      => 50,
            'transcription_time_hi'      => 65,
            'notice'                     => 'Central Armed Police Forces (CAPF) Recruitment Manual',
        ),
        'state' => array(
            'label'                      => 'State Commission (UPSSSC / BSSC / RSMSSB)',
            'speed_wpm'                  => 80,
            'max_error_percent'          => 8.0,
            'ur_max_error_percent'       => 8.0,
            'reserved_max_error_percent' => 10.0,
            'duration_min'               => 5,
            'transcription_time_en'      => 30,
            'transcription_time_hi'      => 45,
            'notice'                     => 'State Subordinate Services Selection Board Standards',
        ),
        'practice' => array(
            'label'                      => 'Standard Practice Drill',
            'speed_wpm'                  => 80,
            'max_error_percent'          => 7.0,
            'ur_max_error_percent'       => 7.0,
            'reserved_max_error_percent' => 7.0,
            'duration_min'               => 10,
            'transcription_time_en'      => 50,
            'transcription_time_hi'      => 65,
            'notice'                     => 'The Hindu Club Standard Practice Rubric',
        ),
    );
}

/**
 * Retrieve maximum permissible error percentage for an exam and candidate category.
 *
 * @param string $exam_key Key or label of the exam
 * @param string $category 'ur' (Unreserved / General) or 'reserved' (SC/ST/OBC/EWS/PwD)
 * @return float Max allowed error percent (e.g. 5.0, 7.0)
 */
function thehinduclub_get_steno_error_limit($exam_key = 'ssc_d', $category = 'ur') {
    $specs = thehinduclub_get_steno_error_limits();
    $raw = strtolower(trim((string) $exam_key));
    
    // Normalise exam key
    if (isset($specs[$raw])) {
        $matched = $specs[$raw];
    } elseif (strpos($raw, 'grade c') !== false || strpos($raw, 'ssc_c') !== false || strpos($raw, '100 wpm') !== false) {
        $matched = $specs['ssc_c'];
    } elseif (strpos($raw, 'court') !== false || strpos($raw, 'legal') !== false || strpos($raw, 'judgement') !== false) {
        $matched = $specs['high_court'];
    } elseif (strpos($raw, 'police') !== false || strpos($raw, 'crpf') !== false || strpos($raw, 'bsf') !== false || strpos($raw, 'itbp') !== false || strpos($raw, 'asi') !== false) {
        $matched = $specs['police'];
    } elseif (strpos($raw, 'upsssc') !== false || strpos($raw, 'state') !== false || strpos($raw, 'bihar') !== false || strpos($raw, 'bssc') !== false || strpos($raw, 'rsmssb') !== false) {
        $matched = $specs['state'];
    } else {
        $matched = $specs['ssc_d'];
    }

    if (strtolower($category) === 'reserved' && isset($matched['reserved_max_error_percent'])) {
        return (float) $matched['reserved_max_error_percent'];
    }
    return (float) $matched['ur_max_error_percent'];
}


