<?php

$options = array (


			array(
			"name"    => __("Info",'rt_theme_admin'),
			"desc"    => __('اگر دوست دارید کنترل بیشتری در مورد چگونگی نمایش نمونه کارها داشته باشید تنظیمات را انجام دهید.'),
			"type"    => "info"),

			array(
					"name" => __("دسته بندی نمونه کارها",'rt_theme_admin'), 
					"type" => "heading"),				   			
			array(
					"name"    => __("طرح بندی",'rt_theme_admin'),
					"desc"    => __("",'rt_theme_admin'),
					"id"      => THEMESLUG."_portfolio_layout",
					"options" =>  array(
								5 => "1/5", 
								4 => "1/4",
								3 => "1/3",
								2 => "1/2",
								1 => "1/1"
							  ),
					"hr"      => true,					
					"default" => "3", 
					"type"    => "select"),
			
			array(
					"name"    => __("تعداد آیتم نمونه کارها در هر صفحه",'rt_theme_admin'),
					"desc"    => __("",'rt_theme_admin'),
					"id"      => THEMESLUG."_portf_pager",
					"min"     => "1",
					"max"     => "200",
					"default" => "9",
					"hr"      => true,
					"type"    => "rangeinput"
				),
	
			array(
					"name"    => __("پارامتر",'rt_theme_admin'),
					"desc"    => __("",'rt_theme_admin'),
					"id"      => THEMESLUG."_portf_list_orderby",
					"options" => array('author'=>'نویسنده','date'=>'تاریخ','title'=>'عنوان','modified'=>'اصلاح شده','ID'=>'شناسه','rand'=>'تصادفی'),					
					"hr"      => true,
					"default" => "date",
					"type"    => "select"
				),
	
			array(
					"name"    => __("ترتیب",'rt_theme_admin'),
					"desc"    => __("نشان دهنده صعودی یا نزولی",'rt_theme_admin'),
					"id"      => THEMESLUG."_portf_list_order",
					"options" => array('ASC'=>'صعودی','DESC'=>'نزولی'),
					"default" => "DESC",
					"hr"      => true,					
					"type"    => "select"
				),
			
			array(
					"name"    => __("تصاویر نمونه کارها",'rt_theme_admin'),
					"id"      => THEMESLUG."_portfolio_image_crop",
					"desc"    => __("",'rt_theme_admin'),
					"default" => "on",
					"type"    => "checkbox"
				),
			
			array(
					"name" => __("نظرات",'rt_theme_admin'), 
					"type" => "heading"),

			array(
					"name"    => __("نمایش نظرات تنها در صفحه نمونه کارها ",'rt_theme_admin'),
					"id"      => THEMESLUG."_portfolio_comments",
					"default" => "",
					"type"    => "checkbox"
				),

			array(
					"name" => __("ناوبری نوشته",'rt_theme_admin'), 
					"type" => "heading"),

			array(
					"name"    => __("",'rt_theme_admin'),
					"id"      => THEMESLUG."_hide_portfolio_navigation",
					"default" => "on",
					"type"    => "checkbox"
				),

			array(
					"name" => __("پیوند",'rt_theme_admin'), 
					"type" => "heading"),

			array(
					"name"    => __("دسته",'rt_theme_admin'),
					"desc"    => __("",'rt_theme_admin'),
					"id"      => THEMESLUG."_portfolio_category_slug",
					"help"    => "true",
					"type"    => "text",
					"hr"      => "true"
				),

			array(
					"name"    => __("تنها نمونه کارها",'rt_theme_admin'),
					"desc"    => __(" ",'rt_theme_admin'),
					"id"      => THEMESLUG."_portfolio_single_slug",
					"help"    => "true",
					"type"    => "text"
				),

			array(
					"name" => __("گزینه های سایدبار",'rt_theme_admin'), 
					"type" => "heading"),
  
			array(
					"name"    => __( "پیش فرض موقعیت سایدبار برای نمونه کارها",'rt_theme_admin'),
					"desc"    => __("یک موقعیت پیش فرض سایدبار برای مطالب مرتبط نمونه کارها انتخاب کنید.",'rt_theme_admin'),
					"id"      => THEMESLUG."_sidebar_position_portfolio",
					"select"  => __("انتخاب کنید",'rt_theme_admin'),
					"options" =>  array(
									"right"   => 	"محتوای + سایدبار راست", 
									"left"    => 	"محتوای + سایدبار سمت چپ",
									"full"    => 	"عرض کامل - بدون سایدبار",
									),
					"hr"      => true,
					"type"    => "select"),				
		); 
?>