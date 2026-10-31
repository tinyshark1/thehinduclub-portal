<?php
/**
 * The Hindu Club — Stenographer Dictation Practice Tool Template (P2-5)
 *
 * Route: /tools/dictation-practice/
 * Features:
 * - Web Speech API (window.speechSynthesis) client-side player (no Google API)
 * - Speed controls: 0.75x (60 WPM), 1.0x (80 WPM), 1.25x (100 WPM)
 * - Font size toggle (A-, A, A+)
 * - Free tier: first 3 passages available to all without login
 * - Paid tier: remaining passages gated via Razorpay (₹99/month)
 * - Cryptographic server-side verification of payment signature
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

get_header();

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
          <span>SOVEREIGN STENO ENGINE</span>
        </span>
        <span class="text-xs text-amber-300 font-mono font-bold">• 100% Client-Side TTS</span>
        <span class="text-xs text-slate-300 font-mono">• Hindi &amp; English • SSC / High Court / CPCT</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-bold font-serif text-white tracking-tight">
        Stenographer Dictation &amp; Transcription Simulator
      </h1>
      <p class="text-xs text-slate-300 mt-1 max-w-2xl leading-relaxed">
        High-yield legal, parliamentary, and economic dictation passages for SSC Stenographer Grade C &amp; D, High Court, and State Commission examinations. Practice with native Web Speech API synthesis at standard statutory speeds.
      </p>
    </div>

    <!-- Subscriber Status Badge -->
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
                    data-passage-id="<?php echo esc_attr($p['id']); ?>"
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
                      <?php echo $is_subscriber ? 'PRO UNLOCKED' : '🔒 PRO (₹99)'; ?>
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

      <!-- Pro Gate Upgrade Card (gated behind paywall flag) -->
      <?php if ($paywall_enabled && !$is_subscriber): ?>
        <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent border-2 border-amber-400/40 space-y-3">
          <div class="flex items-center gap-2">
            <span class="text-2xl">👑</span>
            <div>
              <strong class="text-xs font-bold text-slate-900 dark:text-white block">Stenographer Speed Vault Pro</strong>
              <span class="text-[11px] text-amber-700 dark:text-amber-300 font-mono font-bold">₹99 / Month • Instant Access</span>
            </div>
          </div>
          <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug">
            Unlock 100+ high-difficulty Grade C passages, 120 WPM sprint drills, and judicial transcription compendiums.
          </p>
          <button type="button" onclick="openRazorpayCheckout()" class="w-full bg-officer-green hover:bg-emerald-600 text-white p-2.5 rounded-xl text-xs font-mono font-bold transition shadow-sm text-center">
            Subscribe Now for ₹99 &rarr;
          </button>
        </div>
      <?php endif; ?>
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
              <span id="currentSpeedLabel">80 WPM (1.0×)</span>
            </div>
          </div>
          <h2 class="text-lg sm:text-xl font-bold font-serif text-slate-900 dark:text-white" id="currentPassageTitle">
            Select a passage to begin dictation
          </h2>
        </div>

        <!-- CONTROLS TOOLBAR (TTS Audio Player + Speed + Font Size) -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-3 text-xs" id="ttsControlsStrip">
          
          <!-- Primary Audio Actions -->
          <div class="flex items-center gap-2">
            <button type="button" id="btnPlay" onclick="handleTTSPlay()" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-mono font-bold transition shadow-xs">
              <span id="playIcon">▶</span>
              <span id="playText">Play Dictation</span>
            </button>
            <button type="button" id="btnPause" onclick="handleTTSPause()" class="inline-flex items-center gap-1.5 bg-slate-200 dark:bg-night-800 hover:bg-slate-300 text-slate-800 dark:text-slate-200 px-3 py-2 rounded-xl font-mono font-bold transition">
              <span>⏸</span>
              <span>Pause</span>
            </button>
            <button type="button" id="btnStop" onclick="handleTTSStop()" class="inline-flex items-center gap-1.5 bg-slate-200 dark:bg-night-800 hover:bg-slate-300 text-slate-800 dark:text-slate-200 px-3 py-2 rounded-xl font-mono font-bold transition">
              <span>⏹</span>
              <span>Stop</span>
            </button>
          </div>

          <!-- Speed Selector (0.75x / 1.0x / 1.25x) -->
          <div class="flex items-center gap-1 bg-white dark:bg-night-900 p-1 rounded-xl border border-slate-200 dark:border-night-border font-mono font-bold">
            <span class="text-[10px] text-slate-400 px-1.5">Speed:</span>
            <button type="button" onclick="setSpeed(0.75)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="0.75">0.75×</button>
            <button type="button" onclick="setSpeed(1.0)" class="speed-btn px-2 py-1 rounded text-xs transition bg-officer-green text-white" data-speed="1.0">1.0×</button>
            <button type="button" onclick="setSpeed(1.25)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="1.25">1.25×</button>
            <button type="button" onclick="setSpeed(1.5)" class="speed-btn px-2 py-1 rounded text-xs transition" data-speed="1.5">1.5×</button>
          </div>

          <!-- Font Size Controls (A- / A / A+) -->
          <div class="flex items-center gap-1 bg-white dark:bg-night-900 p-1 rounded-xl border border-slate-200 dark:border-night-border font-mono font-bold">
            <span class="text-[10px] text-slate-400 px-1.5">Text:</span>
            <button type="button" onclick="setFontSize('sm')" class="font-size-btn px-2 py-1 rounded text-xs transition hover:bg-slate-100 dark:hover:bg-night-800">A−</button>
            <button type="button" onclick="setFontSize('base')" class="font-size-btn px-2 py-1 rounded text-xs transition bg-slate-100 dark:bg-night-800">A</button>
            <button type="button" onclick="setFontSize('lg')" class="font-size-btn px-2 py-1 rounded text-xs transition hover:bg-slate-100 dark:hover:bg-night-800">A+</button>
          </div>
        </div>

        <!-- Passage Text Container -->
        <div class="relative min-h-[300px]">
          <div id="passageTextContent" class="p-6 rounded-xl bg-slate-50/60 dark:bg-night-950 border border-slate-200 dark:border-night-border leading-relaxed font-serif text-slate-800 dark:text-slate-200 text-base select-none transition-all">
            <!-- Populated by JavaScript -->
          </div>

          <!-- LOCKED GATE OVERLAY (Displayed when non-subscriber selects passage 4+) -->
          <?php if ($paywall_enabled): ?>
          <div id="lockedGateOverlay" class="hidden absolute inset-0 bg-white/85 dark:bg-night-900/90 backdrop-blur-xs rounded-xl flex flex-col items-center justify-center p-6 text-center space-y-4 border-2 border-amber-400/40">
            <div class="w-16 h-16 rounded-full bg-amber-100 dark:bg-amber-950 flex items-center justify-center text-3xl shadow-sm border border-amber-300">
              🔒
            </div>
            <div class="space-y-1">
              <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white">Pro Stenographer Speed Vault</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 max-w-md">
                This advanced 100+ WPM passage is reserved for Stenographer Pro members. Unlock all 100+ commission passages and mock audio drills today.
              </p>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-3">
              <button type="button" onclick="openRazorpayCheckout()" class="bg-officer-green hover:bg-emerald-600 text-white px-6 py-2.5 rounded-xl text-xs font-mono font-bold transition shadow-md">
                Unlock Pro Access for ₹99/month &rarr;
              </button>
              <button type="button" onclick="loadPassage(<?php echo $passages[0]['id']; ?>)" class="text-xs text-slate-500 hover:underline font-mono">
                &larr; Back to Free Passages
              </button>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- Instructions Strip -->
        <div class="p-4 rounded-xl bg-sky-50 dark:bg-night-800 border border-sky-200 dark:border-sky-950/60 text-xs text-sky-900 dark:text-sky-300 space-y-1">
          <div class="font-bold flex items-center gap-1.5 font-mono">
            <span>💡</span>
            <span>Aspirant Exam Protocol:</span>
          </div>
          <p class="leading-relaxed">
            1. Plug in standard stereo headphones. 2. Grab shorthand notebook and 0.5mm 2B pencil. 3. Tap <strong>Play Dictation</strong> and transcribe without looking at the screen. 4. Transcribe shorthand notes on the computer and benchmark word accuracy.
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

<!-- Client-side TTS & Razorpay Integration Logic -->
<script>
(function() {
  const PAYWALL_ENABLED = <?php echo $paywall_enabled ? 'true' : 'false'; ?>;
  let PASSAGES = <?php echo json_encode($passages); ?>;
  const RAZORPAY_KEY = "<?php echo esc_js($razorpay_key); ?>";
  const IS_LOGGED_IN = <?php echo is_user_logged_in() ? 'true' : 'false'; ?>;
  const WP_REST_NONCE = "<?php echo esc_js($rest_nonce); ?>";
  let isSubscriber = <?php echo $is_subscriber ? 'true' : 'false'; ?>;

  let currentPassage = PASSAGES[0] || null;
  let currentSpeed = 1.0;
  let currentFontSize = 'base';
  let synth = window.speechSynthesis;
  let currentUtterance = null;
  let isPlaying = false;
  let isPaused = false;

  window.loadPassage = function(id) {
    const p = PASSAGES.find(x => x.id === id);
    if (!p) return;

    handleTTSStop();
    currentPassage = p;

    // Highlight active passage in sidebar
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
    document.getElementById('currentExamType').innerText = p.exam_type + ' • ' + p.difficulty.toUpperCase();
    document.getElementById('currentWordCount').innerText = p.word_count + ' Words';

    const isLocked = PAYWALL_ENABLED && !p.is_free && !isSubscriber;
    const overlay = document.getElementById('lockedGateOverlay');
    const textContainer = document.getElementById('passageTextContent');

    if (isLocked) {
      if (overlay) overlay.classList.remove('hidden');
      textContainer.innerText = p.content;
      document.getElementById('btnPlay').disabled = true;
      document.getElementById('btnPlay').classList.add('opacity-50', 'cursor-not-allowed');
    } else {
      if (overlay) overlay.classList.add('hidden');
      textContainer.innerText = p.content;
      document.getElementById('btnPlay').disabled = false;
      document.getElementById('btnPlay').classList.remove('opacity-50', 'cursor-not-allowed');
    }
  };

  function pCanPlay() {
    if (!PAYWALL_ENABLED) return true;
    if (!currentPassage) return false;
    return currentPassage.is_free || isSubscriber;
  }

  // TTS Controls
  window.handleTTSPlay = function() {
    if (!currentPassage) return;
    if (!pCanPlay()) {
      openRazorpayCheckout();
      return;
    }

    if (!synth) {
      alert('SpeechSynthesis is not supported by your browser.');
      return;
    }

    if (isPaused) {
      synth.resume();
      isPaused = false;
      isPlaying = true;
      updatePlayButtonUI();
      return;
    }

    synth.cancel();
    currentUtterance = new SpeechSynthesisUtterance(currentPassage.content);
    currentUtterance.rate = currentSpeed;
    currentUtterance.pitch = 1.0;

    const isHindi = (currentPassage && currentPassage.language && currentPassage.language.toLowerCase() === 'hindi');
    currentUtterance.lang = isHindi ? 'hi-IN' : 'en-IN';

    if (synth && synth.getVoices) {
      const voices = synth.getVoices();
      const targetPrefix = isHindi ? 'hi' : 'en';
      const matchedVoice = voices.find(v => v.lang && v.lang.toLowerCase().startsWith(targetPrefix));
      if (matchedVoice) {
        currentUtterance.voice = matchedVoice;
      }
    }

    currentUtterance.onstart = function() {
      isPlaying = true;
      isPaused = false;
      updatePlayButtonUI();
    };

    currentUtterance.onend = function() {
      isPlaying = false;
      isPaused = false;
      updatePlayButtonUI();
    };

    currentUtterance.onerror = function() {
      isPlaying = false;
      isPaused = false;
      updatePlayButtonUI();
    };

    synth.speak(currentUtterance);
  };

  window.handleTTSPause = function() {
    if (synth && isPlaying) {
      synth.pause();
      isPaused = true;
      isPlaying = false;
      updatePlayButtonUI();
    }
  };

  window.handleTTSStop = function() {
    if (synth) {
      synth.cancel();
      isPlaying = false;
      isPaused = false;
      updatePlayButtonUI();
    }
  };

  function updatePlayButtonUI() {
    const icon = document.getElementById('playIcon');
    const text = document.getElementById('playText');
    if (isPlaying) {
      icon.innerText = '🔊';
      text.innerText = 'Dictating...';
    } else if (isPaused) {
      icon.innerText = '▶';
      text.innerText = 'Resume';
    } else {
      icon.innerText = '▶';
      text.innerText = 'Play Dictation';
    }
  }

  function pCanPlay() {
    return currentPassage && (currentPassage.is_free || isSubscriber);
  }

  window.setSpeed = function(speed) {
    currentSpeed = speed;
    const speedLabels = {
      0.75: '60 WPM (0.75×)',
      1.0: '80 WPM (1.0×)',
      1.25: '100 WPM (1.25×)',
      1.5: '120 WPM (1.5×)'
    };
    document.getElementById('currentSpeedLabel').innerText = speedLabels[speed] || `${speed}×`;

    document.querySelectorAll('.speed-btn').forEach(btn => {
      const s = parseFloat(btn.getAttribute('data-speed'));
      if (s === speed) {
        btn.classList.add('bg-officer-green', 'text-white');
      } else {
        btn.classList.remove('bg-officer-green', 'text-white');
      }
    });

    if (isPlaying) {
      handleTTSPlay();
    }
  };

  window.setFontSize = function(size) {
    currentFontSize = size;
    const el = document.getElementById('passageTextContent');
    el.classList.remove('text-sm', 'text-base', 'text-lg', 'text-xl');
    if (size === 'sm') el.classList.add('text-sm');
    else if (size === 'lg') el.classList.add('text-lg');
    else el.classList.add('text-base');
  };

  // Razorpay Checkout Integration (Active only when paywall is enabled)
<?php if ($paywall_enabled): ?>
  window.openRazorpayCheckout = function() {
    if (!IS_LOGGED_IN) {
      alert("Please sign in to your account to unlock Stenographer Pro.");
      window.location.href = "<?php echo esc_url(wp_login_url(get_permalink())); ?>";
      return;
    }

    // Create Razorpay Order on Server First
    fetch('/wp-json/thehinduclub/v1/steno/create-order', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': WP_REST_NONCE
      }
    })
    .then(function(r) { return r.json(); })
    .then(function(orderData) {
      if (!orderData.success) {
        alert("Order initialization failed: " + (orderData.message || "Unable to contact payment server"));
        return;
      }

      if (typeof Razorpay === 'undefined') {
        alert("Payment gateway script is unavailable. Please check your network connection and reload the page.");
        return;
      }

      const options = {
        key: orderData.key || RAZORPAY_KEY,
        amount: orderData.amount || 9900,
        currency: "INR",
        order_id: orderData.order_id,
        name: "The Hindu Club",
        description: "Stenographer Speed Vault Pro (₹99/month)",
        image: "https://thehindu.club/favicon.ico",
        handler: function(response) {
          verifyPaymentOnServer(response);
        },
        theme: {
          color: "#046A38"
        }
      };

      const rzp = new Razorpay(options);
      rzp.open();
    })
    .catch(function(err) {
      alert("Could not connect to subscription server. Please check internet connection.");
    });
  };

  function verifyPaymentOnServer(rzpResponse) {
    fetch('/wp-json/thehinduclub/v1/verify-payment', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': WP_REST_NONCE
      },
      body: JSON.stringify({
        razorpay_payment_id: rzpResponse.razorpay_payment_id,
        razorpay_order_id: rzpResponse.razorpay_order_id,
        razorpay_signature: rzpResponse.razorpay_signature
      })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.success) {
        isSubscriber = true;
        const days = data.days_left || 30;
        alert('🎉 Payment verified! Stenographer Pro Vault unlocked for ' + days + ' days.');
        fetch('/wp-json/thehinduclub/v1/steno/passages', {
          headers: {
            'X-WP-Nonce': WP_REST_NONCE
          }
        })
        .then(function(r) { return r.json(); })
        .then(function(pData) {
          if (pData && pData.passages) {
            PASSAGES = pData.passages;
          }
          if (currentPassage) {
            loadPassage(currentPassage.id);
          }
          window.location.reload();
        })
        .catch(function() {
          window.location.reload();
        });
      } else {
        alert('Payment verification failed: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(function(err) {
      alert('Verification request failed. Please check internet connection.');
    });
  }
<?php else: ?>
  window.openRazorpayCheckout = function() {
    alert("All practice materials and dictation passages are 100% free. No payment or subscription required.");
  };
<?php endif; ?>

  // Initial load
  if (PASSAGES.length > 0) {
    loadPassage(PASSAGES[0].id);
  }
})();
</script>

<?php get_footer(); ?>
