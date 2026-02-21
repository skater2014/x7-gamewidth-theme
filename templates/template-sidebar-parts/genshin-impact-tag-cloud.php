<div class="widget">
    <div class="side-title">Genshin Tags</div>
    <?php
    // genshin-impact カテゴリーに関連する投稿のIDを取得
    $args = array(
        'posts_per_page' => -1,
        'post_type'      => 'post',
        'category_name'  => 'genshin-impact',
    );
    $query = new WP_Query($args);

    // カテゴリーに関連する投稿がある場合のみタグを取得して表示
    if ($query->have_posts()) {
        $tags = array(); // タグを格納する配列を初期化

        // カテゴリーに関連する投稿のIDを取得し、それぞれの投稿に関連するタグを取得
        while ($query->have_posts()) {
            $query->the_post();
            $post_tags = get_the_tags();
            if ($post_tags) {
                foreach ($post_tags as $tag) {
                    // タグを重複なく配列に追加
                    if (!in_array($tag, $tags)) {
                        $tags[] = $tag;
                    }
                }
            }
        }

        // タグがあればリスト表示
        if (!empty($tags)) {
            echo '<ul class="tagcloud">';
            foreach ($tags as $tag) {
                echo '<a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a>';
            }
            echo '</ul>';
        }
    }

    // カスタムクエリのリセット
    wp_reset_postdata();
    ?>
</div>
