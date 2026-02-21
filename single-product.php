<?php
/****************************************

    single-product.php

	カスタム投稿「product」の
	個別投稿用テンプレートファイル
    本番ページではない　お勉強
	CHAPTER 24　

*****************************************/

get_header(); ?>
<!-- single.php /**single.phpで投稿の種類（投稿タイプ）ごとに分岐するようにします。-->
<div id="main">
    <?php if ( have_posts() ) : 				/** WordPress ループ（メインループ） */
        while ( have_posts() ) : the_post(); 	/** 繰り返し処理開始 */ ?>

        <!-- ぱんくずリストの追加 -->
        <div id="breadcrumbs">
            <?php breadcrumb(); ?>
        </div>

        <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h2><a href="<?php the_permalink(); ?>" class="badge badge-primary"><?php the_title(); //Bootstrap色?></a></h2>
            <p class="post-meta">

                <svg class="icon icon-clock">
                    <use xlink:href="#icon-clock">
                        <span class="post-date"><?php the_time( get_option( 'date_format' ) ); ?></span>
                    </use>
                </svg>

                <svg class="icon icon-price-tags">
                    <use xlink:href="#icon-price-tags">
                        <span class="category"><!--Category--><?php the_category( ', ' ) ?></span>
                    </use>
                </svg>

                <span class="sidebar-comment-num">
                    <?php comments_popup_link( '<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %' ); ?>
                </span>

            </p>

            <?php the_content();
            $args = array(
                'before'	  => '<div class="page-link">',
                'after'		  => '</div>',
                'link_before' => '<span>',
                'link_after'  => '</span>',
            );
            wp_link_pages( $args ); ?>
            <p class="footer-post-meta">
                <?php the_tags( 'Tag : ', ', ' ); ?>
                <span class="post-author">Author<!--作成者--> : <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a></span>
            </p>
        </div>

        <!--new pager-->
        <?php require get_template_directory() . '/pager.php';?>
        <!--end new pager-->

        <!--post_adjacent_nav written in function.pphp for pager-->
        <?php //post_adjacent_nav(); ?>
        <!--end_adjacent_nav written in function.pphp for pager-->

        <?php
        /** ここから関連記事の表示 */
        if ( get_the_terms( $post->ID, 'roomtype' ) || get_the_terms( $post->ID, 'item' ) ) :
            $args = array(
                'post_type'      => 'product',
                'post__not_in'   => array( $post->ID ),
                'orderby'        => 'rand',
                'posts_per_page' => 6,
                'tax_query'      => array(
                    'relation' => 'OR',
                    array(
                        'taxonomy' => 'roomtype',
                        'field'    => 'slug',
                        'terms'    => get_my_terms_array( 'roomtype' ),
                    ),
                    array(
                        'taxonomy' => 'item',
                        'field'    => 'slug',
                        'terms'    => get_my_terms_array( 'item' ),
                    )
                )
            );
            $related = new WP_Query( $args );
            ?>
            <div class="widget">
                <h2>Related Posts</h2>
                <?php /** サブループ開始 */
                if ( $related->have_posts() ) : ?>
                    <ul id="related-posts" class="sidebar-posts">
                        <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                            <li class="clearfix">
                                <div class="content-box">
                                    <a href="<?php the_permalink(); ?>" class="badge badge-primary"><?php the_title(); ?></a>
                                    <p class="post-meta">
                                        <span class="post-date"><?php the_time( get_option( 'date_format' ) ); ?></span>
                                        <span class="category"><?php the_category( ', ' ) ?></span>
                                        <span class="sidebar-comment-num"><?php comments_popup_link( '<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %' ); ?></span>
                                    </p>
                                    <?php echo dess_get_excerpt( 260 ); ?>
                                    <p class="more-link">
                                        <a href="<?php the_permalink(); ?>" title="「<?php the_title(); ?>」Read"><span class="badge badge-success">Read &raquo;</span></a>
                                    </p>
                                </div>
                                <div class="blog-thumbnail-box">
                                    <a href="<?php the_permalink(); ?>" title="「<?php the_title(); ?>」Read">
                                        <?php
                                        $days = 7;  // マークを表示する日数
                                        $now  = date_i18n( 'U' );  // 今の時間
                                        $entry = get_the_time( 'U' );  // 投稿日の時間
                                        $term  = date( 'U', ( $now - $entry ) ) / 86400;
                                        if ( $days > $term ) {
                                            echo '<div class="ribbon ribbon-top-left">';
                                            echo '<span>New</span>';
                                            echo '</div>';
                                        }
                                        ?>
                                        <?php if ( has_post_thumbnail() ) :
                                            $blog_thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), array( 600, 600 ) );
                                            echo '<div class="blog-post-image" style="background-image:url(' . $blog_thumbnail[0] . ')"></div>';
                                        else : ?>
                                            <div class="blog-post-image" style="background-image:url('https://kaztokyo.sakura.ne.jp/wordpress/wp-content/uploads/2021/12/No_image_available.svg')"></div>
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else : ?>
                    <p>関連する記事はありませんでした ...</p>
                <?php endif;
                wp_reset_postdata(); 	/** サブループここまで */
                ?>
            </div>
        <?php endif; ?>

        <?php comments_template(); 		/** コメント欄の表示（CHAPTER 19） */

    endwhile;						/** メインループの繰り返し処理ここまで */
else :	?>
    <div class="post">
        <h2>記事はありません</h2>
        <p>お探しの記事は見つかりませんでした。</p>
    </div>
<?php endif;						/** メインループここまで */?>
</div><!-- /main -->
<!-- /single.php -->

<?php
//<?php get_sidebar('tekken');sidebar-tekken7 for related post?>

<?php //tekken genshin ブログ記事別・カテゴリー でサイドバー表示 分岐?>

<div id="single">
    <?php if ( in_category( 'Genshin Impact Beginners Guide' ) ) : ?> <?//カスタム投稿タイプ「news」の場合?>
        <?php get_template_part( 'sidebar-genshin' ); ?>
    <?php elseif ( in_category( 'Tekken7 Beginners Guide' ) ) : ?> <?//*カテゴリー「trend」の場合?>
        <?php get_template_part( 'sidebar-tekken' ); ?>
    <?php else : ?> <?//それ以外のページの場合?>
        <?php get_template_part( 'sidebar' ); ?><?//昔のサイドバーコードがやや違う?>
    <?php endif; ?>
</div>
<?php //<?php get_footer(); ?>

<?php get_footer( 'home1' ); ?>
