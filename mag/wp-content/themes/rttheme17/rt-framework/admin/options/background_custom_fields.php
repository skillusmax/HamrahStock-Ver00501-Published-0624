<?php
#-----------------------------------------
#	RT-Theme background_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Background Options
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
					"name"			=> "_background_image_url",
					"title"			=> __("تصویر پس زمینه",'rt_theme_admin'),
					"description"		=> __('لطفا یک تصویر انتخاب و یا آدرس اینترنتی ارسال تصویر را وارد کنید.','rt_theme_admin'),
					"type"			=> "upload",
				),

				array(
					"title" 			=> __("گزینه های نمایش",'rt_theme_admin'), 
					"type" 			=> "heading"
				),

				array(
				"title"      => __("موقعیت",'rt_theme_admin'),
				"name"        => "_background_position",
				"options"   => array(		
								"left"         =>"چسب",
								"center"       =>"وسط",
								"right"        =>"راست"
								), 
								
				"hr"        => "true",
				"type"      => "radio"),

				array(
				"title"      => __("تکرار",'rt_theme_admin'),
				"name"        => "_background_repeat",
				"options"   => array(		
							"repeat"       =>"کاشی",
					"repeat-x"     =>"کاشی به صورت افقی",
					"repeat-y"     =>"کاشی به صورت عمودی",
					"no-repeat"    =>"بدون تکرار"
					), 					
				"hr"        => "true",
				"type"      => "radio"),
			
	array(
	"name"      => __("پیوست",'rt_theme_admin'),
	"id"        => THEMESLUG."_background_attachment",
	"options"   => array(		
					"Scroll"        =>"اسکرول",
					"Fixed"         =>"ثابت"  
					), 					
				"hr"        => "true",
				"type"      => "radio"), 


				array(
				"title" 	=> __("100٪ تصویر پس زمینه",'rt_theme_admin'),
				"description" 	=> __('','rt_theme_admin'),
				"name" 	=> "_full_width_background", 
				"hr"      => "true",
				"type"	 => "checkbox"),
			
			
				array(
				"title"      => __("رنگ پس زمینه",'rt_theme_admin'),
				"description" 		=> __('','rt_theme_admin'),
				"name"        => "_background_color",
				"type"      => "colorpicker"),
			
			
			
				array(
				"title" 		=> __("روکش زمینه",'rt_theme_admin'), 
				"type" 		=> "heading"),
			
			
				array(
				"title"      	=> __("روی هم قرار دادن تصویر",'rt_theme_admin'),
				"description"  => __('','rt_theme_admin'),
				"name"        	=> "_background_overlay_image_url",
				"hr"       	=> "true",
				"type"      	=> "upload"),
			
				array(
				"title" 		=> __("روشن / خاموش کردن پس زمینه",'rt_theme_admin'),
				"name" 		=> "_enable_background_overlay",  
				"default"		=> "checked",
				"type"		=> "checkbox"),

				array(
				"name" 			=> "_rt_hidden", 
				"statical_value"	=> "saved",
				"type"			=> "hidden"),
	 
	);

	$settings  = array( 
		"name"		=> THEMENAME ." گزینه های پس زمینه",
		"scope"		=> array('post','page','portfolio','products','product'),
		"slug"		=> "rt_background_custom_fields_template",
		"capability"	=> "edit_post",
		"context"		=> "normal",
		"priority"	=> "default"
	);

?>