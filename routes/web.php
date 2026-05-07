<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\SubcategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\AttributeController;
use App\Http\Controllers\Backend\AttributeValueController;
use App\Http\Controllers\Backend\ProductVariationController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\ShippingChargesController;
use App\Http\Controllers\Backend\AdminOrderController;
use App\Http\Controllers\Backend\AdminNotificationController;
use App\Http\Controllers\Backend\MessageController;
use App\Http\Controllers\Backend\AdminMessageController;
use App\Http\Controllers\Backend\GerneralPagesController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\ReviewController;
use App\Http\Controllers\Backend\AdminNewsletterController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\UiCouponController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\StripeController;
use App\Http\Controllers\Frontend\ChatController;
use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Auth\GoogleController;





/// genral sociallite
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);



Route::get('/dashboard' , [DashboardController::class , 'Dashboard'])->name('dashboard')->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// <----------------------ADMIN------------------------------------------------------------------ 
Route::get('/admin/login' , [AdminController::class , 'AdminLogin'])->name('admin.login');
Route::post('admin/login/submit' , [AdminController::class , 'AdminLoginSubmit'])->name('admin.login.submit');

Route::middleware('admin')->group(function(){
    Route::get('/admin/dashboard' , [AdminController::class , 'Admindashboard'])->name('admin.dashboard');
    Route::post('/admin/logout' , [AdminController::class , 'AdminLogout'])->name('admin.logout');    
});



// <---profile 
Route::middleware('admin')->group(function(){
    Route::get('/admin/profile' , [AdminController::class , 'AdminProfile'])->name('admin.profile');
    Route::post('/profile/store' , [AdminController::class , 'ProfileStore'])->name('profile.store');
    Route::post('admin/password/update' , [AdminController::class , 'PasswordUpdate'])->name('admin.password.update');
});

// <------ category 
Route::middleware('admin')->group(function(){
    Route::get('/category' , [CategoryController::class , 'Category'])->name('category');
    Route::post('/category/store' , [CategoryController::class , 'CategoryAddStore'])->name('category.add.store');
    Route::get('/category/edit/{id}' , [CategoryController::class , 'CategoryEdit']);
    Route::post('/category/edit/store' , [CategoryController::class , 'CategoryEditStore'])->name('category.edit.store');
    Route::get('/category/delete/{id}' , [CategoryController::class , 'DeleteCategory'])->name('delete.category');
});

// <------ subcategory 
Route::middleware('admin')->group(function(){
    Route::get('/subcategory' , [SubcategoryController::class , 'SubCategory'])->name('subcategory');
    Route::post('/subcategory/store' , [SubcategoryController::class , 'SubCategoryAddStore'])->name('subcategory.add.store');
    Route::get('/subcategory/edit/{id}' , [SubcategoryController::class , 'SubCategoryEdit']);
    Route::post('/subcategory/edit/store' , [SubcategoryController::class , 'SubCategoryEditStore'])->name('subcategory.edit.store');
    Route::get('/subcategory/delete/{id}' , [SubcategoryController::class , 'SubDeleteCategory'])->name('delete.subcategory');
});

// <------ Products
Route::middleware('admin')->group(function(){
    Route::get('/products' , [ProductController::class , 'ProductShow'])->name('product.show');
    Route::get('/add/product' , [ProductController::class , 'ProductAdd'])->name('product.add');
    Route::post('/add/product/store' , [ProductController::class , 'ProductAddStore'])->name('add.product.store');
    Route::get('/product/edit/{id}' , [ProductController::class , 'ProductEdit'])->name('product.edit');
    Route::post('/product/edit/store/{id}' , [ProductController::class , 'ProductEditStore'])->name('product.edit.store');
    Route::get('/product/details/{id}' , [ProductController::class , 'ProductDetails'])->name('product.details');
    Route::get('/product/delete/{id}' , [ProductController::class , 'ProductDelete'])->name('delete.product');



    // active and inactive 
    Route::get('/switch/{id}' , [ProductController::class , 'Switch'])->name('switch');

});



// <---------attributes 
Route::prefix('admin')->middleware('admin')->group(function () {

    Route::get('/attributes', [AttributeController::class, 'AttributesShow'])->name('attributes.show');
    Route::post('/attributes/store', [AttributeController::class, 'AttributesStore'])->name('attributes.store');
    Route::get('/attributes/edit/{id}', [AttributeController::class, 'AttributesEdit']);
    Route::post('/attributes/update', [AttributeController::class, 'AttributeEditStore'])->name('attribute.edit.store');
    Route::get('/attributes/delete/{id}', [AttributeController::class, 'AttributeDelete'])->name('attributes.delete');

});

// <------------ attributes value 
Route::prefix('admin')->middleware('admin')->group(function () {

    Route::get('/attribute-values', [AttributeValueController::class, 'index'])->name('attribute.values.index');
    Route::post('/attribute-values/store', [AttributeValueController::class, 'store'])->name('attribute.values.store');
    Route::get('/attribute-values/edit/{id}', [AttributeValueController::class, 'edit']);
    Route::post('/attribute-values/update', [AttributeValueController::class, 'update'])->name('attribute.values.update');
    Route::get('/attribute-values/delete/{id}', [AttributeValueController::class, 'destroy'])->name('attribute.values.delete');

});

// -------------------- variations 
Route::prefix('admin')->middleware('admin')->group(function () {

    Route::get('/product-variations', [ProductVariationController::class, 'index'])->name('product.variations.index');
    Route::get('/product-variations/add', [ProductVariationController::class, 'add'])->name('product.variaition.add');
    Route::post('/product-variations/store', [ProductVariationController::class, 'store'])->name('product.variations.store'); 
    Route::get('/product-variations/edit/{id}', [ProductVariationController::class, 'edit']);
    Route::post('/product-variations/update', [ProductVariationController::class, 'update'])->name('product.variations.update');
    Route::get('/product-variations/delete/{id}', [ProductVariationController::class, 'destroy'])->name('product.variations.delete');

});

// <-------------------coupons 
Route::middleware('admin')->group(function(){
    Route::get('/coupon/show', [CouponController::class , 'CouponShow'])->name('coupon.show');
    Route::get('/coupon/add', [CouponController::class , 'CouponAdd'])->name('coupon.add');
    Route::post('/coupon/add', [CouponController::class , 'CouponStore'])->name('coupon.store');
    Route::get('/coupon/edit/{id}', [CouponController::class , 'CouponEdit'])->name('coupon.edit');
    Route::post('/coupon/update', [CouponController::class , 'CouponEditStore'])->name('coupon.edit.store');
    Route::get('/coupon/delete/{id}', [CouponController::class , 'CouponDelete'])->name('coupon.delete');
});

// <-----------------------shipping chages-------------------
Route::middleware('admin')->group(function(){

   Route::get('/shipping/charges', [ShippingChargesController::class, 'ShippingChargesShow'])->name('shippingCharges.show');
   Route::post('/shipping/charges/update', [ShippingChargesController::class, 'ShippingChargesUpdate'])->name('shipping.charges.update');

}); 
// <-----------------------review -------------------
Route::middleware('admin')->group(function(){

   Route::get('/review/show', [ReviewController::class, 'ReviewShow'])->name('review.show');
   Route::get('/switch/review/{id}' , [ReviewController::class , 'Switch'])->name('switch.review');

}); 



// <---------------------------------- order sections ------------------
Route::middleware('admin')->group(function(){

    Route::get('/admin/orders', [AdminOrderController::class, 'AdminOrder'])->name('admin.orders.index');

   // filter for  paid and unpaid  
   Route::get('/admin/payment-status/{status}', [AdminOrderController::class, 'AdminPaymentStatus'])->name('admin.payment');
   Route::get('/admin/order-status/{status}', [AdminOrderController::class, 'AdminOrderStatus'])->name('admin.orders');


   // details  order 
   Route::get('/admin/order-details/{id}', [AdminOrderController::class, 'AdminOrderDetails'])->name('admin.order.details');

   // payment status change 
   Route::post('/admin/payment-status/{id}', [AdminOrderController::class, 'PaymentStatusChange'])->name('payment.status.change');

   // order status change
   Route::post('/admin/order-status/{id}', [AdminOrderController::class, 'OrderStatusChange'])->name('order.status.change');

   // invoice download 
  Route::get('/admin/invoice-download/{id}', [AdminOrderController::class, 'InvoiceDownload'])->name('invoice.download');


  // notifications
   Route::get('/admin/notifications', [AdminNotificationController::class, 'AdminNotifications'])->name('admin.notifications');   

  // cancel request
  Route::get('/admin/order/cancel/request', [AdminOrderController::class, 'AdminOrderCancel'])->name('admin.orders.cancel.request');  
}); 


// <--------------------------------------Genral pages------- 
// <----home 
Route::middleware('admin')->group(function(){

   Route::get('/pages/{dynamic}', [GerneralPagesController::class, 'GeneralPages'])->name('general.pages');
   Route::post('/pages/store/{dynamic}', [GerneralPagesController::class, 'GeneralPagesStore'])->name('genenal.page.store');
   Route::post('/banner/store', [GerneralPagesController::class, 'BannerAddStore'])->name('banner.add.store');
   Route::get('/banner/edit/{id}', [GerneralPagesController::class, 'BannerEdit'])->name('banneredit.edit');   
   Route::post('/banner/update', [GerneralPagesController::class, 'BannerEditStore'])->name('banner.edit.store');
   Route::get('/banner/delete/{id}', [GerneralPagesController::class, 'DeleteBanner'])->name('delete.banner');

   Route::post('/footer/info/store', [GerneralPagesController::class, 'FooterInfoStore'])->name('footer.info.store');
   Route::get('/footer/info/delete/{id}', [GerneralPagesController::class, 'FooterInfoDelete'])->name('delete.footerInfo');



   // testimonial 
      Route::get('/admin/testimonial' , [GerneralPagesController::class , 'TestimonialPage'])->name('testimonial.page');      
      Route::post('/admin/testimonial/store' , [GerneralPagesController::class , 'TestimonialAddStore'])->name('testimonial.add.store');
      Route::get('/testimonial/edit/{id}', [GerneralPagesController::class, 'TestimonialEdit'])->name('testimonial.edit');
      Route::post('/testimonial/update', [GerneralPagesController::class, 'TestimonialUpdate'])->name('testimonial.edit.store');
      Route::get('/testimonial/delete/{id}', [GerneralPagesController::class, 'TestimonialDelete'])->name('delete.testimonial');

   // abouts us 
   Route::get('/admin/aboutus' , [GerneralPagesController::class , 'AdminAboutUs'])->name('admin.about.us');
   Route::post('/admin/aboutus/store' , [GerneralPagesController::class , 'AdminAboutUsStore'])->name('about.admin.submit');
   
   
   //contact us
   Route::get('/admin/contact/us' , [GerneralPagesController::class , 'AdminContactUs'])->name('admin.contact.us');   
   Route::post('/admin/contact/us/store' , [GerneralPagesController::class , 'AdminContactStore'])->name('contact.admin.submit');

   // faq
   Route::get('/admin/Faq' , [GerneralPagesController::class , 'AdminFAQ'])->name('admin.faq');
   Route::post('/admin/Faq/store' , [GerneralPagesController::class , 'AdminFaqStore'])->name('faq.add.store');
   Route::get('/admin/Faq/delete/{id}' , [GerneralPagesController::class , 'FaqDelete'])->name('faq.delete');
   Route::post('/admin/Faq/section' , [GerneralPagesController::class , 'FaqAddSection'])->name('faq.add.section');
   Route::get('/admin/section/delete/{id}' , [GerneralPagesController::class , 'SectionDelete'])->name('section.delete');

   // top banner
   Route::get('/admin/top/banner' , [GerneralPagesController::class , 'TopBanner'])->name('top.banner');
   Route::post('/top/banner/store' , [GerneralPagesController::class , 'TopBannerStore'])->name('topBanner.store');
   Route::get('/top/banner/delete/{id}' , [GerneralPagesController::class , 'TopBannerDelete'])->name('delete.topbanner');

   // popup
   Route::get('/admin/popup' , [GerneralPagesController::class , 'PopupAmdin'])->name('popup');
   Route::post('/admin/popup/submit' , [GerneralPagesController::class , 'PopupAmdinSubmit'])->name('popup.admin.submit');

}); 


// <---------------- Blog - category  
Route::middleware('admin')->group(function(){
   Route::get('/blog/category/view' , [BlogController::class , 'CategoryView'])->name('category.view');
   Route::post('/blog/categiry/add/store' , [BlogController::class , 'CategoryAddStore'])->name('blog.category.add.store');
   Route::get('/blog/category/edit/{id}' , [BlogController::class , 'CategoryEdit']);
   Route::post('/blog/category/edit/store' , [BlogController::class , 'CategoryEditSotre'])->name('blog.category.edit.store');
   Route::get('/blog/category/delete/{id}' , [BlogController::class , 'CategoryDelete'])->name('blog.delete.category');
 });


//  ,-------------------- Blog - post 
Route::middleware('admin')->group(function(){
   Route::get('/post/view' , [BlogController::class , 'PostView'])->name('post.view');
   Route::get('/post/add' , [BlogController::class , 'PostAdd'])->name('post.add');
   Route::post('/post/add/store' , [BlogController::class , 'PostAddStore'])->name('post.add.store');
   Route::get('/post/edit/{id}' , [BlogController::class , 'PostEdit'])->name('edit.post');
   Route::post('/post/edit/store/{id}' , [BlogController::class , 'PostEditStore'])->name('post.edit.store');
   Route::get('/post/delete{id}' , [BlogController::class , 'PostDelete'])->name('delete.post');
 });








// <---------------------- chart system with admin--------------------------------------- 
Route::middleware('admin')->group(function(){
        Route::get('/admin/chats', [AdminMessageController::class, 'AdminChats'])->name('admin.chats');
}); 
// <---------------------- Contact us --------------------------------------- 
Route::middleware('admin')->group(function(){
        Route::get('/admin/contact', [AdminMessageController::class, 'ContactMessage'])->name('contact.message');
        Route::get('/admin/contact/details/{id}', [AdminMessageController::class, 'ContactDetails'])->name('messsage.details');
        Route::get('/admin/contact/delete/{id}', [AdminMessageController::class, 'ContactDelete'])->name('message.delete');
}); 


// <--------------------------- newsletter------------------------------------ 
Route::middleware('admin')->group(function(){
        Route::get('/admin/newsletter/show', [AdminNewsletterController::class, 'NewsletterShow'])->name('newsletter.show');        
        Route::get('/admin/newsletter/delete/{id}', [AdminNewsletterController::class, 'NewsletterDelete'])->name('newsletter.delete');        
}); 



        // send message by admin
        Route::post('/admin/messages/send', [AdminMessageController::class, 'AdminSendMessage'])->name('admin.messages.send');      
       // Fetch messages (AJAX polling)
        Route::get('/admin/messages/fetch', [AdminMessageController::class, 'fetchMessages'])->name('admin.messages.fetch');
        // Mark messages as read
        Route::post('/admin/messages/read', [AdminMessageController::class, 'markMessagesAsRead'])->name('admin.messages.read');
        // list of users
        Route::get('/admin/chat/users', [AdminMessageController::class, 'chatUsers'])->name('admin.chat.users');



Route::get('/test-chat', function () {
    return view('test-chat');
});


Route::post('/admin/notification/order/read', [NotificationController::class, 'markAsRead'])
    ->name('admin.notifications.read');


// +++++++++++++++++++++++++++++++++++++++ F R O N T E N D ++++++++++++++++++++++++++++++++++++++++++++++++++++ 

// <----- home page 
Route::get('/', [FrontendController::class, 'HomePage'])->name('index');


// <--------- details page  
Route::get('/product/{id}/{slug}', [FrontendController::class, 'DetailsPage'])->name('product.details.index');

// <----------  FETCH  PRICE , STOCK FOR VARIAITION 
Route::post('/get-variation', [FrontendController::class, 'getVariation'])->name('product.get.variation');


// <------------ wishlist 
Route::post('/add/wishlist', [WishlistController::class, 'AddWishlist'])->name('add.wishlist');
Route::get('/view/wishlist' , [WishlistController::class , 'WishlistView'])->name('wishlist.view');
Route::get('/view/wishlist/fetch' , [WishlistController::class , 'WishlistViewFetch'])->name('wishlist.view.fetch');
Route::get('/wishlist/remove/{product}', [WishlistController::class, 'WishlistRemove'])->name('wishlist.remove');


// <--------------- cart 
Route::get('/get/cart' , [CartController::class , 'GetCartView']);
Route::post('/add/cart', [CartController::class, 'AddCart'])->name('add.cart');
Route::get('/view/cart' , [CartController::class , 'CartView'])->name('cart.view');
Route::delete('/cart/remove/{id}', [CartController::class, 'CartRemove'])->name('cart.remove');
Route::post('/cart/update/qty', [CartController::class, 'CartUpdateQty'])->name('cart.update.qty');
Route::post('/product/variation/model' , [CartController::class , 'VariationModel'])->name('variation.product.model');


// <------------------- coupon from ui ...  
Route::post('/coupon/availabilty', [UiCouponController::class, 'CouponAvailabilty'])->name('coupon.availabilty');
Route::get('/total/calculation', [UiCouponController::class, 'TotalCalculation'])->name('total.calculation');
Route::get('/remove/coupon', [UiCouponController::class, 'RemoveCoupon'])->name('remove.coupon');

// <--------------------------checkout----- 
Route::middleware('auth')->get('/checkout', [CheckoutController::class, 'Checkout'])->name('checkout');
Route::middleware('auth')->post('/checkout/payment', [CheckoutController::class, 'CheckoutPayment'])->name('checkout.payment');



// <--------------------------------- Stripe payemet----- 
Route::get('/payment/stripe/success' , [StripeController::class , 'success'])->name('stripe.success');
Route::get('/payment/stripe/cancel' , [StripeController::class , 'cancel'])->name('stripe.cancel');
Route::get('/payment/stripe/{order}' , [StripeController::class , 'pay'])->name('stripe.pay');

// <------------------------------------- Stripe webhook ------------ 
// important this should be done later 
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);


// <-------------------------------order success  page 
Route::middleware('auth')->get('/order-success/{id}', [CheckoutController::class, 'OrderSuccess'])->name('order.success');


// <-------------------------------- chart from user side----------------------------- 
Route::middleware(['auth'])->group(function () {
    Route::get('/chat/admin', [ChatController::class, 'userChat'])
        ->name('user.chat');
});


// <------------------------------------about us page-----------------------------------
Route::get('/about-us' , [FrontendController::class , 'AboutUs'])->name('about.us');


// <-------------------------------------- contact us page---------------------------------- 
Route::get('/contact-us' , [FrontendController::class , 'ContactUs'])->name('contact.us');
Route::post('/contactus/store' , [FrontendController::class , 'ContactMessageStore'])->name('contact.message.store');





// <-------------------------------------search bar---------------------------------------------
route::get('/searchbar' , [FrontendController::class , 'Searchbar'])->name('searchbar');
// <----search page 
route::get('/search' , [FrontendController::class , 'SearchView'])->name('search');
// <------loadmore 
Route::get('/search/load-more', [FrontendController::class, 'loadMore'])->name('search.loadMore');
// <-------- filtering with ajax-
Route::get('/search/ajax', [FrontendController::class, 'ajaxSearch'])->name('search.ajax');


// <-------------------------------------- shop page------------------------------------------------
route::get('/shop' , [FrontendController::class , 'Shop'])->name('shop');
route::get('/shop/{name}' , [FrontendController::class , 'ShopView'])->name('shop.view');


// <------------------------------------------category page like shop---------------------------------
route::get('/category/{name}/{id}' , [FrontendController::class , 'ShopCategory'])->name('shop.category'); 
// <------------------------------------------subcategory page like shop---------------------------------
route::get('/subcategory/{name}/{id}' , [FrontendController::class , 'ShopSubcategory'])->name('shop.subcategory'); 


// <-------------------------------------DASHBOARD/order details page-------------------------------------------- 
Route::middleware('auth')->group(function(){

Route::get('/order/details/{id}' , [DashboardController::class , 'UserOrderDetails'])->name('user.order.details');
// Invoice for users 
Route::get('/invoice-download/{id}', [DashboardController::class, 'InvoiceDownload'])->name('user.invoice.download');
// change or add address
Route::post('/user/change/address', [DashboardController::class, 'ChangeAddress']);
// account setting
Route::post('/user/profile/store' , [DashboardController::class , 'ProfileStoreUser'])->name('user.profile.store');
// password change
Route::post('/user/password/update' , [DashboardController::class , 'PasswordUpdateUser'])->name('user.password.update');
// < return order--
Route::post('/return-order' , [DashboardController::class , 'ReturnOrder'])->name('return.order.ajax');


});

// <-------------------------------------- Blog Page--------------------------------------------------------------- 
Route::get('/blog' , [FrontendController::class , 'Blog'])->name('blog');
Route::get('/blogs/search', [FrontendController::class, 'search'])->name('blog.search');
Route::get('/blog/details/{slug}/{id}' , [FrontendController::class , 'BlogDetails']);
Route::post('/comment/save' , [FrontendController::class , 'CommentSave']);
Route::get('/comment/ajax' , [FrontendController::class , 'CommentLoadMore'])->name('coments.ajax');
Route::get('/blog/author/{name}/{id}' , [FrontendController::class , 'BlogAuthor'])->name('blog.author');
Route::get('/blog/{slug}/{id}' , [FrontendController::class , 'CategoryBlog'])->name('category.blog');
Route::get('/blog/{slug}' , [FrontendController::class , 'CustomBlog'])->name('custom.blog');




// <-----------------------------------review-------------------------------------------------------------------- 
Route::post('/review/save' , [FrontendController::class , 'ReviewSave']);
Route::get('/show/reviews/{id}' , [FrontendController::class , 'ReviewShow']);
Route::get('/like/dislike/{variable}/{id}' , [FrontendController::class , 'LikeOrDislike']);
Route::get('/review/ajax' , [FrontendController::class , 'ReviewAjaxLoad'])->name('review.ajax');


// <------------------------------------faq-------------------------------------------------------
Route::get('/faq' , [FrontendController::class , 'FAQ'])->name('faq');


// <----------------------------------------testimonial page------------------------------------------------------- 
Route::get('/testimonials' , [FrontendController::class , 'Testimonials'])->name('testimonials');


// <------------------------------------- product like shop page -------------------------------------------------------
Route::get('/product/shop' , [FrontendController::class , 'ProductView'])->name('product.view');


// <------------------------------------- category page for all categories -------------------------------------------------------
Route::get('/categories' , [FrontendController::class , 'CategoriesView'])->name('categories.view');


// <---------------------------------------- newsletter------------------------------------------------------------------- 
Route::post('/newsletter/store' , [NewsletterController::class , 'NewsletterStore'])->name('newsletter.store');