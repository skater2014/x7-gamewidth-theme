<?php
/*
Plugin Name: Ad Banner Widget
Description: Adds a custom widget for displaying ad banners with scroll-triggered visibility.
Version: 1.0
Author: Your Name
*/

class Custom_Ad_Banner_Widget extends WP_Widget {

    // ウィジェットの登録
    public function __construct() {
        parent::__construct(
            'custom_ad_banner_widget',
            'カスタム広告バナー',
            array('description' => '広告バナーを表示するためのカスタムウィジェット')
        );
    }

    // ウィジェットのフォーム
    public function form($instance) {
        // ウィジェットのフォームを表示するコードをここに追加
        $banner_image_url = isset($instance['banner_image_url']) ? esc_url($instance['banner_image_url']) : '';
        $banner_link_url = isset($instance['banner_link_url']) ? esc_url($instance['banner_link_url']) : '';
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('banner_image_url'); ?>">バナー画像のURL:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('banner_image_url'); ?>" name="<?php echo $this->get_field_name('banner_image_url'); ?>" type="text" value="<?php echo esc_attr($banner_image_url); ?>" />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('banner_link_url'); ?>">バナーリンクのURL:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('banner_link_url'); ?>" name="<?php echo $this->get_field_name('banner_link_url'); ?>" type="text" value="<?php echo esc_attr($banner_link_url); ?>" />
        </p>
        <?php
    }

    // ウィジェットの表示
    public function widget($args, $instance) {
        // ウィジェットの表示を行うコードをここに追加
        $banner_image_url = isset($instance['banner_image_url']) ? esc_url($instance['banner_image_url']) : '';
        $banner_link_url = isset($instance['banner_link_url']) ? esc_url($instance['banner_link_url']) : '';

        // ページ読み込み時にポップアップを表示するJavaScriptコードを追加
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var scrollBanner = document.getElementById('scrollBanner');

                if (scrollBanner) {
                    // バナーがスクロールされたときのアクションを追加
                    window.addEventListener('scroll', function () {
                        // ここでスクロールに応じてバナーを表示する処理を追加
                        if (window.scrollY > 100) { // 例: スクロールが100ピクセル以上の場合に表示
                            scrollBanner.style.display = 'block';
                        } else {
                            scrollBanner.style.display = 'none';
                        }
                    });
                }
            });
        </script>
        <?php

        // ウィジェットのHTMLを生成
        $widget_html = '<div id="scrollBanner" style="display: none;">';
        $widget_html .= '<a href="' . $banner_link_url . '" target="_blank">';
        $widget_html .= '<img src="' . $banner_image_url . '" alt="広告バナー" loading="lazy" id="imageBanner">';
        $widget_html .= '</a>';
        $widget_html .= '</div>';

        // ウィジェットのHTMLを出力
        echo $widget_html;
    }
}

// カスタム広告バナーウィジェットの登録
function register_custom_ad_banner_widget() {
    register_widget('Custom_Ad_Banner_Widget');
}
add_action('widgets_init', 'register_custom_ad_banner_widget');
