<?php include 'header.php'; ?>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero">
    <div class="hero-glow-tl"></div>
    <div class="hero-glow-br"></div>

    <div class="hero-inner">
        <!-- LEFT: Text -->
        <div>
            <div class="hero-label">Live Now — 300+ Games Online</div>
            <h1 class="hero-title">
                One Click.<br>
                <span class="green-text">Infinite Games.</span><br>
                <span style="color:var(--muted);font-size:0.65em;font-weight:600">Zero Sign-Up Required.</span>
            </h1>
            <p class="hero-desc">
                ClickQuestHub brings 300+ hand-picked free browser games straight to you. No installs, no accounts — just click and start playing in seconds.
            </p>
            <div class="hero-ctas">
                <button class="btn-primary" onclick="document.getElementById('games').scrollIntoView({behavior:'smooth'})">
                    ▶ Play Now — It's Free
                </button>
                <button class="btn-secondary" onclick="document.getElementById('features').scrollIntoView({behavior:'smooth'})">
                    Why ClickQuestHub?
                </button>
            </div>
            <div class="hero-trust">
                <div class="trust-item"><span class="trust-icon">✓</span> No Download</div>
                <div class="trust-item"><span class="trust-icon">✓</span> No Sign-Up</div>
                <div class="trust-item"><span class="trust-icon">✓</span> 100% Free</div>
                <div class="trust-item"><span class="trust-icon">✓</span> All Devices</div>
            </div>
        </div>

        <!-- RIGHT: Stats mosaic -->
        <div class="hero-stats-mosaic">
            <div class="mosaic-card">
                <div class="mosaic-inline">
                    <div>
                        <div class="mc-icon">🎮</div>
                        <div class="mc-num">300+</div>
                        <div class="mc-label">Free Games</div>
                    </div>
                    <div style="width:1px;height:60px;background:var(--border)"></div>
                    <div>
                        <div class="mc-icon">⚡</div>
                        <div class="mc-num wide">&lt; 2s</div>
                        <div class="mc-label">Load Time</div>
                    </div>
                    <div style="width:1px;height:60px;background:var(--border)"></div>
                    <div>
                        <div class="mc-icon">🏆</div>
                        <div class="mc-num wide">4.8★</div>
                        <div class="mc-label">Avg Rating</div>
                    </div>
                </div>
            </div>
            <div class="mosaic-card">
                <div class="mc-icon">🔥</div>
                <div class="mc-num">50K+</div>
                <div class="mc-label">Monthly Players</div>
                <div class="mc-desc">Active gamers every month across all genres.</div>
            </div>
            <div class="mosaic-card">
                <div class="mc-icon">🗂️</div>
                <div class="mc-num">14</div>
                <div class="mc-label">Categories</div>
                <div class="mc-desc">Action, Puzzle, Sports, Strategy & more.</div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ MARQUEE ═══════════ -->
<div class="marquee-strip">
    <div class="marquee-label">Now Playing</div>
    <div style="overflow:hidden;flex:1">
        <div class="marquee-track">
            <?php
            $cats = ['Action','Strategy','Puzzle','Adventure','Sports','Racing','Arcade','Battle','Simulation','Casual','Shooter','Platformer','Runner','Educational'];
            $html = '';
            foreach ($cats as $c) $html .= '<span class="marquee-item">'.$c.'</span>';
            echo str_repeat($html, 3);
            ?>
        </div>
    </div>
</div>

<!-- ═══════════ STAT BAR ═══════════ -->
<div class="stat-bar">
    <div class="stat-bar-inner">
        <div class="sb-cell"><div class="sb-num">300+</div><div class="sb-label">Games Available</div></div>
        <div class="sb-cell"><div class="sb-num">50K+</div><div class="sb-label">Monthly Players</div></div>
        <div class="sb-cell"><div class="sb-num">14</div><div class="sb-label">Categories</div></div>
        <div class="sb-cell"><div class="sb-num">4.8★</div><div class="sb-label">Avg Rating</div></div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     GAMES SECTION — REDESIGNED
     Layout: section header with inline search + sidebar + grid
═══════════════════════════════════════════════════════ -->
<section id="games" class="games-section">
<style>
/* ── Games Section Shell ──────────────────────────────── */
.games-section {
    padding: 88px 0 100px;
    background: var(--bg);
}

/* ── Section Header Row ───────────────────────────────── */
.games-header {
    display: flex; align-items: flex-end;
    justify-content: space-between; gap: 24px;
    margin-bottom: 48px; flex-wrap: wrap;
}
.games-header-left .tag-chip { margin-bottom: 10px; }
.games-header-left h2 {
    font-family: 'Exo 2', sans-serif;
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    font-weight: 900; color: var(--text);
    letter-spacing: -0.02em; line-height: 1.08;
    margin: 0;
}
.games-header-left h2 span { color: var(--green); }
.games-header-right { flex-shrink: 0; }

/* Section-level search box */
.games-search-box {
    display: flex; align-items: center;
    background: var(--bg2); border: 1px solid var(--border2);
    border-radius: 12px; overflow: hidden;
    width: 300px;
    transition: box-shadow 0.2s, border-color 0.2s;
}
.games-search-box:focus-within {
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(74,222,128,0.1);
}
.gs-icon {
    padding: 0 14px; color: var(--muted); font-size: 0.9rem; flex-shrink: 0;
}
#section-search {
    flex: 1; background: transparent; border: none; outline: none;
    color: var(--text); font-size: 0.88rem;
    font-family: 'Outfit', sans-serif;
    padding: 13px 0;
}
#section-search::placeholder { color: var(--muted); }
.gs-clear {
    background: none; border: none; cursor: pointer;
    color: var(--muted); padding: 0 14px; font-size: 0.8rem;
    transition: color 0.18s; display: none; flex-shrink: 0;
}
.gs-clear:hover { color: var(--green); }
.gs-clear.visible { display: block; }

/* ── Layout: Sidebar + Grid ───────────────────────────── */
.games-layout {
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 28px;
    align-items: start;
}

/* ── Category Sidebar ─────────────────────────────────── */
.games-sidebar {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    position: sticky;
    top: 82px;
}
.sidebar-title {
    padding: 16px 18px 12px;
    font-family: 'Exo 2', sans-serif;
    font-size: 0.7rem; font-weight: 800;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
}
.sidebar-list { padding: 8px 0; }
.sidebar-btn {
    width: 100%; background: none; border: none;
    display: flex; align-items: center; gap: 10px;
    padding: 10px 18px; cursor: pointer;
    font-family: 'Exo 2', sans-serif; font-size: 0.84rem;
    font-weight: 600; color: var(--muted);
    letter-spacing: 0.01em;
    text-align: left;
    border-left: 3px solid transparent;
    transition: color 0.15s, background 0.15s, border-color 0.15s;
}
.sidebar-btn:hover { color: var(--text); background: rgba(255,255,255,0.03); }
.sidebar-btn.active {
    color: var(--green); background: rgba(74,222,128,0.07);
    border-left-color: var(--green);
}
.sidebar-btn .sb-emoji { font-size: 1rem; flex-shrink: 0; width: 22px; text-align: center; }
.sidebar-btn .sb-name  { flex: 1; }
.sidebar-count {
    font-size: 0.68rem; font-weight: 700;
    font-family: 'Space Mono', monospace;
    color: var(--muted);
    background: var(--bg3); border-radius: 5px;
    padding: 2px 7px; flex-shrink: 0;
    transition: background 0.15s, color 0.15s;
}
.sidebar-btn.active .sidebar-count { background: rgba(74,222,128,0.15); color: var(--green2); }

/* ── Right Panel ──────────────────────────────────────── */
.games-right { min-width: 0; }

/* Active filter badge */
.games-active-bar {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 20px; flex-wrap: wrap;
}
.active-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(74,222,128,0.08); border: 1px solid rgba(74,222,128,0.25);
    border-radius: 20px; padding: 5px 14px;
    font-family: 'Exo 2', sans-serif; font-size: 0.75rem; font-weight: 700;
    color: var(--green2); letter-spacing: 0.05em;
}
.games-count-text {
    font-size: 0.8rem; color: var(--muted);
    font-family: 'Space Mono', monospace;
}

/* ── Game Cards v2 ────────────────────────────────────── */
#games-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
    gap: 16px;
}

.game-card-v2 {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    display: flex; flex-direction: column;
    transition: transform 0.22s, box-shadow 0.22s, border-color 0.22s;
}
.game-card-v2:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 36px rgba(74,222,128,0.13);
    border-color: rgba(74,222,128,0.4);
}

/* Thumb */
.gv2-thumb { position: relative; overflow: hidden; flex-shrink: 0; }
.gv2-img {
    width: 100%; height: 160px;
    object-fit: cover; display: block;
    transition: transform 0.35s, filter 0.3s;
}
.game-card-v2:hover .gv2-img { transform: scale(1.08); filter: brightness(0.45); }

/* Overlay play ring */
.gv2-overlay {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity 0.22s;
}
.game-card-v2:hover .gv2-overlay { opacity: 1; }
.gv2-play-ring {
    width: 52px; height: 52px; border-radius: 50%;
    background: var(--green);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #050507;
    box-shadow: 0 0 0 8px rgba(74,222,128,0.2);
    transform: scale(0.85); transition: transform 0.2s;
}
.game-card-v2:hover .gv2-play-ring { transform: scale(1); }

/* Badges */
.gv2-badges {
    position: absolute; top: 10px; left: 10px;
    display: flex; gap: 5px; z-index: 2;
}
.gv2-badge-new { background: var(--green); color: #050507; font-size: 0.6rem; font-weight: 800; padding: 3px 8px; border-radius: 5px; letter-spacing: 0.07em; text-transform: uppercase; font-family: 'Exo 2', sans-serif; }
.gv2-badge-hot { background: var(--indigo2); color: #fff; font-size: 0.6rem; font-weight: 800; padding: 3px 8px; border-radius: 5px; letter-spacing: 0.07em; text-transform: uppercase; font-family: 'Exo 2', sans-serif; }

/* Rating pill */
.gv2-rating-pill {
    position: absolute; top: 10px; right: 10px;
    background: rgba(0,0,0,0.7); border: 1px solid rgba(74,222,128,0.3);
    border-radius: 20px; padding: 3px 9px;
    font-family: 'Space Mono', monospace; font-size: 0.66rem; font-weight: 700;
    color: var(--green); backdrop-filter: blur(4px);
    z-index: 2;
}

/* Info */
.gv2-info { padding: 13px 14px 14px; flex: 1; display: flex; flex-direction: column; gap: 8px; }
.gv2-cat {
    display: inline-block;
    background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.25);
    border-radius: 5px; padding: 2px 9px;
    font-family: 'Exo 2', sans-serif; font-size: 0.66rem; font-weight: 700;
    color: var(--indigo3); letter-spacing: 0.07em; text-transform: uppercase;
    align-self: flex-start;
}
.gv2-title {
    font-family: 'Exo 2', sans-serif; font-size: 0.9rem; font-weight: 800;
    color: var(--text); line-height: 1.3;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.gv2-plays { font-size: 0.74rem; color: var(--muted); margin-top: auto; }
.gv2-btn {
    background: transparent; border: 1px solid var(--border2);
    border-radius: 7px; padding: 7px 0; width: 100%;
    color: var(--text); font-family: 'Exo 2', sans-serif;
    font-weight: 700; font-size: 0.78rem; cursor: pointer;
    transition: background 0.18s, border-color 0.18s, color 0.18s;
    letter-spacing: 0.04em;
}
.gv2-btn:hover { background: var(--green); border-color: transparent; color: #050507; }

/* Load more */
.games-load-wrap {
    text-align: center; margin-top: 44px;
    padding-top: 36px;
    border-top: 1px solid var(--border);
}
.btn-load-more {
    display: inline-flex; align-items: center; gap: 9px;
    background: transparent; border: 1px solid var(--indigo2);
    border-radius: 10px; padding: 13px 36px;
    color: var(--indigo3); font-family: 'Exo 2', sans-serif;
    font-weight: 700; font-size: 0.88rem; cursor: pointer;
    transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
    letter-spacing: 0.04em;
}
.btn-load-more:hover {
    background: rgba(99,102,241,0.1); transform: translateY(-2px);
    box-shadow: 0 0 20px rgba(99,102,241,0.2);
}

/* ── Responsive ───────────────────────────────────────── */
@media (max-width: 960px) {
    .games-layout { grid-template-columns: 190px 1fr; gap: 20px; }
}
@media (max-width: 760px) {
    .games-layout { grid-template-columns: 1fr; }
    .games-sidebar { position: static; }
    .sidebar-list { display: flex; flex-wrap: wrap; gap: 6px; padding: 12px; }
    .sidebar-btn {
        width: auto; border-left: none; border-radius: 8px;
        border: 1px solid var(--border2); padding: 7px 14px;
        font-size: 0.78rem;
    }
    .sidebar-btn.active { border-color: var(--green); }
    .games-search-box { width: 100%; }
    .games-header { flex-direction: column; align-items: flex-start; }
    .games-header-right { width: 100%; }
}
@media (max-width: 480px) {
    .games-section { padding: 60px 0 72px; }
    #games-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; }
}
</style>

    <div class="container">

        <!-- Section Header -->
        <div class="games-header">
            <div class="games-header-left">
                <div class="tag-chip">▸ Game Library</div>
                <h2>Browse & Play <span>Free</span></h2>
            </div>
            <div class="games-header-right">
                <div class="games-search-box">
                    <span class="gs-icon">🔍</span>
                    <input type="text" id="section-search" placeholder="Search 300+ games…">
                    <button class="gs-clear" id="search-clear" onclick="clearSearch()">✕</button>
                </div>
            </div>
        </div>

        <!-- Layout: Sidebar + Grid -->
        <div class="games-layout">

            <!-- Sidebar -->
            <aside class="games-sidebar">
                <div class="sidebar-title">Categories</div>
                <div class="sidebar-list">
                    <button class="sidebar-btn active" data-category="all" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🎮</span>
                        <span class="sb-name">All Games</span>
                        <span class="sidebar-count" id="count-all">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="popular" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🔥</span>
                        <span class="sb-name">Popular</span>
                        <span class="sidebar-count" id="count-popular">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="action" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">⚡</span>
                        <span class="sb-name">Action</span>
                        <span class="sidebar-count" id="count-action">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="arcade" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🎯</span>
                        <span class="sb-name">Arcade</span>
                        <span class="sidebar-count" id="count-arcade">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="strategy" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🧠</span>
                        <span class="sb-name">Strategy</span>
                        <span class="sidebar-count" id="count-strategy">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="adventure" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🗺️</span>
                        <span class="sb-name">Adventure</span>
                        <span class="sidebar-count" id="count-adventure">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="puzzle" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🧩</span>
                        <span class="sb-name">Puzzle</span>
                        <span class="sidebar-count" id="count-puzzle">—</span>
                    </button>
                    <button class="sidebar-btn" data-category="sports" onclick="sidebarFilter(this)">
                        <span class="sb-emoji">🏅</span>
                        <span class="sb-name">Sports</span>
                        <span class="sidebar-count" id="count-sports">—</span>
                    </button>
                </div>
            </aside>

            <!-- Right: active bar + grid + load more -->
            <div class="games-right">
                <div class="games-active-bar">
                    <span class="active-badge" id="active-badge">🎮 All Games</span>
                    <span class="games-count-text" id="games-count-text"></span>
                </div>

                <div id="games-grid">
                    <!-- filled by renderGames() -->
                </div>

                <div class="games-load-wrap">
                    <button id="load-more" class="btn-load-more">Load More Games →</button>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
/* Override renderGames() for the new card design */
function renderGames() {
    const grid = document.getElementById('games-grid');
    if (!grid) return;

    let list = games.filter(g => {
        const okCat    = currentCategory === 'all' || g.category.toLowerCase() === currentCategory.toLowerCase();
        const okSearch = searchTerm === '' || g.title.toLowerCase().includes(searchTerm);
        return okCat && okSearch;
    });
    list.sort((a, b) => b.rating - a.rating);

    /* sidebar counts */
    ['all','popular','action','arcade','strategy','adventure','puzzle','sports'].forEach(cat => {
        const el = document.getElementById('count-' + cat);
        if (!el) return;
        el.textContent = cat === 'all'
            ? games.length
            : games.filter(g => g.category.toLowerCase() === cat).length;
    });

    /* active badge + count */
    const labels = {all:'🎮 All Games',popular:'🔥 Popular',action:'⚡ Action',arcade:'🎯 Arcade',strategy:'🧠 Strategy',adventure:'🗺️ Adventure',puzzle:'🧩 Puzzle',sports:'🏅 Sports'};
    const badgeEl = document.getElementById('active-badge');
    const countEl = document.getElementById('games-count-text');
    if (badgeEl) badgeEl.textContent = labels[currentCategory] || currentCategory;
    if (countEl) countEl.textContent = list.length + ' game' + (list.length !== 1 ? 's' : '');

    const show = list.slice(0, displayedGames);

    if (!show.length) {
        grid.innerHTML = '<p style="color:var(--muted);text-align:center;grid-column:1/-1;padding:64px 0;font-family:\'Exo 2\',sans-serif;font-size:0.9rem">No games found. Try a different search or category.</p>';
        return;
    }

    grid.innerHTML = show.map(g => `
        <div class="game-card-v2" onclick="window.open('${g.url}','_blank')">
            <div class="gv2-thumb">
                <img src="${g.image}" alt="${g.title}" class="gv2-img" loading="lazy"
                     onerror="this.style.background='var(--bg3)';this.style.height='160px'">
                <div class="gv2-overlay"><div class="gv2-play-ring">▶</div></div>
                <div class="gv2-badges">
                    ${g.isNew    ? '<span class="gv2-badge-new">New</span>'  : ''}
                    ${g.featured ? '<span class="gv2-badge-hot">Hot</span>' : ''}
                </div>
                <div class="gv2-rating-pill">★ ${g.rating}</div>
            </div>
            <div class="gv2-info">
                <span class="gv2-cat">${g.category}</span>
                <div class="gv2-title">${g.title}</div>
                <span class="gv2-plays">${g.players.toLocaleString()} plays</span>
                <button class="gv2-btn">▶ Play Now</button>
            </div>
        </div>
    `).join('');
}

function sidebarFilter(btn) {
    document.querySelectorAll('.sidebar-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentCategory = btn.dataset.category;
    displayedGames  = 12;
    searchTerm      = '';
    const si = document.getElementById('section-search');
    if (si) si.value = '';
    document.getElementById('search-clear')?.classList.remove('visible');
    renderGames();
}

function clearSearch() {
    const si = document.getElementById('section-search');
    if (si) { si.value = ''; searchTerm = ''; renderGames(); }
    document.getElementById('search-clear')?.classList.remove('visible');
}

document.addEventListener('DOMContentLoaded', () => {
    const si = document.getElementById('section-search');
    if (si) {
        si.addEventListener('input', function () {
            searchTerm = this.value.toLowerCase();
            const ns = document.getElementById('desktop-search');
            if (ns) ns.value = this.value;
            document.getElementById('search-clear')?.classList.toggle('visible', this.value.length > 0);
            renderGames();
        });
    }
});
</script>

<!-- ═══════════ FEATURES ═══════════ -->
<section id="features" style="padding:88px 0;background:var(--bg2);border-top:1px solid var(--border)">
    <div class="container">
        <div class="section-intro">
            <div class="tag-chip">▸ Why Us</div>
            <h2>Designed for <span class="indigo-text">Gamers</span></h2>
            <p>Everything ClickQuestHub does is built around a single goal — your best gaming experience.</p>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start">
            <div class="feat-row">
                <div class="feat-card">
                    <div class="feat-icon">⚡</div>
                    <div class="feat-body">
                        <div class="feat-title">Lightning Fast Load</div>
                        <p class="feat-desc">Every game loads in under 2 seconds. Optimised start — no buffering, no lag, just click and play.</p>
                    </div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">🎁</div>
                    <div class="feat-body">
                        <div class="feat-title">100% Free Forever</div>
                        <p class="feat-desc">Every game is free. No subscriptions, no paywalls, no tricks. Free today, free always.</p>
                    </div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">🚫</div>
                    <div class="feat-body">
                        <div class="feat-title">No Sign-Up Ever</div>
                        <p class="feat-desc">Skip the forms. Just open the site, click a game, and start playing within seconds.</p>
                    </div>
                </div>
            </div>
            <div class="feat-row">
                <div class="feat-card">
                    <div class="feat-icon">📱</div>
                    <div class="feat-body">
                        <div class="feat-title">Works on All Devices</div>
                        <p class="feat-desc">Desktop, tablet, or phone — ClickQuestHub adapts to any screen. Play anywhere, anytime.</p>
                    </div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">🔄</div>
                    <div class="feat-body">
                        <div class="feat-title">New Games Weekly</div>
                        <p class="feat-desc">Fresh titles added every week across every genre. Always something new waiting for you.</p>
                    </div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">🛡️</div>
                    <div class="feat-body">
                        <div class="feat-title">Safe & Clean</div>
                        <p class="feat-desc">All games reviewed before going live. Safe for all ages, zero harmful content, always clean.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ HOW IT WORKS ═══════════ -->
<section style="padding:88px 0;background:var(--bg)">
    <div class="container">
        <div class="section-intro">
            <div class="tag-chip">▸ Get Started</div>
            <h2>Playing is <span class="green-text">This Simple</span></h2>
            <p>Three steps between you and your next favourite game.</p>
        </div>

        <div class="how-grid">
            <div class="how-card">
                <div class="how-num">01</div>
                <div class="how-step-icon">🗂️</div>
                <div class="how-title">Browse the Library</div>
                <p class="how-desc">Explore 300+ free games across 14 genres. Use the sidebar filter or search bar to find exactly what you want in seconds.</p>
            </div>
            <div class="how-card">
                <div class="how-num">02</div>
                <div class="how-step-icon">🖱️</div>
                <div class="how-title">One Click to Play</div>
                <p class="how-desc">Click any game card and it launches instantly in your browser. No downloads, no accounts, no waiting. Under 2 seconds to start.</p>
            </div>
            <div class="how-card">
                <div class="how-num">03</div>
                <div class="how-step-icon">🔁</div>
                <div class="how-title">Explore & Repeat</div>
                <p class="how-desc">Enjoy unlimited free play. Come back every week for new drops, explore every genre, and build your all-time favourites list.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ CONTACT ═══════════ -->
<section id="contact" style="padding:88px 0;background:var(--bg2);border-top:1px solid var(--border)">
    <div class="container">
        <div class="section-intro">
            <div class="tag-chip">▸ Get in Touch</div>
            <h2>We'd Love to <span class="indigo-text">Hear from You</span></h2>
            <p>Game suggestions, bug reports, or just saying hi — every message gets read.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-aside">
                <div class="contact-stat">
                    <div class="cs-icon">✉️</div>
                    <div>
                        <div class="cs-label">Email</div>
                        <div class="cs-val">support@clickquesthub.com</div>
                    </div>
                </div>
                <div class="contact-stat">
                    <div class="cs-icon">⏰</div>
                    <div>
                        <div class="cs-label">Response Time</div>
                        <div class="cs-val">Within 24 hours</div>
                    </div>
                </div>
                <div class="contact-stat">
                    <div class="cs-icon">🌍</div>
                    <div>
                        <div class="cs-label">Availability</div>
                        <div class="cs-val">Worldwide — All Regions</div>
                    </div>
                </div>
                <div class="contact-stat">
                    <div class="cs-icon">🕹️</div>
                    <div>
                        <div class="cs-label">Game Suggestions</div>
                        <div class="cs-val">Always welcome!</div>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                <form style="display:flex;flex-direction:column;gap:14px">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px" class="c-row">
                        <input type="text"  placeholder="Your Name"   class="c-input">
                        <input type="email" placeholder="Your Email"  class="c-input">
                    </div>
                    <input type="text" placeholder="Subject" class="c-input">
                    <textarea rows="5" placeholder="Your message…" class="c-input" style="resize:none"></textarea>
                    <button type="submit" class="btn-primary" style="align-self:flex-start;padding:12px 32px">
                        Send Message ▸
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width:600px) { .c-row { grid-template-columns:1fr !important; } }
@media (max-width:900px) {
    #features > .container > div:last-child { grid-template-columns:1fr !important; }
}
@media (max-width:480px) {
    #features { padding:60px 0 !important; }
    #contact  { padding:60px 0 !important; }
}
</style>

<?php include 'footer.php'; ?>