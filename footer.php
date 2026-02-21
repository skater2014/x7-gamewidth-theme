<?php
/****************************************

	footer.php

	フッターを表示するための
	テンプレートファイルです。

	footer.php のコードに関しては、
	CHAPTER 11 で詳しく解説しています。

*****************************************/
?>

</div>
<!--End footer Page Wrapper-->

<!-- Start footer -->
<div id="footer">
  <p id="copyright" class="wrapper">
    © Gaming Blog! All Rights Reserved.
    | <a href="https://gamewidth.net/privacy-policy" class="footer-link">Privacy Policy</a>
  </p>
</div>


</div>
<!-- /End wrapper -->
    <?php
    // --- SVG sprite（<symbol id="icon-..."> 群）をインライン出力 ---
    if (!defined('GW_SVG_SPRITE_INCLUDED')) {
        define('GW_SVG_SPRITE_INCLUDED', true);
        $sprite = get_template_directory() . '/images/symbol-defs.svg';
        if (file_exists($sprite)) {
            // そのまま <svg> を出力（ファイル側が <svg style="display:none"> ... </svg> 形式だとベター）
            include $sprite;
        }
    }
    ?>

    <?php wp_footer(); ?>
  </body>
</html>

<!-- /footer.php -->