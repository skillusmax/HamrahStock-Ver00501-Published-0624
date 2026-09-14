<?php
$options = array (
	
	array(
	"name"        => __("Info",'rt_theme_admin'),
	"desc"        => __('استفاده از این گزینه ها برای سفارشی کردن منوی اصلی.','rt_theme_admin'),
	"type"        => "info"),		
	
	array(
	"name"        => __("رنگ فونت آیتم های منو ",'rt_theme_admin'), 
	"type"        => "heading"
	),
	
	array(
	"name"        => __("منوی سفارشی رنگ فونت - سطح اول",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_font_color",
	"hr"          => "true",
	"default"     => "#949494",
	"dont_save"   => "true",	 				   
	"type"        => "colorpicker"),

	array(
	"name"        => __("منوی سفارشی رنگ فونت - سطح اول (حالت ماوس)",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_font_color_hover",
	"hr"          => "true",
	"default"     => "#ffffff",
	"dont_save"   => "true",	 				   
	"type"        => "colorpicker"),
	
	array(
	"name"        => __("منوی سفارشی رنگ فونت - سطح دوم",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_font_sub_color",
	"hr"          => "true",
	"default"     => "#ffffff",
	"dont_save"   => "true",	 
	"type"        => "colorpicker"),
	
	array(
	"name"        => __("منوی سفارشی رنگ فونت - زیرسطح (حالت ماوس) ",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_font_color_sub_hover",
	"default"     => "#ffffff",
	"dont_save"   => "true",
	"type"        => "colorpicker"),

	array(
	"name"        => __("رنگ پس زمینه آیتم های منو ",'rt_theme_admin'), 
	"type"        => "heading"
	),

		array(
		 
		"desc"        => __('','rt_theme_admin'),
		"hr"          => "true",
		"type"        => "info_text"),	

	array(
	"name"        => __("رنگ سفارشی منو پس زمینه - سطح اول",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_background_color",
	"hr"          => "true",	 				   
	"type"        => "colorpicker"
	),
	
	array(
	"name"        => __("منوی سفارشی رنگ پس زمینه - زیرسطح",'rt_theme_admin'),
	"id"          => THEMESLUG."_menu_sub_background_color",
	"hr"          => "true", 				   
	"type"        => "colorpicker"
	),
);

 
?>