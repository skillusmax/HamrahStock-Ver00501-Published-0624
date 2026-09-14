<?php
#-----------------------------------------
#	RT-Theme page_header_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Page Header Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/ 
	
	$customFields = array(

				array(
					"description" 		=> __("",'rt_theme_admin'), 
					"type" 			=> "info_text_only",
					"hr"        => "true",
				),

				array(
					"name"			=> "_header_background_image",
					"title"			=> __("سربرگ تصویر پس زمینه",'rt_theme_admin'),
					"description"		=> "",
					"type"			=> "upload"
				),

  				array(
					"title"			 => __("برنامه نویسی سفارشی و یا کد کوتاه",'rt_theme_admin'), 
					"type"			 => "heading"
				),

 				array(
					"name"			=> "_header_text",
					"title"			=> __("فضای کد رایگان برای کاربران پیشرفته",'rt_theme_admin'),
					"description"		=> "",
					"type"			=> "textarea",
					"hr"				=> "true"
				),

				array(
					"title" 		=> __("غیر فعال کردن هدر تصویر و متن برای این مطلب",'rt_theme_admin'),
					"name" 		=> "_disable_header_image",   
					"type"		=> "checkbox"
				),
	);

	$settings  = array( 
		"name"		=> THEMENAME ."گزینه های هدر",
		"scope"		=> array('post','page','portfolio','products','product'),
		"slug"		=> "rt_page_header_custom_fields_template",
		"capability"	=> "edit_post",
		"context"		=> "normal",
		"priority"	=> "default"
	);

?>