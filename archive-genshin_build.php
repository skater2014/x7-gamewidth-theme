<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="page-header">
            <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="archive-genshin_build">
                <?php
                // Start the loop.
                while ( have_posts() ) :
                    the_post();

                    // Include the content template.
                    get_template_part( 'template-parts/content', 'archive-genshin_build' );

                // End the loop.
                endwhile;
                ?>
            </div>

            <?php
            // Previous/next page navigation.
            the_posts_pagination( array(
                'prev_text'          => __( 'Previous page', 'text_domain' ),
                'next_text'          => __( 'Next page', 'text_domain' ),
                'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'text_domain' ) . ' </span>',
            ) );

        // If no content, include the "No posts found" template.
        else :
            get_template_part( 'template-parts/content', 'none' );

        endif;
        ?>
    </main>
</div>

<div id="single">
<?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
