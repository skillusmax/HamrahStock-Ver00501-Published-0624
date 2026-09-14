<?php
#-----------------------------------------
#	RT-Theme home_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Home Page Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/ 

asort($this->google_fonts);//sort google fonts by name

$customFields = array(

			array(
					"title" => __("عنوان و متن",'rt_theme_admin'), 
					"type" => "heading"
				),

			array(
				"title" 			=> __("عنوان و موقعیت متن",'rt_theme_admin'), 
				"name"			=> "heading_and_text_position",
				"options" 		=>  array(
										"left" 		=> "چپ",
										"center" 		=> "وسط", 
								 ),
				
					"hr"		=> true,
				"type" 			=> "select"
			),

			array(
					"title" 	=> __("مخفی کردن عنوان",'rt_theme_admin'),
					"name" 	=> "hide_the_heading",
					"default" => "",
					"type" 	=> "checkbox"
				),

			array(
					"title" => __("لینک",'rt_theme_admin'), 
					"type" => "heading"
				),


			array(
				"name"			=> "custom_link", 
				"title"			=> __("لینک های سفارشی",'rt_theme_admin'),
				"type"			=> "text",			
				"hr"		=> true,
			),

			array(
				"name"			=> "custom_link_text",
				"title"			=> __("لینک های سفارشی متن",'rt_theme_admin'),
                    "description"		=> "برای مثال: ادامه مطلب",
				"type"			=> "text" 
			),

			array(
					"title" => __("تصویر ویژه",'rt_theme_admin'), 
					"type" => "heading"
				),


			array(
				"title" 			=> __("موقعیت ویژه تصویر",'rt_theme_admin'), 
				"name"			=> "featured_image_position",
				"options" 		=>  array(
									"1-optgroup-start" => "قبل از عنوان",
										"before-center" 		=> "وسط", 
										"before-left" 			=> "چپ",
										"before-right" 		=> "راست",
									"1-optgroup-end" => "#",
					
									"2-optgroup-start" => "پس از عنوان",
										"after-center" 		=> "وسط", 
										"after-left" 			=> "چپ",
										"after-right" 			=> "راست",
									"2-optgroup-end" => "#",

								 ),
				"select" 			=> __("انتخاب کنید",'rt_theme_admin'),				
				"hr"		=> true,
				"type" 			=> "select"
			), 

			
			array(
					"title" 	=> __("تصویر های ویژه",'rt_theme_admin'),
					"name" 	=> "homepage_image_crop",
					"default" => "",
					"hr"		=> true,
					"type" 	=> "checkbox"
				),
			
			array(
				   "title" 	=> __("حداکثر ارتفاع تصویر",'rt_theme_admin'),
				   "name" 	=> "homepage_image_height",
				   "description"		=> __('','rt_theme_admin'),
				   "min"		=>"60",
				   "max"		=>"400",
				   "default"	=>"120",
				   "type" 	=> "rangeinput"
				), 


			array(
				   "title" => __("گزینه های سفارشی تایپوگرافی",'rt_theme_admin'), 
				   "type" => "heading"), 
			

			array(
				   "title" => __("انتخاب فونت صفحه",'rt_theme_admin'),
				   "description" => __("",'rt_theme_admin'),
				   "name" => "_google_fonts_heading",
				   "options" => $this->google_fonts, 
				   "font-demo" => "true",
				   "font-system" => "google",
				   "class" => "fontlist",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "hr" => "true", 
				   "type" => "select"),

			array(
				   "title" => __("انتخاب فونت متن",'rt_theme_admin'),
				   "description" => __("",'rt_theme_admin'),
				   "name" => "_google_fonts_body",
				   "options" => $this->google_fonts,		 
				   "font-demo" => "true",
				   "font-system" => "google",
				   "class" => "fontlist",
				   "select"=>__("انتخاب کنید",'rt_theme_admin'),
				   "type" => "select"),


			array(
				   "title" => __("اندازه فونت",'rt_theme_admin'), 
				   "type" => "heading"),

			array(
				   "title" => __(" اندازه فونت عنوان (پیکسل)",'rt_theme_admin'),
				   "name" => "_heading_font_size",
					 "description" => "",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"18",
				   "dont_save"=>"true",
				   "show_default"=>"true",					
					"hr"		=> true,
				   "type" => "rangeinput"),

			array(
				   "title" => __(" اندازه فونت متن (پیکسل)",'rt_theme_admin'),
				   "name" => "_text_font_size", 
				   "min"=>"10",
				   "max"=>"36",
				   "default"=>"13",
				   "dont_save"=>"true",
				   "show_default"=>"true",
				   "type" => "rangeinput"),


			array(
				   "title" => __("گزینه های رنگ سفارشی",'rt_theme_admin'), 
				   "type" => "heading"),

			array(
				"title"      => __("رنگ فونت عنوان",'rt_theme_admin'),
				"name"        => "_heading_font_color",
				"dont_save" => "true",
				"hr" => "true",
				"type"      => "colorpicker"),
		
			array(
				"title"      => __("رنگ فونت متن",'rt_theme_admin'),
				"name"        => "_text_font_color",
				"dont_save" => "true",
				"hr" => "true",
				"type"      => "colorpicker"),

			array(
				"title"      => __("رنگ لینک",'rt_theme_admin'),
				"name"        => "_link_font_color",
				"dont_save" => "true",

				"type"      => "colorpicker"),




				array(
				"name" 			=> "_custom_styling", 
				"statical_value"	=> "custom_styled",
				"type"			=> "hidden"),

);

$settings  = array( 
	"name"		=> THEMENAME ." گزینه های صفحه اصلی",
	"scope"		=> "home_page",
	"slug"		=> "rt_home_custom_fields",
	"capability"	=> "edit_post",
	"context"		=> "normal",
	"priority"	=> "high" 
);