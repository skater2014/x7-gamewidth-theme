<?php
class Custom_Mega_Menu_Walker extends Walker_Nav_Menu {

    private $mega_mode = 'none';

    private $swiper_parent_classes = [
        'is-mega-swiper',
        'mega-beginner',
        'is-mega',
        'menu-item-has-mega',
    ];

    private $columns_parent_classes = [
        'mega-menu',
    ];

    public function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args = [], &$output = '' ) {
        if ( ! $element ) return;

        $id_field = $this->db_fields['id'];
        $args0 = (is_array($args) && !empty($args)) ? $args[0] : $args;

        if ( isset($children_elements[$element->$id_field]) && !empty($children_elements[$element->$id_field]) ) {
            if ( is_object($args0) ) $args0->has_children = true;
        }
        parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);

        if ( $depth === 0 && $this->mega_mode === 'swiper' ) {
            $output .= "\n{$indent}<div class=\"mega-panel mega-swiper swiper\" role=\"region\">\n";
            $output .= "{$indent}\t<ul class=\"sub-menu\" role=\"menu\">\n";
        } else {
            $output .= "\n{$indent}\t<ul class=\"sub-menu\" role=\"menu\">\n";
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat("\t", $depth);

        if ( $depth === 0 && $this->mega_mode === 'swiper' ) {
            $output .= "{$indent}\t</ul>\n";
            $output .= "{$indent}\t<div class=\"swiper-button-prev\"></div>\n";
            $output .= "{$indent}\t<div class=\"swiper-button-next\"></div>\n";
            $output .= "{$indent}\t<div class=\"swiper-pagination\"></div>\n";
            $output .= "{$indent}</div>\n";
        } else {
            $output .= "{$indent}\t</ul>\n";
        }
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        $indent  = $depth ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? [] : (array) $item->classes;

        // depth=0 のときだけモード判定
        if ( $depth === 0 ) {
            $is_columns_parent = $this->has_any_class($classes, $this->columns_parent_classes);
            $is_swiper_parent  = $this->has_any_class($classes, $this->swiper_parent_classes);

            // 競合防止：columns優先
            if ( $is_columns_parent ) {
                $this->mega_mode = 'columns';
            } elseif ( $is_swiper_parent ) {
                $this->mega_mode = 'swiper';
            } else {
                $this->mega_mode = 'none';
            }

            // Swiper親なら is-mega-swiper を付与（CSS/JS用）
            if ( $this->mega_mode === 'swiper' && !in_array('is-mega-swiper', $classes, true) ) {
                $classes[] = 'is-mega-swiper';
            }
        }

        // has_children を付与
        $has_children = false;
        if ( is_array($args) && !empty($args) && is_object($args[0]) && !empty($args[0]->has_children) ) {
            $has_children = true;
        } elseif ( is_object($args) && !empty($args->has_children) ) {
            $has_children = true;
        }
        if ( $has_children ) $classes[] = 'has-dropdown';

        $classes[]  = 'menu-item-' . $item->ID;
        $class_attr = $classes ? ' class="' . esc_attr(implode(' ', array_map('sanitize_html_class', $classes))) . '"' : '';

        // li 開始
        $output .= $indent . '<li id="menu-item-' . esc_attr($item->ID) . '"' . $class_attr . '>';

        /**
         * =========================================================
         * ★追加：3カラム mega-menu の「title-category」は a ではなく span
         * =========================================================
         * 例：Best Tierlist SS / S / A をクリックさせたくない（見出し扱い）
         */
        if ( $this->mega_mode === 'columns' && $depth >= 1 && in_array('title-category', $classes, true) ) {

            $title = apply_filters('the_title', $item->title, $item->ID);

            $item_output  = isset($args->before) ? $args->before : '';
            $item_output .= '<span class="mega-sub-label" aria-hidden="false">';
            $item_output .= ( isset($args->link_before) ? $args->link_before : '' ) . $title . ( isset($args->link_after) ? $args->link_after : '' );
            $item_output .= '</span>';
            $item_output .= isset($args->after) ? $args->after : '';

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
            return; // ★ここで終了（a を出さない）
        }

        /**
         * =========================================================
         * A) Swiperメガ：子（depth>=1）をカード化
         * =========================================================
         */
        $is_swiper_child = ($depth >= 1) && ($this->mega_mode === 'swiper');
        if ( $is_swiper_child ) {

            $source_id = (int) get_post_meta($item->ID, 'mega_source_post_id', true);
            if ( !$source_id && $item->type === 'post_type' && !empty($item->object_id) ) {
                $source_id = (int) $item->object_id;
            }

            $href = '';
            if ( $source_id ) $href = get_permalink($source_id);
            if ( !$href && !empty($item->url) ) $href = $item->url;
            if ( !$href ) $href = '#';

            $atts = [
                'href'   => $href,
                'title'  => !empty($item->attr_title) ? $item->attr_title : '',
                'target' => !empty($item->target)     ? $item->target     : '',
                'rel'    => !empty($item->xfn)        ? $item->xfn        : '',
            ];
            $attributes = $this->build_attributes($atts);

            $title      = apply_filters('the_title', $item->title, $item->ID);
            $title_text = wp_strip_all_tags($title);
            $title_html = '<span class="menu-image-title">' . esc_html($title_text) . '</span>';

            $media_html = '';
            if ( $source_id ) {
                if ( has_post_thumbnail($source_id) ) {
                    $img = get_the_post_thumbnail($source_id, [600, 338], [
                        'class'    => 'menu-thumb-image',
                        'loading'  => 'lazy',
                        'decoding' => 'async',
                    ]);
                    $media_html = '<a' . $attributes . ' class="menu-media-link" aria-label="' . esc_attr($title_text) . '">' . $img . '</a>';
                } else {
                    $type     = get_post_meta($source_id, 'page_featured_type', true);
                    $video_id = get_post_meta($source_id, 'page_video_id', true);

                    if ( $type === 'youtube' && $video_id ) {
                        $media_html = '<lite-youtube videoid="' . esc_attr($video_id) . '" class="menu-thumb-video" title="YouTube"></lite-youtube>';
                    } elseif ( $type === 'vimeo' && $video_id ) {
                        $media_html = '<lite-vimeo videoid="' . esc_attr($video_id) . '" class="menu-thumb-video" title="Vimeo"></lite-vimeo>';
                    }
                }
            }

            $item_output  = isset($args->before) ? $args->before : '';
            $item_output .= '<div class="menu-card">';

            if ( $media_html ) {
                $item_output .= '<div class="menu-media">' . $media_html . '</div>';
            }

            $item_output .= '<a' . $attributes . ' class="menu-title-link">' . $title_html . '</a>';

            if ( !empty($item->description) ) {
                $item_output .= '<div class="menu-desc">' . wp_kses_post($item->description) . '</div>';
            }

            $item_output .= '</div>';
            $item_output .= isset($args->after) ? $args->after : '';

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
            return;
        }

/**
 * B) 3カラム mega-menu 親：最初のリンクは <a>（span不要）
 */
if ( $depth === 0 && $this->mega_mode === 'columns' ) {

  $atts = [
    'href'   => !empty($item->url)        ? $item->url        : '#',
    'title'  => !empty($item->attr_title) ? $item->attr_title : '',
    'target' => !empty($item->target)     ? $item->target     : '',
    'rel'    => !empty($item->xfn)        ? $item->xfn        : '',
  ];
  $attributes = $this->build_attributes($atts);

  $title = apply_filters('the_title', $item->title, $item->ID);

  $item_output  = isset($args->before) ? $args->before : '';
  $item_output .= '<a' . $attributes . ' class="mega-parent-label" aria-haspopup="' . ($has_children ? 'true' : 'false') . '">';
  $item_output .= ( isset($args->link_before) ? $args->link_before : '' ) . $title . ( isset($args->link_after) ? $args->link_after : '' );
  $item_output .= '</a>';
  $item_output .= isset($args->after) ? $args->after : '';

  $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
  return;
}


        /**
         * C) 通常描画
         */
        $atts = [
            'href'   => !empty($item->url)        ? $item->url        : '#',
            'title'  => !empty($item->attr_title) ? $item->attr_title : '',
            'target' => !empty($item->target)     ? $item->target     : '',
            'rel'    => !empty($item->xfn)        ? $item->xfn        : '',
        ];
        $attributes = $this->build_attributes($atts);

        $title = apply_filters('the_title', $item->title, $item->ID);

        $item_output  = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= ( isset($args->link_before) ? $args->link_before : '' ) . $title . ( isset($args->link_after) ? $args->link_after : '' );
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= "</li>\n";
    }

    private function build_attributes( array $atts ) {
        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( $value === '' || $value === null ) continue;
            $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
            $attributes .= ' ' . $attr . '="' . $value . '"';
        }
        return $attributes;
    }

    private function has_any_class( array $classes, array $needles ) {
        foreach ( $needles as $n ) {
            if ( in_array($n, $classes, true) ) return true;
        }
        return false;
    }
}
