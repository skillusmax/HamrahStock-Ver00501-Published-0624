<?php

$codeSample= htmlspecialchars('<h4 class="alignright">تماس با ما: 0800 383 8883 </h4>');
$options = array (

	array(
	"name"      => __("لوگو",'rt_theme_admin'),
	"desc"      => __("لطفا یک فایل تصویری را انتخاب یا آدرس اینترنتی آن را وارد کنید.",'rt_theme_admin'),
	"id"        => THEMESLUG."_logo_url",
	"hr"        => "true",
	"type"      => "upload"),

	array(
	"name"      => __("نشان دادن پس زمینه لوگو",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),
	"id"        => THEMESLUG."_logo_container",
	"default"   => "checked",
	"type"      => "checkbox"),
 
	array(
	"name"      => __("هدر صفحه",'rt_theme_admin'), 
	"type"      => "heading"),

	array(
	"name"      => __("حالت پیش فرض سربرگ تصویر پس زمینه.",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),
	"id"        => THEMESLUG."_header_background_image",
	"hr"        => "true",
	"type"      => "upload"),
 
	array(
	"name"      => __("فضای کد رایگان برای کاربران حرفه ای.",'rt_theme_admin'),
	"desc"      => __('','rt_theme_admin'),
	"id"        => THEMESLUG."_header_text",
	"type"      => "textarea",				
	),
 
	array(
	"name"      => __("زیرصفحه نوار بالا",'rt_theme_admin'), 
	"type"      => "heading"),
	
	array(
	"name"      => __("نمایش جستجو",'rt_theme_admin'),
	"id"        => THEMESLUG."_show_search",
	"desc"      => __('','rt_theme_admin'),	
	"type"      => "checkbox",
	"default"   => "checked",
	"help"      => "true"),  
	
	array(
	"name"      => __(" نشانگر صفحات",'rt_theme_admin'), 
	"type"      => "heading"),
	
	array(
	"name"      => __("نشانگر منو ",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),
	"id"        => THEMESLUG."_breadcrumb_menus",
	"hr"        => "true",
	"default"   => "checked",
	"type"      => "checkbox"),
	
	array(
	"name"      => __("متن نشانگر منو صفحات",'rt_theme_admin'),
	"desc"      => __("",'rt_theme_admin'),
	"id"        => THEMESLUG."_breadcrumb_text",
	"default"   => __("شما اینجا هستید:",'rt_theme_admin'), 
	"type"      => "text",
	"hr"        => "true"),

); 
?>