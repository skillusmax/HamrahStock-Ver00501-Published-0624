<?php

$options = array (

	array(
	"name"    => __("Info",'rt_theme_admin'),
	"desc"    => __('این گزینه تنها با رده پست، بایگانی و صفحات پست مرتبط می باشد.','rt_theme_admin'),
	"type"    => "info"),				
 
	array(
	"name"    => __("جعبه اطلاعات در زیر پست ها",'rt_theme_admin'),
	"id"      => THEMESLUG."_hide_author_info",
	"desc"    => 'شما می توانید یک باکس اطلاعات در زیر پست ها در مورد نویسنده پست نوشته قرار دهید. </a>.',
	"hr"		=> "true",
	"type"    => "checkbox"), 
 
	array(
	"name"    => __("فرمت تاریخ",'rt_theme_admin'),
	"id"      => THEMESLUG."_date_format",
	"default" => "F j, Y",
	"desc"    => "<a href='http://codex.wordpress.org/Formatting_Date_and_Time' target='_blank'>Formatting Date and Time</a>",
	"hr"		=> "true",
	"type"    => "text"),	 

	array(
	"name"      => __("مخفی کردن نویسنده",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_hide_author",
	"type"      => "checkbox",
	"hr"		=> "true",
	"default"   => "on",
	),

	array(
	"name"      => __("مخفی کردن دسته بندی ها",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_hide_categories",
	"type"      => "checkbox",
	"hr"		=> "true",
	"default"   => "on",
	), 		

	array(
	"name"      => __("مخفی کردن تاریخ بزرگ",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_hide_dates",
	"hr"		=> "true",
	"type"      => "checkbox"
	),

	array(
	"name"      => __(" مخفی کردن تعداد دیدگاه",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_hide_commnent_numbers",
	"hr"		=> "true",
	"type"      => "checkbox"
	), 	

	array(
	"name"      => __("نمایش تاریخ کوچک",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),				
	"id"        => THEMESLUG."_show_small_dates",
	"type"      => "checkbox"
	), 		

	array(
	"name"    => __("گزینه های سایدبار برای وبلاگ",'rt_theme_admin'), 
	"type"    => "heading"), 

	array(
	"name"    => __("حالت پیش فرض موقعیت سایدبار برای وبلاگ",'rt_theme_admin'),
	"desc"    => __('','rt_theme_admin'),
	"id"      => THEMESLUG."_sidebar_position_blog",
	"select"  => __("انتخاب کنید",'rt_theme_admin'),
				"options" =>  array(
				"right"   => 	"محتوا + سایدبار راست", 
				"left"    => 	"محتوا + سایدبار سمت چپ",
				"full"    => 	"عرض کامل - بدون سایدبار",
				),
	"hr"      => true,
	"default" => "right",
	"type"    => "select"),				

); 
?>