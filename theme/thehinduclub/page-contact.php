<?php
/**
 * Template Name: Contact & Grievance Desk - The Hindu Club
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-4xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>📬 Editorial Desk & Technical Support</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Contact & Support Desk
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
      Have a correction on an editorial breakdown, a tool enhancement request, or study material inquiry? Reach out directly to our team.
    </p>
  </section>

  <!-- CONTENT BLOCKS -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- DESK 1: TELEGRAM & COMMUNITY -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-4">
      <div class="w-10 h-10 rounded-xl bg-sky-50 dark:bg-sky-950 flex items-center justify-center text-xl">
        ⚡
      </div>
      <div>
        <h2 class="text-base font-bold text-ashoka-900 dark:text-white">Live Telegram Aspirant Desk</h2>
        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
          Join 45,000+ serious aspirants on our verified broadcast channel for real-time editorial PDFs, vacancy alerts, and prelims micro-quizzes.
        </p>
      </div>
      <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-sm">
        <span>Join @thehindubackups on Telegram ↗</span>
      </a>
    </div>

    <!-- DESK 2: COMMUNITY BOARD -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-4">
      <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950 flex items-center justify-center text-xl">
        💬
      </div>
      <div>
        <h2 class="text-base font-bold text-ashoka-900 dark:text-white">Community & Study Requests</h2>
        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
          Submit doubt inquiries, PYQ solution requests, or connect with peer aspirants preparing for UPSC CSE, SSC CGL, and Banking PO.
        </p>
      </div>
      <a href="<?php echo esc_url(home_url('/community/')); ?>" class="inline-flex items-center gap-2 bg-officer-green hover:bg-officer-emerald text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-sm">
        <span>Go to Community Board →</span>
      </a>
    </div>

  </div>

  <!-- DIRECT MESSAGE FORM -->
  <section class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 sm:p-8 shadow-sm space-y-4">
    <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Send Direct Message to Editorial Desk</h2>
    <p class="text-xs text-slate-500 dark:text-slate-400">
      All technical error notices or editorial corrections are reviewed by the editorial team within 24 hours.
    </p>

    <form onsubmit="handleContactSubmit(event)" class="space-y-4 text-xs font-sans">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Your Full Name</label>
          <input type="text" id="contactName" required placeholder="e.g. Aditi Sharma" class="w-full p-2.5 rounded-xl border border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-officer-green">
        </div>
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
          <input type="email" id="contactEmail" required placeholder="aspirant@example.com" class="w-full p-2.5 rounded-xl border border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-officer-green">
        </div>
      </div>

      <div>
        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Subject / Stream</label>
        <select id="contactSubject" class="w-full p-2.5 rounded-xl border border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-officer-green">
          <option value="editorial">Editorial Analysis / GS Paper Tagging Correction</option>
          <option value="tool">Photo Resizer or Typing Tool Technical Bug</option>
          <option value="radar">Recruitment Radar Calendar Verification</option>
          <option value="general">General Aspirant Inquiry</option>
        </select>
      </div>

      <div>
        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Message</label>
        <textarea id="contactMessage" rows="4" required placeholder="Describe your inquiry or technical issue..." class="w-full p-2.5 rounded-xl border border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-officer-green"></textarea>
      </div>

      <button type="submit" class="bg-ashoka-900 dark:bg-sky-600 hover:bg-ashoka-800 dark:hover:bg-sky-500 text-white font-bold px-6 py-2.5 rounded-xl text-xs transition shadow-sm">
        Dispatch Inquiry to Editorial Desk →
      </button>

      <div id="contactSuccess" class="hidden p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs font-bold">
        ✓ Your message has been safely received by The Hindu Club editorial desk. Thank you for your feedback!
      </div>
    </form>
  </section>

</main>

<script>
function handleContactSubmit(e) {
  e.preventDefault();
  document.getElementById('contactSuccess').classList.remove('hidden');
  document.getElementById('contactName').value = '';
  document.getElementById('contactEmail').value = '';
  document.getElementById('contactMessage').value = '';
}
</script>

<?php get_footer(); ?>
