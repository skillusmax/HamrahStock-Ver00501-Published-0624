<?php
#-----------------------------------------
#	RT-Theme admin.php
#	version: 1.0
#-----------------------------------------

#
#	Admin Class
#

class RTThemePageLayouts extends RTThemeAdmin{
	
 
	function __construct(){   
  
		// Items
		$rt_items          = array("slider_box"=>"اسلایدر","blog_box" => "پست های وبلاگ","contact_info_box" => "اطلاعات تماس","contact_form" => "فرم تماس با ما","google_map" => "گوگل مپ","all_content_boxes" => "محتوای صفحه اصلی","portfolio_box" => "نمونه کارها","sidebar_box" => "ویجت - سایدبار","default_content"=>"محتوای + عنوان صفحه","banner_box"=>"باکس بنر","heading_bar"=>"نوار عنوان","code_box"=>"باکس کد");

		//remove module if woocommerce not installed 
		if ( ! class_exists( 'Woocommerce' ) ) {
			unset($rt_items["woo_products_box"]);
		}

		// Pages
		$rt_getpages       = RTTheme::rt_get_pages();
		
		// Categories
		$rt_getcat         = RTTheme::rt_get_categories();		
		
		// Product Categories		
		$rt_product_getcat = RTTheme::rt_get_product_categories();		 

		// Woo Product Categories	
		if ( class_exists( 'Woocommerce' ) ) {					
			$rt_woo_product_getcat = RTTheme::rt_get_woo_product_categories();
		}

		// reset query	   
		wp_reset_query();
		
		// get saved values
		$savedTemplates    = get_option('rt_page_layouts'); 	

		// costruct form arrays		
		$options = array ();  
		
		//template builder info text
		array_push($options, array(
		"name" => __("Info",'rt_theme_admin'),
		"desc" => __("صفحه ساز به شما این امکان را می دهد تا قالب سایت خود را سفارشی سازی کنید.",'rt_theme_admin'),
		"hr"   => "true",
		"type" => "info"
		));		
				
		if($savedTemplates){
			foreach($savedTemplates->templates as $template){
		 
				
							$TemplateID         =	$template->templateID;
							$template_name		=	$template->templateName;
							$lineUp			=	isset($template->lineup) ? $template->lineup : "";
							
			  
							    //Temlates Div
								array_push($options, array(
								"id"              => "div_".$TemplateID,
								"name"            => $template_name,
								"type"            => "div"));
								
								//Template Name
								array_push($options, array(
								"name"            => __("نام قالب",'rt_theme_admin'),
								"value"           => $template_name,
								"id"              => $TemplateID."_template_name",
								"class"           => "sidebar_name saved",
								"hr"              => "true", 
								"type"            => "text"));
								
								//Sidebar selection
								array_push($options,	array(
								"name"            => __("انتخاب یک طرح بندی",'rt_theme_admin'),
								"id"              => $TemplateID."_sidebarSelection",
								"options"         => array("full"=>"صفحه با عرض کامل","left"=>"سایبار سمت چپ","right"=>"سایدبار سمت راست"), 
								"value"           => $template->sidebar, 
								"purpose"         => "page_layouts",
								"hr"              => "true",
								"class"			=> "layout_selector",
								"type"            => "radio")); 
								
								//Create Item Select List
								array_push($options,	array(
								"name"            => __("لیست ماژول",'rt_theme_admin'),
								"id"              => $TemplateID."_item_list",
								"options"         => $rt_items, 
								"default"         => "", 
								"purpose"         => "sidebar", 
								"sidebuttonName"  => "افزودن",
								"sidebuttonClass" => "rt_template_item_add_button add_button",  
								"type"            => "select"));
								
								//Heading 
								array_push($options,	array(
								"name"            => __("ماژول",'rt_theme_admin'),
								"id"              => $TemplateID."_header", 
								"default"         => "", 
								"purpose"         => "page_layouts",
								"type"            => "heading"));
								
								//Create Grid First Part
								array_push($options,	array( 
								"id"              => $TemplateID."_grid",  
								"purpose"         => "page_layouts",
								"type"            => "grid",
								"part"            => "first"));		
								
												if(is_array($template->contents)){
														foreach($template->contents as $templateContents){
															
														
															//Call Home Page Box
															if($templateContents->content_type=="home_page_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_home_page_contents",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'content_id'=>$templateContents->content_id ),
																		"purpose"      => "page_layouts",
																		"content_type" => "home_page_box",
																		"type"         => "template_item"));
															}
															
															//Call Portfolio Posts
															if($templateContents->content_type=="portfolio_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_portfolio_posts",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'categories'=>@$templateContents->categories, 'pagination'=>$templateContents->pagination ,'item_width'=>$templateContents->item_width , 'portf_list_orderby'=>$templateContents->portf_list_orderby, 'portf_list_order'=>$templateContents->portf_list_order , 'item_per_page'=>$templateContents->item_per_page ),
																		"purpose"      => "page_layouts",
																		"content_type" => "portfolio_box",
																		"type"         => "template_item"));
															}
					
															//Call Sidebar Box
															if($templateContents->content_type=="sidebar_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_sidebar_box",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'sidebar_id'=>$templateContents->sidebar_id, 'widget_box_width'=>$templateContents->widget_box_width),
																		"purpose"      => "page_layouts",
																		"content_type" => "sidebar_box",
																		"type"         => "template_item"));
															}										
					
															//Call Default Content Box
															if($templateContents->content_type=="default_content"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_default_content",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'heading'=>$templateContents->heading),
																		"purpose"      => "page_layouts",
																		"content_type" => "default_content",
																		"type"         => "template_item"));
															}

															
															//Call All content boxes
															if($templateContents->content_type=="all_content_boxes"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_all_content_boxes",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'content_id'=>$templateContents->content_id, 'item_width'=>$templateContents->item_width , 'list_orderby'=>$templateContents->list_orderby, 'list_order'=>$templateContents->list_order ),
																		"purpose"      => "page_layouts",
																		"content_type" => "all_content_boxes",
																		"type"         => "template_item"));
															}

															//Call banner boxes
															if($templateContents->content_type=="banner_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_banner_box",
																		"options"      => array('group_id'=>$templateContents->group_id, 'layout'=>$templateContents->layout, 'text'=>stripslashes($templateContents->text), 'button_text'=>$templateContents->button_text, 'button_link'=>$templateContents->button_link),
																		"purpose"      => "page_layouts",
																		"content_type" => "banner_box",
																		"type"         => "template_item"));
															}

															//Call slider boxes
															if($templateContents->content_type=="slider_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_slider_box",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout,  'slider_script'=>$templateContents->slider_script, 'content_id'=>$templateContents->content_id, 'slider_timeout'=>$templateContents->slider_timeout, 'slider_height'=>$templateContents->slider_height, 'image_resize'=>$templateContents->image_resize, 'image_crop'=>$templateContents->image_crop, 'list_orderby'=>$templateContents->list_orderby, 'list_order'=>$templateContents->list_order, 'slider_buttons'=>$templateContents->slider_buttons),
																		"purpose"      => "page_layouts",
																		"content_type" => "slider_box",
																		"type"         => "template_item"));
															} 														
  
															//Call product boxes
															if($templateContents->content_type=="product_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_product_box",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout,  'item_width'=>$templateContents->item_width, 'ajax_scroller'=>@$templateContents->ajax_scroller, 'pagination'=>$templateContents->pagination, 'list_orderby'=>$templateContents->list_orderby, 'list_order'=>$templateContents->list_order, 'categories'=>@$templateContents->categories , 'item_per_page'=>$templateContents->item_per_page),
																		"purpose"      => "page_layouts",
																		"content_type" => "product_box",
																		"type"         => "template_item"));
															}
															
															if ( class_exists( 'Woocommerce' ) ) {	
																//Call woo product boxes
																if($templateContents->content_type=="woo_products_box"){
																	array_push($options,	array( 
																			"id"           => $TemplateID."_woo_products_box",
																			"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout,  'item_width'=>$templateContents->item_width, 'list_orderby'=>$templateContents->list_orderby, 'list_order'=>$templateContents->list_order, 'categories'=>@$templateContents->categories , 'item_per_page'=>$templateContents->item_per_page),
																			"purpose"      => "page_layouts",
																			"content_type" => "woo_products_box",
																			"type"         => "template_item"));
																}
															}

															//Call blog boxes
															if($templateContents->content_type=="blog_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_blog_box",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'pagination'=>$templateContents->pagination, 'list_orderby'=>$templateContents->list_orderby, 'list_order'=>@$templateContents->list_order, 'categories'=>@$templateContents->categories , 'item_per_page'=>$templateContents->item_per_page),
																		"purpose"      => "page_layouts",
																		"content_type" => "blog_box",
																		"type"         => "template_item"));
															}
															
															//Call google map
															if($templateContents->content_type=="google_map"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_google_map",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'map_url'=>stripslashes($templateContents->map_url), 'height'=>$templateContents->height),
																		"purpose"      => "page_layouts",
																		"content_type" => "google_map",
																		"type"         => "template_item"));
															}															

															//Call contact form
															if($templateContents->content_type=="contact_form"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_contact_form",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'title'=>stripslashes($templateContents->title), 'email'=>$templateContents->email, 'shortcode'=>stripslashes($templateContents->shortcode), 'description'=>stripslashes($templateContents->description)),
																		"purpose"      => "page_layouts",
																		"content_type" => "contact_form",
																		"type"         => "template_item"));
															}


															//Call contact info box
															if($templateContents->content_type=="contact_info_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_contact_info_box",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'contact_title'=>stripslashes($templateContents->contact_title), 'contact_text'=>stripslashes($templateContents->contact_text),'address'=>stripslashes($templateContents->address), 'phone'=>stripslashes($templateContents->phone), 'email'=>stripslashes($templateContents->email), 'support_email'=>stripslashes($templateContents->support_email),'fax'=>stripslashes($templateContents->fax)),
																		"purpose"      => "page_layouts",
																		"content_type" => "contact_info_box",
																		"type"         => "template_item"));
															}

															//Call heading bar
															if($templateContents->content_type=="heading_bar"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_heading_bar",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'heading'=>stripslashes($templateContents->heading)),
																		"purpose"      => "page_layouts",
																		"content_type" => "heading_bar",
																		"type"         => "template_item"));
															}															

															//Call code box
															if($templateContents->content_type=="code_box"){
																 
																array_push($options,	array( 
																		"id"           => $TemplateID."_code_box",
																		"options"      => array('group_id'=>$templateContents->group_id,'layout'=>$templateContents->layout, 'heading'=>stripslashes($templateContents->heading), 'code_space'=>stripslashes($templateContents->code_space),'transparent'=>stripslashes($templateContents->transparent),'no_padding'=>stripslashes($templateContents->no_padding)),
																		"purpose"      => "page_layouts",
																		"content_type" => "code_box",
																		"type"         => "template_item"));
															}																		
														}
												}	
									

								//Create Grid Second Part
								array_push($options,	array( 
									"id"        => $TemplateID."_grid",  
									"purpose"   => "page_layouts",
									"type"      => "grid",
									"part"      => "second"
								)); 

								//Delete Button
								if(// user can't delete default templates
								$TemplateID !="templateid_001" && 
								$TemplateID !="templateid_002" && 
								$TemplateID !="templateid_003" && 
								$TemplateID !="templateid_004" && 
								$TemplateID !="templateid_005" 
								){
								array_push($options,array(
									"name"      => __("حذف قالب",'rt_theme_admin'),
									"id"        => $sidebar_v["id"]."_delete",
									"class"     => "deleteButton deteleTemplateButton",
									"purpose"   => "sidebar",
									"type"      => "button"
								));
								}							
								
								//Sidebar Divend
								array_push($options, array(
									"id"        => "",
									"type"      => "divend"
								));
					 
			}
		}		 
	
		// New Sidebar
		 
		$templateID   ='templateid_'.rand(1000, 1000000); 
		$templateName =$templateID.'_template_name';
		
		
		//Sidebar Div
		array_push($options, array(
		"name"            => __("ساخت یک قالب",'rt_theme_admin'), 
		"id"              => "div_".$templateID,
		"class"           => "new_sidebar",
		"type"            => "div"));		
		
		//Template Names
		array_push($options, array(
		"name"            => __("نام قالب",'rt_theme_admin'),
		"value"           => "",
		"class"           => "sidebar_name",
		"hr"              => "true",
		"id"              => $templateName,
		"type"            => "text"));	   
		
		
		//Sidebar selection
		array_push($options,	array(
		"name"            => __("انتخاب یک طرح بندی",'rt_theme_admin'),
		"id"              => $templateID."_sidebarSelection",
		"options"         => array("full"=>"صفحه با عرض کامل","left"=>"سایدبار سمت چپ","right"=>"سایدبار سمت راست"), 
		"value"           => "full", 
		"purpose"         => "page_layouts",
		"class"			=> "layout_selector",
		"hr"              => "true",
		"type"            => "radio"));
		
		
		//Create Item Select List
		array_push($options,	array(
		"name"            => __("لیست ماژول",'rt_theme_admin'),
		"id"              => $templateID."_item_list",
		"options"         => $rt_items, 
		"default"         => "", 
		"purpose"         => "sidebar", 
		"sidebuttonName"  => "افزودن",
		"sidebuttonClass" => "rt_template_item_add_button add_button",  
		"type"            => "select"));  
		
		//Heading 
		array_push($options,	array(
		"name"            => __("ماژول",'rt_theme_admin'),
		"id"              => $templateID."_header", 
		"default"         => "", 
		"purpose"         => "page_layouts",
		"type"            => "heading"));
		
		//Create Grid
		array_push($options,	array( 
		"id"              => $templateID."_grid",  
		"purpose"         => "page_layouts",
		"type"            => "grid",
		"part"            => "full"));
		
		//Send button
		array_push($options,	array(
		"name"            => __("ساخت قالب",'rt_theme_admin'),
		"id"              => $templateID."_send_button",
		"class"           => "create_button",
		"purpose"         => "page_layouts",  
		"type"            => "send_button"));
		
		//Sidebar Divend
		array_push($options, array(
		"id"              => "",
		"type"            => "divend"));
			
	
					
		$this->rt_generate_form_page($options); 	
	}

}

$pageLayoutClass = new RTThemePageLayouts();

?>