<?php
/**
 * Template Name: Aspirant Community & Study Request Board
 *
 * Dedicated forum for civil service & competitive exam aspirants.
 * Post notes requests, debate daily Hindu editorial nuances, and discuss exam strategy.
 * Includes client and server-side profanity censorship, upvoting, and official replies.
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">

  <!-- HERO SECTION -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>💬 Sovereign Aspirant Forum • Moderated Community • 100% Free</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      TheHindu Community — Aspirant Discussion & Request Board
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      Request custom study PDFs, discuss daily <em>The Hindu</em> editorial frameworks, share typing test benchmarks, and collaborate with verified civil service aspirants across India. Zero spam, strictly moderated.
    </p>

    <!-- ACTION STRIP -->
    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
      <button 
        onclick="openNewPostModal()" 
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-officer-green hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition"
      >
        <span>✏️ Submit Study Request / Topic</span>
      </button>
      <a 
        href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" 
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border font-bold text-xs transition"
      >
        <span>⌨️ 22 Typing Simulator</span>
      </a>
      <a 
        href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" 
        download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border font-bold text-xs transition"
      >
        <span>📥 Monthly Digest PDF</span>
      </a>
    </div>
  </section>

  <!-- CATEGORY FILTER PILLS -->
  <div class="flex items-center justify-between flex-wrap gap-3 border-b border-slate-200 dark:border-night-border pb-4">
    <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap custom-scroll py-1 text-xs font-bold" id="communityFilterGroup">
      <button onclick="filterCommunity('all', this)" class="px-3.5 py-1.5 rounded-lg bg-ashoka-800 text-white shadow-sm transition active-filter-btn">
        🔥 All Discussions (<span id="totalPostsCount">4</span>)
      </button>
      <button onclick="filterCommunity('pdf_request', this)" class="px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 transition">
        📚 Study Material & PDF Requests
      </button>
      <button onclick="filterCommunity('editorial_debate', this)" class="px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 transition">
        ⚖️ GS Editorial Debates
      </button>
      <button onclick="filterCommunity('typing_help', this)" class="px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 transition">
        ⌨️ Typing & Exam Strategy
      </button>
    </div>

    <div class="text-[11px] text-slate-500 font-mono flex items-center gap-1.5">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      <span>Live Civil Service Feed</span>
    </div>
  </div>

  <!-- COMMUNITY POSTS FEED CONTAINER -->
  <section class="space-y-4" id="communityFeedContainer">
    <!-- Populated dynamically via JS or server fallback -->
    <div class="text-center py-12 text-slate-400">
      <span class="animate-spin inline-block mr-2">⏳</span> Loading community discussions...
    </div>
  </section>

  <!-- POST CREATION MODAL -->
  <div id="newPostModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-lg w-full p-6 shadow-2xl relative space-y-4 animate-in fade-in zoom-in-95 duration-150">
      
      <!-- Close Button -->
      <button onclick="closeNewPostModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 dark:hover:text-white transition p-1">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>

      <div class="space-y-1">
        <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-officer-green dark:text-emerald-400">The Hindu Club Forum</span>
        <h3 class="text-lg font-bold text-ashoka-900 dark:text-white font-cinzel">Submit New Study Request or Topic</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          State your requirements clearly. Strict decorum enforced — inappropriate language is automatically blocked.
        </p>
      </div>

      <!-- Moderation / Profanity Alert Banner (Hidden by default) -->
      <div id="profanityAlert" class="hidden p-3 bg-rose-50 dark:bg-rose-950/50 border border-rose-300 dark:border-rose-800 rounded-xl text-xs text-rose-700 dark:text-rose-300 flex items-start gap-2">
        <span class="text-base">⚠️</span>
        <div>
          <strong class="font-bold">Decorum Policy Warning:</strong>
          <p class="text-[11px] mt-0.5">Civil service aspirants are held to high standards of professionalism. Offensive or inappropriate language is not permitted.</p>
        </div>
      </div>

      <form id="communityPostForm" onsubmit="handlePostSubmit(event)" class="space-y-3.5 text-xs">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Topic Category</label>
          <select id="postCategorySelect" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none focus:ring-2 focus:ring-ashoka-800">
            <option value="pdf_request">📚 Study Material & PDF Request</option>
            <option value="editorial_debate">⚖️ Daily Hindu Editorial Discussion / Doubt</option>
            <option value="typing_help">⌨️ Typing & CPT Examination Strategy</option>
            <option value="exam_general">🎯 Exam Preparation & Cutoff Insights</option>
          </select>
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Examination</label>
          <input 
            type="text" 
            id="postExamInput" 
            placeholder="e.g. UPSC CSE 2026, SSC CGL DEST, IBPS PO" 
            value="UPSC Civil Services 2026"
            class="w-full px-3.5 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none focus:ring-2 focus:ring-ashoka-800"
            required
          >
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Topic Title / Request Summary</label>
          <input 
            type="text" 
            id="postTitleInput" 
            placeholder="e.g. Request: 2026 Union Budget & Economic Survey Gist PDF" 
            class="w-full px-3.5 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none focus:ring-2 focus:ring-ashoka-800"
            required
          >
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Detailed Explanation / Context</label>
          <textarea 
            id="postContentInput" 
            rows="4" 
            placeholder="Explain why this note or discussion is critical for your preparation, specific chapters, or editorial arguments..."
            class="w-full px-3.5 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none focus:ring-2 focus:ring-ashoka-800"
            required
          ></textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
          <button 
            type="button" 
            onclick="closeNewPostModal()" 
            class="px-4 py-2 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 rounded-xl font-bold transition"
          >
            Cancel
          </button>
          <button 
            type="submit" 
            id="submitPostBtn"
            class="px-5 py-2 bg-officer-green hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md transition flex items-center gap-1.5"
          >
            <span>Publish to Community 🚀</span>
          </button>
        </div>
      </form>

    </div>
  </div>

</main>

<script>
  const THC_AVATAR_ICONS = {
    'avatar_1': { icon: '🏛️', name: 'District Magistrate', bg: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300' },
    'avatar_2': { icon: '👮', name: 'Superintendent of Police', bg: 'bg-sky-100 text-sky-800 dark:bg-sky-900/60 dark:text-sky-300' },
    'avatar_3': { icon: '⚖️', name: 'Judicial Magistrate', bg: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/60 dark:text-indigo-300' },
    'avatar_4': { icon: '🦁', name: 'Ashok Stambh', bg: 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300' },
    'avatar_5': { icon: '🐅', name: 'Bengal Tiger', bg: 'bg-orange-100 text-orange-800 dark:bg-orange-900/60 dark:text-orange-300' },
    'avatar_6': { icon: '🦅', name: 'Soaring Falcon', bg: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/60 dark:text-cyan-300' },
    'avatar_7': { icon: '📜', name: 'Principal Secretary', bg: 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-200' },
    'avatar_8': { icon: '💻', name: 'Cyber Officer', bg: 'bg-teal-100 text-teal-800 dark:bg-teal-900/60 dark:text-teal-300' },
    'avatar_9': { icon: '🖋️', name: 'Mains Scribe', bg: 'bg-purple-100 text-purple-800 dark:bg-purple-900/60 dark:text-purple-300' },
    'avatar_10': { icon: '🧭', name: 'The Navigator', bg: 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300' }
  };

  let allCommunityPosts = [];
  let currentActiveCategory = 'all';

  document.addEventListener('DOMContentLoaded', () => {
    fetchCommunityPosts();
  });

  async function fetchCommunityPosts() {
    try {
      const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/community/posts')); ?>');
      const data = await resp.json();
      if (data.success && Array.isArray(data.posts)) {
        allCommunityPosts = data.posts;
        renderCommunityFeed();
      }
    } catch (err) {
      console.warn('Community fetch error:', err);
    }
  }

  function renderCommunityFeed() {
    const container = document.getElementById('communityFeedContainer');
    if (!container) return;

    let filtered = allCommunityPosts;
    if (currentActiveCategory !== 'all') {
      filtered = allCommunityPosts.filter(p => p.category === currentActiveCategory);
    }

    const countEl = document.getElementById('totalPostsCount');
    if (countEl) countEl.innerText = allCommunityPosts.length;

    if (filtered.length === 0) {
      container.innerHTML = `
        <div class="text-center py-12 bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 space-y-3">
          <span class="text-3xl">📭</span>
          <h3 class="text-base font-bold text-slate-800 dark:text-white">No requests in this category yet.</h3>
          <p class="text-xs text-slate-500">Be the first aspirant to post a request or topic!</p>
          <button onclick="openNewPostModal()" class="px-4 py-2 bg-officer-green text-white rounded-xl font-bold text-xs">
            + Submit First Request
          </button>
        </div>
      `;
      return;
    }

    container.innerHTML = filtered.map(post => {
      const av = THC_AVATAR_ICONS[post.author_avatar] || THC_AVATAR_ICONS['avatar_1'];
      const upvotes = post.upvotes || 0;
      const isUpvoted = localStorage.getItem('thc_upvoted_' + post.id) === 'true';

      let catBadge = '';
      if (post.category === 'pdf_request') {
        catBadge = '<span class="text-[10px] font-mono font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800/60 px-2 py-0.5 rounded">📚 PDF REQUEST</span>';
      } else if (post.category === 'editorial_debate') {
        catBadge = '<span class="text-[10px] font-mono font-bold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800/60 px-2 py-0.5 rounded">⚖️ EDITORIAL DEBATE</span>';
      } else {
        catBadge = '<span class="text-[10px] font-mono font-bold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800/60 px-2 py-0.5 rounded">⌨️ EXAM STRATEGY</span>';
      }

      let officialReplyHtml = '';
      if (post.official_reply) {
        officialReplyHtml = `
          <div class="mt-3.5 p-3.5 bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50 rounded-xl space-y-1">
            <div class="flex items-center gap-1.5 text-officer-green dark:text-emerald-400 font-bold text-xs">
              <span>🎖️</span>
              <span class="font-cinzel">The Hindu Club Editorial Desk Reply</span>
              <span class="text-[10px] font-mono bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 px-1.5 py-0.2 rounded font-bold ml-auto">Official</span>
            </div>
            <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-sans">${escapeHtml(post.official_reply)}</p>
          </div>
        `;
      }

      return `
        <article class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-5 sm:p-6 shadow-sm hover:border-slate-300 dark:hover:border-slate-700 transition space-y-3">
          
          <!-- Top Row: Author Info + Category -->
          <div class="flex items-start justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full ${av.bg} flex items-center justify-center text-lg shadow-sm font-bold shrink-0">
                ${av.icon}
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white">${escapeHtml(post.author_name || 'Aspirant')}</span>
                  <span class="text-[10px] font-mono text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-1.5 py-0.5 rounded border border-emerald-200 dark:border-emerald-800">Verified</span>
                </div>
                <div class="text-[11px] text-slate-500 font-mono flex items-center gap-2">
                  <span>${escapeHtml(post.target_exam || 'UPSC CSE')}</span>
                  <span>•</span>
                  <span>${formatDate(post.created_at)}</span>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-2">
              ${catBadge}
            </div>
          </div>

          <!-- Main Content -->
          <div class="space-y-1.5">
            <h3 class="text-base sm:text-lg font-bold text-ashoka-900 dark:text-white leading-snug">
              ${escapeHtml(post.title)}
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
              ${escapeHtml(post.content)}
            </p>
          </div>

          <!-- Official Reply if any -->
          ${officialReplyHtml}

          <!-- Footer Action Bar: Upvote & Interaction -->
          <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between text-xs">
            <button 
              onclick="handleUpvote('${post.id}', this)"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border ${isUpvoted ? 'bg-officer-green text-white border-officer-green' : 'bg-slate-50 dark:bg-night-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700'} font-bold transition"
            >
              <span>▲</span>
              <span>Upvote</span>
              <span class="font-mono ml-0.5">(${upvotes})</span>
            </button>

            <span class="text-[11px] text-slate-400 font-mono">
              TheHindu.Club Community
            </span>
          </div>

        </article>
      `;
    }).join('');
  }

  function filterCommunity(category, btn) {
    currentActiveCategory = category;
    document.querySelectorAll('#communityFilterGroup button').forEach(b => {
      b.classList.remove('bg-ashoka-800', 'text-white', 'shadow-sm', 'active-filter-btn');
      b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
    });
    btn.classList.add('bg-ashoka-800', 'text-white', 'shadow-sm', 'active-filter-btn');
    btn.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
    renderCommunityFeed();
  }

  function openNewPostModal() {
    const token = localStorage.getItem('thc_subscriber_token') || '';
    const email = localStorage.getItem('thc_subscriber_email') || '';
    if (!token || !email) {
      if (typeof handleHeaderUserClick === 'function') {
        handleHeaderUserClick();
      } else if (typeof openAuthModal === 'function') {
        openAuthModal();
      }
      if (typeof showToast === 'function') {
        showToast('Please sign in to submit a study request.');
      }
      return;
    }

    const modal = document.getElementById('newPostModal');
    if (modal) modal.classList.remove('hidden');

    const alertBanner = document.getElementById('profanityAlert');
    if (alertBanner) alertBanner.classList.add('hidden');
  }

  function closeNewPostModal() {
    const modal = document.getElementById('newPostModal');
    if (modal) modal.classList.add('hidden');
  }

  async function handlePostSubmit(e) {
    e.preventDefault();

    const token = localStorage.getItem('thc_subscriber_token') || '';
    const email = localStorage.getItem('thc_subscriber_email') || '';
    if (!token || !email) {
      if (typeof handleHeaderUserClick === 'function') {
        handleHeaderUserClick();
      }
      alert('Please sign in to submit a study request.');
      return;
    }

    const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
    const authorName = (sub && sub.name) ? sub.name : 'Candidate';
    const authorAvatar = (sub && sub.avatar) ? sub.avatar : 'avatar_1';

    const category = document.getElementById('postCategorySelect').value;
    const exam = document.getElementById('postExamInput').value.trim();
    const title = document.getElementById('postTitleInput').value.trim();
    const content = document.getElementById('postContentInput').value.trim();

    // Client-side quick profanity check
    const badWords = ['abuse', 'fuck', 'shit', 'idiot', 'moron', 'crap', 'bastard', 'bitch', 'scam', 'chutiya', 'madarchod', 'bhenchod', 'gandu', 'randi'];
    const combined = (title + ' ' + content).toLowerCase();
    const hasBadWord = badWords.some(w => combined.includes(w));

    if (hasBadWord) {
      const alertBanner = document.getElementById('profanityAlert');
      if (alertBanner) {
        alertBanner.classList.remove('hidden');
      }
      return;
    }

    const submitBtn = document.getElementById('submitPostBtn');
    const origText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Submitting... ⏳</span>';

    try {
      const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/community/submit-post')); ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-THC-Token': token,
          'X-THC-Email': email
        },
        body: JSON.stringify({
          title: title,
          content: content,
          category: category,
          exam: exam,
          author_name: authorName,
          author_avatar: authorAvatar
        })
      });
      const data = await resp.json();

      if (resp.status === 401) {
        alert('Your session has expired or is invalid. Please sign in again.');
        if (typeof handleHeaderUserClick === 'function') handleHeaderUserClick();
        return;
      }

      if (data.success) {
        closeNewPostModal();
        document.getElementById('communityPostForm').reset();
        const msg = data.message || 'Thanks, your post is waiting for review.';
        if (typeof showToast === 'function') {
          showToast('✓ ' + msg);
        } else {
          alert(msg);
        }
      } else {
        alert(data.message || 'Failed to submit post.');
      }
    } catch (err) {
      console.error('Post submit error:', err);
      alert('Network error while publishing. Please try again.');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = origText;
    }
  }

  async function handleUpvote(postId, btn) {
    const token = localStorage.getItem('thc_subscriber_token') || '';
    const email = localStorage.getItem('thc_subscriber_email') || '';
    if (!token || !email) {
      if (typeof showToast === 'function') {
        showToast('Please sign in to upvote topics.');
      } else {
        alert('Please sign in to upvote topics.');
      }
      if (typeof handleHeaderUserClick === 'function') {
        handleHeaderUserClick();
      }
      return;
    }

    if (localStorage.getItem('thc_upvoted_' + postId) === 'true') {
      if (typeof showToast === 'function') {
        showToast('You have already upvoted this topic.');
      }
      return;
    }

    try {
      const resp = await fetch('<?php echo esc_url(rest_url('thehinduclub/v1/community/upvote')); ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-THC-Token': token,
          'X-THC-Email': email
        },
        body: JSON.stringify({ post_id: postId })
      });
      const data = await resp.json();

      if (resp.status === 401) {
        if (typeof showToast === 'function') {
          showToast('Please sign in to upvote topics.');
        }
        if (typeof handleHeaderUserClick === 'function') handleHeaderUserClick();
        return;
      }

      if (resp.status === 409) {
        localStorage.setItem('thc_upvoted_' + postId, 'true');
        if (typeof showToast === 'function') {
          showToast(data.message || 'You have already upvoted this topic.');
        }
        return;
      }

      if (data.success) {
        localStorage.setItem('thc_upvoted_' + postId, 'true');
        const post = allCommunityPosts.find(p => String(p.id) === String(postId));
        if (post) post.upvotes = data.upvotes;
        renderCommunityFeed();
        if (typeof showToast === 'function') {
          showToast('✓ Upvoted! Topic prioritized for editorial review.');
        }
      }
    } catch (err) {
      console.error('Upvote error:', err);
    }
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function formatDate(dStr) {
    if (!dStr) return 'Recently';
    try {
      const d = new Date(dStr.replace(' ', 'T'));
      return d.toLocaleDateString('en-IN', { month: 'short', day: 'numeric' });
    } catch (e) {
      return dStr;
    }
  }
</script>

<?php get_footer(); ?>
