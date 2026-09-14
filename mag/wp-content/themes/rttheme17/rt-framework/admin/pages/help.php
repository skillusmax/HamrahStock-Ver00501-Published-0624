<?php
#
#   RT-Framework Tooltip Help
#
define('THEMESLUG','rttheme');


	$tipID=$_GET['tipID'];
	$tipName=$_GET['tipName'];
	$adminURI=$_GET['adminURI'];

	switch ($tipID){


		///////////////////////////// 		GENERAL OPTIONS		/////////////////////////////

		#
		#	widgetized part of home page
		#
		case THEMESLUG.'_home_box_width';
		    
		    $content = '</a>. ';
		    
		break;


		#
		#	show search
		#
		case THEMESLUG.'_show_search';
		    
		    $content = '';
		    
		break;

		#
		#	randomized background images
		#
		case THEMESLUG.'_background_image_urls';
		    
		    $content = ' 
				
						<u>example</u><br />
						

                            ';
		    
		break;

		///////////////////////////// 		TYPOGHRAPHY 			/////////////////////////////
		
		#
		#	Body Font Family
		#
		case THEMESLUG.'_body_font_family';
		    
		    $content = '';
		    
		break;
 

		///////////////////////////// 		PRODUCTS 			/////////////////////////////

		#
		#	Product single slug
		#
		case THEMESLUG.'_product_single_slug' || THEMESLUG.'_product_category_slug' || THEMESLUG.'_portfolio_category_slug' || THEMESLUG.'_portfolio_category_slug';
		    
		    $content = '';
		    
		break;

	
	}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<title><?php echo $tipName;?></title> 
</head>
<body class="page">
<?php echo $content;?>
</body>
</html>