<!doctype html>
<html lang="en" class="desktop win chrome chrome139 webkit oc30 is-guest route-product-product product-1039 store-0 skin-1 boxed-layout desktop-header-active mobile-sticky layout-2 one-column column-left flexbox no-touchevents">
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
            <li><a href="">Address Book</a></li>
            <li><a href="">Add Address</a></li>
        </ul>

        <div id="account-address" class="container">
            <div class="row">
                <div id="content" class="col-sm-9">
                    <form action="https://www.citytechbd.com/index.php?route=account/address/add" method="post" enctype="multipart/form-data" class="form-horizontal">
                        <div id="address">
                            <div class="form-group required address-firstname">
                                <label class="col-sm-2 control-label" for="input-firstname">First Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="firstname" value="" placeholder="First Name" id="input-firstname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required address-lastname">
                                <label class="col-sm-2 control-label" for="input-lastname">Last Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="lastname" value="" placeholder="Last Name" id="input-lastname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group address-company">
                                <label class="col-sm-2 control-label" for="input-company">Company</label>
                                <div class="col-sm-10">
                                    <input type="text" name="company" value="" placeholder="Company" id="input-company" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required address-address-1">
                                <label class="col-sm-2 control-label" for="input-address-1">Address 1</label>
                                <div class="col-sm-10">
                                    <input type="text" name="address_1" value="" placeholder="Address 1" id="input-address-1" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group address-address-2">
                                <label class="col-sm-2 control-label" for="input-address-2">Address 2</label>
                                <div class="col-sm-10">
                                    <input type="text" name="address_2" value="" placeholder="Address 2" id="input-address-2" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required address-city">
                                <label class="col-sm-2 control-label" for="input-city">City</label>
                                <div class="col-sm-10">
                                    <input type="text" name="city" value="" placeholder="City" id="input-city" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group address-postcode">
                                <label class="col-sm-2 control-label" for="input-postcode">Post Code</label>
                                <div class="col-sm-10">
                                    <input type="text" name="postcode" value="" placeholder="Post Code" id="input-postcode" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required address-country">
                                <label class="col-sm-2 control-label" for="input-country">Country</label>
                                <div class="col-sm-10">
                                    <select name="country_id" id="input-country" class="form-control">
                                        <option value=""> --- Please Select --- </option>

                                        <option value="244">Aaland Islands</option>

                                    </select>
                                </div>
                            </div>
                            <div class="form-group required address-zone">
                                <label class="col-sm-2 control-label" for="input-zone">Region / State</label>
                                <div class="col-sm-10">
                                    <select name="zone_id" id="input-zone" class="form-control">
                                        <option value=""> --- Please Select --- </option>
                                        <option value="320">Barisal</option>
                                        <option value="321">Chittagong</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Default Address</label>
                                <div class="col-sm-10">
                                    <label class="radio-inline">
                                        <input type="radio" name="default" value="1" />
                                        Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="default" value="0" checked="checked" />
                                        No
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="buttons clearfix">
                            <div class="pull-left"><a href="https://www.citytechbd.com/index.php?route=account/address" class="btn btn-default">Back</a></div>
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary"><span>Continue</span></button>
                            </div>
                        </div>
                    </form>
                </div>

                <?php include('partials/account-menu.php'); ?>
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