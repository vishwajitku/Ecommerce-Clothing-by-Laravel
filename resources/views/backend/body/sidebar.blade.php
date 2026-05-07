            <div class="app-sidebar-menu">
                <div class="h-100" data-simplebar>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">

                        <div class="logo-box">
                            <a href="index.html" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('backend/assets/images/logo-light.png') }}" alt="" height="24">
                                </span>
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="" height="24">
                                </span>
                            </a>
                        </div>

                        <ul id="side-menu">

                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="{{ route('admin.dashboard') }}">
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>
                                </a>
                            </li>
                
                            <!-- <li>
                                <a href="landing.html" target="_blank">
                                    <i data-feather="globe"></i>
                                    <span> Landing </span>
                                </a>
                            </li> -->

                            <li class="menu-title">Pages</li>

                            <li>
                                <a href="#sidebarAuth" data-bs-toggle="collapse">
                                     <span class="mdi mdi-vector-square"></span>


                                    <span> Category </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarAuth">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('category') }}" class="tp-link">Category</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('subcategory') }}" class="tp-link">SubCategory</a>
                                        </li>
                                     
                                    </ul>
                                </div>
                            </li>

                           <li>
                                <a href="#product" data-bs-toggle="collapse">
                                   <span class="mdi mdi-tshirt-crew-outline"></span>
                                    <span> Product </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="product">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('product.show') }}" class="tp-link">Product Manage</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('product.add') }}" class="tp-link">Add Product</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('attributes.show') }}" class="tp-link">Attributes</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('attribute.values.index') }}" class="tp-link">Attributes Value</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('product.variations.index') }}" class="tp-link">Product Variations</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                              </li>
                         
                           <li>
                                <a href="#coupon" data-bs-toggle="collapse">
                                   <span class="mdi mdi-ticket-percent"></span>
                                    <span> Coupon </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="coupon">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('coupon.show') }}" class="tp-link">Coupon Manage</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>
                         
                           <li>
                                <a href="#order" data-bs-toggle="collapse">
                                   <span class="mdi mdi-cart-heart"></span>

                                    @php 
                                        $orderBookedCount = auth()->user()
                                            ->unreadNotifications()
                                            ->where(function ($query) {
                                                $query->where('data->type', 'order')
                                                    ->orWhere('data->type', 'order_cancelled');
                                            })
                                            ->count();

                                    @endphp
                                    <span> Order </span>
                                    <span class="menu-arrow"></span>


                                    @if($orderBookedCount > 0)
                                    <span class="badge bg-danger noti-icon-badge-vishwa">                                        
                                        {{ $orderBookedCount }}
                                    </span>
                                    @endif

                                    
                                </a>
                                <div class="collapse" id="order">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('admin.orders.index') }}" class="tp-link">Order manage</a>
                                        </li>
                                       
                                        <li>
                                            <a href="{{ route('admin.orders.cancel.request') }}" class="tp-link">Cancel Request</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>

                               <li>
        <a href="#category" data-bs-toggle="collapse">
            <span class="mdi mdi-post"></span>

            <span>Blog </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="category">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('category.view') }}" class="tp-link">Category manage</a>
                </li>
                <li>
                    <a href="{{ route('post.view') }}" class="tp-link">Post manage</a>
                </li>
            </ul>
        </div>
    </li>    

                         
                           <li>
                                <a href="#shipping_charges" data-bs-toggle="collapse">
                                   <span class="mdi mdi-account-credit-card-outline"></span>

                                    <span> Shipping Charges </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="shipping_charges">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('shippingCharges.show') }}" class="tp-link">charges manage</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>

                           <li>
                                <a href="#review_vis" data-bs-toggle="collapse">
                                   <span class="mdi mdi-star"></span>
                                    <span> Review </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="review_vis">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('review.show') }}" class="tp-link">review manage</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>
                           <li>
                                    @php 
                                        $ContactMessageCount = auth()->user()
                                            ->unreadNotifications()
                                            ->where(function ($query) {
                                                $query->where('data->type', 'contact_message');                                                    
                                            })
                                            ->count();
                                    @endphp

                                <a href="#contact_vis" data-bs-toggle="collapse">
                                   <span class="mdi mdi-email-open-outline"></span>

                                    <span> Contact </span>
                                    <span class="menu-arrow"></span>
                                    
                                    @if($ContactMessageCount > 0)
                                    <span class="badge bg-danger noti-icon-badge-vishwa">                                        
                                        {{ $ContactMessageCount }}
                                    </span>
                                    @endif
                                </a>
                                <div class="collapse" id="contact_vis">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('contact.message') }}" class="tp-link">Contact message</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>
                           <li>
                                    @php 
                                        $NewsletterCount = auth()->user()
                                            ->unreadNotifications()
                                            ->where(function ($query) {
                                                $query->where('data->type', 'newsletter');                                                    
                                            })
                                            ->count();
                                    @endphp

                                <a href="#newsletter_vis" data-bs-toggle="collapse">
                                   <span class="mdi mdi-email-newsletter"></span>
                                    <span>Newsletter</span>
                                    <span class="menu-arrow"></span>
                                    
                                    @if($NewsletterCount > 0)
                                    <span class="badge bg-danger noti-icon-badge-vishwa">                                        
                                        {{ $NewsletterCount }}
                                    </span>
                                    @endif
                                </a>
                                <div class="collapse" id="newsletter_vis">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('newsletter.show') }}" class="tp-link">Newsletter manage</a>
                                        </li>
                                       
                                    </ul>
                                </div>
                            </li>


                            <!-- <li class="menu-title mt-2">General</li> -->

                          {{--  <li>
                                <a href="{{ route('admin.notifications') }}" >
                                   <span class="mdi mdi-bell"></span>

                                    <span> Notification </span>
                                   @if(auth()->user()->unreadNotifications->count())
                                       <span class="badge bg-danger rounded-circle noti-icon-badge">
                                           {{ auth()->user()->unreadNotifications->count() }}
                                       </span>
                                    @endif
                                </a>
                            </li>
                          --}}  

                            <li class="menu-title mt-2">Chat</li>
@php
    $totalUnread = \App\Models\Message::where('receiver_id', auth()->id())
                    ->whereNull('read_at')
                    ->count();
@endphp
                            <li>
                                <a href="{{ route('admin.chats') }}" >
                                 <span class="mdi mdi-forum-outline"></span>    
                                    <span> Chat </span>
                                    @if($totalUnread > 0)
                                    <span class="badge bg-danger noti-icon-badge-vishwa">                                        
                                        {{ $totalUnread }}
                                    </span>
                                    @endif
       
                                </a>
                            </li>



                            <li class="menu-title">Pages</li>

                            <li>
                                <a href="#pages" data-bs-toggle="collapse">
                                     <span class="mdi mdi-vector-square"></span>
                                    <span>Pages</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="pages">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="{{ route('general.pages' , 'home') }}" class="tp-link">Home</a>
                                        </li>                                     
                                    </ul>
                                </div>
                            </li>

                        </ul>
            
                    </div>
                    <!-- End Sidebar -->

                    <div class="clearfix"></div>

                </div>
            </div>