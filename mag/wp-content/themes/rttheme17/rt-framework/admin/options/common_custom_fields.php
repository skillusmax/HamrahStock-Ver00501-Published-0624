<?php
#-----------------------------------------
#	RT-Theme common_custom_fields.php
#	version: 1.0
#-----------------------------------------

#
# 	Common Custom Fields
#

/**
* @var  array  $customFields  Defines the custom fields available
*/ 

	#
	#	Get all templates
	#
	
	$options =  array(
			"right" 	=> 	"محتوای + سایدبار راست", 
			"left" 	=> 	"محتوای + سایدبار سمت چپ",
			"full" 	=> 	"عرض کامل - بدون سایدبار",
	); 

	    // WooCommerce
	    if ( class_exists( 'Woocommerce' ) ) {
			if(woocommerce_get_page_id('shop') == @$_GET["post"]){
				$hideCustomTemplates = "TRUE";
			} 
	    }

	$savedTemplates = get_option('rt_template_names_array');

	if(is_array($savedTemplates) && !@$hideCustomTemplates){
		foreach($savedTemplates as $key => $value){
			$options[$key]=$value;
		}
	}
	 
	
	$customFields = array(
		array(
			"title" 			=> __("انتخاب الگوی قالب",'rt_theme_admin'), 
			"name"			=> "custom_sidebar_position",
			"description" 		=> __('','rt_theme_admin'),
			"options" 		=>  $options,
			"select" 			=> __("انتخاب یک الگو",'rt_theme_admin'), 
			"type" 			=> "select"
		),
	);

	$settings  = array( 
		"name"		=> THEMENAME ." گزینه های قالب",
		"scope"		=> array('post','page'),
		"slug"		=> "rt_common_custom_fields_template",
		"capability"	=> "edit_page",
		"context"		=> "side",
		"priority"	=> "default"
	); 
?>