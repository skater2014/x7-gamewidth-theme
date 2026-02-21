<?php
/****************************************
  Template Name: page-tekken7-character
*****************************************/ ?>

<?php get_header(''); ?>

<style>
    /* ===== キャラクターカード グリッド ===== */
.character-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

/* グリッド本体 */
.character-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* モバイル：2カラム */
  gap: 20px;
}

/* PCでは自動で3～4カラムに可変 */
@media (min-width: 768px) {
  .character-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}
@media (min-width: 1024px) {
  .character-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

/* カードデザイン */
.character-card {
  background: #2a2f38;   /* パネル背景色 */
  border: 1px solid #3a404b;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(0,0,0,.2);
  overflow: hidden;
  text-align: center;
  transition: transform .2s;
}
.character-card:hover {
  transform: translateY(-4px);
}

/* 画像 */
.character-card img {
  width: 100%;
  height: auto;
  display: block;
}

/* テキスト */
.character-name {
  padding: 10px;
}
.character-name a {
  color: #fff;
  text-decoration: none;
  font-weight: bold;
}
.character-name a:hover {
  color: #fe56aa;
}

</style>

<div class="character-container">

  <h2>Tekken7 Character</h2>
  <p>Players can choose from a diverse cast ...</p>

  <div class="character-grid">
    <?php
    $args = array("Akuma","Alisa","Anna","Armorking","Asuka","Bob","Bryan","Claudio","Deviljin","Dragunov","Eddy","Eliza","Fahkumram","Feng","Ganryu","Geese","Gigas","Heihachi","Hwoarang","Jack7","Jin","Josie","Julia","Katarina","kazumi","Kazuya","King","Kuma","Kunimitsu","Lars","Law","Lee","Lei","Leo","Leroy","Lili","Lidia","Luckychloe","Marduk","Masterraven","Miguel","Negan","Nina","Noctis","Paul","Shaheen","Steve","Xiaoyu","yoshimitsu","Zafina");

    foreach ($args as $value) : ?>
      <div class="character-card">
        <a href="https://gamewidth.net/tekken7/about-<?php echo $value; ?>-tekken7/">
          <img src="<?php echo get_template_directory_uri(); ?>/images/<?php echo $value; ?>_thumbnail.png" alt="<?php echo $value; ?>" />
        </a>
        <div class="character-name">
          <a href="https://gamewidth.net/tekken7/about-<?php echo $value; ?>-tekken7/"><?php echo $value; ?></a>
        </div>
      </div>
    <?php endforeach; ?>
  </div><!-- /.character-grid -->

</div><!-- /.character-container -->

<?php get_footer('home1'); ?>
