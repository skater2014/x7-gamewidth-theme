<?php
/****************************************

archive-genshin_updated_jp.php
  アーカイブページを作成する際には、通常、index.php をコピー、カスタム投稿のスラッグに基づいたファイル名に変更するのが一般的です。
  例えば、カスタム投稿タイプが "genshin_update" の場合、archive-genshin_updated_jp.php という名前のファイルを作成すると、
  WordPressはそのファイルを "genshin_update" カスタム投稿タイプのアーカイブページとして認識します。
　作成したファイル内で、アーカイブの表示方法をカスタマイズできます。これには、ループや表示するコンテンツの制御、ぱんくずリストの追加などが含まれます。先ほど提供した archive-genshin_update.php の例もその一例です。
　アーカイブページを作成したら、WordPressはカスタム投稿タイプのアーカイブが存在する場合はそれを優先して表示します。存在しない場合は、通常の投稿やページのアーカイブが表示されます。
　カスタム投稿やタクソノミーを作成するのにパーマリンクの更新を行う。

*****************************************/
get_header();
?>
<br>
<div class="wrapper-lb1">
    <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
        <!--google ads--><ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article"
            data-ad-format="fluid" data-ad-client="ca-pub-9458790149381361" data-ad-slot="8249786808"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        <!--google ads end-->
    </div>
</div>

<!-- ぱんくずリストの追加 -->
<div id="breadcrumbs">
    <?php //breadcrumb2(); // カスタム投稿用のパンくず読み込み ?> 
</div>

<div id="main">
    <?php
    if ($wp_query->have_posts()) :
        while ($wp_query->have_posts()) : $wp_query->the_post();
    ?>
<div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>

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

        // 動画 or サムネイル画像（アーカイブと同じ処理）
        $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
        $video_id = get_post_meta(get_the_ID(), 'page_video_id', true);

        if ($type === 'youtube' && $video_id) {
            // YouTube → 直接再生
            echo '<lite-youtube videoid="' . esc_attr($video_id) . '" style="max-width:100%;height:auto;"></lite-youtube>';

        } elseif ($type === 'vimeo' && $video_id) {
            // Vimeo → 直接再生
            echo '<lite-vimeo videoid="' . esc_attr($video_id) . '"><div class="ltv-playbtn"></div></lite-vimeo>';

        } else {
            // 画像 → リンク付き
            echo '<a href="' . esc_url(get_the_permalink()) . '">';
            if (has_post_thumbnail()) {
                $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), array(600, 600));
                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($thumb[0]) . ');"></div>';
            } else {
                $noimage = get_template_directory_uri() . '/images/noimage.gif';
                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($noimage) . ');"></div>';
            }
            // オーバーレイタイトルは画像の時だけ
            echo '<div class="image-title-overlay"><span>' . get_the_title() . '</span></div>';
            echo '</a>';
        }
        ?>
        </div>



    <!-- 右カラム（テキスト全て） -->
    <div class="content-box1">
        <!-- タイトル -->
        <h2 class="post-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <!-- メタ情報 -->
        <p class="post-meta">
            <svg class="icon icon-clock"><use xlink:href="#icon-clock"></use></svg>
            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>

            <svg class="icon icon-price-tags"><use xlink:href="#icon-price-tags"></use></svg>
            <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>

            <span class="sidebar-comment-num">
                <?php comments_popup_link('<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %'); ?>
            </span>
        </p>

        <!-- 抜粋 -->
        <div class="excerpt-box">
            <?php echo dess_get_excerpt(200); ?>
            <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">
                    Explore More &raquo;
                </a>
                <!--<a href="#store-reservation" title="来店予約に進む" class="store-reserve-link" data-post-id="<?php the_ID(); ?>">
                    来店予約に進む &raquo;
                </a>-->
            </div>
        </div>
    </div>

</div>



    <?php endwhile; endif; wp_reset_postdata(); ?>
<!-- new pager -->
<div class="blog-pagination">
    <?php
    $custom_query = new WP_Query(array(
        'post_type' => 'genshin_updated_jp',
        'posts_per_page' => 10
    ));

    echo paginate_links(array(
        'total' => $custom_query->max_num_pages,
        'prev_text' => '&#8592;',
        'next_text' => '&#8594;'
    ));

    wp_reset_postdata();
    ?>
</div>


</div>

<div id="single">
<?php get_sidebar(); ?>
</div>

<?php get_footer('home1'); ?>
