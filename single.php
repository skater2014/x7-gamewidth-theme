<?php

/****************************************
    single.php
    個別記事ページを表示するための
    テンプレートファイルです。
    カスタマイズした single.php です。
    （CHAPTER 17）
 *****************************************/
?>



<?php get_header(); ?>




<div id="main" class="border-line">
    <div id="breadcrumbs">
        <?php //breadcrumb1();
        ?>
    </div>

    <?php if (have_posts()) :
        /** WordPress ループ（メインループ） */
        while (have_posts()) : the_post();
            /** 繰り返し処理開始 */ ?>

            <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <?php
                // 初期値
                $back_url  = home_url('/');
            $back_text = 'Back to List';

            // カテゴリで戻るリンクを分岐
            if (has_category('genshin-impact')) {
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
                    <svg class="icon icon-clock">
                        <use xlink:href="#icon-clock">
                            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>
                        </use>
                    </svg>
                    <svg class="icon icon-price-tags">
                        <use xlink:href="#icon-price-tags">
                            <span class="category"><!--Category--><?php the_category(', ') ?></span>
                        </use>
                    </svg>
                    <span class="sidebar-comment-num">
                        <?php
                    $comment_icon = '<i class="far fa-comments"></i>';
            comments_popup_link("$comment_icon : 0", "$comment_icon : 1", "$comment_icon : %");
            ?>
                    </span>
                </p>


                <?php
                // まず本文（ブロックエディターのコンテンツ）を表示
                the_content();

            $table1 = gwc_render_table(get_the_ID(), '');
            if (is_string($table1) && trim($table1) !== '') {
                echo $table1;
            }

            $table2 = gwc_render_table(get_the_ID(), 'New-');
            if (is_string($table2) && trim($table2) !== '') {
                echo $table2;
            }

            ?>





                <?php //display_fields_table(get_post(), 2);
            ?>





                <?php
            // カスタムフィールドの値を取得
            //$custom_field_value = get_post_meta(get_the_ID(), 'custom_field_name', true);

            ?>

                <?php
            //require_once get_template_directory() . '/inc/templates/function-table.php';
            ?>


                <div id="calendar"></div>

                <!-- モーダル -->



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

            </div>

            <!--new pager-->
            <?php require get_template_directory() . '/pager_genshin_build.php'; ?>
            <?php //require get_template_directory() . '/pager.php';
            ?>

            <!--end new pager--><ins class="adsbygoogle"
                style="display:block; text-align:center;"
                data-ad-layout="in-article"
                data-ad-format="fluid"
                data-ad-client="ca-pub-9458790149381361"
                data-ad-slot="8249786808"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>

            <?php
            /** 関連記事の表示 */
            // カテゴリーIDの取得
            $categories  = get_the_category($post->ID);
            $category_ID = array();
            foreach ($categories as $category) {
                $category_ID[] = $category->cat_ID;
            }

            // WP_Query の作成
            $args = array(
                'post__not_in'      => array($post->ID),
                'category__in'      => $category_ID,
                'posts_per_page'    => 3,
                'orderby'           => 'rand',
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
                                            <span class="category"><?php the_category(', '); ?></span>

                                            <span class="sidebar-comment-num">
                                                <?php $comment_icon = '<i class="far fa-comments"></i>';
                            comments_popup_link("$comment_icon : 0", "$comment_icon : 1", "$comment_icon : %");
                            ?>
                                            </span>
                                        </p>


                                        <!-- サムネイルと抜粋を横並びに -->
                                        <div class="thumb-excerpt-wrapper">

                                            <!-- サムネイル or 動画 -->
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
/** メインループの繰り返し処理ここまで */ else : ?>
        <div class="post">
            <h2>記事はありません</h2>
            <p>お探しの記事は見つかりませんでした。</p>
        </div>
    <?php endif;
/** メインループここまで */ ?>
</div><!-- /main -->
<?php
// tekken genshin ブログ記事別・カテゴリー でサイドバー表示 分岐
?>

<!--sidebar-->
<div id="single">
    <div id="sidebar" class="clearfix">
        <?php get_sidebar(); ?>
    </div>
</div>
<!--/sidebar-->



<!--スクリプトの表示-->
<?php get_footer('home1'); ?>