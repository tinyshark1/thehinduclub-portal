<?php
/**
 * The Hindu Club — Profile Settings Component (P2-3)
 *
 * Houses:
 * 1. Target Examination / Study Mode Deck
 * 2. Visual Theme Engine & Reading Mode Switcher
 * 3. 10 Official Civil Services Avatars + Custom Photo Upload
 *
 * Can be rendered via:
 * - Direct page template (/profile/ or /my-account/)
 * - Shortcode: [thehinduclub_profile_settings]
 * - WooCommerce hook: woocommerce_edit_account_form
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the unified Profile Settings deck (Mode Deck + Theme Deck + Avatar Picker).
 */
function thehinduclub_render_profile_settings() {
    ?>
    <div class="thc-profile-settings-deck space-y-8 max-w-3xl mx-auto my-6 p-6 sm:p-8 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-sm text-slate-800 dark:text-slate-200 font-sans" id="thcProfileDeck">
        
        <!-- Header Banner -->
        <div class="border-b border-slate-200 dark:border-night-border pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div id="deckCurrentAvatar" class="w-16 h-16 rounded-2xl bg-ashoka-100 dark:bg-night-800 text-ashoka-800 dark:text-amber-400 flex items-center justify-center text-3xl font-bold border-2 border-ashoka-600 dark:border-amber-400 shadow-xs shrink-0 overflow-hidden">
                    🏛️
                </div>
                <div>
                    <h2 class="text-xl font-bold font-serif text-slate-900 dark:text-white">Aspirant Profile &amp; Study Desk</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Customize your target examination stream, reading theme, and civil service avatar.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-3 py-1 rounded-full text-xs font-mono font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Active Profile</span>
            </span>
        </div>

        <!-- 1. TARGET EXAMINATION STREAM DECK -->
        <div class="space-y-3" id="studyModeDeckSection">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>🎯</span>
                    <span>Target Examination Stream</span>
                </h3>
                <span class="text-xs text-slate-400 font-mono">Prioritizes Editorial &amp; PYQ Feeds</span>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-400">Selecting your target commission personalizes the home feed, daily quizzes, and cutoff reckoners.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1" id="streamDeckOptions">
                <button type="button" onclick="setProfileStream('all')" class="stream-deck-card p-3 rounded-xl border border-slate-200 dark:border-night-border text-left hover:border-ashoka-600 dark:hover:border-amber-400 transition flex items-center justify-between group" data-stream="all">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🌟</span>
                        <div>
                            <strong class="block text-xs font-bold text-slate-900 dark:text-white">All Streams (Comprehensive)</strong>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Complete national broadsheet syllabus</span>
                        </div>
                    </div>
                    <span class="check-mark hidden font-bold text-officer-green dark:text-amber-400">✓</span>
                </button>

                <button type="button" onclick="setProfileStream('upsc')" class="stream-deck-card p-3 rounded-xl border border-slate-200 dark:border-night-border text-left hover:border-ashoka-600 dark:hover:border-amber-400 transition flex items-center justify-between group" data-stream="upsc">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🏛️</span>
                        <div>
                            <strong class="block text-xs font-bold text-slate-900 dark:text-white">UPSC CSE &amp; State PSC</strong>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">GS Papers I–IV &amp; Mains model answers</span>
                        </div>
                    </div>
                    <span class="check-mark hidden font-bold text-officer-green dark:text-amber-400">✓</span>
                </button>

                <button type="button" onclick="setProfileStream('ssc')" class="stream-deck-card p-3 rounded-xl border border-slate-200 dark:border-night-border text-left hover:border-ashoka-600 dark:hover:border-amber-400 transition flex items-center justify-between group" data-stream="ssc">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">⚡</span>
                        <div>
                            <strong class="block text-xs font-bold text-slate-900 dark:text-white">SSC CGL &amp; Central Staff Selection</strong>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Tier-1/2 General Awareness &amp; DEST</span>
                        </div>
                    </div>
                    <span class="check-mark hidden font-bold text-officer-green dark:text-amber-400">✓</span>
                </button>

                <button type="button" onclick="setProfileStream('banking')" class="stream-deck-card p-3 rounded-xl border border-slate-200 dark:border-night-border text-left hover:border-ashoka-600 dark:hover:border-amber-400 transition flex items-center justify-between group" data-stream="banking">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🏦</span>
                        <div>
                            <strong class="block text-xs font-bold text-slate-900 dark:text-white">Banking (IBPS / SBI PO)</strong>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Financial awareness, RBI &amp; Economy</span>
                        </div>
                    </div>
                    <span class="check-mark hidden font-bold text-officer-green dark:text-amber-400">✓</span>
                </button>
            </div>
        </div>

        <!-- 2. READING MODE & THEME DECK -->
        <div class="space-y-3 border-t border-slate-200 dark:border-night-border pt-6" id="themeDeckSection">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>🎨</span>
                    <span>Reading Theme &amp; Contrast Engine</span>
                </h3>
                <span class="text-xs text-slate-400 font-mono">Immediate Visual Update</span>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-400">Engineered to prevent ocular fatigue during marathon 8-hour study sessions.</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-1" id="themeDeckOptions">
                <!-- Light -->
                <button type="button" onclick="setProfileTheme('light')" class="theme-deck-btn p-3 rounded-xl border border-slate-200 dark:border-night-border text-center hover:border-ashoka-600 transition bg-white text-slate-900 flex flex-col items-center gap-1.5" data-theme="light">
                    <span class="text-xl">☀️</span>
                    <strong class="text-xs">Sovereign Light</strong>
                    <span class="text-[10px] text-slate-500">Daytime Print</span>
                </button>

                <!-- Dark -->
                <button type="button" onclick="setProfileTheme('dark')" class="theme-deck-btn p-3 rounded-xl border border-slate-700 text-center hover:border-amber-400 transition bg-slate-900 text-white flex flex-col items-center gap-1.5" data-theme="dark">
                    <span class="text-xl">🌙</span>
                    <strong class="text-xs">Ashoka Dark</strong>
                    <span class="text-[10px] text-slate-400">Night Marathon</span>
                </button>

                <!-- Sepia -->
                <button type="button" onclick="setProfileTheme('sepia')" class="theme-deck-btn p-3 rounded-xl border border-amber-300 text-center hover:border-amber-600 transition bg-[#fbf0d9] text-[#5f4b32] flex flex-col items-center gap-1.5" data-theme="sepia">
                    <span class="text-xl">📜</span>
                    <strong class="text-xs">Eye-Care Sepia</strong>
                    <span class="text-[10px] text-[#7d6342]">Warm Broadsheet</span>
                </button>

                <!-- Reader Focus -->
                <button type="button" onclick="setProfileTheme('reader')" class="theme-deck-btn p-3 rounded-xl border border-emerald-300 text-center hover:border-emerald-600 transition bg-emerald-50/70 text-emerald-950 flex flex-col items-center gap-1.5" data-theme="reader">
                    <span class="text-xl">📖</span>
                    <strong class="text-xs">Focus Reader</strong>
                    <span class="text-[10px] text-emerald-700">Minimalist Contrast</span>
                </button>
            </div>
        </div>

        <!-- 3. 10 CIVIL SERVICES AVATARS + CUSTOM PHOTO -->
        <div class="space-y-4 border-t border-slate-200 dark:border-night-border pt-6" id="avatarPickerSection">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>🎖️</span>
                    <span>Civil Service Aspirant Avatar</span>
                </h3>
                <label for="customAvatarFile" class="text-xs font-mono font-bold text-sky-600 dark:text-sky-400 hover:underline cursor-pointer flex items-center gap-1">
                    <span>📷 Upload Custom Photo</span>
                </label>
                <input type="file" id="customAvatarFile" accept="image/*" class="hidden" onchange="handleCustomAvatarUpload(event)">
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-400">Choose from 10 statutory civil service insignias or upload your passport-size photo (saved 100% locally with zero server upload).</p>

            <!-- 10 Avatars Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 pt-1" id="avatarPickerGrid">
                <!-- Rendered by JavaScript -->
            </div>

            <!-- Custom Avatar Preview if uploaded -->
            <div id="customAvatarBox" class="hidden p-3 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img id="customAvatarPreviewImg" src="" alt="Custom Aspirant Avatar" class="w-12 h-12 rounded-xl object-cover border-2 border-officer-green">
                    <div>
                        <strong class="text-xs font-bold text-slate-900 dark:text-white block">Custom Photo Active</strong>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Stored safely in client storage</span>
                    </div>
                </div>
                <button type="button" onclick="removeCustomAvatar()" class="text-xs text-red-600 dark:text-red-400 font-bold hover:underline font-mono">
                    Remove &times;
                </button>
            </div>
        </div>

        <!-- Actions Strip -->
        <div class="border-t border-slate-200 dark:border-night-border pt-5 flex items-center justify-between">
            <span class="text-xs text-slate-400 font-mono" id="profileSaveStatus">✓ Automatically persisted to device</span>
            <button type="button" onclick="saveProfileSettings(true)" class="bg-officer-green hover:bg-emerald-600 text-white px-5 py-2 rounded-xl text-xs font-bold font-mono transition shadow-sm flex items-center gap-1.5">
                <span>💾 Save Preferences</span>
            </button>
        </div>
    </div>

    <!-- Interactive Logic -->
    <script>
    (function() {
        const THC_AVATARS = [
            { id: 'avatar_1', name: 'District Magistrate', role: 'Civil Servant', icon: '🏛️', bg: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' },
            { id: 'avatar_2', name: 'Superintendent of Police', role: 'IPS Officer', icon: '👮', bg: 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300' },
            { id: 'avatar_3', name: 'Judicial Magistrate', role: 'Justice & Law', icon: '⚖️', bg: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300' },
            { id: 'avatar_4', name: 'Ashok Stambh', role: 'National Crest', icon: '🦁', bg: 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' },
            { id: 'avatar_5', name: 'Bengal Tiger', role: 'Courage & Focus', icon: '🐅', bg: 'bg-orange-100 text-orange-800 dark:bg-orange-950 dark:text-orange-300' },
            { id: 'avatar_6', name: 'Soaring Falcon', role: 'Prelims Vision', icon: '🦅', bg: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950 dark:text-cyan-300' },
            { id: 'avatar_7', name: 'Principal Secretary', role: 'Secretariat', icon: '📜', bg: 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-200' },
            { id: 'avatar_8', name: 'Cyber Officer', role: 'Tech & CPT', icon: '💻', bg: 'bg-teal-100 text-teal-800 dark:bg-teal-950 dark:text-teal-300' },
            { id: 'avatar_9', name: 'Mains Scribe', role: 'Answer Writing', icon: '🖋️', bg: 'bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300' },
            { id: 'avatar_10', name: 'The Navigator', role: 'Rank Strategist', icon: '🧭', bg: 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' }
        ];

        let selectedStream = localStorage.getItem('thc_preferred_stream') || 'all';
        let selectedTheme = localStorage.getItem('thc_theme') || 'light';
        let selectedAvatarId = localStorage.getItem('thc_avatar') || 'avatar_1';
        let customAvatarUrl = localStorage.getItem('thc_custom_avatar') || '';

        function renderAvatars() {
            const grid = document.getElementById('avatarPickerGrid');
            if (!grid) return;

            grid.innerHTML = THC_AVATARS.map(av => {
                const isSelected = (av.id === selectedAvatarId && !customAvatarUrl);
                return `
                    <button type="button" onclick="selectAvatar('${av.id}')" class="p-3 rounded-xl border text-center transition flex flex-col items-center gap-1.5 ${isSelected ? 'border-officer-green bg-emerald-50/60 dark:bg-emerald-950/40 ring-2 ring-officer-green' : 'border-slate-200 dark:border-night-border hover:border-slate-400 bg-white dark:bg-night-850'}">
                        <span class="text-2xl">${av.icon}</span>
                        <strong class="text-xs leading-tight text-slate-900 dark:text-white line-clamp-1">${av.name}</strong>
                        <span class="text-[10px] text-slate-500 font-mono">${av.role}</span>
                    </button>
                `;
            }).join('');

            updateHeaderAvatarPreview();
        }

        function updateHeaderAvatarPreview() {
            const previewEl = document.getElementById('deckCurrentAvatar');
            if (!previewEl) return;

            if (customAvatarUrl) {
                previewEl.innerHTML = `<img src="${customAvatarUrl}" class="w-full h-full object-cover">`;
                const customBox = document.getElementById('customAvatarBox');
                const customImg = document.getElementById('customAvatarPreviewImg');
                if (customBox && customImg) {
                    customImg.src = customAvatarUrl;
                    customBox.classList.remove('hidden');
                }
            } else {
                const av = THC_AVATARS.find(a => a.id === selectedAvatarId) || THC_AVATARS[0];
                previewEl.innerHTML = av.icon;
                const customBox = document.getElementById('customAvatarBox');
                if (customBox) customBox.classList.add('hidden');
            }
        }

        function updateStreamCards() {
            const cards = document.querySelectorAll('#streamDeckOptions .stream-deck-card');
            cards.forEach(card => {
                const st = card.getAttribute('data-stream');
                const check = card.querySelector('.check-mark');
                if (st === selectedStream) {
                    card.classList.add('border-officer-green', 'bg-emerald-50/50', 'dark:bg-emerald-950/30', 'ring-1', 'ring-officer-green');
                    if (check) check.classList.remove('hidden');
                } else {
                    card.classList.remove('border-officer-green', 'bg-emerald-50/50', 'dark:bg-emerald-950/30', 'ring-1', 'ring-officer-green');
                    if (check) check.classList.add('hidden');
                }
            });
        }

        function updateThemeCards() {
            const btns = document.querySelectorAll('#themeDeckOptions .theme-deck-btn');
            btns.forEach(btn => {
                const th = btn.getAttribute('data-theme');
                if (th === selectedTheme) {
                    btn.classList.add('ring-2', 'ring-officer-green', 'dark:ring-amber-400');
                } else {
                    btn.classList.remove('ring-2', 'ring-officer-green', 'dark:ring-amber-400');
                }
            });
        }

        window.setProfileStream = function(stream) {
            selectedStream = stream;
            localStorage.setItem('thc_preferred_stream', stream);
            updateStreamCards();
            showStatusFeedback('Target stream updated: ' + stream.toUpperCase());
        };

        window.setProfileTheme = function(theme) {
            selectedTheme = theme;
            localStorage.setItem('thc_theme', theme);
            updateThemeCards();

            // Apply theme classes to document element
            const doc = document.documentElement;
            doc.classList.remove('light', 'dark', 'sepia', 'reader');
            if (theme === 'dark') {
                doc.classList.add('dark');
            } else if (theme === 'sepia') {
                doc.classList.add('sepia');
            } else if (theme === 'reader') {
                doc.classList.add('reader');
            } else {
                doc.classList.add('light');
            }
            showStatusFeedback('Visual theme set to: ' + theme);
        };

        window.selectAvatar = function(id) {
            selectedAvatarId = id;
            customAvatarUrl = '';
            localStorage.setItem('thc_avatar', id);
            localStorage.removeItem('thc_custom_avatar');
            renderAvatars();
            showStatusFeedback('Avatar updated');
        };

        window.handleCustomAvatarUpload = function(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Image too large. Please select a photo under 2 MB.');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                customAvatarUrl = e.target.result;
                localStorage.setItem('thc_custom_avatar', customAvatarUrl);
                renderAvatars();
                showStatusFeedback('Custom photo avatar activated');
            };
            reader.readAsDataURL(file);
        };

        window.removeCustomAvatar = function() {
            customAvatarUrl = '';
            localStorage.removeItem('thc_custom_avatar');
            renderAvatars();
            showStatusFeedback('Custom avatar removed; restored default emblem');
        };

        window.saveProfileSettings = function(manualClick) {
            localStorage.setItem('thc_preferred_stream', selectedStream);
            localStorage.setItem('thc_theme', selectedTheme);
            localStorage.setItem('thc_avatar', selectedAvatarId);
            if (customAvatarUrl) {
                localStorage.setItem('thc_custom_avatar', customAvatarUrl);
            }

            // Sync with backend API if user session exists
            try {
                const subStr = localStorage.getItem('thc_subscriber');
                if (subStr) {
                    const sub = JSON.parse(subStr);
                    if (sub && sub.email && sub.token) {
                        fetch('/wp-json/thehinduclub/v1/update-profile', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-THC-Email': sub.email,
                                'X-THC-Token': sub.token
                            },
                            body: JSON.stringify({
                                email: sub.email,
                                token: sub.token,
                                avatar: selectedAvatarId,
                                exam: selectedStream
                            })
                        }).catch(() => {});
                    }
                }
            } catch(e) {}

            if (manualClick) {
                showStatusFeedback('✅ All preferences saved successfully!');
            }
        };

        function showStatusFeedback(msg) {
            const el = document.getElementById('profileSaveStatus');
            if (el) {
                el.innerText = '✓ ' + msg;
                el.classList.add('text-officer-green', 'dark:text-amber-400');
                setTimeout(() => {
                    el.classList.remove('text-officer-green', 'dark:text-amber-400');
                    el.innerText = '✓ Automatically persisted to device';
                }, 3000);
            }
        }

        // Initialize UI on DOM load
        renderAvatars();
        updateStreamCards();
        updateThemeCards();
    })();
    </script>
    <?php
}

/**
 * Shortcode handler for [thehinduclub_profile_settings].
 */
function thehinduclub_profile_settings_shortcode() {
    ob_start();
    thehinduclub_render_profile_settings();
    return ob_get_clean();
}
add_shortcode('thehinduclub_profile_settings', 'thehinduclub_profile_settings_shortcode');
add_shortcode('thc_profile_settings', 'thehinduclub_profile_settings_shortcode');

/**
 * Hook into WooCommerce My Account edit form if WooCommerce is active.
 */
add_action('woocommerce_edit_account_form', 'thehinduclub_render_profile_settings');
