<?php
/**
 * Template Name: About Us - The Hindu Club
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-4xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🏛️ The Hindu Club • Sovereign Aspirant Mentorship Desk</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      About The Hindu Club
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
      <em>Read Smart. Rank Higher.</em> A sovereign, ad-free educational portal empowering Indian civil services and competitive examination aspirants with structured editorial syntheses and zero-server-upload client-side tools.
    </p>
  </section>

  <!-- CONTENT BLOCKS -->
  <article class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 sm:p-8 shadow-sm space-y-6 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
    
    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">Our Core Mission & Philosophy</h2>
      <p>
        Founded by civil services mentors and competitive examination scholars, <strong>The Hindu Club (thehindu.club)</strong> was built to eliminate the noise, commercial exploitation, and predatory subscriptions rampant in exam preparation. Every morning, national broadsheet editorials are synthesized into high-yield, syllabus-tagged analytical notes aligned strictly with UPSC General Studies Papers I–IV, SSC Tier-1/Tier-2 modules, and Banking PO descriptive standards.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border space-y-2">
        <h3 class="font-bold text-ashoka-800 dark:text-sky-400 text-sm">📰 Editorial Synthesis Engine</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Daily editorial analyses provide context, historical grounding, constitutional touchpoints, international perspectives, and pre-crafted UPSC Mains model questions.
        </p>
      </div>

      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border space-y-2">
        <h3 class="font-bold text-officer-green dark:text-emerald-400 text-sm">🛡️ Client-Side Sovereignty</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Our digital utilities—including the Photo Resizer, 22-Exam Typing Simulator, Age Reckoner, and Normalizer—execute 100% locally in your browser. No files, marks, or personal documents are ever uploaded to our servers.
        </p>
      </div>
    </div>

    <div class="pt-2">
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">Examination Streams We Cover</h2>
      <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
        <li><strong>Union Public Service Commission (UPSC):</strong> Civil Services Examination (CSE IAS/IPS/IFS), Combined Defence Services (CDS), National Defence Academy (NDA), Central Armed Police Forces (CAPF AC).</li>
        <li><strong>Staff Selection Commission (SSC):</strong> Combined Graduate Level (CGL), CHSL (10+2), Multi-Tasking Staff (MTS & Havaldar), Sub-Inspector in Delhi Police & CAPFs (CPO), GD Constable.</li>
        <li><strong>Banking & Insurance:</strong> IBPS PO & Clerk, SBI PO & Junior Associates, RBI Grade B Officers, NIACL AO, ESIC SSO.</li>
        <li><strong>Indian Railways:</strong> RRB Non-Technical Popular Categories (NTPC), Assistant Loco Pilot (ALP), Technicians, Level-1 Group D.</li>
      </ul>
    </div>

    <div class="pt-4 border-t border-slate-100 dark:border-night-border flex flex-wrap items-center justify-between gap-4">
      <div class="text-xs font-mono text-slate-500 dark:text-slate-400">
        Official Telegram Desk: <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">@thehindubackups</a>
      </div>
      <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="bg-ashoka-900 dark:bg-sky-600 hover:bg-ashoka-800 dark:hover:bg-sky-500 text-white font-bold px-4 py-2 rounded-xl text-xs transition">
        Explore Aspirant Tools →
      </a>
    </div>

  </article>

</main>

<?php get_footer(); ?>
