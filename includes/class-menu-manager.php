<?php

if (!defined('ABSPATH')) {
exit;
}

/**
* افزودن کلاس iv-nav-link به لینک‌های منوی دسکتاپ
*/
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
if (isset($args->menu_class) && 'iv-nav-menu' === $args->menu_class) {
$atts['class'] = (isset($atts['class']) ? $atts['class'] . ' ' : '') . 'iv-nav-link';
}
return $atts;
}, 10, 3);

/**
* Walker سفارشی برای منوی موبایل IV
*
* ساختار HTML اصلی را بازتولید می‌کند:
* <a href="..."><span>متن</span><svg>فلش</svg></a>
*/
if (!class_exists('IV_Mobile_Menu_Walker')) {

class IV_Mobile_Menu_Walker extends \Walker_Nav_Menu
{

public function start_lvl(&$output, $depth = 0, $args = null)
{
$indent = str_repeat("\t", $depth);
$output .= "\n$indent<ul class=\"iv-mmenu-submenu\">\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
    $indent = str_repeat("\t", $depth);
    $output .= "$indent</ul>\n";
}

public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
{
$indent = ($depth) ? str_repeat("\t", $depth) : '';

$classes = empty($item->classes) ? array() : (array)$item->classes;
$classes[] = 'menu-item-' . $item->ID;

$class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
$class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

$output .= $indent . '<li' . $class_names . '>';

$atts = array();
$atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
$atts['target'] = !empty($item->target) ? $item->target : '';
$atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
$atts['href'] = !empty($item->url) ? $item->url : '';
$atts['class'] = 'iv-mmenu-link';

$atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

$attributes = '';
foreach ($atts as $attr => $value) {
if (!empty($value)) {
$attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
}
}

$title = apply_filters('the_title', $item->title, $item->ID);

// ساختار اصلی HTML: <a><span>متن</span><svg>فلش</svg></a>
$item_output = $args->before;
$item_output .= '<a' . $attributes . '>';
$item_output .= '<span>' . $args->link_before . $title . $args->link_after . '</span>';
$item_output .= '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$item_output .= '</a>';
$item_output .= $args->after;

$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
}

public function end_el(&$output, $item, $depth = 0, $args = null)
{
$output .= "</li>\n";
}
}
}