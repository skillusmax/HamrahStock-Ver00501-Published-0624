<?php 


$options = array (
		array(
			"name" => __("Info",'rt_theme_admin'),
			"desc" => __("نشانی اینترنتی صفحه رسانه های اجتماعی خود را تایپ کنید." ,'rt_theme_admin'),
			"type" => "info",
		),

		array(
		"name"      => __("کد کوتاه رسانه های اجتماعی",'rt_theme_admin'), 
		"type"      => "heading"),

		array( 
				"desc"      => __("[rt_social_media_icons]",'rt_theme_admin'),
				"type" => "info_text",
		),

		array(
		"name"      => __("موقعیت.",'rt_theme_admin'), 
		"type"      => "heading"),

		array(
				"name"      => __("نمایش آیکون در بالای صفحه",'rt_theme_admin'),			
				"id"        => THEMESLUG."_social_media_top",
				"type"      => "checkbox",				
				"hr"		=> "true"
		),

		array(
				"name"      => __("نمایش آیکون در صفحه پایین سایت",'rt_theme_admin'),
				"id"        => THEMESLUG."_social_media_bottom",
				"type"      => "checkbox",
				"default"   => "on",
				"hr"		  => "true"
		),

); 

	foreach($this->social_media_icons as $key => $value){
			array_push($options, 
						array(
						"name" 	=> $key. __(" لینک آیکون",'rt_theme_admin'), 
						"id" 	=> THEMESLUG."_".$value."",
						"type" 	=> "text", "hr" => "true"
						)
					);  
	} 
?>