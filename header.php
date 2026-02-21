<?php

/****************************************
  header.php test　test
 *****************************************/
?>
<!DOCTYPE html>
<html lang='ja' data-theme="light">

<head>

  <script>
    (function() {
      try {
        var saved = localStorage.getItem("darkMode");
        var isDark = (saved === "true");
        var root = document.documentElement;

        // 新方式（ちらつき防止・推奨）
        root.dataset.theme = isDark ? "dark" : "light";

        // 旧方式（既存CSS互換）
        root.classList.toggle("dark-theme", isDark);
        root.classList.toggle("light-theme", !isDark);
      } catch (e) {}
    })();
  </script>




  <?php if (!is_user_logged_in()) : ?>
    <!-- 非ログインユーザーのみ GTM 発火 -->
    <script>
      (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
          'gtm.start': new Date().getTime(),
          event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s),
          dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'GTM-WJJFJFX');
    </script>
  <?php endif; ?>
  <!-- End Google Tag Manager -->

  <!-- One Signal -->
  <script>
    window.OneSignalDeferred = window.OneSignalDeferred || [];
    OneSignalDeferred.push(function(OneSignal) {
      OneSignal.init({
        appId: "a5c5c86a-9cd9-4c84-baac-54e0e8dce745"
      });
    });
  </script>
  <!-- End One Signal -->

  <meta charset="<?php bloginfo('charset'); ?>">
  <title><?php if (!is_front_page()) {
            wp_title('::', true, 'right');
          }
          bloginfo('name'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Vimeo CDN -->
  <script type="module" src="https://cdn.jsdelivr.net/npm/lite-vimeo-embed/+esm"></script>

  <?php wp_head(); ?>


</head>

<body <?php body_class(); ?>>

  <?php if (function_exists('wp_body_open')) wp_body_open(); ?>

  <?php
  /**
   * Ad Rails output (left / right)
   * ------------------------------------------------------------
   * 表示条件: gw_should_show_ad_rails() が true のときのみ出力
   * 配置    : <body> 直下に吐き、CSS で position:fixed（viewport基準）
   * 中身    : 外観 › ウィジェットの "Ad Rail Left/Right" を表示
   *
   * 位置計算（CSS カスタムプロパティ側）
   *   LEFT  = 50% - content_w/2 - rail_gap - rail_w
   *   RIGHT = 50% + content_w/2 + rail_gap
   *   TOP   = fixedbar_h + site_nav_h + 余白
   * 50% はビューポート中央。content_w は中央寄せの本文幅。
   */
  if (function_exists('gw_should_show_ad_rails') && gw_should_show_ad_rails()) :
  ?>
    <?php /* Left ad rail (widget area) — not rendered to HTML */ ?>
    <div class="ad-rail ad-rail--left">
      <?php if (! dynamic_sidebar('ad-rail-left') && current_user_can('edit_theme_options')) : ?>
        <div class="ad-rail__slot ad-rail__slot--left">Set "Ad Rail Left" widget</div>
      <?php endif; ?>
    </div>

    <?php /* Right ad rail (widget area) — not rendered to HTML */ ?>
    <div class="ad-rail ad-rail--right">
      <?php if (! dynamic_sidebar('ad-rail-right') && current_user_can('edit_theme_options')) : ?>
        <div class="ad-rail__slot ad-rail__slot--right">Set "Ad Rail Right" widget</div>
      <?php endif; ?>
    </div>
  <?php endif; ?>


  <!--Start Header Wrapper-->
  <div class="header-wrapper">

    <!-- ▼ 固定DIV：タッチ／SNS／ダークモードを横並び（中央1200px） -->
    <div id="top-fixed-bar" class="top-fixed-bar" role="banner" aria-label="Quick actions">
      <div class="inner">
        <!-- これに置換：子要素 .tm-bar が必須。mobile-menu は外す（衝突回避） -->
        <span id="touch-menu" class="tm-burger" aria-label="Open menu" role="button" aria-expanded="false" aria-controls="sidebar-nav" tabindex="0">
          <span class="tm-bar" aria-hidden="true"></span>
        </span>





        <!-- 中央：SNS -->
        <div class="social-icons" aria-label="Social links">
          <?php
          $socialIcons = array('twitter', 'facebook', 'google', 'instagram', 'pinterest', 'vimeo', 'youtube', 'linkedin', 'discord');
          foreach ($socialIcons as $socialIcon) {
            $link = get_theme_mod('footer_' . $socialIcon);
            if ($link) {
              $symbolId = 'icon-' . $socialIcon;
              echo '<a href="' . esc_url($link) . '" target="_blank" class="icon icon-' . esc_attr($socialIcon) . '" aria-label="' . esc_attr($socialIcon) . '">';
              echo '<svg aria-hidden="true"><use xlink:href="#' . esc_attr($symbolId) . '"></use></svg>';
              echo '</a>';
            }
          }
          ?>
        </div>

        <!-- 右：ダークモード -->
        <div class="color-mode">
          <span class="mode-label">Dark</span>
          <input id="btn-mode" type="checkbox" aria-label="Dark Mode toggle">
          <label for="btn-mode" class="btn-switch"></label>
        </div>
      </div>
    </div>
    <!-- ▲ 固定DIV -->

    <header id="head">
      <!-- カスタロゴ -->
      <div class="logo-container">
        <div class="customizer-logo">
          <?php
          $categories = get_the_category();
          $category_slugs = array();
          if ($categories) {
            foreach ($categories as $category) {
              $category_slugs[] = $category->slug;
            }
          }
          $page_slug = get_post_field('post_name', get_post());
          $is_front_page = is_front_page();

          $logo_url = '';
          $logo_link = '';
          $logo_width = 100;
          $logo_height = 100;

          if (!$is_front_page && (in_array('genshin-impact', $category_slugs, true) || (strpos((string)$page_slug, 'genshin-impact') !== false))) {
            $logo_url    = get_theme_mod('dess_logo_genshin', '');
            $logo_link   = get_theme_mod('logo_link_genshin_select', '');
            $logo_width  = get_theme_mod('logo_width_genshin', 100);
            $logo_height = get_theme_mod('logo_height_genshin', 100);
          } elseif (!$is_front_page && (in_array('tekken7', $category_slugs, true) || (strpos((string)$page_slug, 'tekken7') !== false))) {
            $logo_url    = get_theme_mod('dess_logo_tekken7', '');
            $logo_link   = get_theme_mod('logo_link_tekken7_select', '');
            $logo_width  = get_theme_mod('logo_width_tekken7', 100);
            $logo_height = get_theme_mod('logo_height_tekken7', 100);
          }

          if (!empty($logo_url)) {
            if (!empty($logo_link)) echo '<a href="' . esc_url($logo_link) . '">';
            echo '<img src="' . esc_url($logo_url) . '" alt="Logo" width="' . esc_attr($logo_width) . '" height="' . esc_attr($logo_height) . '">';
            if (!empty($logo_link)) echo '</a>';
          }
          ?>
        </div>

        <!-- 管理ページ用ロゴ -->
        <div class="management-logo">
          <?php
          $logo_url  = esc_url(get_option('my-original-menu-url'));
          $width     = esc_attr(get_option('my-original-menu-width'));
          $height    = esc_attr(get_option('my-original-menu-height'));
          $text_logo = esc_attr(get_option('my-original-menu-text-logo'));
          $font_size = esc_attr(get_option('my-original-menu-font-size', '16'));
          $font_color = esc_attr(get_option('my-original-menu-font-color'));
          $link_url  = esc_url(get_option('my-original-menu-link-url'));
          $font_weight = esc_attr(get_option('my-original-menu-font-weight', 'normal'));
          $font_family = get_option('my-original-menu-font-family');
          $border_color = esc_attr(get_option('my-original-menu-border-color', 'transparent'));
          $background_color = esc_attr(get_option('my-original-menu-background-color'));

          $style = '';
          if ($text_logo) $style .= 'background-color:' . $background_color . ';';
          if ($border_color) $style .= 'border:2px solid ' . $border_color . ';';
          $style .= 'font-weight:' . $font_weight . ';font-family:' . $font_family . ';';

          if ($logo_url && $link_url) {
            echo '<a href="' . $link_url . '"><img src="' . $logo_url . '" alt="logo" style="width:' . $width . 'px;height:' . $height . 'px;"></a>';
          } elseif (!empty($text_logo) && $link_url) {
            echo '<a href="' . $link_url . '" style="font-size:' . $font_size . 'px;color:' . $font_color . ';' . $style . 'height:' . $height . 'px;">' . $text_logo . '</a>';
          }
          ?>
        </div>
      </div>
      <!--/カスタロゴ -->

      <!-- サイドメニュー（消さない / モバイルでドロワー） -->
      <div class="sidebar-navigation drawer">
        <?php
        if (is_active_sidebar('custom-widget-area')) {
          dynamic_sidebar('custom-widget-area');
        }
        if (function_exists('my_custom_menu')) {
          my_custom_menu();
        }
        ?>
      </div>

      <div class="top-header">
        <?php
        if (is_home() || is_page() || is_single() || is_category() || is_tag() || is_search() || is_404()) {
          if (function_exists('breadcrumb1')) echo breadcrumb1();
        } elseif (is_post_type_archive() || is_tax()) {
          if (function_exists('breadcrumb2')) echo breadcrumb2();
        } else {
          if (function_exists('breadcrumb2')) echo breadcrumb2();
        }
        ?>

        <div class="search-form-container">
          <?php
          if (!is_front_page()) {
            if (is_page('about')) {
              include(get_template_directory() . '/searchform10.php');
            } else {
              include(get_template_directory() . '/searchform20.php');
            }
          }
          ?>
        </div>
      </div>
      <!-- ▲ PCナビ -->
      <nav id="site-nav" class="site-nav">
        <div class="nav-inner">
          <!-- サイト名をメニューの中に -->
          <ul id="primary-menu" class="menu">
            <li class="menu-item site-brand">
              <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
              </a>
            </li>

            <?php
            /**
             * PCナビ出力（ここだけで切替）
             * - 通常：global-navigation（既存のメガメニュー/階層あり）
             * - Portfolioテンプレ：portfolio-navigation（#pf-xxx のアンカー中心、階層なし想定）
             *
             * 注意：
             * - items_wrap => '%3$s' なので <ul> は出さず <li> だけ返す（外側ULはこのheader.php）
             * - fallback_cb => false で「未割当のときにページ一覧が勝手に出る」事故を防ぐ
             */

            // Portfolioテンプレ判定（あなたのテンプレファイル名）
            $is_portfolio = is_page_template('page-portfolio-flutter.php');

            // 表示するロケーションを切替
            $loc = $is_portfolio ? 'portfolio-navigation' : 'global-navigation';

            // 共通オプション
            $args = array(
              'theme_location' => $loc,
              'container'      => false,
              'items_wrap'     => '%3$s', // <ul>は出さない（外側ULを使う）
              'depth'          => $is_portfolio ? 1 : 3,
              'fallback_cb'    => false,
            );

            // MegaMenu Walker は「通常ページだけ」使う（Portfolioはアンカー用で不要）
            if (!$is_portfolio && class_exists('Custom_Mega_Menu_Walker')) {
              $args['walker'] = new Custom_Mega_Menu_Walker();
            }

            wp_nav_menu($args);
            ?>
          </ul>
        </div>
      </nav>
      <!-- ▲ PCナビ -->




      <?php if (false): ?>
        <!--▼ モバイル専用ナビ-->
        <div id="mobile-nav" class="mobile-nav clear-fix">
          <div class="mobile-nav__inner boxed-wrapper">

            <!-- 左: サイドバー開閉 -->
            <!--<div class="mobile-nav__sidebar">
      <div class="mobile-nav__toggle" id="sidebar-toggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>-->

            <!-- 中央: メニューボタン -->
            <div class="mobile-nav__menu-btn">
              <i class="fa fa-bars" id="menu-toggle"></i>
            </div>

            <!-- 右: 検索 -->
            <div class="mobile-nav__icons">
              <div class="mobile-nav__search">
                <i class="fa fa-search" id="search-toggle"></i>
                <i class="fa fa-times" id="search-close" style="display:none;"></i>
              </div>
            </div>
          </div>

          <!-- 検索フォーム -->
          <?php get_template_part('searchform', '40'); ?>

          <!-- メインメニュー -->
          <nav class="mobile-nav__menu main-menu-container" id="main-menu">
            <?php
            wp_nav_menu(array(
              'theme_location' => 'global-navigation',
              'container'      => false,
              'menu_id'        => 'main-menu-list',
              'menu_class'     => '',
              'depth'          => 3,
            ));
            ?>
          </nav>

          <!-- サブ用メニュー -->
          <nav class="mobile-nav__submenu mobile-menu-container" id="sub-menu"></nav>
        </div>
        <!--▲ モバイル専用ナビ-->
      <?php endif; ?>


      <?php
      // スライダー系
      $page_slug = get_post_field('post_name', get_post());
      if ($page_slug == 'tekken-gallery' || is_page_template('page-tekken7-character.php') || is_page_template('genshin-impact-characters.php')) {
        echo '<div class="home-view">';
        require get_template_directory() . '/inc/functions/swiper-slider.php';
        echo '</div>';
      }

      if (is_front_page() || is_page('home') || is_page('blog')) {
        require get_template_directory() . '/inc/functions/home-slider.php';
      } elseif (is_page('genshin-impact')) {
        require get_template_directory() . '/inc/functions/category-slider-genshin.php';
      } elseif (is_page('tekken7')) {
        require get_template_directory() . '/inc/functions/category-slider-tekken7.php';
      } elseif (is_category('genshin-impact')) {
        require get_template_directory() . '/inc/functions/category-slider-genshin.php';
      } elseif (is_post_type_archive('genshin_updated')) {
        require get_template_directory() . '/inc/functions/category-slider-genshin_updated.php';
      } elseif (is_tag() || is_search() || is_404()) {
        require get_template_directory() . '/inc/functions/home-slider.php';
      }
      ?>
    </header>

    <?php
    if (is_admin()) return;

    // ✅ どのフィードを出すか
    $gw_breaking = null;

    // 1) カテゴリページは “実際のTerm” から判定（これが最強）
    if (is_category()) {
      $term = get_queried_object(); // WP_Term
      if ($term instanceof WP_Term && $term->taxonomy === 'category') {
        if ($term->slug === 'genshin-impact') {
          $gw_breaking = ['post_type' => 'post', 'cat_slug' => 'genshin-impact'];
        } elseif ($term->slug === 'tekken7') {
          $gw_breaking = ['post_type' => 'post', 'cat_slug' => 'tekken7'];
        } elseif ($term->slug === 'genshin-updated') {
          $gw_breaking = ['post_type' => 'genshin_updated', 'cat_slug' => ''];
        } elseif ($term->slug === 'genshin-updated-jp') {
          $gw_breaking = ['post_type' => 'genshin_updated_jp', 'cat_slug' => ''];
        }
      }
    }

    // 2) CPTアーカイブ
    if (!$gw_breaking && is_post_type_archive('genshin_updated')) {
      $gw_breaking = ['post_type' => 'genshin_updated', 'cat_slug' => ''];
    }
    if (!$gw_breaking && is_post_type_archive('genshin_updated_jp')) {
      $gw_breaking = ['post_type' => 'genshin_updated_jp', 'cat_slug' => ''];
    }

    // 3) 固定ページ（必要なら）
    if (!$gw_breaking && is_page('genshin-impact')) {
      $gw_breaking = ['post_type' => 'post', 'cat_slug' => 'genshin-impact'];
    }
    if (!$gw_breaking && is_page('tekken7')) {
      $gw_breaking = ['post_type' => 'post', 'cat_slug' => 'tekken7'];
    }

    // ✅ 決まった時だけ出す
    if ($gw_breaking) {
      set_query_var('gw_breaking', $gw_breaking);
      get_template_part('inc/functions/swipwe-vertical-slider');
    }
    ?>


  </div> <!-- /.header-wrapper -->

  <?php
  // 付与するクラス（初期は空）
  $extra_class = '';

  // 1) 「genshin-impact」カテゴリ・アーカイブは付けない
  if (is_category('genshin-impact')) {
    $extra_class = '';
  }
  // 2) TOP（front/home） → 付ける
  elseif (is_front_page() || is_home()) {
    $extra_class = 'page-wrapper-block';
  }
  // 3) 404 → 付けない（★以前の「必ず付ける」は削除）
  elseif (is_404()) {
    $extra_class = '';
  }
  // 4) 固定ページだけ対象にして判定する
  elseif (is_page()) {
    $obj_id = get_queried_object_id();
    $slug   = get_post_field('post_name', $obj_id);

    // 常に付けたい固定ページ
    $pages_need_class = array(
      'genshin-impact-characters',
      'genshin-impact-farming',
      'genshin-impact-weapons',
      'genshin-impact-tierlist-page',
    );

    // 「-best-build」で終わる or 上記ページなら付ける
    if (preg_match('/-best-build$/i', $slug) || in_array($slug, $pages_need_class, true)) {
      $extra_class = 'page-wrapper-block';
    }
  }

  /* --- 最終ガード：404 なら page-wrapper-block を必ず外す --- */
  if (is_404()) {
    $extra_class = '';
  }
  ?>


  <div class="gw-adbar gw-adbar--fullbleed gw-adbar--framed" aria-label="Advertisement">
    <div class="gw-adbar__inner">
      <!-- タイトル（重ねず、必ず <ins> の外側に） -->
      <div class="gw-adbar__title">
        <span class="gw-adbar__badge">広告</span>
        <span class="gw-adbar__sub">Sponsored</span>
      </div>

      <!-- AdSense レスポンシブ --><ins class="adsbygoogle"
        style="display:block"
        data-ad-client="ca-pub-9458790149381361"
        data-ad-slot="7631867338"
        data-ad-format="auto"
        data-full-width-responsive="true"></ins>
      <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
      </script>

      <!-- 任意の注記 -->
      <!-- <p class="gw-adbar__note">広告収益はサイト運営に充てられます。</p> -->
    </div>
  </div>




  <div class="page-wrapper<?php echo $extra_class ? ' ' . esc_attr($extra_class) : ''; ?>">