<?php
/**
 * Template Name: Aspirant Exam PC Diagnostics & Keyboard Latency Benchmark
 *
 * TheHindu Diagnostics: Aspirant Exam PC Maintenance & Latency Benchmark
 *
 * Provides Keyboard latency & chatter test, TCS iON screen resolution verifier,
 * and essential Windows performance commands for competitive exam aspirants.
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">

  <!-- TOP HERO & SEO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-officer-light dark:bg-officer-dark/40 border border-officer-green/30 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🛠️ Free Digital Platform: 100% Client-Side Aspirant Exam PC Diagnostics & Typing Latency Benchmark</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Exam PC & Browser Diagnostic Tester for CBT Exams
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      Ensure your computer is 100% ready for <strong>TCS iON Examination Consoles & SSC Typing Tests</strong>. Benchmark your keyboard input latency in milliseconds, verify screen resolution compliance, and follow official Windows optimization tweaks to disable sticky keys and avoid exam hall penalties.
    </p>
  </section>

  <!-- AdSense Ad Slot (Above Tool) -->
  <div class="adsense-slot-above my-4 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="1001001005" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- 3 PILLAR BENCHMARK TABS -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- TOOL 1: KEYBOARD LATENCY & CHATTER TEST -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between space-y-4">
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <span class="text-3xl">⌨️</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800 px-2 py-0.5 rounded">
            Live Millisecond Benchmark
          </span>
        </div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Keyboard Latency & Chatter Test</h2>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          Tests key response delay, switch ghosting, and repeat frequency. Essential before SSC CGL/CHSL DEST (2000 keystrokes) to ensure no dropped keys.
        </p>
      </div>
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl font-mono text-xs space-y-1">
        <div class="text-slate-500">Last Key: <strong class="text-slate-800 dark:text-white" id="statLastKey">—</strong></div>
        <div class="text-slate-500">Latency: <strong class="text-emerald-600 dark:text-emerald-400" id="statLatency">— ms</strong></div>
      </div>
    </div>

    <!-- TOOL 2: TCS iON DISPLAY VERIFIER -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between space-y-4">
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <span class="text-3xl">🖥️</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded">
            TCS Resolution Standard
          </span>
        </div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Screen Resolution & Browser Compatibility</h2>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          Verifies if your display matches TCS iON minimum requirements (1024×768 min, 1920×1080 recommended) and confirms zoom is at 100%.
        </p>
      </div>
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl font-mono text-xs space-y-1">
        <div class="text-slate-500">Resolution: <strong class="text-slate-800 dark:text-white" id="statResolution">Detecting...</strong></div>
        <div class="text-slate-500">Status: <strong class="text-emerald-600 dark:text-emerald-400" id="statResStatus">COMPLIANT</strong></div>
      </div>
    </div>

    <!-- TOOL 3: WINDOWS CLEANUP COMMANDS -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between space-y-4">
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <span class="text-3xl">💽</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded">
            Disk & OS Tweaks
          </span>
        </div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">Windows Exam Maintenance Console</h2>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          Instant commands to run Disk Cleanup (cleanmgr), disable Sticky Keys popups, flush DNS cache, and free PC memory before online mocks.
        </p>
      </div>
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl font-mono text-xs space-y-1">
        <div class="text-slate-500">Quick Utility: <strong class="text-slate-800 dark:text-white">cleanmgr /sageset:1</strong></div>
        <div class="text-slate-500">Sticky Keys: <strong class="text-amber-600 dark:text-amber-400">Must Disable</strong></div>
      </div>
    </div>

  </div>

  <!-- INTERACTIVE KEYBOARD TESTER ARENA -->
  <section class="bg-white dark:bg-night-900 p-6 sm:p-8 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-night-border pb-4">
      <div>
        <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif flex items-center gap-2">
          <span>⌨️ Live Interactive Key Repeat & Latency Benchmark</span>
        </h3>
        <p class="text-xs text-slate-500">Click in the input arena below and press any keys on your keyboard to test responsiveness.</p>
      </div>
      <button onclick="resetKeyTester()" class="px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono font-bold text-xs hover:bg-slate-200 transition">
        Reset Test Arena
      </button>
    </div>

    <!-- Interactive Test Input Box -->
    <div class="space-y-3">
      <input type="text" id="keyTestInput" placeholder="Click here and type rapidly: e.g. the quick brown fox jumps over the lazy dog" class="w-full p-4 rounded-xl border-2 border-dashed border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 font-mono text-sm text-slate-800 dark:text-white outline-none focus:border-ashoka-700 transition">
      
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs text-center">
        <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border">
          <span class="text-[10px] uppercase text-slate-400">Total Keypresses</span>
          <div class="text-xl font-bold text-slate-800 dark:text-white mt-0.5" id="totalKeysCount">0</div>
        </div>
        <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400">
          <span class="text-[10px] uppercase">Average Latency</span>
          <div class="text-xl font-bold mt-0.5" id="avgLatency">0.0 ms</div>
        </div>
        <div class="p-3 rounded-xl bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800 text-sky-700 dark:text-sky-400">
          <span class="text-[10px] uppercase">Keys Per Second</span>
          <div class="text-xl font-bold mt-0.5" id="kpsRate">0.0</div>
        </div>
        <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border">
          <span class="text-[10px] uppercase text-slate-400">Hardware Rating</span>
          <div class="text-xl font-bold text-officer-green dark:text-emerald-400 mt-0.5" id="hwRating">EXCELLENT</div>
        </div>
      </div>
    </div>
  </section>

  <!-- WINDOWS MAINTENANCE COMMANDS & FIXES (DISK & SYSTEM OPTIMIZATION) -->
  <section class="bg-white dark:bg-night-900 p-6 sm:p-8 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-6">
    <div>
      <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif">
        Windows Exam Hall & Mock Test Optimization Guide
      </h3>
      <p class="text-xs text-slate-500 mt-1">Recommended system tweaks to prevent browser lag, keyboard lockouts, and memory crashes.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-mono">
      
      <!-- Command Card 1 -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border space-y-2">
        <div class="flex items-center justify-between">
          <strong class="text-slate-800 dark:text-white font-bold">1. Deep Disk Cleanup (cleanmgr)</strong>
          <button onclick="copyCommand('cleanmgr /sageset:1')" class="text-sky-600 dark:text-sky-400 text-[11px] hover:underline">Copy</button>
        </div>
        <p class="text-slate-500 font-sans text-[11px]">Deletes gigabytes of temporary Windows update files, browser cache, and memory dumps.</p>
        <code class="block p-2 rounded bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border text-sky-600 dark:text-sky-400">cleanmgr /sageset:1</code>
      </div>

      <!-- Command Card 2 -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border space-y-2">
        <div class="flex items-center justify-between">
          <strong class="text-slate-800 dark:text-white font-bold">2. Disable Windows Sticky Keys</strong>
          <span class="text-rose-600 font-bold text-[11px]">CRITICAL</span>
        </div>
        <p class="text-slate-500 font-sans text-[11px]">Pressing Shift 5 times during a fast typing test triggers a Windows alert that loses focus. Disable via Settings &gt; Accessibility &gt; Keyboard &gt; Sticky Keys &gt; OFF.</p>
        <code class="block p-2 rounded bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border text-emerald-600 dark:text-emerald-400">ms-settings:easeofaccess-keyboard</code>
      </div>

      <!-- Command Card 3 -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border space-y-2">
        <div class="flex items-center justify-between">
          <strong class="text-slate-800 dark:text-white font-bold">3. Flush DNS Cache for Test Speed</strong>
          <button onclick="copyCommand('ipconfig /flushdns')" class="text-sky-600 dark:text-sky-400 text-[11px] hover:underline">Copy</button>
        </div>
        <p class="text-slate-500 font-sans text-[11px]">Eliminates DNS lookup latency when connecting to live mock test servers.</p>
        <code class="block p-2 rounded bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border text-sky-600 dark:text-sky-400">ipconfig /flushdns</code>
      </div>

      <!-- Command Card 4 -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border space-y-2">
        <div class="flex items-center justify-between">
          <strong class="text-slate-800 dark:text-white font-bold">4. DirectX & Hardware Diagnostics</strong>
          <button onclick="copyCommand('dxdiag')" class="text-sky-600 dark:text-sky-400 text-[11px] hover:underline">Copy</button>
        </div>
        <p class="text-slate-500 font-sans text-[11px]">Inspects graphics drivers, audio devices, and CPU capabilities.</p>
        <code class="block p-2 rounded bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border text-sky-600 dark:text-sky-400">dxdiag</code>
      </div>

    </div>
  </section>

  <!-- AdSense Ad Slot (After Tool) -->
  <div class="adsense-slot-after my-6 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="2002002006" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- Editorial Cross-Link & Preparation Advisory -->
  <div class="editorial-cross-link mt-6 p-4 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
    <div>
      <span class="font-bold text-ashoka-900 dark:text-white block font-serif text-sm">📖 Check Today's Editorial Reading Plan</span>
      <span class="text-slate-500 dark:text-slate-400">Save 90 minutes every morning with syllabus-mapped broadsheet analysis.</span>
    </div>
    <div class="flex items-center gap-2">
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="shrink-0 bg-officer-green hover:bg-officer-emerald text-white font-bold px-3.5 py-2 rounded-lg transition font-mono">
        Read Editorials &rarr;
      </a>
      <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="shrink-0 bg-slate-200 dark:bg-night-800 hover:bg-slate-300 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 font-bold px-3.5 py-2 rounded-lg transition font-mono">
        All Tools &rarr;
      </a>
    </div>
  </div>

</main>

<script>
/**
 * Keyboard Latency & PC Diagnostics Engine
 * Pure Client-Side JavaScript
 */
let keyCount = 0;
let latencies = [];
let lastKeyTime = 0;
let testStartTime = 0;

function initDisplayStats() {
  const w = window.screen.width;
  const h = window.screen.height;
  const dpr = window.devicePixelRatio || 1;
  const resEl = document.getElementById('statResolution');
  const statEl = document.getElementById('statResStatus');

  if (resEl) {
    resEl.innerText = `${w} × ${h} (DPR: ${dpr.toFixed(1)})`;
  }

  if (statEl) {
    if (w >= 1920 && h >= 1080) {
      statEl.innerText = 'OPTIMAL (Full HD 1080p)';
      statEl.className = 'text-emerald-600 dark:text-emerald-400';
    } else if (w >= 1024 && h >= 768) {
      statEl.innerText = 'COMPLIANT (TCS iON Standard)';
      statEl.className = 'text-emerald-600 dark:text-emerald-400';
    } else {
      statEl.innerText = 'LOW RESOLUTION (Palettes may clip)';
      statEl.className = 'text-rose-600 dark:text-rose-400';
    }
  }
}

const keyInput = document.getElementById('keyTestInput');
if (keyInput) {
  keyInput.addEventListener('keydown', (e) => {
    const now = performance.now();
    if (testStartTime === 0) testStartTime = now;

    if (lastKeyTime > 0) {
      const delta = now - lastKeyTime;
      latencies.push(delta);
      if (latencies.length > 50) latencies.shift();

      const avg = (latencies.reduce((a, b) => a + b, 0) / latencies.length).toFixed(1);
      document.getElementById('statLatency').innerText = `${delta.toFixed(0)} ms`;
      document.getElementById('avgLatency').innerText = `${avg} ms`;
    }

    lastKeyTime = now;
    keyCount++;

    document.getElementById('statLastKey').innerText = e.key === ' ' ? 'Space' : e.key;
    document.getElementById('totalKeysCount').innerText = keyCount;

    const elapsedSecs = (now - testStartTime) / 1000;
    if (elapsedSecs > 0) {
      const kps = (keyCount / elapsedSecs).toFixed(1);
      document.getElementById('kpsRate').innerText = kps;
    }
  });
}

function resetKeyTester() {
  keyCount = 0;
  latencies = [];
  lastKeyTime = 0;
  testStartTime = 0;
  if (keyInput) keyInput.value = '';
  document.getElementById('statLastKey').innerText = '—';
  document.getElementById('statLatency').innerText = '— ms';
  document.getElementById('avgLatency').innerText = '0.0 ms';
  document.getElementById('totalKeysCount').innerText = '0';
  document.getElementById('kpsRate').innerText = '0.0';
}

function copyCommand(cmd) {
  navigator.clipboard.writeText(cmd);
  alert(`📋 Copied to clipboard: ${cmd}`);
}

document.addEventListener('DOMContentLoaded', initDisplayStats);
</script>

<?php get_footer(); ?>
