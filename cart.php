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
        </ul>

        <div id="checkout-cart" class="container">
            <div class="row">
                <div id="content" class="col-sm-12">
                    <div class="cart-page">
                        <form action="https://www.citytechbd.com/index.php?route=checkout/cart/edit" method="post" enctype="multipart/form-data" class="cart-table">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <td class="text-center td-image">Image</td>
                                            <td class="text-left td-name">Product Name</td>
                                            <td class="text-center td-model">Model</td>
                                            <td class="text-center td-qty">Quantity</td>
                                            <td class="text-center td-price">Unit Price</td>
                                            <td class="text-center td-total">Total</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center td-image">
                                                <a href="https://www.citytechbd.com/dc-dc-600w-10-60v-to-12-80v-boost-converter-step-up-module-power-supply">
                                                    <img
                                                        src="https://www.citytechbd.com/image/cache/catalog/dc-dc-600w-10-60v-to-12-80v-boost-converter-step-up-module-power-supply-citytech-bd-60x60.jpg"
                                                        alt="DC-DC 600W 10-60V to 12-80V Boost Converter Step Up Module Power Supply"
                                                        title="DC-DC 600W 10-60V to 12-80V Boost Converter Step Up Module Power Supply"
                                                    />
                                                </a>
                                            </td>
                                            <td class="text-left td-name">
                                                <a href="https://www.citytechbd.com/dc-dc-600w-10-60v-to-12-80v-boost-converter-step-up-module-power-supply">DC-DC 600W 10-60V to 12-80V Boost Converter Step Up Module Power Supply</a>
                                            </td>
                                            <td class="text-center td-model">CTBD-0013</td>
                                            <td class="text-center td-qty">
                                                <div class="input-group btn-block">
                                                    <div class="stepper">
                                                        <input type="text" name="quantity[17016]" value="1" size="1" class="form-control" />
                                                        <span>
                                                            <i class="fa fa-angle-up"></i>
                                                            <i class="fa fa-angle-down"></i>
                                                        </span>
                                                    </div>
                                                    <span class="input-group-btn">
                                                        <button type="submit" data-toggle="tooltip" title="" class="btn btn-update" data-original-title="Update"><i class="fa fa-refresh"></i></button>
                                                        <button type="button" data-toggle="tooltip" title="" class="btn btn-remove" onclick="cart.remove('17016');" data-original-title="Remove"><i class="fa fa-times-circle"></i></button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center td-price">745৳</td>
                                            <td class="text-center td-total">745৳</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <div class="cart-bottom">
                            <div class="panels-total">
                                <div class="cart-panels">
                                    <h2 class="title">What would you like to do next?</h2>
                                    <p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
                                    <div class="panel-group" id="accordion">
                                        <div class="panel panel-default panel-coupon">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a href="#collapse-coupon" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">Use Coupon Code <i class="fa fa-caret-down"></i></a>
                                                </h4>
                                            </div>
                                            <div id="collapse-coupon" class="panel-collapse collapse">
                                                <div class="panel-body form-group">
                                                    <label class="control-label" for="input-coupon">Enter your coupon here</label>
                                                    <div class="input-group">
                                                        <input type="text" name="coupon" value="" placeholder="Enter your coupon here" id="input-coupon" class="form-control" />
                                                        <span class="input-group-btn">
                                                            <input type="button" value="Apply Coupon" id="button-coupon" data-loading-text="Loading..." class="btn btn-primary" />
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="panel panel-default panel-shipping">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a href="#collapse-shipping" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">Estimate Shipping &amp; Taxes <i class="fa fa-caret-down"></i></a>
                                                </h4>
                                            </div>
                                            <div id="collapse-shipping" class="panel-collapse collapse">
                                                <div class="panel-body">
                                                    <p>Enter your destination to get a shipping estimate.</p>
                                                    <div class="form-horizontal">
                                                        <div class="form-group required">
                                                            <label class="col-sm-2 control-label" for="input-country">Country</label>
                                                            <div class="col-sm-10">
                                                                <select name="country_id" id="input-country" class="form-control">
                                                                    <option value=""> --- Please Select --- </option>
                                                                    <option value="244">Aaland Islands</option>
                                                                    <option value="1">Afghanistan</option>
                                                                    <option value="2">Albania</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group required">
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
                                                            <label class="col-sm-2 control-label" for="input-postcode">Post Code</label>
                                                            <div class="col-sm-10">
                                                                <input type="text" name="postcode" value="" placeholder="Post Code" id="input-postcode" class="form-control" />
                                                            </div>
                                                        </div>
                                                        <div class="buttons">
                                                            <div class="pull-right">
                                                                <button type="button" id="button-quote" data-loading-text="Loading..." class="btn btn-primary">Get Quotes</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="panel panel-default panel-voucher">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a href="#collapse-voucher" data-toggle="collapse" data-parent="#accordion" class="accordion-toggle">Use Gift Certificate <i class="fa fa-caret-down"></i></a>
                                                </h4>
                                            </div>
                                            <div id="collapse-voucher" class="panel-collapse collapse">
                                                <div class="panel-body form-group">
                                                    <label class="control-label" for="input-voucher">Enter your gift certificate code here</label>
                                                    <div class="input-group">
                                                        <input type="text" name="voucher" value="" placeholder="Enter your gift certificate code here" id="input-voucher" class="form-control" />
                                                        <span class="input-group-btn">
                                                            <input type="submit" value="Apply Gift Certificate" id="button-voucher" data-loading-text="Loading..." class="btn btn-primary" />
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cart-total">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td class="text-right"><strong>Sub-Total:</strong></td>
                                                <td class="text-right">3,095৳</td>
                                            </tr>
                                            <tr>
                                                <td class="text-right"><strong>Total:</strong></td>
                                                <td class="text-right">3,095৳</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="buttons clearfix">
                                <div class="pull-left">
                                    <a href="https://www.citytechbd.com/index.php?route=common/home" class="btn btn-default"><span>Continue Shopping</span></a>
                                </div>
                                <div class="pull-right">
                                    <a href="https://www.citytechbd.com/index.php?route=checkout/checkout" class="btn btn-primary"><span>Checkout</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    
        <div id="bottom" class="bottom top-row">
            <div class="grid-rows">
                <div class="grid-row grid-row-bottom-1">
                    <div class="grid-cols">
                        <div class="grid-col grid-col-bottom-1-2">
                            <div class="grid-items">
                                <div class="grid-item grid-item-bottom-1-2-1">
                                    <div class="module module-products module-products-262 module-products-grid carousel-mode">
                                        <div class="module-body">
                                                <div id="responsiveCarousel" class="carousel slide" data-ride="carousel">
                                                    <ul class="nav nav-tabs">
                                                        <li class="tab-1 active">
                                                                <a href="#products-68a923c5b8c63-tab-1" data-toggle="tab">Purchased together</a>
                                                            </li>
                                                    </ul>
                                                    <div class="carousel-inner product-grid">

                                                        <div class="item active">
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="https://www.citytechbd.com/dc-400w-15a-step-up-boost-converter" class="product-img has-second-image">
                                                                                <div>
                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-first"
                                                                                    />

                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-second"
                                                                                    />
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="https://www.citytechbd.com/dc-400w-15a-step-up-boost-converter" class="product-img has-second-image">
                                                                                <div>
                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-first"
                                                                                    />

                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-second"
                                                                                    />
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="https://www.citytechbd.com/dc-400w-15a-step-up-boost-converter" class="product-img has-second-image">
                                                                                <div>
                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-first"
                                                                                    />

                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-second"
                                                                                    />
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="https://www.citytechbd.com/dc-400w-15a-step-up-boost-converter" class="product-img has-second-image">
                                                                                <div>
                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-first"
                                                                                    />

                                                                                    <img
                                                                                        src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg"
                                                                                        srcset="
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x,
                                                                                            https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x
                                                                                        "
                                                                                        width="250"
                                                                                        height="250"
                                                                                        alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply"
                                                                                        class="img-responsive img-second"
                                                                                    />
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="item">
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="#" class="product-img has-second-image">
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-first">
                                                                        
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-second">   
                                                                            </a>   
                                                                                                                    
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="#" class="product-img has-second-image">
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-first">
                                                                        
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-second">   
                                                                            </a>   
                                                                                                                    
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="#" class="product-img has-second-image">
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-first">
                                                                        
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-second">   
                                                                            </a>   
                                                                                                                    
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 col-sm-6 col-md-3 product-wrapper">
                                                                <div class="product-layout product">
                                                                    <div class="product-thumb">
                                                                        <div class="image">
                                                                            <a href="#" class="product-img has-second-image">
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-250x250w.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bd-500x500w.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-first">
                                                                        
                                                                                    <img src="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg" srcset="https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-250x250h.jpg 1x, https://www.citytechbd.com/image/cache/catalog/400W-boost-constant-current-module-citytech-bangladesh-500x500h.jpg 2x" width="250" height="250" alt="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" title="DC 400W 15A Step-up Boost Converter Constant Current Power Supply" class="img-responsive img-second">   
                                                                            </a>   
                                                                                                                    
                                                                        </div>
                                                                        
                                                                        <div class="caption">
                                                                            <div class="name"><a href="https://www.citytechbd.com/IRFZ44N_MOSFET">IRFZ44N MOSFET</a></div>
                                                                            <div class="price">
                                                                                <div>
                                                                                    <span class="price-normal">48৳</span>
                                                                                </div>
                                                                            </div>

                                                                            <div class="buttons-wrapper">
                                                                                <div class="button-group">
                                                                                    <div class="cart-group">
                                                                                        <div class="stepper">
                                                                                            <input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
                                                                                            <input type="hidden" name="product_id" value="913" />
                                                                                            <span>
                                                                                                <i class="fa fa-angle-up"></i>
                                                                                                <i class="fa fa-angle-down"></i>
                                                                                            </span>
                                                                                        </div>

                                                                                        <div>
                                                                                            <a class="btn btn-cart" onclick="cart.add('913', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());" data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;">
                                                                                                <span class="btn-text">Add to Cart</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="wish-group">
                                                                                        <a class="btn btn-wishlist" data-toggle="tooltip" data-tooltip-class="module-products-262 module-products-grid wishlist-tooltip" data-placement="top" title="" onclick="wishlist.add('913')" data-original-title="Add to Wish List">
                                                                                            <span class="btn-text">Add to Wish List</span>
                                                                                        </a>

                                                                                        <a
                                                                                            class="btn btn-compare"
                                                                                            data-toggle="tooltip"
                                                                                            data-tooltip-class="module-products-262 module-products-grid compare-tooltip"
                                                                                            data-placement="top"
                                                                                            title=""
                                                                                            onclick="compare.add('913')"
                                                                                            data-original-title="Compare this Product"
                                                                                        >
                                                                                            <span class="btn-text">Compare this Product</span>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>      
                                                                        
                                                                    </div>    
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <!-- Controls -->
                                                    <a class="left carousel-control" href="#responsiveCarousel" data-slide="prev">&#10094;</a>
                                                    <a class="right carousel-control" href="#responsiveCarousel" data-slide="next">&#10095;</a>

                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    <script src="./js/cjs.js"></script>
    <script src="./js/swiper.min.js"></script>
    <script src="./js/master.js"></script>
    
  </body>
</html>