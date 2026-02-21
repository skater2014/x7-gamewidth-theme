<!--social-nav-->
  <div class="social-nav sns_button mhl ptl">

    <?php
    $social_icons = array(
      array(
        'class' => 'icon-twitter-fill',
        'url'   => 'https://twitter.com/GamewidthNet',
        'icon'  => 'twitter',
      ),
      array(
        'class' => 'icon-facebook2-fill',
        'url'   => 'https://www.facebook.com/gamewith.net/',
        'icon'  => 'facebook2',
      ),
      array(
        'class' => 'icon-instagram-fill',
        'url'   => 'https://www.instagram.com/gamewidth/',
        'icon'  => 'instagram',
      ),
      array(
        'class' => 'icon-youtube-fill',
        'url'   => 'https://www.youtube.com/@genshin_gamewidth',
        'icon'  => 'youtube',
      ),
      array(
        'class' => 'icon-rss2-fill',
        'url'   => 'https://feedly.com/i/subscription/feed%2Fhttps%3A%2F%2Fgamewidth.net%2Ffeed%2F',
        'icon'  => 'rss2',
      ),
    );

    foreach ($social_icons as $icon) :
    ?>
      <div class="icon-container">
        <a class="<?php echo $icon['class']; ?>" href="<?php echo esc_url($icon['url']); ?>" target="_blank" rel="noopener noreferrer">
          <div class="icon <?php echo $icon['icon']; ?>">
            <svg class="sns-icon <?php echo $icon['class']; ?>"><use xlink:href="#icon-<?php echo $icon['icon']; ?>"></use></svg><span class="name"></span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
 </div>
  <!--social-nav End-->