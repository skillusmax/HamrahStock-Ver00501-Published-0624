<?php
#-----------------------------------------
#	RT-Theme page_layout_options.php
#	version: 1.0
#
#	Several functions for template builder
#
#-----------------------------------------


class RTThemePageLayoutOptions extends RTThemeAdmin{
	  
	#
	#	Save Page Templates
	# 
	
	function rt_save_page_templates(){
		
		$savedTemplates       =  $_POST;
		$savedTemplates_Array =  array(); 
		
		//Class For Templates
		$templates  =  new stdClass;

		$box=0;
		$template=0;
		foreach($savedTemplates as $key=>$value){
			
			 
			$jump = stristr($key, '_template_name') == TRUE && $value==""  ? true : false ;
			 
			if(!$jump){
				//template name and ID		
				if(stristr($key, '_template_name') == TRUE) {
					
					$template = str_replace('_template_name','',$key); 
					@$templates->templates[$template]->templateID	= $template; 
					@$templates->templates[$template]->templateName 	= $value;
 
					//save the templates as an array
					$savedTemplates_Array[$template] = $value; 
				}

				//Page layout - sidebar selection
				if(stristr($key, $templates->templates[$template]->templateID.'_sidebarSelection') == TRUE && $templates->templates[$template]->templateName) { 
					$box++; 
					@$templates->templates[$template]->sidebar 		= $value; 
				}	
	
				//group id
				if(stristr($key, 'theGroupID_') == TRUE) {			
					$group_id = $value;
				}
					
				//home page boxes
				if(stristr($key, '_home_page_box')                                   == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'home_page_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value[0];
				$templates->templates[$template]->contents[$box]->content_id         =  $value[1];
				}
				
				//product list
				if(stristr($key, '_product_box')                                     == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'product_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->item_width         =  $value["item_width"];
				$templates->templates[$template]->contents[$box]->pagination         =  @$value["pagination"]; 
				$templates->templates[$template]->contents[$box]->ajax_scroller      =  @$value["ajax_scroller"]; 
				$templates->templates[$template]->contents[$box]->list_orderby       =  $value["list_orderby"];
				$templates->templates[$template]->contents[$box]->list_order         =  $value["list_order"];
				$templates->templates[$template]->contents[$box]->item_per_page      =  $value["item_per_page"];
				$templates->templates[$template]->contents[$box]->categories         =  @$value["categories"];	 
				}

				if ( class_exists( 'Woocommerce' ) ) {
					//woo product list
					if(stristr($key, '_woo_products_box')                                == TRUE) {
					$box++;
					@$templates->templates[$template]->contents[$box]->group_id          =  $group_id; // group id
					$templates->templates[$template]->contents[$box]->content_type       =  'woo_products_box';
					$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
					$templates->templates[$template]->contents[$box]->item_width         =  $value["item_width"]; 
					$templates->templates[$template]->contents[$box]->list_orderby       =  $value["list_orderby"];
					$templates->templates[$template]->contents[$box]->list_order         =  $value["list_order"];
					$templates->templates[$template]->contents[$box]->item_per_page      =  $value["item_per_page"];
					$templates->templates[$template]->contents[$box]->categories         =  @$value["categories"];	 
					}
				}
				
				//portfolio list
				if(stristr($key, '_portfolio_box')                                   == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'portfolio_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value[0]; 
				$templates->templates[$template]->contents[$box]->item_width         =  $value[1]; 
				$templates->templates[$template]->contents[$box]->pagination         =  @$value["pagination"];
				$templates->templates[$template]->contents[$box]->portf_list_orderby =  $value["portf_list_orderby"];
				$templates->templates[$template]->contents[$box]->portf_list_order   =  $value["portf_list_order"];
				$templates->templates[$template]->contents[$box]->item_per_page      =  $value["item_per_page"]; 
				}
				
				//portfolio categories
				if(stristr($key, '_portfolio_categories')                            == TRUE) {
				$templates->templates[$template]->contents[$box]->categories         =  $value;
				} 
				
				//sidebar boxes
				if(stristr($key, 'sidebar_box')                                      == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'sidebar_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"];
				$templates->templates[$template]->contents[$box]->sidebar_id         =  $value["sidebar_id"];
				$templates->templates[$template]->contents[$box]->widget_box_width   =  $value["widget_box_width"]; 
				}
				
				//default content 
				if(stristr($key, 'default_content')                                  == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'default_content';
				$templates->templates[$template]->contents[$box]->layout             =  "one";
				$templates->templates[$template]->contents[$box]->heading            =  $value["heading"];
				}
				
				//all content boxes
				if(stristr($key, '_all_content_boxes')                               == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'all_content_boxes';
				$templates->templates[$template]->contents[$box]->content_id         =  @$value["content_id"];				
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->item_width         =  $value["item_width"]; 
				$templates->templates[$template]->contents[$box]->list_orderby       =  $value["list_orderby"];
				$templates->templates[$template]->contents[$box]->list_order         =  $value["list_order"];
				}
				
				//banner box
				if(stristr($key, '_banner_box')                                      == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'banner_box'; 			
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"];
				$templates->templates[$template]->contents[$box]->text               =  $value["text"];
				$templates->templates[$template]->contents[$box]->button_text        =  $value["button_text"];
					//wpml register string
					wpml_register_string( THEMESLUG , 'متن برای بنر '.$templates->templates[$template]->templateID, $value["text"] );
					wpml_register_string( THEMESLUG , 'دکمه برای متن بنر '.$templates->templates[$template]->templateID, $value["button_text"] );
					wpml_register_string( THEMESLUG , 'دکمه برای لینک بنر '.$templates->templates[$template]->templateID, $value["button_link"] );
									 
				$templates->templates[$template]->contents[$box]->button_link        =  $value["button_link"]; 
				}
				
				//Slider box
				if(stristr($key, '_slider_box')                                      == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'slider_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"];
				$templates->templates[$template]->contents[$box]->slider_script      =  $value["slider_script"];
				$templates->templates[$template]->contents[$box]->content_id         =  @$value["content_id"];
				$templates->templates[$template]->contents[$box]->slider_timeout     =  $value["slider_timeout"];
				$templates->templates[$template]->contents[$box]->slider_height      =  $value["slider_height"];
				$templates->templates[$template]->contents[$box]->image_resize       =  $value["image_resize"];
				$templates->templates[$template]->contents[$box]->image_crop         =  $value["image_crop"];
				$templates->templates[$template]->contents[$box]->list_orderby       =  $value["list_orderby"];
				$templates->templates[$template]->contents[$box]->list_order         =  $value["list_order"]; 
				$templates->templates[$template]->contents[$box]->slider_buttons     =  $value["slider_buttons"]; 
				}
				
				//google map 
				if(stristr($key, '_google_map')                                      == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'google_map';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->map_url            =  $value["map_url"];
				$templates->templates[$template]->contents[$box]->height             =  $value["height"]; 
				}
				
				//contact form
				if(stristr($key, '_contact_form')                                    == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'contact_form';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->title              =  $value["title"];
				$templates->templates[$template]->contents[$box]->email              =  $value["email"];
				$templates->templates[$template]->contents[$box]->shortcode          =  $value["shortcode"]; 
				$templates->templates[$template]->contents[$box]->description        =  $value["description"];
				
					//wpml register string
					wpml_register_string( THEMESLUG , 'متن برای فرم تماس با ما '.$templates->templates[$template]->templateID, $value["title"] );
					wpml_register_string( THEMESLUG , 'توضیحات برای فرم تماس با ما '.$templates->templates[$template]->templateID, $value["description"] );
				}
				
				//contact info box
				if(stristr($key, '_contact_info_box')                                == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'contact_info_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->contact_title      =  $value["contact_title"];
				$templates->templates[$template]->contents[$box]->contact_text       =  $value["contact_text"];
				$templates->templates[$template]->contents[$box]->address            =  $value["address"];
				$templates->templates[$template]->contents[$box]->phone              =  $value["phone"];
				$templates->templates[$template]->contents[$box]->email              =  $value["email"]; 
				$templates->templates[$template]->contents[$box]->support_email      =  $value["support_email"];
				$templates->templates[$template]->contents[$box]->fax                =  $value["fax"]; 


					//wpml register string
					wpml_register_string( THEMESLUG , 'عنوان برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["contact_title"] );
					wpml_register_string( THEMESLUG , 'متن برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["contact_text"] ); 
					wpml_register_string( THEMESLUG , 'آدرس برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["address"] );
					wpml_register_string( THEMESLUG , 'تلفن برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["phone"] ); 
					wpml_register_string( THEMESLUG , 'ایمیل برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["email"] );
					wpml_register_string( THEMESLUG , 'ایمیل پشتیبانی برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["support_email"] ); 
					wpml_register_string( THEMESLUG , 'فکس برای اطلاعات تماس با ما '.$templates->templates[$template]->templateID, $value["fax"] ); 				
				}


				//heading bar
				if(stristr($key, '_heading_bar')                                == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'heading_bar';
				$templates->templates[$template]->contents[$box]->heading            =  $value["heading"];
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 


					//wpml register string
					wpml_register_string( THEMESLUG , 'Heading'.$templates->templates[$template]->templateID, $value["heading"] );
				}				
				//blog posts
				if(stristr($key, '_blog_box')                                        == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'blog_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->pagination         =  $value["pagination"];
				$templates->templates[$template]->contents[$box]->list_orderby       =  $value["list_orderby"];
				$templates->templates[$template]->contents[$box]->list_order         =  $value["list_order"];
				$templates->templates[$template]->contents[$box]->item_per_page      =  $value["item_per_page"];
				$templates->templates[$template]->contents[$box]->categories         =  @$value["categories"]; 
				}

				//code box
				if(stristr($key, '_code_box')                                        == TRUE) {
				$box++;
				@$templates->templates[$template]->contents[$box]->group_id           =  $group_id; // group id
				$templates->templates[$template]->contents[$box]->content_type       =  'code_box';
				$templates->templates[$template]->contents[$box]->layout             =  $value["layout"]; 
				$templates->templates[$template]->contents[$box]->heading            =  $value["heading"];
				$templates->templates[$template]->contents[$box]->code_space            =  $value["code_space"];
				$templates->templates[$template]->contents[$box]->transparent       =  $value["transparent"];
				$templates->templates[$template]->contents[$box]->no_padding       =  $value["no_padding"]; 
				}

				//line up boxes 	templateid_50758_line_up_boxes
				if(stristr($key, $templates->templates[$template]->templateID.'_line_up_boxes') == TRUE && $templates->templates[$template]->templateName) {
					$box++;
					$templates->templates[$template]->lineup 						=  $value; 
				} 
			}
			
			//save the object
			update_option('rt_page_layouts', $templates);
			
			//save the template names array
			update_option('rt_template_names_array', $savedTemplates_Array); 
		 
		}
		 
			
	}
	 

	#
	#	Create Default Templates
	#
	
	function rt_create_default_templates(){
		

		$defaultTemplates = new stdClass;


				#
				#	Home Page default
				#
		
				//create a default tempalte for products - no sidebar
				$templateID                                                                = "templateid_001";								
				$defaultTemplates->templates[$templateID]->templateID                      = "templateid_001";
				$defaultTemplates->templates[$templateID]->templateName                    = __("صفحه پیش فرض قالب","rt_theme_admin");
				$defaultTemplates->templates[$templateID]->sidebar                         = "full";
				
				
				//accordion slider with all avaiable slider contents
				$defaultTemplates->templates[$templateID]->contents[0]->group_id           = 1;
				$defaultTemplates->templates[$templateID]->contents[0]->content_type       = "slider_box";
				$defaultTemplates->templates[$templateID]->contents[0]->slider_script      = "flex";
				$defaultTemplates->templates[$templateID]->contents[0]->content_id         = "";
				$defaultTemplates->templates[$templateID]->contents[0]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[0]->slider_timeout     = 8;
				$defaultTemplates->templates[$templateID]->contents[0]->slider_height      = 400;
				$defaultTemplates->templates[$templateID]->contents[0]->image_resize       = "on";
				$defaultTemplates->templates[$templateID]->contents[0]->image_crop         = "on";
				$defaultTemplates->templates[$templateID]->contents[0]->list_orderby       = "date";
				$defaultTemplates->templates[$templateID]->contents[0]->list_order         = "DESC"; 
				$defaultTemplates->templates[$templateID]->contents[0]->slider_buttons     = "on";
				
				//banner box
				$defaultTemplates->templates[$templateID]->contents[1]->group_id           = 2;
				$defaultTemplates->templates[$templateID]->contents[1]->content_type       = "banner_box";
				$defaultTemplates->templates[$templateID]->contents[1]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[1]->text               = 'لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ است.';
				$defaultTemplates->templates[$templateID]->contents[1]->button_text        = 'اینجا کلیک کنید !';
				$defaultTemplates->templates[$templateID]->contents[1]->button_color       = 'light';
				$defaultTemplates->templates[$templateID]->contents[1]->button_link        = '#';
				$defaultTemplates->templates[$templateID]->contents[1]->button_size        = 'small';
				
				//home page contents  - home page custom posts - all - four columns in full width box 
				$defaultTemplates->templates[$templateID]->contents[2]->group_id           = 3;
				$defaultTemplates->templates[$templateID]->contents[2]->content_type       = "all_content_boxes";
				$defaultTemplates->templates[$templateID]->contents[2]->content_id         = "";
				$defaultTemplates->templates[$templateID]->contents[2]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[2]->item_width         = "4"; 
				$defaultTemplates->templates[$templateID]->contents[2]->list_orderby       = "date";
				$defaultTemplates->templates[$templateID]->contents[2]->list_order         = "DESC";
				
				//call widgetized home page area
				$defaultTemplates->templates[$templateID]->contents[3]->group_id           = 4;
				$defaultTemplates->templates[$templateID]->contents[3]->content_type       = "sidebar_box";
				$defaultTemplates->templates[$templateID]->contents[3]->sidebar_id         = "home-page-contents";
				$defaultTemplates->templates[$templateID]->contents[3]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[3]->widget_box_width   = "4";
				
				//save the templates as an array
				$savedTemplates_Array[$templateID]                                         = $defaultTemplates->templates[$templateID]->templateName;
				
				
				#
				#	Portfolio default
				#
				
				//create a default tempalte for portfolio - no sidebar
				$templateID                                                                = "templateid_002";
				$defaultTemplates->templates[$templateID]->templateID                      = "templateid_002";
				$defaultTemplates->templates[$templateID]->templateName                    = __("صفحه پیش فرض نمونه کار","rt_theme_admin");
				$defaultTemplates->templates[$templateID]->sidebar                         = "full";
				
				//default content - 1/1 box with heading
				$defaultTemplates->templates[$templateID]->contents[0]->group_id           = 1;
				$defaultTemplates->templates[$templateID]->contents[0]->content_type       = "default_content";
				$defaultTemplates->templates[$templateID]->contents[0]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[0]->heading            = "on";				
				
				//all portfolio items with all categories - pagination ON - 1/1 box width - 1/4 item width		
				$defaultTemplates->templates[$templateID]->contents[1]->group_id           = 2;
				$defaultTemplates->templates[$templateID]->contents[1]->content_type       = "portfolio_box";
				$defaultTemplates->templates[$templateID]->contents[1]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[1]->heading            = "on";
				$defaultTemplates->templates[$templateID]->contents[1]->item_width         = 4;
				$defaultTemplates->templates[$templateID]->contents[1]->pagination         = "on";
				$defaultTemplates->templates[$templateID]->contents[1]->item_per_page      = 12;
				$defaultTemplates->templates[$templateID]->contents[1]->portf_list_orderby = "date";
				$defaultTemplates->templates[$templateID]->contents[1]->portf_list_order   = "DESC";
				
				//save the templates as an array
				$savedTemplates_Array[$templateID]                                         = $defaultTemplates->templates[$templateID]->templateName;
				
				

				
				#
				#	Blog default
				#
				
				//create a default tempalte for products - no sidebar
				$templateID                                                                = "templateid_004";								
				$defaultTemplates->templates[$templateID]->templateID                      = "templateid_004";
				$defaultTemplates->templates[$templateID]->templateName                    = __("صفحه پیش فرض  وبلاگ","rt_theme_admin");
				$defaultTemplates->templates[$templateID]->sidebar                         = "right";				
				
				//all posts with all categories - pagination ON - 1/1 box width - 1/1 item width		
				$defaultTemplates->templates[$templateID]->contents[0]->group_id           = 1;
				$defaultTemplates->templates[$templateID]->contents[0]->content_type       = "blog_box";
				$defaultTemplates->templates[$templateID]->contents[0]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[0]->pagination         = "on";
				$defaultTemplates->templates[$templateID]->contents[0]->item_per_page      = 5;
				$defaultTemplates->templates[$templateID]->contents[0]->list_orderby       = "date";
				$defaultTemplates->templates[$templateID]->contents[0]->ist_order          = "DESC";
				$defaultTemplates->templates[$templateID]->contents[0]->categories         = "";
				
				//save the templates as an array
				$savedTemplates_Array[$templateID]                                         = $defaultTemplates->templates[$templateID]->templateName;
				
				
				
				#
				#	Contact Contact Page default
				#
				
				//create a default tempalte for products - no sidebar
				$templateID                                                                = "templateid_005";								
				$defaultTemplates->templates[$templateID]->templateID                      = "templateid_005";
				$defaultTemplates->templates[$templateID]->templateName                    = __("صفحه پیش فرض تماس با ما","rt_theme_admin");
				$defaultTemplates->templates[$templateID]->sidebar                         = "full";				
				
				//default content - 1/1 box with heading
				$defaultTemplates->templates[$templateID]->contents[0]->group_id           = 1;
				$defaultTemplates->templates[$templateID]->contents[0]->content_type       = "default_content";
				$defaultTemplates->templates[$templateID]->contents[0]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[0]->heading            = "on";		
				
				//sample google map
				$defaultTemplates->templates[$templateID]->contents[1]->group_id           = 2;
				$defaultTemplates->templates[$templateID]->contents[1]->content_type       = "google_map";
				$defaultTemplates->templates[$templateID]->contents[1]->layout             = "one";
				$defaultTemplates->templates[$templateID]->contents[1]->map_url            = '<iframe width="425" height="350" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="http://maps.google.com/?ie=UTF8&amp;ll=40.748151,-73.985131&amp;spn=0.012355,0.021007&amp;t=m&amp;z=16&amp;output=embed"></iframe><br /><small><a href="http://maps.google.com/?ie=UTF8&amp;ll=40.748151,-73.985131&amp;spn=0.012355,0.021007&amp;t=m&amp;z=16&amp;source=embed" style="color:#0000FF;text-align:left">View Larger Map</a></small>';				
				$defaultTemplates->templates[$templateID]->contents[1]->height             = "270";
				
				
				//sample contact info box
				$defaultTemplates->templates[$templateID]->contents[2]->group_id           = 3;
				$defaultTemplates->templates[$templateID]->contents[2]->content_type       = "contact_info_box";
				$defaultTemplates->templates[$templateID]->contents[2]->layout             = "two";
				$defaultTemplates->templates[$templateID]->contents[2]->contact_title      = "اطلاعات تماس";
				$defaultTemplates->templates[$templateID]->contents[2]->contact_text       = "لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.";
				$defaultTemplates->templates[$templateID]->contents[2]->address            = "ایران، تهران، ولیعصر";
				$defaultTemplates->templates[$templateID]->contents[2]->phone              = "09123456789";
				$defaultTemplates->templates[$templateID]->contents[2]->email              = "info@company.com";
				$defaultTemplates->templates[$templateID]->contents[2]->support_email      = "support@company.com";
				$defaultTemplates->templates[$templateID]->contents[2]->fax                = "09123456789";
				
				//sample contact form
				$defaultTemplates->templates[$templateID]->contents[3]->group_id           = 4;
				$defaultTemplates->templates[$templateID]->contents[3]->content_type       = "contact_form";
				$defaultTemplates->templates[$templateID]->contents[3]->layout             = "two";
				$defaultTemplates->templates[$templateID]->contents[3]->title              = "فرم تماس با ما";
				$defaultTemplates->templates[$templateID]->contents[3]->email              = get_option('admin_email');
				$defaultTemplates->templates[$templateID]->contents[3]->description        = "لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است.";
				$defaultTemplates->templates[$templateID]->contents[3]->shortcode          = "";

				//save the templates as an array
				$savedTemplates_Array[$templateID]                                         = $defaultTemplates->templates[$templateID]->templateName;
 



		//save the template names array
		update_option('rt_template_names_array', $savedTemplates_Array);

		//save the object
		update_option('rt_page_layouts', $defaultTemplates);
		
	}


	#
	#	Heading Bar
	#
	function rt_generate_heading_bar($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName       = __("نوار عنوان", "rt_theme_admin");
			$contet_type   = "heading_bar";			
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox      = (trim($randomClass)=="") ? false : true;
			
			$opacity       = 1;
			$layout        = $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position      = $isNewBox ? 'open minus'	:	'plus'					;
			$data_position = $isNewBox ? ''				:	'display: none;'		;	 
			$heading       = $isNewBox ? ''				:	$options['heading']		;  
 

			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 
					
					array(
							   "desc" 	=> __("شما می توانید از این ماژول برای نمایش یک باکس بنر استفاده کنید.",'rt_theme_admin'),	 
							   "hr" 		=> "true",
							   "type" 	=> "info_text_only"),

					array(
							   "name" => __("عرض ستون",'rt_theme_admin'),
							   "desc" => __("لطفا یک اندازه ستون برای این ماژول را انتخاب کنید.",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_heading_bar[layout]",
							   "options" =>	array(
													"one"		=>		"صفحه کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"),
 

					array(
							   "name" => __("عنوان",'rt_theme_admin'),
							   "desc" => __("لطفا برای محتوای باکس یک اندازه انتخاب کنید.",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_heading_bar[heading]",
							   "value"=>$heading,
							   "class"=>"heading",
							   "hr" => "true",
							   "type" => "text"),

					array(
							"name" 		=> __("حذف",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID.'_'."_delete",
							"class" 		=> "deleteButton template_box_delete",
							"purpose" 	=> "page_template",
							"type" 		=> "button"),


					array(
							"name" 		=> __("خروج",'rt_theme_admin'),
							"id" 		=>$theTemplateID.'_'.$theGroupID.'_'."_close",
							"class" 		=> "closeButton template_box_close",
							"purpose" 	=> "page_template",
							"type" 		=> "button")
					); 


					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}

	#
	#	Banner Box
	#
	function rt_generate_banner_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName       = __("باکس بنر", "rt_theme_admin");
			$contet_type   = "banner_box";			
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox      = (trim($randomClass)=="") ? false : true;
			
			$opacity       = 1;
			$layout        = $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position      = $isNewBox ? 'open minus'	:	'plus'					;
			$data_position = $isNewBox ? ''				:	'display: none;'		;		
			$text          = $isNewBox ? ''				:	$options['text']		;  
			$button_text   = $isNewBox ? ''				:	$options['button_text']	;
			$button_link   = $isNewBox ? ''				:	$options['button_link']	;


			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 
					
					array(
							   "desc" 	=> __("شما می توانید از این ماژول برای نمایش یک باکس بنر استفاده کنید.",'rt_theme_admin'),	 
							   "hr" 		=> "true",
							   "type" 	=> "info_text_only"),

 					array( 
							"value"		=> "one", 						 
							"id" 		=> $theTemplateID.'_'.$theGroupID."_banner_box[layout]",
							"type" 		=> "hidden", 
					),

					array(
							   "name" => __("متن بنر",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_banner_box[text]",
							   "value"=>$text,
							   "class"=>"banner_text",
							   "hr" => "true",
							   "type" => "textarea"),				 
 
					array(
							   "name" => __("دکمه متن",'rt_theme_admin'),						 
							   "id" => $theTemplateID.'_'.$theGroupID."_banner_box[button_text]",
							   "value"=>$button_text,
							   "class"=>"button_text",
							   "hr" => "true",
							   "type" => "text"),

					array(
							   "name" => __("لینک دکمه",'rt_theme_admin'),						 
							   "id" => $theTemplateID.'_'.$theGroupID."_banner_box[button_link]",
							   "value"=>$button_link,
							   "class"=>"button_link",
							   "hr" => "true",
							   "type" => "text"), 
					
					array(
							"name" 		=> __("حذف",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID.'_'."_delete",
							"class" 		=> "deleteButton template_box_delete",
							"purpose" 	=> "page_template",
							"type" 		=> "button"),


					array(
							"name" 		=> __("خروج",'rt_theme_admin'),
							"id" 		=>$theTemplateID.'_'.$theGroupID.'_'."_close",
							"class" 		=> "closeButton template_box_close",
							"purpose" 	=> "page_template",
							"type" 		=> "button")
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}


	function rt_generate_slider_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("اسلایدر", "rt_theme_admin");
			$contet_type	= "slider_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
 
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;
 
			
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
		
								
			$options = array (
 
 					array( 
							"value"		=> "one", 						 
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[layout]",
							"type" 		=> "hidden", 
					),
							
					array(
							"desc" 		=> __("این ماژول یک اسلایدر را نشان می دهد.",'rt_theme_admin'),	 
							"hr" 		=> "true",
							"type" 		=> "info_text_only"), 							
		
					array(
							"name"		=> __("انتخاب اسکریپت اسلایدر",'rt_theme_admin'),
							"desc" 		=> __("لطفا اسکریپت  اسلایدر برای وب سایت خود انتخاب کنید.",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[slider_script]", 
							"options" 	=>	array( 
												"flex"		=>	    "فلکس اسلایدر" 
										),
							"default"		=> "fl",
							"value"		=> $options["slider_script"],
							"hr" 		=> "true",
							"dont_save"	=> true,
							"type"		=> "select"),
					
					array(
							"name" 		=> __("انتخاب اسلایدر",'rt_theme_admin'),
							"desc" 		=> __("",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[content_id][]",
							"options" 	=> RTTheme::rt_get_slidercontents(),
							"purpose"		=> "sidebar",
							"type"		=> "selectmultiple",
							"class"		=> $randomClass,
							"hr"			=> true,
							"default"		=> $options["content_id"]),
					
		
					array(
							"name" 		=> __("انتقال اتمام زمان (ثانیه)",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[slider_timeout]", 
							"hr" 		=> "true",
							"min"		=>"1",
							"max"		=>"120",
							"default"		=>"8",
							"hr"			=> true,
							"dont_save"	=> true,
							"value"		=> $options["slider_timeout"],
							"class"		=> $randomClass,
							"type"		=> "rangeinput"),
		
		
					array(
							"name"		=> __("ارتفاع اسلایدر (پیکسل)",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[slider_height]", 
							"hr"	 		=> "true",
							"min"		=>"100",
							"max"		=>"1000",
							"default"		=>"300",
							"hr"			=> true,
							"dont_save"	=> true,
							"value"		=> $options["slider_height"],
							"class"		=> $randomClass,
							"type" 		=> "rangeinput"),
		
		
					array(
							"name" 		=> __("تغییر اندازه تصاویر اسلایدر",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[image_resize]", 
							"desc" 		=> __("",'rt_theme_admin'),
							"class"		=> $randomClass,							
							"value"		=>  $isNewBox ? "on" : $options["image_resize"],
							"hr"			=> true, 
							"type" 		=> "checkbox"),
					
					array(
							"name" 		=> __("برش تصویر اسلایدر",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[image_crop]", 
							"desc" 		=> __("",'rt_theme_admin'),
							"hr"			=> true, 
							"class"		=> $randomClass,
							"value"		=>  $isNewBox ? "on" : $options["image_crop"],
							"type" 		=> "checkbox"), 
					
					array(
							"name" 		=> __(" پارامتر",'rt_theme_admin'),
							"desc" 		=> __("مرتب سازی پارامتر",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[list_orderby]", 
							"options" 	=> array('author'=>'نویسنده','date'=>'تاریخ','title'=>'عنوان','modified'=>'اصلاح شده','ID'=>'شناسه','rand'=>'تصادفی'),					
							"hr"			=> true,
							"value"		=> $options["list_orderby"],
							"default"		=> "date",
							"dont_save" 	=> true,
							"type" 		=> "select"),
			
					array(
							"name" 		=> __("ترتیب",'rt_theme_admin'),
							"desc" 		=> __("",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[list_order]", 
							"options" 	=> array('ASC'=>'صعودی','DESC'=>'نزولی'),
							"value"		=> $options["list_order"],
							"default"		=> "DESC",
							"dont_save" 	=> true,
							"hr"			=> true,			
							"type" 		=> "select"),			 
		
					array(
							"name" 		=> __("دکمه اسلایدر",'rt_theme_admin'),
							"desc" 		=> __("دکمه روشن/خاموش",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_slider_box[slider_buttons]", 
							"hr" 		=> "true",
							"class"		=> $randomClass, 
							"value"		=> $isNewBox ? "on" : $options["slider_buttons"], 
							"type" 		=> "checkbox"),
			
			
					array(
							"name" 		=> __("حذف",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID.'_'."_delete",
							"class" 		=> "deleteButton template_box_delete",
							"purpose" 	=> "page_template",
							"type" 		=> "button"),


					array(
							"name" 		=> __("خروج",'rt_theme_admin'),
							"id" 		=>$theTemplateID.'_'.$theGroupID.'_'."_close",
							"class" 		=> "closeButton template_box_close",
							"purpose" 	=> "page_template",
							"type" 		=> "button")
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}



	function rt_generate_all_content_boxes($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("محتوای صفحه اصلی", "rt_theme_admin");
			$contet_type	= "all_content_boxes";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;		
			$item_width	= $isNewBox ? ''			:	$options['item_width']	;
			$list_orderby	= $isNewBox ? ''			:	$options['list_orderby'];
			$list_order	= $isNewBox ? ''			:	$options['list_order'];
			$content_id	= $isNewBox ? ''			:	$options['content_id'];
			

			
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 
					
					array(
							   "desc" 	=> __("شما می توانید از این ماژول برای نمایش پست های که با سفارشی سازی صفحه اصلی پست ایجاد شده است استفاده کنید.</a>",'rt_theme_admin'),	 
							   "hr" 		=> "true",
							   "type" 	=> "info_text_only"),

					array(
							   "name" => __("عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_all_content_boxes[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"),									
					
					array(
							"name" 	=> __("محتوا را انتخاب کنید",'rt_theme_admin'),
							"desc" 	=> __(""),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_all_content_boxes[content_id][]",
							"options" => RTTheme::rt_get_homecontents(),
							"purpose" => "sidebar",
							"type"	=> "selectmultiple",
							"class"	=> $randomClass,
							"default"	=> $content_id
					),
					
					array(
							   "name" 	=> __("طرح بندی محتوای",'rt_theme_admin'),
							   "desc" 	=> __("",'rt_theme_admin'),
							   "id" 		=> $theTemplateID.'_'.$theGroupID."_all_content_boxes[item_width]",
							   "options" 	=>	array(
													5 => "1/5", 
													4 => "1/4",
													3 => "1/3",
													2 => "1/2",
													1 => "1/1"									
										    ),
							   "default"	=>"3",
							   "dont_save"	=>true,
							   "value"	=>$item_width,
							   "hr" 		=> "true",
							   "type" 	=> "select"), 
					
					array(
							"name" 		=> __("پارامتر",'rt_theme_admin'),
							"desc" 		=> __("",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_all_content_boxes[list_orderby]", 
							"options" 	=> array('author'=>'نویسنده','date'=>'تاریخ','title'=>'عنوان','modified'=>'اصلاح شده','ID'=>'شناسه','rand'=>'تصادفی'),					
							"hr"			=> true,
							"value"		=> $list_orderby,
							"default"		=> "date",
							"dont_save" 	=> true,
							"type" 		=> "select"),
			
					array(
							"name" 		=> __("ترتیب",'rt_theme_admin'),
							"desc" 		=> __("",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_all_content_boxes[list_order]", 
							"options" 	=> array('ASC'=>'صعودی','DESC'=>'نزولی'),
							"value"		=> $list_order,
							"default"		=> "DESC",
							"dont_save" 	=> true,
							"hr"			=> true,					
							"type" 		=> "select"),					

					array(
							"name" 		=> __("حذف",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID.'_'."_delete",
							"class" 		=> "deleteButton template_box_delete",
							"purpose" 	=> "page_template",
							"type" 		=> "button"),


					array(
							"name" 		=> __("خروج",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID.'_'."_close",
							"class" 		=> "closeButton template_box_close",
							"purpose" 	=> "page_template",
							"type" 		=> "button")
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}


	function rt_generate_default_content_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("محتوای پیش فرض", "rt_theme_admin");
			$contet_type	= "default_content";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;	  
			$heading		= $isNewBox ? 'on'			:	$options['heading']		;
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 
					
					array(
							"desc" => __("این ماژول برای نمایش محتوای صفحه و یا پست استفاده می شود.",'rt_theme_admin'),	 
							"hr" => "true",
							"type" => "info_text_only", 
					),

	
					array(
							"name" 	=> __("عنوان",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_default_content[heading]",
							"type" 	=> "checkbox",
							"class"	=> $randomClass,
							"value"	=> $heading,  
							"std" 	=> "false"),			

					array( 
							"value"	=> "1", 
							"hr" 	=> "true",
							"id" 	=> $theTemplateID.'_'.$theGroupID."_default_content[hidden]",
							"type" 	=> "hidden", 
					),
					
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),


					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button",
					)
					
										
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}
	

	function rt_generate_blog_box($theGroupID,$theTemplateID,$options,$randomClass){
	   
	   
			$boxName		= __("پست های وبلاگ", "rt_theme_admin");
			$contet_type	= "blog_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		; 
			$categories	= $isNewBox ? ''			:	$options['categories']	;
			$pagination	= $isNewBox ? ''			:	$options['pagination']	; 
			$list_orderby	= $isNewBox ? ''			:	$options['list_orderby'];
			$list_order	= $isNewBox ? ''			:	$options['list_order'];
			$item_per_page	= $isNewBox ? ''			:	$options['item_per_page'];
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			

			$options = array (

					array(
							   "desc" => __("این ماژول برای نمایش پست ها است با توجه به گزینه های زیر کلیک کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
 					array( 
							"value"		=> "one", 						 
							"id" 		=> $theTemplateID.'_'.$theGroupID."_blog_box[layout]",
							"type" 		=> "hidden", 
					),
					
					array(
							"name" 	=> __("انتخاب دسته بندی پست ها",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_blog_box[categories][]",
							"options" => RTTheme::rt_get_categories(),
							"purpose" => "sidebar",
							"type"	=> "selectmultiple", 
							"hr"		=> true,	
							"class"	=> $randomClass,
							"default"	=> $categories),
					
					array(
							"name" 	=> __("پارامتر",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_blog_box[list_orderby]", 
							"options" => array('author'=>'مویسنده','date'=>'تاریخ','title'=>'عنوان','modified'=>'اصلاح شده','ID'=>'شناسه','rand'=>'تصادفی'),					
							"hr"		=> true,
							"value"	=> $list_orderby,
							"default"	=> "date",
							"dont_save" => true,
							"type" 	=> "select"),
			
					array(
							"name" 	=> __("ترتیب",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_blog_box[list_order]", 
							"options" => array('ASC'=>'صعودی','DESC'=>'نزولی'),
							"value"	=> $list_order,
							"default"	=> "DESC",
							"dont_save" => true,
							"hr"		=> true,					
							"type" 	=> "select"),
	
					array(
							"name" 	=> __("تعداد پست های وبلاگ در هر صفحه",'rt_theme_admin'),
							"desc"	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_blog_box[item_per_page]",
							"min"	=> "1",
							"max"	=> "200",
							"class"	=> $randomClass,
							"value"	=> $item_per_page,
							"default"	=> "9",
							"dont_save" => true,
							"hr"		=> true,
							"type" 	=> "rangeinput"),
			  
					array(
							"name" 	=> __("صفحه بندی",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_blog_box[pagination]",
							"type" 	=> "checkbox",
							"class"	=> $randomClass,
							"value"	=> $pagination, 							
							"hr"		=> true,
							"default"	=> "off",
							"std" 	=> "false"),
 
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button"),
					
					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button"),			
					
					);
						
						
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
			
			
	}


	function rt_generate_portfolio_box($theGroupID,$theTemplateID,$options,$randomClass){
	   
				
	   
			$boxName		= __("پست های نمونه کارها", "rt_theme_admin");
			$contet_type	= "portfolio_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;		 
			$categories	= $isNewBox ? ''			:	$options['categories']	;
			$pagination	= $isNewBox ? ''			:	$options['pagination']	;
			$item_width	= $isNewBox ? ''			:	$options['item_width']	;
			$portf_list_orderby	= $isNewBox ? ''		:	$options['portf_list_orderby'];
			$portf_list_order	= $isNewBox ? ''		:	$options['portf_list_order'];
			$item_per_page		= $isNewBox ? ''		:	$options['item_per_page'];
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			

			$options = array (
					
					
					array(
							   "desc" => __("این ماژول برای نمایش پست های نمونه کارها است با توجه به گزینه های زیر کلیک کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
					array(
							   "name" => __("عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_portfolio_box[]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"),
	

					array(
							"name" 	=> __("انتخاب دسته بندی نمونه کار ها",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_portfolio_categories[]",
							"options" => RTTheme::rt_get_portfolio_categories(),
							"purpose" => "sidebar",
							"type"	=> "selectmultiple",
							"class"	=> $randomClass,
							"default"	=> $categories),
					
					array(
							"name" 	=> __("پارامتر",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_portfolio_box[portf_list_orderby]", 
							"options" => array('author'=>'نویسنده','date'=>'تاریخ','title'=>'عنوان','modified'=>'اصلاح شده','ID'=>'شناسه','rand'=>'تصادفی'),					
							"hr"		=> true,
							"value"	=> $portf_list_orderby,
							"default"	=> "date",
							"dont_save" => true,
							"type" 	=> "select"),
			
					array(
							"name" 	=> __("ترتیب",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_portfolio_box[portf_list_order]", 
							"options" => array('ASC'=>'صعودی','DESC'=>'نزولی'),
							"value"	=> $portf_list_order,
							"default"	=> "DESC",
							"dont_save" => true,
							"hr"		=> true,					
							"type" 	=> "select"),
	
					array(
						"name" 	=> __("تعداد نمونه کارها در هر صفحه",'rt_theme_admin'),
						"desc"	=> __("",'rt_theme_admin'),
						"id" => $theTemplateID.'_'.$theGroupID."_portfolio_box[item_per_page]",
						"min"	=> "1",
						"max"	=> "200",
						"class"	=> $randomClass,
						"value"	=> $item_per_page,
						"default"	=> "3",
						"dont_save" => true,
						"hr"		=> true,
						"type" 	=> "rangeinput"),
			
					array(
							   "name" 	=> __("طرح بندی محتوای",'rt_theme_admin'),
							   "desc" 	=> __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_portfolio_box[]",
							   "options" =>	array(
													5 => "1/5", 
													4 => "1/4",
													3 => "1/3",
													2 => "1/2",
													1 => "1/1"									
										    ),
							   "default"=>"3",
							   "value"=>$item_width,
							   "hr" => "true",
							   "type" => "select"),
					 
					
					array(
							"name" 	=> __("صفحه بندی ",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_portfolio_box[pagination]",
							"type" 	=> "checkbox",
							"class"	=> $randomClass,
							"value"	=> $pagination, 							
							"hr"		=> true,
							"default"	=> "off",
							"std" 	=> "false"),
 
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button"),
					
					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button"),			
					
					);
						
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
			
			
	}



	
	
	function rt_generate_homepage_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("پست های صفحه اصلی", "rt_theme_admin");
			$contet_type	= "home_page_content";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;
			$content_id	= $isNewBox ? ''			:	$options['content_id']	;
			
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (

					array(
							   "name" => __("انتخاب اندازه باکس",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_home_page_box[]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),
					
					
					array(
							   "name" => __("محتوای باکس را انتخاب کنید",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_home_page_box[]",
							   "options" =>	RTTheme::rt_get_homecontents(),
							   "class"=>$randomClass,
							   "value"=>$content_id, 
							   "hr" => "true",
							   "type" => "select", 
					),
			
			
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),

					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button"
					),					
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}	



	function rt_generate_sidebar_box($theGroupID,$theTemplateID,$options,$randomClass){
			global $UserSidebarIDs;

			$boxName		= __("اسلایدر", "rt_theme_admin");
			$contet_type	= "sidebar_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity			= 1;
			$layout				= $isNewBox ? 'full expanded"': 	$options['layout']			;	
			$position			= $isNewBox ? 'open minus'	:	'plus'					;
			$data_position		= $isNewBox ? ''			:	'display: none;'			;
			$sidebar_id			= $isNewBox ? ''			:	$options['sidebar_id']		;
			$widget_box_width	= $isNewBox ? ''			:	$options['widget_box_width']	; 
			
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (

					array(
							   "desc" => __("این ماژول برای نمایش اسلایدر (ویجت) است با توجه به گزینه های زیر کلیک کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
					array(
							   "name" => __("عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_sidebar_box[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),

					array(
							   "name" => __("انتخاب اسلایدر (ویجت)",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_sidebar_box[sidebar_id]",
							   "options" => $UserSidebarIDs->sidebars,
							   "class"=>$randomClass,
							   "value"=>$sidebar_id, 
							   "hr" => "true",
							   "type" => "select", 
					),

					array(
							   "name" => __("انتخاب سایز ویجت",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_sidebar_box[widget_box_width]",
							   "options" =>	array(
													5 => "1/5", 
													4 => "1/4",
													3 => "1/3",
													2 => "1/2",
													1 => "1/1"									
										    ),
							   "default"=>"1",
							   "value"=>$widget_box_width,
							   "hr" => "true",
							   "type" => "select"
					), 				

					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),

					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button"),
					);


			echo  $this->rt_generate_forms($options);

			echo  '</div></div></div></li>';

	}



	function rt_generate_google_map($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("نقشه گوگل", "rt_theme_admin");
			$contet_type	= "google_map";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;	 
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
  					
					array(
							   "desc" 	=> __("شما می توانید از این ماژول نمایش نقشه گوگل استفاده کنید.",'rt_theme_admin'),	 
							   "hr" 		=> "true",
							   "type" 	=> "info_text_only"),

					
 					array(
							   "name" => __("عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_google_map[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),

					array(
							"name" 		=> __("آدرس اینترنتی نقشه",'rt_theme_admin'), 
							"desc"		=> __('','rt_theme_admin'),							
							"id" 		=> $theTemplateID.'_'.$theGroupID."_google_map[map_url]",
							"value"		=> @$options["map_url"],  
							"type" 		=> "textarea" 
					),		

					array(
							"name" 		=> __("ارتفاع روی نقشه",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_google_map[height]", 
							"hr" 		=> "true",
							"min"		=>"1",
							"max"		=>"800",
							"default"		=>"200",
							"hr"			=> true,
							"dont_save"	=> true,
							"value"		=> @$options["height"],  
							"class"		=> $randomClass,
							"type"		=> "rangeinput"),
 
					
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),


					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button",
					)
					
										
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}


	function rt_generate_contact_form($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("فرم تماس با ما", "rt_theme_admin");
			$contet_type	= "contact_form";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;	 
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
  					array(
							   "desc" => __("شما می توانید با استفاده از این ماژول یک فرم تماس با ما اضافه کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
 					array(
							   "name" => __("انتخاب عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_contact_form[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),

					
					array(
							"name" => __("عنوان ماژول",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_form[title]",
							"value"=>@$options["title"], 
							"type" => "text"),

					array(
							"name" 		=> __("توضیحات",'rt_theme_admin'),
							"id" 		=> $theTemplateID.'_'.$theGroupID."_contact_form[description]",
							"value"		=>@$options["description"], 
							"type" 		=> "textarea" 
					),							
		
					array(
							"name" 	=> __("ایمیل فرم تماس با ما",'rt_theme_admin'),
							"desc" 	=> __("ایمیل ارسال شده به این آدرس ایمیل ارسال می شود.",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_contact_form[email]",
							"default"	=> get_option('admin_email'),
							"dont_save"=> true,
							"value"	=>@$options["email"], 
							"type" 	=> "text"),

					array(
							"name" 	=> __("یا",'rt_theme_admin'), 
							"type" 	=> "heading"),
		
					array(
							"name" 	=> __("پلاگن فرم تماس با ما",'rt_theme_admin'),
							"desc" 	=> __('','rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_contact_form[shortcode]",
							"value"	=>@$options["shortcode"], 
							"hr" => "true",
							"type" 	=> "textarea"),			 
 		 
					
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),


					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button",
					)
					
										
					);
					
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}

	function rt_generate_contact_info_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("اطلاعات تماس", "rt_theme_admin");
			$contet_type	= "contact_info_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;	 
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 					array(
							   "desc" => __("شما می توانید با استفاده از این ماژول  اطلاعات تماس خود اضافه کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
 					array(
							   "name" => __("انتخاب عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),

					array(
							"name" => __("عنوان ماژول",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[contact_title]",
							"hr" => "true",
							"value"=>@$options["contact_title"],
							"type" => "text"),
					
					array(
							"name" => __("متن",'rt_theme_admin'),
							"desc" => __("",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[contact_text]",
							"hr" => "true",
							"value"=>@$options["contact_text"],
							"type" => "textarea"),
					
					array(
							"name" => __("آدرس",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[address]",
							"hr" => "true",
							"value"=>@$options["address"],
							"type" => "textarea"),
		
					array(
							"name" => __("تلفن",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[phone]",
							"hr" => "true",
							"value"=>@$options["phone"], 
							"type" => "text"),
		
					array(
							"name" => __("ایمیل",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[email]",
							"hr" => "true",
							"value"=>@$options["email"], 
							"type" => "text"),
		
					array(
							"name" => __("ایمیل پشتیبانی",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[support_email]",
							"hr" => "true",
							"value"=>@$options["support_email"], 	 
							"type" => "text"),
		
					array(
							"name" => __("فکس",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_contact_info_box[fax]",
							"value"=>@$options["fax"], 	  
							"hr"		=> true,
							"type" => "text"),  		
					
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),


					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button",
					)
					
					);
										
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}

	function rt_generate_code_box($theGroupID,$theTemplateID,$options,$randomClass){


			$boxName		= __("باکس کد", "rt_theme_admin");
			$contet_type	= "code_box";
			$theTemplateID = str_replace('_'.$contet_type,'',$theTemplateID);
			
			$isNewBox = (trim($randomClass)=="") ? false : true;
			
			$opacity		= 1;
			$layout		= $isNewBox ? 'full expanded"': 	$options['layout']		;
			$position		= $isNewBox ? 'open minus'	:	'plus'				;
			$data_position	= $isNewBox ? ''			:	'display: none;'		;	 
		
			echo  '<li class="ui-state-default '.$layout.'" style="opacity:'.$opacity.';">';
			echo  '<div class="box_shadow"><div class="Itemholder"> <div class="Itemheader"><h5>'.$boxName.'</h5>';
			echo	 '<div class="expand '.$position.'"></div><div class="move"></div></div> <div class="ItemData" style="'.$data_position.'">';
			echo  '<input type="hidden" name="theTemplateID_'.$theGroupID.'" value="'.$theTemplateID.'"><input type="hidden" name="theGroupID_'.$theGroupID.'" value="'.$theGroupID.'"><input type="hidden" name="source_type_'.$theGroupID.'" value="'.$contet_type.'">';
			
			$options = array (
 					array(
							   "desc" => __("شما می توانید با استفاده از این ماژول  کد کوتاه یا اچ تی ام ال اضافه کنید.",'rt_theme_admin'),	 
							   "hr" => "true",
							   "type" => "info_text_only", 
					),
					
 					array(
							   "name" => __("انتخاب عرض ستون",'rt_theme_admin'),
							   "desc" => __("",'rt_theme_admin'),
							   "id" => $theTemplateID.'_'.$theGroupID."_code_box[layout]",
							   "options" =>	array(
													"one"		=>		"عرض کامل",
													"two"		=>		"1:2",
													"three"		=>		"1:3",
													"four"		=>		"1:4",
													"five"		=>		"1:5",
													"two-three"	=>		"2:3",
													"three-four"	=>		"3:4",
													"four-five"	=>		"4:5",											
										    ),
							   "default"=>"one",
							   "value"=>$layout,
							   "class"=>"layout_selector",
							   "hr" => "true",
							   "type" => "select"
					),

					array(
							"name" => __("عنوان ماژول",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_code_box[heading]",
							"hr" => "true",
							"value"=>@$options["heading"],
							"type" => "text"),
					
					array(
							"name" => __("فضای کد",'rt_theme_admin'),
							"desc" => __("کد های کوتاه خود را وارد کنید.",'rt_theme_admin'),
							"id" => $theTemplateID.'_'.$theGroupID."_code_box[code_space]",
							"hr" => "true",
							"value"=>@$options["code_space"],
							"type" => "textarea"),

					array(
							"name" 	=> __("باکس ترنسپارنت",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_code_box[transparent]",
							"type" 	=> "checkbox",
							"class"	=> $randomClass,
							"value"	=> @$options["transparent"],					
							"hr"		=> true,
							"default"	=> "off",
							"std" 	=> "false"),		


					array(
							"name" 	=> __("بدون لایه",'rt_theme_admin'),
							"desc" 	=> __("",'rt_theme_admin'),
							"id" 	=> $theTemplateID.'_'.$theGroupID."_code_box[no_padding]",
							"type" 	=> "checkbox",
							"class"	=> $randomClass,
							"value"	=> @$options["no_padding"],					
							"hr"		=> true,
							"default"	=> "off",
							"std" 	=> "false"),		
					
					
					array(
							"name" => __("حذف",'rt_theme_admin'),
							"id" => "_delete",
							"class" => "deleteButton template_box_delete",
							"purpose" => "page_template",
							"type" => "button",
					),


					array(
							"name" => __("خروج",'rt_theme_admin'),
							"id" => "_close",
							"class" => "closeButton template_box_close",
							"purpose" => "page_template",
							"type" => "button",
					)
					
					);
										
			
			echo  $this->rt_generate_forms($options);
			
			echo  '</div></div></div></li>';
 
	}		
}


$RTThemePageLayoutOptionsClass = new RTThemePageLayoutOptions(); 
?>