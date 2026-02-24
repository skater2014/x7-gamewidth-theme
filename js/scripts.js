/**
 * scripts.js（WP + Next/React SPA 両対応 “先頭テンプレ” 完成版）
 *
 * ✅今回の修正点（あなたの要求どおり）
 * 1) 検索フォーム入力（s / post_type）→ AJAXで #main を差し替えて “記事一覧を更新”
 * 2) ページャークリック → リロード禁止（AJAX）＋ URLパラメータ維持（s/post_type/view）＋ “記事先頭へ誘導”
 * 3) 「#main がレスポンスのルート」の場合でも拾えるように修正（←一覧が更新されない最大原因）
 * 4) 失敗時に lastUrl 固定で詰むのを防止（←死ぬ原因）
 * 5) #main 差し替えで input が空になる問題を復元（←あなたのフォームが value 埋めないため）
 *
 * ✅前提（重要）
 * - PHP側で「0件でも #main を必ず返す」必要があります。
 *   もし PHP が 404テンプレに exit していると、AJAXは #main を見つけられず更新できません。
 */

(() => {
  'use strict';

  // ============================================================
  // 1) helpers / shared
  // ============================================================
  const $ = window.jQuery || null;

  const DESKTOP_MIN = 1200;
  const NEWS_INTERVAL_MS = 2200;

  function isDesktop() {
    return window.matchMedia
      ? window.matchMedia(`(min-width:${DESKTOP_MIN}px)`).matches
      : window.innerWidth >= DESKTOP_MIN;
  }

  function isNextLike() {
    return !!(
      document.getElementById('__NEXT_DATA__') ||
      document.querySelector('meta[name="next-head-count"]')
    );
  }

  function hasAnyHomeTargets() {
    return !!(
      document.getElementById('home-slider') ||
      document.querySelector('.home-view .swiper') ||
      document.querySelector('.breaking-news-wrap ul.gallery-slider, ul.gallery-slider') ||
      document.querySelector('.home-posts')
    );
  }

  /**
   * scrollToMainStart()
   * - ページャーや検索で一覧を差し替えた後「記事の先頭」に誘導する
   * - 固定バー / WP管理バー分を差し引く
   */
  function scrollToMainStart() {
    const main = document.querySelector('#main');
    if (!main) return;

    const target = main.querySelector('.content-box, .content-box1, .post, article, h1') || main;

    const adminBarH = document.querySelector('#wpadminbar')?.offsetHeight || 0;
    const fixedBarH = document.querySelector('#top-fixed-bar')?.offsetHeight || 0;
    const siteNavH = document.querySelector('#site-nav')?.offsetHeight || 0;
    const extraGap = 12;

    const top =
      window.pageYOffset +
      target.getBoundingClientRect().top -
      (adminBarH + fixedBarH + siteNavH + extraGap);

    try {
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    } catch {
      window.scrollTo(0, Math.max(0, top));
    }
  }

  /**
   * scheduleRunAll(reason)
   * - “連続発火” を rAF で1回に畳む
   * - 重要：bootの listener は「closureの runAll」を掴まない（window.runAll を呼ぶ）
   *         → SPAで再注入されても最新の runAll を呼べる
   */
  function scheduleRunAll(reason = 'unknown') {
    if (window.__GW_RUN_QUEUED) return;
    window.__GW_RUN_QUEUED = true;

    requestAnimationFrame(() => {
      window.__GW_RUN_QUEUED = false;
      if (typeof window.runAll === 'function') {
        window.runAll(reason);
      }
    });
  }

  function safeCall(label, fn) {
    try {
      fn();
      // console.log(`[GW] ${label} OK`);
    } catch (e) {
      console.warn(`[GW] ${label} FAIL`, e);
    }
  }

  // ============================================================
  // 2) Modules (apply() は何回呼んでも壊れない前提)
  // ============================================================

  const HeaderAsideModule = (() => {
    function apply(reason = 'unknown') {
      const el = document.querySelector('.header-aside');
      if (!el) return;
      el.style.display = 'block';
    }
    return { apply };
  })();

  const TopButtonModule = (() => {
    const BTN_ID = 'topBtn';
    const SHOW_Y = 600;

    let windowBound = false;
    let btnRef = null;

    function getMountRoot() {
      return document.querySelector('.wrapper') || document.body || document.documentElement;
    }

    function ensureButton() {
      let btn = document.getElementById(BTN_ID);
      if (btn) {
        btnRef = btn;
        return btn;
      }

      btn = document.createElement('button');
      btn.id = BTN_ID;
      btn.type = 'button';
      btn.textContent = 'Top';
      btn.title = 'Go to top';

      btn.style.position = 'fixed';
      btn.style.bottom = '20px';
      btn.style.right = '20px';
      btn.style.opacity = '0';
      btn.style.transition = 'opacity 0.3s ease-in-out';
      btn.style.zIndex = '9999';
      btn.style.pointerEvents = 'none';

      getMountRoot().appendChild(btn);
      btnRef = btn;
      return btn;
    }

    function show(btn) {
      if (!btn) return;
      btn.style.opacity = '1';
      btn.style.pointerEvents = 'auto';
    }

    function hide(btn) {
      if (!btn) return;
      btn.style.opacity = '0';
      btn.style.pointerEvents = 'none';
    }

    function applyVisibility() {
      const btn = document.getElementById(BTN_ID) || btnRef || null;
      if (!btn) return;
      if (window.scrollY > SHOW_Y) show(btn);
      else hide(btn);
    }

    function bindButtonOnce(btn) {
      if (btn.dataset.gwTopInit === '1') return;
      btn.dataset.gwTopInit = '1';

      let isHovering = false;
      let timeoutId = null;

      btn.addEventListener(
        'mouseover',
        () => {
          isHovering = true;
        },
        { passive: true },
      );
      btn.addEventListener(
        'mouseout',
        () => {
          isHovering = false;
          clearTimeout(timeoutId);
          timeoutId = setTimeout(() => {
            if (!isHovering) hide(btn);
          }, 2000);
        },
        { passive: true },
      );

      btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        hide(btn);
      });
    }

    function bindWindowOnce() {
      if (windowBound) return;
      windowBound = true;

      let timeoutId = null;

      window.addEventListener(
        'mousemove',
        () => {
          clearTimeout(timeoutId);
          const btn = ensureButton();
          if (window.scrollY > SHOW_Y) show(btn);

          timeoutId = setTimeout(() => {
            hide(btn);
          }, 2000);
        },
        { passive: true },
      );

      window.addEventListener(
        'scroll',
        () => {
          applyVisibility();
        },
        { passive: true },
      );
    }

    function apply(reason = 'unknown') {
      const btn = ensureButton();
      bindButtonOnce(btn);
      bindWindowOnce();
      applyVisibility();
    }

    return { apply };
  })();

  /**
   * DarkModeModule（headの早期適用と完全に同じ仕様）
   * - saved === "true" のときだけ dark
   * - それ以外(null含む)は light
   * - html[data-theme] + html/body class を同期（互換）
   */
  const DarkModeModule = (() => {
    const KEY = 'darkMode';

    function getBtn() {
      return document.querySelector('#btn-mode'); // checkbox
    }

    function readSaved() {
      try {
        return localStorage.getItem(KEY) === 'true';
      } catch (e) {
        return false;
      }
    }

    function save(isDark) {
      try {
        localStorage.setItem(KEY, isDark ? 'true' : 'false');
      } catch (e) {}
    }

    function applyToDom(isDark) {
      const root = document.documentElement;

      // headと同じ（新方式）
      root.dataset.theme = isDark ? 'dark' : 'light';

      // headと同じ（旧方式互換：html側）
      root.classList.toggle('dark-theme', isDark);
      root.classList.toggle('light-theme', !isDark);

      // 既存CSS互換：body側（昔のCSSを壊さない）
      if (document.body) {
        document.body.classList.toggle('dark-theme', isDark);
        document.body.classList.toggle('light-theme', !isDark);
      }
    }

    function setTheme(isDark, btn) {
      applyToDom(isDark);
      if (btn) btn.checked = !!isDark;
      save(isDark);
    }

    function bind(btn) {
      if (!btn) return;
      if (btn.dataset.gwDarkBound === '1') return;
      btn.dataset.gwDarkBound = '1';

      btn.addEventListener('change', () => {
        setTheme(btn.checked === true, btn);
      });
    }

    function apply() {
      const btn = getBtn();
      const isDark = readSaved(); // 初回はfalse=light
      applyToDom(isDark); // btnが無いページでも反映
      if (btn) btn.checked = !!isDark;
      bind(btn);
    }

    return { apply };
  })();

  /* =========================================================
   * ✅ 起動処理（これが無いと動かない）
   * ========================================================= */
  document.addEventListener('DOMContentLoaded', () => {
    DarkModeModule.apply('dom-ready');
  });

  const SingleSliderModule = (() => {
    function getCtor() {
      return window.Swiper && window.Swiper.default ? window.Swiper.default : window.Swiper;
    }
    function hasSwiper() {
      return (
        typeof window.Swiper === 'function' ||
        (window.Swiper && typeof window.Swiper.default === 'function')
      );
    }

    function initOne(root) {
      if (!root) return;

      if (root.dataset.gwInitSingle === '1') {
        try {
          root._gwMainSwiper?.update?.();
        } catch {}
        try {
          root._gwThumbsSwiper?.update?.();
        } catch {}
        return;
      }
      if (!hasSwiper()) return;

      const mainEl = root.querySelector('.gw-swiper-main');
      const thumbsEl = root.querySelector('.gw-swiper-thumbs');
      if (!mainEl || !thumbsEl) return;

      if (mainEl.swiper || thumbsEl.swiper) {
        root._gwMainSwiper = mainEl.swiper || root._gwMainSwiper;
        root._gwThumbsSwiper = thumbsEl.swiper || root._gwThumbsSwiper;
        root.dataset.gwInitSingle = '1';
        try {
          root._gwMainSwiper?.update?.();
        } catch {}
        try {
          root._gwThumbsSwiper?.update?.();
        } catch {}
        return;
      }

      const SwiperCtor = getCtor();

      const thumbs = new SwiperCtor(thumbsEl, {
        slidesPerView: 3,
        spaceBetween: 10,
        watchSlidesProgress: true,
        observer: true,
        observeParents: true,
      });

      const prevEl = mainEl.querySelector('.swiper-button-prev');
      const nextEl = mainEl.querySelector('.swiper-button-next');

      const main = new SwiperCtor(mainEl, {
        slidesPerView: 1,
        spaceBetween: 0,
        speed: 500,
        loop: mainEl.querySelectorAll('.swiper-slide').length > 1,
        navigation: prevEl && nextEl ? { prevEl, nextEl } : undefined,
        thumbs: { swiper: thumbs },
        observer: true,
        observeParents: true,
        watchOverflow: true,
      });

      root._gwMainSwiper = main;
      root._gwThumbsSwiper = thumbs;
      root.dataset.gwInitSingle = '1';
    }

    function apply(reason = 'unknown') {
      if (!hasSwiper()) return;
      document.querySelectorAll('.gw-single-slider').forEach(initOne);
    }

    return { apply };
  })();

  const SidebarNavigationModule = (() => {
    const SPEED = 260;
    const NS_SUB = '.gwSidebarSub';
    const NS_TOUCH = '.gwSidebarTouch';

    function apply(reason = 'unknown') {
      if (!$) return;

      const $drawer = $('.sidebar-navigation');
      const $touch = $('#touch-menu');
      if (!$drawer.length) return;

      function isSwipeGuardTarget(evTarget) {
        return (
          $(evTarget).closest('#gw-gantt, .gantt-wrapper, .gw-modal, .gw-media-slider').length > 0
        );
      }

      // 初期状態の整形
      $drawer.find('.menu-item-has-children > .sub-menu').each(function () {
        const $ul = $(this);
        const $li = $ul.parent('.menu-item-has-children');
        const isOpen = $li.hasClass('open');

        if (isOpen) {
          $ul.show().attr('aria-hidden', 'false');
          $li.children('a, .nav-link').attr('aria-expanded', 'true');
        } else {
          $ul.hide().attr('aria-hidden', 'true');
          $li.children('a, .nav-link').attr('aria-expanded', 'false');
        }
      });

      // サブメニュー開閉
      $drawer.off(NS_SUB);

      $drawer.on(
        'click' + NS_SUB,
        '.menu-item-has-children > a, .menu-item-has-children > .nav-link',
        function (e) {
          const $link = $(this);
          const $li = $link.closest('.menu-item-has-children');
          const $submenu = $li.children('.sub-menu').first();
          if (!$submenu.length) return;

          const href = ($link.attr('href') || '').trim();
          const isDummyHref =
            href === '' ||
            href === '#' ||
            href === '#!' ||
            href.toLowerCase().startsWith('javascript:');

          const allowNavigateOnSecondClick = false;
          if (allowNavigateOnSecondClick && !isDummyHref && $li.hasClass('open')) return;

          e.preventDefault();

          const willOpen = !$li.hasClass('open');
          $li.toggleClass('open', willOpen);

          $submenu
            .stop(true, true)
            [willOpen ? 'slideDown' : 'slideUp'](SPEED)
            .attr('aria-hidden', String(!willOpen));

          $link.attr('aria-expanded', String(willOpen));
        },
      );

      $drawer.on(
        'keydown' + NS_SUB,
        '.menu-item-has-children > a, .menu-item-has-children > .nav-link',
        function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
          } else if (e.key === 'Escape') {
            const $li = $(this).closest('.menu-item-has-children');
            if ($li.hasClass('open')) {
              $li
                .removeClass('open')
                .children('.sub-menu')
                .stop(true, true)
                .slideUp(SPEED)
                .attr('aria-hidden', 'true');
              $(this).attr('aria-expanded', 'false').focus();
            }
          }
        },
      );

      // touch-menu / 外側クリック / ESC / スワイプ
      $(document).off(NS_TOUCH);
      $touch.off(NS_TOUCH);

      if ($touch.length) {
        function openDrawer() {
          $touch.addClass('on').attr('aria-expanded', 'true');
          $drawer.addClass('visible');
          $('html').addClass('menu-open');
        }
        function closeDrawer() {
          $touch.removeClass('on').attr('aria-expanded', 'false');
          $drawer.removeClass('visible');
          $('html').removeClass('menu-open');
        }
        function toggleDrawer(e) {
          if (e) e.preventDefault();
          $drawer.hasClass('visible') ? closeDrawer() : openDrawer();
        }

        $touch.on('click' + NS_TOUCH, toggleDrawer).on('keydown' + NS_TOUCH, function (e) {
          if (e.key === 'Enter' || e.key === ' ') toggleDrawer(e);
          if (e.key === 'Escape' && $drawer.hasClass('visible')) closeDrawer();
        });

        $(document)
          .on('click' + NS_TOUCH, function (e) {
            if (!$drawer.hasClass('visible')) return;
            if ($(e.target).closest('.sidebar-navigation, #touch-menu').length === 0) closeDrawer();
          })
          .on('keydown' + NS_TOUCH, function (e) {
            if (e.key === 'Escape' && $drawer.hasClass('visible')) closeDrawer();
          });

        let sx = 0,
          sy = 0,
          started = false;

        $(document)
          .on('touchstart' + NS_TOUCH, function (e) {
            if (window.GW_SWIPE_LOCK) return;
            if (isSwipeGuardTarget(e.target)) return;
            const t = e.originalEvent.touches[0];
            sx = t.clientX;
            sy = t.clientY;
            started = true;
          })
          .on('touchend' + NS_TOUCH, function (e) {
            if (!started) return;
            if (window.GW_SWIPE_LOCK) {
              started = false;
              return;
            }
            if (isSwipeGuardTarget(e.target)) {
              started = false;
              return;
            }

            const t = e.originalEvent.changedTouches[0];
            const dx = t.clientX - sx;
            const dy = Math.abs(t.clientY - sy);

            if (dy < 30) {
              if (dx > 60) openDrawer();
              if (dx < -60) closeDrawer();
            }
            started = false;
          });
      }
    }

    return { apply };
  })();

  const MegaMenuModule = (() => {
    function hasSwiper() {
      return (
        typeof window.Swiper === 'function' ||
        (window.Swiper && typeof window.Swiper.default === 'function')
      );
    }
    function getCtor() {
      return window.Swiper && window.Swiper.default ? window.Swiper.default : window.Swiper;
    }

    function ensureVideoGuardOnce() {
      if (window.__GW_MEGA_VIDEO_GUARD) return;
      window.__GW_MEGA_VIDEO_GUARD = 1;

      document.addEventListener('pointerdown', function (e) {
        const t = e.target;
        const el = t && t.closest ? t.closest('lite-youtube, lite-vimeo') : null;
        if (el) e.stopPropagation();
      });
    }

    function initOne(container) {
      if (!container) return;

      if (container.swiper) {
        container.__megaSwiper = container.swiper;
        try {
          container.__megaSwiper.update();
        } catch {}
        return;
      }

      if (!hasSwiper()) return;
      if (container.__megaSwiper) return;

      const slides = container.querySelectorAll('.sub-menu > .menu-item');
      const total = slides.length;
      if (!total) return;

      const pvPC = Math.min(3, total);
      const canLoop = total > pvPC;

      const SwiperCtor = getCtor();
      const swiper = new SwiperCtor(container, {
        wrapperClass: 'sub-menu',
        slideClass: 'menu-item',

        slidesPerView: pvPC,
        slidesPerGroup: 1,
        spaceBetween: 20,

        watchOverflow: true,
        loop: canLoop,
        loopFillGroupWithBlank: false,

        autoHeight: false,
        preloadImages: true,
        lazy: false,

        observer: true,
        observeParents: true,
        watchSlidesProgress: true,

        navigation: {
          nextEl: container.querySelector('.swiper-button-next'),
          prevEl: container.querySelector('.swiper-button-prev'),
        },
        pagination: {
          el: container.querySelector('.swiper-pagination'),
          clickable: true,
        },

        breakpoints: {
          0: { slidesPerView: 1, spaceBetween: 12, slidesPerGroup: 1 },
          768: { slidesPerView: Math.min(2, total), spaceBetween: 16, slidesPerGroup: 1 },
          992: { slidesPerView: pvPC, spaceBetween: 20, slidesPerGroup: 1 },
        },

        on: {
          init() {
            try {
              this.update();
            } catch {}
          },
          imagesReady() {
            try {
              this.update();
            } catch {}
          },
        },
      });

      container.querySelectorAll('img').forEach((img) => {
        if (!img.complete) {
          img.addEventListener(
            'load',
            () => {
              try {
                swiper.update();
              } catch {}
            },
            { once: true },
          );
        }
      });

      container.__megaSwiper = swiper;
      try {
        swiper.update();
      } catch {}
    }

    function bindLazyInitOnce(li, container) {
      if (li.__gwMegaBound) return;
      li.__gwMegaBound = true;

      li.addEventListener(
        'mouseenter',
        function () {
          const inst = container.__megaSwiper || container.swiper;
          if (inst)
            setTimeout(() => {
              try {
                inst.update();
              } catch {}
            }, 0);
          else setTimeout(() => initOne(container), 0);
        },
        { passive: true },
      );

      li.addEventListener(
        'click',
        function () {
          if (!(container.__megaSwiper || container.swiper)) {
            setTimeout(() => initOne(container), 0);
          }
        },
        { passive: true },
      );
    }

    function apply(reason = 'unknown') {
      ensureVideoGuardOnce();

      const items = document.querySelectorAll(
        '#primary-menu > li.mega-beginner, #primary-menu > li.is-mega-swiper, #primary-menu > li.is-mega',
      );
      if (!items.length) return;

      if (!hasSwiper()) {
        if (!window.__GW_MEGA_SWIPER_RETRY) {
          window.__GW_MEGA_SWIPER_RETRY = 1;
          setTimeout(() => apply('retry:swiper-not-ready'), 300);
        }
        return;
      }

      items.forEach((li) => {
        const container = li.querySelector('.mega-swiper');
        if (!container) return;
        bindLazyInitOnce(li, container);
      });
    }

    return { apply };
  })();

  const CommentTabsModule = (() => {
    function apply(reason = 'unknown') {
      const root = document.querySelector('#comment-area.comment-area-tabs');
      if (!root) return;

      if (root.dataset.gwTabsInited === '1') return;
      root.dataset.gwTabsInited = '1';

      const btns = root.querySelectorAll('.tab-btn');
      const panels = {
        comments: root.querySelector('#tab-comments'),
        discord: root.querySelector('#tab-discord'),
      };

      function show(tab) {
        if (!panels[tab]) tab = 'comments';
        btns.forEach((b) => {
          const on = b.dataset.tab === tab;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        Object.keys(panels).forEach((k) => {
          const on = k === tab;
          panels[k].classList.toggle('is-active', on);
          panels[k].toggleAttribute('hidden', !on);
        });
      }

      btns.forEach((b) => b.addEventListener('click', () => show(b.dataset.tab)));
      show(location.hash.replace('#', '') === 'discord' ? 'discord' : 'comments');
    }

    return { apply };
  })();

  const CharListFilterModule = (() => {
    const normalize = (s) =>
      (s || '')
        .toString()
        .normalize('NFKC')
        .toLowerCase()
        .replace(/\u3000/g, ' ')
        .trim();

    function apply(reason = 'unknown', scope = document) {
      const ROOT = scope.querySelector('.character-list');
      if (!ROOT) return;

      if (ROOT.dataset.gwFiltersInited === '1') return;
      ROOT.dataset.gwFiltersInited = '1';

      const searchInput =
        scope.querySelector('.tierlist-controls .search-input') ||
        scope.querySelector('.search-input');
      const searchClose =
        scope.querySelector('.tierlist-controls .search-close') ||
        scope.querySelector('.search-close');
      const clearBtn = scope.getElementById('clearButton');

      if (!searchInput) return;

      const cards = Array.from(ROOT.querySelectorAll(':scope > .character-portrait'));
      if (!cards.length) return;

      const getName = (el) =>
        normalize(
          el.getAttribute('data-name') || el.querySelector('.character-name')?.textContent || '',
        );

      cards.forEach((c) => {
        const cur = getComputedStyle(c).display;
        c.dataset._gwDisplay = cur && cur !== 'none' ? cur : 'inline-block';
      });

      const show = (el, yes) => {
        el.style.setProperty(
          'display',
          yes ? el.dataset._gwDisplay || 'inline-block' : 'none',
          'important',
        );
        el.setAttribute('aria-hidden', yes ? 'false' : 'true');
        el.classList.toggle('show', !!yes);
      };

      let activeToken = null;
      let composing = false;

      const applyFilter = () => {
        const kw = normalize(searchInput.value);

        cards.forEach((c) => {
          const tokens =
            (c.getAttribute('data-filter') || c.getAttribute('filter') || '')
              .toLowerCase()
              .match(/\S+/g) || [];

          const name = getName(c);

          const passIcon = !activeToken || tokens.includes(activeToken);
          const passKw = !kw || name.includes(kw);

          show(c, passIcon && passKw);
        });

        if (kw) {
          const vis = cards.filter((c) => getComputedStyle(c).display !== 'none');
          vis.sort((a, b) => {
            const an = getName(a),
              bn = getName(b);
            const ar = an.startsWith(kw) ? 0 : 1;
            const br = bn.startsWith(kw) ? 0 : 1;
            if (ar !== br) return ar - br;
            return an.localeCompare(bn);
          });
          vis.forEach((n) => ROOT.appendChild(n));
        }
      };

      cards.forEach((c) => show(c, true));
      applyFilter();

      searchInput.addEventListener('compositionstart', () => (composing = true));
      searchInput.addEventListener('compositionend', () => {
        composing = false;
        applyFilter();
      });
      searchInput.addEventListener('input', () => {
        if (!composing) applyFilter();
      });

      if (searchClose) {
        searchClose.addEventListener('click', () => {
          searchInput.value = '';
          applyFilter();
          searchInput.focus();
        });
      }

      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          activeToken = null;
          searchInput.value = '';
          scope
            .querySelectorAll('.filters .filters-item.is-active')
            .forEach((b) => b.classList.remove('is-active'));
          applyFilter();
        });
      }

      scope.querySelectorAll('.filters .filters-item').forEach((btn) => {
        const token = normalize(btn.getAttribute('data-filter') || btn.getAttribute('filter'));
        if (!token) return;

        btn.addEventListener('click', () => {
          const same = activeToken === token;
          scope
            .querySelectorAll('.filters .filters-item.is-active')
            .forEach((b) => b.classList.remove('is-active'));
          activeToken = same ? null : token;
          if (!same) btn.classList.add('is-active');
          applyFilter();
        });
      });
    }

    return { apply };
  })();

  // ============================================================
  // 3) GlobalSearchModule（★ここが今回の本丸：検索 + ページャー）
  // ============================================================
  const GlobalSearchModule = (() => {
    /**
     * このモジュールは「#main を差し替えても死なない」ように
     * - document への delegated event だけで運用する（bindOnce）
     * - #main の中身が変わってもイベントは生き続ける
     */
    const SELECTORS = {
      main: '#main',
      wrap: '.page-wrapper, .page-wrapper.page-wrapper-block',
      homeBox: '.home-box',
      homeSlider: '.home-slider, .invisibility',

      // ✅ 20/30 両対応
      form: 'form.search-form-20, form.search-form-30',
      input: 'form.search-form-20 .search-input, form.search-form-30 input[name="s"]',
      postTypeSelect:
        'form.search-form-20 .search-type-select, form.search-form-30 select[name="post_type"]',

      // ✅ #main内のページャのみ拾う
      pagerLink:
        '.page-wrapper .blog-pagination a, .page-wrapper .pagination a, #main .blog-pagination a, #main .pagination a',
      viewRadio: '.view-toggle-radio',
    };

    const STATE = {
      isBound: false,
      composing: false,
      typingTimer: null,
      lastUrl: '',
      xhr: null,
    };

    function normalizeKeyword(s) {
      return (s || '')
        .toString()
        .normalize('NFKC')
        .replace(/\u3000/g, ' ')
        .trim();
    }

    function normalizeAmp(url) {
      if (!url) return url;
      return String(url).replace(/&amp;#038;|&#038;|&amp;|#038;/g, '&');
    }

    function hasMain(scope = document) {
      return !!scope.querySelector(SELECTORS.main);
    }

    function getViewMode(scope = document) {
      // URL優先（ページャーURL生成に必要）
      try {
        const u = new URL(window.location.href);
        const v = u.searchParams.get('view');
        if (v === 'grid' || v === 'list') return v;
      } catch {}

      // DOMのclassから推測
      const main = scope.querySelector(SELECTORS.main);
      if (main && main.classList.contains('gallery-view')) return 'grid';
      return 'list';
    }

    function applyViewMode(viewMode) {
      const main = document.querySelector(SELECTORS.main);
      if (!main) return;

      if (viewMode === 'grid') {
        main.classList.add('gallery-view');
        main.classList.remove('list-view');
      } else {
        main.classList.add('list-view');
        main.classList.remove('gallery-view');
      }

      // view切替の主導はJS。class反映後に広告を再初期化
      try {
        ensureAdsViewObserver();
      } catch {}
      try {
        scheduleAdsInitInMain();
      } catch {}
    }

    function enterSearchLayout() {
      const wrap = document.querySelector(SELECTORS.wrap);
      if (!wrap) return;

      // ✅ 検索一覧レイアウトへ：トップ専用 class を外す（追加CSS不要）
      try {
        wrap.classList.remove('page-wrapper-block');
      } catch {}

      // home-box を隠す（必要）
      try {
        wrap.querySelectorAll(SELECTORS.homeBox).forEach((el) => (el.style.display = 'none'));
      } catch {}

      // home slider/invisibility は削除（必要）
      try {
        wrap.querySelectorAll(SELECTORS.homeSlider).forEach((el) => el.remove());
      } catch {}

      // ✅ ここだけにする：検索レイアウト用クラスを付与
      wrap.classList.add('is-ajax-search');
    }

    function pickInput(scope = document) {
      // フォーカス中の input があればそれを優先
      const ae = document.activeElement;
      if (ae?.matches && ae.matches(SELECTORS.input)) return ae;
      return scope.querySelector(SELECTORS.input);
    }

    function getPostType(scope = document) {
      const sel = scope.querySelector(SELECTORS.postTypeSelect);
      if (sel && sel.value) return sel.value;

      try {
        const u = new URL(window.location.href);
        return u.searchParams.get('post_type') || 'any';
      } catch {
        return 'any';
      }
    }

    /**
     * buildSearchPage1Url()
     * - 検索は常に 1ページ目へ戻す（入力が変わったら page/2 はおかしい）
     * - あなたの form action は home_url('/') なので、ルートでOK
     */
    function buildSearchPage1Url(keyword, postType, viewMode) {
      const u = new URL('/', window.location.origin);
      u.searchParams.set('s', keyword || '');
      u.searchParams.set('post_type', postType || 'any');
      u.searchParams.set('view', viewMode || 'list');
      return u.toString();
    }

    /**
     * buildNextUrlFromPager()
     * - pager href を土台にして、必要なパラメータを補完する
     * - view / s / post_type が消えないように必ず付ける
     */
    function buildNextUrlFromPager(rawHref) {
      const href = normalizeAmp(rawHref || '');
      if (!href) return null;

      const currentUrl = new URL(window.location.href);
      const currentView = currentUrl.searchParams.get('view') || 'list';

      const nextUrl = new URL(href, window.location.origin);
      nextUrl.searchParams.set('view', currentView);

      ['s', 'post_type'].forEach((k) => {
        if (!nextUrl.searchParams.has(k) && currentUrl.searchParams.has(k)) {
          nextUrl.searchParams.set(k, currentUrl.searchParams.get(k));
        }
      });

      return nextUrl;
    }

    // ✅ AdSense 初期化（SPA対応：view切替・初回非表示→表示でも出す）
    function gwInitAdsIn(root, retries = 40) {
      try {
        // adsbygoogle がまだなら待つ（初回ロード直後に多い）
        if (!window.adsbygoogle || typeof window.adsbygoogle.push !== 'function') {
          if (retries > 0) setTimeout(() => gwInitAdsIn(root, retries - 1), 250);
          return;
        }

        const scope = root?.querySelectorAll ? root : document;

        const isVisible = (el) => {
          if (!el) return false;
          return el.offsetWidth > 0 && el.getClientRects().length > 0;
        };

        // 「status付いたのに中身が空」のときは ins を作り直して再push
        const recreateIns = (ins) => {
          const parent = ins.parentNode;
          if (!parent) return ins;

          const clone = ins.cloneNode(false); // attr保持（data-ad-client/slot/class/style）
          clone.removeAttribute('data-adsbygoogle-status');
          delete clone.dataset.gwAdsPushed;

          parent.replaceChild(clone, ins);
          return clone;
        };

        const targets = Array.from(scope.querySelectorAll('ins.adsbygoogle'));
        let pushed = 0;
        let pending = 0;

        targets.forEach((ins) => {
          // まだ非表示なら後で（galleryに切り替わった時に拾う）
          if (!isVisible(ins)) {
            pending++;
            return;
          }

          const hasStatus = ins.hasAttribute('data-adsbygoogle-status');
          const hasIframe = !!ins.querySelector('iframe');

          // 既にiframeが入ってる＝表示済み → 触らない
          if (hasIframe) return;

          // 表示されてるのに status だけ付いて空 → 作り直し
          if (hasStatus) {
            ins = recreateIns(ins);
          }

          // 連打防止
          if (ins.dataset.gwAdsPushed === '1') return;

          ins.dataset.gwAdsPushed = '1';
          try {
            (adsbygoogle = window.adsbygoogle || []).push({});
            pushed++;
          } catch (e) {
            delete ins.dataset.gwAdsPushed;
            pending++;
          }
        });

        // まだ非表示が残る・pushできてない → リトライ
        if ((pending > 0 || pushed === 0) && retries > 0) {
          setTimeout(() => gwInitAdsIn(root, retries - 1), 250);
        }
      } catch {}
    }

    function scheduleAdsInitInMain() {
      const mainEl = document.getElementById('main');
      if (!mainEl) return;

      // 連打を潰す（切替連打でpush連発しない）
      if (window.__GW_ADS_RAF) cancelAnimationFrame(window.__GW_ADS_RAF);

      gwInitAdsIn(mainEl, 40);
      window.__GW_ADS_RAF = requestAnimationFrame(() => gwInitAdsIn(mainEl, 40));
      setTimeout(() => gwInitAdsIn(mainEl, 40), 400);
    }

    // ✅ 重要：#main の class 変化（list↔gallery）を監視して広告を再初期化する
    function ensureAdsViewObserver() {
      if (!('MutationObserver' in window)) return;

      const mainEl = document.getElementById('main');
      if (!mainEl) return;

      // #main が差し替わったら監視先も更新
      if (window.__GW_ADS_OBS_MAIN === mainEl) return;

      try {
        window.__GW_ADS_OBS?.disconnect?.();
      } catch {}

      const obs = new MutationObserver((muts) => {
        for (const m of muts) {
          if (m.type === 'attributes' && m.attributeName === 'class') {
            // view切替の瞬間に必ず叩く（これが“初回切替で出ない”の対策）
            scheduleAdsInitInMain();
            break;
          }
        }
      });

      obs.observe(mainEl, { attributes: true, attributeFilter: ['class'] });

      window.__GW_ADS_OBS = obs;
      window.__GW_ADS_OBS_MAIN = mainEl;
    }

    /**
     * fetchAndSwap()　検索とサーチ
     * ------------------------------------------------------------
     * 役割：
     * - 指定URLのHTMLをAJAXで取得し、レスポンス内の #main を抜き出して現在DOMの #main と入れ替える。
     * - “ページリロードなし”で検索結果やページャ（一覧）を更新できるようにする。
     *
     * なぜ必要か：
     * - WP/Next(React SPA)混在環境では、リンク遷移やフォーム送信で全リロードするとUXが悪い。
     * - #main だけ差し替えれば、テーマのヘッダー/フッターを保ったまま一覧だけ更新できる。
     *
     * 安全設計（重要）：
     * 1) #main がレスポンスに存在しない場合はAJAX更新できない → “通常遷移”へフォールバックする
     *    （404テンプレ、別テンプレ、エラーHTML、CDNブロック等でも詰まない）
     * 2) history.push/replace は “成功した時だけ” 行う
     *    （失敗時にURLだけ変わって画面が変わらない事故を防ぐ）
     * 3) abort（タイピング中などの中断）は正常系 → 画面遷移しない
     *
     * 引数：
     * - urlString: 取得したいURL（ページャ/検索/submitで生成したURL）
     * - options:
     *   - historyMode: "push" | "replace" | "none"
     *       push    : 履歴に積む（ページャクリック/確定検索）
     *       replace : 履歴を置換（入力中の逐次検索）
     *       none    : 履歴を触らない（popstate復元など）
     *   - viewMode  : "list" | "grid" の希望（差し替え後にclass付け直し）
     *   - reason    : デバッグ用（runAllに渡す）
     *   - scrollTop : trueなら差し替え後に記事先頭へスクロール
     */
    function fetchAndSwap(
      urlString,
      { historyMode = 'push', viewMode = null, reason = '', scrollTop = false } = {},
    ) {
      // ------------------------------------------------------------
      // 0) ガード：URLなしなら何もしない
      // ------------------------------------------------------------
      if (!urlString) return;

      // ------------------------------------------------------------
      // 1) “同じURL連打”の抑制
      // - 例：同じページャリンクを連続クリック、同じ入力が連続発火など
      // - ただし、失敗した場合は STATE.lastUrl を空にして再試行できるようにする
      // ------------------------------------------------------------
      if (STATE.lastUrl === urlString) return;
      STATE.lastUrl = urlString;

      // ------------------------------------------------------------
      // 2) 直前のAJAXが生きていれば中断する（古い応答で上書きされる事故防止）
      // - 入力中に “前の検索” が返ってきてDOMを上書きするのが最悪なので殺す
      // ------------------------------------------------------------
      if (STATE.xhr && STATE.xhr.readyState !== 4) {
        try {
          STATE.xhr.abort();
        } catch {}
      }

      // ------------------------------------------------------------
      // 3) 差し替え前に “フォーム状態” を退避する
      // - #main を入れ替えると input/select のDOM自体が消えるので値が飛ぶ
      // - フォーカスも失われるので、入力体験が壊れる → 後で復元する
      // ------------------------------------------------------------
      const oldInput = pickInput(document);
      const keepKeyword = oldInput ? oldInput.value : '';
      const keepPostType = getPostType(document);
      const hadFocus = !!(oldInput && document.activeElement === oldInput);

      // ------------------------------------------------------------
      // 4) jQuery前提（このサイトは $.ajax を使う設計）
      // - jQueryが無い環境では #main差し替えができないので撤退
      // ------------------------------------------------------------
      if (!$) return;

      // ------------------------------------------------------------
      // 5) AJAXでHTML取得 → #main抜き出し → #main置換
      // ------------------------------------------------------------
      STATE.xhr = $.ajax({
        url: urlString,
        type: 'GET',

        success: function (data) {
          // --------------------------------------------------------
          // 5-1) レスポンスHTMLをjQueryオブジェクト化
          // --------------------------------------------------------
          const $doc = $(data);

          // --------------------------------------------------------
          // 5-2) ✅重要：#mainの取り出し（ルートが #main の場合も拾う）
          // - ケースA：レスポンスが <html>... のフルHTML → $doc.find("#main")
          // - ケースB：レスポンスが #main だけ返る         → $doc.filter("#main")
          // --------------------------------------------------------
          const $newMain = $doc.filter('#main').add($doc.find('#main')).first();
          // --------------------------------------------------------
          // 5-3) #mainが無い＝AJAX差し替え不能
          // - WPが404テンプレを返している
          // - PHPが exit している
          // - キャッシュ/CDNが別HTMLを返している
          // - など “#mainが抽出できない” ときは詰むので
          //   → ✅通常遷移へフォールバック（404なら404が出る）
          // --------------------------------------------------------
          if (!$newMain.length) {
            console.warn('[GW] GlobalSearch: #main not found => fallback to hard navigation');
            STATE.lastUrl = ''; // 次の試行を許可
            window.location.href = urlString; // 通常遷移で確実に表示
            return;
          }

          // --------------------------------------------------------
          // 5-4) data-gw-module の保険
          // - runAll側が data-gw-module を見て初期化するケースに備える
          // --------------------------------------------------------
          if (!$newMain.attr('data-gw-module')) {
            $newMain.attr('data-gw-module', 'live-search');
          }

          // --------------------------------------------------------
          // 5-5) ✅成功した時だけ history を更新する
          // - 失敗してるのに先にURLだけ変えると「URLは進んだのに中身が古い」事故が起きる
          // --------------------------------------------------------
          try {
            if (historyMode === 'replace') window.history.replaceState({}, '', urlString);
            else if (historyMode === 'push') window.history.pushState({}, '', urlString);
            // historyMode === "none" は何もしない
          } catch {}

          // --------------------------------------------------------
          // 5-6) viewMode確定（差し替え後にclassを当て直す）
          // --------------------------------------------------------
          const v = viewMode || getViewMode(document);

          // --------------------------------------------------------
          // 5-7) ✅ #main差し替え（ここが目的）
          // --------------------------------------------------------
          // ✅ home-boxレイアウト → 通常レイアウトへ切替
          enterSearchLayout();

          // ✅ wrap を基準に #main を置換/挿入（トップで #main が無くても動く）

          const $wrap = $(SELECTORS.wrap).first();

          if ($wrap.length) {
            const $oldMain = $wrap.find('#main').first();

            if ($oldMain.length) $oldMain.replaceWith($newMain);
            else $wrap.prepend($newMain);
          } else {
            // wrap が無い非常時の保険

            if ($('#main').length) $('#main').replaceWith($newMain);
            else $('body').prepend($newMain);
          }

          // ✅ #single（サイドバー）も差し替える（レスポンスにあれば）
          // 方針：既存があれば置換。無ければ「器」を作ってから置換（増殖しない）
          const $newSingle = $doc.filter('#single').add($doc.find('#single')).first();
          if ($newSingle.length) {
            let $oldSingle = $wrap.length ? $wrap.find('#single').first() : $('#single');

            // トップ等で #single が無い場合は器を作る（wrap配下に1個だけ）
            if (!$oldSingle.length && $wrap.length) {
              $oldSingle = $('<div id="single"></div>');
              $wrap.append($oldSingle);
            }

            if ($oldSingle.length) $oldSingle.replaceWith($newSingle);
          }

          // ✅ 先に view を当ててレイアウト確定
          applyViewMode(v);

          // ✅ 2ページ目以降の広告が出ないのはここが足りない/弱いのが原因
          const mainEl = document.getElementById('main');

          // scheduleAdsInitInMain を残すなら残す
          scheduleAdsInitInMain();

          // 追加：差し替え直後〜少し後まで複数回たたく（2ページ目以降で効く）
          if (mainEl) {
            gwInitAdsIn(mainEl, 40);
            requestAnimationFrame(() => gwInitAdsIn(mainEl, 40));
            setTimeout(() => gwInitAdsIn(mainEl, 40), 300);
            setTimeout(() => gwInitAdsIn(mainEl, 40), 900);
          }

          // --------------------------------------------------------
          // 5-9) view（list/grid）classを再適用
          // --------------------------------------------------------
          applyViewMode(v);

          // --------------------------------------------------------
          // 5-10) フォーム値とフォーカス復元
          // - #main置換でDOMが新しくなったので、新しいinput/selectを探して値を戻す
          // --------------------------------------------------------
          try {
            const newInput = pickInput(document);
            if (newInput) newInput.value = keepKeyword;

            const newSel = document.querySelector(SELECTORS.postTypeSelect);
            if (newSel && keepPostType) newSel.value = keepPostType;

            // 入力中だったならフォーカスを戻し、カーソルも末尾へ
            if (hadFocus && newInput) {
              newInput.focus();
              const len = newInput.value.length;
              newInput.setSelectionRange(len, len);
            }
          } catch {}

          // --------------------------------------------------------
          // 5-11) 差し替え後の再初期化
          // - #mainの中のDOMが変わるので、イベントやSwiper等を張り直す必要がある
          // --------------------------------------------------------
          if (typeof window.runAll === 'function') {
            window.runAll(reason || 'global-search');
          }

          // --------------------------------------------------------
          // 5-12) ページャ/確定検索のときは記事先頭へ誘導
          // - 入力中の逐次検索ではスクロールしない（UX破壊なので）
          // --------------------------------------------------------
          if (scrollTop) {
            requestAnimationFrame(() => scrollToMainStart());
          }
        },

        error: function (xhr, status, err) {
          // --------------------------------------------------------
          // 6) 失敗時
          // - abortは正常（タイピング中の中断など）なので何もしない
          // - それ以外は「AJAXで更新できない」→ 通常遷移へフォールバック
          // --------------------------------------------------------
          if (status === 'abort') return;

          console.error('[GW] GlobalSearch AJAX error:', status, err);
          STATE.lastUrl = ''; // 次の試行を許可
          window.location.href = urlString; // ✅通常遷移（404なら404表示）
        },
      });
    }

    /**
     * scheduleTyping()
     * - 入力中の連打を 250ms で間引いてAJAX
     * - typing はスクロールしない（入力のたびに飛ぶと最悪）
     */
    function scheduleTyping(scope = document) {
      clearTimeout(STATE.typingTimer);

      STATE.typingTimer = setTimeout(() => {
        const input = pickInput(scope);
        if (!input) return;

        const kw = normalizeKeyword(input.value);
        const v = getViewMode(scope);
        const pt = getPostType(scope);

        const url = buildSearchPage1Url(kw, pt, v);

        fetchAndSwap(url, {
          historyMode: 'replace',
          viewMode: v,
          reason: 'global-search-typing',
          scrollTop: false,
        });
      }, 250);
    }

    /**
     * bindOnce()
     * - 重要：document にだけ貼る（#main 差し替えでもイベントが死なない）
     * - submit / input / change / pager / popstate をここで全部処理
     */
    function bindOnce() {
      if (STATE.isBound) return;
      STATE.isBound = true;

      // ---- IME対応（composition）----
      document.addEventListener('compositionstart', (e) => {
        const t = e.target;
        if (!t?.matches) return;
        if (t.matches(SELECTORS.input)) STATE.composing = true;
      });

      document.addEventListener('compositionend', (e) => {
        const t = e.target;
        if (!t?.matches) return;
        if (t.matches(SELECTORS.input)) {
          STATE.composing = false;
          scheduleTyping(document);
        }
      });

      // ---- input（タイプでAJAX検索）----
      document.addEventListener('input', (e) => {
        const t = e.target;
        if (!t?.matches) return;
        if (!t.matches(SELECTORS.input)) return;
        if (STATE.composing) return;

        scheduleTyping(document);
      });

      // ---- select change（post_typeを変えたら即反映）----
      document.addEventListener('change', (e) => {
        const t = e.target;
        if (!t?.matches) return;

        // post_type select
        if (t.matches(SELECTORS.postTypeSelect)) {
          const input = pickInput(document);
          const kw = normalizeKeyword(input?.value || '');
          const v = getViewMode(document);
          const pt = getPostType(document);

          const url = buildSearchPage1Url(kw, pt, v);
          fetchAndSwap(url, {
            historyMode: 'push',
            viewMode: v,
            reason: 'global-search-posttype',
            scrollTop: true, // 切替は先頭へ誘導した方が自然
          });
          return;
        }

        // view radio（✅CSS切替だけじゃなく、HTMLを取り直す）
        if (t.matches(SELECTORS.viewRadio)) {
          const v = t.value || 'list';

          // ✅ URLの view を切り替えたURLを作る（ページ番号/s/post_typeは維持）
          let nextUrl;
          try {
            const u = new URL(window.location.href);
            u.searchParams.set('view', v);
            nextUrl = u.toString();
          } catch {
            return;
          }

          // ✅ ここでAJAX取得→#main差し替え（list用HTML / grid用HTMLが入れ替わる）
          fetchAndSwap(nextUrl, {
            historyMode: 'push',
            viewMode: v,
            reason: 'global-search-view-toggle',
            scrollTop: true,
          });

          return;
        }
      });

      // ---- Enterキー（submit相当）----
      document.addEventListener('keydown', (e) => {
        const t = e.target;
        if (!t?.matches) return;
        if (!t.matches(SELECTORS.input)) return;
        if (e.key !== 'Enter') return;

        // ✅ リロード禁止：EnterはAJAX検索にする
        e.preventDefault();

        const input = pickInput(document);
        const kw = normalizeKeyword(input?.value || '');
        const v = getViewMode(document);
        const pt = getPostType(document);

        const url = buildSearchPage1Url(kw, pt, v);
        fetchAndSwap(url, {
          historyMode: 'push',
          viewMode: v,
          reason: 'global-search-enter',
          scrollTop: true, // Enterは先頭誘導
        });
      });

      // ---- form submit（虫の根絶：絶対リロードさせない）----
      document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form?.matches) return;
        if (!form.matches(SELECTORS.form)) return;

        // ✅ リロード禁止
        e.preventDefault();

        const input = pickInput(document);
        const kw = normalizeKeyword(input?.value || '');
        const pt = getPostType(document);
        const v = getViewMode(document);
        const url = buildSearchPage1Url(kw, pt, v);
        fetchAndSwap(
          url,
          {
            historyMode: 'push',
            viewMode: v,
            reason: 'global-search-submit',
            scrollTop: true,
          },
          true,
        );
      });

      // ---- pager click（AJAX + 先頭誘導）----
      document.addEventListener('click', (e) => {
        const a = e.target?.closest?.(SELECTORS.pagerLink);
        if (!a) return;

        // ✅ リロード禁止
        e.preventDefault();

        const next = buildNextUrlFromPager(a.getAttribute('href') || '');
        if (!next) return;

        const v = getViewMode(document);
        fetchAndSwap(next.toString(), {
          historyMode: 'push',
          viewMode: v,
          reason: 'global-search-pager',
          scrollTop: true, // ✅ ページャーは先頭誘導
        });
      });

      // ---- 戻る/進む（AJAXで復元）----
      window.addEventListener('popstate', () => {
        const u = new URL(window.location.href);
        const v = getViewMode(document);

        fetchAndSwap(u.toString(), {
          historyMode: 'none',
          viewMode: v,
          reason: 'global-search-popstate',
          scrollTop: true,
        });
      });
    }

    /**
     * apply()
     * - “イベントが貼られているか” だけ保証する
     * - 差し替え後にここで勝手に scheduleTyping しない（無限ループの原因）
     */
    function apply(reason = 'unknown', scope = document) {
      // ✅ 先にイベントを貼る（#mainが無い瞬間があってもOK）
      bindOnce();

      // #main がある時だけ view を当てる
      if (scope.querySelector(SELECTORS.main)) {
        applyViewMode(getViewMode(scope));
      }
    }

    return { apply };
  })();

  // ============================================================
  // Home系モジュール（あなたの既存ロジックそのまま）
  // ============================================================

  const NewsModule = (() => {
    function getWrap(ul) {
      return ul.closest('.breaking-news-wrap');
    }
    function getItems(ul) {
      return Array.from(ul.children).filter((n) => n && n.nodeType === 1);
    }

    function stop(ul) {
      if (ul.__gwNews && ul.__gwNews.stop) ul.__gwNews.stop();
      if (ul.__gwNews && ul.__gwNews._ro) {
        try {
          ul.__gwNews._ro.disconnect();
        } catch {}
      }
      ul.__gwNews = null;
    }

    function reset(ul, hideWrap) {
      stop(ul);
      ul.classList.remove('gw-news-ready');
      ul.style.height = '';
      getItems(ul).forEach((el) => el.classList.remove('gw-on'));

      const wrap = getWrap(ul);
      if (wrap) wrap.classList.remove('gw-ready');

      if (wrap) wrap.style.display = hideWrap ? 'none' : '';
      else ul.style.display = hideWrap ? 'none' : '';
    }

    function measureHeight(ul) {
      const first = getItems(ul)[0];
      if (!first) return 35;
      const hadReady = ul.classList.contains('gw-news-ready');
      if (hadReady) ul.classList.remove('gw-news-ready');
      const h = Math.ceil(first.getBoundingClientRect().height || 0);
      if (hadReady) ul.classList.add('gw-news-ready');
      return h > 10 ? h : 35;
    }

    function init(ul) {
      const wrap = getWrap(ul);

      ul.classList.add('gw-news-ready');
      if (wrap) wrap.classList.add('gw-ready');

      const items = getItems(ul);
      if (!items.length) return;

      ul.style.height = `${measureHeight(ul)}px`;
      items.forEach((el, i) => el.classList.toggle('gw-on', i === 0));

      if (items.length < 2) {
        stop(ul);
        return;
      }

      if (ul.__gwNews && ul.__gwNews.update) {
        ul.__gwNews.update();
        return;
      }

      let idx = 0;

      function applyIndex(nextIdx) {
        const fresh = getItems(ul);
        if (fresh.length < 2) return;
        fresh.forEach((el, i) => el.classList.toggle('gw-on', i === nextIdx));
        idx = nextIdx % fresh.length;
      }

      function applyHeight() {
        ul.style.height = `${measureHeight(ul)}px`;
      }

      applyHeight();
      applyIndex(0);

      let timer = setInterval(() => {
        const fresh = getItems(ul);
        if (fresh.length < 2) return;
        applyIndex((idx + 1) % fresh.length);
      }, NEWS_INTERVAL_MS);

      const onEnter = () => {
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
      };
      const onLeave = () => {
        if (!timer) {
          timer = setInterval(() => {
            const fresh = getItems(ul);
            if (fresh.length < 2) return;
            applyIndex((idx + 1) % fresh.length);
          }, NEWS_INTERVAL_MS);
        }
      };

      ul.addEventListener('mouseenter', onEnter, { passive: true });
      ul.addEventListener('mouseleave', onLeave, { passive: true });

      let ro = null;
      if ('ResizeObserver' in window) {
        ro = new ResizeObserver(() => applyHeight());
        ro.observe(ul);
      }

      window.addEventListener(
        'load',
        () => {
          try {
            applyHeight();
          } catch {}
        },
        { once: true },
      );

      ul.__gwNews = {
        stop() {
          if (timer) {
            clearInterval(timer);
            timer = null;
          }
          ul.removeEventListener('mouseenter', onEnter);
          ul.removeEventListener('mouseleave', onLeave);
        },
        update() {
          applyHeight();
          applyIndex(idx);
        },
        _ro: ro,
      };
    }

    function apply(reason = 'unknown') {
      const desktop = isDesktop();
      const list = document.querySelectorAll('ul.gallery-slider');
      if (!list.length) return;

      list.forEach((ul) => {
        const wrap = getWrap(ul);
        if (wrap) wrap.classList.remove('gw-ready');

        if (!desktop) {
          reset(ul, true);
          return;
        }

        if (wrap) wrap.style.display = '';
        ul.style.display = '';
        init(ul);
      });
    }

    return { apply };
  })();

  const SwiperModule = (() => {
    function hasSwiper() {
      return (
        typeof window.Swiper === 'function' ||
        (window.Swiper && typeof window.Swiper.default === 'function')
      );
    }

    function getCtor() {
      return window.Swiper && window.Swiper.default ? window.Swiper.default : window.Swiper;
    }

    // ✅ queueMicrotask が無い環境でも落ちないようにする
    function microtask(fn) {
      if (typeof queueMicrotask === 'function') queueMicrotask(fn);
      else setTimeout(fn, 0);
    }

    function tryUnslick(container) {
      // ✅ $ が無いページで落ちないように typeof 判定する
      const $ = window.jQuery || window.$;
      if (typeof $ !== 'function') return;

      try {
        const $c = $(container);
        if ($c.hasClass('slick-initialized') && $.fn && $.fn.slick) {
          $c.slick('unslick');
        }
      } catch {}
    }

    function buildHomeSliderDom(container) {
      if (!container) return;
      if (container.dataset.gwBuiltHome === '1') return;

      // すでに swiper-wrapper があるなら DOM組み替え不要
      if (container.querySelector('.swiper-wrapper')) {
        container.classList.add('swiper');
        container.dataset.gwBuiltHome = '1';
        return;
      }

      // Slickだったら外す（安全化済み）
      tryUnslick(container);

      let slides = Array.from(container.querySelectorAll('.home-slide')).filter(
        (el) => !el.classList.contains('slick-cloned'),
      );

      if (!slides.length)
        slides = Array.from(container.children).filter((el) => el && el.nodeType === 1);
      if (!slides.length) return;

      container.innerHTML = '';

      const wrapper = document.createElement('div');
      wrapper.className = 'swiper-wrapper';

      slides.forEach((slide) => {
        slide.classList.add('swiper-slide');
        wrapper.appendChild(slide);
      });

      const pag = document.createElement('div');
      pag.className = 'swiper-pagination';
      const prev = document.createElement('div');
      prev.className = 'swiper-button-prev';
      const next = document.createElement('div');
      next.className = 'swiper-button-next';

      container.classList.add('swiper');
      container.appendChild(wrapper);
      container.appendChild(pag);
      container.appendChild(prev);
      container.appendChild(next);

      container.dataset.gwBuiltHome = '1';
    }

    function initHomeSwiper() {
      if (!hasSwiper()) return;

      const container = document.getElementById('home-slider');
      if (!container) return;

      // すでに初期化済み（他コード含む）なら更新だけ
      if (container.swiper) {
        container._gwSwiper = container.swiper;
        container.dataset.gwInitHome = '1';
        try {
          container._gwSwiper.update();
        } catch {}
        return;
      }

      // 二重初期化防止
      if (container.dataset.gwInitHome === '1') return;

      buildHomeSliderDom(container);

      const slidesCount = container.querySelectorAll('.swiper-slide').length;
      if (!slidesCount) return;

      const pagEl = container.querySelector('.swiper-pagination');
      const prevEl = container.querySelector('.swiper-button-prev');
      const nextEl = container.querySelector('.swiper-button-next');

      const SwiperCtor = getCtor();
      const swiper = new SwiperCtor(container, {
        loop: slidesCount > 1,
        speed: 500,
        slidesPerView: 1,
        spaceBetween: 0,
        autoplay: false,
        pagination: pagEl ? { el: pagEl, clickable: true } : undefined,
        navigation: prevEl && nextEl ? { prevEl, nextEl } : undefined,
        observer: true,
        observeParents: true,
        watchOverflow: true,
        on: {
          init() {
            try {
              document.querySelector('.home-slider')?.classList.remove('invisibility');
            } catch {}
            try {
              container.style.visibility = '';
              container.style.opacity = '';
            } catch {}
          },
        },
      });

      container.dataset.gwInitHome = '1';
      container._gwSwiper = swiper;

      setTimeout(() => {
        try {
          swiper.update();
        } catch {}
      }, 0);
      window.addEventListener(
        'load',
        () => {
          try {
            swiper.update();
          } catch {}
        },
        { once: true },
      );
    }

    function initHomeViewSwipers() {
      if (!hasSwiper()) return;

      const roots = document.querySelectorAll('.home-view .swiper');
      if (!roots.length) return;

      roots.forEach((container) => {
        if (!container || container.id === 'home-slider') return;

        // ✅ 他で初期化済みなら触らない（競合回避）
        if (container.swiper) {
          container._gwSwiper = container.swiper;
          container.dataset.gwInitView = '1';
          try {
            container._gwSwiper.update();
          } catch {}
          return;
        }

        if (container.dataset.gwInitView === '1') return;

        const wrapper = container.querySelector('.swiper-wrapper');
        const slides = container.querySelectorAll('.swiper-slide');
        if (!wrapper || !slides.length) return;

        const pagEl = container.querySelector('.swiper-pagination');
        const prevEl = container.querySelector('.swiper-button-prev');
        const nextEl = container.querySelector('.swiper-button-next');

        const isCards = container.classList.contains('gw-swiper-cards');
        const SwiperCtor = getCtor();

        const swiper = new SwiperCtor(
          container,
          isCards
            ? {
                // ✅ カード（複数枚）
                loop: slides.length > 4,
                speed: 450,
                grabCursor: true,
                slidesPerView: 1.15,
                spaceBetween: 12,
                breakpoints: {
                  576: { slidesPerView: 1.4, spaceBetween: 12 },
                  768: { slidesPerView: 2.2, spaceBetween: 14 },
                  992: { slidesPerView: 3.0, spaceBetween: 16 },
                  1200: { slidesPerView: 4.0, spaceBetween: 18 },
                },
                autoplay: false,
                pagination: pagEl ? { el: pagEl, clickable: true } : undefined,
                navigation: prevEl && nextEl ? { prevEl, nextEl } : undefined,
                observer: true,
                observeParents: true,
                watchOverflow: true,
              }
            : {
                // ✅ 従来（1枚）
                loop: slides.length > 1,
                speed: 500,
                slidesPerView: 1,
                spaceBetween: 0,
                autoplay: false,
                pagination: pagEl ? { el: pagEl, clickable: true } : undefined,
                navigation: prevEl && nextEl ? { prevEl, nextEl } : undefined,
                observer: true,
                observeParents: true,
                watchOverflow: true,
              },
        );

        container.dataset.gwInitView = '1';
        container._gwSwiper = swiper;

        // ✅ microtask 安全版
        microtask(() => {
          try {
            swiper.update();
          } catch {}
        });
        window.addEventListener(
          'load',
          () => {
            try {
              swiper.update();
            } catch {}
          },
          { once: true },
        );
      });
    }

    function apply() {
      if (!hasSwiper()) return;
      initHomeSwiper();
      initHomeViewSwipers();
    }

    return { apply, hasSwiper };
  })();

  const IsotopeModule = (() => {
    function apply(reason = 'unknown') {
      if (!$) return;
      const $grid = $('.home-posts');
      if (!$grid.length) return;

      if ($.fn.isotope) {
        if (!$grid.data('gwIsoInit')) {
          $grid.data('gwIsoInit', 1);

          const ready = function () {
            $grid.isotope({
              itemSelector: '.archive-post-box',
              layoutMode: 'fitRows',
              filter: '*',
            });
          };

          if ($.fn.imagesLoaded) $grid.imagesLoaded(ready);
          else ready();
        }
      }

      $(document)
        .off('click.gwHomeCats', '.home-cats-selection ul li a')
        .on('click.gwHomeCats', '.home-cats-selection ul li a', function (e) {
          e.preventDefault();

          $('.home-cats-selection ul li a').removeClass('active');
          $(this).addClass('active');

          const target = $(this).attr('href');
          if ($grid.length && $.fn.isotope) $grid.isotope({ filter: target });
        });
    }

    return { apply };
  })();

  const LayoutModule = (() => {
    function get_blogbox_height_safe() {
      if (!$) return;
      if (!$('.archive-post-feature').length && !$('.home-slide-feature').length) return;

      const t_w = $('.archive-post-feature').width();
      if (t_w) {
        const w = (t_w === 100 ? $(window).width() : t_w) * 0.5625;
        $('.archive-post-feature').height(w);
      }

      const w3 = $('.home-slide-feature').height() - 100;
      if ($(window).width() > 767) {
        if ($.fn.dotdotdot) $('.home-slide-text').dotdotdot({ height: w3 });
      }
    }

    let rafToken = 0;
    function requestRecalc() {
      if (!$) return;
      if (rafToken) cancelAnimationFrame(rafToken);
      rafToken = requestAnimationFrame(() => {
        rafToken = 0;
        get_blogbox_height_safe();
      });
    }

    return { requestRecalc };
  })();

  // ============================================================
  // 4) runAll （初期化の本体）
  // ============================================================
  function runAll(reason = 'unknown') {
    console.log('[GW] runAll() called:', reason);

    safeCall('ensureAdsViewObserver', () => ensureAdsViewObserver());
    safeCall('scheduleAdsInitInMain', () => scheduleAdsInitInMain());

    // ---- 全ページ共通 ----
    safeCall('HeaderAsideModule.apply', () => HeaderAsideModule.apply(reason));
    safeCall('TopButtonModule.apply', () => TopButtonModule.apply(reason));
    safeCall('DarkModeModule.apply', () => DarkModeModule.apply(reason));
    safeCall('SidebarNavigationModule.apply', () => SidebarNavigationModule.apply(reason));
    safeCall('MegaMenuModule.apply', () => MegaMenuModule.apply(reason));
    safeCall('SingleSliderModule.apply', () => SingleSliderModule.apply(reason));
    safeCall('CommentTabsModule.apply', () => CommentTabsModule.apply(reason));
    safeCall('CharListFilterModule.apply', () => CharListFilterModule.apply(reason, document));

    // ★検索 + ページャー（今回修正）
    safeCall('GlobalSearchModule.apply', () => GlobalSearchModule.apply(reason, document));

    // ---- home系（対象DOMがある時だけ）----
    if (!hasAnyHomeTargets()) return;

    safeCall('NewsModule.apply', () => NewsModule.apply(reason));
    safeCall('SwiperModule.apply', () => SwiperModule.apply(reason));
    safeCall('IsotopeModule.apply', () => IsotopeModule.apply(reason));
    safeCall('LayoutModule.requestRecalc', () => LayoutModule.requestRecalc());
  }

  // ============================================================
  // ✅ runAll 定義 “直後” に window へ公開（boot前）
  // ============================================================
  window.runAll = runAll;
  window.GW_HOME_RUNALL = runAll;

  // （デバッグ用公開）
  window.HeaderAsideModule = HeaderAsideModule;
  window.TopButtonModule = TopButtonModule;
  window.DarkModeModule = DarkModeModule;
  window.SingleSliderModule = SingleSliderModule;
  window.SidebarNavigationModule = SidebarNavigationModule;
  window.MegaMenuModule = MegaMenuModule;
  window.CharListFilterModule = CharListFilterModule;
  window.GlobalSearchModule = GlobalSearchModule;

  // ============================================================
  // 5) boot（監視貼るだけ / 多重防止）
  // ============================================================
  function boot() {
    // 1回だけ
    if (window.__GW_BOOTED) return;
    window.__GW_BOOTED = true;

    // 初回
    scheduleRunAll('boot:first');

    // Next/React 側が投げる合図
    window.addEventListener('gw:navigation', () => scheduleRunAll('gw:navigation'));

    // BFCache
    window.addEventListener('pageshow', () => scheduleRunAll('pageshow'));

    // load
    window.addEventListener('load', () => scheduleRunAll('load'), { once: true });

    // resize（間引く）
    let rt;
    window.addEventListener('resize', () => {
      clearTimeout(rt);
      rt = setTimeout(() => scheduleRunAll('resize'), 150);
    });

    // DOM差し替え対策
    if ('MutationObserver' in window) {
      let last = 0;
      const obs = new MutationObserver(() => {
        const now = Date.now();
        if (now - last < 120) return;
        last = now;
        scheduleRunAll('mutation');
      });
      obs.observe(document.documentElement, { childList: true, subtree: true });
    }
  }

  // デバッグ用
  window.GW_HOME_BOOT = boot;
  window.GW_IS_NEXTLIKE = isNextLike;
  window.GW_SCROLL_MAIN = scrollToMainStart;

  // ============================================================
  // 6) 起動
  // ============================================================
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();

// Descriptions of all options available on the demo site:
// http://lokeshdhakar.com/projects/lightbox2/index.html#options
function setupLightbox() {
  lightbox.option({
    albumLabel: 'Image %1 of %2',
    alwaysShowNavOnTouchDevices: false,
    fadeDuration: 600,
    fitImagesInViewport: true,
    imageFadeDuration: 600,
    maxWidth: 800,
    maxHeight: 600,
    positionFromTop: 50,
    resizeDuration: 700,
    showImageNumberLabel: true,
    wrapAround: false,
    disableScrolling: false,
    sanitizeTitle: false,
  });
}

// ページが読み込まれた後にsetupLightbox関数を呼び出す
document.addEventListener('DOMContentLoaded', setupLightbox);

//ドラッグアンドドロップ
jQuery(document).ready(function (jQuery) {
  jQuery('.tierlist-portrait').draggable({
    helper: 'clone',
    revert: true, // 一度でもドロップされたら元の位置に戻らないように修正
  });

  jQuery('.dropzone-characters').droppable({
    accept: '.tierlist-portrait',
    tolerance: 'pointer', // マウスポインタの位置を考慮してドロップを有効にする
    drop: function (event, ui) {
      var characterClone = ui.helper.clone();
      characterClone.removeClass('ui-draggable-dragging');
      characterClone.appendTo(jQuery(this));
    },
  });
});

// jQueryを使用して、ドラッグアンドドロップの初期設定を行う
jQuery(function (jQuery) {
  // 各.character-portrait要素に対してドラッグアンドドロップを設定
  jQuery('.character-portrait').each(function () {
    jQuery(this).draggable({
      // ドラッグが停止したときの処理
      stop: function (event, ui) {
        // ドロップが元の位置に戻った場合の処理
        if (
          ui.helper[0].getBoundingClientRect().left === jQuery(this).offset().left &&
          ui.helper[0].getBoundingClientRect().top === jQuery(this).offset().top
        ) {
          //console.log("ドロップが元の位置に戻りました");
        }
      },
    });
  });

  // ボタンが押される前の動作
  jQuery('.button.d-lg-none').on('click', function () {
    // ボタンが押される前に通常のドラッグアンドドロップを有効にする
    jQuery('.character-portrait').draggable('option', 'revert', true);
  });

  // ボタンが押されたときの処理
  jQuery('.button.d-lg-flex').on('click', function () {
    // ボタンが押されたときに、すべての要素を元の位置に戻す
    jQuery('.character-portrait').each(function () {
      jQuery(this).animate({
        left: 0,
        top: 0,
      });
    });

    // ドラッグアンドドロップを無効にする
    jQuery('.character-portrait').draggable('option', 'revert', false);
  });
});

/*特定のページだけdraggable動作する*/
jQuery(function ($) {
  // 現在のページの URL を取得
  var currentPageUrl = window.location.href;

  // 特定のページの URL
  var targetPageUrl = 'https://gamewidth.net/genshin-impact-customize-characters/';
  var targetPageUrl = 'https://gamewidth.net/genshin-impact-tierlist-page/';

  // もし現在のページの URL が対象のページの URL と一致する場合のみ、ドラッグ可能な要素を設定
  if (currentPageUrl === targetPageUrl) {
    $('.character-portrait, .character-in-dropzone').draggable();
  } else {
    // 特定のページ以外の場合、ドラッグ可能な要素を無効にする
    $('.character-portrait, .character-in-dropzone').draggable('destroy');
  }
});

//ClippboardJS このコードはテキストをクリップボードにコピーする際に、ボタンの表示テキストを動的に変更
// DOMContentLoaded イベントが発火したときに実行される関数
document.addEventListener('DOMContentLoaded', function () {
  // ClipboardJS を初期化し、対象のボタンにクリックイベントを設定
  var clipboard = new ClipboardJS('.btn', {
    // コピーするテキストを指定するための text コールバック関数
    text: function () {
      // 現在のウィンドウの URL を返すことで、URL をコピーする
      return window.location.href;
    },
  });

  // コピー成功時の処理
  clipboard.on('success', function (event) {
    // イベントを発生させたボタンを取得
    var button = event.trigger;
    // ボタンの表示テキストを 'Copied!' に変更
    if (button.id === 'shareButton') {
      button.innerText = 'Copied!';
      // 選択範囲をクリア（ブラウザ標準の選択範囲をクリアするためのメソッド）
      event.clearSelection();

      // 2 秒後に元のテキストに戻す
      setTimeout(function () {
        button.innerText = 'Share';
      }, 2000);
    }
  });

  // コピー失敗時の処理
  clipboard.on('error', function (event) {
    // コピーに失敗した場合のエラーをコンソールに出力
    console.error('Failed to copy text to clipboard.', event);
    // カスタムのトースト通知を表示する関数を呼び出す
    showToast('Failed to copy text.');
  });

  // トースト通知を表示する関数
  function showToast(message) {
    // ここでトースト通知の表示を行う
    // トースト通知は通常、画面の一部に一時的に表示される小さな通知メッセージです
    // 表示方法やスタイルはプロジェクトによって異なるため、具体的な表示はプロジェクトに合わせて実装する必要があります
    // 例: https://codepen.io/r1cebank/pen/XXrWgy
  }
});

// forEach() メソッドのコールバック関数の引数 item は、
// イテレーション中に現在処理されている配列の要素を指します。
// document.querySelectorAll('.sidebar-navigation .menu-item-has-children > a')
// で選択されたすべての要素に対して、各要素が順番に item として渡されます。

// サイドバーナビゲーションのトグルのロテーション(回転)の動き
document
  .querySelectorAll('.sidebar-navigation .menu-item-has-children > a')
  .forEach(function (item) {
    // 各メニューアイテムにクリックイベントリスナーを追加
    item.addEventListener('click', function (event) {
      event.preventDefault(); // デフォルトのクリック動作を無効化
      // クリックされた要素の親ノード（メニューアイテム）に "rotated" クラスを追加
      this.parentNode.classList.toggle('rotated');
    });
  });

/*Wordpress reset API タイトルとリンクも自動で取得*/
/*document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: function(info, successCallback, failureCallback) {
            Promise.all([
                fetch('/wp-json/custom/v1/events').then(response => response.json()),
                fetch('/wp-json/wp/v2/posts').then(response => response.json()),
                fetch('/wp-json/wp/v2/genshin_updated').then(response => response.json())
            ])
            .then(data => {
                var [customEvents, posts, genshinPosts] = data;

                var postEvents = posts.concat(genshinPosts).map(post => ({
                    title: decodeHTMLEntities(removeKeywordsFromTitle(post.title.rendered)),
                    url: post.link,
                    start: post.date.split('T')[0]
                }));

                var allEvents = postEvents.concat(customEvents);
                successCallback(allEvents);
            })
            .catch(error => {
                console.error('Error fetching events:', error);
                failureCallback(error);
            });
        },
        eventClick: function(info) {
            // モーダルのタイトルをセット
            $('#eventModal .modal-title').text(info.event.title);
            
            // モーダルの詳細情報をセット
            $('#eventDetails').html(info.event.extendedProps.description);
            
            // モーダルを表示
            $('#eventModal').modal('show');
        }
    });

    calendar.render();
});


// HTMLエンティティをデコードする関数
function decodeHTMLEntities(text) {
    var textarea = document.createElement('textarea');
    textarea.innerHTML = text;
    return textarea.value;
}

// タイトルから指定されたキーワードを部分一致で削除する関数
function removeKeywordsFromTitle(title) {
    var keywords = ['Genshin Impact', 'Tekken7'];
    keywords.forEach(keyword => {
        title = title.replace(new RegExp(keyword, 'gi'), '');
    });
    return title.trim();
}*/

// HTMLデコード
function decodeHTMLEntities(str) {
  return str.replace(/&#(\d+);/g, function (match, dec) {
    dec = parseInt(dec); // 文字列を整数に変換
    return String.fromCharCode(dec);
  });
}

document.addEventListener('DOMContentLoaded', function () {
  // タイトルから特定キーワードを削除
  function removeKeywordsFromTitle(title) {
    var keywords = ['Genshin Impact', 'Tekken7'];
    var trimmedTitle = title;
    keywords.forEach(function (keyword) {
      var regex = new RegExp(keyword, 'gi');
      trimmedTitle = trimmedTitle.replace(regex, '');
    });
    return trimmedTitle.trim();
  }

  // HTMLデコード
  function decodeHTMLEntities(str) {
    var txt = document.createElement('textarea');
    txt.innerHTML = str;
    return txt.value;
  }

  // モーダルを表示
  function showModal(title, content, link, eyecatch) {
    var modal = document.getElementById('eventModal');
    var modalTitle = document.getElementById('eventModalLabel');
    var modalContent = document.getElementById('eventDetails');
    var modalEyecatch = document.getElementById('eventEyecatch');
    var modalLink = document.getElementById('eventLink');

    modalTitle.textContent = title;
    modalContent.textContent = content;
    modalEyecatch.src = eyecatch || '';
    modalLink.href = link;

    // クリックで移動
    modalTitle.onclick = () => (window.location.href = link);
    modalEyecatch.onclick = () => (window.location.href = link);

    // 開く
    modal.setAttribute('aria-hidden', 'false');
    modal.querySelectorAll('[data-close]').forEach((btn) => {
      btn.onclick = () => modal.setAttribute('aria-hidden', 'true');
    });
  }

  // WordPressから記事取得
  jQuery.ajax({
    url: '/wp-admin/admin-ajax.php',
    type: 'POST',
    dataType: 'json',
    data: { action: 'get_post_titles' },
    success: function (response) {
      var calendarEl = document.getElementById('calendar');
      if (!calendarEl) return;

      // PC/モバイルでビュー切替
      var isMobile = window.matchMedia('(max-width: 640px)').matches;
      var initialView = isMobile ? 'listMonth' : 'dayGridMonth';

      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: initialView,
        events: response,
        eventClick: function (info) {
          showModal(
            info.event.title,
            info.event.extendedProps.content,
            info.event.extendedProps.pamalink,
            info.event.extendedProps.eyecatch,
          );
        },
      });
      calendar.render();
    },
  });
});

/* コンテンツタイトルの設定　該当しているセレクトのhtml ないに応じてタイトルを条件分岐で変更 */
document.addEventListener('DOMContentLoaded', function () {
  // 表内の2番目の列（td要素）をすべて取得
  var tds = document.querySelectorAll('.design17 tbody td:nth-child(2)');

  // 各セルに対してループ処理を行う
  tds.forEach(function (td) {
    // セルのテキスト内容に対して正規表現を使用して部分一致をチェックする
    if (/Event/i.test(td.textContent)) {
      // もしセルのテキストに"Event"という文字列が含まれていれば（大文字小文字を区別しない）、data-content属性に"Event: "を設定する
      td.setAttribute('data-content', 'Event: ');
    } else {
      // 上記条件に合致しない場合は、data-content属性に"Artifacts Effect: "を設定する
      td.setAttribute('data-content', 'Artifacts Effect: ');
    }
  });
});

// モバイル　ナビゲーション  テスト向けのコード　現在利用していない。
/*document.addEventListener('DOMContentLoaded', function () {
  const mobileNav   = document.getElementById('mobile-nav');
  const menuToggle  = document.getElementById('menu-toggle'); // <i class="fa fa-bars" id="menu-toggle">
  const mainMenuNav = document.getElementById('main-menu');   // <nav id="main-menu">
  const mainMenuUL  = document.getElementById('main-menu-list'); // wp_nav_menu が出す <ul id="main-menu-list">

  if (!mobileNav || !mainMenuNav || !mainMenuUL) return; // モバイルだけ対象

  /* ========== 1) メニュー全体の開閉 ========== */
/*if (menuToggle) {
    menuToggle.addEventListener('click', function (e) {
      e.preventDefault();
      mainMenuNav.classList.toggle('open');
      this.classList.toggle('fa-bars');
      this.classList.toggle('fa-times');
    });
  }

  /* ========== 2) サブメニュー用トグルを自動挿入 ========== */
/*const injectToggles = (rootUL) => {
    rootUL.querySelectorAll('li.menu-item-has-children').forEach(li => {
      if (li.querySelector(':scope > button.submenu-toggle')) return; // 二重挿入防止
      const a = li.querySelector(':scope > a');
      const sub = li.querySelector(':scope > ul.sub-menu');
      if (!a || !sub) return;

      // 初期は閉じる
      sub.hidden = true;

      // トグルボタン
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'submenu-toggle';
      btn.setAttribute('aria-expanded', 'false');
      btn.setAttribute('aria-label', 'サブメニューを開閉');
      btn.innerHTML = '<span class="submenu-toggle__icon" aria-hidden="true"></span>';

      // 親リンクの後ろに挿入
      a.after(btn);
    });
  };
  injectToggles(mainMenuUL);

  /* ========== 3) 同階層の兄弟を閉じるヘルパー ========== */
/*const closeSiblings = (li) => {
    const parentUL = li.parentElement;
    if (!parentUL) return;
    parentUL.querySelectorAll(':scope > li.open').forEach(sib => {
      if (sib !== li) {
        sib.classList.remove('open');
        const sibBtn = sib.querySelector(':scope > button.submenu-toggle');
        const sibSub = sib.querySelector(':scope > ul.sub-menu');
        if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
        if (sibSub) sibSub.hidden = true;
      }
    });
  };

  /* ========== 4) クリック開閉（孫までOK：イベント委譲、モバイル領域に限定） ========== */
/*mobileNav.addEventListener('click', function (e) {
    const btn = e.target.closest('button.submenu-toggle');
    if (!btn) return;

    const li  = btn.closest('li.menu-item-has-children');
    const sub = li && li.querySelector(':scope > ul.sub-menu');
    if (!li || !sub) return;

    // アコーディオン：同階層の兄弟を閉じる
    closeSiblings(li);

    // 自身の開閉
    const willOpen = !li.classList.contains('open');
    li.classList.toggle('open', willOpen);
    btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    sub.hidden = !willOpen;
  }, { passive: true });

  /* ========== 5) 検索フォームの開閉（そのまま使用） ========== */
/*const searchToggle = document.getElementById("search-toggle"); // 🔍
  const searchClose  = document.getElementById("search-close");  // ❌
  const searchForm   = document.getElementById("searchform-40");
  if (searchToggle && searchClose && searchForm) {
    searchToggle.addEventListener("click", function () {
      searchForm.style.display = "block";
      searchToggle.style.display = "none";
      searchClose.style.display = "inline-block";
      const input = searchForm.querySelector("input[type='search']");
      if (input) input.focus();
    });
    searchClose.addEventListener("click", function () {
      searchForm.style.display = "none";
      searchToggle.style.display = "inline-block";
      searchClose.style.display = "none";
    });
  }
});*/
// ✅ submit（委譲）

/* legacy jquery submit/pager removed (use GlobalSearchModule) */
