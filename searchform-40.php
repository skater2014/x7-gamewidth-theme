<!-- header.php 内 モバイル用 -->
<div class="mobile-nav__search">
  <!-- 🔍 トグルボタン（常に表示） -->
  <i class="fa-solid fa-magnifying-glass" id="search-toggle-40"></i>

  <!-- 🔽 サーチフォーム（最初は隠す） -->
  <form role="search"
        method="get"
        id="searchform-40"
        class="searchform-40 clear-fix"
        action="<?php echo esc_url( home_url( '/' ) ); ?>"
        style="display:none;">
    <input type="search"
           name="s"
           id="s-40"
           placeholder="<?php echo esc_attr__( 'Type then hit Enter...', 'your-text-domain' ); ?>"
           value="<?php echo get_search_query(); ?>" />
  </form>
</div>
