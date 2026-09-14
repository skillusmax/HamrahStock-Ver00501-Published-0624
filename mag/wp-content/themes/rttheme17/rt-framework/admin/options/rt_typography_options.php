<?php

asort($this->google_fonts);//sort google fonts by name

$options = array (
    

			array(
				   "name" => __("فونت های گوگل",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_fonts",
				   "default" => "checked",				   
				   "type" => "checkbox"),
			
			array(
				   "name" => __("Cufon فونت",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_cufon_fonts",
				 "hr" => "true", 
				   "type" => "checkbox"),		 
			array(
				   "name" => __(" فونت بصورت پیش فرض",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_font_face",
				   "default" => "checked",	
				   "type" => "checkbox"),
			array(
				   "name" => __("فونت های گوگل",'rt_theme_admin'), 
				   "type" => "heading"), 
			

			array(
				   "name" => __("انتخاب فونت بدنه صفحه",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_fonts_body",
				   "options" => $this->google_fonts,		 
				   "font-demo" => "true",
				   "font-system" => "google",
				   "class" => "fontlist",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "hr" => "true", 
				   "type" => "select"),

			array(
				   "name" => __("انتخاب فونت صفحه",'rt_theme_admin'),
				   "desc" => __("یک فونت گوگل برای عنوان صفحه انتخاب کنید",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_fonts_heading",
				   "options" => $this->google_fonts, 
				   "font-demo" => "true",
				   "font-system" => "google",
				   "class" => "fontlist",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "hr" => "true",  
				   "type" => "select"),			
	
			array(
				   "name" => __("فونت منو را انتخاب کنید ",'rt_theme_admin'),
				   "desc" => __("یک فونت گوگل برای منو انتخاب کنید",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_fonts_menu", 
				   "options" => $this->google_fonts,
				   "font-demo" => "true",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "font-system" => "google",
				   "class" => "fontlist",
				   "hr" => "true",  				   
				   "type" => "select"),			

			array(
				   "name" => __("انتخاب فونت بنر ",'rt_theme_admin'),
				   "desc" => __("یک فونت گوگل برای متن بنر را انتخاب کنید",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_fonts_banner", 
				   "options" => $this->google_fonts,
				   "font-demo" => "true",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "font-system" => "google",
				   "class" => "fontlist",
				   "hr" => "true",  				   
				   "type" => "select"),

			array(
				   "name" => __("انتخاب کنیدSerif  فونت",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_google_serif_font",
				   "options" => $this->google_fonts,
				   "font-demo" => "true",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "font-system" => "google",
				   "class" => "fontlist",
				   "type" => "select"),			

 
			array(
				   "name" => __("Cufon فونت",'rt_theme_admin'), 
				   "type" => "heading"),
			
			array(
				   "name" => __("انتخاب کنید Cufon فونت (سرعنوان)",'rt_theme_admin'),
				   "desc" => __("لطفا یک فونت برای عنوان را انتخاب نمایید.",'rt_theme_admin'),
				   "id" => THEMESLUG."_cufon_font_file_heading",
				   "options" => $this->fonts,
				   "font-demo" => "true",
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "font-system" => "cufon",
				   "class" => "fontlist",
				   "hr" => "true",
				   "type" => "select"),
		
			array(
				   "name" => __("انتخاب فونت منو",'rt_theme_admin'),
				   "desc" => __("لطفا یک فونت برای عنوان را انتخاب نمایید.",'rt_theme_admin'),
				   "id" => THEMESLUG."_cufon_font_file_menu",
				   "options" => $this->fonts,
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
				   "font-demo" => "true",
				   "font-system" => "cufon",
				   "class" => "fontlist",
				   "type" => "select"),
			
			array(
				   "name" => __("فونت های استاندارد",'rt_theme_admin'), 
				   "type" => "heading"),
			 

			array(
				   "name" => __("انتخاب فونت بدنه صفحه",'rt_theme_admin'),
				   "desc" => __("",'rt_theme_admin'),
				   "id" => THEMESLUG."_body_font_family",
				   "options" =>	array(
									"Arial, Helvetica, sans-serif" => "Arial, Helvetica, sans-serif",
									"'Arial Black', Gadget, sans-serif" => "'Arial Black', Gadget, sans-serif",
									"'Bookman Old Style', serif" => "'Bookman Old Style', serif",
									"'Comic Sans MS', cursive" => "'Comic Sans MS', cursive",
									"Courier, monospace" => "Courier, monospace", 
									"Garamond, serif" => "Garamond, serif",
									"Georgia, serif" => "Georgia, serif",
									"Impact, Charcoal, sans-serif" => "Impact, Charcoal, sans-serif",
									"'Lucida Console', Monaco, monospace" => "'Lucida Console', Monaco, monospace",
									"'Lucida Sans Unicode', 'Lucida Grande', sans-serif" => "'Lucida Sans Unicode', 'Lucida Grande', sans-serif",
									"'MS Sans Serif', Geneva, sans-serif" => "'MS Sans Serif', Geneva, sans-serif",
									"'MS Serif', 'New York', sans-serif" => "'MS Serif', 'New York', sans-serif",
									"'Palatino Linotype', 'Book Antiqua', Palatino, serif" => "'Palatino Linotype', 'Book Antiqua', Palatino, serif",
									"Tahoma, Geneva, sans-serif" => "Tahoma, Geneva, sans-serif",
									"'Times New Roman', Times, serif" => "'Times New Roman', Times, serif",
									"'Trebuchet MS', Helvetica, sans-serif" => "'Trebuchet MS', Helvetica, sans-serif",
									"Verdana, Geneva, sans-serif" => "Verdana, Geneva, sans-serif",
									"Webdings, sans-serif" => "Webdings, sans-serif",
									"Wingdings, 'Zapf Dingbats', sans-serif" => "Wingdings, 'Zapf Dingbats', sans-serif"
							    ),		 
				   "select"=>__("انتخاب فونت",'rt_theme_admin'),
					"default"=>"'Lucida Sans Unicode', 'Lucida Grande', sans-serif",
				   "help" => "true",
				   "dont_save"=>"true",
				   "type" => "select"),							



			array(
				   "name" => __("اندازه فونت",'rt_theme_admin'), 
				   "type" => "heading"),

			array(
				   "name" => __(" اندازه فونت بدنه (پیکسل)",'rt_theme_admin'),
				   "id" => THEMESLUG."_body_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"36",
				   "default"=>"12",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),
			
			array(
				   "name" => __("اندازه فونت منو (پیکسل)",'rt_theme_admin'),
				   "id" => THEMESLUG."_menu_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"24",
				   "default"=>"13",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),		  

			array(
				   "name" => __(" اندازه فونت بنر (پیکسل)",'rt_theme_admin'),
				   "id" => THEMESLUG."_banner_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"50",
				   "default"=>"22",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __("اندازه فونت  عنوان های صفحه اصلی و محتوا و ویجت  (پیکسل)",'rt_theme_admin'),
				   "id" => THEMESLUG."_widget_heading_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"50",
				   "default"=>"16",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __(" اندازه فونت عنوان (H1)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h1_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"30",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __(" اندازه فونت عنوان (H2)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h2_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"26",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __(" اندازه فونت عنوان (H3)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h3_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"22",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __(" اندازه فونت عنوان (H4)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h4_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"18",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),

			array(
				   "name" => __(" اندازه فونت عنوان (H5)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h5_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"16",
				   "dont_save"=>"true",
				   "type" => "rangeinput"), 			

			array(
				   "name" => __(" اندازه فونت عنوان (H6)",'rt_theme_admin'),
				   "id" => THEMESLUG."_h6_font_size",
				   "hr" => "true",
				   "min"=>"10",
				   "max"=>"100",
				   "default"=>"14",
				   "dont_save"=>"true",
				   "type" => "rangeinput"),
			
); 
?>