<?php
/**
 * Template Name: Privacy Policy - The Hindu Club
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-4xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-sky-50 dark:bg-sky-950/40 border border-sky-200 dark:border-sky-800 text-sky-800 dark:text-sky-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🛡️ 100% Client-Side Privacy • Zero Server Uploads Guarantee</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Privacy Policy & Data Security
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
      Last Updated: October 2026. We believe candidate privacy is a sovereign right. The Hindu Club does not sell, track, or harvest personal data.
    </p>
  </section>

  <!-- CONTENT BLOCKS -->
  <article class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 sm:p-8 shadow-sm space-y-6 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
    
    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">1. Client-Side Image & Document Processing</h2>
      <p>
        When you use <strong>TheHindu Photo Resizer</strong>, your passport photographs and signatures are processed entirely inside your web browser using HTML5 Canvas APIs. <strong>Your image is never uploaded to any remote server or cloud infrastructure.</strong> It remains inside your device's local memory and is discarded immediately after download.
      </p>
    </div>

    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">2. Typing & Test Analytics Storage</h2>
      <p>
        Metrics such as Words Per Minute (WPM), net speed, accuracy rates, and error logs from our <strong>22-Exam Typing Simulator</strong> and <strong>Computer Proficiency (CPT)</strong> modules are stored strictly in your browser's local storage (`localStorage`). This data is exclusively accessible to you on your machine and cannot be read by our servers.
      </p>
    </div>

    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">3. Community Board & Discussions</h2>
      <p>
        When posting study notes, questions, or requests on our <strong>Community & Study Requests Board</strong>, only the text submitted, author pseudonym, and chosen category are saved to provide community peer support. All submissions pass through client-side and server-side decorum filters to ensure respectful, civil-service-grade academic discourse.
      </p>
    </div>

    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">4. Cookies & Analytics</h2>
      <p>
        The Hindu Club does not utilize intrusive third-party behavioral advertising cookies. Standard session cookies may be used solely for maintaining theme state (Dark / Light mode preferences) and font sizing.
      </p>
    </div>

    <div>
      <h2 class="text-lg font-bold text-ashoka-900 dark:text-white mb-2">5. Data Protection Officer & Contact</h2>
      <p>
        If you have questions regarding this Privacy Policy or wish to request data clearance, please contact our administrative desk at 
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">our Contact Page</a> or message via our official Telegram channel 
        <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">@thehindubackups</a>.
      </p>
    </div>

  </article>

</main>

<?php get_footer(); ?>
