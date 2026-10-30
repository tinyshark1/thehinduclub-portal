
// ===== SCRIPT BLOCK 0 (attrs: ) =====

    function applyTheme(themeName) {
      if (themeName === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
        if (document.body) {
          document.body.classList.add('dark');
          document.body.classList.remove('light');
        }
      } else {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
        if (document.body) {
          document.body.classList.add('light');
          document.body.classList.remove('dark');
        }
      }
      updateThemeIcons();
    }

    function updateThemeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      const sunIcon = document.getElementById('sunIcon');
      const moonIcon = document.getElementById('moonIcon');
      if (sunIcon && moonIcon) {
        if (isDark) {
          sunIcon.classList.remove('hidden');
          sunIcon.style.display = 'block';
          moonIcon.classList.add('hidden');
          moonIcon.style.display = 'none';
        } else {
          sunIcon.classList.add('hidden');
          sunIcon.style.display = 'none';
          moonIcon.classList.remove('hidden');
          moonIcon.style.display = 'block';
        }
      }
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      const newTheme = isDark ? 'light' : 'dark';
      applyTheme(newTheme);
      try {
        localStorage.setItem('thc_theme', newTheme);
      } catch(e) {}
    }

    // Immediate execution before DOM paint
    (function() {
      try {
        const savedTheme = localStorage.getItem('thc_theme');
        if (savedTheme === 'dark') {
          document.documentElement.classList.add('dark');
          document.documentElement.classList.remove('light');
        } else if (savedTheme === 'light') {
          document.documentElement.classList.add('light');
          document.documentElement.classList.remove('dark');
        } else {
          const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          if (prefersDark) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
          } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
          }
        }
      } catch(e) {}
    })();

    function openAuthModal() {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.remove('hidden');
      modal.style.display = 'flex';
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        const s1 = document.getElementById('otpStep1Area');
        const s2 = document.getElementById('otpStep2Area');
        const ps = document.getElementById('profileSetupArea');
        const ov = document.getElementById('otpVerifiedVaultArea');
        if (s1) s1.classList.add('hidden');
        if (s2) s2.classList.add('hidden');
        if (ps) ps.classList.add('hidden');
        if (ov) ov.classList.remove('hidden');
        const title = document.getElementById('authModalTitle');
        if (title) title.innerText = 'Aspirant Member Vault';
      } else {
        const s1 = document.getElementById('otpStep1Area');
        const s2 = document.getElementById('otpStep2Area');
        const ps = document.getElementById('profileSetupArea');
        const ov = document.getElementById('otpVerifiedVaultArea');
        if (s1) s1.classList.remove('hidden');
        if (s2) s2.classList.add('hidden');
        if (ps) ps.classList.add('hidden');
        if (ov) ov.classList.add('hidden');
        setTimeout(() => {
          const inp = document.getElementById('otpEmailInput');
          if (inp) inp.focus();
        }, 100);
      }
    }

    function closeAuthModal() {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.add('hidden');
      modal.style.display = 'none';
    }

    function handleHeaderUserClick() {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        const dropdown = document.getElementById('headerUserDropdown');
        if (dropdown) dropdown.classList.toggle('hidden');
      } else {
        openAuthModal();
      }
    }

    function updateUniversalPortalTime() {
      try {
        const now = new Date();
        const istOptions = { timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short', year: 'numeric' };
        const istLongOptions = { timeZone: 'Asia/Kolkata', day: 'numeric', month: 'long', year: 'numeric' };
        const istMonthDayOptions = { timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short' };
        const istDayOptions = { timeZone: 'Asia/Kolkata', weekday: 'long' };
        
        const istDateStr = new Intl.DateTimeFormat('en-IN', istOptions).format(now);
        const istLongStr = new Intl.DateTimeFormat('en-IN', istLongOptions).format(now);
        const istMonthDay = new Intl.DateTimeFormat('en-IN', istMonthDayOptions).format(now);
        const istDayStr = new Intl.DateTimeFormat('en-IN', istDayOptions).format(now);

        const ribbonEl = document.getElementById('liveRibbonToday');
        if (ribbonEl) {
          ribbonEl.innerText = 'TODAY: ' + istDateStr;
        }

        const upscTarget = new Date('2027-05-23T09:30:00+05:30');
        const diffUpsc = Math.max(0, Math.ceil((upscTarget - now) / (1000 * 60 * 60 * 24)));
        const upscTicker = document.getElementById('ribbonUpscTicker');
        if (upscTicker) {
          upscTicker.innerHTML = `⏱️ UPSC CSE Prelims 2027: <strong class="text-white">${diffUpsc} Days</strong>`;
        }

        document.querySelectorAll('[data-auto-date="today"]').forEach(el => el.innerText = istDateStr);
        document.querySelectorAll('[data-auto-date="long"]').forEach(el => el.innerText = istLongStr);
        document.querySelectorAll('[data-auto-date="month-day"]').forEach(el => el.innerText = istMonthDay);
        document.querySelectorAll('[data-auto-day="long"]').forEach(el => el.innerText = `(${istDayStr})`);
      } catch(e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateThemeIcons();
      updateUniversalPortalTime();
      setInterval(updateUniversalPortalTime, 60000);
    });
    window.addEventListener('load', () => {
      updateThemeIcons();
      updateUniversalPortalTime();
    });
  
// ===== SCRIPT BLOCK 1 (attrs:  src="https://cdn.tailwindcss.com") =====

// ===== SCRIPT BLOCK 2 (attrs: ) =====

    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            ashoka: {
              950: '#030812',
              900: '#06101E',
              800: '#0A192F',
              700: '#112240',
              600: '#1E3A5F',
              500: '#2A4E7E'
            },
            officer: {
              green: '#046A38',
              emerald: '#059669',
              light: '#E8F5E9',
              dark: '#034524'
            },
            kesar: {
              400: '#F59E0B',
              500: '#D97706',
              600: '#B45309',
              light: '#FEF3C7',
              dark: '#78350F'
            },
            parchment: {
              50: '#FAF9F6',
              100: '#F4F2EC',
              200: '#EAE6DD'
            },
            night: {
              950: '#070D18',
              900: '#0B1424',
              850: '#0E1A2F',
              800: '#13213B',
              750: '#182846',
              700: '#1C2E52',
              border: '#1F3154',
              borderSubtle: '#182744'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
            serif: ['"Newsreader"', 'Georgia', 'serif'],
            cinzel: ['"Cinzel"', 'serif'],
            mono: ['"JetBrains Mono"', 'monospace']
          }
        }
      }
    };
  
// ===== SCRIPT BLOCK 5 (attrs: ) =====

            let currentThcCat = 'all';
            let currentThcStatus = 'all';

            function thcFilterCategory(cat) {
                currentThcCat = cat;
                document.querySelectorAll('.thc-cat-btn').forEach(b => {
                    b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
                    b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
                });
                const activeBtn = document.getElementById('btn-cat-' + cat);
                if (activeBtn) {
                    activeBtn.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
                    activeBtn.classList.add('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
                }
                applyThcFilters();
            }

            function thcFilterStatus(status) {
                currentThcStatus = (currentThcStatus === status) ? 'all' : status;
                document.querySelectorAll('.thc-status-chip').forEach(c => c.classList.remove('ring-2', 'ring-offset-1', 'ring-sky-500'));
                if (currentThcStatus !== 'all') {
                    event.currentTarget.classList.add('ring-2', 'ring-offset-1', 'ring-sky-500');
                }
                applyThcFilters();
            }

            function thcSearchFilter() {
                applyThcFilters();
            }

            function applyThcFilters() {
                const searchQ = document.getElementById('thcRadarSearch').value.toLowerCase().trim();
                const rows = document.querySelectorAll('.thc-job-row');

                rows.forEach(row => {
                    const rowCat = row.getAttribute('data-category');
                    const rowStatus = row.getAttribute('data-status');
                    const rowTitle = row.getAttribute('data-title');

                    const matchCat = (currentThcCat === 'all' || rowCat === currentThcCat);
                    const matchStatus = (currentThcStatus === 'all' || rowStatus === currentThcStatus);
                    const matchSearch = (!searchQ || rowTitle.includes(searchQ));

                    if (matchCat && matchStatus && matchSearch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            // Client-side branded PDF download with [thehindu.club] filename guarantee
            function thcBrandedPdfDownload(e, url, brandedFilename) {
                // If browser allows direct blob fetching, save with mandatory domain suffix
                if (window.fetch && window.Blob && url.startsWith('http')) {
                    // Try fetch for seamless local save with branded name
                    fetch(url, { mode: 'cors' })
                        .then(resp => {
                            if (!resp.ok) throw new Error('CORS or network restrict');
                            return resp.blob();
                        })
                        .then(blob => {
                            e.preventDefault();
                            const blobUrl = URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = blobUrl;
                            a.download = brandedFilename;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            URL.revokeObjectURL(blobUrl);
                        })
                        .catch(() => {
                            // If direct fetch restricted by commission CORS, normal download attribute will trigger
                        });
                }
            }
        
// ===== SCRIPT BLOCK 6 (attrs: ) =====

  // 1. Quick Photo Upload Simulation
  function handleQuickPhotoUpload(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const dropContent = document.getElementById('quickDropContent');
      const result = document.getElementById('quickPhotoResult');
      const sizeTag = document.getElementById('quickSizeTag');
      dropContent.classList.add('hidden');
      result.classList.remove('hidden');
      const simulatedSize = (Math.random() * (45 - 22) + 22).toFixed(1);
      sizeTag.textContent = simulatedSize + ' KB';
    }
  }

  // 2. Quick Typing Test Simulation
  let quickTypingStart = null;
  function handleQuickTyping(input) {
    const val = input.value;
    if (!quickTypingStart && val.length > 0) {
      quickTypingStart = Date.now();
    }
    if (quickTypingStart) {
      const elapsedMinutes = (Date.now() - quickTypingStart) / 60000;
      const words = val.length / 5;
      const wpm = elapsedMinutes > 0 ? Math.round(words / elapsedMinutes) : 0;
      document.getElementById('quickWpmTag').textContent = wpm > 120 ? 120 : wpm;
      
      const target = document.getElementById('quickPromptText').textContent.trim();
      let errors = 0;
      for (let i = 0; i < val.length; i++) {
        if (val[i] !== target[i]) errors++;
      }
      const acc = val.length > 0 ? Math.max(0, Math.round(((val.length - errors) / val.length) * 100)) : 100;
      document.getElementById('quickAccTag').textContent = acc + '%';
    }
  }

  // 3. Quick Age Calculator
  function handleQuickAgeCalc() {
    const dobVal = document.getElementById('quickDobInput').value;
    const cat = document.getElementById('quickCatInput').value;
    const res = document.getElementById('quickAgeResult');
    if (!dobVal) return;

    const dob = new Date(dobVal);
    const cutoff = new Date('2026-08-01');
    let years = cutoff.getFullYear() - dob.getFullYear();
    let m = cutoff.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && cutoff.getDate() < dob.getDate())) {
      years--;
    }
    const maxAge = cat === 'SC_ST' ? 37 : (cat === 'OBC' ? 35 : 32);
    if (years >= 21 && years <= maxAge) {
      res.innerHTML = `🟢 Age: ${years}y • ELIGIBLE for UPSC (Max ${maxAge}y)`;
      res.className = 'text-[11px] font-mono text-center font-bold text-emerald-600 dark:text-emerald-400';
    } else {
      res.innerHTML = `⚠️ Age: ${years}y • OVER-AGE for ${cat} (Limit ${maxAge}y)`;
      res.className = 'text-[11px] font-mono text-center font-bold text-red-600 dark:text-red-400';
    }
  }

  // 4. Question of the Day Interactivity
  function checkQuiz(btn, isCorrect) {
    const feedback = document.getElementById('quizFeedback');
    const allButtons = document.querySelectorAll('.quiz-option-btn');
    allButtons.forEach(b => {
      b.disabled = true;
      b.style.opacity = '0.7';
    });
    btn.style.opacity = '1';

    if (isCorrect) {
      btn.style.borderColor = '#059669';
      btn.style.backgroundColor = 'rgba(5, 150, 105, 0.15)';
      feedback.className = 'text-xs p-3 rounded-lg leading-relaxed mt-2 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-800';
      feedback.innerHTML = '<strong>✅ Correct!</strong> Article 280 requires the President to constitute a Finance Commission to recommend horizontal and vertical tax devolutions.';
    } else {
      btn.style.borderColor = '#DC2626';
      btn.style.backgroundColor = 'rgba(220, 38, 38, 0.15)';
      feedback.className = 'text-xs p-3 rounded-lg leading-relaxed mt-2 bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-200 border border-red-300 dark:border-red-800';
      feedback.innerHTML = '<strong>❌ Incorrect.</strong> The correct answer is <strong>B) Article 280</strong>. Article 270 governs tax distribution, while Article 280 mandates the Commission itself.';
    }
    feedback.classList.remove('hidden');
  }

  // 5. Font Resizer
  let currentFontSizePercent = 100;
  function adjustFontSize(delta) {
    currentFontSizePercent += delta * 10;
    if (currentFontSizePercent < 80) currentFontSizePercent = 80;
    if (currentFontSizePercent > 140) currentFontSizePercent = 140;
    const body = document.getElementById('editorialBody');
    if (body) {
      body.style.fontSize = (currentFontSizePercent / 100) * 1 + 'rem';
    }
  }

  // 6. Audio Waveform Toggle Simulation
  window.isAudioPlaying = window.isAudioPlaying || false;
  function toggleAudioBriefing() {
    window.isAudioPlaying = !window.isAudioPlaying;
    const wave = document.getElementById('audioWave');
    if (window.isAudioPlaying) {
      wave.style.opacity = '1';
    } else {
      wave.style.opacity = '0.4';
    }
  }

  // 7. Bookmark Toggle with LocalStorage
  function toggleBookmark(btn) {
    const icon = btn.querySelector('.bookmark-icon');
    const isBookmarked = icon.getAttribute('fill') === 'currentColor';
    if (isBookmarked) {
      icon.setAttribute('fill', 'none');
      btn.classList.remove('text-amber-500');
      btn.classList.add('text-slate-400');
    } else {
      icon.setAttribute('fill', 'currentColor');
      btn.classList.remove('text-slate-400');
      btn.classList.add('text-amber-500');
    }
  }

// ===== SCRIPT BLOCK 7 (attrs: ) =====

    function showToast(msg, icon = '✓') {
      const toast = document.getElementById('appToast');
      const tIcon = document.getElementById('toastIcon');
      const tMsg = document.getElementById('toastMsg');
      if (!toast) return;
      if (tIcon) tIcon.textContent = icon;
      if (tMsg) tMsg.textContent = msg;
      toast.classList.remove('hidden');
      clearTimeout(window._toastTimer);
      window._toastTimer = setTimeout(() => {
        toast.classList.add('hidden');
      }, 3000);
    }

    // Dynamic OS Theme Preference Listener
    if (window.matchMedia) {
      window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
        if (!localStorage.getItem('thc_theme') && typeof applyTheme === 'function') {
          applyTheme(e.matches ? 'dark' : 'light');
        }
      });
    }

    function switchExamMode(mode, showFeedback = true) {
      // 1. Highlight tab button
      document.querySelectorAll('#examTabs .tab-btn-pill, .tab-btn').forEach(b => {
        b.classList.remove('active');
      });
      const activeBtn = document.getElementById('tab-' + mode);
      if (activeBtn) {
        activeBtn.classList.add('active');
      }

      // 2. Update Headline & Feedback Banner in index.php
      const banner = document.getElementById('streamFeedbackBanner');
      const icon = document.getElementById('streamFeedbackIcon');
      const title = document.getElementById('streamFeedbackTitle');
      const desc = document.getElementById('streamFeedbackDesc');
      const hubLink = document.getElementById('streamHubLink');
      const headline = document.getElementById('modeHeadline');

      let streamName = 'All Streams';

      if (mode === 'all') {
        if (banner) banner.classList.add('hidden');
        if (headline) headline.innerText = 'What are you preparing for today?';
        streamName = 'All Streams';
      } else {
        if (banner) banner.classList.remove('hidden');
        if (mode === 'upsc') {
          streamName = 'UPSC Civil Services & State PSC';
          if (icon) icon.innerText = '🏛️';
          if (title) title.innerText = 'Personalized Study Desk: UPSC Civil Services & State PSC';
          if (desc) desc.innerText = 'GS Paper I–IV syllabus matrix, Daily Editorial breakdown & Mains model answer blueprints prioritized.';
          if (hubLink) {
            hubLink.href = 'https://mediumturquoise-dog-510606.hostingersite.com/upsc-exams/';
            hubLink.innerText = 'Open UPSC Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for UPSC & State PSC';
        } else if (mode === 'ssc') {
          streamName = 'SSC & Railways Central Hub';
          if (icon) icon.innerText = '⚡';
          if (title) title.innerText = 'Personalized Study Desk: SSC & Railways Central Hub';
          if (desc) desc.innerText = 'Official SSC exam calendar, CGL/CHSL DEST typing simulators & photo resizer prioritized.';
          if (hubLink) {
            hubLink.href = 'https://mediumturquoise-dog-510606.hostingersite.com/ssc-exams/';
            hubLink.innerText = 'Open SSC Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for SSC & Railways';
        } else if (mode === 'banking') {
          streamName = 'Banking & Insurance Hub';
          if (icon) icon.innerText = '🏦';
          if (title) title.innerText = 'Personalized Study Desk: Banking & Insurance Hub';
          if (desc) desc.innerText = 'SBI PO, IBPS PO/Clerk, quantitative aptitude & banking economy capsules prioritized.';
          if (hubLink) {
            hubLink.href = 'https://mediumturquoise-dog-510606.hostingersite.com/banking-exams/';
            hubLink.innerText = 'Open Banking Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for Banking (SBI / IBPS)';
        }
      }

      // 3. Filter Vacancy Radar table (.radar-row in index.php)
      const radarRows = document.querySelectorAll('.radar-row');
      if (radarRows.length) {
        radarRows.forEach(row => {
          const cat = (row.getAttribute('data-cat') || '').toLowerCase();
          let match = false;
          if (mode === 'all') {
            match = true;
          } else if (mode === 'upsc') {
            match = (cat === 'upsc');
          } else if (mode === 'ssc') {
            match = (cat === 'ssc' || cat === 'railway');
          } else if (mode === 'banking') {
            match = (cat === 'banking');
          }
          row.style.display = match ? '' : 'none';
        });

        // Sync category buttons on Vacancy Radar
        const rcatId = (mode === 'all') ? 'rcat-all' : ('rcat-' + (mode === 'ssc' ? 'ssc' : mode));
        document.querySelectorAll('.rcat-btn').forEach(b => {
          b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
          b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
        });
        const rcatBtn = document.getElementById(rcatId);
        if (rcatBtn) {
          rcatBtn.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
          rcatBtn.classList.add('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
        }
      }

      // 4. Also filter .job-row for page-job-radar.php if present
      const jobRows = document.querySelectorAll('.job-row');
      if (jobRows.length) {
        jobRows.forEach(r => {
          const dept = r.getAttribute('data-dept') || '';
          if (mode === 'all' || dept === mode || r.classList.contains(mode)) {
            r.style.display = '';
          } else {
            r.style.display = 'none';
          }
        });
      }

      // 5. Highlight Relevant Tools in Tools Dock
      const toolCards = document.querySelectorAll('.card-tool-interactive');
      toolCards.forEach(c => {
        c.classList.remove('ring-2', 'ring-amber-500', 'ring-emerald-500', 'ring-sky-500');
      });
      if (toolCards.length >= 3) {
        if (mode === 'upsc') {
          toolCards[0].classList.add('ring-2', 'ring-amber-500');
          toolCards[2].classList.add('ring-2', 'ring-amber-500');
        } else if (mode === 'ssc') {
          toolCards[1].classList.add('ring-2', 'ring-emerald-500');
          toolCards[0].classList.add('ring-2', 'ring-emerald-500');
        } else if (mode === 'banking') {
          toolCards[2].classList.add('ring-2', 'ring-sky-500');
        }
      }

      // 6. Interactive Toast Notification
      if (showFeedback && typeof showToast === 'function') {
        const iconMap = { all: '🌟', upsc: '🏛️', ssc: '⚡', banking: '🏦' };
        showToast(`${iconMap[mode] || '✓'} Switched to ${streamName}!`);
      }

      // 7. Persist preference to localStorage
      try {
        localStorage.setItem('thc_preferred_stream', mode);
      } catch(e) {}
    }

    document.addEventListener('DOMContentLoaded', function() {
      try {
        const savedStream = localStorage.getItem('thc_preferred_stream');
        if (savedStream && savedStream !== 'all') {
          switchExamMode(savedStream, false);
        }
      } catch(e) {}
    });

    let userFontSize = 16;
    function adjustFontSize(delta) {
      userFontSize = Math.min(22, Math.max(13, userFontSize + delta));
      const el = document.getElementById('editorialBody');
      if (el) {
        el.style.fontSize = userFontSize + 'px';
        el.style.lineHeight = (userFontSize * 1.6) + 'px';
      }
    }

    function checkQuiz(btn, isCorrect) {
      const parent = document.getElementById('quizOptions');
      if (!parent) return;
      const buttons = parent.querySelectorAll('button');
      buttons.forEach(b => {
        b.disabled = true;
        b.classList.remove('hover:bg-slate-50', 'dark:hover:bg-night-700');
      });

      const feedback = document.getElementById('quizFeedback');
      if (isCorrect) {
        btn.classList.add('bg-emerald-50', 'dark:bg-emerald-950/60', 'border-emerald-500', 'text-officer-green', 'dark:text-emerald-300', 'font-bold');
        btn.querySelector('.indicator').innerText = '✓ Correct';
        if (feedback) {
          feedback.className = 'text-xs p-3 rounded-lg leading-relaxed bg-emerald-50 dark:bg-emerald-950/40 text-emerald-900 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-700';
          feedback.innerHTML = '<strong>Explanation:</strong> Under Article 280, the President constitutes the Finance Commission every five years to recommend the distribution of net tax proceeds between the Union and States.';
          feedback.classList.remove('hidden');
        }
      } else {
        btn.classList.add('bg-rose-50', 'dark:bg-rose-950/60', 'border-rose-500', 'text-rose-700', 'dark:text-rose-300');
        btn.querySelector('.indicator').innerText = '✗ Incorrect';
        buttons.forEach(b => {
          if (b.innerText.includes('Article 280')) {
            b.classList.add('bg-emerald-50', 'dark:bg-emerald-950/60', 'border-emerald-500', 'text-officer-green', 'dark:text-emerald-300', 'font-bold');
            b.querySelector('.indicator').innerText = '✓ Correct Answer';
          }
        });
        if (feedback) {
          feedback.className = 'text-xs p-3 rounded-lg leading-relaxed bg-rose-50 dark:bg-rose-950/40 text-rose-900 dark:text-rose-200 border border-rose-300 dark:border-rose-700';
          feedback.innerHTML = '<strong>Explanation:</strong> Incorrect. The correct answer is <strong>Article 280</strong>. Article 270 governs the divisible pool, while Article 275 covers statutory grants-in-aid.';
          feedback.classList.remove('hidden');
        }
      }
    }

    function toggleAnswer() {
      const content = document.getElementById('modelAnswerContent');
      const chevron = document.getElementById('answerChevron');
      const label = document.getElementById('answerToggleText');
      if (content) {
        const isHidden = content.classList.contains('hidden');
        if (isHidden) {
          content.classList.remove('hidden');
          chevron.classList.add('rotate-180');
          label.innerText = '📖 Hide Model Answer Framework';
        } else {
          content.classList.add('hidden');
          chevron.classList.remove('rotate-180');
          label.innerText = '📖 Click to Reveal Model Answer Framework';
        }
      }
    }

    function toggleAudioBriefing() {
      const dock = document.getElementById('audioDock');
      if (dock) {
        dock.classList.toggle('hidden');
      }
    }

    window.isAudioPlaying = window.isAudioPlaying || false;
    function togglePlayPause() {
      window.isAudioPlaying = !window.isAudioPlaying;
      const btn = document.getElementById('playPauseBtn');
      if (btn) {
        btn.innerText = window.isAudioPlaying ? '❚❚' : '▶';
      }
    }

    const speeds = ['1.0x', '1.25x', '1.5x', '2.0x'];
    let speedIdx = 0;
    function cycleAudioSpeed(btn) {
      speedIdx = (speedIdx + 1) % speeds.length;
      btn.innerText = speeds[speedIdx];
    }

    function toggleBookmark(btn) {
      const icon = btn.querySelector('.bookmark-icon');
      if (icon) {
        const isSaved = icon.getAttribute('fill') === 'currentColor';
        if (isSaved) {
          icon.setAttribute('fill', 'none');
          btn.classList.remove('text-amber-500');
          btn.classList.add('text-slate-400');
          showToast('Removed from reading bookmarks.');
        } else {
          icon.setAttribute('fill', 'currentColor');
          btn.classList.remove('text-slate-400');
          btn.classList.add('text-amber-500');
          showToast('Saved to your Aspirant Bookmarks!');
        }
      }
    }

    function handleQuickDrill(btn, isCorrect, expText) {
      try {
        const parent = btn.closest('#editorialQuickQuiz') || btn.closest('.quick-quiz-grid') || btn.parentElement;
        const allBtns = parent.querySelectorAll('button');
        allBtns.forEach(b => {
          b.disabled = true;
          b.classList.remove('hover:bg-slate-100', 'dark:hover:bg-night-700');
        });

        const expBox = parent.parentElement.querySelector('#quickDrillExplanation') || parent.parentElement.querySelector('.quick-drill-explanation');

        if (isCorrect) {
          btn.classList.add('bg-emerald-600', 'text-white', 'border-emerald-700');
          const mark = btn.querySelector('.drill-mark');
          if (mark) { mark.innerText = '✓ Correct'; mark.classList.remove('hidden'); }
          if (expBox) {
            expBox.className = 'text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border bg-emerald-50 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200';
            expBox.innerHTML = '<strong>✅ Correct Concept:</strong> ' + expText;
            expBox.classList.remove('hidden');
          }
        } else {
          btn.classList.add('bg-rose-600', 'text-white', 'border-rose-700');
          const mark = btn.querySelector('.drill-mark');
          if (mark) { mark.innerText = '✗ Incorrect'; mark.classList.remove('hidden'); }
          allBtns[0].classList.add('bg-emerald-100', 'text-emerald-900', 'border-emerald-500', 'dark:bg-emerald-950/60', 'dark:text-emerald-200');
          if (expBox) {
            expBox.className = 'text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border bg-rose-50 dark:bg-rose-950/40 border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200';
            expBox.innerHTML = '<strong>❌ Incorrect:</strong> Correct Answer is <strong>(A)</strong>.<br/><span class="mt-1 block text-slate-700 dark:text-slate-300">' + expText + '</span>';
            expBox.classList.remove('hidden');
          }
        }
      } catch(e) {}
    }

      const modal = document.getElementById('searchModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.getElementById('omniSearchInput').focus();
      }
    }
    function closeSearchModal() {
      const modal = document.getElementById('searchModal');
      if (modal) modal.classList.add('hidden');
    }

    window.addEventListener('keydown', function(e) {
      if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        openSearchModal();
      }
      if (e.key === 'Escape') {
        closeSearchModal();
        closeAuthModal();
      }
    });

    // 10 OFFICIAL CIVIL SERVICE & ASPIRANT AVATARS
    const THC_AVATARS = [
      { id: 'avatar_1', name: 'District Magistrate', role: 'Civil Servant', icon: '🏛️', bg: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300' },
      { id: 'avatar_2', name: 'Superintendent of Police', role: 'IPS Officer', icon: '👮', bg: 'bg-sky-100 text-sky-800 dark:bg-sky-900/60 dark:text-sky-300' },
      { id: 'avatar_3', name: 'Judicial Magistrate', role: 'Justice & Law', icon: '⚖️', bg: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/60 dark:text-indigo-300' },
      { id: 'avatar_4', name: 'Ashok Stambh', role: 'National Crest', icon: '🦁', bg: 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300' },
      { id: 'avatar_5', name: 'Bengal Tiger', role: 'Courage & Focus', icon: '🐅', bg: 'bg-orange-100 text-orange-800 dark:bg-orange-900/60 dark:text-orange-300' },
      { id: 'avatar_6', name: 'Soaring Falcon', role: 'Prelims Vision', icon: '🦅', bg: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/60 dark:text-cyan-300' },
      { id: 'avatar_7', name: 'Principal Secretary', role: 'Secretariat', icon: '📜', bg: 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-200' },
      { id: 'avatar_8', name: 'Cyber Officer', role: 'Tech & CPT', icon: '💻', bg: 'bg-teal-100 text-teal-800 dark:bg-teal-900/60 dark:text-teal-300' },
      { id: 'avatar_9', name: 'Mains Scribe', role: 'Answer Writing', icon: '🖋️', bg: 'bg-purple-100 text-purple-800 dark:bg-purple-900/60 dark:text-purple-300' },
      { id: 'avatar_10', name: 'The Navigator', role: 'Rank Strategist', icon: '🧭', bg: 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300' }
    ];

    let currentSelectedAvatarId = 'avatar_1';
    let currentCustomAvatarUrl = '';
    let currentPendingEmail = '';
    let currentPendingToken = '';
    let otpResendTimer = null;
    let currentLoginMode = 'otp'; // 'otp' or 'password'

    document.addEventListener('DOMContentLoaded', function() {
      initSubscriberState();
      setupOtpInputHandlers();
      renderAvatarPickerGrid();

      // Close dropdown when clicking outside
      document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('headerUserWrapper');
        const dropdown = document.getElementById('headerUserDropdown');
        if (dropdown && !dropdown.classList.contains('hidden') && wrapper && !wrapper.contains(e.target)) {
          dropdown.classList.add('hidden');
        }
      });
    });

    function switchLoginMode(mode) {
      currentLoginMode = mode;
      const tabOtp = document.getElementById('tabOtpMode');
      const tabPwd = document.getElementById('tabPasswordMode');
      const pwdContainer = document.getElementById('passwordInputContainer');
      const btnOtp = document.getElementById('btnSendOtp');
      const btnPwd = document.getElementById('btnPasswordLogin');
      const helpText = document.getElementById('emailHelpText');

      if (mode === 'password') {
        if (tabOtp) {
          tabOtp.classList.remove('bg-white', 'dark:bg-night-700', 'text-slate-900', 'dark:text-white', 'shadow-sm');
          tabOtp.classList.add('text-slate-500', 'dark:text-slate-400');
        }
        if (tabPwd) {
          tabPwd.classList.add('bg-white', 'dark:bg-night-700', 'text-slate-900', 'dark:text-white', 'shadow-sm');
          tabPwd.classList.remove('text-slate-500', 'dark:text-slate-400');
        }
        if (pwdContainer) pwdContainer.classList.remove('hidden');
        if (btnOtp) btnOtp.classList.add('hidden');
        if (btnPwd) btnPwd.classList.remove('hidden');
        if (helpText) helpText.innerText = 'Sign in instantly with your verified email and password.';
        const pwdInput = document.getElementById('passwordLoginInput');
        if (pwdInput) pwdInput.focus();
      } else {
        if (tabPwd) {
          tabPwd.classList.remove('bg-white', 'dark:bg-night-700', 'text-slate-900', 'dark:text-white', 'shadow-sm');
          tabPwd.classList.add('text-slate-500', 'dark:text-slate-400');
        }
        if (tabOtp) {
          tabOtp.classList.add('bg-white', 'dark:bg-night-700', 'text-slate-900', 'dark:text-white', 'shadow-sm');
          tabOtp.classList.remove('text-slate-500', 'dark:text-slate-400');
        }
        if (pwdContainer) pwdContainer.classList.add('hidden');
        if (btnPwd) btnPwd.classList.add('hidden');
        if (btnOtp) btnOtp.classList.remove('hidden');
        if (helpText) helpText.innerText = 'We will email a 6-digit access code. Zero spam guarantee.';
      }
    }

    function initSubscriberState() {
      try {
        const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
        const userBtnLabel = document.getElementById('headerUserLabel');
        const avatarCircle = document.getElementById('headerAvatarCircle');
        const chevron = document.getElementById('headerUserChevron');

        if (sub && sub.verified) {
          const displayName = sub.name ? sub.name.split(' ')[0] : 'Member';
          if (userBtnLabel) userBtnLabel.innerText = displayName;
          if (chevron) chevron.classList.remove('hidden');

          // Avatar Icon / Image
          const avObj = THC_AVATARS.find(a => a.id === sub.avatar) || THC_AVATARS[0];
          if (avatarCircle) {
            if (sub.customAvatar) {
              avatarCircle.innerHTML = `<img src="${sub.customAvatar}" class="w-full h-full rounded-full object-cover">`;
            } else {
              avatarCircle.innerText = avObj.icon;
            }
          }

          // Header Dropdown info
          const dropName = document.getElementById('dropdownUserName');
          const dropExam = document.getElementById('dropdownUserExam');
          const dropEmail = document.getElementById('dropdownUserEmail');
          const dropIcon = document.getElementById('dropdownAvatarIcon');
          if (dropName) dropName.innerText = sub.name || 'Candidate';
          if (dropExam) dropExam.innerText = sub.exam || 'UPSC Civil Services';
          if (dropEmail) dropEmail.innerText = sub.email || '';
          if (dropIcon) {
            if (sub.customAvatar) {
              dropIcon.innerHTML = `<img src="${sub.customAvatar}" class="w-4 h-4 rounded-full object-cover">`;
            } else {
              dropIcon.innerText = avObj.icon;
            }
          }

          // Vault screen info
          const vaultName = document.getElementById('vaultUserNameText');
          const vaultEmail = document.getElementById('vaultUserEmailText');
          const vaultExam = document.getElementById('vaultUserExamText');
          const vaultAvatar = document.getElementById('vaultAvatarDisplay');
          if (vaultName) vaultName.innerText = sub.name || 'Verified Aspirant';
          if (vaultEmail) vaultEmail.innerText = sub.email || '';
          if (vaultExam) vaultExam.innerText = sub.exam || 'UPSC Civil Services';
          if (vaultAvatar) {
            if (sub.customAvatar) {
              vaultAvatar.innerHTML = `<img src="${sub.customAvatar}" class="w-full h-full rounded-full object-cover">`;
            } else {
              vaultAvatar.innerText = avObj.icon;
            }
          }
        } else {
          if (userBtnLabel) userBtnLabel.innerText = 'Sign In';
          if (avatarCircle) avatarCircle.innerText = '👤';
          if (chevron) chevron.classList.add('hidden');
        }
      } catch (err) {
        console.warn('Sub state init error:', err);
      }
    }

    function handleHeaderUserClick() {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        const dropdown = document.getElementById('headerUserDropdown');
        if (dropdown) dropdown.classList.toggle('hidden');
      } else {
        openAuthModal();
      }
    }

    function openAuthModal() {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.remove('hidden');

      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        document.getElementById('otpStep1Area').classList.add('hidden');
        document.getElementById('otpStep2Area').classList.add('hidden');
        document.getElementById('profileSetupArea').classList.add('hidden');
        document.getElementById('otpVerifiedVaultArea').classList.remove('hidden');
        document.getElementById('authModalTitle').innerText = 'Aspirant Member Vault';
        document.getElementById('otpModalSubtext').innerText = 'Welcome back! You have 100% free access to all PDFs, tools and community.';
      } else {
        document.getElementById('otpStep1Area').classList.remove('hidden');
        document.getElementById('otpStep2Area').classList.add('hidden');
        document.getElementById('profileSetupArea').classList.add('hidden');
        document.getElementById('otpVerifiedVaultArea').classList.add('hidden');
        document.getElementById('authModalTitle').innerText = 'The Hindu Club Aspirant Vault';
        document.getElementById('otpModalSubtext').innerText = 'Instant verification for unrestricted access to all current affairs PDFs & tools.';
        const savedName = localStorage.getItem('thc_subscriber_name');
        const nameInp = document.getElementById('otpNameInput');
        if (nameInp && savedName) nameInp.value = savedName;
        setTimeout(() => {
          if (nameInp && !nameInp.value) {
            nameInp.focus();
          } else {
            const inp = document.getElementById('otpEmailInput');
            if (inp) inp.focus();
          }
        }, 100);
      }
    }

    function openProfileModal(isEditMode) {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.remove('hidden');

      const dropdown = document.getElementById('headerUserDropdown');
      if (dropdown) dropdown.classList.add('hidden');

      document.getElementById('otpStep1Area').classList.add('hidden');
      document.getElementById('otpStep2Area').classList.add('hidden');
      document.getElementById('otpVerifiedVaultArea').classList.add('hidden');
      document.getElementById('profileSetupArea').classList.remove('hidden');

      document.getElementById('authModalTitle').innerText = isEditMode ? 'Edit Aspirant Profile' : 'Complete Your Aspirant Profile';
      document.getElementById('otpModalSubtext').innerText = 'Choose your official civil service badge, enter your name, and set a password.';

      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub) {
        currentPendingEmail = sub.email || currentPendingEmail;
        currentPendingToken = sub.token || currentPendingToken;
        document.getElementById('profileEmailBadge').innerText = currentPendingEmail;
        if (sub.name) document.getElementById('profileNameInput').value = sub.name;
        if (sub.phone) document.getElementById('profilePhoneInput').value = sub.phone;
        if (sub.exam) document.getElementById('profileExamInput').value = sub.exam;
        if (sub.avatar) currentSelectedAvatarId = sub.avatar;
        if (sub.customAvatar) {
          currentCustomAvatarUrl = sub.customAvatar;
          const previewImg = document.getElementById('customPhotoImg');
          const previewArea = document.getElementById('customPhotoPreviewArea');
          if (previewImg && previewArea) {
            previewImg.src = currentCustomAvatarUrl;
            previewArea.classList.remove('hidden');
            previewArea.classList.add('flex');
          }
        }
      } else {
        document.getElementById('profileEmailBadge').innerText = currentPendingEmail;
      }

      renderAvatarPickerGrid();
    }

    function closeAuthModal() {
      const modal = document.getElementById('authModal');
      if (modal) modal.classList.add('hidden');
    }

    function handleBackdropClick(event) {
      if (event.target === document.getElementById('authModal')) {
        closeAuthModal();
      }
    }

    function backToStep1() {
      document.getElementById('otpStep1Area').classList.remove('hidden');
      document.getElementById('otpStep2Area').classList.add('hidden');
      document.getElementById('profileSetupArea').classList.add('hidden');
      document.getElementById('otpVerifiedVaultArea').classList.add('hidden');
    }

    function renderAvatarPickerGrid() {
      const grid = document.getElementById('avatarPickerGrid');
      if (!grid) return;

      grid.innerHTML = THC_AVATARS.map(av => {
        const isSelected = av.id === currentSelectedAvatarId && !currentCustomAvatarUrl;
        return `
          <button 
            type="button" 
            onclick="selectAvatar('${av.id}')"
            class="p-2 rounded-xl flex flex-col items-center justify-center gap-1 border-2 transition ${isSelected ? 'border-officer-green bg-emerald-50 dark:bg-emerald-950/60 shadow-sm scale-105' : 'border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 hover:border-slate-300'}"
            title="${av.name} (${av.role})"
          >
            <span class="text-xl">${av.icon}</span>
            <span class="text-[9px] font-bold text-slate-700 dark:text-slate-300 truncate w-full text-center">${av.name.split(' ')[0]}</span>
          </button>
        `;
      }).join('');
    }

    function selectAvatar(avatarId) {
      currentSelectedAvatarId = avatarId;
      clearCustomPhoto();
      renderAvatarPickerGrid();
    }

    function handleCustomPhotoUpload(e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;

      if (file.size > 2 * 1024 * 1024) {
        showToast('⚠️ Image too large. Please select a photo under 2MB.');
        return;
      }

      const reader = new FileReader();
      reader.onload = function(evt) {
        currentCustomAvatarUrl = evt.target.result;
        const previewImg = document.getElementById('customPhotoImg');
        const previewArea = document.getElementById('customPhotoPreviewArea');
        if (previewImg && previewArea) {
          previewImg.src = currentCustomAvatarUrl;
          previewArea.classList.remove('hidden');
          previewArea.classList.add('flex');
        }
        renderAvatarPickerGrid();
        showToast('✓ Custom photo uploaded and previewed.');
      };
      reader.readAsDataURL(file);
    }

    function clearCustomPhoto() {
      currentCustomAvatarUrl = '';
      const previewArea = document.getElementById('customPhotoPreviewArea');
      if (previewArea) {
        previewArea.classList.add('hidden');
        previewArea.classList.remove('flex');
      }
      const fileInput = document.getElementById('customAvatarFile');
      if (fileInput) fileInput.value = '';
    }

    async function saveUserProfile() {
      const nameInput = document.getElementById('profileNameInput');
      const name = nameInput ? nameInput.value.trim() : '';
      const phone = document.getElementById('profilePhoneInput').value.trim();
      const exam = document.getElementById('profileExamInput').value;
      const password = document.getElementById('profilePasswordInput').value;

      if (!name) {
        showToast('⚠️ Please enter your candidate name.');
        if (nameInput) nameInput.focus();
        return;
      }

      const saveBtn = document.getElementById('btnSaveProfile');
      const origText = saveBtn.innerHTML;
      saveBtn.disabled = true;
      saveBtn.innerHTML = '<span>Saving Profile... ⏳</span>';

      try {
        const resp = await fetch("https:\/\/mediumturquoise-dog-510606.hostingersite.com\/wp-json\/thehinduclub\/v1\/update-profile", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            email: currentPendingEmail,
            token: currentPendingToken,
            name: name,
            phone: phone,
            avatar: currentSelectedAvatarId,
            exam: exam,
            password: password
          })
        });
        const data = await resp.json();

        if (data.success) {
          // Persist in localStorage
          const subData = {
            email: currentPendingEmail,
            token: currentPendingToken,
            name: name,
            phone: phone,
            avatar: currentSelectedAvatarId,
            customAvatar: currentCustomAvatarUrl,
            exam: exam,
            verified: true,
            updatedAt: Date.now()
          };
          localStorage.setItem('thc_subscriber', JSON.stringify(subData));

          // CLOSE MODAL IMMEDIATELY! UNLOCK WEBSITE
          closeAuthModal();

          // Update header
          initSubscriberState();

          showToast(`🎉 Welcome inside The Hindu Club, ${name.split(' ')[0]}! Portal fully unlocked.`);
        } else {
          showToast('⚠️ ' + (data.message || 'Failed to update profile.'));
        }
      } catch (err) {
        console.error('Save profile error:', err);
        // Fallback: save locally even if offline
        const subData = {
          email: currentPendingEmail,
          token: currentPendingToken,
          name: name,
          phone: phone,
          avatar: currentSelectedAvatarId,
          customAvatar: currentCustomAvatarUrl,
          exam: exam,
          verified: true,
          updatedAt: Date.now()
        };
        localStorage.setItem('thc_subscriber', JSON.stringify(subData));
        closeAuthModal();
        initSubscriberState();
        showToast(`🎉 Welcome inside The Hindu Club, ${name.split(' ')[0]}!`);
      } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = origText;
      }
    }

    async function submitPasswordLogin() {
      const emailInput = document.getElementById('otpEmailInput');
      const email = emailInput ? emailInput.value.trim() : '';
      const pwdInput = document.getElementById('passwordLoginInput');
      const password = pwdInput ? pwdInput.value : '';

      if (!email || !email.includes('@')) {
        showToast('⚠️ Please enter your email address.');
        if (emailInput) emailInput.focus();
        return;
      }
      if (!password) {
        showToast('⚠️ Please enter your password.');
        if (pwdInput) pwdInput.focus();
        return;
      }

      const btn = document.getElementById('btnPasswordLogin');
      const origText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span>Signing In... ⏳</span>';

      try {
        const resp = await fetch("https:\/\/mediumturquoise-dog-510606.hostingersite.com\/wp-json\/thehinduclub\/v1\/login-password", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: email, password: password })
        });
        const data = await resp.json();

        if (data.success && data.verified) {
          const subData = {
            email: email,
            token: data.token,
            name: data.profile.name || 'Member',
            phone: data.profile.phone || '',
            avatar: data.profile.avatar || 'avatar_1',
            exam: data.profile.exam || 'UPSC & Competitive Exams',
            verified: true,
            verifiedAt: Date.now()
          };
          localStorage.setItem('thc_subscriber', JSON.stringify(subData));

          // CLOSE MODAL IMMEDIATELY! UNLOCK SITE
          closeAuthModal();
          initSubscriberState();

          showToast(`✓ Welcome back, ${subData.name.split(' ')[0]}! Portal unlocked.`);
        } else {
          showToast('⚠️ ' + (data.message || 'Login failed. Please check your credentials.'));
        }
      } catch (err) {
        console.error('Password login error:', err);
        showToast('⚠️ Network error during sign in.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = origText;
      }
    }

    async function requestOtpCode() {
      const nameInput = document.getElementById('otpNameInput');
      const name = nameInput ? nameInput.value.trim() : '';
      const emailInput = document.getElementById('otpEmailInput');
      const email = emailInput ? emailInput.value.trim() : '';
      const examSelect = document.getElementById('otpExamSelect');
      const exam = examSelect ? examSelect.value : 'UPSC & Competitive Exams';

      if (!name) {
        showToast('⚠️ Please enter your full name.');
        if (nameInput) nameInput.focus();
        return;
      }

      if (!email || !email.includes('@') || !email.includes('.')) {
        showToast('⚠️ Please enter a valid email address.');
        if (emailInput) emailInput.focus();
        return;
      }

      localStorage.setItem('thc_subscriber_name', name);
      localStorage.setItem('thc_subscriber_exam', exam);

      currentPendingEmail = email;
      const sendBtn = document.getElementById('btnSendOtp');
      const origText = sendBtn.innerHTML;
      sendBtn.disabled = true;
      sendBtn.innerHTML = '<span>Sending 6-Digit Code... ⏳</span>';

      try {
        const resp = await fetch("https:\/\/mediumturquoise-dog-510606.hostingersite.com\/wp-json\/thehinduclub\/v1\/send-otp", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: email, name: name, exam: exam })
        });
        const data = await resp.json();

        if (data.success) {
          showToast('✓ 6-Digit verification code sent to ' + email);
          document.getElementById('otpStep1Area').classList.add('hidden');
          document.getElementById('otpStep2Area').classList.remove('hidden');
          document.getElementById('otpTargetEmailLabel').innerText = email;

          // Clear previous digits & focus first box
          for (let i = 1; i <= 6; i++) {
            const box = document.getElementById('digit-' + i);
            if (box) box.value = '';
          }
          const firstBox = document.getElementById('digit-1');
          if (firstBox) firstBox.focus();

          startResendCountdown();
        } else {
          showToast('⚠️ ' + (data.message || 'Failed to send OTP code.'));
        }
      } catch (err) {
        console.error('Send OTP error:', err);
        showToast('⚠️ Network error. Please try again.');
      } finally {
        sendBtn.disabled = false;
        sendBtn.innerHTML = origText;
      }
    }

    function startResendCountdown() {
      const btn = document.getElementById('resendOtpBtn');
      if (!btn) return;
      let seconds = 60;
      btn.disabled = true;
      btn.classList.add('opacity-50', 'cursor-not-allowed');
      if (otpResendTimer) clearInterval(otpResendTimer);

      otpResendTimer = setInterval(() => {
        seconds--;
        btn.innerText = `Resend in ${seconds}s`;
        if (seconds <= 0) {
          clearInterval(otpResendTimer);
          btn.disabled = false;
          btn.innerText = 'Resend Code';
          btn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
      }, 1000);
    }

    async function submitOtpVerification() {
      let code = '';
      for (let i = 1; i <= 6; i++) {
        const box = document.getElementById('digit-' + i);
        if (box) code += box.value.trim();
      }

      if (code.length < 6) {
        showToast('⚠️ Please enter all 6 digits of your OTP.');
        return;
      }

      const verifyBtn = document.getElementById('btnVerifyOtp');
      const origText = verifyBtn.innerHTML;
      verifyBtn.disabled = true;
      verifyBtn.innerHTML = '<span>Verifying Code... ⏳</span>';

      try {
        const resp = await fetch("https:\/\/mediumturquoise-dog-510606.hostingersite.com\/wp-json\/thehinduclub\/v1\/verify-otp", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: currentPendingEmail, otp: code })
        });
        const data = await resp.json();

        if (data.success && data.verified) {
          currentPendingToken = data.token;

          if (data.has_profile && data.profile && data.profile.name) {
            // Already has profile! Save and unlock immediately
            const subData = {
              email: currentPendingEmail,
              token: data.token,
              name: data.profile.name,
              phone: data.profile.phone || '',
              avatar: data.profile.avatar || 'avatar_1',
              exam: data.profile.exam || 'UPSC & Competitive Exams',
              verified: true,
              verifiedAt: Date.now()
            };
            localStorage.setItem('thc_subscriber', JSON.stringify(subData));

            // Close modal immediately and unfreeze screen!
            closeAuthModal();
            initSubscriberState();
            showToast(`✓ Welcome back, ${subData.name.split(' ')[0]}! Full portal unlocked.`);
          } else {
            // New user or incomplete profile: Take them to 10 Avatars Setup!
            openProfileModal(false);
            showToast('✓ Email verified! Please set up your candidate profile.');
          }
        } else {
          showToast('⚠️ ' + (data.message || 'Invalid OTP code. Please check and re-enter.'));
        }
      } catch (err) {
        console.error('Verify OTP error:', err);
        showToast('⚠️ Verification failed. Check network connection.');
      } finally {
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = origText;
      }
    }

    function logOutSubscriber() {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.email && sub.token) {
        // Revoke the session on the server; sign-out continues locally even if offline
        fetch("https:\/\/mediumturquoise-dog-510606.hostingersite.com\/wp-json\/thehinduclub\/v1\/logout", {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: sub.email, token: sub.token })
        }).catch(() => {});
      }
      localStorage.removeItem('thc_subscriber');
      const dropdown = document.getElementById('headerUserDropdown');
      if (dropdown) dropdown.classList.add('hidden');
      initSubscriberState();
      closeAuthModal();
      showToast('Signed out of Member Vault.');
    }

    function setupOtpInputHandlers() {
      for (let i = 1; i <= 6; i++) {
        const box = document.getElementById('digit-' + i);
        if (!box) continue;

        box.addEventListener('input', function(e) {
          const val = this.value;
          if (val.length === 1 && i < 6) {
            const next = document.getElementById('digit-' + (i + 1));
            if (next) next.focus();
          }
          if (i === 6 && val.length === 1) {
            submitOtpVerification();
          }
        });

        box.addEventListener('keydown', function(e) {
          if (e.key === 'Backspace' && this.value === '' && i > 1) {
            const prev = document.getElementById('digit-' + (i - 1));
            if (prev) {
              prev.focus();
              prev.value = '';
            }
          }
        });

        box.addEventListener('paste', function(e) {
          e.preventDefault();
          const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim();
          if (/^\d{6}$/.test(pasteData)) {
            for (let j = 0; j < 6; j++) {
              const b = document.getElementById('digit-' + (j + 1));
              if (b) b.value = pasteData[j];
            }
            const submitBtn = document.getElementById('btnVerifyOtp');
            if (submitBtn) submitBtn.focus();
            submitOtpVerification();
          }
        });
      }
    }

    function showToast(msg) {
      const toast = document.getElementById('appToast');
      const msgEl = document.getElementById('toastMsg');
      if (toast && msgEl) {
        msgEl.innerText = msg;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 4500);
      }
    }
  
// ===== SCRIPT BLOCK 8 (attrs:  type="speculationrules") =====

{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/TheHinduClub_Root_V-1.2.0/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}

// ===== SCRIPT BLOCK 9 (attrs: ) =====

        function thcCopyCode(code, btn) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(function() {
                    const orig = btn.innerHTML;
                    btn.innerHTML = '✓ Copied!';
                    btn.style.background = '#10b981';
                    setTimeout(function() {
                        btn.innerHTML = orig;
                        btn.style.background = '';
                    }, 2000);
                });
            } else {
                alert('Coupon code: ' + code);
            }
        }
        
// ===== SCRIPT BLOCK 10 (attrs:  data-wp-strategy="defer" defer id="hostinger-reach-embed-js" src="https://cdn-reach.hostinger.com/js/embed.js") =====

// ===== SCRIPT BLOCK 12 (attrs:  type="module") =====

/*! This file is auto-generated */
var e="script#wp-emoji-settings",t=document.querySelector(e);if(!(t instanceof HTMLScriptElement))throw new Error("Element missing: "+e);const r=JSON.parse(t.text),s=(window._wpemojiSettings=r,"wpEmojiSettingsSupports"),o=["flag","emoji"];function i(e){try{var t={supportTests:e,timestamp:(new Date).valueOf()};sessionStorage.setItem(s,JSON.stringify(t))}catch(e){}}function c(e,t,n){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);t=new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data);e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(n,0,0);const r=new Uint32Array(e.getImageData(0,0,e.canvas.width,e.canvas.height).data);return t.every((e,t)=>e===r[t])}function p(e,t){e.clearRect(0,0,e.canvas.width,e.canvas.height),e.fillText(t,0,0);var n=e.getImageData(16,16,1,1);for(let e=0;e<n.data.length;e++)if(0!==n.data[e])return!1;return!0}function u(e,t,n,r){switch(t){case"flag":return n(e,"\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f","\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f")?!1:!n(e,"\ud83c\udde8\ud83c\uddf6","\ud83c\udde8\u200b\ud83c\uddf6")&&!n(e,"\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f","\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");case"emoji":return!r(e,"\ud83e\u1fac8")}return!1}function f(e,t,n,r){let a;const s=(a="undefined"!=typeof WorkerGlobalScope&&self instanceof WorkerGlobalScope?new OffscreenCanvas(300,150):document.createElement("canvas")).getContext("2d",{willReadFrequently:!0}),o=(s.textBaseline="top",s.font="600 32px Arial",{});return e.forEach(e=>{o[e]=t(s,e,n,r)}),o}function a(e){var t=document.createElement("script");t.src=e,t.defer=!0,document.head.appendChild(t)}r.supports={everything:!0,everythingExceptFlag:!0},new Promise(t=>{let n=function(){try{var e=JSON.parse(sessionStorage.getItem(s));if("object"==typeof e&&"number"==typeof e.timestamp&&(new Date).valueOf()<e.timestamp+604800&&"object"==typeof e.supportTests)return e.supportTests}catch(e){}return null}();if(!n){if("undefined"!=typeof Worker&&"undefined"!=typeof OffscreenCanvas&&"undefined"!=typeof URL&&URL.createObjectURL&&"undefined"!=typeof Blob)try{var e="postMessage("+f.toString()+"("+[JSON.stringify(o),u.toString(),c.toString(),p.toString()].join(",")+"));",r=new Blob([e],{type:"text/javascript"});const a=new Worker(URL.createObjectURL(r),{name:"wpTestEmojiSupports"});return void(a.onmessage=e=>{i(n=e.data),a.terminate(),t(n)})}catch(e){}i(n=f(o,u,c,p))}t(n)}).then(e=>{for(const n in e)r.supports[n]=e[n],r.supports.everything=r.supports.everything&&r.supports[n],"flag"!==n&&(r.supports.everythingExceptFlag=r.supports.everythingExceptFlag&&r.supports[n]);var t;r.supports.everythingExceptFlag=r.supports.everythingExceptFlag&&!r.supports.flag,r.supports.everything||((t=r.source||{}).concatemoji?a(t.concatemoji):t.wpemoji&&t.twemoji&&(a(t.twemoji),a(t.wpemoji)))});
//# sourceURL=https://mediumturquoise-dog-510606.hostingersite.com/wp-includes/js/wp-emoji-loader.min.js
