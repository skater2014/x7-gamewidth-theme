<?php
/****************************************
  Template Name: page-genshin-character.php
  固定ページを表示するためのテンプレートファイルです。
*****************************************/

get_header(); ?>

<!-- page.php -->
<h2>Introduce Genshin Impact Characters</h2>
<p>Updating 4.2 Genshin Impact Characters Description</p>

<div class="character-content">
  
<div class="character-list">
  <?php
  $characters = array(
    "Albedo" => array("element" => "geo", "rarity" => "rarity-5"),
    "Aloy" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Amber" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Ayaka" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Ayato" => array("element" => "hydro", "rarity" => "rarity-5"),
    "Barbara" => array("element" => "hydro", "rarity" => "rarity-4"),
    "Beidou" => array("element" => "electro", "rarity" => "rarity-4"),
    "Bennett" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Candace" => array("element" => "hydro", "rarity" => "rarity-4"),
    "Childe" => array("element" => "hydro", "rarity" => "rarity-5"),
    "Charlotte" => array("element" => "cryo", "rarity" => "rarity-4"),
    "Chongyun" => array("element" => "cryo", "rarity" => "rarity-4"),
    "Collei" => array("element" => "dendro", "rarity" => "rarity-4"),
    "Cyno" => array("element" => "electro", "rarity" => "rarity-5"),
    "Dehya" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Diluc" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Diona" => array("element" => "cryo", "rarity" => "rarity-4"),
    "Dori" => array("element" => "electro", "rarity" => "rarity-4"),
    "Eula" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Faruzan" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Fischl" => array("element" => "electro", "rarity" => "rarity-4"),
    "Furina" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Ganyu" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Gorou" => array("element" => "geo", "rarity" => "rarity-5"),
    "Hu Tao" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Itto" => array("element" => "geo", "rarity" => "rarity-5"),
    "Jean" => array("element" => "anemo", "rarity" => "rarity-5"),
    "Kaveh" => array("element" => "dendro", "rarity" => "rarity-5"),
    "Kazuha" => array("element" => "anemo", "rarity" => "rarity-5"),
    "Keqing" => array("element" => "electro", "rarity" => "rarity-5"),
    "Kirara" => array("element" => "dendro", "rarity" => "rarity-5"),
    "Klee" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Kuki" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Layla" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Lisa" => array("element" => "electro", "rarity" => "rarity-4"),
    "Lynette" => array("element" => "electro", "rarity" => "rarity-4"),
    "Lyney" => array("element" => "dendro", "rarity" => "rarity-5"),
    "Mika" => array("element" => "anemo", "rarity" => "rarity-5"),
    "Mona" => array("element" => "hydro", "rarity" => "rarity-5"),
    "Nahida" => array("element" => "electro", "rarity" => "rarity-5"),
    "Neuvillette" => array("element" => "dendro", "rarity" => "rarity-5"),
    "Nilou" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Ningguang" => array("element" => "geo", "rarity" => "rarity-4"),
    "Noelle" => array("element" => "geo", "rarity" => "rarity-4"),
    "Qiqi" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Raiden" => array("element" => "electro", "rarity" => "rarity-5"),
    "Razor" => array("element" => "electro", "rarity" => "rarity-4"),
    "Rosaria" => array("element" => "cryo", "rarity" => "rarity-4"),
    "Sara" => array("element" => "electro", "rarity" => "rarity-4"),
    "Sayu" => array("element" => "anemo", "rarity" => "rarity-4"),
    "Sucrose" => array("element" => "anemo", "rarity" => "rarity-4"),
    "Thoma" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Xiangling" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Xingqiu" => array("element" => "hydro", "rarity" => "rarity-4"),
    "Xinyan" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Yae Miko" => array("element" => "electro", "rarity" => "rarity-5"),
    "Yanfei" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Yelan" => array("element" => "anemo", "rarity" => "rarity-4"),
    "Yoimiya" => array("element" => "pyro", "rarity" => "rarity-5"),
    "Yun Jin" => array("element" => "pyro", "rarity" => "rarity-4"),
    "Shenhe" => array("element" => "cryo", "rarity" => "rarity-5"),
    "Navia" => array("element" => "geo", "rarity" => "rarity-5"), // Added Navia
    "Chevreuse" => array("element" => "pyro", "rarity" => "rarity-4") // Added Navia

  );

  // Sort characters alphabetically by name
  ksort($characters);

  foreach ($characters as $name => $info) :
  ?>
    <div class="character-portrait">
      <a href="https://kaztokyo.sakura.ne.jp/genshin-impact/genshin-impact-blog-<?php echo strtolower($name); ?>-best-build">
        <img class="character-icon <?php echo $info['rarity']; ?>" src="<?php echo get_template_directory_uri(); ?>/images/genshin/<?php echo $name; ?>.png" width="70px" height="70px" alt="<?php echo $name; ?>">
        <img class="character-type" src="<?php echo get_template_directory_uri(); ?>/images/genshin/element_<?php echo $info['element']; ?>.png" width="24px" height="24px" alt="<?php echo $info['element']; ?>">
        <div class="character-name"><?php echo $name; ?></div>
      </a>
    </div>
  <?php
  endforeach;
  ?>
</div>

</div>
<!-- /.character-list -->



<?php get_footer('home1'); ?>
