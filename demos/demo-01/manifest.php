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
			'file'  => 'widgets/class-features.php',
			'class' => 'SP_Demo_Dental_Plus_About_Widget',
		),
	),
);
