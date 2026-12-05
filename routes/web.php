<?php

    use App\Http\Controllers\AdminAuthController;
    use App\Http\Controllers\Auth\AuthenticatedSessionController;
    use App\Http\Controllers\BannerController;
    use App\Http\Controllers\BlogController;
    use App\Http\Controllers\BrandController;
    use App\Http\Controllers\BkashPaymentController;
    use App\Http\Controllers\CampaignController;
    use App\Http\Controllers\CategoryController;
    use App\Http\Controllers\CharityController;
    use App\Http\Controllers\CouponController;
    use App\Http\Controllers\CustomerController;
    use App\Http\Controllers\DeliveryController;
    use App\Http\Controllers\FeaturedProductController;
    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\LandingController;
    use App\Http\Controllers\NavMenuController;
    use App\Http\Controllers\OfferController;
    use App\Http\Controllers\OrderController;
    use App\Http\Controllers\PagesController;
    use App\Http\Controllers\PosController;
    use App\Http\Controllers\ProductController;
    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\RoleManagementController;
    use App\Http\Controllers\SelectedCategoryController;
    use App\Http\Controllers\SettingController;
    use App\Http\Controllers\SmsCampaignController;
    use App\Http\Controllers\SmsController;
    use App\Http\Controllers\SslCommerzPaymentController;
    use App\Http\Controllers\SubcategoryController;
    use App\Http\Controllers\SubSubcategoryController;
    use App\Http\Controllers\SunnahShoppingController;
    use App\Http\Controllers\TestController;
    use App\Http\Controllers\TodayDealController;
    use App\Http\Controllers\TodaysDealController;
    use App\Http\Controllers\TransactionController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\VariationController;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\ReviewController;

    Route::controller(AdminAuthController::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', 'create')->name('login');
        Route::post('/login', 'store');
        Route::post('/logout', 'destroy')->name('logout');
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/fraudCheck', 'fraudCheck')->name('froudCheck')->middleware(['auth', 'permission:orders.fraud-check']);
        Route::get('/awajDigital', 'CheckBalance')->middleware(['auth', 'permission:settings.view']);
        Route::post('/sslc/success', 'success')->name('sslc.success');
        Route::get('/sslc/failure', 'failure')->name('sslc.failure');
        Route::get('/sslc/cancel', 'cancel')->name('sslc.cancel');
        Route::get('/sslc/ipn', 'ipn')->name('sslc.ipn');
    });

    Route::controller(TestController::class)->group(function () {
        Route::get('/test', 'test')->name('test')->middleware(['auth', 'permission:settings.manage']);
    });

    Route::middleware('auth')->name('admin.')->prefix('admin')->group(function () {
        Route::controller(HomeController::class)->group(function () {
            Route::get('/dashboard/analytics', 'dashboardAnalytics')->name('dashboard.analytics')->middleware('permission:dashboard.view');
            Route::get('/dashboard', 'dashboard')->name('dashboard')->middleware('permission:dashboard.view');
        });

        Route::controller(RoleManagementController::class)->prefix('roles')->name('roles.')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:roles.view|roles.manage|roles.assign');
            Route::get('/create', 'create')->name('create')->middleware('permission:roles.manage');
            Route::get('/{role}/edit', 'edit')->name('edit')->middleware('permission:roles.manage');
            Route::post('/', 'store')->name('store')->middleware('permission:roles.manage');
            Route::put('/{role}', 'update')->name('update')->middleware('permission:roles.manage');
            Route::delete('/{role}', 'destroy')->name('destroy')->middleware('permission:roles.manage');
            Route::put('/users/{user}/role', 'assignUserRole')->name('users.assign-role')->middleware('permission:roles.assign');
        });

        // Sunnah Shopping Routes
        Route::controller(SunnahShoppingController::class)->prefix('sunnah')->name('sunnah.')->group(function () {
            Route::get('/category', 'categoryIndex')->name('category.index')->middleware('permission:sunnah.view|sunnah.manage');
            Route::post('/category/store', 'storeCategory')->name('category.store')->middleware('permission:sunnah.manage');
            Route::post('/category/update', 'updateCategory')->name('category.update')->middleware('permission:sunnah.manage');
            Route::delete('/category/destroy/{id}', 'destroyCategory')->name('category.destroy')->middleware('permission:sunnah.manage');
            Route::post('/category/status/{id}', 'toggleStatusCategory')->name('category.status.update')->middleware('permission:sunnah.manage');

            Route::get('/subcategory', 'subcategoryIndex')->name('subcategory.index')->middleware('permission:sunnah.view|sunnah.manage');
            Route::post('/subcategory/store', 'storeSubcategory')->name('subcategory.store')->middleware('permission:sunnah.manage');
            Route::post('/subcategory/update', 'updateSubcategory')->name('subcategory.update')->middleware('permission:sunnah.manage');
            Route::delete('/subcategory/destroy/{id}', 'destroySubcategory')->name('subcategory.destroy')->middleware('permission:sunnah.manage');
            Route::post('/subcategory/status/{id}', 'toggleStatusSubcategory')->name('subcategory.status.update')->middleware('permission:sunnah.manage');

            Route::get('/products', 'products')->name('products.index')->middleware('permission:sunnah.view|sunnah.manage');
            Route::post('/product/store', 'storeProduct')->name('product.store')->middleware('permission:sunnah.manage');
            Route::post('/product/update', 'updateProduct')->name('product.update')->middleware('permission:sunnah.manage');
            Route::delete('/product/destroy/{id}', 'destroyProduct')->name('product.destroy')->middleware('permission:sunnah.manage');
            Route::get('/get-subcategories', 'getSubcategories')->name('get.subcategories')->middleware('permission:sunnah.view|sunnah.manage');
        });

        // Category Routes
        Route::controller(CategoryController::class)->name('category.')->prefix('category')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:categories.view|categories.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:categories.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:categories.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:categories.manage');
            Route::post('/update', 'updateAjax')->name('update')->middleware('permission:categories.manage');
        });

        // Subcategory Routes
        Route::controller(SubcategoryController::class)->name('subcategory.')->prefix('subcategory')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:subcategories.view|subcategories.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:subcategories.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:subcategories.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:subcategories.manage');
            Route::post('/update', 'updateAjax')->name('update')->middleware('permission:subcategories.manage');
        });

        // Subcategory Routes
        Route::controller(SubSubcategoryController::class)->name('subsubcategory.')->prefix('subsubcategory')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:subsubcategories.view|subsubcategories.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:subsubcategories.manage');
            Route::get('/get-subcategories/{category_id}', 'getSubcategories')->name('get.subcategories')->middleware('permission:subsubcategories.view|subsubcategories.manage');
            Route::post('/update-ajax', 'updateAjax')->name('update')->middleware('permission:subsubcategories.manage');
            Route::delete('/{id}', 'destroy')->name('destroy')->middleware('permission:subsubcategories.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:subsubcategories.manage');
        });

        // Brand Routes
        Route::controller(BrandController::class)->name('brand.')->prefix('brand')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:brands.view|brands.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:brands.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:brands.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:brands.manage');
            Route::post('/update', 'updateAjax')->name('update')->middleware('permission:brands.manage');
        });

        // Variation Routes
        Route::controller(VariationController::class)->name('attribute.')->prefix('attribute')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:attributes.view|attributes.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:attributes.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:attributes.manage');
            Route::post('/update', 'updateAjax')->name('update')->middleware('permission:attributes.manage');
            Route::post('/value/store', 'value_store')->name('value.store')->middleware('permission:attributes.manage');
            Route::delete('/value/destroy/{id}', 'value_destroy')->name('value.destroy')->middleware('permission:attributes.manage');
            Route::post('/value/update', 'valueUpdateAjax')->name('value.update')->middleware('permission:attributes.manage');
        });

        // User Routes
        Route::controller(UserController::class)->name('user.')->prefix('user')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:users.view|users.manage');
            Route::get('/create', 'create')->name('create')->middleware('permission:users.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:users.manage');
            Route::get('/show/{id}', 'show')->name('show')->middleware('permission:users.view|users.manage');
            Route::get('/edit/{id}', 'edit')->name('edit')->middleware('permission:users.manage');
            Route::post('/update/{id}', 'update')->name('update')->middleware('permission:users.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:users.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:users.manage');
        });


        // Pos Routes
        Route::controller(PosController::class)->name('pos.')->prefix('pos')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:pos.access');
            Route::post('/addToCart', 'addToCart')->name('addToCart')->middleware('permission:pos.access');
            Route::post('/deleteCart', 'deleteCart')->name('deleteCart')->middleware('permission:pos.access');
            Route::get('/products', 'getProducts')->name('products')->middleware('permission:pos.access');
            Route::post('/updateCart', 'updateCart')->name('updateCart')->middleware('permission:pos.access');
            Route::post('/clearCart', 'clearCart')->name('clearCart')->middleware('permission:pos.access');
            Route::post('/scanBarcode', 'scanBarcode')->name('scanBarcode')->middleware('permission:pos.access');
            Route::post('/order/store', 'orderStore')->name('order.store')->middleware('permission:pos.access');
            Route::post('/applyCoupon', 'applyCoupon')->name('applyCoupon')->middleware('permission:pos.access');
        });

        // Transaction Routes
        Route::controller(TransactionController::class)->group(function () {
            Route::get('/transactions', 'index')->name('transactions')->middleware('permission:transactions.view');
        });

        //Customer Routes
        Route::controller(CustomerController::class)->name('customer.')->prefix('customer')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:customers.view|customers.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:customers.manage');
            Route::get('/search', 'search')->name('search')->middleware('permission:customers.view|customers.manage');
            Route::post('/updateInfo', 'updateInfo')->name('updateInfo')->middleware('permission:customers.manage');
        });

        //Order Routes
        Route::controller(OrderController::class)->name('orders.')->prefix('orders')->group(function () {
            Route::get('/list/{type}', 'list')->name('list')->middleware('permission:orders.view');
            Route::get('/getOrders', 'getOrders')->name('getOrders')->middleware('permission:orders.view');
            Route::get('/details/{id}', 'details')->name('details')->middleware('permission:orders.view');
            Route::get('/invoice/{id}', 'invoice')->name('invoice')->middleware('permission:orders.view');
            Route::post('/fraudCheck', 'fraudCheck')->name('fraudCheck')->middleware('permission:orders.fraud-check');
            Route::post('/update/{id}', 'update')->name('update')->middleware('permission:orders.update');
            Route::get('/printReceipt/{id}', 'printReceipt')->name('printReceipt')->middleware('permission:orders.view');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:orders.delete');
            Route::get('/bulkPrint', 'bulkPrint')->name('bulkPrint')->middleware('permission:orders.view');
        });

        //Settings Routes
        Route::controller(SettingController::class)->group(function () {
            Route::get('/free-shipping', 'free_shipping')->name('free-shipping')->middleware('permission:settings.view|settings.manage');
            Route::get('/free-shipping/products/filter', 'filterProducts')->name('free-shipping.product.filter');
            Route::post('/free-shipping/products/store', 'product_store')->name('free-shipping.product.store');
            Route::post('/free-shipping/products/update', 'product_update')->name('free-shipping.product.update');
            Route::DELETE('/free-shipping/products/delete/{id}', 'product_delete')->name('free-shipping.product.delete');
        });

        
        Route::controller(SettingController::class)->name('settings.')->prefix('settings')->group(function () {

            Route::get('/business', 'business')->name('business')->middleware('permission:settings.view|settings.manage');
            Route::post('/business/update', 'business_update')->name('business.update')->middleware('permission:settings.manage');

            Route::get('/app/core', 'core_setting')->name('app.core')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/core/update', 'core_update')->name('app.core.update')->middleware('permission:settings.manage');

            Route::get('/app/invoice', 'invoice_setting')->name('app.invoice')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/invoice/update', 'invoice_update')->name('app.invoice.update')->middleware('permission:settings.manage');

            Route::get('/app/delivery', 'delivery_setting')->name('app.delivery')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/delivery/steadfast', 'steadfast')->name('app.delivery.steadfast')->middleware('permission:settings.manage');
            Route::post('/app/delivery/steadfast/status', 'steadfast_status')->name('app.delivery.steadfast.status')->middleware('permission:settings.manage');
            Route::post('/app/delivery/pathao', 'pathao')->name('app.delivery.pathao')->middleware('permission:settings.manage');
            Route::post('/app/delivery/pathao/status', 'pathao_status')->name('app.delivery.pathao.status')->middleware('permission:settings.manage');
            Route::post('/app/delivery/redx', 'redx')->name('app.delivery.redx')->middleware('permission:settings.manage');
            Route::post('/app/delivery/redx/status', 'redx_status')->name('app.delivery.redx.status')->middleware('permission:settings.manage');
            Route::get('/app/sms', 'sms')->name('app.sms')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/sms/update', 'sms_update')->name('app.sms.update')->middleware('permission:settings.manage');
            Route::post('/app/sms-config/update', 'sms_config_update')->name('app.sms.config.update')->middleware('permission:settings.manage');
            Route::get('/app/payment', 'payment')->name('app.payment')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/payment/update', 'payment_update')->name('app.payment.update')->middleware('permission:settings.manage');
            Route::post('/app/payment/status', 'payment_status')->name('app.payment.status')->middleware('permission:settings.manage');
            Route::get('/app/fraudCheck', 'fraudCheck')->name('app.fraudCheck')->middleware('permission:settings.view|settings.manage');
            Route::post('/app/fraudCheck/update', 'fraudCheck_update')->name('app.fraudCheck.update')->middleware('permission:settings.manage');
            Route::post('/app/fraudCheck/status', 'fraudCheck_status')->name('app.fraudCheck.status')->middleware('permission:settings.manage');
        });

        //Delivery Routes
        Route::controller(DeliveryController::class)->name('deliver.')->prefix('deliver')->group(function () {
            Route::get('/details/{method}/{id}', 'details')->name('details')->middleware('permission:deliveries.manage');
            Route::post('/steadfast/submit', 'steadfast_submit')->name('steadfast.submit')->middleware('permission:deliveries.manage');
            Route::get('/pathao/cities', 'getCities')->name('pathao.cities')->middleware('permission:deliveries.manage');
            Route::get('/pathao/zones/{city_id}', 'getZones')->name('pathao.zones')->middleware('permission:deliveries.manage');
            Route::get('/pathao/areas/{zone_id}', 'getAreas')->name('pathao.areas')->middleware('permission:deliveries.manage');
            Route::post('/pathao/submit/{id}', 'pathao_submit')->name('pathao.submit')->middleware('permission:deliveries.manage');
            Route::get('/redx/areas', 'redx_areas')->name('redx.areas')->middleware('permission:deliveries.manage');
            Route::post('/redx/submit/{id}', 'redx_submit')->name('redx.submit')->middleware('permission:deliveries.manage');
        });

        //Offer Routes
        Route::controller(OfferController::class)->name('offer.')->prefix('offer')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:offers.view|offers.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:offers.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:offers.manage');
            Route::post('/status/{id}', 'status_update')->name('status.update')->middleware('permission:offers.manage');
            Route::post('/update', 'update')->name('update')->middleware('permission:offers.manage');
            Route::get('/product_assign/{id}', 'product_assign')->name('product.assign')->middleware('permission:offers.view|offers.manage');
            Route::post('/product_assign/{id}', 'product_assign_store')->name('product.store')->middleware('permission:offers.manage');
            Route::delete('/product/destroy/{id}', 'product_destroy')->name('product.destroy')->middleware('permission:offers.manage');
        });

        //Navigation Menu Routes
        Route::controller(NavMenuController::class)->name('navMenu.')->prefix('navMenu')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:nav-menu.view|nav-menu.manage');
            Route::post('/category/store', 'category_store')->name('category.store')->middleware('permission:nav-menu.manage');
            Route::post('/category/status/update/{id}', 'category_status_update')->name('category.status.update')->middleware('permission:nav-menu.manage');
            Route::delete('/category/destroy/{id}', 'category_destroy')->name('category.destroy')->middleware('permission:nav-menu.manage');
            Route::post('/category/update', 'category_update')->name('category.update')->middleware('permission:nav-menu.manage');

            Route::get('/navItem', 'navItem')->name('navItem')->middleware('permission:nav-menu.view|nav-menu.manage');
            Route::post('/navItem/store', 'navItem_store')->name('navItem.store')->middleware('permission:nav-menu.manage');
            Route::post('/navItem/status/update/{id}', 'navItem_status_update')->name('navItem.status.update')->middleware('permission:nav-menu.manage');
            Route::delete('/navItem/destroy/{id}', 'navItem_destroy')->name('navItem.destroy')->middleware('permission:nav-menu.manage');
            Route::post('/navItem/update', 'navItemUpdate')->name('navItem.update')->middleware('permission:nav-menu.manage');
            Route::get('/product/assign/{id}', 'product_assign')->name('product.assign')->middleware('permission:nav-menu.view|nav-menu.manage');
            Route::post('/product/assign/{id}', 'product_store')->name('product.store')->middleware('permission:nav-menu.manage');
            Route::delete('/product/destroy/{id}', 'product_destroy')->name('product.destroy')->middleware('permission:nav-menu.manage');
            Route::get('/products/filter/{id}', 'filterProducts')->name('product.filter')->middleware('permission:nav-menu.view|nav-menu.manage');
        });

        //SelectedCategory Routes
        Route::controller(SelectedCategoryController::class)->name('selectedCategory.')->prefix('selectedCategory')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:selected-categories.view|selected-categories.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:selected-categories.manage');
            Route::post('/status/update/{id}', 'updateStatus')->name('status.update')->middleware('permission:selected-categories.manage');
            Route::delete('destroy/{id}', 'destroy')->name('destroy')->middleware('permission:selected-categories.manage');
            Route::post('/update-ajax',  'updateAjax')->name('updateAjax')->middleware('permission:selected-categories.manage');
        });

        //Coupon Routes
        Route::controller(CouponController::class)->name('coupon.')->prefix('coupon')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:coupons.view|coupons.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:coupons.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:coupons.manage');
            Route::post('/status/{id}', 'status_update')->name('status.update')->middleware('permission:coupons.manage');
            Route::post('/update', 'update')->name('update')->middleware('permission:coupons.manage');
        });

        //TodaysDeal Routes
        Route::controller(TodaysDealController::class)->name('todaysDeal.')->prefix('todaysDeal')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:todays-deals.view|todays-deals.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:todays-deals.manage');
            Route::get('/searchProduct', 'searchProduct')->name('searchProduct')->middleware('permission:todays-deals.view|todays-deals.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:todays-deals.manage');
            Route::post('/status/{id}', 'status_update')->name('status.update')->middleware('permission:todays-deals.manage');
            Route::post('/update', 'update')->name('update')->middleware('permission:todays-deals.manage');
        });

        //FeaturedProduct Routes
        Route::controller(FeaturedProductController::class)->name('featuredProduct.')->prefix('featuredProduct')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:featured-products.view|featured-products.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:featured-products.manage');
            Route::get('/searchProduct', 'searchProduct')->name('searchProduct')->middleware('permission:featured-products.view|featured-products.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:featured-products.manage');
            Route::post('/status/{id}', 'status_update')->name('status.update')->middleware('permission:featured-products.manage');
            Route::post('/update', 'update')->name('update')->middleware('permission:featured-products.manage');
        });

        //Sms Routes
        Route::controller(SmsCampaignController::class)->name('sms.')->prefix('sms')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:sms.view|sms.manage');
            Route::get('/customer-count', 'getCustomerCount')->name('customerCount')->middleware('permission:sms.view|sms.manage');
            Route::post('/send', 'send')->name('send')->middleware('permission:sms.manage');
        });

        //Banner Routes
        Route::controller(BannerController::class)->name('banner.')->prefix('banner')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:banners.view|banners.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:banners.manage');
            Route::post('/update', 'update')->name('update')->middleware('permission:banners.manage');
            Route::post('/status/update/{id}', 'status_update')->name('status.update')->middleware('permission:banners.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:banners.manage');
        });


        //Coupon Routes
        Route::controller(CampaignController::class)->name('campaign.')->prefix('campaign')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:campaigns.view|campaigns.manage');
            Route::get('/create', 'create')->name('create')->middleware('permission:campaigns.manage');
            Route::get('/check-campaign-url', 'checkUrl')->name('checkUrl')->middleware('permission:campaigns.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:campaigns.manage');
            Route::get('/edit/{id}', 'edit')->name('edit')->middleware('permission:campaigns.manage');
            Route::post('/update/{id}', 'update')->name('update')->middleware('permission:campaigns.manage');
            Route::get('/product/assign/{id}', 'product_assign')->name('product.assign')->middleware('permission:campaigns.view|campaigns.manage');
            Route::post('/product/assigned/{id}', 'product_assigned')->name('product.assigned')->middleware('permission:campaigns.manage');
            Route::get('/product', 'product')->name('product')->middleware('permission:campaigns.view|campaigns.manage');
            Route::get('/product/create', 'product_create')->name('product.create')->middleware('permission:campaigns.manage');
            Route::post('/campaign/product/store', 'product_store')->name('product.store')->middleware('permission:campaigns.manage');
            Route::delete('/campaign/product/destroy/{id}', 'product_destroy')->name('product.destroy')->middleware('permission:campaigns.manage');
        });


        //BLog Routes
        Route::controller(BlogController::class)->name('blog.')->prefix('blog')->group(function () {
            // Category Routes
            Route::get('/category', 'category')->name('category')->middleware('permission:blogs.view|blogs.manage');
            Route::post('/category/store', 'category_store')->name('category.store')->middleware('permission:blogs.manage');
            Route::delete('/category/destroy/{id}', 'category_destroy')->name('category.destroy')->middleware('permission:blogs.manage');
            Route::post('/category/status/{id}', 'category_updateStatus')->name('category.status.update')->middleware('permission:blogs.manage');
            Route::post('/category/update', 'category_updateAjax')->name('category.update')->middleware('permission:blogs.manage');

            // Blog Routes
            Route::get('/', 'index')->name('index')->middleware('permission:blogs.view|blogs.manage');
            Route::get('/create', 'create')->name('create')->middleware('permission:blogs.manage');
            Route::post('/store', 'store')->name('store')->middleware('permission:blogs.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:blogs.manage');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:blogs.manage');
            Route::get('/edit/{id}', 'edit')->name('edit')->middleware('permission:blogs.manage');
            Route::post('/update/{id}', 'update')->name('update')->middleware('permission:blogs.manage');
        });


        // Charity Routes
        Route::controller(CharityController::class)->prefix('charity')->name('charity.')->group(function () {
            Route::get('/category', 'categoryIndex')->name('category.index')->middleware('permission:charity.view|charity.manage');
            Route::post('/category/store', 'storeCategory')->name('category.store')->middleware('permission:charity.manage');
            Route::post('/category/update', 'updateCategory')->name('category.update')->middleware('permission:charity.manage');
            Route::delete('/category/destroy/{id}', 'destroyCategory')->name('category.destroy')->middleware('permission:charity.manage');
            Route::post('/category/status/{id}', 'toggleStatusCategory')->name('category.status.update')->middleware('permission:charity.manage');

            Route::get('/subcategory', 'subcategoryIndex')->name('subcategory.index')->middleware('permission:charity.view|charity.manage');
            Route::post('/subcategory/store', 'storeSubcategory')->name('subcategory.store')->middleware('permission:charity.manage');
            Route::post('/subcategory/update', 'updateSubcategory')->name('subcategory.update')->middleware('permission:charity.manage');
            Route::delete('/subcategory/destroy/{id}', 'destroySubcategory')->name('subcategory.destroy')->middleware('permission:charity.manage');
            Route::post('/subcategory/status/{id}', 'toggleStatusSubcategory')->name('subcategory.status.update')->middleware('permission:charity.manage');

            Route::get('/content', 'content')->name('content')->middleware('permission:charity.view|charity.manage');
            Route::get('/content/create', 'content_create')->name('content.create')->middleware('permission:charity.manage');
            Route::post('/content/store', 'contentStore')->name('content.store')->middleware('permission:charity.manage');
            Route::get('/content/edit/{id}', 'content_edit')->name('content.edit')->middleware('permission:charity.manage');
            Route::post('/content/update/{id}', 'updateContent')->name('content.update')->middleware('permission:charity.manage');
            Route::delete('/content/destroy/{id}', 'destroyContent')->name('content.destroy')->middleware('permission:charity.manage');
            Route::get('/get-subcategories', 'getSubcategories')->name('get.subcategories')->middleware('permission:charity.view|charity.manage');

            Route::get('/donations', 'donations')->name('donations')->middleware('permission:charity.view|charity.manage');
            Route::get('/donation/details/{id}', 'donation_details')->name('donation.details')->middleware('permission:charity.view|charity.manage');
            Route::get('/donors', 'donors')->name('donors')->middleware('permission:charity.view|charity.manage');
            Route::get('/donor/details/{phone}', 'donor_details')->name('donor.details')->middleware('permission:charity.view|charity.manage');
        });

        //Pages route
        Route::controller(PagesController::class)->name('pages.')->prefix('pages')->group(function () {
            Route::get('/footer', 'footer')->name('footer.index')->middleware('permission:pages.view|pages.manage');
            Route::get('/footer/edit/{id}', 'footer_pages_edit')->name('footer.edit')->middleware('permission:pages.manage');
            Route::post('/footer/update/{id}', 'footer_pages_update')->name('footer.update')->middleware('permission:pages.manage');
        });

        //Review route
        Route::controller(ReviewController::class)->name('review.')->prefix('review')->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:reviews.view|reviews.manage');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy')->middleware('permission:reviews.manage');
            Route::post('/approve/{id}', 'approve')->name('approve')->middleware('permission:reviews.manage');
            Route::get('/new', 'new_review')->name('new')->middleware('permission:reviews.manage');
            Route::post('/new', 'storeNewReview')->name('store')->middleware('permission:reviews.manage');
        });



        // Extra Routes of resource controllers can be defined here
        // Product Routes
        Route::controller(ProductController::class)->name('product.')->prefix('product')->group(function () {
            Route::get('/get-subcategories/{id}', 'getSubcategories')->name('get-subcategories')->middleware('permission:products.view|products.create|products.update');
            Route::get('/get-subsubcategories/{id}', 'getSubSubcategories')->name('get-subsubcategories')->middleware('permission:products.view|products.create|products.update');
            Route::get('/get-attributeValue/{id}', 'getAttributeValue')->middleware('permission:products.view|products.create|products.update');
            Route::get('/deleteGalleryImage/{id}', 'deleteGalleryImage')->name('deleteGalleryImage')->middleware('permission:products.update');
            Route::get('/barCode/{id}', 'barCode')->name('barCode')->middleware('permission:products.view');
            Route::post('/generate-barcode', 'generateBarcode')->name('generate.barcode')->middleware('permission:products.view');
            Route::post('/print-barcode', 'printBarcode')->name('printBarcode')->middleware('permission:products.view');
            Route::get('/getList/ajax', 'getList')->name('getList.ajax')->middleware('permission:products.view');
            Route::get('/trash', 'trash')->name('trash')->middleware('permission:products.view|products.delete');
            Route::delete('/destroy/permanently/{id}', 'destroy_permanently')->name('destroy.permanently')->middleware('permission:products.delete');
            Route::delete('/restore/{id}', 'restore')->name('restore')->middleware('permission:products.delete');
            Route::post('/status/{id}', 'updateStatus')->name('status.update')->middleware('permission:products.update');
            Route::post('/featured/{id}', 'updateFeatured')->name('featured.update')->middleware('permission:products.update');
        });

        // Profile Routes
        Route::controller(ProfileController::class)->name('profile.')->prefix('profile')->group(function () {
            Route::post('/profile_password/{profile}', 'profile_password')->name('password');
        });


        // Resource Controller
        Route::resource('profile', ProfileController::class)->only(['index', 'update', 'destroy']);
        Route::get('/product', [ProductController::class, 'index'])->name('product.index')->middleware('permission:products.view|products.update|products.delete');
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create')->middleware('permission:products.create');
        Route::post('/product', [ProductController::class, 'store'])->name('product.store')->middleware('permission:products.create');
        Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show')->middleware('permission:products.view|products.update|products.delete');
        Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit')->middleware('permission:products.update');
        Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update')->middleware('permission:products.update');
        Route::patch('/product/{product}', [ProductController::class, 'update'])->middleware('permission:products.update');
        Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy')->middleware('permission:products.delete');
    });

    Route::post('/bkash/pay', [BkashPaymentController::class, 'pay'])->name('bkash.pay');
    Route::get('/bkash/callback/{order?}/{token?}', [BkashPaymentController::class, 'callback'])
        ->whereNumber('order')->where('token', '[a-f0-9]{64}')->name('bkash.callback');

    require __DIR__ . '/frontend.php';
    require __DIR__ . '/payment.php';