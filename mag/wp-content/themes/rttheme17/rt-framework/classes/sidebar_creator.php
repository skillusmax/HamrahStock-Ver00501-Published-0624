<?php
#-----------------------------------------
#	RT-Theme sidebar_creator.php
#	version: 1.0
#-----------------------------------------

#
#	Create sidebars
# 

class RT_Create_Sidebars{

	var $rt_sidebars          =array();
	var $savedSidebars        =array();
	var $sidebar_classes      =array();
	var $sidebar_descriptions =array();
	
	#
	# Construct
	#	 
	function __construct(){
		
		//user sidebars
		$sidebarOptions      = get_option('rt_sidebar_options');
		$this->savedSidebars = empty($sidebarOptions) ? array() : $sidebarOptions;

		//sidebar descriptions	
		array_push($this->sidebar_descriptions,array( 
			"home-page-contents"             => __("", 'rt_theme_admin'),
			"sidebar-for-homepage"           => __("", 'rt_theme_admin'),	
			"common-sidebar"                 => __("", 'rt_theme_admin'),	
			"sidebar-for-pages"              => __("", 'rt_theme_admin'),			
			"sidebar-for-portfolio"          => __('' , 'rt_theme_admin'),
			"sidebar-for-portfolios"         => __("", 'rt_theme_admin'),			
			"sidebar-for-blog"               => __('', 'rt_theme_admin'),			
			"sidebar-for-archive"            => __("", 'rt_theme_admin'),
			"sidebar-for-single"             => __("", 'rt_theme_admin'),
			"woo-commerce-contents"          => __('', 'rt_theme_admin'),
			"sidebar-for-search"             => __('', 'rt_theme_admin'),
		));


		//default sidebars	
		array_push($this->rt_sidebars,array( 
			"home-page-contents"             => __("ابزارک صفحه اصلی", 'rt_theme_admin'),
			"sidebar-for-homepage"           => __("سایدبار برای صفحه اصلی", 'rt_theme_admin'),	
			"common-sidebar"                 => __("سایدبار مشترک", 'rt_theme_admin'),	
			"sidebar-for-pages"              => __("سایدبار برای صفحات", 'rt_theme_admin'),			
			"sidebar-for-portfolio"          => __("سایدبار برای نمونه کارها", 'rt_theme_admin'),
			"sidebar-for-portfolios"         => __("سایدبار تکی برای نمونه کار", 'rt_theme_admin'),	
			"sidebar-for-blog"               => __("سایدبار برای وبلاگ", 'rt_theme_admin'),			
			"sidebar-for-archive"            => __("سایدبار برای دسته بندی وبلاگ", 'rt_theme_admin'),
			"sidebar-for-single"             => __("سایدبار تکی برای وبلاگ", 'rt_theme_admin'),
			"sidebar-for-search"             => __("سایدبار برای نتایج جستجو", 'rt_theme_admin'),
			"woo-commerce-contents"     	   => __("سایدبار برای ووکامرس", 'rt_theme_admin'),
		));

		//remove sidebar if woocommerce not installed 
		if ( ! class_exists( 'Woocommerce' ) ) {
			unset($this->rt_sidebars[0]["woo-commerce-contents"]);
		} 
			
		add_action('init',array(&$this,'create_sidebar'));
		add_action('init',array(&$this,'create_user_sidebars'));  
		add_action('init',array(&$this,'rt_get_all_sidebars'));  
		
		//sidebar classes
		array_push($this->sidebar_classes,array( 
			5 => 'five',
			4 => 'four',
			3 => 'three',
			2 => 'two',
			1 => 'one'
		));		
	}
	
	#
	# Create Sidebars
	#
	function create_sidebar(){
		foreach ($this->rt_sidebars[0] as $k => $v) {
			$this->rt_sidebar($k,$v);
		} 
	}
	
	#
	# Register Sidebars
	#
	function rt_sidebar($sidebar_id,$sidebar_name){ 
		
			$sidebar_descriptions = (isset($this->sidebar_descriptions[0][$sidebar_id])) ? $this->sidebar_descriptions[0][$sidebar_id] : ""; 
		 
			if($sidebar_id=="sidebar-for-footer"){
				
				//get footer page layout
				$footer_page_layout= $this->sidebar_classes[0][get_option(THEMESLUG."_footer_box_width")];  
				register_sidebar(array(
					'id'            => $sidebar_id,
					'name'          => $sidebar_name,
					'before_widget' => '<div class="box '.$footer_page_layout.' column_class '.$footer_widget_styles.' footer widget">',
					'description'   => $sidebar_descriptions,
					'after_widget'  => '</div>  reset ',
					'before_title'  => '<div class="title"><h5>',
					'after_title'   => '</h5></div>',
				));
				
				add_filter('dynamic_sidebar_params', array(&$this,'footer_layout_class'));
				
			}else{
				
				register_sidebar(array(
					'id'            => $sidebar_id,
					'name'          => $sidebar_name,
					'before_widget' => '<div class="box box-shadow box_layout column_class widget %2$s"><div class="featured">',
					'description'   => $sidebar_descriptions,
					'after_widget'  => '</div></div>',
					'before_title'  => '<div class="title"><h3>',
					'after_title'   => '</h3><div class="space margin-b10"></div></div>',
				));					
			}
	 

	}

	#
	# count sidebar items
	#
	function count_sidebar_items($id){		
		$get_sidebar_items   =wp_get_sidebars_widgets();		
		$count_sidebar_items =count($get_sidebar_items[$id]);		
		return $count_sidebar_items;
	}

	#
	# widgetized home page layout class
	#
	function home_page_layout_class($params) {
		global $widget_num,$home_contents_count,$box_width,$sidebarID,$widget_border,$tempID,$layout; 
		$fixed_row="";$fixed_row_end="";$column_class="";
		$layout_names	=  array("5"=>"five","4"=>"four","3"=>"three","2"=>"two","1"=>"one");
				
		if($params[0]['id'] == $sidebarID){			

			//which one
			$id=$params[0]['id'];
	
			//item count in the sidebar
			$widget_item_count = RT_Create_Sidebars::count_sidebar_items($id);
			
			if($tempID!=$params[0]['id']) {
				//temp sidebar id
				$tempID = $id;
				$home_contents_count=0;
			}
		
			// Widget class
			$class = array();
			
			// Home page class 
			if($id==$sidebarID):
			    $home_contents_count++;
			    $widget_num=$home_contents_count; 
			endif;
		
			
			// clear
			if(fmod($widget_num,$box_width) == 0  && $widget_item_count!=$widget_num ):
			    $reset = '<div class="space margin-b30"></div>';
			else:
				$reset= '';
			endif;
	
			//first and last classes
			if($widget_num==1 || fmod($widget_num,$box_width)==1 || $box_width==1):
				$column_class = 'first'; 
			elseif(fmod($widget_num,$box_width) == 0):
				$column_class = 'last'; 
			endif;


			//fixed rows			
			if($column_class == 'first') $fixed_row = '<div class="fixed-row">';
			if($column_class == 'last' || $box_width==1 || $widget_item_count==$widget_num)  $fixed_row_end = '</div>';
		  
			 
			$box_layout =  $layout_names[$box_width];
			 
			// replace content with placeholder 
			if($layout!="one")  {$params[0]['before_widget'] = str_replace('class="padding-div"', "", $params[0]['before_widget']) ;}
			
			$params[0]['before_widget'] = $fixed_row .''.  $params[0]['before_widget'];
			$params[0]['before_widget'] = str_replace('box_layout', @$box_layout, $params[0]['before_widget']);
			$params[0]['before_widget'] = str_replace('column_class', @$column_class, $params[0]['before_widget']);
			$params[0]['after_widget']  = $params[0]['after_widget'] .''. $fixed_row_end .''. $reset;
		}
		
	
		return $params;
	}


	#
	#  footer layout class
	#
	function footer_layout_class($params) {
		global $widget_num,$footer_contents_count;
		
		if($params[0]['id'] == "sidebar-for-footer"){
			
			// clear
			if(empty($footer_contents_count)) echo '<div class="clear"></div><div class="space margin-b10"></div>';			 
			
			//which one
			$id=$params[0]['id'];  
			
			//box width
			$box_width=get_option("rttheme_footer_box_width");
		
			// Widget class
			$class = array();
			
			// Home page class 
			if($id=="sidebar-for-footer"):
			    $footer_contents_count++;
			    $widget_num=$footer_contents_count;        
			endif;
		
			// clear
			if(fmod($widget_num,$box_width) == 0 || $box_width==1 || $this->count_sidebar_items($id)==$widget_num):
			    $reset = (get_option(THEMESLUG."_footer_widget_styles")) ? '<div class="space margin-b30"></div>' : '<div class="space margin-b10"></div>';
			endif;
	
			//first and last classes
			if($widget_num==1 || fmod($widget_num,$box_width)==1 || $box_width==1):
			    $column_class = 'first';
			elseif(fmod($widget_num,$box_width) == 0):
			    $column_class = 'last'; 
			endif;
			
			// replace content with placeholder
			$params[0]['before_widget'] = str_replace('column_class', @$column_class, $params[0]['before_widget']);
			$params[0]['after_widget']  = str_replace('reset', @$reset, $params[0]['after_widget']);
		}
		
		return $params;
	}	

	#
	# Get All Sidebars
	#
	function rt_get_sidebar(){
		global $post;




		// Call Search Sidebar
		if(is_search())  dynamic_sidebar('sidebar-for-search');

		// Call Product Category User Sidebar	
		if (is_tax() && get_query_var('taxonomy')=="product_categories") $this->rt_get_ud_sidebars('productcategories',$term_id);
				
		// Left Sidebar For Home Page
		if(is_home()) dynamic_sidebar('sidebar-for-home-page');
		
		// Page Sidebar
		if(is_theme_page()) dynamic_sidebar('sidebar-for-pages');

		// Portfolio Sidebar - all portfolio contents
		if(is_portfolio_page()) dynamic_sidebar('sidebar-for-portfolio');
		
		// Portfolio Sidebar - single portfolio item
		if(is_single() && $post->post_type=='portfolio' ) dynamic_sidebar('sidebar-for-portfolios');

		// Product Sidebar - all product contents 
		if(is_product_page()) dynamic_sidebar('sidebar-all-products');
		
		// Product Sidebar - single products 
		if(is_single() && $post->post_type=='products' ) dynamic_sidebar('sidebar-for-product');

		// Product Sidebar Listings
		if( @$post->ID==PRODUCTPAGE || get_query_var('taxonomy')=="product_categories" ) dynamic_sidebar('sidebar-for-product-categories');		
		
		// Blog Categories
		if(is_category() || @$post->ID == BLOGPAGE) dynamic_sidebar('sidebar-for-archive');

		// Blog All
		if( is_blog_page() && !@$WooCommercePage) dynamic_sidebar('sidebar-for-blog');

		// Blog Single
		if(is_single() && $post->post_type=='post' ) dynamic_sidebar('sidebar-for-single');

		// Common Sidebar - For all site
		dynamic_sidebar('common-sidebar');

	}

	#
	# Get User Sidebars
	#
	function rt_get_ud_sidebars($postType,$postID){
		
		// Count Sidebars
		$savedSidebars_IDs = array ();
		$sidebar_count     = 0 ;
		
		if($this->savedSidebars){
			foreach($this->savedSidebars as $key => $value){
				if(!is_array($value)){  
					if(stristr($key, '_sidebar_name') == TRUE) {
						array_push($savedSidebars_IDs,$key);
						$sidebar_count++;
					} 
				}
			}
		}
		 
		// create new sidebar array 		
		$savedSidebars_array = array ();

		// find and call the sidebar 		
		foreach($savedSidebars_IDs as $id){ 
			
			//sidebar values
			$sidebar_name               = @$this->savedSidebars[$id];
			$sidebar_id                 = str_replace("_sidebar_name", "", $id);
			$sidebar_pages              = @$this->savedSidebars[$sidebar_id.'_pages'];
			$sidebar_posts              = @$this->savedSidebars[$sidebar_id.'_posts'];
			$sidebar_categories         = @$this->savedSidebars[$sidebar_id.'_categories']; 
			$sidebar_product_categories = @$this->savedSidebars[$sidebar_id.'_productcategories'];		
		
		
			//pages
			if($postType == "pages"){
				if($sidebar_pages){				  
					foreach($sidebar_pages as $k=>$v){
						if($v==$postID){
							dynamic_sidebar($sidebar_id);
						}
					}
				}
			}

			//posts
			if($postType == "posts"){
				if($sidebar_posts){
					foreach($sidebar_posts as $k=>$v){
						if($v==$postID){
							dynamic_sidebar($sidebar_id);
						}
					}
				}
			}

			//categories
			if($postType == "categories"){
				if($sidebar_categories){
					foreach($sidebar_categories as $k=>$v){
						if($v==$postID){
							dynamic_sidebar($sidebar_id);
						}
					}
				}
			}

			//product categories
			if($postType == "productcategories"){
				if($sidebar_product_categories){ 
					foreach($sidebar_product_categories as $k=>$v){
						if($v==$postID){
							dynamic_sidebar($sidebar_id);
						}
					}
				}
			}	
		}
	}


	#
	# Create user sidebars
	#
	function create_user_sidebars(){
		foreach($this->savedSidebars as $key => $value){
			if(!is_array($value)){  
				if(stristr($key, '_sidebar_name') == TRUE) {
					$this->rt_sidebar(str_replace("_sidebar_name", "", $key),$value);
				} 
			}
		}
	}	


	#
	# All Sidebars as array
	#
	function rt_get_all_sidebars(){
		global $UserSidebarIDs;
		
		// Count Sidebars
		$savedSidebars_IDs = array ();
		$sidebar_count = 0 ;
		
		if($this->savedSidebars){
			foreach($this->savedSidebars as $key => $value){
				if(!is_array($value)){  
					if(stristr($key, '_sidebar_name') == TRUE) {
						array_push($savedSidebars_IDs,$key);
						$sidebar_count++;
					} 
				}
			}
		}
		 
		// User sidebars as id and name 
		$UserSidebarIDs  =  new stdClass;

		foreach($this->rt_sidebars[0] as $key=>$value){ 
			
			//sidebar values
			$sidebar_name 	= $value;
			$sidebar_id 	= $key;
			
			//add to class
			$UserSidebarIDs->sidebars[$sidebar_id] = $sidebar_name; 
		}

 
		// find and call the sidebar 		
		foreach($savedSidebars_IDs as $id){ 
			
			//sidebar values
			$sidebar_name 	= @$this->savedSidebars[$id];
			$sidebar_id 	= str_replace("_sidebar_name", "", $id);
			
			//add to class
			$UserSidebarIDs->sidebars[$sidebar_id] = $sidebar_name; 
		}
		
	}
	

}


?>