<?php

$options = array (

	
	array(
	"name"      => __("تصویر پس زمینه",'rt_theme_admin'),
	"desc"      => __('لطفا یک تصویر انتخاب و یا آدرس اینترنتی ارسال تصویر را وارد کنید.','rt_theme_admin'),
	"id"        => THEMESLUG."_background_image_url",
	"hr"        => "true",
	"type"      => "upload"),
	
	
	array(
	"name"      => __("تصاویر پس زمینه به صورت تصادفی",'rt_theme_admin'),
	"desc"      => __("برای فعال شدن یک آدرس اینترنتی را وارد کنید.",'rt_theme_admin'),
	"id"        => THEMESLUG."_background_image_urls",
	"help"      => "true",
	"type"      => "textarea"),

	array(
	"name" 		=> __("گزینه های نمایش",'rt_theme_admin'), 
	"type" 		=> "heading"),

	array(
	"name"      => __("موقعیت",'rt_theme_admin'),
	"id"        => THEMESLUG."_background_position",
	"options"   => array(		
					"left"         =>"چپ",
					"center"       =>"وسط",
					"right"        =>"راست"
					), 
					
	"hr"        => "true",
	"type"      => "radio"),

	array(
	"name"      => __("تکرار",'rt_theme_admin'),
	"id"        => THEMESLUG."_background_repeat",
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
	"name" 	=> __("100٪ تصویر پس زمینه",'rt_theme_admin'),
	"desc" 	=> __(''),
	"id" 	=> THEMESLUG."_full_width_background", 
	"hr"      => "true",
	"type"	 => "checkbox"),


	array(
	"name"      => __("رنگ پس زمینه",'rt_theme_admin'),
	"desc" 		=> __('','rt_theme_admin'),
	"id"        => THEMESLUG."_background_color",
	"type"      => "colorpicker"),



	array(
	"name" 		=> __("روکش زمینه",'rt_theme_admin'), 
	"type" 		=> "heading"),


	array(
	"name"      => __("روی هم قرار دادن تصویر",'rt_theme_admin'),
	"desc"      => __('','rt_theme_admin'),
	"id"        => THEMESLUG."_background_overlay_image_url",
	"hr"        => "true",
	"type"      => "upload"),

	array(
	"name" 		=> __("روشن / خاموش کردن پس زمینه",'rt_theme_admin'),
	"id" 		=> THEMESLUG."_enable_background_overlay", 
	"hr"      	=> "true",
	"default"		=> "checked",
	"type"		=> "checkbox"),

); 
?>