<?php
#-----------------------------------------
#	RT-Theme portfolio_custom_fields.php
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
					"name"			=> "_portf_no_detail",
					"title"			=> __("حذف لینک",'rt_theme_admin'),
					"description"		=> __("",'rt_theme_admin'),
					"type"			=> "checkbox",
					"hr"				=> "true"
				),

				array(
					"name"			=> "_disable_lightbox",
					"title"			=> __("غیر فعال کردن لایت باکس",'rt_theme_admin'),
					"description"		=> __("",'rt_theme_admin'),
					"type"			=> "checkbox",
					"hr"				=> "true"
				),

				array(
					"name"			=> "_portfolio_desc",
					"title"			=> __("توضیحات کوتاه برای پست نمونه کارها",'rt_theme_admin'),
					"description"		=> "",
					"type"			=> "textarea"
				),

  				array(
					"title"			 => __("نمونه کارهای رسانه ها.",'rt_theme_admin'), 
					"type"			 => "heading"
				),

				array(
					"title" 			=> __("استفاده از عکس های ویژه",'rt_theme_admin'), 
					"description"		=> __("",'rt_theme_admin'),
					"name"			=> "_featured_image_usage",
					"options" 		=>  array(
										"slider" 		=> "نمایش تصاویر ویژه به عنوان یک نمایش اسلایدر", 
										"gallery" 	=> "نمایش تصاویر ویژه به عنوان یک گالری تصاویر"
									 ),
					"type" 			=> "select",				
					"hr"				=> "true"
				),


				array(
					"name"			=> "_portfolio_video",
					"title"			=> __("ویدئو نمونه کارها",'rt_theme_admin'),
					"description"		=> __("لطفا آدرس اینترنتی ویدئو را وارد کنید.",'rt_theme_admin'),					
					"type"			=> "text",
					"hr"				=> "true",
				),

	
				array(
					"name"			=> "_portfolio_thumb_image",
					"title"			=> __("تصویر کوچک جایگزین برای آیتم نمونه کارها",'rt_theme_admin'),
					"description"		=> __("",'rt_theme_admin'),
					"type"			=> "upload"
				),

  				array(
					"title"			 => __("یادداشت های پروژه",'rt_theme_admin'), 
					"type"			 => "heading"
				),

				array(
					"name"			=> "_project_info_title",
					"title"			=> __("باکس عنوان اطلاعات پروژه",'rt_theme_admin'), 				
					"type"			=> "text",
					"defatult"		=> __("یادداشت های پروژه",'rt_theme_admin'),
					"hr"				=> "true",
				),

				array(
					"name"			=> "_project_info",
					"title"			=> __("جزئیات کلیدی در مورد این پروژه",'rt_theme_admin'),
					"description"		=> "",
					"type"			=> "textarea"
				) 


);

$settings  = array( 
	"name"		=> THEMENAME ." گزینه های نمونه کارها",
	"scope"		=> "portfolio",
	"slug"		=> "portfolio_cutom_fields",
	"capability"	=> "edit_post",
	"context"		=> "normal",
	"priority"	=> "high" 
);