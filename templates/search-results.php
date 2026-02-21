<?php
// $view_param が正しく渡されていることを確認
if (isset($view_param) && $view_param === 'grid') {
    // グリッド表示の場合
    echo '<div class="grid-view">';
} else {
    // デフォルトのリスト表示
    echo '<div class="list-view">';
}

// 投稿がある場合に表示
if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
        // 投稿内容を表示
        echo '<div class="post-item">';
        the_title();
        echo '</div>';
    endwhile;
else :
    echo '<p>No results found.</p>';
endif;
