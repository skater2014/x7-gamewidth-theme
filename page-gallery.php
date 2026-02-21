<?php
/**************
Template Name: page-gallary.php
**************/

get_header();

$slider_args = array(
    'post_type'           => 'post',
    'meta_key'            => 'show_in_slider',
    'meta_value'          => 'yes',
    'posts_per_page'      => -1,
    'ignore_sticky_posts' => true
);

$slider_query = new WP_Query($slider_args);

if ($slider_query->have_posts()) :
?>

    <!-- Your slider HTML structure goes here -->

<?php endif; ?>

<div class="home-box">
    <div class="gallary">
        <?php
        $blog_args = array(
            'post_type'           => 'post',
            'posts_per_page'      => 7,
            'paged'               => (get_query_var('paged') ? get_query_var('paged') : 1),
            'ignore_sticky_posts' => true,
            'meta_key'            => 'ex_show_in_homepage',
            'meta_value'          => 'yes',
            'category_name'       => 'tekken7',
        );

        $blog_query = new WP_Query($blog_args);

        if ($blog_query->have_posts()) :
        ?>
            <div class="blog">
                <div class="gallary-posts">
                    <?php
                    $i = 0;
                    while ($blog_query->have_posts()) : $blog_query->the_post();
                    ?>
                        <div class="blog-post-box <?php echo 'gallary-post-' . $i; echo (is_sticky() ? ' sticky-post' : ''); ?>">
                            <div class="blog-post-feature">
                                <?php
                                $type = get_post_meta($post->ID, 'page_featured_type', true);
                                switch ($type) {
                                    case 'youtube':
                                        echo '<iframe width="560" height="315" src="http://www.youtube.com/embed/' . get_post_meta(get_the_ID(), 'page_video_id', true) . '?wmode=transparent" frameborder="0" allowfullscreen></iframe>';
                                        break;
                                    case 'vimeo':
                                        echo '<iframe src="http://player.vimeo.com/video/' . get_post_meta(get_the_ID(), 'page_video_id', true) . '?title=0&amp;byline=0&amp;portrait=0&amp;color=03b3fc" width="500" height="338" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>';
                                        break;
                                    default:
                                        $thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), array(600, 600));
                                        echo '<div class="blog-post-image">
                                                <a href="' . get_permalink() . '" style="background-image: url(' . $thumbnail[0] . ')"></a>';
                                        echo '<h3><a href="' . get_the_permalink() . '">' . get_the_title() . '</a></h3>';
                                        echo '</div>';
                                        break;
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                        $i++;
                    endwhile;
                    ?>
                </div>
                <!-- blog-posts -->
            </div>
            <!-- blog -->

        <?php endif; ?>

        <?php if (dess_setting('dess_hometext') != '') : ?>
            <div class="feature-text-area">
                <h3><?php echo dess_setting('dess_hometext'); ?></h3>
            </div>
            <!-- feature-text-area -->
        <?php endif; ?>

        <?php
        $port_args = array(
            'post_type'           => 'post',
            'posts_per_page'      => 3,
            'ignore_sticky_posts' => true,
            'paged'               => (get_query_var('paged') ? get_query_var('paged') : 1),
            'category_name'       => 'Tekken',
            'meta_query'          => array(
                'relation' => 'OR',
                array(
                    'key'     => 'show_in_slider',
                    'value'   => 'Yes',
                    'compare' => '!='
                ),
                array(
                    'key'     => 'show_in_slider',
                    'compare' => 'NOT EXISTS'
                )
            ),
            array(
                'relation' => 'AND',
                array(
                    'relation' => 'OR',
                    array(
                        'key'     => 'ex_show_in_homepage',
                        'value'   => 'Yes',
                        'compare' => '!=' ////一致しなかったら表示
                    ),
                    array(
                        'key'     => 'ex_show_in_homepage',
                        'compare' => 'NOT EXISTS'
                    )
                ),
            ),
        );

        $port_query = new WP_Query($port_args);

        if ($port_query->have_posts()) :
        ?>
            <div class="home-featured">
                <?php while ($port_query->have_posts()) : $port_query->the_post(); ?>
                    <div class="featured-box">
                        <div class="port-image">
                            <?php
                            $type = get_post_meta($post->ID, 'page_featured_type', true);
                            switch ($type) {
                                case 'youtube':
                                    echo '<iframe src="http://www.youtube.com/embed/' . get_post_meta(get_the_ID(), 'page_video_id', true) . '?wmode=transparent" frameborder="0" allowfullscreen></iframe>';
                                    break;
                                case 'vimeo':
                                    echo '<iframe src="http://player.vimeo.com/video/' . get_post_meta(get_the_ID(), 'page_video_id', true) . '?title=0&amp;byline=0&amp;portrait=0&amp;color=03b3fc" width="500" height="338" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>';
                                    break;
                                default:
                                    $thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), array(600, 600));
                                    echo '<a href="' . get_permalink() . '" style="background-image: url(' . $thumbnail[0] . ')"></a>';
                                    break;
                            }
                            ?>
                        </div>
                        <div class="port-body">
                            <p class="port-date"><?php the_time('F d, Y'); ?></p>
                            <h3><a href="<?php the_permalink(); ?>"><?php echo the_title(); ?></a></h3>
                            <p><?php echo dess_get_excerpt(230); ?></p>
                            <a class="read-more" href="<?php the_permalink(); ?>">Read More</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <!-- home-portfolio -->
        <?php endif; ?>
    </div>
    <!-- 7thumbanils gallary -->
</div>
<!-- hsome-box -->

<div class="wrapper-lb1">
    <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
        <!--google ads--><ins class="adsbygoogle" style="display:block" data-ad-format="autorelaxed" data-ad-client="ca-pub-9458790149381361" data-ad-slot="7717673451"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        <!--google ads end-->
    </div>
</div>

<?php get_footer('home1'); ?>
<!-- /footer.php -->
