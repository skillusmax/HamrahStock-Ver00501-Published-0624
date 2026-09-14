<?php
#-----------------------------------------
#	RT-Theme product_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Portfolio Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/

$customFields = array(
	  
	array(
		"name"			=> "short_description",
		"title"			=> __("توضیحات کوتاه",'rt_theme_admin'),
		"description"		=> __('','rt_theme_admin'),
		"type"			=> "textarea" 
	),  
	
	array(
		"title"			 => __("محصولات مرتبط",'rt_theme_admin'), 
		"type"			 => "heading"
	),
	array(
		"title" 			=> __("محصولات مرتبط را انتخاب کنید ",'rt_theme_admin'), 
		"name"			=> "related_products[]",
		"options" 		=> RTTheme::rt_get_products(),
		"select" 			=> __("محصولات را انتخاب کنید",'rt_theme_admin'),
		"type" 			=> "selectmultiple"
	),


	//document tabs
	
	array(
		"title"			 => __(" فایل های پیوست",'rt_theme_admin'), 
		"type"			 => "heading"
	),
	
	array(
		"name"			=> "attached_documents",
		"title"			=> __("آدرس های فایل های پیوست شده", 'rt_theme_admin'),
		"description"		=> __("",'rt_theme_admin'),		
		"type"			=> "textarea" 
	),
 
	//free tabs
	
	array(
		"title"			 => __("تب ",'rt_theme_admin'), 
		"type"			 => "heading"
	),		 

	array(
		"name"			=> "free_tab_1_title",
		"title"			=> __("#1 - نام تب ", 'rt_theme_admin'),
		"type"			=> "text" 
	),
	
	array(
		"name"			=> "free_tab_1_content",
		"title"			=> __("#1 - محتوای تب", 'rt_theme_admin'),
		"type"			=> "textarea" 
	),

	array(
		"title"			 => "", 
		"type"			 => "heading"
	),
	
	array(
		"name"			=> "free_tab_2_title",
		"title"			=> __("#2 - نام تب", 'rt_theme_admin'),		
		"type"			=> "text" 
	),
	
	array(
		"name"			=> "free_tab_2_content",
		"title"			=> __("#2 - محتوای تب", 'rt_theme_admin'),
		"type"			=> "textarea" 
	),

	array(
		"title"			 => "", 
		"type"			 => "heading"
	),	
	
	array(
		"name"			=> "free_tab_3_title",
		"title"			=> __("#3 - نام تب", 'rt_theme_admin'),		
		"type"			=> "text" 
	),
	
	array(
		"name"			=> "free_tab_3_content",
		"title"			=> __("#3 - محتوای تب", 'rt_theme_admin'),
		"type"			=> "textarea" 
	),

);

$settings  = array( 
	"name"		=> THEMENAME ." تنظیمات محصول",
	"scope"		=> "products",
	"slug"		=> "product_custom_fields",
	"capability"	=> "edit_post",
	"context"		=> "normal",
	"priority"	=> "high" 
);

?>