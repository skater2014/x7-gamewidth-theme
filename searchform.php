<?php
/****************************************
	searchform.php
	検索フォーム部分のテンプレートファイルです。
　	.searchform .search-button 付け足しクラス
*****************************************/
?>

<!-- searchform -->
<form role="search" method="get" id="searchform" class="searchform" action="<?php echo home_url('/'); ?>">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Search.."  name="s" id="s" value="<?php echo get_search_query(); ?>" aria-label="Search">
        <button class="btn btn-primary search-button" type="submit"><i class="fas fa-search"></i></button>
    </div>
</form>
<!-- /searchform -->

