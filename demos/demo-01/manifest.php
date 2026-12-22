<?php
/**
 * Demo 01 manifest.
 *
 * @package LandingBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'id'       => 'demo-01',
	'name'     => 'دنتال پلاس',
	'category' => 'sp_dental_plus',
	'widgets'  => array(
		array(
			'file'  => 'widgets/class-header.php',
			'class' => 'SP_Demo_Dental_Plus_Header_Widget',
		),
		array(
			'file'  => 'widgets/class-hero.php',
			'class' => 'SP_Demo_Dental_Plus_Hero_Widget',
		),
        array(
            'file' => 'widgets/class-about.php',
            'class' => 'SP_Demo_Dental_Plus_About_Widget',
        ),
        array(
            'file'  => 'widgets/class-services.php',
            'class' => 'SP_Demo_Dental_Plus_Services_Widget',
        ),
        array(
            'file'  => 'widgets/class-why.php',
            'class' => 'SP_Demo_Dental_Plus_Why_Widget',
        ),
        array(
            'file'  => 'widgets/class-doctors.php',
            'class' => 'SP_Demo_Dental_Plus_Doctors_Widget',
        ),
        array(
            'file'  => 'widgets/class-gallery.php',
            'class' => 'SP_Demo_Dental_Plus_Gallery_Widget',
        ),
        array(
            'file'  => 'widgets/class-process.php',
            'class' => 'SP_Demo_Dental_Plus_Process_Widget',
        ),
        array(
            'file'  => 'widgets/class-trusr.php',
            'class' => 'SP_Demo_Dental_Plus_Trust_Widget',
        ),
        array(
            'file'  => 'widgets/class-testimonials.php',
            'class' => 'SP_Demo_Dental_Plus_Testimonials_Widget',
        ),
        array(
            'file'  => 'widgets/class-faq.php',
            'class' => 'SP_Demo_Dental_Plus_Faq_Widget',
        ),
        array(
            'file'  => 'widgets/class-booking.php',
            'class' => 'SP_Demo_Dental_Plus_Booking_Widget',
        ),
        array(
            'file'  => 'widgets/class-contact.php',
            'class' => 'SP_Demo_Dental_Plus_Contact_Widget',
        ),
        array(
            'file'  => 'widgets/class-footer.php',
            'class' => 'SP_Demo_Dental_Plus_Footer_Widget',
        ),
	),
);
