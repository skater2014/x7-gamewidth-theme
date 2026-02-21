<?php
/**
 * get_category_taxonomy_links()
 * 
 * 目的：
 * 投稿に紐づく「カテゴリー」や「カスタムタクソノミー（new-character / news 系）」のリンクを取得して、
 * HTMLのリンクタグとして返す関数。
 * 
 * 特徴：
 * - 投稿タイプが英語版か日本語版かによって、使用するタクソノミー名を切り替える
 * - カテゴリーは「親カテゴリー」と「子カテゴリー」を分けてリンクを作成
 * - カスタムタクソノミー（キャラクター系・ニュース系）も色付きリンクで表示
 * - 最終的に全リンクをカンマ区切りで1つの文字列として返す
 * 
 * この関数は [category_taxonomy_links] というショートコードとして利用できる
 * 
 * 使用例（記事テンプレートなどで）：
 *   echo do_shortcode('[category_taxonomy_links]');
 */

function get_category_taxonomy_links() {
    global $post; // 現在表示中の投稿オブジェクト

    // 投稿が取得できない場合は終了
    if (!$post) return '';

    /**
     * 1. 投稿タイプによって使用するタクソノミー名を切り替え
     *    - 日本語版（genshin_updated_jp）の場合は -jp が付いたタクソノミーを使う
     *    - 英語版など、それ以外は通常のタクソノミー名を使う
     */
    if (get_post_type($post) === 'genshin_updated_jp') {
        $taxonomy_new_character = 'new-character-jp';
        $taxonomy_news = 'news-jp';
    } else {
        $taxonomy_new_character = 'new-character';
        $taxonomy_news = 'news';
    }

    /**
     * 2. カテゴリーリンクを分類ごとに格納する配列を準備
     */
    $category_links = [
        'parent' => [],         // 親カテゴリー用
        'child' => [],          // 子カテゴリー用
        'new-character' => [],  // キャラクター系タクソノミー用
        'news' => [],           // ニュース系タクソノミー用
    ];

    /**
     * 3. 通常カテゴリーの取得とリンク作成
     */
    $categories = get_the_category($post->ID);
    if (!empty($categories)) {
        foreach ($categories as $category) {
            // タクソノミーに設定されている色を取得（なければ青色）
            $color = get_term_meta($category->term_id, 'taxonomy_color', true) ?: '#007BFF';

            // 親カテゴリーか子カテゴリーかで格納先を振り分け
            if ($category->parent == 0) {
                $category_links['parent'][$category->term_id] =
                    '<a href="' . esc_url(get_category_link($category->term_id)) . '" ' .
                    'style="color:' . esc_attr($color) . '; text-decoration: none;" class="category-name">' .
                    esc_html($category->name) . '</a>';
            } else {
                $category_links['child'][$category->term_id] =
                    '<a href="' . esc_url(get_category_link($category->term_id)) . '" ' .
                    'style="color:' . esc_attr($color) . '; text-decoration: none;" class="category-name">' .
                    esc_html($category->name) . '</a>';
            }
        }
    }

    /**
     * 4. カスタムタクソノミー「new-character（キャラクター系）」の取得とリンク作成
     */
    $terms_new_character = get_the_terms($post->ID, $taxonomy_new_character);
    if ($terms_new_character && !is_wp_error($terms_new_character)) {
        foreach ($terms_new_character as $term) {
            // キャラクター系は緑色（なければデフォルト緑）
            $color = get_term_meta($term->term_id, 'taxonomy_color', true) ?: '#28a745';
            $category_links['new-character'][$term->term_id] =
                '<a href="' . esc_url(get_term_link($term)) . '" ' .
                'style="color:' . esc_attr($color) . '; text-decoration: none;" class="category-name">' .
                esc_html($term->name) . '</a>';
        }
    }

    /**
     * 5. カスタムタクソノミー「news（ニュース系）」の取得とリンク作成
     */
    $terms_news = get_the_terms($post->ID, $taxonomy_news);
    if ($terms_news && !is_wp_error($terms_news)) {
        foreach ($terms_news as $term) {
            // ニュース系は赤色（なければデフォルト赤）
            $color = get_term_meta($term->term_id, 'taxonomy_color', true) ?: '#dc3545';
            $category_links['news'][$term->term_id] =
                '<a href="' . esc_url(get_term_link($term)) . '" ' .
                'style="color:' . esc_attr($color) . '; text-decoration: none;" class="category-name">' .
                esc_html($term->name) . '</a>';
        }
    }

    /**
     * 6. 作成したリンクを出力用にまとめる
     *    出力順は 親カテゴリー → 子カテゴリー → キャラクター系 → ニュース系
     */
    return implode(', ', array_merge(
        $category_links['parent'],
        $category_links['child'],
        $category_links['new-character'],
        $category_links['news']
    ));
}

// ショートコード登録
add_shortcode('category_taxonomy_links', 'get_category_taxonomy_links');
