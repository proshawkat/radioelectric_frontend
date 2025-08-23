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
            <li><a href="https://www.citytechbd.com/index.php?route=account/login">Register</a></li>
        </ul>

        <div id="account-register" class="container">
            <div class="row">
                <div id="content" class="col-sm-9 register-page">
                    <p>If you already have an account with us, please login at the <a href="https://www.citytechbd.com/index.php?route=account/login">login page</a>.</p>
                    <form action="https://www.citytechbd.com/index.php?route=account/register" method="post" enctype="multipart/form-data" class="register-form form-horizontal">
                        <div id="account">
                            <legend>Your Personal Details</legend>
                            <div class="form-group required account-customer-group" style="display:  none ;">
                                <label class="col-sm-2 control-label">Customer Group</label>
                                <div class="col-sm-10">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="customer_group_id" value="1" checked="checked" />
                                            Default
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group required account-firstname">
                                <label class="col-sm-2 control-label" for="input-firstname">First Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="firstname" value="" placeholder="First Name" id="input-firstname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-lastname">
                                <label class="col-sm-2 control-label" for="input-lastname">Last Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="lastname" value="" placeholder="Last Name" id="input-lastname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-email">
                                <label class="col-sm-2 control-label" for="input-email">E-Mail</label>
                                <div class="col-sm-10">
                                    <input type="email" name="email" value="" placeholder="E-Mail" id="input-email" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-telephone">
                                <label class="col-sm-2 control-label" for="input-telephone">Telephone</label>
                                <div class="col-sm-10">
                                    <input type="tel" name="telephone" value="" placeholder="Telephone" id="input-telephone" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <fieldset>
                            <legend>Your Password</legend>
                            <div class="form-group required">
                                <label class="col-sm-2 control-label account-pass" for="input-password">Password</label>
                                <div class="col-sm-10">
                                    <input type="password" name="password" value="" placeholder="Password" id="input-password" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-pass2">
                                <label class="col-sm-2 control-label" for="input-confirm">Password Confirm</label>
                                <div class="col-sm-10">
                                    <input type="password" name="confirm" value="" placeholder="Password Confirm" id="input-confirm" class="form-control" />
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Newsletter</legend>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Subscribe</label>
                                <div class="col-sm-10">
                                    <label class="radio-inline">
                                        <input type="radio" name="newsletter" value="1" />
                                        Yes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="newsletter" value="0" checked="checked" />
                                        No
                                    </label>
                                </div>
                            </div>
                        </fieldset>

                        <div class="buttonss">
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                                    <label class="form-check-label" for="flexCheckChecked">
                                        I have read and agree to the <a href="https://www.citytechbd.com/index.php?route=information/information/agree&amp;information_id=3" class="agree"><b>Privacy Policy</b></a>
                                    </label>
                                </div>
                            
                                <button type="submit" class="btn btn-primary" data-loading-text="&lt;span&gt;Continue&lt;/span&gt;"><span>Continue</span></button>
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