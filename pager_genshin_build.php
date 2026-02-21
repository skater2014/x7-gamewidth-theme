<div class="navigation">
    <style>
        .navigation .alignleft,
        .navigation .alignright {
            display: flex;
            flex-direction: column;
        }

        .navigation .alignleft img,
        .navigation .alignright img {
            width: 100%;
            height: auto;
        }

        .navigation .alignleft a,
        .navigation .alignright a {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .navigation .alignleft span,
        .navigation .alignright span {
            display: block;
        }

        .dark-theme .alignright .alignleft {
            color: var(--link-color-blue);
        }
    </style>

    <?php
    $prevpost = get_adjacent_post(true, '', true); // Get previous post
    $nextpost = get_adjacent_post(true, '', false); // Get next post

    if ($prevpost || $nextpost) { // Display navigation only if there are previous or next posts
    ?>
    <div>
        <?php if ($prevpost) { // If there is a previous post ?>
        <div class="alignright">
            <a href="<?php echo get_permalink($prevpost->ID); ?>">
                <span>Prev
                    <svg class="icon icon-arrow-right2"><use xlink:href="#icon-arrow-right2"></use></svg>
                </span>
                <?php $prev_thumbnail = has_post_thumbnail($prevpost->ID) ? wp_get_attachment_image_src(get_post_thumbnail_id($prevpost->ID), 'large') : get_template_directory_uri() . '/images/noimage.gif'; ?>
                <img src="<?php echo esc_url($prev_thumbnail[0]); ?>" loading="lazy" alt="<?php echo get_the_title($prevpost->ID); ?>">
            </a>
            <div><a href="<?php echo get_permalink($prevpost->ID); ?>"><?php echo get_the_title($prevpost->ID); ?></a></div>
        </div>

        <?php } else { // If there is no previous post ?>
<div class="alignleft">
    <a href="<?php echo home_url(); ?>">Back to Top</a>
    <?php
    $category_link = '';
    $category_text = '';

    if (is_singular('genshin_updated')) {
        $category_link = get_post_type_archive_link('genshin_updated');
        $category_text = 'Genshin Updated Archive';
    } elseif (is_singular('tekken7') || in_category('tekken7')) {
        $category_link = get_category_link(get_cat_ID('tekken7'));
        $category_text = 'Tekken 7 Category';
    } elseif (is_singular('genshin-impact') || in_category('genshin-impact')) {
        $genshin_impact_category = get_term_by('slug', 'genshin-impact', 'category');
        $category_link = get_category_link($genshin_impact_category);
        $category_text = 'Genshin Impact Category';
    } else {
        $category_link = home_url();
        $category_text = 'Top Page';
    }
    ?>
    <a href="<?php echo $category_link; ?>">Return to <?php echo $category_text; ?></a>
</div>






        <?php } ?>

        <?php if ($nextpost) { // If there is a next post ?>
            <div class="alignleft">
                <a href="<?php echo get_permalink($nextpost->ID); ?>">
                    <span>Next
                        <svg class="icon icon-arrow-left2"><use xlink:href="#icon-arrow-left2"></use></svg>
                    </span>
                    <?php $next_thumbnail = has_post_thumbnail($nextpost->ID) ? wp_get_attachment_image_src(get_post_thumbnail_id($nextpost->ID), 'large') : get_template_directory_uri() . '/images/noimage.gif'; ?>
                    <img src="<?php echo esc_url($next_thumbnail[0]); ?>" loading="lazy" alt="<?php echo get_the_title($nextpost->ID); ?>">
                </a>
                <div><a href="<?php echo get_permalink($nextpost->ID); ?>"><?php echo get_the_title($nextpost->ID); ?></a></div>
            </div>

        <?php } else { // If there is no next post ?>
<div class="alignleft">
    <a href="<?php echo home_url(); ?>">Back to Top</a>
    <?php
    $category_link = '';
    $category_text = '';

    if (is_singular('genshin_updated')) {
        $category_link = get_post_type_archive_link('genshin_updated');
        $category_text = 'Genshin Updated Archive';
    } elseif (is_singular('tekken7') || in_category('tekken7')) {
        $category_link = get_category_link(get_cat_ID('tekken7'));
        $category_text = 'Tekken 7 Category';
    } elseif (is_singular('genshin-impact') || in_category('genshin-impact')) {
        $genshin_impact_category = get_term_by('slug', 'genshin-impact', 'category');
        $category_link = get_category_link($genshin_impact_category);
        $category_text = 'Genshin Impact Category';
    } else {
        $category_link = home_url();
        $category_text = 'Top Page';
    }
    ?>
    <a href="<?php echo $category_link; ?>">Return to <?php echo $category_text; ?></a>
</div>







        <?php } ?>
    </div>
    <?php } ?>
</div>
