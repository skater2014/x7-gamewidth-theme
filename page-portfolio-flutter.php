<?php
/**
 * Template Name: Portfolio - React + Flutter (Unified Layout)
 * Description: page-wrapper-block 準拠。1st=React(右スクリーン) / 2nd=Flutter(左スクリーン) / 下部にレスポンシブプレビュー。
 */
get_header();

/* =========================
   ここだけ編集
========================= */
$project_title = 'GameWidth Portfolio';
$project_sub   = 'WordPress × React（Headless/SPA） / Flutter Webデモ / 計測（GA4/Firebase）';

/* React / Next（テーマ全体のデモ） */
$react_demo_url   = 'https://next.gamewidth.net/';
$react_github_url = 'https://github.com/skater2014'; // 必要ならリポジトリ直リンクに

/* Flutter */
$flutter_demo_url   = 'https://app.gamewidth.net/';
$flutter_github_url = 'https://github.com/skater2014/my_first_app';

$has_react_demo   = !empty($react_demo_url);
$has_react_gh     = !empty($react_github_url);
$has_flutter_demo = !empty($flutter_demo_url);
$has_flutter_gh   = !empty($flutter_github_url);
?>

<style>
/* =========================================================
  0) テーマ側 #main(830px) 制約に勝つ（このページだけ）
  - main自体にクラスを付けて限定上書き（他ページ影響ゼロ）
========================================================= */
@media (min-width:1080px){
  #main.pf-main{
    flex: 1 1 auto !important;
    max-width: none !important;
    width: 100% !important;
  }
}
@media (min-width:1200px){
  #main.pf-main .pf-wrap{
    max-width: 1200px;
    margin-left:auto;
    margin-right:auto;
  }
}

/* =========================================================
  1) 基本スタイル（pf-portfolio のみ）
========================================================= */
.pf-portfolio{ color:#111827; }
.pf-wrap{ width:100%; }
.pf-muted{ color:#6b7280; font-size:13px; line-height:1.75; }
.pf-kicker{ font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:#9ca3af; margin-bottom:6px; }

.pf-hero{
  padding: 40px 0 28px;
  background: linear-gradient(135deg,#111827,#0b1220);
  color:#fff;
  border-radius: 16px;
  overflow:hidden;
}
.pf-hero__pad{ padding: 18px 18px; }
.pf-title{ font-size:32px; margin:0 0 8px; }
.pf-sub{ opacity:.86; margin:0 0 12px; line-height:1.65; }

.pf-actions{ display:flex; gap:10px; flex-wrap:wrap; margin-top:12px; }
.pf-btn{
  display:inline-flex; align-items:center; justify-content:center;
  padding:10px 14px; border-radius:12px;
  border:1px solid rgba(255,255,255,.25);
  color:#fff; text-decoration:none;
}
.pf-btn--primary{ background:#fff; color:#111827; border-color:#fff; }
.pf-btn:hover{ opacity:.92; }

.pf-section{ padding: 20px 0; }
.pf-h2{ font-size:18px; margin:0 0 10px; }
.pf-hr{ height:1px; background:#e5e7eb; border:0; margin: 18px 0; }

.pf-card{
  border:1px solid #e5e7eb; border-radius:16px;
  background:#fff; padding:14px;
}
.pf-list{ margin: 0 0 0 18px; }
.pf-list li{ margin: 6px 0; line-height:1.65; }

/* =========================================================
  2) 2カラム：1st(React) は 右にスクリーン、2nd(Flutter) は 左にスクリーン
========================================================= */
.pf-grid{
  display:grid;
  grid-template-columns: 1.05fr .95fr;
  gap: 18px;
  align-items:start;
}
@media (max-width: 960px){
  .pf-grid{ grid-template-columns: 1fr; }
}

/* セクション内の左右入れ替え */
.pf-grid--reverse{
  grid-template-columns: .95fr 1.05fr;
}
@media (max-width: 960px){
  .pf-grid--reverse{ grid-template-columns: 1fr; }
}

/* =========================================================
  3) スクリーン（埋め込み）— 「下が狭い」を解消：高さを増やす
========================================================= */
.pf-screen{
  border-radius:18px;
  border:1px solid #e5e7eb;
  background:#0b1220;
  padding:10px;
  box-shadow: 0 10px 30px rgba(0,0,0,.10);
}
.pf-screen__frame{
  border-radius:14px;
  overflow:hidden;
  background:#000;
  width:100%;
  height: 560px;
  position:relative;
}
@media (max-width: 960px){
  .pf-screen__frame{ height: 520px; }
}
.pf-screen__frame--tall{ height: 720px; }
@media (max-width: 960px){
  .pf-screen__frame--tall{ height: 620px; }
}

.pf-screen iframe{
  position:absolute; inset:0;
  width:100%; height:100%;
  border:0;
  display:block;
}

.pf-note{ font-size:12px; color:#6b7280; line-height:1.6; margin-top:10px; }

/* =========================================================
  4) 技術項目（統一デザイン）
========================================================= */
.pf-meta{
  display:grid;
  gap: 10px;
}
.pf-meta__item{
  border:1px solid #e5e7eb;
  border-radius:14px;
  padding:10px 12px;
  background:#fff;
}
.pf-meta__title{
  font-size:13px;
  font-weight:700;
  margin:0 0 6px;
}
.pf-tags{
  display:flex; flex-wrap:wrap; gap:8px;
  margin:0; padding:0; list-style:none;
}
.pf-tag{
  font-size:12px;
  padding:6px 10px;
  border-radius:999px;
  background:#f3f4f6;
  border:1px solid #e5e7eb;
}

/* =========================================================
  5) 下部：レスポンシブプレビュー（Mobile/Tablet/PC）
========================================================= */
.pf-preview{
  border:1px solid #e5e7eb;
  border-radius:16px;
  background:#fff;
  padding:14px;
}
.pf-preview__top{
  display:flex;
  justify-content:space-between;
  gap:12px;
  align-items:center;
  flex-wrap:wrap;
}

/* デバイスボタン群 */
.pf-devices{
  display:flex;
  gap:8px;
  flex-wrap:wrap;
}

/* ✅ここが重要：白背景でも「見える」ボタンにする */
.pf-device{
  appearance:none;
  cursor:pointer;

  border:1px solid #cbd5e1;   /* #e5e7eb → 濃くして見えるように */
  background:#f3f4f6;         /* #f9fafb → 少し濃く */
  color:#111827;              /* 文字色を明示 */

  border-radius:999px;
  padding:8px 10px;

  display:inline-flex;
  gap:8px;
  align-items:center;

  font-size:12px;
  line-height:1;
  white-space:nowrap;

  box-shadow: 0 1px 0 rgba(0,0,0,.04); /* うっすら立体感 */
}

/* hover でも差が分かる */
.pf-device:hover{
  background:#e5e7eb;
}

/* アクティブ */
.pf-device.is-active{
  background:#111827;
  color:#fff;
  border-color:#111827;
  transform: translateY(-1px);
}

/* テーマ側で opacity/filter をいじられても負けない（保険） */
.pf-device,
.pf-device *{
  opacity: 1 !important;
  filter: none !important;
}

.pf-preview__stage{
  margin-top:12px;
  display:flex;
  justify-content:center;
}
.pf-viewport{
  border:1px solid #e5e7eb;
  border-radius:14px;
  overflow:hidden;
  background:#0b1220;
  width: 100%;
  max-width: 1200px;
}
.pf-viewport.is-mobile{ max-width: 390px; }
.pf-viewport.is-tablet{ max-width: 820px; }
.pf-viewport.is-desktop{ max-width: 1230px; } /* 1200 + 28(padding) + 2(border)想定 */

.pf-viewport__frame{
  position:relative;
  width:100%;
  height: 720px;
  background:#000;
}
@media (max-width: 960px){
  .pf-viewport__frame{ height: 620px; }
}
.pf-viewport iframe{
  position:absolute; inset:0;
  width:100%; height:100%;
  border:0;
}

/* viewportの幅切替をスムーズに */
.pf-viewport{
  transition: max-width .28s ease, transform .28s ease, box-shadow .28s ease;
  will-change: max-width;
}

/* アクティブ切替のトランジション（既存意図維持） */
.pf-device{
  transition: background .18s ease, color .18s ease, border-color .18s ease, transform .18s ease;
}

/* ===== Scroll Reveal（ふわっと表示） ===== */
.pf-reveal{
  opacity: 0;
  transform: translateY(14px);
  filter: blur(6px);
  transition:
    opacity .55s ease,
    transform .55s ease,
    filter .55s ease;
  will-change: opacity, transform, filter;
}

.pf-reveal.is-in{
  opacity: 1;
  transform: translateY(0);
  filter: blur(0);
}

/* ちょい遅延（順番に出る感じ） */
.pf-delay-1{ transition-delay: .06s; }
.pf-delay-2{ transition-delay: .12s; }
.pf-delay-3{ transition-delay: .18s; }

/* 低スペック/酔い対策：OSの設定を尊重 */
@media (prefers-reduced-motion: reduce){
  .pf-reveal, .pf-reveal.is-in{
    transition: none !important;
    opacity: 1 !important;
    transform: none !important;
    filter: none !important;
  }
}



</style>

<main id="main" class="pf-main">
  <div class="page-wrapper-block">
    <div class="pf-portfolio">
      <div class="pf-wrap">

<!-- ================= HERO ================= -->
<section id="pf-hero" class="pf-hero pf-reveal">
          <div class="pf-hero__pad">
            <div class="pf-kicker">Portfolio</div>
            <h1 class="pf-title"><?php echo esc_html($project_title); ?></h1>
            <p class="pf-sub"><?php echo esc_html($project_sub); ?></p>

            <div class="pf-actions">
              <?php if ($has_react_demo): ?>
                <a class="pf-btn pf-btn--primary" href="<?php echo esc_url($react_demo_url); ?>" target="_blank" rel="noopener">
                  React/テーマを見る（別タブ）
                </a>
              <?php endif; ?>
              <?php if ($has_flutter_demo): ?>
                <a class="pf-btn" href="<?php echo esc_url($flutter_demo_url); ?>" target="_blank" rel="noopener">
                  Flutterデモを見る（別タブ）
                </a>
              <?php endif; ?>
            </div>

            <div style="margin-top:10px; font-size:12px; opacity:.85; line-height:1.55;">
              ※ 埋め込み表示が不可（CSP / X-Frame-Options）の場合は「別タブ」で確認してください。
            </div>
          </div>
        </section>

<!-- 1st VIEW：React -->
<section id="pf-react" class="pf-section pf-reveal pf-delay-1">

          <div class="pf-grid">

            <!-- LEFT -->
            <div class="pf-card">
              <h2 class="pf-h2">WordPress × React（Headless / SPA）</h2>
              <p class="pf-muted">
                WordPressのコンテンツをAPIで利用しつつ、React/Next側でUIを高速に描画する構成を検証・実装しています。
                テーマ設計（レイアウト/導線/パフォーマンス）と連動した改善サイクルを前提にしています。
              </p>

              <hr class="pf-hr">

              <div class="pf-meta">
                <div class="pf-meta__item">
                  <div class="pf-meta__title">技術</div>
                  <ul class="pf-tags">
                    <li class="pf-tag">WordPress</li>
                    <li class="pf-tag">REST API</li>
                    <li class="pf-tag">React / Next</li>
                    <li class="pf-tag">Vercel</li>
                    <li class="pf-tag">GitHub</li>
                  </ul>
                </div>

                <div class="pf-meta__item">
                  <div class="pf-meta__title">テーマ（設計ポイント）</div>
                  <ul class="pf-list">
                    <li>レスポンシブ前提の余白設計・可読性</li>
                    <li>一覧→詳細→検索の回遊導線</li>
                    <li>表示最適化（速度/UX）</li>
                  </ul>
                </div>

                <div class="pf-meta__item">
                  <div class="pf-meta__title">文書（説明）</div>
                  <ul class="pf-list">
                    <li>構成：WordPress + React（Headless/SPA検証）</li>
                    <li>運用：GitHub管理 / Vercelデプロイ</li>
                    <li>改善：計測を踏まえたUI/導線最適化</li>
                  </ul>
                </div>
              </div>

              <div class="pf-actions" style="margin-top:12px;">
                <?php if ($has_react_demo): ?>
                  <a class="pf-btn pf-btn--primary" href="<?php echo esc_url($react_demo_url); ?>" target="_blank" rel="noopener">
                    デモ（別タブ）
                  </a>
                <?php endif; ?>
                <?php if ($has_react_gh): ?>
                  <a class="pf-btn" href="<?php echo esc_url($react_github_url); ?>" target="_blank" rel="noopener">
                    GitHub
                  </a>
                <?php endif; ?>
              </div>
            </div>

            <!-- RIGHT SCREEN -->
            <div class="pf-card">
              <h2 class="pf-h2">画面（テーマ / React）</h2>
              <div class="pf-screen">
                <div class="pf-screen__frame">
                  <?php if ($has_react_demo): ?>
                    <iframe
                      src="<?php echo esc_url($react_demo_url); ?>"
                      title="WordPress × React Demo"
                      loading="lazy"
                      allow="fullscreen"
                      referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                  <?php else: ?>
                    <div style="padding:16px; color:#fff;">ReactデモURLが未設定です。</div>
                  <?php endif; ?>
                </div>
              </div>
              <p class="pf-note">※ 埋め込み不可の場合は別タブで確認してください。</p>
            </div>

          </div>
        </section>

<!-- 2nd VIEW：Flutter -->
<section id="pf-flutter" class="pf-section pf-reveal pf-delay-2">

          <div class="pf-grid pf-grid--reverse">

            <!-- LEFT SCREEN（Flutterを2番目で見せる） -->
            <div class="pf-card">
              <h2 class="pf-h2">画面（Flutter）</h2>
              <div class="pf-screen">
                <div class="pf-screen__frame pf-screen__frame--tall">
                  <?php if ($has_flutter_demo): ?>
                    <iframe
                      src="<?php echo esc_url($flutter_demo_url); ?>"
                      title="Flutter Web Demo"
                      loading="lazy"
                      allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
                      referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                  <?php else: ?>
                    <div style="padding:16px; color:#fff;">FlutterデモURLが未設定です。</div>
                  <?php endif; ?>
                </div>
              </div>
              <p class="pf-note">※ 動作が重い場合は別タブで確認してください。</p>
            </div>

            <!-- RIGHT（項目は1stと統一） -->
            <div class="pf-card">
              <h2 class="pf-h2">Flutter App（Webデモ）</h2>
              <p class="pf-muted">
                WordPress REST API と連携したモバイルUIをFlutterで実装し、Webデモとして公開しています。
                Firebase/GA4の計測を踏まえ、改善サイクルに繋がる設計で検証しています。
              </p>

              <hr class="pf-hr">

              <div class="pf-meta">
                <div class="pf-meta__item">
                  <div class="pf-meta__title">技術</div>
                  <ul class="pf-tags">
                    <li class="pf-tag">Flutter / Dart</li>
                    <li class="pf-tag">WordPress REST API</li>
                    <li class="pf-tag">Firebase Analytics（GA4）</li>
                    <li class="pf-tag">Vercel（Webデモ）</li>
                  </ul>
                </div>

                <div class="pf-meta__item">
                  <div class="pf-meta__title">テーマ（設計ポイント）</div>
                  <ul class="pf-list">
                    <li>一覧→詳細→検索の導線</li>
                    <li>カードUI/余白で可読性を担保</li>
                    <li>画面遷移・計測イベントの設計</li>
                  </ul>
                </div>

                <div class="pf-meta__item">
                  <div class="pf-meta__title">文書（説明）</div>
                  <ul class="pf-list">
                    <li>API連携を前提に画面設計→UI実装</li>
                    <li>計測（screen_view等）を踏まえ改善</li>
                    <li>運用：GitHub管理 / デモ公開</li>
                  </ul>
                </div>
              </div>

              <div class="pf-actions" style="margin-top:12px;">
                <?php if ($has_flutter_demo): ?>
                  <a class="pf-btn pf-btn--primary" href="<?php echo esc_url($flutter_demo_url); ?>" target="_blank" rel="noopener">
                    デモ（別タブ）
                  </a>
                <?php endif; ?>
                <?php if ($has_flutter_gh): ?>
                  <a class="pf-btn" href="<?php echo esc_url($flutter_github_url); ?>" target="_blank" rel="noopener">
                    GitHub
                  </a>
                <?php endif; ?>
              </div>
            </div>

          </div>
        </section>

        <!-- =====================================================
          下部：Mobile/Tablet/PC アイコンで「テーマ全体」をレスポンシブ表示
          - ここは React/Next（テーマ）を対象に幅を切替
        ====================================================== -->
<!-- 下部：レスポンシブプレビュー -->
<section id="pf-preview" class="pf-section">
          <div class="pf-preview">
            <div class="pf-preview__top">
              <div>
                <h2 class="pf-h2" style="margin:0;">テーマ全体：レスポンシブプレビュー</h2>
                <div class="pf-muted">Mobile / Tablet / PC の幅で、<?php echo esc_html($react_demo_url); ?> を表示します。</div>
              </div>

              <div class="pf-devices" data-device-switch>
                <button class="pf-device is-active" type="button" data-size="mobile" aria-label="Mobile">
                  📱 <span>Mobile</span>
                </button>
                <button class="pf-device" type="button" data-size="tablet" aria-label="Tablet">
                  📟 <span>Tablet</span>
                </button>
                <button class="pf-device" type="button" data-size="desktop" aria-label="PC">
                  🖥️ <span>PC</span>
                </button>
              </div>
            </div>

            <div class="pf-preview__stage">
              <div class="pf-viewport is-mobile" data-viewport>
                <div class="pf-viewport__frame">
                  <?php if ($has_react_demo): ?>
                    <iframe
                      src="<?php echo esc_url($react_demo_url); ?>"
                      title="Theme Responsive Preview"
                      loading="lazy"
                      allow="fullscreen"
                      referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                  <?php else: ?>
                    <div style="padding:16px; color:#fff;">ReactデモURLが未設定です。</div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <p class="pf-note">
              ※ iframeで表示できない場合は、CSP / X-Frame-Options の制限です。別タブで確認してください。
            </p>
          </div>
        </section>

      </div><!-- /.pf-wrap -->
    </div><!-- /.pf-portfolio -->
  </div><!-- /.page-wrapper-block -->
</main>

<script>
/* =========================================================
 * Portfolio: smooth scroll only for "#pf-***"
 * - 他の # / 通常リンク / 他メニューには影響しない
 * ========================================================= */
(function(){
  function getH(id){
    var el = document.getElementById(id);
    return el ? el.offsetHeight : 0;
  }

  function getOffset(){
    // 固定要素の高さ + 余白
    return getH('wpadminbar') + getH('top-fixed-bar') + getH('site-nav') + 12;
  }

  function isPfHash(hash){
    return typeof hash === 'string' && hash.indexOf('#pf-') === 0;
  }

  function scrollToHash(hash, behavior){
    if(!isPfHash(hash)) return false;

    var target = document.querySelector(hash);
    if(!target) return false;

    var y = window.pageYOffset + target.getBoundingClientRect().top - getOffset();
    if(y < 0) y = 0;

    // iOSなどで smooth が怪しい場合もあるので分岐
    try{
      window.scrollTo({ top: y, behavior: behavior || 'smooth' });
    }catch(_){
      window.scrollTo(0, y);
    }
    return true;
  }

  // クリックで "#pf-***" だけ拾う（＝他には一切影響しない）
  document.addEventListener('click', function(e){
    // href が "#pf-" で始まる a だけ対象
    var a = e.target && e.target.closest ? e.target.closest('a[href^="#pf-"]') : null;
    if(!a) return;

    var href = a.getAttribute('href');
    if(!isPfHash(href)) return;

    e.preventDefault();

    // URL に # を反映（共有・戻る対応）
    if(location.hash !== href){
      history.pushState(null, '', href);
    }

    scrollToHash(href, 'smooth');
  }, true);

  // 初期表示（#pf-*** 付きで開いた場合）
  document.addEventListener('DOMContentLoaded', function(){
    if(isPfHash(location.hash)){
      // レイアウト確定の“直後”に合わせる（ズレ対策）
      setTimeout(function(){
        scrollToHash(location.hash, 'auto'); // 初回は瞬間移動でもOK。smoothにしたければ 'smooth'
      }, 0);
    }
  });

  // 戻る/進む（# の変化に追従）
  window.addEventListener('popstate', function(){
    if(isPfHash(location.hash)){
      scrollToHash(location.hash, 'auto');
    }
  });
})();


/* =========================================================
 * Portfolio: Device viewport switcher
 * ========================================================= */
(function(){
  var root = document.querySelector('.pf-portfolio');
  if(!root) return;

  var switcher = root.querySelector('[data-device-switch]');
  var viewport = root.querySelector('[data-viewport]');
  if(!switcher || !viewport) return;

  function setSize(size){
    viewport.classList.remove('is-mobile','is-tablet','is-desktop');
    viewport.classList.add('is-' + size);

    var btns = switcher.querySelectorAll('.pf-device');
    for(var i=0; i<btns.length; i++){
      var btn = btns[i];
      btn.classList.toggle('is-active', btn.getAttribute('data-size') === size);
    }
  }

  switcher.addEventListener('click', function(e){
    var btn = e.target && e.target.closest ? e.target.closest('.pf-device') : null;
    if(!btn) return;
    setSize(btn.getAttribute('data-size'));
  });

  setSize('mobile');
})();


/* =========================================================
 * Portfolio: Scroll reveal (IntersectionObserver)
 * - 非対応ブラウザは即表示（壊れない）
 * ========================================================= */
(function(){
  var els = document.querySelectorAll('.pf-portfolio .pf-reveal');
  if(!els || !els.length) return;

  // IO が無い環境は全部表示
  if(!('IntersectionObserver' in window)){
    for(var i=0; i<els.length; i++){
      els[i].classList.add('is-in');
    }
    return;
  }

  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if(e.isIntersecting){
        e.target.classList.add('is-in');
        io.unobserve(e.target);
      }
    });
  }, {
    root: null,
    threshold: 0.12,
    rootMargin: '0px 0px -8% 0px'
  });

  for(var i=0; i<els.length; i++){
    io.observe(els[i]);
  }
})();

</script>

<?php get_footer(); ?>
