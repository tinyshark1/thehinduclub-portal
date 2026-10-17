<?php
/**
 * Template Name: Tools Hub & Aspirant Utilities Directory
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🔒 100% Client-Side Privacy: Processed Locally In-Browser • Zero Server Uploads</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Official Aspirant Utilities & Examination Tools Directory
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      Free, instantaneous, high-precision tools designed specifically for Indian competitive examination candidates (UPSC Civil Services, SSC CGL/CHSL, IBPS/SBI PO, and Railways). No registrations, no watermarks, no server tracking.
    </p>
  </section>

  <!-- 3 PILLAR TOOLS GRID -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- TOOL 1: PHOTO & SIGNATURE RESIZER -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-sky-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">📷</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800 px-2 py-0.5 rounded">
            HTML5 Canvas 4-in-1
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Exam Document Resizer Studio</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Compress passport photos to exact 20–50 KB, signatures to 10–20 KB, and handwritten declarations to 50–100 KB. Features live Date-of-Photo (DOP) stamp overlay and white background converter.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ UPSC CSE (350×350 px, 20–50 KB)</li>
          <li>✓ SSC CGL / CHSL (3.5×4.5 cm, with Name & DOP)</li>
          <li>✓ IBPS PO / Clerk (4.5×3.5 cm white bg)</li>
          <li>✓ 100% In-Browser Compression</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="block w-full text-center bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Open Photo Resizer Studio →
        </a>
      </div>
    </div>

    <!-- TOOL 2: MULTI-EXAM TYPING & DESCRIPTIVE SIMULATOR -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">⌨️</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded">
            22 Real Exam Tests
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Multi-Exam Typing & Descriptive Simulator</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Benchmarked against rkcnawada & TCS iON: 22 real exam tests for SSC CGL Tier-II (2000 Strokes), IBPS/SBI PO Mains Descriptive (Essay & Letter), Railways RRB CBSTT (10x penalty rule), and High Courts.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ 22 Categorized Real Exam Passages & Prompts</li>
          <li>✓ Banking PO Mains Essay & Letter Live Evaluator</li>
          <li>✓ RRB NTPC 10x Penalty Negative Speed Formula</li>
          <li>✓ TCS iON Examination Interface Mode Toggle</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="block w-full text-center bg-officer-green hover:bg-officer-emerald text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Launch 22-Test Typing Simulator →
        </a>
      </div>
    </div>

    <!-- TOOL 3: EXAM AGE & CUTOFF RECKONER -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-amber-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">🎂</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded">
            Cutoff Reckoner
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Exam Age Eligibility Reckoner</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Reckon your exact age down to the exact day as of statutory commission cut-off dates (01-08-2026 for UPSC, 01-01-2026 for SSC). Computes OBC (+3y), SC/ST (+5y), and PwBD relaxations.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Exact Years, Months & Days Breakdown</li>
          <li>✓ UPSC CSE 2026 (21–32 Yrs as of 01-08-2026)</li>
          <li>✓ SSC CGL 2026 (18–27 / 18–30 / 18–32 Yrs)</li>
          <li>✓ Instant Category-wise Eligibility Verdict</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="block w-full text-center bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Calculate Age Eligibility →
        </a>
      </div>
    </div>

  </section>

  <!-- COMMISSION SPECIFICATIONS MATRIX -->
  <section class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif">Official Examination Commission Requirements Cheat Sheet</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Standard guidelines compiled directly from official commission notifications.</p>
      </div>
      <span class="text-xs font-mono font-bold bg-slate-100 dark:bg-night-800 px-2.5 py-1 rounded text-slate-600 dark:text-slate-300">2026 Edition</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse font-sans">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-850 font-mono text-slate-700 dark:text-slate-300 uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3">Commission</th>
            <th class="p-3">Photo Size & Format</th>
            <th class="p-3">Signature Size</th>
            <th class="p-3">Special Requirements</th>
            <th class="p-3 text-right">Quick Tool</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          <tr>
            <td class="p-3 font-bold text-ashoka-800 dark:text-amber-400 font-mono">UPSC (Civil Services / CDS / NDA)</td>
            <td class="p-3">20 KB – 300 KB (JPG)<br><span class="text-slate-400">Min 350×350 px</span></td>
            <td class="p-3">20 KB – 300 KB<br><span class="text-slate-400">Min 350×350 px</span></td>
            <td class="p-3">3/4 face visible, plain white background, taken within 10 days of notification with candidate name & DOP stamp.</td>
            <td class="p-3 text-right">
              <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">Resize →</a>
            </td>
          </tr>
          <tr>
            <td class="p-3 font-bold text-ashoka-800 dark:text-amber-400 font-mono">SSC (CGL, CHSL, MTS, CPO)</td>
            <td class="p-3">20 KB – 50 KB (JPG/JPEG)<br><span class="text-slate-400">3.5 cm (W) × 4.5 cm (H)</span></td>
            <td class="p-3">10 KB – 20 KB<br><span class="text-slate-400">4.0 cm (W) × 2.0 cm (H)</span></td>
            <td class="p-3">Without cap & spectacles. Frontal view only. Typing speed test required for Tax Assistant / Postal Assistant posts.</td>
            <td class="p-3 text-right">
              <a href="<?php echo esc_url(home_url('/typing-test/')); ?>" class="text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Practice DEST →</a>
            </td>
          </tr>
          <tr>
            <td class="p-3 font-bold text-ashoka-800 dark:text-amber-400 font-mono">IBPS / SBI (PO & Clerk)</td>
            <td class="p-3">20 KB – 50 KB (JPG/JPEG)<br><span class="text-slate-400">200×230 px</span></td>
            <td class="p-3">10 KB – 20 KB<br><span class="text-slate-400">140×60 px, Black Ink</span></td>
            <td class="p-3">Left Thumb Impression (20–50 KB) & Handwritten Declaration in English (50–100 KB) in candidate's own handwriting.</td>
            <td class="p-3 text-right">
              <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">Format All 4 →</a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

</main>

<?php get_footer(); ?>
