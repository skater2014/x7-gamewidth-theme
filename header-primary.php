<?php
/****************************************
  header.php
  Webサイトのヘッダー部分を表示するための
  テンプレートファイルです。
  header.php のコードについては、
  CHAPTER 8 で詳しく説明しています。
*****************************************/
?>
<!DOCTYPE html>
<html lang='ja'>
<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-WJJFJFX');
    </script>
    <!-- End Google Tag Manager -->
    
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <title>
        <?php if ( ! is_front_page() ) { wp_title( '::', true, 'right' ); }
        bloginfo( 'name' ); ?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.ico" />

    <!-- Vimeo CDN 読み込み -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/lite-vimeo-embed/+esm"></script>


    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<div class="color-mode">
    <input id="btn-mode" type="checkbox">Dark Mode</label>
    <label for="btn-mode" class="btn-switch"></label>
</div>

<!--Start Wrapper-->
<div class="wrapper">
    <header id="head">
        <nav class="navbar navbar-expand-lg navbar-dark header-menu">
            <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <span><?php bloginfo( 'name' ); ?></span><i class="fas fa-home"></i>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="menu" class="collapse navbar-collapse">
                <?php
                wp_nav_menu( array(
                    'menu'            => 'global-navigation',
                    'theme_location'  => 'global-navigation',
                    'items_wrap'      => '<ul id="%1$s" class="%2$s navbar-nav">%3$s</ul>',
                    'depth'           => 4,
                    'container'       => 'false',
                    'container_class' => 'collapse navbar-collapse',
                    'container_id'    => 'bs-example-navbar-collapse-1',
                    'menu_class'      => 'navbar-nav',
                    'fallback_cb'     => 'WP_Bootstrap_Navwalker::fallback',
                    'walker'          => new WP_Bootstrap_Navwalker(),
                    //'walker'          => new Custom_WP_Nav_Walker(), // ここで新しいカスタムウォーカーを指定

                ));
                ?>
                <div class="foot-socials">
                    <ul>
                        <?php
                        $socials = array('twitter','facebook','google-plus','instagram','pinterest','vimeo','youtube','linkedin');
                        $iconSize = 24;

                        for ($i = 0; $i < count($socials); $i++) {
                            $url = '';
                            $s = $socials[$i];
                            $url = dess_setting('dess_'.$s);

                            if ($url != '') {
                                $iconUrl = esc_url( get_stylesheet_directory_uri() ) . '/images/' . $s . '-icon.png';
                                $iconHtml = '<img src="' . $iconUrl . '" alt="' . $s . '" width="' . $iconSize . '" height="' . $iconSize . '" />';
                                echo '<li><a target="_blank" href="' . $url . '">' . $iconHtml . '</a></li>';
                            }
                        }
                        ?>
                    </ul>
                </div><!-- foot-socials -->
            </div>



        </nav>

        <?php if ( is_home() || is_page() || is_single() || is_category() || is_tag() || is_search('') || is_404() ) : ?>
            <?php breadcrumb1(); ?>
        <?php endif; ?>

        <aside class="header-aside">
            <div class="header-aside-inner"> <span id="touch-menu" class="mobile-menu"><span></span></span>
                <div class="social-icons">
                    <?php
                    $socialIcons = array('twitter', 'facebook', 'google', 'instagram', 'pinterest', 'vimeo', 'youtube', 'linkedin');
                    foreach ($socialIcons as $socialIcon) {
                        $value = get_theme_mod('footer_' . $socialIcon);
                        if ($value !== '') {
                            echo '<a href="' . esc_url($value) . '" target="_blank" class="ta-' . $socialIcon . ' ta-icon">' . ucfirst($socialIcon) . '</a>';
                        }
                    }
                    ?>
                </div>
            </div>
        </aside>

        <div class="sidebar-navigation">
            <?php
            wp_nav_menu(
                array(
                    'theme_location'  => 'side-menu',
                    'menu'            => 'side-menu',
                    'container'       => 'div',
                    'container_class' => 'menu-{menu slug}-container',
                    'container_id'    => '',
                    'menu_class'      => 'navbar-nav mr-auto',
                    'menu_id'         => '',
                    'echo'            => true,
                    'fallback_cb'     => 'WP_Bootstrap_Navwalker::fallback',
                    'before'          => '',
                    'after'           => '',
                    'link_before'     => '',
                    'link_after'      => '',
                    'items_wrap'      => '<ul>%3$s</ul>',
                    'depth'           => '1. dropdown menu use',
                    'walker'          => new WP_Bootstrap_Navwalker(),
                )
            );
            ?>


        </div>


    </header>

    <?php // Swiper 読み込み ?>
        <?php
        // 現在のページのスラッグを取得
        $page_slug = get_post_field('post_name', get_post());

        // 条件: ギャラリーページまたは genshin-impact-characters ページテンプレートの場合
        if ($page_slug == 'gallary' || is_page_template('genshin-impact-characters.php')) :
            // ギャラリーページと genshin-impact-characters ページテンプレートで Swiper 利用するコード
            require get_template_directory() . '/inc/functions/swiper-slider.php';
        endif;
        ?>


        <?php // Home Slider 読み込み ?>
<?php
// get_header('home'); // Slick navi
get_header(''); // Regular Menu Bootstrap navi

$slide_ids = array();

if (is_home() || is_page('home') || is_page('blog') || is_single() || is_post_type_archive('genshin_updated')) {
    // ホームページや特定のページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/home-slider.php';
} elseif (is_page('genshin-impact')) {
    // Genshin Impact ページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/category-slider-genshin.php';
} elseif (is_page('tekken7')) {
    // Tekken 7 ページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/category-slider-tekken7.php';
} elseif (is_category('genshin-impact')) {
    // Genshin Impact カテゴリーページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/category-slider-genshin.php';
} elseif (is_category('tekken7')) {
    // Tekken 7 カテゴリーページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/category-slider-tekken7.php';
} elseif (is_tag()) {
    // タグページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/home-slider.php';
} elseif (is_search()) {
    // 検索結果ページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/home-slider.php';
} elseif (is_404()) {
    // 404ページの場合に読み込むスライダー
    require get_template_directory() . '/inc/functions/home-slider.php';
}

// get_footer('home1');
?>






        <?php // Searchform 読み込み ?>
        <?php
        if ( is_page('blog') || is_page('genshin_updated') || is_post_type_archive('genshin_updated') || is_page('tekken7') || is_page('genshin-impact') || is_single() || is_category() || is_tag() || is_search() || is_404() || is_tax() ) {
            get_template_part('searchform');
        }
        ?>



<?php
    // スライダーを表示するテンプレートパーツを読み込む
    get_template_part('slick-vertical-slider');
?>