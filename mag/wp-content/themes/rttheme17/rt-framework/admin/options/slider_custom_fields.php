<?php
#-----------------------------------------
#	RT-Theme slider_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Slider Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/

$customFields = array(


			array(
				"name"			=> "slide_text",
				"title"			=> __("متن اسلایدر",'rt_theme_admin'),
				"type"			=> "textarea"
			),

			array(
				"name"			=> "custom_link", 
				"title"			=> __("لینک های سفارشی",'rt_theme_admin'),
				"type"			=> "text" 
			),

			array(
				"name"			=> "hide_titles",
				"title"			=> __("عنوان و متن ها",'rt_theme_admin'), 
				"description"		=> "روشن و خاموش کردن عنوان و متن اسلایدر",
				"type"			=> "checkbox",
				"default"			=> "checked"
			),
			  
);

$settings  = array( 
	"name"		=> THEMENAME ." تنظیمات اسلایدر",
	"scope"		=> "slider",
	"slug"		=> "rt_slider_custom_fields",
	"capability"	=> "edit_post",
	"context"		=> "normal",
	"priority"	=> "high" 
);