<?php
		$options    = array (
	
		array(
		"name"        => __("Info",'rt_theme_admin'),
		"desc"        => __('استفاده از این گزینه برای سفارشی کردن قالب سایت.','rt_theme_admin'),
		"hr"          => "true",
		"type"        => "info"),				

		array(
		"name"      => __("سبک های قالب",'rt_theme_admin'),
		"desc"      => __("لطفا یک سبک برای قالب سایت خود انتخاب کنید.",'rt_theme_admin'),
		"id"        => THEMESLUG."_17_style",
		"options"   =>	array(
						"blue"     => "سبک آبی",
						"purple"   => "سبک بنفش", 
						"orange"   => "سبک نارنجی", 						
						"brown"   => "سبک قهوه ای", 												
						"rose"   => "سبک رز ", 		
						"green"   => "سبک سبز", 	
						"grey"   => "سبک خاکستری", 		
						"gold"   => "سبک طلایی", 								
						),
		"default"   => "blue", 
		"type"      => "select"),  

		array(
		"name" 		=> __("رنگ اصلی",'rt_theme_admin'), 
		"type" 		=> "heading"),		
				
		array(
		"name"      => __("رنگ اولیه",'rt_theme_admin'),
		"desc"      => __("",'rt_theme_admin'),
		"id"        => THEMESLUG."_primary_color", 
		"default"   => "#4b9ec9",
		"dont_save" => "true",
		"type"      => "colorpicker"),

		array(
		"name" 		=> __("حالت استایل",'rt_theme_admin'), 
		"type" 		=> "heading"),


		array(
		"name"      => __(" رنگ فونت عنوان ها",'rt_theme_admin'),
		"id"        => THEMESLUG."_heading_font_color",
		"hr"        => "true",
		"default"   => "#333333", 
		"dont_save" => "true",
		"type"      => "colorpicker"),


		array(
		"name"      => __(" رنگ فونت محتوای",'rt_theme_admin'),
		"id"        => THEMESLUG."_body_font_color", 
		"default"   => "#666666", 
		"dont_save" => "true",
		"type"      => "colorpicker"),


		array(
		"name" 		=> __("لینک مطالب",'rt_theme_admin'), 
		"type" 		=> "heading"),


		array(
		"name"      => __(" رنگ لینک ها",'rt_theme_admin'),		
		"id"        => THEMESLUG."_link_color",
		"hr"        => "true",
		"default"   => "#4b9ec9",
		"dont_save" => "true",
		"type"      => "colorpicker"),
		
		array(
		"name"      => __("سفارشی سازی رنگ لینک ها (حالت موس)",'rt_theme_admin'), 
		"id"        => THEMESLUG."_link_color_hover",
		"default"   => "#4b9ec9",
		"dont_save" => "true",
		"type"      => "colorpicker"),			

		array(
		"name" 		=> __("استایل پاورقی",'rt_theme_admin'), 
		"type" 		=> "heading"),

		array(
		"name"      => __("رنگ فونت بالا و پایین صفحه ",'rt_theme_admin'),
		"id"        => THEMESLUG."_footer_font_color",
		"default"   => "#A9A9A9", 
		"dont_save" => "true",
		"hr"        => "true",
		"type"      => "colorpicker"),

		array(
		"name"      => __("رنگ لینک های بالا و پایین صفحه ",'rt_theme_admin'),
		"id"        => THEMESLUG."_footer_link_color",
		"default"   => "#919191", 
		"dont_save" => "true",
		"hr"        => "true",
		"type"      => "colorpicker"),

		array(
		"name"      => __(" رنگ لینک های بالا و پایین صفحه (حالت موس)",'rt_theme_admin'),
		"id"        => THEMESLUG."_footer_link_hover_color",
		"default"   => "#919191", 
		"dont_save" => "true",
		"hr"        => "true",		
		"type"      => "colorpicker"),

		array(
		"name"      => __("رنگ پس زمینه پاورقی",'rt_theme_admin'),
		"id"        => THEMESLUG."_footer_background_color",
		"default"   => "#ffffff", 
		"hr"        => "true",
		"type"      => "colorpicker"),
	
		array(
		"name" 	=> __("سطح شفافیت بالا و پایین صفحه  (٪)",'rt_theme_admin'),
		"id" 	=> THEMESLUG."_footer_opacity", 
		"min"	=>"0",
		"max"	=>"100",
		"default"	=>"30",
		"type" 	=> "rangeinput"),

		array(
		"name" 		=> __("استایل نمایشگر منو",'rt_theme_admin'), 
		"type" 		=> "heading"),

		array(
		"name"      => __("رنگ فونت نمایشگر منو",'rt_theme_admin'),
		"id"        => THEMESLUG."_breadcrumb_font_color",
		"default"   => "#999999", 
		"dont_save" => "true",
		"hr"        => "true",
		"type"      => "colorpicker"),

		array(
		"name"      => __("رنگ لینگ نمایشگر منو",'rt_theme_admin'),
		"id"        => THEMESLUG."_breadcrumb_link_color",
		"default"   => "#595959", 
		"dont_save" => "true",
		"hr"        => "true",
		"type"      => "colorpicker"),

		array(
		"name"      => __("رنگ لینک های نمایشگر منو (حالت موس)",'rt_theme_admin'),
		"id"        => THEMESLUG."_breadcrumb_link_hover_color",
		"default"   => "#595959", 
		"dont_save" => "true",

		"type"      => "colorpicker"),



		array(
		"name" 		=> __("سفارشی سازی بیشتر",'rt_theme_admin'), 
		"type" 		=> "heading"),	
		
		array(
		"name"      => __("کدهای CSS سفارشی",'rt_theme_admin'),
		"desc"      => __("",'rt_theme_admin'),
		"id"        => THEMESLUG."_custom_css",
		"hr"        => "true", 
		"type"      => "textarea"),
		);
?>