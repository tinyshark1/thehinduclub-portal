<?php
/**
 * Template Name: Government Exam Age Calculator & Reckoner
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<style>
    .age-container {
        max-width: 680px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    .age-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
    }
    .dark .age-card {
        background: #0B1424;
        border-color: #1F3154;
        color: #f1f5f9;
    }
    .form-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }
    .dark .form-group label { color: #94a3b8; }
    .form-group input, .form-group select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: #f8fafc;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s;
    }
    .dark .form-group input, .dark .form-group select {
        background: #0E1A2F;
        border-color: #1F3154;
        color: #f1f5f9;
    }
    .form-group input:focus, .form-group select:focus {
        border-color: #0284c7;
    }
    .calc-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #0284c7, #0369a1);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .calc-btn:hover { opacity: 0.9; }
    .result-box {
        display: none;
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border: 2px solid #059669;
        border-radius: 14px;
        padding: 20px;
        margin-top: 16px;
        text-align: center;
    }
    .dark .result-box {
        background: #064E3B;
        border-color: #10B981;
    }
    .age-display {
        font-size: 32px;
        font-weight: 800;
        color: #047857;
        margin: 6px 0;
    }
    .dark .age-display { color: #34D399; }
    .eligibility-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
        font-size: 13px;
    }
    .eligibility-table th {
        background: #0369a1;
        color: white;
        padding: 10px 12px;
        text-align: left;
        font-weight: 700;
    }
    .dark .eligibility-table th { background: #075985; }
    .eligibility-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .dark .eligibility-table td { border-bottom-color: #1F3154; }
    .status-eligible { color: #059669; font-weight: 700; }
    .dark .status-eligible { color: #34D399; }
    .status-not-eligible { color: #dc2626; font-weight: 700; }
    .dark .status-not-eligible { color: #F87171; }
    .status-check { color: #d97706; font-weight: 700; }
    .dark .status-check { color: #FBBF24; }
</style>

<main class="age-container flex-1">

    <div class="text-center mb-4">
        <div class="inline-flex items-center gap-2 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold mb-2">
            <span>🎂 100% Free Aspirant Utility • Category-Wise Cutoff Date Reckoner</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
            Age Calculator for Government Exams (UPSC/SSC/Banking)
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-xl mx-auto">
            Calculate your exact age as of notification cutoff dates with statutory reservation relaxation (OBC, SC, ST, PwBD) across 14 central and state recruitment exams.
        </p>
    </div>

    <!-- AdSense Ad Slot (Above Tool) -->
    <div class="adsense-slot-above my-4 flex justify-center text-center">
        <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="1001001001" data-ad-format="auto" data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>

    <div class="age-card">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">📝 Enter Your Date of Birth & Details</h2>

        <div class="form-group mb-3">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" max="2012-12-31">
        </div>

        <div class="form-group mb-3">
            <label for="cutoff">Cut-Off Date (as specified in exam notification)</label>
            <input type="date" id="cutoff">
        </div>

        <div class="grid grid-cols-2 gap-3 mb-3">
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category">
                    <option value="general">General / EWS</option>
                    <option value="obc">OBC (Non-Creamy Layer)</option>
                    <option value="sc">SC</option>
                    <option value="st">ST</option>
                </select>
            </div>
            <div class="form-group">
                <label for="pwbd">PwBD Status?</label>
                <select id="pwbd">
                    <option value="no">No</option>
                    <option value="yes">Yes (PwBD)</option>
                </select>
            </div>
        </div>

        <button class="calc-btn mt-2" onclick="calculateAge()">Calculate Exact Age & Verify Eligibility</button>

        <div id="result" class="result-box">
            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Your Age as on Cut-Off Date:</p>
            <p class="age-display" id="ageDisplay"></p>
            <p class="text-xs text-slate-500 dark:text-slate-400" id="ageExact"></p>
        </div>
    </div>

    <!-- Eligibility Results Table -->
    <div class="age-card" id="eligibilityCard" style="display:none;">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2">📋 Multi-Exam Eligibility Breakdown</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
            Calculated for: <strong class="text-slate-800 dark:text-slate-200" id="userAgeSpan"></strong> • Category: <strong class="text-slate-800 dark:text-slate-200" id="userCatSpan"></strong>
        </p>

        <div class="overflow-x-auto">
            <table class="eligibility-table">
                <thead>
                    <tr>
                        <th>Examination</th>
                        <th>Age Window</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="eligibilityBody"></tbody>
            </table>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-3 italic">
            * Age limits incorporate applicable reservation relaxation (OBC +3 yrs, SC/ST +5 yrs, PwBD +10 yrs).
        </p>
    </div>

    <!-- AdSense Ad Slot (After Tool) -->
    <div class="adsense-slot-after my-6 flex justify-center text-center">
        <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="2002002002" data-ad-format="auto" data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>

    <!-- Editorial Cross-Link & Preparation Advisory -->
    <div class="editorial-cross-link mt-6 p-4 rounded-xl bg-slate-50 dark:bg-night-900 border border-slate-200 dark:border-night-border flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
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
const EXAMS = [
    { name: "SSC CGL",          min: 18, max: 32, obc: 3, scst: 5, pwbd: 10 },
    { name: "SSC CHSL",         min: 18, max: 27, obc: 3, scst: 5, pwbd: 10 },
    { name: "SSC MTS",          min: 18, max: 27, obc: 3, scst: 5, pwbd: 10 },
    { name: "UPSC CSE Prelims", min: 21, max: 32, obc: 3, scst: 5, pwbd: 10 },
    { name: "UPSC CDS",         min: 19, max: 25, obc: 0, scst: 0, pwbd: 0 },
    { name: "UPSC NDA",         min: 16.5, max: 19.5, obc: 0, scst: 0, pwbd: 0 },
    { name: "IBPS PO",          min: 20, max: 30, obc: 3, scst: 5, pwbd: 10 },
    { name: "IBPS Clerk",       min: 20, max: 28, obc: 3, scst: 5, pwbd: 10 },
    { name: "SBI PO",           min: 21, max: 30, obc: 3, scst: 5, pwbd: 10 },
    { name: "SBI Clerk",        min: 20, max: 28, obc: 3, scst: 5, pwbd: 10 },
    { name: "RBI Grade B",      min: 21, max: 30, obc: 3, scst: 5, pwbd: 10 },
    { name: "RRB NTPC (Grad.)", min: 18, max: 33, obc: 3, scst: 5, pwbd: 10 },
    { name: "RRB Group D",      min: 18, max: 33, obc: 3, scst: 5, pwbd: 10 },
    { name: "State PSC (Avg.)", min: 21, max: 40, obc: 3, scst: 5, pwbd: 10 },
];

function calculateAge() {
    const dobInput = document.getElementById('dob').value;
    const cutoffInput = document.getElementById('cutoff').value;
    const category = document.getElementById('category').value;
    const isPwbd = document.getElementById('pwbd').value === 'yes';

    if (!dobInput) { alert('Please enter your Date of Birth'); return; }

    const dob = new Date(dobInput);
    const cutoff = cutoffInput ? new Date(cutoffInput) : new Date();

    if (dob >= cutoff) { alert('Date of Birth must be before the Cut-Off Date'); return; }

    let years = cutoff.getFullYear() - dob.getFullYear();
    let months = cutoff.getMonth() - dob.getMonth();
    let days = cutoff.getDate() - dob.getDate();

    if (days < 0) {
        months--;
        const prevMonth = new Date(cutoff.getFullYear(), cutoff.getMonth(), 0);
        days += prevMonth.getDate();
    }
    if (months < 0) {
        years--;
        months += 12;
    }

    document.getElementById('ageDisplay').textContent = `${years} Years`;
    document.getElementById('ageExact').textContent = `${years} years, ${months} months, ${days} days`;
    document.getElementById('result').style.display = 'block';

    const categoryLabel = { general: 'General', obc: 'OBC', sc: 'SC', st: 'ST' }[category];
    document.getElementById('userAgeSpan').textContent = `${years} yrs ${months} mo`;
    document.getElementById('userCatSpan').textContent = categoryLabel + (isPwbd ? ' + PwBD' : '');

    const tbody = document.getElementById('eligibilityBody');
    tbody.innerHTML = '';

    const ageDecimal = years + (months / 12) + (days / 365);

    EXAMS.forEach(exam => {
        let maxAge = exam.max;
        if (category === 'obc') maxAge += exam.obc;
        else if (category === 'sc' || category === 'st') maxAge += exam.scst;
        if (isPwbd) maxAge += exam.pwbd;

        let status, statusClass;
        if (ageDecimal < exam.min) {
            status = '⏳ Below Age Window';
            statusClass = 'status-check';
        } else if (ageDecimal <= maxAge) {
            status = '✅ Eligible';
            statusClass = 'status-eligible';
        } else {
            status = '❌ Over Age Limit';
            statusClass = 'status-not-eligible';
        }

        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${exam.name}</strong></td>
            <td>${exam.min}–${maxAge} yrs</td>
            <td class="${statusClass}">${status}</td>
        `;
        tbody.appendChild(row);
    });

    document.getElementById('eligibilityCard').style.display = 'block';
    document.getElementById('eligibilityCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('cutoff').valueAsDate = new Date();
});
</script>

<?php get_footer(); ?>
