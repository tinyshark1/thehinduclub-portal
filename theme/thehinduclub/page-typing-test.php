<?php
/**
 * Template Name: SSC Typing Speed Simulator (DEST)
 *
 * @package TheHinduClub
 * @version 1.0.4
 */

get_header(); ?>

<style>
    .typing-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    .typing-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    .dark .typing-card {
        background: #0B1424;
        border-color: #1F3154;
        color: #f1f5f9;
    }
    .controls-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
    }
    .form-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
    }
    .dark .form-group label { color: #94a3b8; }
    .form-group select {
        width: 100%;
        padding: 9px 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        background: #f8fafc;
        color: #0f172a;
        outline: none;
    }
    .dark .form-group select {
        background: #0E1A2F;
        border-color: #1F3154;
        color: #f1f5f9;
    }
    .btn-action {
        width: 100%;
        padding: 10px 16px;
        background: #059669;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .btn-action:hover { opacity: 0.9; }
    .btn-reset {
        width: 100%;
        padding: 10px 16px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
    }
    .dark .btn-reset {
        background: #0E1A2F;
        color: #cbd5e1;
        border-color: #1F3154;
    }
    .hud-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-bottom: 16px;
    }
    .hud-box {
        background: #ffffff;
        border-radius: 12px;
        padding: 14px 10px;
        text-align: center;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }
    .dark .hud-box {
        background: #0B1424;
        border-color: #1F3154;
    }
    .hud-val {
        font-size: 20px;
        font-weight: 800;
        color: #0284c7;
        line-height: 1.2;
    }
    .dark .hud-val { color: #38bdf8; }
    .hud-lbl {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-top: 3px;
    }
    .dark .hud-lbl { color: #94a3b8; }
    .passage-card {
        background: #fafafa;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        max-height: 220px;
        overflow-y: auto;
        font-family: 'JetBrains Mono', monospace;
        font-size: 14px;
        line-height: 1.8;
        user-select: none;
        margin-bottom: 16px;
        white-space: pre-wrap;
    }
    .dark .passage-card {
        background: #070D18;
        border-color: #1F3154;
        color: #e2e8f0;
    }
    .typing-input {
        width: 100%;
        height: 180px;
        padding: 16px;
        border-radius: 8px;
        border: 2px solid #cbd5e1;
        font-family: 'JetBrains Mono', monospace;
        font-size: 14px;
        line-height: 1.8;
        outline: none;
        resize: vertical;
        background: #ffffff;
        color: #0f172a;
        transition: border-color 0.2s;
    }
    .dark .typing-input {
        background: #0E1A2F;
        border-color: #1F3154;
        color: #f1f5f9;
    }
    .typing-input:focus {
        border-color: #0284c7;
    }
    .scorecard-table {
        width: 100%;
        border-collapse: collapse;
        margin: 16px 0;
        font-size: 14px;
    }
    .scorecard-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark .scorecard-table td { border-bottom-color: #1F3154; }
    .scorecard-table td:last-child {
        text-align: right;
        font-weight: 700;
    }
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.7);
        z-index: 999;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .modal-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        width: 100%;
        max-width: 460px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);
    }
    .dark .modal-card {
        background: #0B1424;
        color: #f1f5f9;
        border: 1px solid #1F3154;
    }
    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }
    .status-pass { background: #dcfce7; color: #15803d; }
    .status-fail { background: #fee2e2; color: #b91c1c; }
    @media (max-width: 600px) {
        .hud-grid { grid-template-columns: repeat(3, 1fr); }
        .hud-grid .hud-box:last-child { grid-column: span 3; }
    }
</style>

<main class="typing-container flex-1">

    <div class="text-center mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ashoka-900 dark:text-white tracking-tight">
            ⌨️ SSC Typing Speed Simulator (DEST 2026)
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
            Official exam pattern evaluation for SSC CGL, CHSL, MTS & Railway RRB NTPC.
        </p>
    </div>

    <!-- Controls Card -->
    <div class="typing-card">
        <div class="controls-grid">
            <div class="form-group">
                <label>Exam Mode</label>
                <select id="examMode" onchange="changeMode()">
                    <option value="15">SSC CGL DEST — 15 Mins (2000 Depressions)</option>
                    <option value="10">SSC CHSL — 10 Mins (1750 Depressions)</option>
                    <option value="5">Warm-up — 5 Minutes Practice</option>
                    <option value="2">Speed Test — 2 Minutes Sprint</option>
                </select>
            </div>

            <div class="form-group">
                <label>Passage Topic</label>
                <select id="topicSelect" onchange="changeTopic()">
                    <option value="admin">Good Governance & Public Administration</option>
                    <option value="economy">Indian Economy & Digital Transformation</option>
                    <option value="editorial">The Hindu Editorial: Sustainable Development</option>
                    <option value="history">Modern Indian History & Constitution</option>
                </select>
            </div>

            <div class="form-group">
                <label>&nbsp;</label>
                <button class="btn-action" id="startBtn" onclick="toggleTest()">🚀 Start Test</button>
            </div>

            <div class="form-group">
                <label>&nbsp;</label>
                <button class="btn-reset" onclick="resetTest()">🔄 Reset</button>
            </div>
        </div>
    </div>

    <!-- Live Metrics HUD -->
    <div class="hud-grid">
        <div class="hud-box">
            <div class="hud-val" id="timeDisplay">15:00</div>
            <div class="hud-lbl">Time Left</div>
        </div>
        <div class="hud-box">
            <div class="hud-val" id="keystrokesDisplay">0</div>
            <div class="hud-lbl">Depressions</div>
        </div>
        <div class="hud-box">
            <div class="hud-val" id="wpmDisplay">0</div>
            <div class="hud-lbl">Net WPM</div>
        </div>
        <div class="hud-box">
            <div class="hud-val" id="accuracyDisplay">100%</div>
            <div class="hud-lbl">Accuracy</div>
        </div>
        <div class="hud-box">
            <div class="hud-val" id="errorRateDisplay">0.0%</div>
            <div class="hud-lbl">Error Rate</div>
        </div>
    </div>

    <!-- Passage Card -->
    <div class="typing-card" style="padding-bottom: 12px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <span style="font-size: 12px; font-weight: 700; text-transform: uppercase;" class="text-slate-500 dark:text-slate-400">Official Exam Passage</span>
            <span style="font-size: 12px;" class="text-slate-400" id="passageStats">Words: ~350 • Characters: ~2100</span>
        </div>
        <div class="passage-card" id="passageText">Loading passage...</div>

        <textarea
            class="typing-input"
            id="typeInput"
            placeholder="Click 'Start Test' or simply start typing here to begin the countdown..."
            disabled
            oninput="handleTyping()"
        ></textarea>
    </div>

    <!-- Examination Rules Guidance -->
    <div class="typing-card" style="font-size: 13px;">
        <strong class="text-slate-900 dark:text-white">SSC Typing Evaluation Criteria:</strong>
        <ul style="padding-left: 20px; margin-top: 6px;" class="list-disc space-y-1 text-slate-600 dark:text-slate-400">
            <li><strong>SSC CGL:</strong> Minimum speed of 27 WPM (approx 2000 key depressions in 15 mins). Allowed error limit: UR 5%, OBC/EWS 7%, SC/ST 10%.</li>
            <li><strong>SSC CHSL:</strong> English typing requires 35 WPM (10,500 KDPH / ~1750 key depressions in 10 mins).</li>
            <li>Backspace and Arrow keys are allowed during the test, exactly mirroring the real SSC exam interface.</li>
        </ul>
    </div>

</main>

<!-- Results Modal -->
<div class="modal-overlay" id="resultModal">
    <div class="modal-card">
        <div id="modalBadge" class="status-badge status-pass">QUALIFIED</div>
        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Performance Scorecard</h2>
        <p style="font-size: 13px;" class="text-slate-500 dark:text-slate-400 mb-2">Evaluation based on official SSC DEST criteria</p>

        <table class="scorecard-table">
            <tr><td>Total Key Depressions</td><td id="resDepressions">0</td></tr>
            <tr><td>Gross Speed</td><td id="resGrossWpm">0 WPM</td></tr>
            <tr><td>Net Speed</td><td id="resNetWpm">0 WPM</td></tr>
            <tr><td>Accuracy</td><td id="resAccuracy">0%</td></tr>
            <tr><td>Total Errors Count</td><td id="resErrors">0</td></tr>
            <tr><td>Error Percentage</td><td id="resErrorPct">0%</td></tr>
        </table>

        <div style="display: flex; gap: 10px;">
            <button class="btn-action" style="flex: 1;" onclick="closeModalAndReset()">Practice Again</button>
            <a href="https://t.me/thehindubackups" target="_blank" style="flex: 1; text-decoration: none;">
                <button class="btn-reset" style="width: 100%; background: #0284c7; color: white;">Join Telegram</button>
            </a>
        </div>
    </div>
</div>

<script>
    const PASSAGES = {
        admin: "Good governance is the cornerstone of a vibrant democracy and effective public administration. In recent decades, administrative reforms in India have laid immense emphasis on transparency, accountability, and citizen-centric delivery mechanisms. The implementation of modern digital portals, single-window clearances, and direct benefit transfers has substantially minimized leakages in government welfare schemes. Furthermore, public servants are expected to balance administrative efficiency with institutional empathy, ensuring that the most marginalized sections of society receive timely justice and welfare benefits. Continuous capacity building and technological upgradation among administrative personnel remain essential to navigate complex modern challenges.",
        economy: "India's journey toward becoming a multi-trillion dollar economy is driven by robust macroeconomic fundamentals, demographic dividends, and rapid technological adoption. The expansion of digital public infrastructure such as unified payments, open networks, and biometric identification has established an unprecedented formalization of the informal sector. Simultaneously, strategic initiatives focusing on domestic manufacturing, semiconductor development, and renewable energy integration are enhancing India's resilience against external economic shocks. Maintaining sustained capital expenditure while balancing fiscal discipline will be pivotal in elevating millions out of poverty and ensuring inclusive, sustainable economic prosperity.",
        editorial: "Sustainable development necessitates a balanced equilibrium between economic growth, environmental stewardship, and social justice. As climate variability poses severe threats to agricultural productivity and water security, policymakers must embrace resilient farming methodologies, renewable energy transitions, and comprehensive urban planning. Environmental degradation cannot be treated as an acceptable cost of industrial advancement. Instead, forward-looking economic policies must incentivize green technologies, protect indigenous biodiversity, and ensure that developmental benefits are distributed equitably across all demographic segments of society.",
        history: "The Indian national movement witnessed extraordinary dedication and philosophical diversity, culminating in the attainment of freedom in nineteen forty-seven. The drafting of the Indian Constitution under the visionary leadership of Dr. B. R. Ambedkar laid the democratic bedrock of the republic. By guaranteeing fundamental rights, establishing an independent judiciary, and mandating universal adult suffrage, the Constitution empowered millions of citizens across diverse linguistic, regional, and cultural identities, ensuring lasting stability, sovereignty, and constitutional fraternity."
    };

    let timer = null;
    let totalDuration = 15 * 60;
    let remainingSeconds = totalDuration;
    let isRunning = false;
    let testStarted = false;

    function changeTopic() {
        if (isRunning) resetTest();
        const topic = document.getElementById('topicSelect').value;
        const text = PASSAGES[topic] || PASSAGES.admin;
        document.getElementById('passageText').textContent = text;
        const words = text.trim().split(/\s+/).length;
        document.getElementById('passageStats').textContent = `Words: ~${words} • Characters: ~${text.length}`;
    }

    function changeMode() {
        if (isRunning) resetTest();
        totalDuration = parseInt(document.getElementById('examMode').value) * 60;
        remainingSeconds = totalDuration;
        updateTimerDisplay();
    }

    function updateTimerDisplay() {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        document.getElementById('timeDisplay').textContent =
            `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function toggleTest() {
        if (!isRunning) {
            startTest();
        } else {
            finishTest();
        }
    }

    function startTest() {
        isRunning = true;
        testStarted = true;
        document.getElementById('startBtn').textContent = '⏹️ Submit Test';
        document.getElementById('startBtn').style.background = '#dc2626';
        const input = document.getElementById('typeInput');
        input.disabled = false;
        input.focus();

        timer = setInterval(() => {
            remainingSeconds--;
            updateTimerDisplay();
            updateMetrics();
            if (remainingSeconds <= 0) {
                clearInterval(timer);
                finishTest();
            }
        }, 1000);
    }

    function handleTyping() {
        if (!testStarted && !isRunning) {
            startTest();
        }
        updateMetrics();
    }

    function updateMetrics() {
        const orig = document.getElementById('passageText').textContent;
        const typed = document.getElementById('typeInput').value;

        const depressions = typed.length;
        document.getElementById('keystrokesDisplay').textContent = depressions;

        const timeSpent = Math.max(1, totalDuration - remainingSeconds);
        const minutesSpent = timeSpent / 60;

        const grossWpm = Math.round((depressions / 5) / minutesSpent);

        let errors = 0;
        const minLen = Math.min(orig.length, typed.length);
        for (let i = 0; i < minLen; i++) {
            if (orig[i] !== typed[i]) errors++;
        }
        if (typed.length > orig.length) {
            errors += (typed.length - orig.length);
        }

        const errorPct = typed.length > 0 ? ((errors / typed.length) * 100).toFixed(1) : '0.0';
        const netWpm = Math.max(0, Math.round(grossWpm - (errors / minutesSpent)));
        const accuracy = typed.length > 0 ? Math.max(0, (100 - (errors / typed.length) * 100)).toFixed(1) : '100';

        document.getElementById('wpmDisplay').textContent = netWpm;
        document.getElementById('accuracyDisplay').textContent = accuracy + '%';
        document.getElementById('errorRateDisplay').textContent = errorPct + '%';
    }

    function finishTest() {
        clearInterval(timer);
        isRunning = false;
        document.getElementById('typeInput').disabled = true;
        document.getElementById('startBtn').textContent = '🚀 Start Test';
        document.getElementById('startBtn').style.background = '#059669';

        const orig = document.getElementById('passageText').textContent;
        const typed = document.getElementById('typeInput').value;
        const timeSpent = Math.max(1, totalDuration - remainingSeconds);
        const minutesSpent = timeSpent / 60;
        const depressions = typed.length;

        let errors = 0;
        const minLen = Math.min(orig.length, typed.length);
        for (let i = 0; i < minLen; i++) {
            if (orig[i] !== typed[i]) errors++;
        }
        if (typed.length > orig.length) errors += (typed.length - orig.length);

        const grossWpm = Math.round((depressions / 5) / minutesSpent);
        const netWpm = Math.max(0, Math.round(grossWpm - (errors / minutesSpent)));
        const errorPct = typed.length > 0 ? ((errors / typed.length) * 100).toFixed(2) : '0.00';
        const accuracy = typed.length > 0 ? Math.max(0, (100 - (errors / typed.length) * 100)).toFixed(1) : '100';

        document.getElementById('resDepressions').textContent = depressions;
        document.getElementById('resGrossWpm').textContent = grossWpm + ' WPM';
        document.getElementById('resNetWpm').textContent = netWpm + ' WPM';
        document.getElementById('resAccuracy').textContent = accuracy + '%';
        document.getElementById('resErrors').textContent = errors;
        document.getElementById('resErrorPct').textContent = errorPct + '%';

        const badge = document.getElementById('modalBadge');
        if (netWpm >= 27 && parseFloat(errorPct) <= 7.0) {
            badge.textContent = '✅ QUALIFIED (DEST Cleared)';
            badge.className = 'status-badge status-pass';
        } else {
            badge.textContent = '⚠️ NEEDS PRACTICE';
            badge.className = 'status-badge status-fail';
        }

        document.getElementById('resultModal').style.display = 'flex';
    }

    function closeModalAndReset() {
        document.getElementById('resultModal').style.display = 'none';
        resetTest();
    }

    function resetTest() {
        clearInterval(timer);
        isRunning = false;
        testStarted = false;
        remainingSeconds = totalDuration;
        updateTimerDisplay();
        document.getElementById('typeInput').value = '';
        document.getElementById('typeInput').disabled = true;
        document.getElementById('startBtn').textContent = '🚀 Start Test';
        document.getElementById('startBtn').style.background = '#059669';
        document.getElementById('keystrokesDisplay').textContent = '0';
        document.getElementById('wpmDisplay').textContent = '0';
        document.getElementById('accuracyDisplay').textContent = '100%';
        document.getElementById('errorRateDisplay').textContent = '0.0%';
    }

    document.addEventListener('DOMContentLoaded', () => {
        changeTopic();
        changeMode();
    });
</script>

<?php get_footer(); ?>
