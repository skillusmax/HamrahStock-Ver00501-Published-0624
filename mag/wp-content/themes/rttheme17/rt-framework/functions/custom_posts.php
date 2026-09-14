<?php
#-----------------------------------------
#	RT-Theme custom_posts.php
#	version: 1.0
#-----------------------------------------

#
# 	Custom Post Types
#

function rt_theme_custom_posts(){
	
	#
	#	Permalink slugs for the custom post types
	#
	
	$portfolio_slug			= get_option(THEMESLUG."_portfolio_single_slug"); 	// singular portfolio item
	$portfolio_categories_slug 	= get_option(THEMESLUG."_portfolio_category_slug"); 	// portfolio categories
	$product_slug 				= get_option(THEMESLUG."_product_single_slug"); 		// singular product item
	$product_categories_slug 	= get_option(THEMESLUG."_product_category_slug");		// product categories 
	
	#
	#	Portfolio
	#
	
	$labels = array(
		'name' 				=> _x(' نمونه کار ها', 'نمونه کارها', 'rt_theme_admin'),
		'singular_name' 		=> _x('نمونه کار', 'نمونه کار', 'rt_theme_admin'),
		'add_new' 			=> _x('افزودن ', 'آیتم ها نمونه کار', 'rt_theme_admin'),
		'add_new_item' 		=> __('آیتم افزودن جدید', 'rt_theme_admin'),
		'edit_item' 			=> __(' آیتم ویرایش نمونه کار', 'rt_theme_admin'),
		'new_item' 			=> __('آیتم نمونه کار جدید', 'rt_theme_admin'),
		'view_item' 			=> __('آیتم مشاهده نمونه کار', 'rt_theme_admin'),
		'search_items' 		=> __('آیتم جستجوی نمونه کار', 'rt_theme_admin'),
		'not_found' 			=>  __('آیتم نمونه کار پیدا نشد.', 'rt_theme_admin'),
		'not_found_in_trash' 	=> __('آیتم نمونه کار در سطل زباله پیدا نشد.', 'rt_theme_admin'), 
		'parent_item_colon' 	=> ''
	);
	
	$args = array(
		'labels' 				=> $labels,
		'public' 				=> true,
		'publicly_queryable' 	=> true,
		'exclude_from_search' 	=> false,
		'show_ui' 			=> true, 
		'query_var' 			=> false,
		'can_export' 			=> true,
		'show_in_nav_menus' 	=> true,		
		'capability_type' 		=> 'post',
		'menu_position' 		=> null, 
		'rewrite' 			=> array( 'slug' => $portfolio_slug, 'with_front' => true, 'pages' => true, 'feeds'=>false ),
		'menu_icon' 			=> THEMEADMINURI .'/images/portfolio-icon.png', // 16px16
		'supports' 			=> array('title','editor','author','thumbnail','comments')
	);
	
	register_post_type('portfolio',$args);
	
	// Portfolio Categories
	$labels = array(
		'name' 				=> _x( 'دسته بندی نمونه کارها', 'taxonomy general name' , 'rt_theme_admin'),
		'singular_name' 		=> _x( 'دسته نمونه کار ها', 'taxonomy singular name' , 'rt_theme_admin'),
		'search_items' 		=>  __( 'جستجوی دسته نمونه کار ها' , 'rt_theme_admin'),
		'all_items' 			=> __( 'همه دسته بندی نمونه کار ها' , 'rt_theme_admin'),
		'parent_item'			=> __( 'مادر دسته نمونه کار ها' , 'rt_theme_admin'),
		'parent_item_colon' 	=> __( 'مادر دسته بندی نمونه کار ها:' , 'rt_theme_admin'),
		'edit_item' 			=> __( 'ویرایش دسته بندی نمونه کار ها' , 'rt_theme_admin'), 
		'update_item' 			=> __( 'بروز رسانی دسته بندی نمونه کار ها' , 'rt_theme_admin'),
		'add_new_item' 		=> __( 'افزودن دسته نمونه کارها' , 'rt_theme_admin'),
		'new_item_name' 		=> __( 'سبک جدید دسته بندی نمونه کارها' , 'rt_theme_admin'),
	); 	
	
	register_taxonomy('portfolio_categories',array('portfolio'), array(
		'hierarchical' 		=> true,
		'labels' 				=> $labels,
		'show_ui' 			=> true,
		'query_var' 			=> false,
		'_builtin' 			=> false,
		'paged'				=>true,
		'rewrite' 			=> array('slug'=>$portfolio_categories_slug,'with_front'=>false),
	));
	
	
	



	#
	#	Home Page Slider
	#	
	
	$labels = array(
		'name' => _x('اسلایدر', 'slider', 'rt_theme_admin'),
		'singular_name' => _x('اسلایدر', 'slider', 'rt_theme_admin'),
		'add_new' => _x('افزودن', 'slider', 'rt_theme_admin'),
		'add_new_item' => __('افزودن اسلایدر جدید', 'rt_theme_admin'),
		'edit_item' => __('ویرایش اسلاید', 'rt_theme_admin'),
		'new_item' => __('اسلاید جدید', 'rt_theme_admin'),
		'view_item' => __('مشاهده اسلاید', 'rt_theme_admin'),
		'search_items' => __('جستجوی اسلاید', 'rt_theme_admin'),
		'not_found' =>  __('اسلایدی پیدا نشد.', 'rt_theme_admin'),
		'not_found_in_trash' => __('اسلایدی در سطل زباله پیدا نشد.', 'rt_theme_admin'), 
		'parent_item_colon' => ''
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'query_var' => true, 
		'capability_type' => 'post', 
		'menu_position' => null,
		'rewrite' => array('slug'=>'slide','with_front'=>false),
		'menu_icon' => THEMEADMINURI .'/images/slides.png', // 16px16
		'supports' => array( 'title', 'thumbnail' )
	); 
	register_post_type('slider',$args);
	
	#
	#	Home Page Contents
	#	
	$labels = array(
		'name' => _x('صفحه اصلی', 'صفحه اصلی', 'rt_theme_admin'),
		'singular_name' => _x('صفحه اصلی', 'صفحه اصلی', 'rt_theme_admin'),
		'add_new' => _x('افزودن باکس', 'افزودن باکس', 'rt_theme_admin'),
		'add_new_item' => __('افزودن باکس جدید', 'rt_theme_admin'),
		'edit_item' => __('ویرایش محتوای', 'rt_theme_admin'),
		'new_item' => __('محتوای جدید', 'rt_theme_admin'),
		'view_item' => __('مشاهده محتوای', 'rt_theme_admin'),
		'search_items' => __('جستجوی محتوای', 'rt_theme_admin'),
		'not_found' =>  __('نتیجه ای یافت نشد.', 'rt_theme_admin'),
		'not_found_in_trash' => __('نتیجه ای در سطل زباله یافت نشد.', 'rt_theme_admin'), 
		'parent_item_colon' => ''
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'query_var' => true, 
		'capability_type' => 'post', 
		'menu_position' => null,
		'menu_icon' => THEMEADMINURI .'/images/home_contents.png', // 16px16
		'supports' => array( 'title','editor','author','thumbnail')
	); 
	register_post_type('home_page',$args); 	
	
}

add_action('init','rt_theme_custom_posts',0);
?>