<div id="banner-ad" style="height:250px;text-align:center;margin:20px 0"></div>
        <script>
            googletag.cmd.push(() => { googletag.display("banner-ad"); });
        </script>

        <!-- ══════════════════════════════════════════════════════
             NEW FOOTER — Centered Glow Brand + 3-Column Links
        ══════════════════════════════════════════════════════ -->
        <style>
        .site-footer {
            background: var(--bg);
            border-top: 1px solid var(--border);
            margin-top: 96px;
            position: relative;
            overflow: hidden;
        }
        /* subtle radial glow behind brand */
        .site-footer::before {
            content: '';
            position: absolute;
            top: -60px; left: 50%; transform: translateX(-50%);
            width: 700px; height: 320px; border-radius: 50%;
            background: radial-gradient(ellipse, rgba(74,222,128,0.07) 0%, transparent 70%);
            pointer-events: none;
        }

        /* ── BRAND BLOCK ─────────────────── */
        .footer-brand-block {
            text-align: center;
            padding: 72px 28px 52px;
            position: relative;
            border-bottom: 1px solid var(--border);
        }
        .footer-glow-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 72px; height: 72px; border-radius: 20px;
            background: linear-gradient(135deg, var(--indigo), var(--indigo2));
            font-size: 2rem;
            box-shadow: 0 0 48px rgba(79,70,229,0.4), 0 0 80px rgba(74,222,128,0.1);
            margin-bottom: 20px;
        }
        .footer-site-name {
            font-family: 'Exo 2', sans-serif;
            font-size: clamp(1.7rem, 4vw, 2.4rem);
            font-weight: 900; letter-spacing: -0.02em;
            color: var(--text); line-height: 1;
            margin-bottom: 14px;
        }
        .footer-site-name span { color: var(--green); }
        .footer-tagline {
            color: var(--muted); font-size: 0.93rem; line-height: 1.65;
            max-width: 400px; margin: 0 auto 28px;
        }
        .footer-socials {
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .footer-soc {
            width: 38px; height: 38px;
            background: var(--bg3); border: 1px solid var(--border2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); font-size: 0.88rem;
            text-decoration: none;
            transition: background 0.18s, border-color 0.18s, color 0.18s, transform 0.18s;
        }
        .footer-soc:hover { background: rgba(74,222,128,0.08); border-color: rgba(74,222,128,0.4); color: var(--green); transform: translateY(-2px); }

        /* ── LINK COLUMNS ────────────────── */
        .footer-cols {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(3, 1fr);
            padding: 52px 28px;
            gap: 20px;
        }
        .footer-col-h {
            font-family: 'Exo 2', sans-serif;
            font-size: 0.72rem; font-weight: 800;
            letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--green); margin-bottom: 18px;
            display: flex; align-items: center; gap: 8px;
        }
        .footer-col-h::after {
            content: ''; flex: 1;
            height: 1px; background: var(--border);
            max-width: 60px;
        }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col ul li a {
            color: var(--muted); text-decoration: none;
            font-size: 0.87rem; font-weight: 500;
            transition: color 0.18s, padding-left 0.18s;
            display: inline-block;
        }
        .footer-col ul li a:hover { color: var(--text); padding-left: 4px; }
        .footer-contact-item {
            display: flex; align-items: center; gap: 10px;
            font-size: 0.87rem; color: var(--muted);
        }
        .fci-icon {
            width: 30px; height: 30px; flex-shrink: 0;
            border-radius: 8px; background: rgba(74,222,128,0.07);
            border: 1px solid rgba(74,222,128,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
        }

        /* ── BOTTOM BAR ──────────────────── */
        .footer-bottom {
            border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 28px; max-width: 1100px; margin: 0 auto;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p {
            font-size: 0.78rem; color: var(--muted);
            font-family: 'Space Mono', monospace;
        }
        .footer-bottom-links { display: flex; gap: 20px; }
        .footer-bottom-links a {
            font-size: 0.78rem; color: var(--muted);
            text-decoration: none; transition: color 0.18s;
        }
        .footer-bottom-links a:hover { color: var(--green); }

        @media (max-width: 760px) {
            .footer-cols { grid-template-columns: 1fr 1fr; }
            .footer-brand-block { padding: 52px 24px 40px; }
        }
        @media (max-width: 520px) {
            .footer-cols { grid-template-columns: 1fr; padding: 36px 20px; }
            .footer-bottom { justify-content: center; text-align: center; }
        }
        </style>

        <footer class="site-footer">

            <!-- Centered brand glow block -->
            <div class="footer-brand-block">
                <div class="footer-glow-icon">🎮</div>
                <div class="footer-site-name">Click<span>Quest</span>Hub</div>
                <p class="footer-tagline">300+ free browser games — no downloads, no sign-up. Just click and play.</p>
                <div class="footer-socials">
                    <a href="#" class="footer-soc">f</a>
                    <a href="#" class="footer-soc">𝕏</a>
                    <a href="#" class="footer-soc">📷</a>
                    <a href="#" class="footer-soc">▶</a>
                </div>
            </div>

            <!-- 3-column link section -->
            <div class="footer-cols">
                <div class="footer-col">
                    <div class="footer-col-h">Navigate</div>
                    <ul>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php">Home</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#games">All Games</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#features">Features</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>index.php#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <div class="footer-col-h">Legal</div>
                    <ul>
                        <li><a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>terms.php">Terms of Service</a></li>
                        <li><a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <div class="footer-col-h">Contact</div>
                    <div style="display:flex;flex-direction:column;gap:12px;margin-top:2px">
                        <div class="footer-contact-item">
                            <div class="fci-icon">✉️</div>
                            <span>support@clickquesthub.com</span>
                        </div>
                        <div class="footer-contact-item">
                            <div class="fci-icon">⏰</div>
                            <span>24 / 7 Support</span>
                        </div>
                        <div class="footer-contact-item">
                            <div class="fci-icon">🌍</div>
                            <span>Available Worldwide</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="footer-bottom">
                <p>&copy; 2026 ClickQuestHub — All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="<?php echo $ROOT_URL; ?>privacy.php">Privacy</a>
                    <a href="<?php echo $ROOT_URL; ?>terms.php">Terms</a>
                    <a href="<?php echo $ROOT_URL; ?>disclaimer.php">Disclaimer</a>
                </div>
            </div>

        </footer>

    </div><!-- /#page-wrap -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#mobile-menu-btn').on('click', function () {
                $('#mobile-menu').toggleClass('open');
            });
            $('input[placeholder*="Search"]').on('input', function () {
                searchTerm = $(this).val().toLowerCase();
                $('input[placeholder*="Search"]').not(this).val($(this).val());
                if (typeof renderGames === 'function') renderGames();
            });
            $('.filter-chip').on('click', function () {
                $('.filter-chip').removeClass('active');
                $(this).addClass('active');
                if (typeof renderGames === 'function') {
                    currentCategory = $(this).data('category');
                    displayedGames  = 12;
                    renderGames();
                }
            });
        });
    </script>
    <script>
        googletag.cmd.push(() => { googletag.display(anchorSlot); });
    </script>

    <script>
        let games          = [];
        let displayedGames = 12;
        let currentCategory= 'all';
        let searchTerm     = '';

        async function loadGames() {
            try {
                const res  = await fetch(ROOT_URL + 'data.json');
                const data = await res.json();
                games = data.map((g, i) => ({
                    id:       i + 1,
                    title:    g.name.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()),
                    category: g.category.split(',')[0].trim(),
                    image:    ROOT_URL + g.img,
                    rating:   (Math.random() * 1.5 + 3.5).toFixed(1),
                    players:  Math.floor(Math.random() * 2000 + 100),
                    featured: g.category.includes('popular'),
                    isNew:    Math.random() > 0.7,
                    url:      ROOT_URL + g.url
                }));
                renderGames();
            } catch (e) {
                const grid = document.getElementById('games-grid');
                if (grid) grid.innerHTML = `
                    <p style="color:var(--muted);text-align:center;grid-column:1/-1;padding:48px 0;font-family:'Exo 2',sans-serif">
                        Games loading… check back in a moment! 🎮
                    </p>`;
            }
        }

        function renderGames() {
            const grid = document.getElementById('games-grid');
            if (!grid) return;
            let list = games.filter(g => {
                const okCat    = currentCategory === 'all' || g.category.toLowerCase() === currentCategory.toLowerCase();
                const okSearch = searchTerm === '' || g.title.toLowerCase().includes(searchTerm);
                return okCat && okSearch;
            });
            list.sort((a, b) => b.rating - a.rating);
            const show = list.slice(0, displayedGames);
            if (!show.length) {
                grid.innerHTML = '<p style="color:var(--muted);text-align:center;grid-column:1/-1;padding:48px 0">No games found. Try a different search.</p>';
                return;
            }
            grid.innerHTML = show.map(g => `
                <div class="game-card" onclick="window.open('${g.url}','_blank')">
                    <div class="card-thumb">
                        <img src="${g.image}" alt="${g.title}" class="card-img" loading="lazy"
                             onerror="this.style.background='var(--bg3)';this.style.height='148px'">
                        <div class="card-hover-btn">
                            <div class="chb-inner">▶ Play Now</div>
                        </div>
                        <div style="position:absolute;top:9px;left:9px;display:flex;gap:5px;z-index:1">
                            ${g.isNew    ? '<span class="badge-new">New</span>'  : ''}
                            ${g.featured ? '<span class="badge-top">Hot</span>' : ''}
                        </div>
                    </div>
                    <div class="card-info">
                        <div class="card-title">${g.title}</div>
                        <div class="card-meta">
                            <span class="card-rating">★ ${g.rating}</span>
                            <span class="card-plays">${g.players.toLocaleString()} plays</span>
                        </div>
                        <button class="play-btn">▶ Play Now</button>
                    </div>
                </div>
            `).join('');
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadGames();
            document.getElementById('load-more')?.addEventListener('click', () => {
                displayedGames += 8;
                renderGames();
            });
        });
    </script>

</body>
</html>