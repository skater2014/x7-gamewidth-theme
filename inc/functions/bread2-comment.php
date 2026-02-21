<?php
/**
 * Breadcrumb (Schema.org BreadcrumbList)
 * - genshin_updated (CPT)
 * - tax: news / new-character
 * - normal post / page
 */

function breadcrumb2(): string {

    $items = [];
    $pos   = 1;

    // =========================
    // Home
    // =========================
    $items[] = breadcrumb_item(
        home_url('/'),
        'Gaming Blog',
        $pos++
    );

    // =========================
    // Taxonomy archive
    // =========================
    if (is_tax()) {
        $term = get_queried_object();

        if ($term && !is_wp_error($term)) {

            // 親リンク（必要な場合だけ）
            if ($term->taxonomy === 'news') {
                $items[] = breadcrumb_item(
                    get_post_type_archive_link('post'),
                    'News',
                    $pos++
                );
            }

            if ($term->taxonomy === 'new-character') {
                $items[] = breadcrumb_item(
                    get_post_type_archive_link('genshin_updated'),
                    'New Character',
                    $pos++
                );
            }

            // 現在のターム
            $items[] = breadcrumb_current(
                $term->name,
                $pos++
            );
        }

        return breadcrumb_wrap($items);
    }

    // =========================
    // CPT archive
    // =========================
    if (is_post_type_archive('genshin_updated')) {
        $items[] = breadcrumb_current(
            'Genshin Updated',
            $pos++
        );

        return breadcrumb_wrap($items);
    }

    // =========================
    // Single: genshin_updated
    // =========================
    if (is_singular('genshin_updated')) {

        $items[] = breadcrumb_item(
            home_url('/genshin-impact/genshin_updated/'),
            'Genshin Updated',
            $pos++
        );

        $items[] = breadcrumb_current(
            get_the_title(),
            $pos++
        );

        return breadcrumb_wrap($items);
    }

    // =========================
    // Single: normal post
    // =========================
    if (is_singular('post')) {

        $cats = get_the_category();
        if (!empty($cats)) {
            $cat = $cats[0];

            if ($cat->parent) {
                foreach (array_reverse(get_ancestors($cat->term_id, 'category')) as $ancestor) {
                    $items[] = breadcrumb_item(
                        get_category_link($ancestor),
                        get_cat_name($ancestor),
                        $pos++
                    );
                }
            }

            $items[] = breadcrumb_item(
                get_category_link($cat->term_id),
                $cat->name,
                $pos++
            );
        }

        $items[] = breadcrumb_current(
            get_the_title(),
            $pos++
        );

        return breadcrumb_wrap($items);
    }

    // =========================
    // Page
    // =========================
    if (is_page()) {

        $ancestors = array_reverse(get_post_ancestors(get_the_ID()));
        foreach ($ancestors as $ancestor) {
            $items[] = breadcrumb_item(
                get_permalink($ancestor),
                get_the_title($ancestor),
                $pos++
            );
        }

        $items[] = breadcrumb_current(
            get_the_title(),
            $pos++
        );

        return breadcrumb_wrap($items);
    }

    // =========================
    // Fallback (search / tag / 404)
    // =========================
    if (is_search()) {
        $items[] = breadcrumb_current(
            'Search: ' . get_search_query(),
            $pos++
        );
    }

    if (is_tag()) {
        $items[] = breadcrumb_current(
            single_tag_title('', false),
            $pos++
        );
    }

    if (is_404()) {
        $items[] = breadcrumb_current(
            '404 Not Found',
            $pos++
        );
    }

    return breadcrumb_wrap($items);
}

/* =========================
   Helpers
========================= */

function breadcrumb_item(string $url, string $label, int $pos): string {
    return sprintf(
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a itemprop="item" href="%s"><span itemprop="name">%s</span></a>
            <meta itemprop="position" content="%d" />
        </li>',
        esc_url($url),
        esc_html($label),
        $pos
    );
}

function breadcrumb_current(string $label, int $pos): string {
    return sprintf(
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <span itemprop="name">%s</span>
            <meta itemprop="position" content="%d" />
        </li>',
        esc_html($label),
        $pos
    );
}

function breadcrumb_wrap(array $items): string {
    return '<nav id="breadcrumb" class="clearfix">
        <ol itemscope itemtype="https://schema.org/BreadcrumbList">'
        . implode("\n", $items) .
        '</ol>
    </nav>';
}
