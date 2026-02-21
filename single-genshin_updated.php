<?php
/*
 * Template Name: Genshin Update News
 * Template Post Type: genshin_updated
 * WordPressでは、新しい投稿タイプやタクソノミーを追加した際には、パーマリンクの再構築 設定の管理画面でパーマリンクをpost名でボタンを押す必要なことがあります。
 */
?>

<?php get_header(); ?>



<!-- ぱんくずリストの追加 -->
<div id="breadcrumbs">
    <?php //breadcrumb2(); // カスタム投稿用のパンくず読み込み 
    ?>
</div>

<div id="main">

    <?php if (have_posts()) :
        /** WordPress ループ（メインループ） */
        while (have_posts()) : the_post();
            /** 繰り返し処理開始 */ ?>

            <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>


                <?php
                // デフォルト
                $back_url  = home_url('/');
                $back_text = 'Back to List';

                // 現在の投稿タイプ取得
                $post_type = get_post_type();

                // genshin_updated（英/日どちらか使ってるなら必要に応じて配列で）
                if ($post_type === 'genshin_updated') {
                    $back_url  = get_post_type_archive_link('genshin_updated');
                    $back_text = 'Genshin Updates';
                }
                // ※日本語版など別スラッグがあるなら追加
                elseif ($post_type === 'genshin_updated_jp') {
                    $back_url  = get_post_type_archive_link('genshin_updated_jp');
                    $back_text = '原神アップデート一覧';
                }
                // それ以外（保険でカテゴリに戻したい場合のフォールバック。不要なら消してOK）
                elseif (has_category('genshin-impact')) {
                    $back_url  = home_url('/genshin-impact');
                    $back_text = 'Genshin Impact List';
                } elseif (has_category('tekken7')) {
                    $back_url  = home_url('/tekken7');
                    $back_text = 'Tekken7 List';
                }

                // 管理画面で選択された日本語記事IDを取得
                $japanese_post_id = get_post_meta(get_the_ID(), '_japanese_link_post_id', true);
                ?>

                <!-- 戻るリンク＆日本語リンク -->
                <div class="back-link">
                    <a href="<?php echo esc_url($back_url); ?>" class="back-btn">
                        <svg class="icon icon-arrow-left2">
                            <use xlink:href="#icon-arrow-left2"></use>
                        </svg>
                        <span><?php echo esc_html($back_text); ?></span>
                    </a>

                    <?php if ($japanese_post_id) : ?>
                        <a href="<?php echo esc_url(get_permalink($japanese_post_id)); ?>" class="jp-link-btn">
                            日本語で読む
                        </a>
                    <?php endif; ?>
                </div>


                <h1 class="post-title"><?php the_title(); ?></h1> <!-- ✅ H1単独、リンクなし -->
                <p class="post-meta">
                    <!-- 投稿日 -->
                    <span class="meta-item">
                        <svg class="icon icon-clock">
                            <use xlink:href="#icon-clock"></use>
                        </svg>
                        <span class="post-date"><?php the_time(get_option('date_format')); ?></span>
                    </span>

                    <!-- タクソノミー表示 -->
                    <span class="meta-item">
                        <svg class="icon icon-price-tags">
                            <use xlink:href="#icon-price-tags"></use>
                        </svg>
                        <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>
                    </span>

                    <!-- コメント数 -->
                    <span class="sidebar-comment-num">
                        <?php comments_popup_link('<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %'); ?>
                    </span>
                </p>




                <?php
                // まず本文（ブロックエディターのコンテンツ）を表示
                the_content();

                // 1つ目のテーブル
                $table1 = gwc_render_table(get_the_ID(), '');
                if (!empty(trim($table1))) {
                    echo $table1;
                }

                // 2つ目のテーブル
                $table2 = gwc_render_table(get_the_ID(), 'New-');
                if (!empty(trim($table2))) {
                    echo $table2;
                }
                ?>






                <div id="calendar"></div>

                <div class="gantt-wrapper">
                    <?php echo do_shortcode('[gw_gantt]'); ?>
                </div>


                <?php
                // カスタムフィールド '_slider_images' の値を取得
                $slider_images = get_post_meta(get_the_ID(), '_slider_images', true);

                // デバッグ用：取得した値をログに出力
                // var_dump($slider_images);
                // error_log(json_encode($slider_images));
                ?>

                <?php
                // メタボックスからのカスタムフィールドの情報 '_slider_images' の値が配列であれば、スライダーを表示
                if (!empty($slider_images) && is_array($slider_images)) :
                ?>
                    <h5>Genshin Impact Gallery</h5><!--見出しの下にスライダー-->

                    <?php
                    // 関数で画像スライダーを表示する（function.php に記載）
                    if (function_exists('display_slider_images')) {
                        display_slider_images();
                    }
                    ?>
                <?php endif; ?>
                <?php
                // ACF カスタムフィールドが空でない場合にタイトルを表示
                $recent_activity_title = get_field('Recent Activity Title');
                if (!empty($recent_activity_title)) :
                ?>
                    <h5><?php echo esc_html($recent_activity_title); ?></h5>
                <?php endif; ?>
                <?php
                // ギャラリーを表示するためのコード
                if (
                    get_field('gallery-image-01') || get_field('gallery-image-02') || get_field('gallery-image-03') ||
                    get_field('gallery-image-04') || get_field('gallery-image-05') || get_field('gallery-image-06') ||
                    get_field('gallery-text-01') || get_field('gallery-text-02') || get_field('gallery-text-03') ||
                    get_field('gallery-text-04') || get_field('gallery-text-05') || get_field('gallery-text-06')
                ) :
                ?>
                    <div class="gallery-container">
                        <?php
                        // 各画像とテキストをループして表示
                        for ($i = 1; $i <= 6; $i++) {
                            $image = get_field('gallery-image-0' . $i);
                            $text = get_field('gallery-text-0' . $i);
                            if ($image) {
                                echo '<div class="gallery-item">';
                                echo '<img src="' . esc_url($image['url']) . '" alt="' . esc_attr($image['alt']) . '">';
                                if ($text) {
                                    echo '<p>' . esc_html($text) . '</p>';
                                }
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                <?php endif; ?>



                <!--new pager-->
                <?php require get_template_directory() . '/pager_genshin_build.php'; ?>
                <?php //require get_template_directory() . '/pager.php'; 
                ?>

                <!--end new pager-->

                <p class="footer-post-meta">
                    <?php the_tags('Tag : ', ', '); ?>
                    <span class="post-author">Author : <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a></span>
                </p>
            </div>

            <?php
            /** 関連記事の表示 - genshin_updated専用 */
            // 現在の記事のカスタムタクソノミーを取得
            $new_character_terms = wp_get_post_terms(get_the_ID(), 'new-character', array('fields' => 'slugs'));
            $news_terms          = wp_get_post_terms(get_the_ID(), 'news', array('fields' => 'slugs'));

            $args = array(
                'post_type'      => 'genshin_updated', // カスタム投稿タイプ限定
                'post__not_in'   => array(get_the_ID()),
                'posts_per_page' => 3,
                'orderby'        => 'rand',
                'tax_query'      => array(
                    'relation' => 'OR',
                    array(
                        'taxonomy' => 'new-character',
                        'field'    => 'slug',
                        'terms'    => $new_character_terms,
                    ),
                    array(
                        'taxonomy' => 'news',
                        'field'    => 'slug',
                        'terms'    => $news_terms,
                    ),
                ),
            );

            $my_query = new WP_Query($args);
            ?>

            <div class="related-posts">
                <div class="side-title">Related Post</div>

                <?php if ($my_query->have_posts()) : ?>
                    <ul id="related-posts">
                        <?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
                            <li class="related-item">
                                <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>

                                    <div class="content-box">

                                        <!-- タイトル -->
                                        <a href="<?php the_permalink(); ?>">
                                            <h2><?php the_title(); ?></h2>
                                        </a>

                                        <!-- 投稿メタ -->
                                        <p class="post-meta">
                                            <svg class="icon icon-clock">
                                                <use xlink:href="#icon-clock"></use>
                                            </svg>
                                            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>

                                            <svg class="icon icon-price-tags">
                                                <use xlink:href="#icon-price-tags"></use>
                                            </svg>
                                            <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>

                                            <span class="sidebar-comment-num">
                                                <?php comments_popup_link(
                                                    '<i class="far fa-comments"></i> : 0',
                                                    '<i class="far fa-comments"></i> : 1',
                                                    '<i class="far fa-comments"></i> : %'
                                                ); ?>
                                            </span>
                                        </p>

                                        <!-- サムネイルと抜粋を横並びに -->
                                        <div class="thumb-excerpt-wrapper">

                                            <!-- サムネイル or 動画 -->
                                            <div class="blog-thumbnail-box">
                                                <?php
                                                // NEWマーク
                                                $days  = 14;
                                                $now   = date_i18n('U');
                                                $entry = get_the_time('U');
                                                $term  = ($now - $entry) / 86400;
                                                if ($days > $term) {
                                                    echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
                                                }

                                                // 動画 or サムネイル画像
                                                $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
                                                $video_id = get_post_meta(get_the_ID(), 'page_video_id', true);

                                                if ($type === 'youtube' && $video_id) {
                                                    // YouTube → 再生のみ（リンクなし）
                                                    echo '<lite-youtube videoid="' . esc_attr($video_id) . '" style="max-width:100%;height:auto;"></lite-youtube>';
                                                } elseif ($type === 'vimeo' && $video_id) {
                                                    // Vimeo → 再生のみ（リンクなし）
                                                    echo '<lite-vimeo videoid="' . esc_attr($video_id) . '"><div class="ltv-playbtn"></div></lite-vimeo>';
                                                } else {
                                                    // 画像 → ページリンク
                                                    echo '<a href="' . get_the_permalink() . '">';
                                                    if (has_post_thumbnail()) {
                                                        $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), array(600, 600));
                                                        echo '<div class="blog-post-image" style="background-image:url(' . esc_url($thumb[0]) . ')"></div>';
                                                    } else {
                                                        $noimage = get_template_directory_uri() . '/images/noimage.gif';
                                                        echo '<div class="blog-post-image" style="background-image:url(' . esc_url($noimage) . ')"></div>';
                                                    }
                                                    echo '<div class="image-title-overlay"><h3 class="title-text">' . get_the_title() . '</h3></div>';
                                                    echo '</a>';
                                                }
                                                ?>
                                            </div>


                                            <!-- 抜粋 -->
                                            <div class="excerpt-box">
                                                <p><?php echo dess_get_excerpt(260); ?></p>
                                                <div class="more-link-wrapper">
                                                    <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">
                                                        Explore More &raquo;
                                                    </a>
                                                </div>
                                            </div>

                                        </div><!-- /.thumb-excerpt-wrapper -->

                                    </div><!-- /.content-box -->
                                </div><!-- /.custom-post-wrapper -->
                            </li>

                        <?php endwhile; ?>
                    </ul>
                <?php else : ?>
                    <p>関連する記事はありませんでした ...</p>
                <?php endif; ?>
            </div><!-- /related-posts -->
            <?php wp_reset_postdata(); ?><ins class="adsbygoogle"
                style="display:block"
                data-ad-format="fluid"
                data-ad-layout-key="-fd+4p+bc-bu-gm"
                data-ad-client="ca-pub-9458790149381361"
                data-ad-slot="3704037139"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>

        <?php comments_template();
            /** コメント欄の表示（CHAPTER 19） */

        endwhile;
        /** メインループの繰り返し処理ここまで */
    else : ?>
        <div class="post">
            <h2>記事はありません</h2>
            <p>お探しの記事は見つかりませんでした。</p>
        </div>
    <?php endif;
    /** メインループここまで */ ?>
</div><!-- /main -->

<!--sidebar-->
<div id="single">
    <div id="sidebar" class="clearfix">
        <?php get_sidebar(); ?>
    </div>
</div>
<!--/sidebar-->



<!--スクリプトの表示-->
<?php get_footer('home1'); ?>