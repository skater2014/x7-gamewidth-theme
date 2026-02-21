<div class="artifacts-post">
    <div class="side-title">Artifacts Post</div>

    <?php
    $args = array(
        'post_type'      => array('post', 'genshin_updated'), // post と genshin_updated を対象
        'posts_per_page' => 4,
        'paged'          => (get_query_var('paged') ? get_query_var('paged') : 1),
        'category_name'  => 'Artifacts' //all category Tekken = Blog
    );
    $blog = new WP_Query($args);
    ?>
    <div class="post_content">
        <?php if ($blog->have_posts()) : ?>
            <div class="blog">
                <div class="blog-posts">
                    <?php
                    while ($blog->have_posts()) : $blog->the_post();
                        ?>
                        <div class="featured-box1">
                            <div class="port-image">
                                <?php
                                $type = get_post_meta($post->ID, 'page_featured_type', true);
                                switch ($type) {
                                    case 'youtube':
                                        echo '<lite-youtube videoid="' . get_post_meta(get_the_ID(), 'page_video_id', true) . '" playlabel="Play: Keynote (Google I/O \'18)" style="max-width:100%; height:auto;"></lite-youtube>';
                                        break;
                                    case 'vimeo':
                                        echo '<lite-vimeo videoid="' . get_post_meta(get_the_ID(), 'page_video_id', true) . '">
                                            <div class="ltv-playbtn"></div>
                                        </lite-vimeo>';
                                        break;
                                    default:
                                        $thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), array(600, 600));
                                        echo '<a href="' . get_permalink() . '" style="background-image: url(' . $thumbnail[0] . ')"></a>';
                                        break;
                                }
                                ?>
                            </div>
                            <div class="port-body">
                                <p class="port-date">
                                    <?php the_time('F d, Y'); ?>
                                </p>
<h3>
    <a href="<?php the_permalink(); ?>">
        <?php
        $raw_title = get_the_title();
        $trimmed_title = wp_trim_words($raw_title, 10, '...');
        echo esc_html($trimmed_title);
        ?>
    </a>
</h3>

                            </div>
                        </div>
                    <?php
                    endwhile;
                    ?>
                </div>
            </div>
        <?php else : echo '<p>' . __('Sorry, no blog posts found. Please create a post and assign it in "blog" category.', 'creator') . '</p>';
        endif; ?>
    </div>
</div>
