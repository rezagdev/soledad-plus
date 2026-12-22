<?php
/**
 * Demo 02 manifest.
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'id'       => 'demo-02',
	'name'     => 'کلینیک زیبایی',
	'category' => 'sp_ariana',
	'widgets'  => array(
        array(
            'file'  => 'widgets/class-header.php',
            'class' => 'SP_Demo_Ariana_Header_Widget',
        ),
        array(
            'file'  => 'widgets/class-hero.php',
            'class' => 'SP_Demo_Ariana_Hero_Widget',
        ),
        array(
            'file'  => 'widgets/class-about.php',
            'class' => 'SP_Demo_Ariana_About_Widget',
        ),
        array(
            'file'  => 'widgets/class-stats.php',
            'class' => 'SP_Demo_Ariana_Stats_Widget',
        ),
        array(
            'file'  => 'widgets/class-services.php',
            'class' => 'SP_Demo_Ariana_Services_Widget',
        ),
        array(
            'file'  => 'widgets/class-doctors.php',
            'class' => 'SP_Demo_Ariana_Doctors_Widget',
        ),
        array(
            'file'  => 'widgets/class-process.php',
            'class' => 'SP_Demo_Ariana_Process_Widget',
        ),
        array(
            'file'  => 'widgets/class-gallery.php',
            'class' => 'SP_Demo_Ariana_Gallery_Widget',
        ),
        array(
            'file'  => 'widgets/class-testimonials.php',
            'class' => 'SP_Demo_Ariana_Testimonials_Widget',
        ),
        array(
            'file'  => 'widgets/class-faq.php',
            'class' => 'SP_Demo_Ariana_Faq_Widget',
        ),
        array(
            'file'  => 'widgets/class-articles.php',
            'class' => 'SP_Demo_Ariana_Articles_Widget',
        ),
        array(
            'file'  => 'widgets/class-cta.php',
            'class' => 'SP_Demo_Ariana_Cta_Widget',
        ),
        array(
            'file'  => 'widgets/class-booking.php',
            'class' => 'SP_Demo_Ariana_Booking_Widget',
        ),
        array(
            'file'  => 'widgets/class-contact.php',
            'class' => 'SP_Demo_Ariana_Contact_Widget',
        ),
        array(
            'file'  => 'widgets/class-footer.php',
            'class' => 'SP_Demo_Ariana_Footer_Widget',
        ),
    ),
);


