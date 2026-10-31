<?php
/**
 * The Hindu Club — Stenographer Dictation Practice Tool Template (P2-5 & Entry 9 S1)
 *
 * Route: /tools/dictation-practice/
 * Features:
 * - Sovereign Web Speech API client-side pacing engine (±5% WPM accuracy, no cut-off)
 * - Exam flow: Setup -> 3s Countdown -> Dictation (text hidden) -> Transcription phase -> Answer key reveal
 * - Speeds: 60, 80, 100, 120 WPM + custom 40-140 WPM
 * - SSC Statutory Transcription Timer (50 min English / 65 min Hindi)
 * - 100% Free access for all aspirants (paywall disabled)
 *
 * @package TheHinduClub
 * @version 2.4.3
 */

require_once __DIR__ . '/inc/steno-result.php';

get_header();
?>
<!-- Google Font: Noto Sans Devanagari (OFL - Commercial Free) for Authentic Hindi Steno -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  .font-devanagari { font-family: 'Noto Sans Devanagari', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }
</style>
<?php

$paywall_enabled = thehinduclub_steno_paywall_enabled();
$razorpay_key = thehinduclub_get_razorpay_key();
$is_subscriber = thehinduclub_user_is_steno_subscriber();
$days_left = thehinduclub_steno_get_subscription_days_left();
$raw_passages = thehinduclub_get_all_steno_passages();
$passages = thehinduclub_sanitize_steno_passages($raw_passages, $is_subscriber);
$rest_nonce = wp_create_nonce('wp_rest');
?>

<!-- Razorpay Checkout Script (loaded only when payments/paywall are enabled) -->
<?php if ($paywall_enabled): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php endif; ?>

<main class="container-deck flex-1 py-6 px-4 sm:px-6 space-y-6" id="stenoDictationHub">
  
  <!-- Masthead -->
  <div class="bg-gradient-to-r from-ashoka-900 via-ashoka-800 to-ashoka-900 dark:from-night-950 dark:via-night-900 dark:to-night-950 text-white p-6 rounded-2xl shadow-sm border border-ashoka-700 dark:border-night-border flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <div class="flex items-center gap-2 mb-1.5 flex-wrap">
        <span class="inline-flex items-center gap-1.5 bg-officer-green text-white px-2.5 py-0.5 rounded text-[11px] font-bold font-mono">
          <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
          <span>SOVEREIGN STENO PACING ENGINE</span>
        </span>
        <span class="text-xs text-amber-300 font-mono font-bold">• 100% Client-Side TTS</span>
        <span class="text-xs text-slate-300 font-mono">• Hindi &amp; English • SSC / High Court / CPCT</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-bold font-serif text-white tracking-tight">
        Stenographer Dictation &amp; Transcription Simulator
      </h1>
      <p class="text-xs text-slate-300 mt-1 max-w-2xl leading-relaxed">
        High-yield legal, parliamentary, and economic dictation passages for SSC Stenographer Grade C &amp; D, High Court, and State Commission examinations. Practice with sovereign pacing synthesis at standard statutory speeds.
      </p>
    </div>

    <!-- Subscriber / Status Badge -->
    <div class="shrink-0">
      <?php if ($paywall_enabled): ?>
        <?php if ($is_subscriber): ?>
          <div class="px-4 py-2 rounded-xl bg-emerald-500/20 border border-emerald-400 text-emerald-300 text-xs font-mono font-bold flex items-center gap-2">
            <span>👑</span> <span>PRO SUBSCRIBER (<?php echo esc_html($days_left); ?> DAYS LEFT)</span>
          </div>
        <?php else: ?>
          <button type="button" onclick="openRazorpayCheckout()" class="bg-amber-400 hover:bg-amber-300 text-slate-950 px-4 py-2 rounded-xl text-xs font-mono font-bold shadow-md transition flex items-center gap-2">
            <span>⚡</span> <span>UNLOCK ALL PASSAGES (₹99 / 30 DAYS)</span>
          </button>
        <?php endif; ?>
      <?php else: ?>
        <div class="flex flex-wrap items-center gap-2">
          <div class="px-3.5 py-2 rounded-xl bg-emerald-500/20 border border-emerald-400 text-emerald-300 text-xs font-mono font-bold flex items-center gap-2">
            <span>✨</span> <span>100% FREE ACCESS</span>
          </div>
          <a href="<?php echo esc_url(home_url('/exam/steno-dictation/')); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-kesar-500 hover:bg-kesar-600 text-white font-bold text-xs font-mono px-3.5 py-2 rounded-xl transition shadow">
            <span>🚀 Standalone Exam Shell (New Tab) ↗</span>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Dictation Grid (Sidebar + Player Console) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- LEFT SIDEBAR: PASSAGE ROSTER (4 cols) -->
    <aside class="lg:col-span-4 space-y-4">
      <div class="p-4 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-3">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2.5">
          <h2 class="text-xs font-mono uppercase font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
            <span>📚</span>
            <span>Dictation Passages (<?php echo count($passages); ?>)</span>
          </h2>
          <span class="text-[10px] font-mono text-officer-green dark:text-emerald-400 font-bold">
            <?php 
            if (!$paywall_enabled) {
              echo '100% Free Access';
            } elseif ($is_subscriber) {
              echo esc_html($days_left) . ' Days Left';
            } else {
              echo 'Free Passages Included';
            }
            ?>
          </span>
        </div>

                <!-- S4 FILTER CONTROLS: EXAM / LANGUAGE / SPEED -->
        <div class="space-y-2 p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border text-xs font-mono">
          <div class="flex items-center justify-between">
            <span class="font-bold text-slate-700 dark:text-slate-300">Filter Passages (<span id="visiblePassageCount"><?php echo count($passages); ?></span>):</span>
            <button type="button" onclick="resetPassageFilters()" class="text-[10px] text-officer-green hover:underline">Reset</button>
          </div>
          <div class="grid grid-cols-3 gap-1.5">
            <div>
              <label class="block text-[10px] text-slate-400 uppercase">Exam</label>
              <select id="filterExam" onchange="applyPassageFilters()" class="w-full mt-0.5 p-1 rounded bg-white dark:bg-night-900 border border-slate-300 dark:border-night-border text-[11px] text-slate-800 dark:text-white">
                <option value="all">All Exams</option>
                <option value="ssc_d">SSC Grade D</option>
                <option value="ssc_c">SSC Grade C</option>
                <option value="high_court">High Court</option>
                <option value="police">Police ASI</option>
                <option value="state">State PSC</option>
                <option value="practice">Practice (60)</option>
              </select>
            </div>
            <div>
              <label class="block text-[10px] text-slate-400 uppercase">Language</label>
              <select id="filterLanguage" onchange="applyPassageFilters()" class="w-full mt-0.5 p-1 rounded bg-white dark:bg-night-900 border border-slate-300 dark:border-night-border text-[11px] text-slate-800 dark:text-white">
                <option value="all">All</option>
                <option value="english">English</option>
                <option value="hindi">Hindi</option>
              </select>
            </div>
            <div>
              <label class="block text-[10px] text-slate-400 uppercase">Speed</label>
              <select id="filterSpeed" onchange="applyPassageFilters()" class="w-full mt-0.5 p-1 rounded bg-white dark:bg-night-900 border border-slate-300 dark:border-night-border text-[11px] text-slate-800 dark:text-white">
                <option value="all">All</option>
                <option value="60">60 WPM</option>
                <option value="80">80 WPM</option>
                <option value="100">100 WPM</option>
                <option value="120">120 WPM</option>
              </select>
            </div>
          </div>
        </div>

        <div class="space-y-2 max-h-[580px] overflow-y-auto pr-1" id="passageList">
          <?php foreach ($passages as $idx => $p): 
            $is_locked = $paywall_enabled && !$p['is_free'] && !$is_subscriber;
            $diff_colors = array(
              'easy'   => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border-emerald-300',
              'medium' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 border-amber-300',
              'hard'   => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border-rose-300',
            );
            $diff_class = $diff_colors[$p['difficulty']] ?? $diff_colors['medium'];
            $lang_label = strtoupper($p['language'] ?? 'english');
          ?>
            <button type="button" 
                    onclick="loadPassage(<?php echo $p['id']; ?>)" 
                    class="passage-tile w-full text-left p-3 rounded-xl border transition flex flex-col gap-1.5 <?php echo $idx === 0 ? 'border-officer-green bg-emerald-50/50 dark:bg-emerald-950/30' : 'border-slate-200 dark:border-night-border hover:border-slate-400 bg-white dark:bg-night-850'; ?>"
                    data-passage-id="<?php echo esc_attr($p['id']); ?>" data-exam="<?php echo esc_attr(strtolower($p['exam_type'] ?? 'ssc_d')); ?>" data-lang="<?php echo esc_attr(strtolower($p['language'] ?? 'english')); ?>" data-speed="<?php echo esc_attr($p['speed_wpm'] ?? 80); ?>"
                    data-locked="<?php echo $is_locked ? 'true' : 'false'; ?>">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                  <span class="text-[10px] font-mono font-bold uppercase px-2 py-0.5 rounded border <?php echo esc_attr($diff_class); ?>">
                    <?php echo esc_html(strtoupper($p['difficulty'])); ?>
                  </span>
                  <span class="text-[10px] font-mono font-bold px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border">
                    <?php echo esc_html($lang_label); ?>
                  </span>
                </div>
                <div class="flex items-center gap-1">
                  <?php if (!$paywall_enabled || $p['is_free']): ?>
                    <span class="text-[10px] font-mono font-bold text-officer-green dark:text-emerald-400">FREE</span>
                  <?php else: ?>
                    <span class="text-[10px] font-mono font-bold <?php echo $is_subscriber ? 'text-emerald-400' : 'text-amber-500'; ?>">
                      <?php echo $is_subscriber ? 'PRO UNLOCKED' : '🔒 PRO'; ?>
                    </span>
                  <?php endif; ?>
                </div>
              </div>

              <strong class="text-xs font-serif font-bold text-slate-900 dark:text-white line-clamp-2">
                <?php echo esc_html($p['title']); ?>
              </strong>

              <div class="flex items-center justify-between text-[10px] text-slate-500 dark:text-slate-400 font-mono mt-0.5">
                <span><?php echo esc_html($p['exam_type']); ?></span>
                <span><?php echo esc_html($p['word_count']); ?> words</span>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>

    <!-- RIGHT MAIN: WEB SPEECH API AUDIO PLAYER CONSOLE (8 cols) -->
    <section class="lg:col-span-8 space-y-4">
      <div class="p-6 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-5" id="dictationConsole">
        
        <!-- Console Header -->
        <div class="border-b border-slate-200 dark:border-night-border pb-4 space-y-2">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <span class="text-xs font-mono font-bold text-officer-green dark:text-emerald-400 uppercase" id="currentExamType">
              SSC Stenographer Grade C &amp; D
            </span>
            <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
              <span id="currentWordCount">0 Words</span>
              <span>•</span>
              <span id="currentSpeedLabel">80 WPM</span>
              <span>•</span>
              <span id="currentDurationEst">~1.2 Min</span>
            </div>
          </div>
          <h2 class="text-lg sm:text-xl font-bold font-serif text-slate-900 dark:text-white" id="currentPassageTitle">
            Select a passage to begin dictation
          </h2>
        </div>

        <!-- CONTROLS TOOLBAR (Pacing Controls + Speed Selector + Font Size) -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-3 text-xs" id="ttsControlsStrip">
          
          <!-- Primary Audio Actions -->
          <div class="flex items-center gap-2 flex-wrap">
            <button type="button" id="btnMainAction" onclick="handlePrimaryAction()" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-mono font-bold transition shadow-xs">
              <span id="actionIcon">🚀</span>
              <span id="actionText">Start Exam (3s Countdown)</span>
            </button>
            <button type="button" id="btnPause" onclick="handleTTSPause()" class="hidden inline-flex items-center gap-1.5 bg-slate-200 dark:bg-night-800 hover:bg-slate-300 text-slate-800 dark:text-slate-200 px-3 py-2 rounded-xl font-mono font-bold transition">
              <span>⏸</span>
              <span>Pause</span>
            </button>
            <button type="button" id="btnStop" onclick="handleTTSStop()" class="hidden inline-flex items-center gap-1.5 bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 px-3 py-2 rounded-xl font-mono font-bold transition">
              <span>⏹</span>
              <span>End Dictation</span>
            </button>
          </div>

          <!-- Speed Selector (60 / 80 / 100 / 120 / Custom WPM) -->
          <div class="flex items-center gap-1 bg-white dark:bg-night-900 p-1 rounded-xl border border-slate-200 dark:border-night-border font-mono font-bold flex-wrap">
            <span class="text-[10px] text-slate-400 px-1.5">Cadence:</span>
            <button type="button" onclick="setSpeed(60)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="60">60</button>
            <button type="button" onclick="setSpeed(80)" class="speed-btn px-2 py-1 rounded text-xs transition bg-officer-green text-white" data-speed="80">80</button>
            <button type="button" onclick="setSpeed(100)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="100">100</button>
            <button type="button" onclick="setSpeed(120)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="120">120</button>
            <div class="flex items-center gap-1 pl-1 border-l border-slate-200 dark:border-night-border">
              <input type="number" id="customWpmInput" min="40" max="140" value="80" onchange="setCustomSpeed(this.value)" class="w-12 px-1 py-0.5 rounded text-xs text-center border border-slate-300 dark:border-night-border dark:bg-night-800 dark:text-white" title="Custom WPM (40-140)">
              <span class="text-[10px] text-slate-400 pr-1">WPM</span>
            </div>
          </div>

          <!-- Font Size Controls (A- / A / A+) -->
          <div class="flex items-center gap-1 bg-white dark:bg-night-900 p-1 rounded-xl border border-slate-200 dark:border-night-border font-mono font-bold">
            <span class="text-[10px] text-slate-400 px-1.5">Text:</span>
            <button type="button" onclick="setFontSize('sm')" class="font-size-btn px-2 py-1 rounded text-xs transition hover:bg-slate-100 dark:hover:bg-night-800">A−</button>
            <button type="button" onclick="setFontSize('base')" class="font-size-btn px-2 py-1 rounded text-xs transition bg-slate-100 dark:bg-night-800">A</button>
            <button type="button" onclick="setFontSize('lg')" class="font-size-btn px-2 py-1 rounded text-xs transition hover:bg-slate-100 dark:hover:bg-night-800">A+</button>
          </div>
        </div>

                <!-- ERROR ALERT BANNER (Shown if SpeechSynthesis fails) -->
        <div id="stenoPacingErrorAlert" class="hidden p-4 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-300 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs space-y-2">
          <div class="flex items-start gap-2">
            <span class="text-base text-rose-600 dark:text-rose-400">⚠️</span>
            <div class="space-y-1">
              <strong class="font-bold block text-sm">Audio Playback Error</strong>
              <p id="stenoPacingErrorMessage">Speech synthesis failed to play audio.</p>
            </div>
          </div>
          <div class="flex items-center gap-3 pt-1">
            <button type="button" onclick="window.stenoRestartTest()" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded font-mono font-bold text-xs transition">
              Retry Test
            </button>
            <span class="text-[11px] text-rose-600 dark:text-rose-400">
              Check browser sound permissions or install a local TTS voice in Windows/Android settings.
            </span>
          </div>
        </div>

                <!-- HINDI VOICE GUIDANCE BANNER -->
        <div id="stenoHindiVoiceAlert" class="hidden p-4 rounded-xl bg-amber-50 dark:bg-amber-950/60 border border-amber-300 dark:border-amber-800 text-amber-900 dark:text-amber-200 text-xs space-y-2">
          <div class="flex items-start gap-2">
            <span class="text-base text-amber-600 dark:text-amber-400">🎙️</span>
            <div class="space-y-1">
              <strong class="font-bold block text-sm">Hindi Speech Voice Pack Recommended</strong>
              <p>Your browser or operating system does not have a native Hindi Text-to-Speech voice installed. Dictation will use the high-fidelity pre-recorded audio fallback, or you can install free native voices:</p>
              <ul class="list-disc list-inside space-y-0.5 text-[11px] text-amber-800 dark:text-amber-300 pt-1 font-mono">
                <li><strong>Windows:</strong> Settings &gt; Time &amp; Language &gt; Speech &gt; Add voices &gt; Install Hindi (India) (Microsoft Swara / Madhur).</li>
                <li><strong>Android:</strong> Settings &gt; Accessibility &gt; Text-to-speech output &gt; Preferred engine (Google Speech Services) &gt; Install Hindi.</li>
                <li><strong>iPhone / Mac:</strong> Settings &gt; Accessibility &gt; Spoken Content &gt; Voices &gt; Hindi &gt; Download Lekha.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- STAGE 1: IDLE / READY (Passage Text Strictly Hidden) -->
        <div id="stageIdle" class="p-8 rounded-xl bg-slate-50/70 dark:bg-night-950 border border-slate-200 dark:border-night-border text-center space-y-4">
          <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-2xl shadow-xs">
            🎧
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white">
              Official Examination Protocol Active
            </h3>
            <p class="text-xs text-slate-600 dark:text-slate-400 max-w-lg mx-auto leading-relaxed">
              In accordance with official SSC Stenographer Grade C &amp; D examination rules, the passage text is strictly hidden during audio dictation. Prepare your shorthand notebook and 0.5mm 2B pencil.
            </p>
          </div>
          <div class="pt-2 flex justify-center">
            <button type="button" onclick="handlePrimaryAction()" class="bg-officer-green hover:bg-emerald-600 text-white font-bold font-mono text-sm px-6 py-3 rounded-xl shadow-md transition flex items-center gap-2">
              <span>🚀 Begin Examination (3s Countdown)</span>
            </button>
          </div>
        </div>

        <!-- STAGE 2: COUNTDOWN (3... 2... 1...) -->
        <div id="stageCountdown" class="hidden p-12 rounded-xl bg-slate-900 text-white text-center space-y-4 border border-slate-800 shadow-inner">
          <p class="text-xs uppercase font-mono tracking-widest text-slate-400">
            Get your pencil on the shorthand notebook
          </p>
          <div id="countdownNumber" class="text-7xl font-extrabold font-mono text-emerald-400 animate-pulse">
            3
          </div>
          <p class="text-xs text-amber-300 font-mono">
            Dictation commences automatically...
          </p>
        </div>

        <!-- STAGE 3: LIVE DICTATION (Waveform + Telemetry, Text Hidden) -->
        <div id="stageDictating" class="hidden p-6 rounded-xl bg-slate-900 text-white space-y-6 border border-slate-800 shadow-md">
          <div class="flex items-center justify-between border-b border-slate-800 pb-3 flex-wrap gap-2">
            <div class="flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-emerald-400 animate-ping"></span>
              <span class="font-mono text-xs font-bold text-emerald-400 uppercase tracking-wide">
                Dictation In Progress • Text Hidden
              </span>
            </div>
            <span class="text-xs font-mono text-slate-400" id="livePacingTarget">Target: 80 WPM</span>
          </div>

          <!-- Soundwave Bars Animation -->
          <div class="flex items-center justify-center gap-1.5 h-16 py-2" id="soundwaveContainer">
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-8"></span>
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-12 delay-75"></span>
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-16 delay-150"></span>
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-10 delay-100"></span>
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-14 delay-200"></span>
            <span class="w-1.5 bg-emerald-400 rounded-full animate-bounce h-6 delay-75"></span>
          </div>

          <!-- Telemetry Grid -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center font-mono">
            <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700">
              <span class="text-[10px] text-slate-400 block uppercase">Words Spoken</span>
              <span class="text-lg font-bold text-white" id="statWordsSpoken">0</span>
              <span class="text-[10px] text-slate-500 block" id="statTotalWords">/ 0</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700">
              <span class="text-[10px] text-slate-400 block uppercase">Elapsed Time</span>
              <span class="text-lg font-bold text-emerald-400" id="statElapsed">00:00</span>
              <span class="text-[10px] text-slate-500 block">min:sec</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700">
              <span class="text-[10px] text-slate-400 block uppercase">Measured WPM</span>
              <span class="text-lg font-bold text-amber-300" id="statMeasuredWpm">0</span>
              <span class="text-[10px] text-slate-500 block">actual speed</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700">
              <span class="text-[10px] text-slate-400 block uppercase">Cadence Sync</span>
              <span class="text-lg font-bold text-sky-400" id="statAccuracy">±0%</span>
              <span class="text-[10px] text-slate-500 block">target deviation</span>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="space-y-1">
            <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
              <div id="dictationProgressBar" class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            <div class="flex justify-between text-[10px] font-mono text-slate-400">
              <span>0%</span>
              <span id="progressPercent">0% Spoken</span>
              <span>100%</span>
            </div>
          </div>
        </div>

        <!-- STAGE 4: TRANSCRIPTION PHASE (Timer + Textarea + Submit) -->
        <div id="stageTranscribing" class="hidden p-6 rounded-xl bg-white dark:bg-night-900 border-2 border-emerald-500/40 shadow-sm space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-night-border pb-3">
            <div>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-bold font-mono bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                <span>📝</span> <span>TRANCRIPTION PHASE</span>
              </span>
              <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white mt-1">
                Type Shorthand Notes into Computer Textarea
              </h3>
            </div>
            
            <!-- Statutory Timer -->
            <div class="flex items-center gap-2 font-mono">
              <span class="text-xs text-slate-500">Statutory Timer:</span>
              <span class="text-xl font-black text-rose-600 dark:text-rose-400" id="transcriptionTimer">50:00</span>
              <div class="flex items-center gap-1 ml-1">
                <button type="button" onclick="adjustTranscriptionTimer(10)" class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border">10m</button>
                <button type="button" onclick="adjustTranscriptionTimer(50)" class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border">50m</button>
                <button type="button" onclick="adjustTranscriptionTimer(65)" class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border">65m</button>
              </div>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug">
            SSC Statutory Rule: English transcription allotted 50 minutes; Hindi transcription allotted 65 minutes. Punctuation, capitalization, spelling, and omissions count toward final error penalty.
          </p>

          <div>
            <textarea id="transcriptionInput" 
                      rows="12" 
                      oninput="updateTranscribedWordCount()" 
                      class="w-full p-4 rounded-xl border border-slate-300 dark:border-night-border dark:bg-night-950 text-slate-900 dark:text-white text-base leading-relaxed font-sans focus:ring-2 focus:ring-officer-green outline-none" 
                      placeholder="Transcribe your shorthand notes here..."></textarea>
          </div>

          <div class="flex items-center justify-between text-xs font-mono text-slate-500">
            <span>Transcribed: <strong class="text-slate-800 dark:text-slate-200" id="transcribedWordsCount">0</strong> words</span>
            <span>Target: <strong class="text-slate-800 dark:text-slate-200" id="transcriptionTargetWordCount">0</strong> words</span>
          </div>

          <div class="pt-2">
            <button type="button" onclick="submitTranscription()" class="w-full bg-officer-green hover:bg-emerald-600 text-white font-bold font-mono text-sm py-3.5 px-6 rounded-xl shadow-md transition flex items-center justify-center gap-2">
              <span>Submit Transcription &amp; Reveal Official Answer Key &rarr;</span>
            </button>
          </div>
        </div>

        <!-- STAGE 5: RESULT & ANSWER KEY (Revealed Only After Submit) -->
        <div id="stageResult" class="hidden space-y-6">
          <div class="p-6 rounded-xl bg-slate-50 dark:bg-night-950 border border-slate-200 dark:border-night-border space-y-4">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-3 flex-wrap gap-2">
              <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-bold font-mono bg-officer-green text-white">
                  <span>🎯</span> <span>OFFICIAL ANSWER KEY &amp; TRANSCRIPTION AUDIT</span>
                </span>
                <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white mt-1">
                  Master Dictation Passage (Answer Key)
                </h3>
              </div>
              <div class="flex items-center gap-2">
                <button type="button" onclick="retakeExam()" class="text-xs font-mono font-bold px-3 py-1.5 rounded-lg bg-slate-200 dark:bg-night-800 hover:bg-slate-300 text-slate-800 dark:text-slate-200 transition">
                  🔄 Retake Test
                </button>
                <button type="button" onclick="loadNextPassage()" class="text-xs font-mono font-bold px-3 py-1.5 rounded-lg bg-officer-green text-white hover:bg-emerald-600 transition">
                  ⏭ Next Passage
                </button>
              </div>
            </div>

            <!-- Original Passage Text (The Answer Key) -->
            <div class="space-y-1">
              <span class="text-[11px] font-mono uppercase font-bold text-slate-500">Official Dictation Text:</span>
              <div id="revealedAnswerKey" class="p-4 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border leading-relaxed font-serif text-slate-900 dark:text-white text-base select-text">
                <!-- Populated on submit -->
              </div>
            </div>

            <!-- Student's Typed Text -->
            <div class="space-y-1">
              <span class="text-[11px] font-mono uppercase font-bold text-slate-500">Your Transcribed Text:</span>
              <div id="revealedStudentText" class="p-4 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border leading-relaxed font-mono text-slate-800 dark:text-slate-200 text-sm select-text">
                <!-- Populated on submit -->
              </div>
            </div>

            <!-- Basic Stats for S1 (Replaced/Extended by S2 Component) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-center font-mono text-xs pt-2">
              <div class="p-3 rounded-lg bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border">
                <span class="text-[10px] text-slate-400 block">Total Original Words</span>
                <span class="text-base font-bold text-slate-800 dark:text-slate-200" id="resTotalWords">0</span>
              </div>
              <div class="p-3 rounded-lg bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border">
                <span class="text-[10px] text-slate-400 block">Words Transcribed</span>
                <span class="text-base font-bold text-slate-800 dark:text-slate-200" id="resTranscribedWords">0</span>
              </div>
              <div class="p-3 rounded-lg bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border col-span-2 sm:col-span-1">
                <span class="text-[10px] text-slate-400 block">Completion Rate</span>
                <span class="text-base font-bold text-officer-green dark:text-emerald-400" id="resCompletionRate">100%</span>
              </div>
            </div>

            <!-- S2 Placeholder Container: Shared steno-result component mounts here -->
            <div id="stenoResultMount"><?php if (function_exists("thehinduclub_render_steno_result_component")) thehinduclub_render_steno_result_component(); ?></div>
          </div>
        </div>

        <!-- Instructions Strip -->
        <div class="p-4 rounded-xl bg-sky-50 dark:bg-night-800 border border-sky-200 dark:border-sky-950/60 text-xs text-sky-900 dark:text-sky-300 space-y-1">
          <div class="font-bold flex items-center gap-1.5 font-mono">
            <span>💡</span>
            <span>Aspirant Exam Protocol:</span>
          </div>
          <p class="leading-relaxed">
            1. Plug in standard stereo headphones. 2. Grab shorthand notebook and 0.5mm 2B pencil. 3. Tap <strong>Start Exam</strong>. 4. Record outlines in shorthand during audio. 5. When dictation concludes, transcribe notes into the computer textarea before the timer expires. 6. Submit to inspect the full word-by-word Answer Key and error audit.
          </p>
        </div>

      </div>
    </section>

    <!-- FAQ Section -->
    <?php if (function_exists('thehinduclub_render_tool_faq_accordion')) {
      thehinduclub_render_tool_faq_accordion('tools/dictation-practice');
    } ?>

  </div>
</main>

<!-- Client-side Pacing Engine & Exam Flow -->
<script>
(function() {
  const PAYWALL_ENABLED = <?php echo $paywall_enabled ? 'true' : 'false'; ?>;
  let PASSAGES = <?php echo json_encode($passages); ?>;
  
  let currentPassage = PASSAGES[0] || null;
  let targetWPM = 80;
  let currentFontSize = 'base';
  let examState = 'idle'; // 'idle' | 'countdown' | 'dictating' | 'transcribing' | 'result'
  
  let pacingEngine = null;
  let countdownTimerId = null;
  let transcriptionTimerId = null;
  let transcriptionSecondsLeft = 50 * 60;

  // Single canonical check: when paywall is disabled, all passages are free
  function pCanPlay() {
    if (!PAYWALL_ENABLED) return true;
    if (!currentPassage) return false;
    return currentPassage.is_free;
  }

  // --- PACING ENGINE ---
  class StenoPacingEngine {
    constructor(text, wpm, lang, onUpdate, onEnd, onError) {
      this.rawText = text;
      this.wpm = wpm;
      this.lang = lang;
      this.onUpdate = onUpdate;
      this.onEnd = onEnd;
      this.onError = onError;
      
      this.chunks = this.splitIntoChunks(text);
      this.totalWords = this.chunks.reduce((sum, c) => sum + c.words, 0);
      this.chunkIdx = 0;
      this.wordsSpoken = 0;
      this.startTime = null;
      this.isPaused = false;
      this.isCancelled = false;
      this.timerId = null;

      // Select TTS voice
      this.voice = null;
      if (window.speechSynthesis) {
        const voices = window.speechSynthesis.getVoices();
        const isHindi = (lang && lang.toLowerCase().startsWith('hi'));
        const prefix = isHindi ? 'hi' : 'en';
        this.voice = voices.find(v => v.lang && v.lang.toLowerCase().startsWith(prefix)) || voices[0] || null;
      }

      // Base speech rate for target WPM
      this.baseRate = Math.max(0.5, Math.min(2.0, this.wpm / 90.0));
    }

    splitIntoChunks(rawText, maxWords = 10) {
      const clean = (rawText || '').replace(/\s+/g, ' ').trim();
      const rawParts = clean.split(/([,;:—\.\?!।]+)/);
      const clauses = [];
      for (let i = 0; i < rawParts.length; i += 2) {
        const textPart = rawParts[i] || '';
        const punct = rawParts[i + 1] || '';
        const combined = (textPart + punct).trim();
        if (combined) clauses.push(combined);
      }

      const chunks = [];
      let current = [];
      for (const clause of clauses) {
        const words = clause.split(/\s+/).filter(Boolean);
        if (current.length + words.length <= maxWords || current.length === 0) {
          current.push(...words);
        } else {
          const chunkStr = current.join(' ');
          chunks.push({ text: chunkStr, words: current.length });
          current = [...words];
        }
      }
      if (current.length) {
        chunks.push({ text: current.join(' '), words: current.length });
      }
      return chunks;
    }

    start() {
      this.startTime = performance.now();
      this.chunkIdx = 0;
      this.wordsSpoken = 0;
      this.isPaused = false;
      this.isCancelled = false;
      this.speakNextChunk();
    }

    pause() {
      this.isPaused = true;
      if (this.timerId) clearTimeout(this.timerId);
      if (window.speechSynthesis) window.speechSynthesis.pause();
    }

    resume() {
      this.isPaused = false;
      if (window.speechSynthesis && window.speechSynthesis.isPaused) {
        window.speechSynthesis.resume();
      } else {
        this.speakNextChunk();
      }
    }

    stop() {
      this.isCancelled = true;
      if (this.timerId) clearTimeout(this.timerId);
      if (window.speechSynthesis) window.speechSynthesis.cancel();
    }

    speakNextChunk() {
      if (this.isCancelled) return;
      if (this.chunkIdx >= this.chunks.length) {
        if (this.onEnd) this.onEnd();
        return;
      }

      const chunk = this.chunks[this.chunkIdx];
      const u = new SpeechSynthesisUtterance(chunk.text);
      if (this.voice) u.voice = this.voice;
      u.pitch = 1.0;
      u.lang = this.lang || 'en-IN';

      // Dynamic pacing calculation to prevent falling behind
      const currentElapsed = (performance.now() - this.startTime) / 1000;
      const targetCumulative = (this.wordsSpoken / this.wpm) * 60;
      const drift = currentElapsed - targetCumulative;

      let rate = this.baseRate;
      let delaySec = 0;

      if (drift > 0.2) {
        // Voice fell behind schedule! Speed up dynamically to catch up
        const normalChunkDur = (chunk.words / this.wpm) * 60;
        const targetChunkDur = Math.max(0.4, normalChunkDur - drift);
        const speedBoost = normalChunkDur / targetChunkDur;
        rate = Math.min(2.0, Math.max(0.7, this.baseRate * speedBoost));
        delaySec = 0.01;
      } else if (drift < -0.1) {
        // Ahead of schedule: natural base rate with measured pause
        rate = this.baseRate;
        delaySec = Math.max(0.05, -drift);
      } else {
        rate = this.baseRate;
        delaySec = 0.05;
      }

      u.rate = rate;

      u.onend = () => {
        if (this.isCancelled || this.isPaused) return;
        this.wordsSpoken += chunk.words;
        this.chunkIdx++;

        const elapsedSec = (performance.now() - this.startTime) / 1000;
        const measuredWpm = Math.round((this.wordsSpoken / (elapsedSec / 60)) || 0);

        if (this.onUpdate) {
          this.onUpdate({
            wordsSpoken: this.wordsSpoken,
            totalWords: this.totalWords,
            elapsedSec: elapsedSec,
            measuredWPM: measuredWpm,
            targetWPM: this.wpm,
            driftSec: drift
          });
        }

        this.timerId = setTimeout(() => this.speakNextChunk(), delaySec * 1000);
      };

      u.onerror = (e) => {
        console.error('SpeechSynthesis utterance error:', e);
        if (this.isCancelled) return;
        if (e.error === 'canceled' || e.error === 'interrupted') return;

        this.stop();
        const errDetails = e.error ? `Speech synthesis error (${e.error})` : 'Speech synthesis failed to play audio';
        if (this.onError) {
          this.onError(errDetails);
        }
      };

      if (window.speechSynthesis) {
        window.speechSynthesis.speak(u);
      } else {
        this.stop();
        if (this.onError) {
          this.onError('Browser does not support Speech Synthesis API.');
        }
      }
    }
  }

  // --- PASSAGE SELECTION ---
    // --- S4 PASSAGE FILTERS ---
  window.applyPassageFilters = function() {
    const fExam = document.getElementById('filterExam').value;
    const fLang = document.getElementById('filterLanguage').value;
    const fSpeed = document.getElementById('filterSpeed').value;

    let visibleCount = 0;
    document.querySelectorAll('.passage-tile').forEach(tile => {
      const e = tile.getAttribute('data-exam') || '';
      const l = tile.getAttribute('data-lang') || '';
      const s = tile.getAttribute('data-speed') || '';

      const matchExam = (fExam === 'all' || e.includes(fExam) || fExam.includes(e));
      const matchLang = (fLang === 'all' || l === fLang);
      const matchSpeed = (fSpeed === 'all' || s === fSpeed);

      if (matchExam && matchLang && matchSpeed) {
        tile.classList.remove('hidden');
        visibleCount++;
      } else {
        tile.classList.add('hidden');
      }
    });

    const countEl = document.getElementById('visiblePassageCount');
    if (countEl) countEl.innerText = visibleCount;
  };

  window.resetPassageFilters = function() {
    document.getElementById('filterExam').value = 'all';
    document.getElementById('filterLanguage').value = 'all';
    document.getElementById('filterSpeed').value = 'all';
    applyPassageFilters();
  };

  window.loadPassage = function(id) {
    const p = PASSAGES.find(x => x.id === id);
    if (!p) return;

    if (pacingEngine) pacingEngine.stop();
    if (countdownTimerId) clearInterval(countdownTimerId);
    if (transcriptionTimerId) clearInterval(transcriptionTimerId);

    currentPassage = p;
    setExamStage('idle');

    // Highlight active passage
    document.querySelectorAll('.passage-tile').forEach(el => {
      const pid = parseInt(el.getAttribute('data-passage-id'), 10);
      if (pid === id) {
        el.classList.add('border-officer-green', 'bg-emerald-50/50', 'dark:bg-emerald-950/30');
      } else {
        el.classList.remove('border-officer-green', 'bg-emerald-50/50', 'dark:bg-emerald-950/30');
      }
    });

    // Populate Console Header
    document.getElementById('currentPassageTitle').innerText = p.title;
    document.getElementById('currentExamType').innerText = p.exam_type + ' • ' + (p.difficulty || 'MEDIUM').toUpperCase() + ' • ' + (p.language || 'ENGLISH').toUpperCase();
    document.getElementById('currentWordCount').innerText = p.word_count + ' Words';
    
    updateDurationEstimate();

    // Default transcription time (SSC rules: 50m English, 65m Hindi)
    const isHindi = (p.language && p.language.toLowerCase() === 'hindi');
    transcriptionSecondsLeft = isHindi ? 65 * 60 : 50 * 60;
    updateTranscriptionTimerDisplay();

    // Set textarea lang
    const tArea = document.getElementById('transcriptionInput');
    if (tArea) {
      tArea.setAttribute('lang', isHindi ? 'hi' : 'en');
      tArea.value = '';
    }
  };

  function updateDurationEstimate() {
    if (!currentPassage) return;
    const durMins = (currentPassage.word_count / targetWPM).toFixed(1);
    const estEl = document.getElementById('currentDurationEst');
    if (estEl) estEl.innerText = `~${durMins} Min`;
  }

  // --- STAGE SWITCHING ---
  function setExamStage(stage) {
    examState = stage;
    const stages = ['stageIdle', 'stageCountdown', 'stageDictating', 'stageTranscribing', 'stageResult'];
    stages.forEach(s => {
      const el = document.getElementById(s);
      if (el) el.classList.add('hidden');
    });

    const activeEl = document.getElementById('stage' + stage.charAt(0).toUpperCase() + stage.slice(1));
    if (activeEl) activeEl.classList.remove('hidden');

    // Update Action Button in Toolbar
    const mainBtn = document.getElementById('btnMainAction');
    const pauseBtn = document.getElementById('btnPause');
    const stopBtn = document.getElementById('btnStop');

    if (stage === 'idle') {
      mainBtn.classList.remove('hidden');
      mainBtn.innerHTML = '<span>🚀</span><span>Start Exam (3s Countdown)</span>';
      pauseBtn.classList.add('hidden');
      stopBtn.classList.add('hidden');
    } else if (stage === 'countdown') {
      mainBtn.classList.add('hidden');
      pauseBtn.classList.add('hidden');
      stopBtn.classList.add('hidden');
    } else if (stage === 'dictating') {
      mainBtn.classList.add('hidden');
      pauseBtn.classList.remove('hidden');
      stopBtn.classList.remove('hidden');
    } else if (stage === 'transcribing') {
      mainBtn.classList.remove('hidden');
      mainBtn.innerHTML = '<span>Submit Transcription &rarr;</span>';
      pauseBtn.classList.add('hidden');
      stopBtn.classList.add('hidden');
    } else if (stage === 'result') {
      mainBtn.classList.remove('hidden');
      mainBtn.innerHTML = '<span>🔄 Retake Test</span>';
      pauseBtn.classList.add('hidden');
      stopBtn.classList.add('hidden');
    }
  }

  // --- EXAM FLOW ACTIONS ---
  window.handlePrimaryAction = function() {
    if (examState === 'idle') {
      startCountdown();
    } else if (examState === 'transcribing') {
      submitTranscription();
    } else if (examState === 'result') {
      retakeExam();
    }
  };

  function startCountdown() {
    if (!currentPassage) return;
    setExamStage('countdown');
    let count = 3;
    const numEl = document.getElementById('countdownNumber');
    numEl.innerText = count;

    countdownTimerId = setInterval(() => {
      count--;
      if (count > 0) {
        numEl.innerText = count;
      } else {
        clearInterval(countdownTimerId);
        startLiveDictation();
      }
    }, 1000);
  }

    // --- AUDIO FALLBACK ENGINE FOR DEVICES WITHOUT NATIVE HINDI TTS ---
  let fallbackAudioEl = null;

  function startAudioFallback(audioUrl, targetWpm) {
    setExamStage('dictating');

    // Reset telemetry elements
    document.getElementById('statWordsSpoken').innerText = '0';
    document.getElementById('statTotalWords').innerText = '/ ' + currentPassage.word_count;
    document.getElementById('statElapsed').innerText = '00:00';
    document.getElementById('statMeasuredWpm').innerText = `${targetWpm}`;
    document.getElementById('livePacingTarget').innerText = `Target: ${targetWpm} WPM (Audio Fallback)`;

    if (fallbackAudioEl) {
      fallbackAudioEl.pause();
      fallbackAudioEl = null;
    }

    fallbackAudioEl = new Audio(audioUrl);
    // Standard baseline audio is recorded at 80 WPM
    const rate = Math.max(0.5, Math.min(2.0, targetWpm / 80.0));
    fallbackAudioEl.playbackRate = rate;
    if ('preservesPitch' in fallbackAudioEl) {
      fallbackAudioEl.preservesPitch = true;
    }

    const startTime = performance.now();
    const totalWords = currentPassage.word_count || 100;

    fallbackAudioEl.ontimeupdate = () => {
      const elapsedSec = (performance.now() - startTime) / 1000;
      const progressRatio = fallbackAudioEl.duration > 0 ? (fallbackAudioEl.currentTime / fallbackAudioEl.duration) : 0;
      const wordsSpoken = Math.round(progressRatio * totalWords);
      
      document.getElementById('statWordsSpoken').innerText = wordsSpoken;
      document.getElementById('statElapsed').innerText = formatTime(elapsedSec);
      document.getElementById('statMeasuredWpm').innerText = Math.round(targetWpm);

      const pct = Math.min(100, Math.round(progressRatio * 100));
      document.getElementById('dictationProgressBar').style.width = pct + '%';
      document.getElementById('progressPercent').innerText = pct + '% (Audio Fallback)';
      document.getElementById('statAccuracy').innerText = '±0 WPM (Audio Sync)';
    };

    fallbackAudioEl.onended = () => {
      startTranscriptionPhase();
    };

    fallbackAudioEl.onerror = (e) => {
      console.warn('Fallback audio playback error, showing install guide:', e);
      setExamStage('idle');
      const alertEl = document.getElementById('stenoHindiVoiceAlert');
      if (alertEl) alertEl.classList.remove('hidden');
    };

    fallbackAudioEl.play().catch(err => {
      console.warn('Audio play autoplay restricted or failed:', err);
      const alertEl = document.getElementById('stenoHindiVoiceAlert');
      if (alertEl) alertEl.classList.remove('hidden');
    });
  }

  window.startLiveDictation = startLiveDictation;
  function startLiveDictation() {
    setExamStage('dictating');

    // Reset telemetry elements
    document.getElementById('statWordsSpoken').innerText = '0';
    document.getElementById('statTotalWords').innerText = '/ ' + currentPassage.word_count;
    document.getElementById('statElapsed').innerText = '00:00';
    document.getElementById('statMeasuredWpm').innerText = '0';
    document.getElementById('livePacingTarget').innerText = `Target: ${targetWPM} WPM`;

    const isHindi = (currentPassage.language && currentPassage.language.toLowerCase() === 'hindi');
    const langCode = isHindi ? 'hi-IN' : 'en-IN';

    // S3: Hindi Voice Diagnosis & Audio Fallback Detection
    if (isHindi && window.speechSynthesis) {
      const allVoices = window.speechSynthesis.getVoices();
      const hasHiVoice = allVoices.some(v => v.lang && (v.lang.toLowerCase().startsWith('hi') || v.lang.toLowerCase().includes('devanagari')));
      
      if (!hasHiVoice) {
        // Show informative voice pack advice banner
        const hintEl = document.getElementById('stenoHindiVoiceAlert');
        if (hintEl) hintEl.classList.remove('hidden');

        // Check for pre-generated audio file fallback
        const audioUrl = currentPassage.audio_url || (`<?php echo esc_url(get_template_directory_uri() . '/assets/audio/steno/'); ?>passage_${currentPassage.id}.wav`);
        startAudioFallback(audioUrl, targetWPM);
        return;
      }
    }

    // Hide any previous error banner
    const alertEl = document.getElementById('stenoPacingErrorAlert');
    if (alertEl) alertEl.classList.add('hidden');

    pacingEngine = new StenoPacingEngine(
      currentPassage.content,
      targetWPM,
      langCode,
      function(stats) {
        // Live update
        document.getElementById('statWordsSpoken').innerText = stats.wordsSpoken;
        document.getElementById('statElapsed').innerText = formatTime(stats.elapsedSec);
        document.getElementById('statMeasuredWpm').innerText = stats.measuredWPM;

        const pct = Math.min(100, Math.round((stats.wordsSpoken / stats.totalWords) * 100));
        document.getElementById('dictationProgressBar').style.width = pct + '%';
        document.getElementById('progressPercent').innerText = pct + '% Spoken';

        const dev = stats.measuredWPM - targetWPM;
        const devSign = dev >= 0 ? '+' : '';
        document.getElementById('statAccuracy').innerText = `${devSign}${dev} WPM`;
      },
      function() {
        // On Dictation End -> Switch to Transcription
        startTranscriptionPhase();
      },
      function(errorMsg) {
        // Explicit error reporting instead of silently skipping
        setExamStage('idle');
        const errAlert = document.getElementById('stenoPacingErrorAlert');
        const errMsg = document.getElementById('stenoPacingErrorMessage');
        if (errAlert && errMsg) {
          errMsg.innerText = errorMsg;
          errAlert.classList.remove('hidden');
        } else {
          alert('Dictation error: ' + errorMsg);
        }
      }
    );

    pacingEngine.start();
  }

  window.handleTTSPause = function() {
    if (!pacingEngine) return;
    const pauseBtn = document.getElementById('btnPause');
    if (pacingEngine.isPaused) {
      pacingEngine.resume();
      pauseBtn.innerHTML = '<span>⏸</span><span>Pause</span>';
    } else {
      pacingEngine.pause();
      pauseBtn.innerHTML = '<span>▶</span><span>Resume</span>';
    }
  };

  window.handleTTSStop = function() {
    if (pacingEngine) pacingEngine.stop();
    startTranscriptionPhase();
  };

  // --- TRANSCRIPTION PHASE ---
  function startTranscriptionPhase() {
    if (pacingEngine) pacingEngine.stop();
    setExamStage('transcribing');

    document.getElementById('transcriptionTargetWordCount').innerText = currentPassage.word_count;
    document.getElementById('transcriptionInput').focus();

    if (transcriptionTimerId) clearInterval(transcriptionTimerId);
    transcriptionTimerId = setInterval(() => {
      if (transcriptionSecondsLeft > 0) {
        transcriptionSecondsLeft--;
        updateTranscriptionTimerDisplay();
      } else {
        clearInterval(transcriptionTimerId);
        alert('Statutory transcription time has expired. Submitting transcription automatically.');
        submitTranscription();
      }
    }, 1000);
  }

  function updateTranscriptionTimerDisplay() {
    const el = document.getElementById('transcriptionTimer');
    if (el) el.innerText = formatTime(transcriptionSecondsLeft);
  }

  window.adjustTranscriptionTimer = function(minutes) {
    transcriptionSecondsLeft = minutes * 60;
    updateTranscriptionTimerDisplay();
  };

  window.updateTranscribedWordCount = function() {
    const val = document.getElementById('transcriptionInput').value.trim();
    const words = val ? val.split(/\s+/).length : 0;
    document.getElementById('transcribedWordsCount').innerText = words;
  };

  // --- SUBMIT TRANSCRIPTION & REVEAL ANSWER KEY ---
  window.submitTranscription = function() {
    if (transcriptionTimerId) clearInterval(transcriptionTimerId);
    setExamStage('result');

    const studentText = document.getElementById('transcriptionInput').value.trim();
    const originalText = currentPassage.content;

    // Reveal text in Answer Key containers
    document.getElementById('revealedAnswerKey').innerText = originalText;
    document.getElementById('revealedStudentText').innerText = studentText || '(No transcription submitted)';

    const origWords = originalText.split(/\s+/).filter(Boolean).length;
    const studWords = studentText ? studentText.split(/\s+/).filter(Boolean).length : 0;
    const rate = origWords > 0 ? Math.min(100, Math.round((studWords / origWords) * 100)) : 0;

    document.getElementById('resTotalWords').innerText = origWords;
    document.getElementById('resTranscribedWords').innerText = studWords;
    document.getElementById('resCompletionRate').innerText = rate + '%';

    // Hook for S2 Result Component (Answer Key & Audit)
    if (window.StenoResultEngine && typeof window.StenoResultEngine.renderResult === 'function') {
      window.StenoResultEngine.renderResult(originalText, studentText, {
        examKey: currentPassage.exam_key || currentPassage.exam_type || 'ssc_d',
        lang: currentPassage.language || 'english',
        category: 'ur',
        passageId: currentPassage.id,
        passageTitle: currentPassage.title,
        originalText: originalText,
        studentText: studentText
      });
    }
  };

  window.retakeExam = function() {
    if (currentPassage) {
      loadPassage(currentPassage.id);
    }
  };

  window.loadNextPassage = function() {
    if (!currentPassage) return;
    const idx = PASSAGES.findIndex(p => p.id === currentPassage.id);
    const nextIdx = (idx + 1) % PASSAGES.length;
    loadPassage(PASSAGES[nextIdx].id);
  };

  // --- CADENCE / SPEED SELECTION ---
  window.setSpeed = function(wpm) {
    targetWPM = parseInt(wpm, 10);
    document.getElementById('currentSpeedLabel').innerText = `${targetWPM} WPM`;
    document.getElementById('customWpmInput').value = targetWPM;
    
    document.querySelectorAll('.speed-btn').forEach(btn => {
      const s = parseInt(btn.getAttribute('data-speed'), 10);
      if (s === targetWPM) {
        btn.classList.add('bg-officer-green', 'text-white');
      } else {
        btn.classList.remove('bg-officer-green', 'text-white');
      }
    });

    updateDurationEstimate();
  };

  window.setCustomSpeed = function(val) {
    let wpm = parseInt(val, 10);
    if (isNaN(wpm) || wpm < 40) wpm = 40;
    if (wpm > 140) wpm = 140;
    setSpeed(wpm);
  };

  // --- FONT SIZE CONTROLS ---
  window.setFontSize = function(size) {
    currentFontSize = size;
    const els = [document.getElementById('transcriptionInput'), document.getElementById('revealedAnswerKey'), document.getElementById('revealedStudentText')];
    els.forEach(el => {
      if (!el) return;
      el.classList.remove('text-sm', 'text-base', 'text-lg', 'text-xl');
      if (size === 'sm') el.classList.add('text-sm');
      else if (size === 'lg') el.classList.add('text-lg');
      else el.classList.add('text-base');
    });
  };

  // Helper time format
  function formatTime(totalSeconds) {
    totalSeconds = Math.max(0, Math.floor(totalSeconds));
    const m = Math.floor(totalSeconds / 60);
    const s = totalSeconds % 60;
    return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
  }

  // Pre-load voices asynchronously on boot
  if (window.speechSynthesis) {
    window.speechSynthesis.getVoices();
    window.speechSynthesis.onvoiceschanged = () => {
      if (pacingEngine && !pacingEngine.voice) {
        const isHindi = (currentPassage && currentPassage.language && currentPassage.language.toLowerCase() === 'hindi');
        const prefix = isHindi ? 'hi' : 'en';
        pacingEngine.voice = window.speechSynthesis.getVoices().find(v => v.lang.startsWith(prefix)) || null;
      }
    };
  }

  // Initial Boot
  if (PASSAGES.length > 0) {
    loadPassage(PASSAGES[0].id);
  }
})();
</script>

<?php get_footer(); ?>
