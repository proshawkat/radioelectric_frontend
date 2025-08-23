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
            <li><a href="https://www.citytechbd.com/index.php?route=account/login">Login</a></li>
        </ul>

        <div id="account-login" class="container">
            <div class="row">
                <div id="content" class="col-sm-9">
                    <div class="row login-box">
                        <div class="col-sm-6">
                            <div class="well">
                                <h2 class="title">New Customer</h2>
                                <p><strong>Register Account</strong></p>
                                <p>By creating an account you will be able to shop faster, be up to date on an order's status, and keep track of the orders you have previously made.</p>
                                <div class="buttons">
                                    <div class="pull-right">
                                        <a href="https://www.citytechbd.com/index.php?route=account/register" class="btn btn-primary">Continue</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="well">
                                <h2 class="title">Returning Customer</h2>
                                <p><strong>I am a returning customer</strong></p>
                                <form action="https://www.citytechbd.com/index.php?route=account/login" method="post" enctype="multipart/form-data" class="form-horizontal login-form">
                                    <div class="form-group">
                                        <label class="control-label" for="input-email">E-Mail Address</label>
                                        <input type="text" name="email" value="" placeholder="E-Mail Address" id="input-email" class="form-control" />
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label" for="input-password">Password</label>
                                        <input type="password" name="password" value="" placeholder="Password" id="input-password" class="form-control" />
                                        <div><a href="https://www.citytechbd.com/index.php?route=account/forgotten" target="_top">Forgotten Password</a></div>
                                    </div>
                                    <div class="buttons">
                                        <div class="pull-right">
                                            <button type="submit" class="btn btn-primary" data-loading-text="&lt;span&gt;Login&lt;/span&gt;"><span>Login</span></button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="redirect" value="https://www.citytechbd.com/index.php?route=account/address" />
                                </form>
                            </div>
                        </div>
                    </div>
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