<?php
/****************************************

	searchform.php
	検索フォーム部分のテンプレートファイルです。
　	.searchform .search-button 付け足しクラス
*****************************************/
?>
<!-- searchform.php -->

<div class="search_wrap">
<form method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
<input type="text" name="s" id="s" class="search_text" placeholder="キーワードを入力">
<button type="submit" class="search_button">検索する</button>
</form>
</div>
<!-- /searchform.php -->

