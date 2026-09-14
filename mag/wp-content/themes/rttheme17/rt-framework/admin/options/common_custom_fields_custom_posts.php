<?php
#-----------------------------------------
#	RT-Theme rt_common_custom_fields_custom_posts.php
#	version: 1.0
#-----------------------------------------

#
# 	Common Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/


	#
	#	Get all templates
	#
	
	$options =  array(
			"right" 	=> 	"محتوای + سایدبار راست", 
			"left" 	=> 	"محتوای + سایدبار سمت چپ",
			"full" 	=> 	"عرض کامل - بدون سایدبار",
	);
	
	$customFields = array(
		array(
			"title" 			=> __("انتخاب الگوی قالب",'rt_theme_admin'), 
			"name"			=> "custom_sidebar_position",
			"description" 		=> __('یک الگو برای این مطلب انتخاب کنید.','rt_theme_admin'),
			"options" 		=>  $options,
			"select" 			=> __("انتخاب یک الگو",'rt_theme_admin'), 
			"type" 			=> "select"
		),
	);

	$settings  = array( 
		"name"		=> THEMENAME ." گزینه های قالب",
		"scope"		=> array('products','portfolio','product'),
		"slug"		=> "rt_common_custom_fields_custom_posts",
		"capability"	=> "edit_post",
		"context"		=> "side",
		"priority"	=> "default"
	);

?>