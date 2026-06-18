<?php
$ROOT_URL = (str_contains($_SERVER['SERVER_NAME'], "localhost")) ? "http://localhost/clickquesthub/" : "https://" . $_SERVER['SERVER_NAME'] . "/";
$primary_id = 0;
if (isset($_REQUEST['id'])) {
    $primary_id = $_REQUEST['id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClickQuestHub — Click, Play, Conquer Free Games</title>
    <meta name="description" content="ClickQuestHub — 300+ free browser games. One click to play. No downloads, no sign-up, just pure gaming.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='80'>🎮</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script>
        var ROOT_URL   = "<?php echo $ROOT_URL; ?>";
        var PRIMARY_ID = '<?php echo $primary_id; ?>';
    </script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(() => {
            googletag.defineSlot("/23351015710/h1",[[970,90],[728,90],[300,250]],"banner-ad").addService(googletag.pubads());
            googletag.enableServices();
        });
        let anchorSlot;
        googletag.cmd.push(() => {
            anchorSlot = googletag.defineOutOfPageSlot("/23351015710/h3", googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR);
            if (anchorSlot) { anchorSlot.addService(googletag.pubads()); }
            googletag.pubads().enableSingleRequest();
            googletag.enableServices();
        });
    </script>
    <style>
    /* ══════════════════════════════════════════════════════
       CLICKQUESTHUB v2 — Indigo × Neon Green × Dark
       Fonts: Exo 2 (headings/UI) + Outfit (body)
    ══════════════════════════════════════════════════════ */
    :root {
        --bg:      #050507;
        --bg2:     #0a0b14;
        --bg3:     #10111f;
        --bg4:     #171829;
        --indigo:  #4f46e5;
        --indigo2: #6366f1;
        --indigo3: #818cf8;
        --green:   #4ade80;
        --green2:  #86efac;
        --green3:  #bbf7d0;
        --yellow:  #facc15;
        --text:    #eef0fb;
        --muted:   #5d6a8a;
        --faint:   #1a1d35;
        --border:  #181b30;
        --border2: #1f2340;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Outfit', sans-serif;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    /* ── TYPOGRAPHY ──────────────────────────────────────── */
    h1,h2,h3,h4 { font-family:'Exo 2',sans-serif; }
    .green-text {
        background: linear-gradient(135deg, var(--green), var(--green2));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .indigo-text {
        background: linear-gradient(135deg, var(--indigo2), var(--indigo3));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .tag-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(99,102,241,0.1);
        border: 1px solid rgba(99,102,241,0.3);
        border-radius: 6px;
        padding: 5px 14px;
        font-size: 0.72rem; font-weight: 700;
        color: var(--indigo3);
        letter-spacing: 0.1em; text-transform: uppercase;
        font-family: 'Exo 2', sans-serif;
    }
    .section-intro { text-align:center; margin-bottom:60px; }
    .section-intro h2 {
        font-family: 'Exo 2', sans-serif;
        font-size: clamp(1.9rem,4.5vw,2.9rem); font-weight: 800;
        letter-spacing: -0.01em; color: var(--text);
        margin-top: 12px; line-height: 1.1;
    }
    .section-intro p {
        color: var(--muted); margin-top: 12px;
        font-size: 0.97rem; line-height: 1.7;
        max-width: 520px; margin-left: auto; margin-right: auto;
    }

    /* ══════════════════════════════════════════════════════
       NAV — SPLIT TWO-TONE BAR (new design)
    ══════════════════════════════════════════════════════ */
    .site-nav {
        position: sticky; top: 0; z-index: 300;
        display: flex;
        height: 66px;
        border-bottom: 1px solid var(--border);
        overflow: hidden;
    }

    /* LEFT PANEL — brand */
    .nav-brand-panel {
        background: #0a0a10;
        display: flex; align-items: center;
        padding: 0 28px;
        flex-shrink: 0;
        border-right: 1px solid rgba(74,222,128,0.18);
        position: relative;
    }
    .nav-brand-panel::after {
        content: '';
        position: absolute; top: 0; right: -12px;
        width: 24px; height: 100%;
        background: #0a0a10;
        clip-path: polygon(0 0, 0 100%, 100% 100%);
        z-index: 1;
    }
    .nav-brand {
        display: flex; align-items: center; gap: 11px;
        text-decoration: none; position: relative; z-index: 2;
    }
    .nav-logo-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, var(--indigo), var(--indigo2));
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem; flex-shrink: 0;
        box-shadow: 0 0 20px rgba(79,70,229,0.4);
    }
    .nav-wordmark {
        font-family: 'Exo 2', sans-serif; font-weight: 900;
        font-size: 1.08rem; color: var(--text);
        letter-spacing: -0.02em; white-space: nowrap;
    }
    .nav-wordmark span { color: var(--green); }

    /* RIGHT PANEL — links + search + CTA */
    .nav-main-panel {
        background: var(--bg2);
        flex: 1;
        display: flex; align-items: center;
        padding: 0 24px 0 32px;
        gap: 4px;
        backdrop-filter: blur(20px);
    }
    .nav-link {
        color: var(--muted);
        text-decoration: none;
        font-size: 0.83rem; font-weight: 600;
        font-family: 'Exo 2', sans-serif;
        padding: 8px 14px;
        border-radius: 8px;
        letter-spacing: 0.03em;
        transition: color 0.18s, background 0.18s;
        white-space: nowrap;
        position: relative;
    }
    .nav-link::after {
        content: '';
        position: absolute; bottom: 4px; left: 14px; right: 14px;
        height: 2px; border-radius: 2px;
        background: var(--green);
        transform: scaleX(0); transform-origin: left;
        transition: transform 0.2s;
    }
    .nav-link:hover { color: var(--text); background: rgba(255,255,255,0.04); }
    .nav-link:hover::after { transform: scaleX(1); }
    .nav-link.active { color: var(--green); }
    .nav-link.active::after { transform: scaleX(1); }

    .nav-spacer { flex: 1; }

    /* Search */
    .nav-search-wrap { position: relative; }
    .nav-search {
        background: var(--bg3);
        border: 1px solid var(--border2);
        border-radius: 8px;
        padding: 8px 14px 8px 36px;
        color: var(--text); font-size: 0.81rem;
        font-family: 'Outfit', sans-serif;
        width: 188px; outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, width 0.3s;
    }
    .nav-search::placeholder { color: var(--muted); }
    .nav-search:focus {
        border-color: var(--green); width: 220px;
        box-shadow: 0 0 0 3px rgba(74,222,128,0.1);
    }
    .nav-search-icon {
        position: absolute; left: 11px; top: 50%;
        transform: translateY(-50%);
        color: var(--muted); font-size: 0.82rem; pointer-events: none;
    }

    /* CTA */
    .btn-nav-cta {
        background: var(--green);
        border: none; border-radius: 8px;
        padding: 9px 22px;
        color: #050507;
        font-family: 'Exo 2', sans-serif;
        font-weight: 800; font-size: 0.82rem;
        letter-spacing: 0.04em;
        cursor: pointer; white-space: nowrap; flex-shrink: 0;
        transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    }
    .btn-nav-cta:hover {
        opacity: 0.88; transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(74,222,128,0.35);
    }

    /* Mobile toggle */
    #mobile-menu-btn {
        display: none;
        background: var(--bg3);
        border: 1px solid var(--border2);
        border-radius: 8px; padding: 7px;
        cursor: pointer; color: var(--green);
        align-items: center; justify-content: center;
        margin-left: auto;
    }
    #mobile-menu {
        display: none;
        position: absolute; top: 100%; left: 0; right: 0;
        background: var(--bg2);
        border-bottom: 1px solid var(--border);
        padding: 16px 24px 22px; z-index: 299;
    }
    #mobile-menu.open { display: block; }
    #mobile-menu .nav-link {
        display: block; padding: 11px 0;
        border-bottom: 1px solid var(--border);
        border-radius: 0;
    }
    #mobile-menu .nav-link::after { display:none; }
    #mobile-menu .nav-search { width:100%; border-radius:8px; margin-top:14px; }

    /* ── BUTTONS ─────────────────────────────────────────── */
    .btn-primary {
        display: inline-flex; align-items: center; gap: 9px;
        background: var(--green);
        border: none; border-radius: 10px;
        padding: 15px 38px; color: #050507;
        font-family: 'Exo 2', sans-serif;
        font-weight: 800; font-size: 0.92rem; letter-spacing: 0.02em;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.18s, box-shadow 0.2s;
        white-space: nowrap;
    }
    .btn-primary:hover { opacity:0.88; transform:translateY(-2px); box-shadow:0 14px 36px rgba(74,222,128,0.3); }
    .btn-secondary {
        display: inline-flex; align-items: center; gap: 9px;
        background: transparent;
        border: 1px solid var(--indigo2); border-radius: 10px;
        padding: 14px 34px; color: var(--indigo3);
        font-family: 'Exo 2', sans-serif;
        font-weight: 700; font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
        white-space: nowrap;
    }
    .btn-secondary:hover { background:rgba(99,102,241,0.1); transform:translateY(-2px); box-shadow:0 0 20px rgba(99,102,241,0.2); }
    .btn-outline-green {
        display: inline-flex; align-items: center; gap: 8px;
        background: transparent; border: 1px solid var(--faint);
        border-radius: 8px; padding: 12px 36px;
        color: var(--muted);
        font-family: 'Exo 2', sans-serif;
        font-weight: 700; font-size: 0.88rem;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-outline-green:hover { border-color: var(--green); color: var(--green); }

    /* ── HERO ─────────────────────────────────────────────── */
    .hero {
        position: relative; min-height: 100vh;
        display: flex; align-items: center; overflow: hidden;
        padding: 110px 0 80px;
    }
    .hero::before {
        content: ''; position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(74,222,128,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(74,222,128,0.04) 1px, transparent 1px);
        background-size: 64px 64px;
        mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 20%, transparent 100%);
    }
    .hero-glow-tl {
        position: absolute; top: -120px; left: -120px;
        width: 560px; height: 560px; border-radius: 50%;
        background: radial-gradient(circle, rgba(79,70,229,0.12) 0%, transparent 65%);
        pointer-events: none;
    }
    .hero-glow-br {
        position: absolute; bottom: -100px; right: -100px;
        width: 500px; height: 500px; border-radius: 50%;
        background: radial-gradient(circle, rgba(74,222,128,0.09) 0%, transparent 65%);
        pointer-events: none;
    }
    .hero-inner {
        max-width: 1300px; margin: 0 auto; padding: 0 28px;
        display: grid; grid-template-columns: 1.1fr 0.9fr;
        gap: 60px; align-items: center;
        position: relative; z-index: 2; width: 100%;
    }
    .hero-label {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(74,222,128,0.07);
        border: 1px solid rgba(74,222,128,0.25);
        border-radius: 6px; padding: 6px 16px;
        font-family: 'Space Mono', monospace;
        font-size: 0.7rem; color: var(--green2);
        letter-spacing: 0.06em; margin-bottom: 22px;
    }
    .hero-label::before { content:'●'; animation:blink 1.4s ease-in-out infinite; color:var(--green); font-size:0.5rem; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.2} }
    .hero-title {
        font-family: 'Exo 2', sans-serif;
        font-size: clamp(2.8rem,6vw,4.6rem); font-weight: 900;
        letter-spacing: -0.03em; line-height: 1.03;
        color: var(--text); margin-bottom: 22px;
    }
    .hero-desc {
        color: var(--muted); font-size: 1.02rem; line-height: 1.76;
        margin-bottom: 38px; max-width: 500px;
    }
    .hero-ctas { display:flex; gap:14px; flex-wrap:wrap; }
    .hero-trust {
        display: flex; align-items: center; gap: 18px;
        margin-top: 40px; padding-top: 30px;
        border-top: 1px solid var(--border); flex-wrap: wrap;
    }
    .trust-item { display:flex; align-items:center; gap:7px; font-size:0.8rem; color:var(--muted); font-family:'Exo 2',sans-serif; }
    .trust-icon { color:var(--green); font-size:0.9rem; }

    /* RIGHT — stats mosaic */
    .hero-stats-mosaic { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .mosaic-card {
        background: var(--bg2); border: 1px solid var(--border2);
        border-radius: 16px; padding: 26px 22px;
        position: relative; overflow: hidden;
        transition: transform 0.2s, border-color 0.2s;
    }
    .mosaic-card:hover { transform:translateY(-3px); border-color:rgba(74,222,128,0.3); }
    .mosaic-card:nth-child(1) { grid-column:span 2; }
    .mosaic-card::after {
        content:''; position:absolute; top:0; left:0; right:0; height:2px;
        background:linear-gradient(90deg,var(--indigo),var(--green));
        opacity:0; transition:opacity 0.2s;
    }
    .mosaic-card:hover::after { opacity:1; }
    .mc-icon { font-size:1.8rem; margin-bottom:10px; }
    .mc-num { font-family:'Space Mono',monospace; font-size:2.2rem; font-weight:700; color:var(--green); line-height:1; letter-spacing:-0.02em; }
    .mc-num.wide { font-size:1.6rem; }
    .mc-label { font-size:0.75rem; color:var(--muted); margin-top:5px; letter-spacing:0.05em; font-family:'Exo 2',sans-serif; font-weight:600; text-transform:uppercase; }
    .mc-desc { font-size:0.82rem; color:var(--muted); margin-top:6px; line-height:1.5; }
    .mosaic-inline { display:flex; align-items:center; gap:32px; }

    /* ── MARQUEE ─────────────────────────────────────────── */
    .marquee-strip {
        background: var(--bg2);
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
        overflow: hidden; white-space: nowrap;
        display: flex; align-items: center;
    }
    .marquee-label {
        flex-shrink: 0; background: var(--green);
        color: #050507; font-family:'Exo 2',sans-serif;
        font-size:0.72rem; font-weight:800;
        letter-spacing:0.12em; text-transform:uppercase;
        padding:14px 20px; z-index:2;
        clip-path:polygon(0 0,calc(100% - 12px) 0,100% 50%,calc(100% - 12px) 100%,0 100%);
        padding-right:28px;
    }
    .marquee-track {
        display:inline-block;
        animation:marqueeRoll 32s linear infinite; padding-left:40px;
    }
    .marquee-track:hover { animation-play-state:paused; }
    @keyframes marqueeRoll { from{transform:translateX(0)} to{transform:translateX(-50%)} }
    .marquee-item {
        display:inline-flex; align-items:center; gap:6px;
        font-family:'Exo 2',sans-serif; font-size:0.72rem; font-weight:600;
        letter-spacing:0.08em; text-transform:uppercase;
        color:var(--muted); margin-right:48px;
    }
    .marquee-item::before { content:'▸'; color:var(--green); font-size:0.55rem; }

    /* ── STAT BAR ────────────────────────────────────────── */
    .stat-bar { background:var(--bg); border-bottom:1px solid var(--border); }
    .stat-bar-inner { max-width:1300px; margin:0 auto; display:grid; grid-template-columns:repeat(4,1fr); }
    .sb-cell { padding:32px 20px; text-align:center; border-right:1px solid var(--border); }
    .sb-cell:last-child { border-right:none; }
    .sb-num { font-family:'Space Mono',monospace; font-size:1.9rem; font-weight:700; color:var(--green); line-height:1; letter-spacing:-0.02em; }
    .sb-label { font-size:0.72rem; color:var(--muted); letter-spacing:0.08em; text-transform:uppercase; margin-top:6px; font-family:'Exo 2',sans-serif; font-weight:600; }

    /* ── GAME FILTER CHIPS ───────────────────────────────── */
    .game-filter { display:flex; gap:8px; flex-wrap:wrap; }
    .filter-chip {
        flex-shrink:0; background:var(--bg3); border:1px solid var(--border2);
        border-radius:8px; padding:9px 20px;
        color:var(--muted); font-family:'Exo 2',sans-serif;
        font-size:0.8rem; font-weight:700; cursor:pointer;
        letter-spacing:0.04em; transition:all 0.18s; white-space:nowrap;
    }
    .filter-chip:hover { color:var(--text); border-color:rgba(74,222,128,0.5); background:rgba(74,222,128,0.06); }
    .filter-chip.active { background:var(--green); border-color:transparent; color:#050507; box-shadow:0 4px 16px rgba(74,222,128,0.28); }

    /* ── GAME CARDS ──────────────────────────────────────── */
    .game-card {
        background:var(--bg2); border:1px solid var(--border);
        border-radius:14px; overflow:hidden; cursor:pointer;
        transition:transform 0.22s, box-shadow 0.22s, border-color 0.22s;
    }
    .game-card:hover { transform:translateY(-5px); box-shadow:0 14px 40px rgba(74,222,128,0.12); border-color:rgba(74,222,128,0.35); }
    .card-thumb { position:relative; overflow:hidden; }
    .card-img { width:100%; height:148px; object-fit:cover; display:block; transition:transform 0.35s, filter 0.35s; }
    .game-card:hover .card-img { transform:scale(1.07); filter:brightness(0.55); }
    .card-hover-btn { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; opacity:0; transition:opacity 0.2s; }
    .game-card:hover .card-hover-btn { opacity:1; }
    .chb-inner {
        background:var(--green); border-radius:8px;
        padding:10px 22px; display:flex; align-items:center; gap:7px;
        font-family:'Exo 2',sans-serif; font-size:0.78rem; font-weight:800;
        color:#050507; letter-spacing:0.04em;
        box-shadow:0 8px 24px rgba(74,222,128,0.4);
    }
    .badge-new { background:var(--green); color:#050507; font-size:0.6rem; font-weight:800; padding:3px 8px; border-radius:5px; letter-spacing:0.06em; text-transform:uppercase; font-family:'Exo 2',sans-serif; }
    .badge-top { background:var(--indigo2); color:#fff; font-size:0.6rem; font-weight:800; padding:3px 8px; border-radius:5px; letter-spacing:0.06em; text-transform:uppercase; font-family:'Exo 2',sans-serif; }
    .card-info { padding:13px 14px 14px; }
    .card-title { font-family:'Exo 2',sans-serif; font-size:0.88rem; font-weight:700; color:var(--text); margin-bottom:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; letter-spacing:0.01em; }
    .card-meta { display:flex; justify-content:space-between; align-items:center; margin-bottom:11px; }
    .card-rating { color:var(--green); font-size:0.79rem; font-weight:700; font-family:'Exo 2',sans-serif; }
    .card-plays  { color:var(--muted); font-size:0.73rem; }
    .play-btn { width:100%; background:transparent; border:1px solid var(--border2); border-radius:7px; padding:9px; color:var(--text); font-family:'Exo 2',sans-serif; font-weight:700; font-size:0.78rem; cursor:pointer; transition:all 0.2s; letter-spacing:0.04em; }
    .play-btn:hover { background:var(--green); border-color:transparent; color:#050507; }

    /* ── FEATURE CARDS ───────────────────────────────────── */
    .feat-card {
        background:var(--bg2); border:1px solid var(--border);
        border-radius:14px; padding:24px 26px;
        display:flex; align-items:flex-start; gap:20px;
        transition:transform 0.2s, border-color 0.2s;
    }
    .feat-card:hover { transform:translateX(5px); border-color:rgba(74,222,128,0.3); }
    .feat-icon { width:50px; height:50px; flex-shrink:0; border-radius:12px; background:rgba(74,222,128,0.08); border:1px solid rgba(74,222,128,0.2); display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
    .feat-title { font-family:'Exo 2',sans-serif; font-size:1rem; font-weight:800; color:var(--text); margin-bottom:6px; }
    .feat-desc  { color:var(--muted); font-size:0.87rem; line-height:1.66; }
    .feat-row   { display:flex; flex-direction:column; gap:16px; }

    /* ── HOW IT WORKS ────────────────────────────────────── */
    .how-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
    .how-card { background:var(--bg2); border:1px solid var(--border); border-radius:16px; padding:32px 28px; position:relative; overflow:hidden; transition:transform 0.2s, border-color 0.2s; }
    .how-card:hover { transform:translateY(-4px); border-color:rgba(74,222,128,0.3); }
    .how-num { font-family:'Space Mono',monospace; font-size:4rem; font-weight:700; color:rgba(74,222,128,0.07); line-height:1; position:absolute; top:14px; right:20px; pointer-events:none; user-select:none; }
    .how-step-icon { width:56px; height:56px; border-radius:14px; background:rgba(74,222,128,0.08); border:1px solid rgba(74,222,128,0.2); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:18px; }
    .how-title { font-family:'Exo 2',sans-serif; font-size:1.1rem; font-weight:800; color:var(--text); margin-bottom:10px; }
    .how-desc  { color:var(--muted); font-size:0.88rem; line-height:1.7; }

    /* ── CONTACT ─────────────────────────────────────────── */
    .contact-grid { display:grid; grid-template-columns:1fr 1.5fr; gap:32px; max-width:940px; margin:0 auto; }
    .contact-aside { display:flex; flex-direction:column; gap:14px; }
    .contact-stat { background:var(--bg3); border:1px solid var(--border2); border-radius:12px; padding:22px 20px; display:flex; align-items:center; gap:16px; }
    .cs-icon { width:44px; height:44px; flex-shrink:0; border-radius:10px; background:rgba(74,222,128,0.1); border:1px solid rgba(74,222,128,0.2); display:flex; align-items:center; justify-content:center; font-size:1.1rem; }
    .cs-label { font-family:'Exo 2',sans-serif; font-size:0.72rem; font-weight:700; color:var(--green2); letter-spacing:0.08em; text-transform:uppercase; }
    .cs-val   { color:var(--text); font-size:0.88rem; margin-top:3px; font-weight:500; }
    .contact-form-card { background:var(--bg2); border:1px solid var(--border); border-radius:14px; padding:34px 30px; position:relative; overflow:hidden; }
    .contact-form-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--indigo),var(--green)); }
    .c-input { background:var(--bg3); border:1px solid var(--border2); border-radius:10px; padding:12px 16px; color:var(--text); font-size:0.91rem; font-family:'Outfit',sans-serif; width:100%; outline:none; transition:border-color 0.2s, box-shadow 0.2s; }
    .c-input::placeholder { color:var(--muted); }
    .c-input:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(74,222,128,0.08); }

    /* ── LEGAL ─────────────────────────────────────────── */
    .legal-top { background:var(--bg2); border-bottom:1px solid var(--border); padding:72px 0 52px; }
    .legal-top-inner { max-width:700px; margin:0 auto; padding:0 28px; }
    .legal-h1 { font-family:'Exo 2',sans-serif; font-size:clamp(2rem,5vw,3rem); font-weight:900; letter-spacing:-0.02em; color:var(--text); margin:12px 0 14px; }
    .legal-sub { color:var(--muted); font-size:0.91rem; line-height:1.7; }
    .legal-date-chip { display:inline-block; margin-top:14px; background:rgba(74,222,128,0.08); border:1px solid rgba(74,222,128,0.25); border-radius:6px; padding:5px 16px; font-size:0.71rem; font-weight:700; color:var(--green2); letter-spacing:0.1em; text-transform:uppercase; font-family:'Exo 2',sans-serif; }
    .legal-body { max-width:860px; margin:0 auto; padding:64px 28px 96px; display:flex; flex-direction:column; gap:14px; }
    .lc { background:var(--bg2); border:1px solid var(--border); border-radius:12px; padding:26px 30px; }
    .lc-h { font-family:'Exo 2',sans-serif; font-size:0.92rem; font-weight:800; color:var(--green); margin-bottom:12px; display:flex; align-items:center; gap:9px; letter-spacing:0.04em; }
    .lc-p { color:var(--muted); font-size:0.88rem; line-height:1.75; }
    .lc-p strong { color:var(--text); }
    .lc-grid2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .lc-grid3 { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:12px; }
    .lc-chip { background:var(--bg3); border:1px solid var(--border2); border-radius:8px; padding:11px 14px; font-size:0.82rem; color:var(--text); display:flex; align-items:center; gap:8px; }
    .lc-chip-icon { color:var(--green); flex-shrink:0; }
    .lc-chip-x    { color:#f87171; }
    .lc-mini { background:var(--bg3); border:1px solid var(--border2); border-radius:10px; padding:18px; }
    .lc-mini-h { font-family:'Exo 2',sans-serif; font-size:0.76rem; font-weight:800; color:var(--green); margin-bottom:7px; letter-spacing:0.06em; text-transform:uppercase; }
    .highlight { background:rgba(74,222,128,0.06); border:1px solid rgba(74,222,128,0.2); border-radius:8px; padding:12px 16px; font-size:0.87rem; color:var(--green); font-weight:700; text-align:center; margin-bottom:14px; }
    .lc-row { display:flex; flex-direction:column; gap:9px; }
    .lc-row-item { background:var(--bg3); border:1px solid var(--border2); border-radius:8px; padding:12px 16px; display:flex; align-items:center; gap:12px; }
    .lc-row-item-icon { color:var(--green); font-size:1rem; flex-shrink:0; }
    .lc-row-item strong { color:var(--text); font-size:0.86rem; display:block; }
    .lc-row-item span   { color:var(--muted); font-size:0.79rem; }

    /* ── UTILITIES ───────────────────────────────────────── */
    .container { max-width:1300px; margin:0 auto; padding:0 28px; }

    /* ── RESPONSIVE ──────────────────────────────────────── */
    @media (max-width:1100px) {
        .hero-inner { grid-template-columns:1fr; gap:48px; }
        .hero-stats-mosaic { max-width:520px; }
        .footer-cols { grid-template-columns:1fr 1fr !important; }
        .how-grid { grid-template-columns:1fr; }
        .contact-grid { grid-template-columns:1fr; }
    }
    @media (max-width:900px) {
        .nav-main-panel .nav-link,
        .nav-search-wrap,
        .btn-nav-cta { display:none; }
        #mobile-menu-btn { display:flex; }
        .site-nav { overflow:visible; position:relative; }
        .nav-main-panel { justify-content:flex-end; }
        .stat-bar-inner { grid-template-columns:1fr 1fr; }
        .sb-cell:nth-child(2) { border-right:none; }
    }
    @media (max-width:768px) {
        .hero { padding:80px 0 60px; min-height:auto; }
        .hero-title { font-size:clamp(2.2rem,7vw,3.2rem); }
        .mosaic-card:nth-child(1) { grid-column:span 1; }
        .mosaic-inline { flex-direction:column; gap:16px; }
    }
    @media (max-width:640px) {
        .hero-ctas { flex-direction:column; }
        .btn-primary,.btn-secondary { width:100%; justify-content:center; }
        .hero-stats-mosaic { grid-template-columns:1fr; }
        .feat-card { flex-direction:column; }
        .lc-grid2,.lc-grid3 { grid-template-columns:1fr !important; }
        .legal-top  { padding:52px 0 36px; }
        .legal-body { padding:48px 16px 72px; }
        .lc         { padding:18px 16px; }
    }
    @media (max-width:480px) {
        .container { padding:0 16px; }
        .nav-inner  { padding:0 16px; }
        .stat-bar-inner { grid-template-columns:1fr; }
        .sb-cell { border-right:none !important; border-bottom:1px solid var(--border); }
        .sb-cell:last-child { border-bottom:none; }
    }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════════════════════
     NEW HEADER — Split Two-Tone Bar
══════════════════════════════════════════════════════ -->
<nav class="site-nav">
    <!-- LEFT: brand panel -->
    <div class="nav-brand-panel">
        <a class="nav-brand" href="<?php echo $ROOT_URL; ?>index.php">
            <div class="nav-logo-icon">🎮</div>
            <span class="nav-wordmark">Click<span>Quest</span>Hub</span>
        </a>
    </div>

    <!-- RIGHT: nav + search + CTA -->
    <div class="nav-main-panel">
        <a href="<?php echo $ROOT_URL; ?>index.php"          class="nav-link active">Home</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#games"    class="nav-link">Games</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#features" class="nav-link">Features</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#contact"  class="nav-link">Contact</a>

        <div class="nav-spacer"></div>

        <div class="nav-search-wrap">
            <span class="nav-search-icon">🔍</span>
            <input type="text" placeholder="Search games…" class="nav-search" id="desktop-search">
        </div>

        <button class="btn-nav-cta" onclick="document.getElementById('games')?.scrollIntoView({behavior:'smooth'})">
            ▶ Play Free
        </button>

        <button id="mobile-menu-btn" aria-label="Menu">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <div id="mobile-menu">
        <a href="<?php echo $ROOT_URL; ?>index.php"          class="nav-link">Home</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#games"    class="nav-link">Games</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#features" class="nav-link">Features</a>
        <a href="<?php echo $ROOT_URL; ?>index.php#contact"  class="nav-link">Contact</a>
        <input type="text" placeholder="Search games…" class="nav-search" id="mobile-search">
    </div>
</nav>

<div id="page-wrap">