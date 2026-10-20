
    const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function applyTheme(themeName) {
      if (themeName === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
      } else {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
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
          moonIcon.classList.add('hidden');
        } else {
          sunIcon.classList.add('hidden');
          moonIcon.classList.remove('hidden');
        }
      }
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      const newTheme = isDark ? 'light' : 'dark';
      applyTheme(newTheme);
      localStorage.setItem('thc_theme', newTheme);
      showToast(newTheme === 'dark' ? '🌙 Dark Mode Activated' : '☀️ Light Mode Activated');
    }

    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('thc_theme');
      if (savedTheme === 'dark' || savedTheme === 'light') {
        applyTheme(savedTheme);
      } else {
        // Automatically match visitor's phone or computer system setting
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(prefersDark ? 'dark' : 'light');
      }
    });

    // Automatically adapt if user switches their phone's dark/light setting while browsing (if not manually overridden)
    if (window.matchMedia) {
      window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
        if (!localStorage.getItem('thc_theme')) {
          applyTheme(e.matches ? 'dark' : 'light');
        }
      });
    }

    function switchExamMode(mode) {
      document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-night-700');
        b.classList.add('text-slate-600', 'dark:text-slate-300');
      });
      const activeBtn = document.getElementById('tab-' + mode);
      if (activeBtn) {
        activeBtn.classList.add('active', 'bg-ashoka-800', 'text-white');
        activeBtn.classList.remove('text-slate-600', 'dark:text-slate-300');
      }

      const rows = document.querySelectorAll('.job-row');
      rows.forEach(r => {
        if (mode === 'all') {
          r.classList.remove('hidden');
        } else {
          if (r.classList.contains(mode)) {
            r.classList.remove('hidden');
          } else {
            r.classList.add('hidden');
          }
        }
      });

      const notice = document.getElementById('streamFilterNotice');
      const noticeText = document.getElementById('streamFilterNoticeText');
      if (notice && noticeText) {
        if (mode === 'all') {
          notice.classList.add('hidden');
        } else {
          const names = {
            upsc: '🏛️ Filter Active: UPSC CSE & State Administrative Services syllabus curated.',
            ssc: '⚡ Filter Active: SSC CGL, CHSL & Railway Vacancies prioritize.',
            banking: '🏦 Filter Active: SBI PO, IBPS & RBI Grade B streams highlighted.'
          };
          noticeText.innerText = names[mode] || 'Stream filter active.';
          notice.classList.remove('hidden');
        }
      }
    }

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

    let isAudioPlaying = false;
    function togglePlayPause() {
      isAudioPlaying = !isAudioPlaying;
      const btn = document.getElementById('playPauseBtn');
      if (btn) {
        btn.innerText = isAudioPlaying ? '❚❚' : '▶';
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

    function openSearchModal() {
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
        setTimeout(() => {
          const inp = document.getElementById('otpEmailInput');
          if (inp) inp.focus();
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
        const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/update-profile')); ?>', {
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
        const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/login-password')); ?>', {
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
      const emailInput = document.getElementById('otpEmailInput');
      const email = emailInput ? emailInput.value.trim() : '';
      const examSelect = document.getElementById('otpExamSelect');
      const exam = examSelect ? examSelect.value : 'UPSC & Competitive Exams';

      if (!email || !email.includes('@') || !email.includes('.')) {
        showToast('⚠️ Please enter a valid email address.');
        if (emailInput) emailInput.focus();
        return;
      }

      currentPendingEmail = email;
      const sendBtn = document.getElementById('btnSendOtp');
      const origText = sendBtn.innerHTML;
      sendBtn.disabled = true;
      sendBtn.innerHTML = '<span>Sending 6-Digit Code... ⏳</span>';

      try {
        const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/send-otp')); ?>', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: email, exam: exam })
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
        const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/verify-otp')); ?>', {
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
        fetch('<?php echo esc_url(rest_url('thehinduclub/v1/logout')); ?>', {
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
  