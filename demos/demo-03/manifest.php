<?php
/**
 * Demo 03 manifest.
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
    'id'       => 'demo-03',
    'name'     => 'کافه رز ',
    'category' => 'sp_coffee_rose',
    'widgets'  => array(
        array(
            'file'  => 'widgets/class-header.php',
            'class' => 'SP_Demo_coffee_Rose_Header_Widget',
        ),
        array(
            'file'  => 'widgets/class-hero.php',
            'class' => 'SP_Demo_coffee_Rose_Hero_Widget',
        ),
        array(
            'file'  => 'widgets/class-about.php',
            'class' => 'SP_Demo_coffee_Rose_About_Widget',
        ),
        array(
            'file'  => 'widgets/class-menu.php',
            'class' => 'SP_Demo_coffee_Rose_Menu_Widget',
        ),
        array(
            'file'  => 'widgets/class-features.php',
            'class' => 'SP_Demo_coffee_Rose_Features_Widget',
        ),
        array(
            'file'  => 'widgets/class-gallery.php',
            'class' => 'SP_Demo_Coffee_Rose_Gallery_Widget',
        ),
        array(
            'file'  => 'widgets/class-events.php',
            'class' => 'SP_Demo_Coffee_Rose_Events_Widget',
        ),
        array(
            'file'  => 'widgets/class-testimonials.php',
            'class' => 'SP_Demo_Coffee_Rose_Testimonials_Widget',
        ),
        array(
            'file'  => 'widgets/class-faq.php',
            'class' => 'SP_Demo_Coffee_Rose_Faq_Widget',
        ),
        array(
            'file'  => 'widgets/class-reserve.php',
            'class' => 'SP_Demo_Coffee_Rose_Reserve_Widget',
        ),
        array(
            'file'  => 'widgets/class-contact.php',
            'class' => 'SP_Demo_Coffee_Rose_Contact_Widget',
        ),
        array(
            'file'  => 'widgets/class-footer.php',
            'class' => 'SP_Demo_Coffee_Rose_Footer_Widget',
        ),
    ),
);
