<?php
#-----------------------------------------
#	RT-Theme post_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Post Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/

$customFields = array(

	array(
		"title" 			=> __("وضعیت ویژه تصویر",'rt_theme_admin'), 
		"name"			=> "featured_image_position",
		"options" 		=>  array(
							"center" 		=> "وسط", 
							"left" 		=> "سمت چپ",
							"right" 		=> "سمت راست",
						 ),
		"select" 			=> __("انتخاب کنید",'rt_theme_admin'),
		"type" 			=> "select"
	), 


	array(
		"title" 			=> __("تغییر اندازه و برش",'rt_theme_admin'),
		"type" 			=> "heading"
	),


	array(
		"title" 			=> __("تغییر اندازه عکس های ویژه",'rt_theme_admin'),
		"name"			=> "blog_image_resize",
		"description" 		=> __("",'rt_theme_admin'),
		"default" 		=> "on",
		"hr" 			=> "true",
		"type" 			=> "checkbox"
	),
	
	array(
		"title" 			=> __("عرض تصویر های ویژه",'rt_theme_admin'),
		"name" 			=> "blog_image_width",
		"description" 		=> __("",'rt_theme_admin'),
		"hr" 			=> "true",
		"min"			=> "0",
		"max"			=> "924",
		"default"			=> "0",
		"type" 			=> "rangeinput"
	),

	array(
		"title" 			=> __("ارتفاع تصویرهای ویژه",'rt_theme_admin'),
		"name" 			=> "blog_image_height",
		"description" 		=> __("",'rt_theme_admin'),
		"hr" 			=> "true",
		"min"			=> "0",
		"max"			=> "700",
		"default"			=> "0",
		"type" 			=> "rangeinput"
	),
	 
	array(
		"title" 			=> __("تصاویر محصولات ویژه",'rt_theme_admin'),
		"name"			=> "blog_image_crop",
		"description" 		=> __('','rt_theme_admin'),
		"default" 		=> "on",
		"hr" 			=> "true",
		"type" 			=> "checkbox"
	),
 
	array(
		"title" 			=> __("استفاده از تنظیمات همان صفحه تنها برای پست ",'rt_theme_admin'),
		"name"			=> "featured_image_in_single_post_page",
		"description" 		=> __('','rt_theme_admin'),
		"default" 		=> "on",
		"hr" 			=> "true",
		"type" 			=> "checkbox"
	),

	
	//hidden value
	array(
		"name"			=> "is_old_post",  
		"type"			=> "hidden",
		"statical_value"	=> "1"
	),		
	 
);

$settings  = array( 
	"name"		=> THEMENAME ." گزینه های استاندارد فرمت  پست نوشته",
	"scope"		=> array('post'),
	"slug"		=> "rt_standart_post_custom_fields",
	"capability"	=> "edit_page",
	"context"		=> "normal",
	"priority"	=> "high" 
);

$rt_post_custom_fields = new rt_meta_boxes($settings,$customFields);

 

$customFields = array(
 
	array(
		"title" 			=> __(" آدرس اینترنتی مشاهده ویدئو",'rt_theme_admin'), 
		"name"			=> "video_url",
		"description" 		=> __("",'rt_theme_admin'),
		"type" 			=> "text"
	),
 
);

$settings  = array( 
	"name"		=> __(THEMENAME ." گزینه های فرمت ویدئو ها",'rt_theme_admin'),
	"scope"		=> array('post'),
	"slug"		=> "rt_video_post_custom_fields",
	"capability"	=> "edit_page",
	"context"		=> "normal",
	"priority"	=> "high" 
);

$rt_post_custom_fields = new rt_meta_boxes($settings,$customFields);






$customFields = array(
  
	array(
		"title" 			=> __("استفاده از تصاویر ویژه",'rt_theme_admin'), 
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
		"title" 			=> __("نمایش تصاویر گالری",'rt_theme_admin'), 
		"name"			=> "_display_gallery_images",
		"options" 		=>  array(							
							"same" 					=> "نمایش گالری تنها در همان صفحه پست ", 							
							"only_featured_image" 		=> "نمایش تنها تصویر اول به عنوان تصویر ویژه",
							"no_image" 				=> "هنوز گالری در لیست صفحات نمایش داده نمی شود", 
						 ),
		"type" 			=> "select"	
	),

	array(
		"title" 			=> __("گزینه های نمایش اسلایدر",'rt_theme_admin'),
		"type" 			=> "heading"
	),

	array(
		"title" 			=> __("برش اسلایدر به صورت خودکار",'rt_theme_admin'),
		"name" 			=> "gallery_images_crop",
		"default" 		=> "on",
		"hr" 			=> "true",
		"hr"				=> true,
		"type" 			=> "checkbox"
	),
			
	array(
		"title" 			=> __("حداکثر ارتفاع تصویر",'rt_theme_admin'),
		"name" 			=> "gallery_images_height",
		"description"		=> __('','rt_theme_admin'),
		"min"			=>"60",
		"max"			=>"400",
		"default"			=>"300",
		"type" 			=> "rangeinput"
	), 

	array(
		"title" 			=> __("گزینه های گالری تصاویر",'rt_theme_admin'),
		"type" 			=> "heading"
	),

	array(
		"title" 			=> __("اندازه عرض تصویر",'rt_theme_admin'),
		"name" 			=> "photo_gallery_images_width",
		"description"		=> __('','rt_theme_admin'),
		"min"			=>"60",
		"max"			=>"1000",
		"default"			=>"160",
		"type" 			=> "rangeinput"
	),

	array(
		"title" 			=> __("ارتفاع تصویر",'rt_theme_admin'),
		"name" 			=> "photo_gallery_images_height",
		"description"		=> __('','rt_theme_admin'),
		"min"			=>"60",
		"max"			=>"1000",
		"default"			=>"160",
		"type" 			=> "rangeinput"
	), 
 
);

$settings  = array( 
	"name"		=> THEMENAME ." گزینه های قالب گالری",
	"scope"		=> array('post'),
	"slug"		=> "rt_gallery_post_custom_fields",
	"capability"	=> "edit_page",
	"context"		=> "normal",
	"priority"	=> "high" 
);

$rt_post_custom_fields = new rt_meta_boxes($settings,$customFields);
 


$customFields = array(
   
	
	array(
		"name"			=> "post_format_link",
		"title"			=> __("آدرس اینترنتی",'rt_theme_admin'),
		"description"		=> __("",'rt_theme_admin'),
		"type"			=> "text" 
	),	 

	 
);

$settings  = array( 
	"name"		=> THEMENAME ."  گزینه های لینک ارسال پست نوشته",
	"scope"		=> array('post'),
	"slug"		=> "rt_link_post_custom_fields",
	"capability"	=> "edit_page",
	"context"		=> "normal",
	"priority"	=> "high" 
);

$rt_post_custom_fields = new rt_meta_boxes($settings,$customFields);
?>