
<?php
/****************************************

  全ての記事ページを表示するための
  テンプレートファイルです。
  コピー index.php スラッグのからです。　
  index.php Tekken と　Genshin 以外のタグをクリックするとindex.php で表示。
  サブループは必要ないです。サブループすると検索キーワードに対しての記事が表示されない。
  現在は、home.php 優先で表示中。
  （CHAPTER 17）

*****************************************/
?>

<div id="main">

   <!--WP query loop starts-->
  <?php


    //ループ
    //$wp_query->query( $my_posts01 );
    if( $wp_query->have_posts() ): while( $wp_query->have_posts() ) : $wp_query->the_post();
  ?>
      <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          
            <div class="content-box">

                <a href="<?php the_permalink(); ?>"class=""><?php the_title(); //Bootstrap色 Bootstrap見出しを大きくh4?></a>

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
                                        
                                      </svg>                  <!--<p class="sidebar-comment-num"><?php //comments_popup_link( 'Comment : 0', 'Comment : 1', 'Comments : %' ); ?></p>-->
                  <span class="sidebar-comment-num">
                    <?php comments_popup_link( '<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %' ); ?>
                  </span>

                </p>

                
              </a>
              <?php //the_excerpt(); /** 抜粋（CHAPTER 14）*/
              /** 続きを読むリンク */ ?>
              <?php echo dess_get_excerpt(280); ?>
              <p class="more-link"> 
                <a href="<?php the_permalink(); ?>" title="「<?php the_title(); ?>」の続きを読む"><span class="badge badge-success">Read &raquo;</span></a>
              </p>
            </div>
            <!--content box end-->
              <?php /** アイキャッチ画像（CHAPTER 14）*/ ?>
              
                <div class="blog-thumbnail-box">
                <a href="<?php the_permalink(); ?>" title="「<?php the_title(); ?>」Read">
                  <?php 

                      $days = 14;  // マークを表示する日数よりNEWが表示
                      $now = date_i18n('U');  // 今の時間
                      $entry = get_the_time('U');  // 投稿日の時間
                      $term = date('U',($now - $entry)) / 86400;
                      if( $days > $term ){
                          echo '<div class="box">';
                          //echo '<div class="ribon">';
                          //echo '<div class="caption"><span>New</span></div>';
                           echo '<div class="ribbon ribbon-top-left">';
                           echo '<span>New</span>';
                           echo '</div>';
                           echo '</div>'; 
                          
                      }
            
                  ?>


                  <?php 

                   if( has_post_thumbnail() ) :

                    $blog_thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), array(600,600) ); 
                    $noimage = get_template_directory_uri() . '/images/noimage.gif';


                                      echo '<div class="blog-post-image" style="background-image:url('.$blog_thumbnail[0].')"></a>';
                                      echo '<h3><a href="'.get_the_permalink().'">'.get_the_title().'</a></h3>';
                                      echo '</div>';

                  
                                      
                    else : ?>  <div class=”blog-post-image” style="background-image: url( '<?php echo $noimage; ?>' );"></div>
                  <?php endif; ?> 
                </a>
              </div>
            <!--thumbnail-box end--> 
      </div>
    <!--post id end-->
     <?php endwhile; 


   endif; 

   wp_reset_postdata(); ?>
   <!--WP query loop end-->


     <!-- new pager -->
    <div class="blog-pagination">
      <?php
      $big = 999999999; // need an unlikely integer
      echo paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages, // Change this to your WP_Query variable
        'prev_text' => '&#8592;',
        'next_text' => '&#8594;'
      ));
      ?>
    </div>
    <!-- new pager end-->

      <!--<?php if ( $wp_query->max_num_pages > 1 ) : /** ここからページャー */ ?>
        <div class="navigation">
          <div class="alignleft"><?php previous_posts_link( '&laquo; NEXT' ); ?></div>
          <div class="alignright"><?php next_posts_link( 'PREV &raquo;' ); ?></div>
        </div>
      <?php endif; /** ページャーここまで */ ?>-->

  </div>
  <!--main id end-->

  

    <?php /*get_sidebar('tekken');*/?>

 <div id="single">
  <?php if (in_category('genshin-impact')) : ?> <?//カスタム投稿タイプ「news」の場合?>
    <?php get_template_part( 'sidebar-genshin' ); ?>
  <?php elseif (in_category('tekken7')): ?> <?//*カテゴリー「trend」の場合?>
    <?php get_template_part( 'sidebar-tekken' ); ?>
  <?php else : ?> <?//それ以外のページの場合?>
    <?php get_template_part( 'sidebar' ); ?><?//昔のサイドバーコードがやや違う?>
  <?php endif; ?>
</div>

<?php get_footer('home1'); ?>