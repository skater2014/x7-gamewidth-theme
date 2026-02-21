<?php
/*********************************************************
 * VideoObject構造化データの出力テンプレート
 * 呼び出し元：functions.php → get_template_part('template-parts/structured-data/video-object')
 *
 * ▼構造化データ比較（AIOSEO Article vs VideoObject）
 *
 * 項目                     AIOSEOプラグイン（Article構造）       自作 VideoObject（動画構造）        コメント
 * @type                  "Article"                             "VideoObject"                         タイプが異なる（目的が異なる）
 * name / headline        記事タイトル                           動画タイトル                           似ているが別物として扱われる
 * description            記事冒頭の説明文（長文）               YouTube動画の説明                      動画に合わせた短めの要約が望ましい
 * thumbnailUrl           アイキャッチ画像                       YouTubeサムネイル画像                  現在は同一画像、将来的には別でも可
 * uploadDate             記事の公開日                           動画のアップロード日                   現在は同じ値でもOK、動画に合わせても可
 * contentUrl             記事URL                                動画付き記事のURL                      重複ではなく意味合いが異なる
 * embedUrl               ❌なし                                  ✅あり                                VideoObjectにのみ必要
 * @id                    ✅設定あり（AIOSEO）                     ❌未設定                              拡張するなら設定可能
 * publisher / author     ✅あり                                  ❌未設定                              信頼性向上のため今後追加推奨
 * mainEntityOfPage       ✅あり                                  ❌未設定                              任意で追加可
 *
 * ▼今後追加すべき項目（任意）
 * - "duration": "PT2M45S" のような ISO8601 形式の動画長さ
 * - "author", "publisher", "@id" などの信頼性情報
 *********************************************************/

// 1. 優先：media_selection（投稿画面のUIで入力されたもの）
$type     = get_post_meta(get_the_ID(), 'media_selection', true);
$video_id = get_post_meta(get_the_ID(), 'media_id', true);

// 2. fallback：page_featured_type（古い形式など）
if (empty($type)) {
    $type = get_post_meta(get_the_ID(), 'page_featured_type', true);
}
if (empty($video_id)) {
    $video_id = get_post_meta(get_the_ID(), 'page_video_id', true);
}

// どちらの形式でも値があれば構造化データ出力
if (!empty($type) && !empty($video_id)) {
    $embed_url   = ($type === 'youtube')
        ? 'https://www.youtube.com/embed/' . $video_id
        : 'https://player.vimeo.com/video/' . $video_id;

    $thumb_url   = get_the_post_thumbnail_url(get_the_ID(), 'full');
    $title       = get_the_title();
    $description = get_the_excerpt();
    $upload_date = get_the_date('c');
    $permalink   = get_permalink();
    ?>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "VideoObject",
      "name": "<?php echo esc_js($title); ?>",
      "description": "<?php echo esc_js($description); ?>",
      "thumbnailUrl": "<?php echo esc_url($thumb_url); ?>",
      "uploadDate": "<?php echo esc_js($upload_date); ?>",
      "embedUrl": "<?php echo esc_url($embed_url); ?>",
      "contentUrl": "<?php echo esc_url($permalink); ?>"
    }
    </script>

<?php
}
?>
