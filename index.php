<!doctype html>
<html lang="en" class="win chrome chrome139 webkit oc30 is-guest route-common-home store-0 skin-1 boxed-layout mobile-sticky layout-1 one-column column-left flexbox no-touchevents">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans:400,700%7COswald:400&subset=latin-ext">
    <link rel="stylesheet" type="text/css" href="./css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="./css/font-awesome.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="./css/style.minimal.css">
    <link rel="stylesheet" type="text/css" href="./css/main.style.css">
    <link rel="stylesheet" type="text/css" href="./css/master.css">
    <link rel="stylesheet" type="text/css" href="./css/mobile-container.css">
    <link rel="stylesheet" type="text/css" href="./css/header.css">
    

    <script>window['Journal'] = {"isPopup":false,"isPhone":false,"isTablet":false,"isDesktop":true,"filterScrollTop":false,"filterUrlValuesSeparator":",","countdownDay":"Day","countdownHour":"Hour","countdownMin":"Min","countdownSec":"Sec","globalPageColumnLeftTabletStatus":false,"globalPageColumnRightTabletStatus":false,"scrollTop":false,"scrollToTop":false,"notificationHideAfter":"2000","quickviewPageStyleCloudZoomStatus":true,"quickviewPageStyleAdditionalImagesCarousel":false,"quickviewPageStyleAdditionalImagesCarouselStyleSpeed":"500","quickviewPageStyleAdditionalImagesCarouselStyleAutoPlay":false,"quickviewPageStyleAdditionalImagesCarouselStylePauseOnHover":true,"quickviewPageStyleAdditionalImagesCarouselStyleDelay":"3000","quickviewPageStyleAdditionalImagesCarouselStyleLoop":false,"quickviewPageStyleAdditionalImagesHeightAdjustment":"5","quickviewPageStyleProductStockUpdate":false,"quickviewPageStylePriceUpdate":false,"quickviewPageStyleOptionsSelect":"none","quickviewText":"Quickview","mobileHeaderOn":"tablet","subcategoriesCarouselStyleSpeed":"500","subcategoriesCarouselStyleAutoPlay":true,"subcategoriesCarouselStylePauseOnHover":true,"subcategoriesCarouselStyleDelay":"3000","subcategoriesCarouselStyleLoop":false,"productPageStyleCloudZoomStatus":true,"productPageStyleCloudZoomPosition":"inner","productPageStyleAdditionalImagesCarousel":false,"productPageStyleAdditionalImagesCarouselStyleSpeed":"500","productPageStyleAdditionalImagesCarouselStyleAutoPlay":true,"productPageStyleAdditionalImagesCarouselStylePauseOnHover":true,"productPageStyleAdditionalImagesCarouselStyleDelay":"3000","productPageStyleAdditionalImagesCarouselStyleLoop":false,"productPageStyleAdditionalImagesHeightAdjustment":"5","productPageStyleProductStockUpdate":false,"productPageStylePriceUpdate":true,"productPageStyleOptionsSelect":"none","infiniteScrollStatus":false,"infiniteScrollOffset":"2","infiniteScrollLoadPrev":"Load Previous Products","infiniteScrollLoadNext":"Load Next Products","infiniteScrollLoading":"Loading...","infiniteScrollNoneLeft":"You have reached the end of the list.","checkoutUrl":"https:\/\/www.citytechbd.com\/index.php?route=checkout\/checkout","headerHeight":"60","headerCompactHeight":"60","searchStyleSearchAutoSuggestStatus":true,"searchStyleSearchAutoSuggestDescription":true,"headerMiniSearchDisplay":"default","stickyStatus":false,"stickyFullHomePadding":false,"stickyFullwidth":true,"stickyAt":"","stickyHeight":"40","headerTopBarHeight":"35","topBarStatus":false,"headerType":"mega","headerMobileHeight":"60","headerMobileStickyStatus":true,"headerMobileTopBarVisibility":false,"headerMobileTopBarHeight":"30","columnsCount":1};</script>
    <script>
        if (window.NodeList && !NodeList.prototype.forEach) {
            NodeList.prototype.forEach = Array.prototype.forEach;
        }

        (function () {
            if (Journal['isPhone']) {
                return;
            }

            var wrappers = ['search', 'cart', 'cart-content', 'logo', 'language', 'currency'];
            var documentClassList = document.documentElement.classList;

            function extractClassList() {
                return ['desktop', 'tablet', 'phone', 'desktop-header-active', 'mobile-header-active', 'mobile-menu-active'].filter(function (cls) {
                    return documentClassList.contains(cls);
                });
            }

            function mqr(mqls, listener) {
                Object.keys(mqls).forEach(function (k) {
                    mqls[k].addListener(listener);
                });

                listener();
            }

            function mobileMenu() {
                console.warn('mobile menu!');

                var element = document.querySelector('#main-menu');
                var wrapper = document.querySelector('.mobile-main-menu-wrapper');

                if (element && wrapper) {
                    wrapper.appendChild(element);
                }

                var main_menu = document.querySelector('.main-menu');

                if (main_menu) {
                    main_menu.classList.add('accordion-menu');
                }

                document.querySelectorAll('.main-menu .dropdown-toggle').forEach(function (element) {
                    element.classList.remove('dropdown-toggle');
                    element.classList.add('collapse-toggle');
                    element.removeAttribute('data-toggle');
                });

                document.querySelectorAll('.main-menu .dropdown-menu').forEach(function (element) {
                    element.classList.remove('dropdown-menu');
                    element.classList.remove('j-dropdown');
                    element.classList.add('collapse');
                });
            }

            function desktopMenu() {
                console.warn('desktop menu!');

                var element = document.querySelector('#main-menu');
                var wrapper = document.querySelector('.desktop-main-menu-wrapper');

                if (element && wrapper) {
                    wrapper.insertBefore(element, document.querySelector('#main-menu-2'));
                }

                var main_menu = document.querySelector('.main-menu');

                if (main_menu) {
                    main_menu.classList.remove('accordion-menu');
                }

                document.querySelectorAll('.main-menu .collapse-toggle').forEach(function (element) {
                    element.classList.add('dropdown-toggle');
                    element.classList.remove('collapse-toggle');
                    element.setAttribute('data-toggle', 'dropdown');
                });

                document.querySelectorAll('.main-menu .collapse').forEach(function (element) {
                    element.classList.add('dropdown-menu');
                    element.classList.add('j-dropdown');
                    element.classList.remove('collapse');
                });

                document.body.classList.remove('mobile-wrapper-open');
            }

            function mobileHeader() {
                console.warn('mobile header!');

                Object.keys(wrappers).forEach(function (k) {
                    var element = document.querySelector('#' + wrappers[k]);
                    var wrapper = document.querySelector('.mobile-' + wrappers[k] + '-wrapper');

                    if (element && wrapper) {
                        wrapper.appendChild(element);
                    }

                    if (wrappers[k] === 'cart-content') {
                        if (element) {
                            element.classList.remove('j-dropdown');
                            element.classList.remove('dropdown-menu');
                        }
                    }
                });

                var search = document.querySelector('#search');
                var cart = document.querySelector('#cart');

                if (search && (Journal['searchStyle'] === 'full')) {
                    search.classList.remove('full-search');
                    search.classList.add('mini-search');
                }

                if (cart && (Journal['cartStyle'] === 'full')) {
                    cart.classList.remove('full-cart');
                    cart.classList.add('mini-cart')
                }
            }

            function desktopHeader() {
                console.warn('desktop header!');

                Object.keys(wrappers).forEach(function (k) {
                    var element = document.querySelector('#' + wrappers[k]);
                    var wrapper = document.querySelector('.desktop-' + wrappers[k] + '-wrapper');

                    if (wrappers[k] === 'cart-content') {
                        if (element) {
                            element.classList.add('j-dropdown');
                            element.classList.add('dropdown-menu');
                            document.querySelector('#cart').appendChild(element);
                        }
                    } else {
                        if (element && wrapper) {
                            wrapper.appendChild(element);
                        }
                    }
                });

                var search = document.querySelector('#search');
                var cart = document.querySelector('#cart');

                if (search && (Journal['searchStyle'] === 'full')) {
                    search.classList.remove('mini-search');
                    search.classList.add('full-search');
                }

                if (cart && (Journal['cartStyle'] === 'full')) {
                    cart.classList.remove('mini-cart');
                    cart.classList.add('full-cart');
                }

                documentClassList.remove('mobile-cart-content-container-open');
                documentClassList.remove('mobile-main-menu-container-open');
                documentClassList.remove('mobile-overlay');
            }

            function moveElements(classList) {
                if (classList.includes('mobile-header-active')) {
                    mobileHeader();
                    mobileMenu();
                } else if (classList.includes('mobile-menu-active')) {
                    desktopHeader();
                    mobileMenu();
                } else {
                    desktopHeader();
                    desktopMenu();
                }
            }

            var mqls = {
                phone: window.matchMedia('(max-width: 768px)'),
                tablet: window.matchMedia('(max-width: 1024px)'),
                menu: window.matchMedia('(max-width: ' + Journal['mobileMenuOn'] + 'px)')
            };

            mqr(mqls, function () {
                var oldClassList = extractClassList();

                if (Journal['isDesktop']) {
                    if (mqls.phone.matches) {
                        documentClassList.remove('desktop');
                        documentClassList.remove('tablet');
                        documentClassList.add('mobile');
                        documentClassList.add('phone');
                    } else if (mqls.tablet.matches) {
                        documentClassList.remove('desktop');
                        documentClassList.remove('phone');
                        documentClassList.add('mobile');
                        documentClassList.add('tablet');
                    } else {
                        documentClassList.remove('mobile');
                        documentClassList.remove('phone');
                        documentClassList.remove('tablet');
                        documentClassList.add('desktop');
                    }

                    if (documentClassList.contains('phone') || (documentClassList.contains('tablet') && Journal['mobileHeaderOn'] === 'tablet')) {
                        documentClassList.remove('desktop-header-active');
                        documentClassList.add('mobile-header-active');
                    } else {
                        documentClassList.remove('mobile-header-active');
                        documentClassList.add('desktop-header-active');
                    }
                }

                if (documentClassList.contains('desktop-header-active') && mqls.menu.matches) {
                    documentClassList.add('mobile-menu-active');
                } else {
                    documentClassList.remove('mobile-menu-active');
                }

                var newClassList = extractClassList();

                if (oldClassList.join(' ') !== newClassList.join(' ')) {
                    if (documentClassList.contains('safari') && !documentClassList.contains('ipad') && navigator.maxTouchPoints && navigator.maxTouchPoints > 2) {
                        window.fetch('index.php?route=journal3/journal3/device_detect', {
                            method: 'POST',
                            body: 'device=ipad',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            }
                        }).then(function (data) {
                            return data.json();
                        }).then(function (data) {
                            if (data.response.reload) {
                                window.location.reload();
                            }
                        });
                    }

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', function () {
                            moveElements(newClassList);
                        });
                    } else {
                        moveElements(newClassList);
                    }
                }
            });

        })();

        (function () {
            var cookies = {};
            var style = document.createElement('style');
            var documentClassList = document.documentElement.classList;

            document.head.appendChild(style);

            document.cookie.split('; ').forEach(function (c) {
                var cc = c.split('=');
                cookies[cc[0]] = cc[1];
            });

            if (Journal['popup']) {
                for (var i in Journal['popup']) {
                    if (!cookies['p-' + Journal['popup'][i]['c']]) {
                        documentClassList.add('popup-open');
                        documentClassList.add('popup-center');
                        break;
                    }
                }
            }

            if (Journal['notification']) {
                for (var i in Journal['notification']) {
                    if (cookies['n-' + Journal['notification'][i]['c']]) {
                        style.sheet.insertRule('.module-notification-' + Journal['notification'][i]['m'] + '{ display:none }');
                    }
                }
            }

            if (Journal['headerNotice']) {
                for (var i in Journal['headerNotice']) {
                    if (cookies['hn-' + Journal['headerNotice'][i]['c']]) {
                        style.sheet.insertRule('.module-header_notice-' + Journal['headerNotice'][i]['m'] + '{ display:none }');
                    }
                }
            }

            if (Journal['layoutNotice']) {
                for (var i in Journal['layoutNotice']) {
                    if (cookies['ln-' + Journal['layoutNotice'][i]['c']]) {
                        style.sheet.insertRule('.module-layout_notice-' + Journal['layoutNotice'][i]['m'] + '{ display:none }');
                    }
                }
            }
        })();
    </script>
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

		<div id="common-home" class="container">
			<div class="row">

				<?php include('partials/left-menu.php'); ?>

				<div id="content" class="col-sm-9">
					<div id="content-top">
						<div class="grid-rows">
							<div class="grid-row grid-row-content-top-1">
								<div class="grid-cols">
									<div class="grid-col grid-col-content-top-1-1">
										<div class="grid-items">
											<div class="grid-item grid-item-content-top-1-1-1">
												<div id="myCarousel" class="carousel slide" data-ride="carousel">
                                                    <!-- Wrapper for slides -->
                                                    <div class="carousel-inner">
                                                        <div class="item active">
                                                            <img src="https://www.citytechbd.com/image/cache/catalog/banner/arduino-mega-2560-r3-960x400.jpeg" alt="First Slide">
                                                        </div>

                                                        <div class="item">
                                                            <img src="https://www.citytechbd.com/image/cache/catalog/banner/arduino-mega-2560-r3-960x400.jpeg" alt="Second Slide">
                                                        </div>

                                                        <div class="item">
                                                            <img src="https://www.citytechbd.com/image/cache/catalog/banner/arduino-mega-2560-r3-960x400.jpeg" alt="Third Slide">
                                                        </div>
                                                    </div>
                                                </div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="grid-row grid-row-content-top-2">
								<div class="grid-cols">
									<div class="grid-col grid-col-content-top-2-1">
										<div class="grid-items">
											<div class="grid-item grid-item-content-top-2-1-1">
												<div class="module module-products module-products-302 module-products-grid">
													<div class="module-body">
														<div class="module-item module-item-1">
															<h3 class="title module-title">Accessories Deals</h3>
															<div class="product-grid">
																<div class="product-layout has-extra-button">
																	<div class="product-thumb">
																		<div class="image">
																			<div class="quickview-button">
																				<a
																					class="btn btn-quickview"
																					data-toggle="tooltip"
																					data-tooltip-class="module-products-302 module-products-grid quickview-tooltip"
																					data-placement="top"
																					title=""
																					onclick="quickview('2053')"
																					data-original-title="Quickview"
																				>
																					<span class="btn-text">Quickview</span>
																				</a>
																			</div>

																			<a href="https://www.citytechbd.com/14-key-rf-knob-monochrome-with-lid-pwm-dimmer" class="product-img has-second-image">
																				<div>
																					<img
																						src="https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bd-citytech-bd-250x250w.JPG"
																						srcset="
																							https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bd-citytech-bd-250x250w.JPG 1x,
																							https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bd-citytech-bd-500x500w.JPG 2x
																						"
																						width="250"
																						height="250"
																						alt="14 key RF+ Knob Monochrome with lid (Button Function)  RF Remote Control PWM Dimmer 5-24V"
																						title="14 key RF+ Knob Monochrome with lid (Button Function)  RF Remote Control PWM Dimmer 5-24V"
																						class="img-responsive img-first"
																					/>

																					<img
																						src="https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bangladesh-citytech-bd-250x250w.JPG"
																						srcset="
																							https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bangladesh-citytech-bd-250x250w.JPG 1x,
																							https://www.citytechbd.com/image/cache/catalog/14-key-rf-knob-monochrome-with-lid-pwm-dimmer-price-in-bangladesh-citytech-bd-500x500w.JPG 2x
																						"
																						width="250"
																						height="250"
																						alt="14 key RF+ Knob Monochrome with lid (Button Function)  RF Remote Control PWM Dimmer 5-24V"
																						title="14 key RF+ Knob Monochrome with lid (Button Function)  RF Remote Control PWM Dimmer 5-24V"
																						class="img-responsive img-second"
																					/>
																				</div>
																			</a>
																		</div>

																		<div class="caption">
																			<div class="name">
																				<a href="https://www.citytechbd.com/14-key-rf-knob-monochrome-with-lid-pwm-dimmer">
																					14 key RF+ Knob Monochrome with lid (Button Function) RF Remote Control PWM Dimmer 5-24V
																				</a>
																			</div>

																			<div class="description">
																				14 key RF+ Knob Monochrome with lid (Button Function)&nbsp; RF Remote Control PWM Dimmer 5-24V Price in BDUpgrade your control panels with the&nbsp;RF..
																			</div>

																			<div>
																				<div class="price">
																					<div>
																						<span class="price-normal">1,150৳</span>
																					</div>
																				</div>

																				<div class="rating no-rating">
																					<div class="rating-stars">
																						<span class="fa fa-stack"><i class="fa fa-star-o fa-stack-2x"></i></span>
																						<span class="fa fa-stack"><i class="fa fa-star-o fa-stack-2x"></i></span>
																						<span class="fa fa-stack"><i class="fa fa-star-o fa-stack-2x"></i></span>
																						<span class="fa fa-stack"><i class="fa fa-star-o fa-stack-2x"></i></span>
																						<span class="fa fa-stack"><i class="fa fa-star-o fa-stack-2x"></i></span>
																					</div>
																				</div>

																				<div class="buttons-wrapper">
																					<div class="button-group">
																						<div class="cart-group">
																							<div class="stepper">
																								<input type="text" name="quantity" value="1" data-minimum="1" class="form-control" />
																								<input type="hidden" name="product_id" value="2053" />
																								<span>
																									<i class="fa fa-angle-up"></i>
																									<i class="fa fa-angle-down"></i>
																								</span>
																							</div>

																							<div>
																								<a
																									class="btn btn-cart"
																									data-toggle="tooltip"
																									data-tooltip-class="module-products-302 module-products-grid cart-tooltip"
																									data-placement="top"
																									title=""
																									onclick="cart.add('2053', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val());"
																									data-loading-text="&lt;span class='btn-text'&gt;Add to Cart&lt;/span&gt;"
																									data-original-title="Add to Cart"
																								>
																									<span class="btn-text">Add to Cart</span>
																								</a>
																							</div>
																						</div>

																						<div class="wish-group">
																							<a
																								class="btn btn-wishlist"
																								data-toggle="tooltip"
																								data-tooltip-class="module-products-302 module-products-grid wishlist-tooltip"
																								data-placement="top"
																								title=""
																								onclick="wishlist.add('2053')"
																								data-original-title="Add to Wish List"
																							>
																								<span class="btn-text">Add to Wish List</span>
																							</a>

																							<a
																								class="btn btn-compare"
																								data-toggle="tooltip"
																								data-tooltip-class="module-products-302 module-products-grid compare-tooltip"
																								data-placement="top"
																								title=""
																								onclick="compare.add('2053')"
																								data-original-title="Compare this Product"
																							>
																								<span class="btn-text">Compare this Product</span>
																							</a>
																						</div>
																					</div>
																				</div>
																			</div>

																			<div class="extra-group">
																				<div>
																					<a
																						class="btn btn-extra btn-extra-46"
																						onclick="cart.add('2053', $(this).closest('.product-thumb').find('.button-group input[name=\'quantity\']').val(), true);"
																						data-loading-text="&lt;span class='btn-text'&gt;Buy Now&lt;/span&gt;"
																					>
																						<span class="btn-text">Buy Now</span>
																					</a>
																					<a
																						class="btn btn-extra btn-extra-93"
																						href="javascript:open_popup(22)"
																						data-product_id="2053"
																						data-product_url="https://www.citytechbd.com/14-key-rf-knob-monochrome-with-lid-pwm-dimmer"
																						data-loading-text="&lt;span class='btn-text'&gt;Ask Question&lt;/span&gt;"
																					>
																						<span class="btn-text">Ask Question</span>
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


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="./js/anime.min.js"></script>
    <script src="./js/lazyload.min.js"></script>
    <script src="./js/jquery.countdown.min.js"></script>
    <script src="./js/typeahead.jquery.min.js"></script>
    <script src="./js/jquery.hoverIntent.min.js"></script>
    <script src="./js/master.js"></script>
    <script>
        $('.carousel').carousel({
            interval: 2000 // 3 seconds
        });
    </script>
  </body>
</html>