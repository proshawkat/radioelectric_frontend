<!doctype html>
<html lang="en" class="desktop win chrome chrome139 webkit oc30 is-guest route-checkout-cart store-0 skin-1 boxed-layout desktop-header-active mobile-sticky layout-7 flexbox no-touchevents">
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
            <li><a href="https://www.citytechbd.com/index.php?route=account/account">Shopping Cart</a></li>
            <li><a href="#">Checkout</a></li>
        </ul>

        <div id="account-edit" class="container">
            <div class="row">
                <div id="content" class="col-sm-9">
                    <form action="https://www.citytechbd.com/index.php?route=account/edit" method="post" enctype="multipart/form-data" class="form-horizontal">
                        <div id="account">
                            <legend>Your Personal Details</legend>
                            <div class="form-group required account-firstname">
                                <label class="col-sm-2 control-label" for="input-firstname">First Name </label>
                                <div class="col-sm-10">
                                    <input type="text" name="firstname" value="john" placeholder="First Name" id="input-firstname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-lastname">
                                <label class="col-sm-2 control-label" for="input-lastname">Last Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="lastname" value="john" placeholder="Last Name" id="input-lastname" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-email">
                                <label class="col-sm-2 control-label" for="input-email">E-Mail</label>
                                <div class="col-sm-10">
                                    <input type="email" name="email" value="xiyefar967@iotrama.com" placeholder="E-Mail" id="input-email" class="form-control" />
                                </div>
                            </div>
                            <div class="form-group required account-telephone">
                                <label class="col-sm-2 control-label" for="input-telephone">Telephone</label>
                                <div class="col-sm-10">
                                    <input type="tel" name="telephone" value="0147554455" placeholder="Telephone" id="input-telephone" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="buttons clearfix">
                            <div class="pull-left"><a href="https://www.citytechbd.com/index.php?route=account/account" class="btn btn-default">Back</a></div>
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary"><span>Continue</span></button>
                            </div>
                        </div>
                    </form>
                </div>
                <aside id="column-right" class="side-column">
                    <div class="grid-rows">
                        <div class="grid-row grid-row-column-right-1">
                            <div class="grid-cols">
                                <div class="grid-col grid-col-column-right-1-1">
                                    <div class="grid-items">
                                        <div class="grid-item grid-item-column-right-1-1-1">
                                            <div class="accordion-menu accordion-menu-126">
                                                <h3 class="title module-title">Account Menu</h3>
                                                <ul class="j-menu">
                                                    <li class="menu-item accordion-menu-item accordion-menu-item-1">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/account">
                                                            <span class="links-text">My Account</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-2">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/address">
                                                            <span class="links-text">Address Book</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-3">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/wishlist"> <span class="links-text">Wishlist</span><span class="count-badge wishlist-badge">1</span> </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-4">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/order">
                                                            <span class="links-text">Order History</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-5">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/download">
                                                            <span class="links-text">Downloads</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-6">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/recurring">
                                                            <span class="links-text">Recurring Payments</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-7">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/reward">
                                                            <span class="links-text">Reward Points</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-8">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/return/add">
                                                            <span class="links-text">Returns</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-9">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/transaction">
                                                            <span class="links-text">Transactions</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item accordion-menu-item accordion-menu-item-10">
                                                        <a href="https://www.citytechbd.com/index.php?route=account/newsletter">
                                                            <span class="links-text">Newsletter</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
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