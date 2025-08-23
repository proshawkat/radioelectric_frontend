<!doctype html>
<html lang="en" class="desktop win chrome chrome139 webkit oc30 is-customer route-account-wishlist store-0 skin-1 boxed-layout desktop-header-active mobile-sticky layout-14 flexbox no-touchevents">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans:400,700%7COswald:400&subset=latin-ext">
    <link rel="stylesheet" type="text/css" href="./css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="./css/font-awesome.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="./css/style.minimal.css">
    <link rel="stylesheet" type="text/css" href="./css/imagezoom.min.css">
    <link rel="stylesheet" type="text/css" href="./css/lightgallery.min.css">
    <link rel="stylesheet" type="text/css" href="./css/swiper.min.css">
    <link rel="stylesheet" type="text/css" href="./css/main.style.css">
    <link rel="stylesheet" type="text/css" href="./css/master.css">
    <link rel="stylesheet" type="text/css" href="./css/mobile-container.css">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" type="text/css" href="./css/header.css">
    
    <?php include('js/top_script.php'); ?>

    <script src="./js/modernizr-custom.js" crossorigin="anonymous"></script>
    <script src="./js/jquery-2.1.1.min.js" crossorigin="anonymous"></script>
    <script src="./js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./js/common.js" crossorigin="anonymous"></script>

    <title>Radio Electric BD</title>
  </head>
  <body>
    
	<div class="mobile-container mobile-main-menu-container">
		<div class="mobile-wrapper-header">
			<span>Menu</span>
			<a class="x"></a>
		</div>
		<div class="mobile-main-menu-wrapper"></div>
	</div>

	<div class="mobile-container mobile-filter-container">
		<div class="mobile-wrapper-header"></div>
		<div class="mobile-filter-wrapper"></div>
	</div>

	<div class="mobile-container mobile-cart-content-container">
		<div class="mobile-wrapper-header">
			<span>Your Cart</span>
			<a class="x"></a>
		</div>
		<div class="mobile-cart-content-wrapper cart-content"></div>
	</div>

	<div class="site-wrapper">
        <?php include('partials/header.php'); ?>

        <ul class="breadcrumb">
            <li><a href="https://www.citytechbd.com/index.php?route=common/home"><i class="fa fa-home"></i></a></li>
            <li><a href="https://www.citytechbd.com/index.php?route=account/account">Account</a></li>
            <li><a href="https://www.citytechbd.com/index.php?route=account/order">My Wish List</a></li>
        </ul>

        <h1 class="title page-title"><span>My Wish List</span></h1>

        <div id="account-wishlist" class="container">
            <div class="row">
                <div id="content" class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <td class="text-center td-image">Image</td>
                                    <td class="text-left td-name">Product Name</td>
                                    <td class="text-center td-model">Model</td>
                                    <td class="text-center td-stock">Stock</td>
                                    <td class="text-center td-price">Unit Price</td>
                                    <td class="text-center td-action">Action</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="">
                                    <td class="text-center td-image">
                                        <a href="https://www.citytechbd.com/dtc1110-digital-thermostat-intelligent-temperature-controller">
                                            <img
                                                src="https://www.citytechbd.com/image/cache/catalog/dtc1110-digital-thermostat-intelligent-temperature-controller-online-price-in-bd-citytech-bd-90x90.JPG"
                                                alt="DTC1110 Digital Thermostat Intelligent Temperature Controller AC110-220V Cooling Heating Switch with Sensor"
                                                title="DTC1110 Digital Thermostat Intelligent Temperature Controller AC110-220V Cooling Heating Switch with Sensor"
                                            />
                                        </a>
                                    </td>
                                    <td class="text-left td-name">
                                        <a href="https://www.citytechbd.com/dtc1110-digital-thermostat-intelligent-temperature-controller">
                                            DTC1110 Digital Thermostat Intelligent Temperature Controller AC110-220V Cooling Heating Switch with Sensor
                                        </a>
                                    </td>
                                    <td class="text-center td-model">CTBD-2024</td>
                                    <td class="text-center td-stock in-stock">In Stock</td>
                                    <td class="text-center td-price"><div class="price">1,485৳</div></td>
                                    <td class="text-center td-action">
                                        <button type="button" onclick="cart.add('2025');" data-toggle="tooltip" title="" class="btn btn-primary" data-loading-text="&lt;i class='fa fa-shopping-cart'&gt;&lt;/i&gt;" data-original-title="Add to Cart">
                                            <i class="fa fa-shopping-cart"></i>
                                        </button>
                                        <a href="https://www.citytechbd.com/index.php?route=account/wishlist&amp;remove=2025" data-toggle="tooltip" title="" class="btn btn-danger btn-remove" data-original-title="Remove">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="buttons clearfix">
                        <div class="pull-right"><a href="https://www.citytechbd.com/index.php?route=account/account" class="btn btn-primary">Continue</a></div>
                    </div>
                </div>
            </div>
        </div>


        <?php include('partials/footer.php'); ?>
	</div>

    <script src="./js/anime.min.js"></script>
    <script src="./js/lazyload.min.js"></script>
    <script src="./js/jquery.countdown.min.js"></script>
    <script src="./js/typeahead.jquery.min.js"></script>
    <script src="./js/jquery.hoverIntent.min.js"></script>
    <script src="./js/master.js"></script>
    
  </body>
</html>