<?php

$options = array (


	array(
	"name"      => __("آیکون سفارشی",'rt_theme_admin'),
	"desc"      => __("(16px X 16px ) فاویکون",'rt_theme_admin'),
	"id"        => THEMESLUG."_favicon_url",
	"type"      => "text"),	   


	
	array(
	"name"      => __("موقعیت سایدبار",'rt_theme_admin'), 
	"type"      => "heading"),
	
	array(
	"name"      => __("موقعیت پیش فرض سایدبار برای صفحات فرعی",'rt_theme_admin'),
	"desc"      => __("موقعیت سایدبار را انتخاب کنید.",'rt_theme_admin'),
	"id"        => THEMESLUG."_sidebar_position",
	"options"   =>  array(
	"right"     => "راست", 
	"left"      => "چپ",
	),
	"default"   => "راست",
	"type"      => "select"),	
	
	
	array(
	"name"      => __("گوگل آنالیز",'rt_theme_admin'), 
	"type"      => "heading"), 
	
	array(
	"name"      => __("کد گوگل آنالیز",'rt_theme_admin'),
	"desc"      => __("کد گوگل آنالیز و یا هر کد ردیابی دیگر ",'rt_theme_admin'),
	"id"        => THEMESLUG."_google_analytics",
	"type"      => "textarea",				
	),

	array(
	"name"      => __("صفحه نظرات",'rt_theme_admin'), 
	"type"      => "heading"), 
	array(
	"name"      => __("اجازه ارسال نظرات در صفحات",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_allow_page_comments",
	"type"      => "checkbox"
	), 			

	array(
	"name"      => __("اطلاعیه تکمیلی",'rt_theme_admin'), 
	"type"      => "heading"), 
	array(
	"name"      => __("بستن به روز رسانی اطلاعیه ها",'rt_theme_admin'),
	"desc"      => __(""),				
	"id"        => THEMESLUG."_update_notifications",
	"type"      => "checkbox",
	"default"	=> "on"
	),
	
	array(
	"name"      => __(" WPML پلاگین",'rt_theme_admin'), 
	"type"      => "heading"), 
	array(
	"name"      => __("نمایش پرچم",'rt_theme_admin'),
	"desc"      => __("نمایش پرچم های زبان افزونه WPML در بالای صفحه.",'rt_theme_admin'),				
	"id"        => THEMESLUG."_show_flags",
	"default"   => "checked",
	"type"      => "checkbox",
	),

	array(
	"name"      => __("فضاهای کد رایگان",'rt_theme_admin'), 
	"type"      => "heading"), 

	array(
		"name" => __("Info",'rt_theme_admin'),
		"desc" => __("شما می توانید کدهای خود را با استفاده از زمینه های زیر قرار دهید." ,'rt_theme_admin'),
		"type" => "info",
	),

	array(
	"name"      => __("فضا برای قبل از &lt;/head&gt;",'rt_theme_admin'),
	"id"        => THEMESLUG."_space_for_head",
	"type"      => "textarea",				
	),

	array(
	"name"      => __("فضا برای قبل از &lt;/body&gt;",'rt_theme_admin'),
	"id"        => THEMESLUG."_space_for_footer",
	"type"      => "textarea",				
	),

); 
?>