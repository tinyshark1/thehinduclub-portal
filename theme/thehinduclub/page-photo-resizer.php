<?php
/**
 * Template Name: Document Resizer (Photo, Signature, Declaration)
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-5xl w-full mx-auto px-4 py-8 flex-1 space-y-6">
  
  <!-- Title Card -->
  <div class="text-center space-y-2">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🔒 100% Client-Side Privacy: Canvas Processed Locally • Zero Server Uploads</span>
    </div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Passport Photo Resizer for UPSC/SSC Exam Forms
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
      Compress & Format <strong>Passport Photograph</strong> (20–50 KB), <strong>Candidate Signature</strong> (10–20 KB), <strong>Handwritten Declaration</strong> (50–100 KB), and <strong>Left Thumb Impression</strong> for SSC, UPSC, IBPS, SBI PO & Railways.
    </p>
  </div>

  <!-- AdSense Ad Slot (Above Tool) -->
  <div class="adsense-slot-above my-4 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="1001001003" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- 4 INSTANT DOCUMENT MODE TABS -->
  <div class="bg-white dark:bg-night-900 p-2 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 text-xs font-bold" id="modeTabs">
      <button onclick="setDocMode('photo')" id="tab-photo" class="mode-tab active p-3 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white flex flex-col items-center gap-1 transition shadow-sm">
        <span class="text-xl">📷</span>
        <span>Passport Photo</span>
        <span class="text-[10px] font-mono text-amber-300">20–50 KB</span>
      </button>
      <button onclick="setDocMode('sign')" id="tab-sign" class="mode-tab p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition">
        <span class="text-xl">✍️</span>
        <span>Signature</span>
        <span class="text-[10px] font-mono text-slate-400">10–20 KB</span>
      </button>
      <button onclick="setDocMode('declaration')" id="tab-declaration" class="mode-tab p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition">
        <span class="text-xl">📜</span>
        <span>Declaration</span>
        <span class="text-[10px] font-mono text-slate-400">50–100 KB</span>
      </button>
      <button onclick="setDocMode('thumb')" id="tab-thumb" class="mode-tab p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition">
        <span class="text-xl">👆</span>
        <span>Thumb Impression</span>
        <span class="text-[10px] font-mono text-slate-400">20–50 KB</span>
      </button>
    </div>
  </div>

  <!-- PHOTO ONLY TOOL: NAME & DATE OF PHOTO (DOP) STAMP -->
  <div id="dopStampCard" class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 rounded-2xl p-4 sm:p-5 transition-colors">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 border-b border-amber-200/60 dark:border-amber-800/40 pb-3">
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" id="dopCheckbox" onchange="toggleDopStrip()" class="w-4 h-4 text-ashoka-800 rounded accent-ashoka-800">
        <span class="text-xs font-bold text-ashoka-900 dark:text-amber-300 font-mono uppercase">
          🏷️ Add Name & Date of Photo (DOP) Strip
        </span>
      </label>
      <span class="text-[11px] font-mono text-amber-800 dark:text-amber-400 font-semibold">
        Mandatory for SSC CGL, CHSL, RRB & Police Recruitments
      </span>
    </div>

    <div id="dopInputsArea" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
      <div>
        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Candidate Full Name (in CAPITAL letters)</label>
        <input type="text" id="dopName" placeholder="e.g. RAJ KUMAR VERMA" oninput="liveUpdateFraming()" class="w-full p-2.5 bg-white dark:bg-night-900 border border-amber-300 dark:border-amber-700 rounded-xl text-slate-900 dark:text-white font-mono uppercase focus:outline-none focus:ring-1 focus:ring-amber-500">
      </div>
      <div>
        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Date of Taking Photo (DOP)</label>
        <input type="date" id="dopDate" oninput="liveUpdateFraming()" class="w-full p-2.5 bg-white dark:bg-night-900 border border-amber-300 dark:border-amber-700 rounded-xl text-slate-900 dark:text-white font-mono focus:outline-none focus:ring-1 focus:ring-amber-500">
      </div>
    </div>
  </div>

  <!-- SIGNATURE & DECLARATION ONLY TOOL: PAPER WHITENER & CONTRAST BOOSTER -->
  <div id="enhancerCard" class="hidden bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800/60 rounded-2xl p-4 sm:p-5 transition-colors space-y-3">
    <div class="flex items-center justify-between border-b border-sky-200/60 dark:border-sky-800/40 pb-2">
      <span class="text-xs font-mono font-bold text-sky-900 dark:text-sky-300 uppercase">
        ✨ Paper Whitener & Shadow Removal Filter
      </span>
      <span class="text-[11px] text-sky-700 dark:text-sky-400 font-medium">Fixes grey/shadowy phone camera paper</span>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
      <div>
        <div class="flex justify-between font-bold text-slate-700 dark:text-slate-300 mb-1">
          <span>Whiten Paper Background:</span>
          <span id="whiteningVal" class="font-mono text-sky-600 dark:text-sky-400">0%</span>
        </div>
        <input type="range" id="whiteningSlider" min="0" max="100" value="0" oninput="updateEnhancement()" class="w-full accent-sky-600">
        <p class="text-[10px] text-slate-500 mt-0.5">Turns shadowy paper background into pure 100% white (#FFFFFF).</p>
      </div>
      <div>
        <div class="flex justify-between font-bold text-slate-700 dark:text-slate-300 mb-1">
          <span>Deepen Ink Contrast:</span>
          <span id="inkVal" class="font-mono text-sky-600 dark:text-sky-400">0%</span>
        </div>
        <input type="range" id="inkSlider" min="0" max="100" value="0" oninput="updateEnhancement()" class="w-full accent-sky-600">
        <p class="text-[10px] text-slate-500 mt-0.5">Sharpens black or blue pen strokes for high clarity.</p>
      </div>
    </div>
  </div>

  <!-- HANDWRITTEN DECLARATION OFFICIAL SNIPPETS -->
  <div id="declarationHelperCard" class="hidden p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700 space-y-4 transition-colors">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-amber-200 dark:border-amber-800 pb-3">
      <span class="text-xs font-mono font-bold text-amber-900 dark:text-amber-300 uppercase">
        📝 Official Handwritten Declaration Templates
      </span>
      <div class="flex items-center gap-2">
        <select id="declPresetSelect" onchange="switchDeclarationText()" class="p-1.5 bg-white dark:bg-night-900 border border-amber-300 dark:border-amber-700 rounded-lg text-xs font-bold text-slate-800 dark:text-slate-200">
          <option value="ibps">IBPS PO / Clerk / RRB Official Format</option>
          <option value="sbi">SBI PO / Clerk Official Format</option>
          <option value="epfo">EPFO SSA / Stenographer Format</option>
        </select>
        <button onclick="copyDeclarationText()" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1 shadow-sm">
          <span>📋 Copy Text</span>
        </button>
      </div>
    </div>

    <div class="p-4 bg-white dark:bg-night-900 border border-amber-200 dark:border-amber-800 rounded-xl text-xs sm:text-sm font-serif italic text-slate-800 dark:text-slate-200 leading-relaxed" id="declText">
      “I, _______ (Name of the candidate), hereby declare that all the information submitted by me in the application form is correct, true and valid. I will present the supporting documents as and when required.”
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px] text-amber-900 dark:text-amber-300 font-sans">
      <div class="p-2 bg-amber-100/60 dark:bg-night-800 rounded-lg border border-amber-200 dark:border-amber-800">
        ✍️ <strong>Own Handwriting:</strong> Must be written by applicant only.
      </div>
      <div class="p-2 bg-amber-100/60 dark:bg-night-800 rounded-lg border border-amber-200 dark:border-amber-800">
        🖊️ <strong>Black Ink Only:</strong> Blue ink or pencil not permitted.
      </div>
      <div class="p-2 bg-amber-100/60 dark:bg-night-800 rounded-lg border border-amber-200 dark:border-amber-800">
        🚫 <strong>NO ALL CAPS:</strong> Writing in capital letters leads to cancellation.
      </div>
    </div>
  </div>

  <!-- CONFIGURATION & PRESET CONTROLS -->
  <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 sm:p-6 shadow-sm space-y-5 transition-colors">
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
      <h2 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">1. Portal Specifications & Target Size</h2>
      <span class="text-xs font-mono text-slate-500" id="currentDocLabel">Mode: Passport Photograph</span>
    </div>

    <!-- COMMISSION FILTER PILLS -->
    <div class="space-y-1.5">
      <label class="block font-bold text-slate-700 dark:text-slate-300 text-xs">Filter by Examination Commission</label>
      <div class="flex flex-wrap items-center gap-1.5" id="commFilterPills">
        <button type="button" onclick="setCommissionFilter('all')" class="comm-pill active px-3 py-1 rounded-lg text-xs font-bold bg-ashoka-800 dark:bg-night-700 text-white transition shadow-sm" data-comm="all">All Exams</button>
        <button type="button" onclick="setCommissionFilter('rrb')" class="comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition" data-comm="rrb">🚆 Railways RRB</button>
        <button type="button" onclick="setCommissionFilter('upsc')" class="comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition" data-comm="upsc">⚖️ UPSC (OTR)</button>
        <button type="button" onclick="setCommissionFilter('ssc')" class="comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition" data-comm="ssc">🏛️ SSC</button>
        <button type="button" onclick="setCommissionFilter('banking')" class="comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition" data-comm="banking">🏦 Banking & Insurance</button>
        <button type="button" onclick="setCommissionFilter('state')" class="comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition" data-comm="state">👮 State PSC & Police</button>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
      <div>
        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Examination Preset</label>
        <select id="examPresetSelect" onchange="applyPresetDropdown()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none focus:ring-2 focus:ring-ashoka-700">
          <!-- Dynamically populated -->
        </select>
        <p id="presetHint" class="text-[11px] text-amber-700 dark:text-amber-400 font-medium mt-1 hidden"></p>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Min Allowed (KB)</label>
          <input type="number" id="minKb" value="20" onchange="recalculateTargetKb()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-mono font-bold">
        </div>
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Max Allowed (KB)</label>
          <input type="number" id="maxKb" value="50" onchange="recalculateTargetKb()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-mono font-bold">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Width (px)</label>
          <input type="number" id="targetWidth" value="350" onchange="liveUpdateFraming()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-mono">
        </div>
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Height (px)</label>
          <input type="number" id="targetHeight" value="450" onchange="liveUpdateFraming()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-mono">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Aspect Ratio Mode</label>
          <select id="cropModeSelect" onchange="changeCropMode()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium">
            <option value="cover">Fill & Center (No Face Distortion)</option>
            <option value="contain">Fit & Margin (White Padding)</option>
          </select>
        </div>
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Output Format</label>
          <select id="targetFormat" onchange="liveUpdateFraming()" class="w-full p-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium">
            <option value="image/jpeg">JPEG / JPG (Required)</option>
            <option value="image/png">PNG</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- UPLOAD DROP ZONE & PROCESSING ENGINE -->
  <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 sm:p-6 shadow-sm space-y-5 transition-colors">
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
      <h2 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">2. Upload & Adjust Framing</h2>
      <span class="text-xs font-mono text-officer-green dark:text-emerald-400 font-bold">100% In-Browser Canvas</span>
    </div>

    <!-- Drag & Drop Zone -->
    <div 
      id="dropZone" 
      onclick="document.getElementById('fileInput').click()" 
      class="border-2 border-dashed border-sky-300 dark:border-night-border hover:border-sky-500 dark:hover:border-amber-400 rounded-2xl p-6 sm:p-10 text-center bg-sky-50/40 dark:bg-night-800/40 cursor-pointer transition-all"
    >
      <div class="w-14 h-14 mx-auto rounded-full bg-sky-100 dark:bg-night-700 flex items-center justify-center text-2xl mb-3" id="dropZoneIcon">
        📷
      </div>
      <h3 class="text-sm font-bold text-ashoka-900 dark:text-white mb-1" id="dropZoneTitle">
        Click or Drag & Drop Passport Photograph Here
      </h3>
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Supports JPG, PNG, WEBP from camera or gallery • Any resolution up to 25 MB
      </p>
      <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="handleFileSelect(event)">
    </div>

    <!-- Interactive Framing & Transformation Controls -->
    <div id="framingControls" class="hidden p-4 bg-slate-50 dark:bg-night-800 rounded-xl space-y-3 text-xs border border-slate-200 dark:border-night-border">
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2">
        <span class="font-bold font-mono text-ashoka-900 dark:text-white uppercase">🎛️ Framing & Alignment Tools</span>
        <button onclick="resetFraming()" class="text-sky-600 dark:text-sky-400 hover:underline font-bold">Reset Controls</button>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
          <div class="flex justify-between text-slate-700 dark:text-slate-300 font-bold mb-1">
            <span>Zoom Scale:</span>
            <span id="zoomVal" class="font-mono text-sky-600 dark:text-sky-400">1.0x</span>
          </div>
          <input type="range" id="zoomSlider" min="0.5" max="2.0" step="0.05" value="1.0" oninput="liveUpdateFraming()" class="w-full accent-ashoka-800 dark:accent-amber-500">
        </div>
        <div>
          <div class="flex justify-between text-slate-700 dark:text-slate-300 font-bold mb-1">
            <span>Pan Horizontal (X):</span>
            <span id="panXVal" class="font-mono text-sky-600 dark:text-sky-400">0 px</span>
          </div>
          <input type="range" id="panXSlider" min="-150" max="150" step="2" value="0" oninput="liveUpdateFraming()" class="w-full accent-ashoka-800 dark:accent-amber-500">
        </div>
        <div>
          <div class="flex justify-between text-slate-700 dark:text-slate-300 font-bold mb-1">
            <span>Pan Vertical (Y):</span>
            <span id="panYVal" class="font-mono text-sky-600 dark:text-sky-400">0 px</span>
          </div>
          <input type="range" id="panYSlider" min="-150" max="150" step="2" value="0" oninput="liveUpdateFraming()" class="w-full accent-ashoka-800 dark:accent-amber-500">
        </div>
      </div>
      <div class="flex flex-wrap items-center gap-2 pt-1">
        <button onclick="rotateImage(-90)" class="px-3 py-1.5 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-700 transition">
          ↺ Rotate 90° Left
        </button>
        <button onclick="rotateImage(90)" class="px-3 py-1.5 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-700 transition">
          ↻ Rotate 90° Right
        </button>
        <button onclick="flipHorizontal()" class="px-3 py-1.5 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-700 transition">
          ⇄ Flip Horizontal
        </button>
      </div>
    </div>

    <!-- Live Processed Preview Area -->
    <div id="previewArea" class="hidden space-y-5 pt-4 border-t border-slate-100 dark:border-night-border">
      
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        
        <!-- Thumbnail Container -->
        <div class="md:col-span-6 flex flex-col items-center">
          <div class="p-2 bg-white dark:bg-night-900 border-2 border-slate-200 dark:border-night-border rounded-2xl shadow-sm max-h-80 w-full flex items-center justify-center overflow-hidden bg-slate-50 dark:bg-night-950">
            <img id="processedPreview" alt="Processed Output Preview" class="max-h-72 object-contain rounded-lg shadow-inner">
          </div>
          <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400 mt-2">
            Live Canvas Render • True Aspect Ratio Maintained
          </span>
        </div>

        <!-- Metadata & Telemetry Card -->
        <div class="md:col-span-6 space-y-4 text-xs">
          
          <div class="p-4 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl space-y-2 font-mono">
            <div class="flex justify-between items-center gap-4">
              <span class="text-slate-500 dark:text-slate-400">Processed Size:</span>
              <strong id="outputFileSize" class="text-officer-green dark:text-emerald-400 text-base">-- KB</strong>
            </div>
            <div class="flex justify-between items-center gap-4">
              <span class="text-slate-500 dark:text-slate-400">Exact Dimensions:</span>
              <strong id="outputDimensions" class="text-ashoka-900 dark:text-white">-- x -- px</strong>
            </div>
            <div class="flex justify-between items-center gap-4">
              <span class="text-slate-500 dark:text-slate-400">Portal Target Range:</span>
              <strong id="portalRangeLabel" class="text-slate-700 dark:text-slate-300">20 to 50 KB</strong>
            </div>
            <div class="flex justify-between items-center gap-4 pt-1 border-t border-slate-200 dark:border-night-border">
              <span class="text-slate-500 dark:text-slate-400">Compliance:</span>
              <span id="validationStatus" class="font-bold text-emerald-600 dark:text-emerald-400">✓ GOVT PORTAL COMPLIANT</span>
            </div>
          </div>

          <!-- Fine-Tune Quality Slider -->
          <div class="p-3 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl space-y-1.5">
            <div class="flex justify-between text-slate-700 dark:text-slate-300 font-bold">
              <span>Fine-Tune Compression:</span>
              <span id="qualityVal" class="font-mono text-sky-600 dark:text-sky-400">85%</span>
            </div>
            <input type="range" id="qualitySlider" min="0.05" max="0.98" step="0.02" value="0.85" oninput="manualRecompress()" class="w-full accent-ashoka-800 dark:accent-amber-500">
            <div class="flex justify-between text-[10px] text-slate-400 font-mono">
              <span>Smaller File (High Compression)</span>
              <span>Crisp Clarity (High Quality)</span>
            </div>
          </div>

          <!-- Download Button -->
          <div class="flex flex-col sm:flex-row gap-2 pt-1">
            <button onclick="downloadImage()" class="flex-1 py-3.5 bg-officer-green hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
              <span>📥 Download Exam-Ready JPG</span>
            </button>
            <button onclick="document.getElementById('fileInput').click()" class="py-3.5 px-4 bg-slate-100 dark:bg-night-700 hover:bg-slate-200 dark:hover:bg-night-600 text-slate-700 dark:text-slate-200 rounded-xl font-bold text-xs transition">
              Change File
            </button>
          </div>

        </div>
      </div>

    </div>
  </div>

  <!-- OFFICIAL EXAM SPECIFICATIONS MATRIX -->
  <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 sm:p-6 shadow-sm space-y-4 transition-colors">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
      <h3 class="text-sm font-bold text-ashoka-900 dark:text-white font-mono uppercase">
        📋 Official Exam Upload Guidelines (2026 Reference Matrix)
      </h3>
      <span class="text-[11px] font-mono text-emerald-700 dark:text-emerald-400 font-bold bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1 rounded-md">
        Verified with RRB CEN 01/2024, UPSC OTR & SSC Portal
      </span>
    </div>

    <div class="overflow-x-auto text-xs">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase border-b border-slate-200 dark:border-night-border">
            <th class="p-2.5">Exam Commission</th>
            <th class="p-2.5">Document</th>
            <th class="p-2.5">Allowed Size</th>
            <th class="p-2.5">Dimensions</th>
            <th class="p-2.5">Mandatory Rules & Pitfalls</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          <!-- RAILWAYS RRB -->
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850 bg-amber-50/30 dark:bg-amber-950/20">
            <td class="p-2.5 font-bold font-mono text-amber-900 dark:text-amber-300">Railways (RRB ALP / NTPC / Tech / Group D)</td>
            <td class="p-2.5 font-bold">Passport Photo</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">30 to 70 KB</td>
            <td class="p-2.5 font-mono">35mm x 45mm (350x450 px)</td>
            <td class="p-2.5 text-slate-600 dark:text-slate-300">White background, straight frontal face. No sunglasses/caps. Strict CEN 01/2024 size band.</td>
          </tr>
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850 bg-amber-50/30 dark:bg-amber-950/20">
            <td class="p-2.5 font-bold font-mono text-amber-900 dark:text-amber-300">Railways (RRB ALP / NTPC / Tech)</td>
            <td class="p-2.5 font-bold">Signature</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">30 to 70 KB</td>
            <td class="p-2.5 font-mono">50mm x 20mm (280x112 px)</td>
            <td class="p-2.5 text-rose-600 dark:text-rose-400 font-medium">⚠️ RUNNING HANDWRITING ONLY. Signatures in CAPITAL / BLOCK letters are rejected!</td>
          </tr>

          <!-- UPSC -->
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850 bg-purple-50/30 dark:bg-purple-950/20">
            <td class="p-2.5 font-bold font-mono text-purple-900 dark:text-purple-300">UPSC OTR (Civil Services CSE / NDA / CDS)</td>
            <td class="p-2.5 font-bold">Passport Photo</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">20 to 300 KB</td>
            <td class="p-2.5 font-mono">350x350 to 1000x1000 px</td>
            <td class="p-2.5 text-purple-800 dark:text-purple-300">⚠️ MANDATORY: Candidate Name & Date of Photo (within 10 days) stamped at bottom. 3/4th face.</td>
          </tr>
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850 bg-purple-50/30 dark:bg-purple-950/20">
            <td class="p-2.5 font-bold font-mono text-purple-900 dark:text-purple-300">UPSC OTR (CSE / NDA / CDS / CAPF)</td>
            <td class="p-2.5 font-bold">Signature</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">20 to 300 KB</td>
            <td class="p-2.5 font-mono">350x350 to 1000x1000 px</td>
            <td class="p-2.5 text-slate-600 dark:text-slate-300">Black ink pen on white paper. Clear scan without pixelation.</td>
          </tr>

          <!-- SSC -->
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850">
            <td class="p-2.5 font-bold font-mono">SSC (CGL / CHSL / MTS / GD)</td>
            <td class="p-2.5">Passport Photo</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">20 to 50 KB</td>
            <td class="p-2.5 font-mono">3.5 x 4.5 cm (350x450 px)</td>
            <td class="p-2.5 text-slate-500">Live capture / uploaded photo. No cap, mask or spectacles.</td>
          </tr>
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850">
            <td class="p-2.5 font-bold font-mono">SSC (CGL / CHSL / MTS)</td>
            <td class="p-2.5">Signature</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">10 to 20 KB</td>
            <td class="p-2.5 font-mono">4.0 x 2.0 cm (280x140 px)</td>
            <td class="p-2.5 text-slate-500">Black/blue ink on clean white paper.</td>
          </tr>

          <!-- BANKING -->
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850">
            <td class="p-2.5 font-bold font-mono">IBPS / SBI PO & Clerk</td>
            <td class="p-2.5 font-bold text-amber-600 dark:text-amber-400">Declaration</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">50 to 100 KB</td>
            <td class="p-2.5 font-mono">800 x 400 px (10x5 cm)</td>
            <td class="p-2.5 text-slate-500">Black ink pen. Candidate's own handwriting. NO ALL CAPS.</td>
          </tr>
          <tr class="hover:bg-slate-50 dark:hover:bg-night-850">
            <td class="p-2.5 font-bold font-mono">IBPS / SBI PO & Clerk</td>
            <td class="p-2.5">Left Thumb (LTI)</td>
            <td class="p-2.5 font-mono text-officer-green dark:text-emerald-400 font-bold">20 to 50 KB</td>
            <td class="p-2.5 font-mono">240 x 240 px (3x3 cm)</td>
            <td class="p-2.5 text-slate-500">Blue or black ink pad. Clear ridges without smudges.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- AdSense Ad Slot (After Tool) -->
  <div class="adsense-slot-after my-6 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="2002002004" data-ad-format="auto" data-full-width-responsive="true"></ins>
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

<!-- HIDDEN CANVAS FOR HIGH-PRECISION IN-BROWSER RESIZING -->
<canvas id="hiddenCanvas" style="display: none;"></canvas>

<!-- TOAST -->
<div id="toolToast" class="fixed bottom-5 right-5 z-50 hidden bg-ashoka-800 dark:bg-night-800 text-white border border-ashoka-700 dark:border-amber-400/30 px-4 py-3 rounded-xl shadow-xl text-xs flex items-center gap-2">
  <span class="text-emerald-400 font-bold">✓</span>
  <span id="toastMsg">Ready!</span>
</div>

<script>
  // PRESET DATA REPOSITORY WITH COMMISSIONS & OFFICIAL SPECS
  const DOC_PRESETS = {
    photo: [
      { id: 'rrb_cen_photo', label: 'Railways RRB ALP / NTPC / Tech (CEN 2024-2026) — Photo (30–70 KB, 35x45mm)', w: 350, h: 450, min: 30, max: 70, comm: 'rrb', notes: 'RRB CEN Official: 30 to 70 KB. Plain white background, full face frontal view.' },
      { id: 'rrb_std_photo', label: 'Railways RRB NTPC / Group D (Older Pattern) — Photo (20–50 KB, 240x320 px)', w: 240, h: 320, min: 20, max: 50, comm: 'rrb', notes: '20 to 50 KB for older RRB / RRC Group D application portals.' },
      { id: 'upsc_otr_photo', label: 'UPSC Civil Services / NDA / CDS (OTR 10-Day Rule) — Photo (20–300 KB, 500x500 px)', w: 500, h: 500, min: 20, max: 300, comm: 'upsc', dopRequired: true, notes: 'UPSC Mandatory: Candidate Name & Date of Photo (taken within 10 days) stamped at bottom.' },
      { id: 'upsc_std_photo', label: 'UPSC CSE / CDS / CAPF / EPFO — Photo (20–300 KB, 350x350 px min)', w: 350, h: 350, min: 20, max: 300, comm: 'upsc', notes: 'Standard square format for UPSC OTR and Examination portals.' },
      { id: 'ssc_cgl_photo', label: 'SSC CGL / CHSL / MTS / GD — Photo (20–50 KB, 350x450 px)', w: 350, h: 450, min: 20, max: 50, comm: 'ssc', notes: 'Staff Selection Commission: 20–50 KB, frontal view, ears visible, no spectacles/cap.' },
      { id: 'ibps_photo', label: 'IBPS PO / Clerk / SBI PO / RBI Grade B — Photo (20–50 KB, 200x230 px)', w: 200, h: 230, min: 20, max: 50, comm: 'banking', notes: 'Banking Standard: 200 x 230 pixels, 20 to 50 KB.' },
      { id: 'state_psc_photo', label: 'State PSC (BPSC / UPPSC / MPSC / MPPSC) — Photo (20–100 KB, 350x450 px)', w: 350, h: 450, min: 20, max: 100, comm: 'state', notes: 'State Public Service Commissions: 20–100 KB range.' },
      { id: 'custom_photo', label: 'Custom Passport Photo Dimensions & Weight', w: 350, h: 450, min: 20, max: 50, comm: 'all', notes: 'Custom configurable dimensions and target file weight.' }
    ],
    sign: [
      { id: 'rrb_cen_sign', label: 'Railways RRB ALP / NTPC / Tech (CEN 2024-2026) — Signature (30–70 KB, 50x20mm)', w: 280, h: 112, min: 30, max: 70, comm: 'rrb', notes: '⚠️ RRB Strict Rule: Sign in running handwriting only. Block capital signatures are rejected!' },
      { id: 'rrb_std_sign', label: 'Railways RRB NTPC / Group D (Older Pattern) — Signature (10–40 KB, 140x60 px)', w: 140, h: 60, min: 10, max: 40, comm: 'rrb', notes: 'Older 10 to 40 KB threshold for RRB / RRC recruitments.' },
      { id: 'upsc_sign', label: 'UPSC Civil Services / NDA / CDS / CAPF — Signature (20–300 KB, 350x350 px)', w: 350, h: 350, min: 20, max: 300, comm: 'upsc', notes: 'Black ink pen on white paper, 350x350 px minimum resolution.' },
      { id: 'ssc_cgl_sign', label: 'SSC CGL / CHSL / MTS — Signature (10–20 KB, 280x140 px)', w: 280, h: 140, min: 10, max: 20, comm: 'ssc', notes: 'SSC Standard: 4.0 cm x 2.0 cm, 10 to 20 KB.' },
      { id: 'ibps_sign', label: 'IBPS PO / Clerk / SBI PO — Signature (10–20 KB, 140x60 px, Black Ink)', w: 140, h: 60, min: 10, max: 20, comm: 'banking', notes: 'Strictly black ink. Signature in CAPITAL letters not accepted.' },
      { id: 'state_sign', label: 'State PSC & High Court Recruitment — Signature (10–50 KB, 280x140 px)', w: 280, h: 140, min: 10, max: 50, comm: 'state', notes: 'High Courts, Police & State Commission signature standard.' },
      { id: 'custom_sign', label: 'Custom Signature Dimensions & Weight', w: 280, h: 140, min: 10, max: 20, comm: 'all', notes: 'Custom configurable signature dimensions.' }
    ],
    declaration: [
      { id: 'ibps_decl_std', label: 'IBPS PO / Clerk / RRB — Handwritten Declaration (50–100 KB, 800x400 px)', w: 800, h: 400, min: 50, max: 100, comm: 'banking', notes: 'Written in candidate own handwriting in English, black ink only.' },
      { id: 'sbi_decl_std', label: 'SBI PO / Clerk — Handwritten Declaration (50–100 KB, 800x400 px)', w: 800, h: 400, min: 50, max: 100, comm: 'banking', notes: 'Official SBI format with thumb impression declaration clause.' },
      { id: 'rrb_scribe_decl', label: 'Railways RRB — Scribe Declaration Undertaking (50–100 KB, 800x400 px)', w: 800, h: 400, min: 50, max: 100, comm: 'rrb', notes: 'Candidate declaration undertaking for PwBD scribes and CEN formats.' },
      { id: 'epfo_decl', label: 'EPFO SSA / Stenographer — Declaration (50–100 KB, 800x400 px)', w: 800, h: 400, min: 50, max: 100, comm: 'state', notes: 'EPFO standard declaration wording.' },
      { id: 'custom_decl', label: 'Custom Declaration Dimensions & Weight', w: 800, h: 400, min: 50, max: 100, comm: 'all', notes: 'Custom configurable handwritten declaration dimensions.' }
    ],
    thumb: [
      { id: 'ibps_thumb_std', label: 'IBPS / SBI PO — Left Thumb Impression (20–50 KB, 240x240 px)', w: 240, h: 240, min: 20, max: 50, comm: 'banking', notes: 'Clear epidermal ridges on white paper with blue/black stamp pad.' },
      { id: 'rrb_thumb', label: 'Railways RRB / Trade Verification — Left Thumb (20–50 KB, 240x240 px)', w: 240, h: 240, min: 20, max: 50, comm: 'rrb', notes: 'Clear thumb impression for document verification and trade tests.' },
      { id: 'ssc_thumb_std', label: 'State Police / Defense Recruitment — Thumb Impression (20–50 KB, 240x240 px)', w: 240, h: 240, min: 20, max: 50, comm: 'state', notes: 'Police Constable / SI thumb impression.' },
      { id: 'custom_thumb', label: 'Custom Thumb Dimensions & Weight', w: 240, h: 240, min: 20, max: 50, comm: 'all', notes: 'Custom configurable thumb impression.' }
    ]
  };

  const DECLARATION_TEXTS = {
    ibps: `“I, _______ (Name of the candidate), hereby declare that all the information submitted by me in the application form is correct, true and valid. I will present the supporting documents as and when required.”`,
    sbi: `“I, _______ (Name of the candidate), hereby declare that all the information submitted by me in the application form is correct, true and valid. I will present the supporting documents as and when required. The signature, photograph and left thumb impression is of mine and not of anyone else.”`,
    epfo: `“I, _______ (Name of the candidate), hereby declare that all the information submitted by me in the application form is correct, true and valid. I will present the supporting documents as and when required. The photograph and signature uploaded are of me only.”`
  };

  let currentMode = 'photo';
  let selectedCommission = 'all';
  let loadedImage = null;
  let processedBlob = null;
  
  let zoomScale = 1.0;
  let panX = 0;
  let panY = 0;
  let rotation = 0;
  let isFlippedH = false;
  let cropMode = 'cover';
  
  let paperWhitening = 0;
  let inkDeepen = 0;
  let dopEnabled = false;

  document.getElementById('dopDate').valueAsDate = new Date();

  function setDocMode(mode) {
    currentMode = mode;
    
    document.querySelectorAll('.mode-tab').forEach(t => {
      t.className = 'mode-tab p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition';
    });
    const activeTab = document.getElementById('tab-' + mode);
    if (activeTab) {
      activeTab.className = 'mode-tab active p-3 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white flex flex-col items-center gap-1 transition shadow-sm';
    }

    const dopCard = document.getElementById('dopStampCard');
    const enhancerCard = document.getElementById('enhancerCard');
    const declHelper = document.getElementById('declarationHelperCard');

    if (mode === 'photo') {
      dopCard.classList.remove('hidden');
      enhancerCard.classList.add('hidden');
      declHelper.classList.add('hidden');
    } else if (mode === 'sign') {
      dopCard.classList.add('hidden');
      enhancerCard.classList.remove('hidden');
      declHelper.classList.add('hidden');
    } else if (mode === 'declaration') {
      dopCard.classList.add('hidden');
      enhancerCard.classList.remove('hidden');
      declHelper.classList.remove('hidden');
    } else if (mode === 'thumb') {
      dopCard.classList.add('hidden');
      enhancerCard.classList.remove('hidden');
      declHelper.classList.add('hidden');
    }

    const iconMap = { photo: '📷', sign: '✍️', declaration: '📜', thumb: '👆' };
    const titleMap = { photo: 'Passport Photograph', sign: 'Candidate Signature', declaration: 'Handwritten Declaration', thumb: 'Left Thumb Impression' };
    
    document.getElementById('dropZoneIcon').innerText = iconMap[mode];
    document.getElementById('dropZoneTitle').innerText = `Click or Drag & Drop ${titleMap[mode]} Here`;
    document.getElementById('currentDocLabel').innerText = `Mode: ${titleMap[mode]}`;

    populatePresets();
  }

  function setCommissionFilter(comm) {
    selectedCommission = comm;
    document.querySelectorAll('.comm-pill').forEach(btn => {
      if (btn.getAttribute('data-comm') === comm) {
        btn.className = 'comm-pill active px-3 py-1 rounded-lg text-xs font-bold bg-ashoka-800 dark:bg-night-700 text-white transition shadow-sm';
      } else {
        btn.className = 'comm-pill px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 transition';
      }
    });
    populatePresets();
  }

  function populatePresets() {
    const select = document.getElementById('examPresetSelect');
    select.innerHTML = '';
    
    let presets = DOC_PRESETS[currentMode] || [];
    if (selectedCommission !== 'all') {
      presets = presets.filter(p => p.comm === selectedCommission || p.comm === 'all');
    }
    if (presets.length === 0) {
      presets = DOC_PRESETS[currentMode];
    }

    presets.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.id;
      opt.innerText = p.label;
      select.appendChild(opt);
    });

    applyPresetDropdown();
  }

  function applyPresetDropdown() {
    const selectedId = document.getElementById('examPresetSelect').value;
    const preset = (DOC_PRESETS[currentMode] || []).find(p => p.id === selectedId);
    const hintEl = document.getElementById('presetHint');

    if (preset) {
      document.getElementById('targetWidth').value = preset.w;
      document.getElementById('targetHeight').value = preset.h;
      document.getElementById('minKb').value = preset.min;
      document.getElementById('maxKb').value = preset.max;
      recalculateTargetKb();

      if (preset.dopRequired) {
        document.getElementById('dopCheckbox').checked = true;
        toggleDopStrip();
      }

      if (preset.notes) {
        hintEl.innerText = 'ℹ️ ' + preset.notes;
        hintEl.classList.remove('hidden');
      } else {
        hintEl.classList.add('hidden');
      }

      if (loadedImage) liveUpdateFraming();
    }
  }

  function recalculateTargetKb() {
    const min = document.getElementById('minKb').value;
    const max = document.getElementById('maxKb').value;
    document.getElementById('portalRangeLabel').innerText = `${min} to ${max} KB`;
  }

  function toggleDopStrip() {
    dopEnabled = document.getElementById('dopCheckbox').checked;
    const inputs = document.getElementById('dopInputsArea');
    if (dopEnabled) {
      inputs.classList.remove('hidden');
    } else {
      inputs.classList.add('hidden');
    }
    liveUpdateFraming();
  }

  function updateEnhancement() {
    paperWhitening = parseInt(document.getElementById('whiteningSlider').value);
    inkDeepen = parseInt(document.getElementById('inkSlider').value);
    document.getElementById('whiteningVal').innerText = paperWhitening + '%';
    document.getElementById('inkVal').innerText = inkDeepen + '%';
    liveUpdateFraming();
  }

  function switchDeclarationText() {
    const val = document.getElementById('declPresetSelect').value;
    document.getElementById('declText').innerText = DECLARATION_TEXTS[val];
  }

  function copyDeclarationText() {
    const text = document.getElementById('declText').innerText;
    navigator.clipboard.writeText(text).then(() => {
      showToast('Declaration text copied to clipboard!');
    });
  }

  function changeCropMode() {
    cropMode = document.getElementById('cropModeSelect').value;
    liveUpdateFraming();
  }

  function rotateImage(deg) {
    rotation = (rotation + deg) % 360;
    liveUpdateFraming();
  }

  function flipHorizontal() {
    isFlippedH = !isFlippedH;
    liveUpdateFraming();
  }

  function resetFraming() {
    zoomScale = 1.0;
    panX = 0;
    panY = 0;
    rotation = 0;
    isFlippedH = false;
    document.getElementById('zoomSlider').value = 1.0;
    document.getElementById('panXSlider').value = 0;
    document.getElementById('panYSlider').value = 0;
    document.getElementById('zoomVal').innerText = '1.0x';
    document.getElementById('panXVal').innerText = '0 px';
    document.getElementById('panYVal').innerText = '0 px';
    liveUpdateFraming();
  }

  const dropZone = document.getElementById('dropZone');
  ['dragenter', 'dragover'].forEach(eName => {
    dropZone.addEventListener(eName, (e) => {
      e.preventDefault();
      dropZone.classList.add('bg-sky-100', 'dark:bg-night-750');
    }, false);
  });
  ['dragleave', 'drop'].forEach(eName => {
    dropZone.addEventListener(eName, (e) => {
      e.preventDefault();
      dropZone.classList.remove('bg-sky-100', 'dark:bg-night-750');
    }, false);
  });
  dropZone.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files && files.length > 0) loadSelectedFile(files[0]);
  });

  function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) loadSelectedFile(file);
  }

  function loadSelectedFile(file) {
    const reader = new FileReader();
    reader.onload = function(event) {
      const img = new Image();
      img.onload = function() {
        loadedImage = img;
        document.getElementById('framingControls').classList.remove('hidden');
        liveUpdateFraming();
      };
      img.src = event.target.result;
    };
    reader.readAsDataURL(file);
  }

  function liveUpdateFraming() {
    if (!loadedImage) return;

    zoomScale = parseFloat(document.getElementById('zoomSlider').value) || 1.0;
    panX = parseInt(document.getElementById('panXSlider').value) || 0;
    panY = parseInt(document.getElementById('panYSlider').value) || 0;

    document.getElementById('zoomVal').innerText = zoomScale.toFixed(2) + 'x';
    document.getElementById('panXVal').innerText = panX + ' px';
    document.getElementById('panYVal').innerText = panY + ' px';

    processAndCompress();
  }

  function renderToCanvas(targetW, targetH, canvas) {
    canvas.width = targetW;
    canvas.height = targetH;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, 0, targetW, targetH);

    ctx.save();
    ctx.translate((targetW / 2) + panX, (targetH / 2) + panY);
    ctx.rotate((rotation * Math.PI) / 180);
    if (isFlippedH) ctx.scale(-1, 1);
    ctx.scale(zoomScale, zoomScale);

    let drawW, drawH;
    const imgAspect = loadedImage.width / loadedImage.height;
    const targetAspect = targetW / targetH;

    if (cropMode === 'cover') {
      if (imgAspect > targetAspect) {
        drawH = targetH;
        drawW = targetH * imgAspect;
      } else {
        drawW = targetW;
        drawH = targetW / imgAspect;
      }
    } else {
      if (imgAspect > targetAspect) {
        drawW = targetW;
        drawH = targetW / imgAspect;
      } else {
        drawH = targetH;
        drawW = targetH * imgAspect;
      }
    }

    ctx.drawImage(loadedImage, -drawW / 2, -drawH / 2, drawW, drawH);
    ctx.restore();

    if (paperWhitening > 0 || inkDeepen > 0) {
      applyFilters(ctx, targetW, targetH);
    }

    if (currentMode === 'photo' && dopEnabled) {
      renderDopStrip(ctx, targetW, targetH);
    }
  }

  function applyFilters(ctx, w, h) {
    const imgData = ctx.getImageData(0, 0, w, h);
    const d = imgData.data;
    const threshold = 255 - (paperWhitening * 1.6);
    const inkFactor = 1 + (inkDeepen / 40);

    for (let i = 0; i < d.length; i += 4) {
      let r = d[i], g = d[i+1], b = d[i+2];
      let lum = 0.299 * r + 0.587 * g + 0.114 * b;

      if (paperWhitening > 0 && lum > threshold) {
        let boost = (lum - threshold) / (255 - threshold);
        d[i] = Math.min(255, r + (255 - r) * boost);
        d[i+1] = Math.min(255, g + (255 - g) * boost);
        d[i+2] = Math.min(255, b + (255 - b) * boost);
      } else if (inkDeepen > 0) {
        d[i] = Math.max(0, r / inkFactor);
        d[i+1] = Math.max(0, g / inkFactor);
        d[i+2] = Math.max(0, b / inkFactor);
      }
    }
    ctx.putImageData(imgData, 0, 0);
  }

  function renderDopStrip(ctx, w, h) {
    const candidateName = (document.getElementById('dopName').value.trim().toUpperCase()) || 'CANDIDATE NAME';
    const rawDate = document.getElementById('dopDate').value;
    let formattedDate = rawDate;
    if (rawDate && rawDate.includes('-')) {
      const parts = rawDate.split('-');
      formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    const stripHeight = Math.max(44, Math.round(h * 0.16));
    const stripY = h - stripHeight;

    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, stripY, w, stripHeight);

    ctx.strokeStyle = '#000000';
    ctx.lineWidth = Math.max(1, Math.round(w / 300));
    ctx.beginPath();
    ctx.moveTo(0, stripY);
    ctx.lineTo(w, stripY);
    ctx.stroke();

    ctx.fillStyle = '#000000';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    const nameFontSize = Math.max(11, Math.round(stripHeight * 0.34));
    const dateFontSize = Math.max(10, Math.round(stripHeight * 0.30));

    ctx.font = `bold ${nameFontSize}px "JetBrains Mono", Arial, sans-serif`;
    ctx.fillText(candidateName, w / 2, stripY + (stripHeight * 0.32));

    ctx.font = `bold ${dateFontSize}px "JetBrains Mono", Arial, sans-serif`;
    ctx.fillText(`DOP: ${formattedDate}`, w / 2, stripY + (stripHeight * 0.72));
  }

  function processAndCompress(fixedQuality = null) {
    if (!loadedImage) return;

    const targetW = parseInt(document.getElementById('targetWidth').value) || 350;
    const targetH = parseInt(document.getElementById('targetHeight').value) || 450;
    const minKb = parseInt(document.getElementById('minKb').value) || 20;
    const maxKb = parseInt(document.getElementById('maxKb').value) || 50;
    const format = document.getElementById('targetFormat').value;

    const canvas = document.getElementById('hiddenCanvas');
    renderToCanvas(targetW, targetH, canvas);

    if (fixedQuality !== null) {
      canvas.toBlob(b => finalizeBlob(b, fixedQuality, targetW, targetH, minKb, maxKb), format, fixedQuality);
      return;
    }

    const targetMidpointKb = (minKb + maxKb) / 2;

    let low = 0.05, high = 0.98, bestQuality = 0.85, bestBlob = null, iterations = 0;
    function attempt(quality) {
      canvas.toBlob(blob => {
        iterations++;
        const kb = blob.size / 1024;
        if (!bestBlob || Math.abs(kb - targetMidpointKb) < Math.abs((bestBlob.size / 1024) - targetMidpointKb)) {
          bestBlob = blob;
          bestQuality = quality;
        }
        if (iterations < 7) {
          if (kb > maxKb) {
            high = quality;
            attempt((low + high) / 2);
          } else if (kb < minKb && quality < 0.96) {
            low = quality;
            attempt((low + high) / 2);
          } else {
            finalizeBlob(bestBlob, bestQuality, targetW, targetH, minKb, maxKb);
          }
        } else {
          finalizeBlob(bestBlob, bestQuality, targetW, targetH, minKb, maxKb);
        }
      }, format, quality);
    }
    attempt(0.85);
  }

  function finalizeBlob(blob, quality, targetW, targetH, minKb, maxKb) {
    processedBlob = blob;
    const url = URL.createObjectURL(blob);
    document.getElementById('processedPreview').src = url;
    const kb = (blob.size / 1024).toFixed(1);
    document.getElementById('outputFileSize').textContent = kb + ' KB';
    document.getElementById('outputDimensions').textContent = `${targetW} x ${targetH} px`;

    const slider = document.getElementById('qualitySlider');
    slider.value = quality.toFixed(2);
    document.getElementById('qualityVal').textContent = Math.round(quality * 100) + '%';

    const status = document.getElementById('validationStatus');
    if (kb >= minKb && kb <= maxKb) {
      status.className = 'font-bold text-emerald-600 dark:text-emerald-400';
      status.innerText = `✓ GOVT PORTAL COMPLIANT (${minKb}–${maxKb} KB)`;
    } else if (kb > maxKb) {
      status.className = 'font-bold text-amber-600 dark:text-amber-400';
      status.innerText = `⚠️ Too Large (${kb} KB > ${maxKb} KB)`;
    } else {
      status.className = 'font-bold text-amber-600 dark:text-amber-400';
      status.innerText = `⚠️ Adjusted to ${kb} KB`;
    }

    document.getElementById('previewArea').classList.remove('hidden');
  }

  function manualRecompress() {
    const q = parseFloat(document.getElementById('qualitySlider').value);
    document.getElementById('qualityVal').textContent = Math.round(q * 100) + '%';
    processAndCompress(q);
  }

  function downloadImage() {
    if (!processedBlob) return;
    const a = document.createElement('a');
    a.href = URL.createObjectURL(processedBlob);
    const ext = document.getElementById('targetFormat').value === 'image/png' ? 'png' : 'jpg';
    const targetW = document.getElementById('targetWidth').value;
    const targetH = document.getElementById('targetHeight').value;
    const kb = (processedBlob.size / 1024).toFixed(0);
    
    // Official Mandatory Suffix: 'thehinduclub' appended to every picture, signature, declaration & thumb impression
    const modeLabel = currentMode === 'photo' ? 'passport-photo' :
                      currentMode === 'sign' ? 'signature' :
                      currentMode === 'declaration' ? 'handwritten-declaration' : 'thumb-impression';
    a.download = `${modeLabel}_${targetW}x${targetH}_${kb}KB-thehinduclub.${ext}`;
    
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    showToast(`Downloaded: ${modeLabel}-thehinduclub.${ext}`);
  }

  function showToast(msg) {
    const toast = document.getElementById('toolToast');
    document.getElementById('toastMsg').innerText = msg;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3500);
  }

  setDocMode('photo');
</script>

<?php get_footer(); ?>
