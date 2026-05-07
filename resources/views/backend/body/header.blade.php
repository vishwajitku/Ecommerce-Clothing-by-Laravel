            <div class="topbar-custom">
                <div class="container-xxl">
                    <div class="d-flex justify-content-between">
                        <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                            <li>
                                <button class="button-toggle-menu nav-link ps-0">
                                    <i data-feather="menu" class="noti-icon"></i>
                                </button>
                            </li>
                            <li class="d-none d-lg-block">
                               
                            </li>
                        </ul>

                        <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">

                            <li class="d-none d-sm-flex">
                                <button type="button" class="btn nav-link" data-toggle="fullscreen">
                                    <i data-feather="maximize" class="align-middle fullscreen noti-icon"></i>
                                </button>
                            </li>

                            <li class="dropdown notification-list topbar-dropdown">

                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <i data-feather="bell" class="noti-icon"></i>
                                    @if(auth()->user()->unreadNotifications->count())
                                    <span class="badge bg-danger rounded-circle noti-icon-badge">
                                        {{ auth()->user()->unreadNotifications->count() }}
                                    </span>
                                    @endif
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-lg">
        
                                    <!-- item-->
                                    <div class="dropdown-item noti-title">
                                        <h5 class="m-0">
                                            <span class="float-end">
                                                <!-- <a href="" class="text-dark">
                                                    <small>Clear All</small>
                                                </a> -->
                                            </span>Notification
                                        </h5>
                                    </div>
        
                                    <div class="noti-scroll" data-simplebar>
                                       @foreach( auth()->user()->notifications->take(10) as $notification)
                                                    @php
                                                        $Image = $notification->data['image'] ?? null;

                                                        // Default route
                                                        $route = route('admin.orders.index');

                                                        if ($Image === 'Its_order') {
                                                            $route = route('admin.orders.index');
                                                        } elseif ($Image === 'its_cancelled') {
                                                            $route = route('admin.orders.cancel.request');
                                                        } elseif ($Image === 'its_contact') {
                                                            $route = route('contact.message');
                                                        }
                                                    @endphp
                                        <!-- item-->
                                        <a href="{{ $route }}" class="dropdown-item notify-item text-muted link-primary active">

                                            <div class="notify-icon">
                                                   @if($Image === 'Its_order')
                                                        <img src="{{ asset('upload/notification/delivered_10543159 (1).png') }}" class="img-fluid rounded-circle" alt="" />                                                                                       

                                                    @elseif($Image === 'its_cancelled')
                                                        <img src="{{ asset('upload/notification/delivery_13217888.png') }}"
                                                            class="img-fluid rounded-circle" alt="" />   
                                                    @elseif($Image === 'its_contact')         
                                                         <img src="{{ asset('upload/notification/email (1).png') }}"
                                                            class="img-fluid" alt="" />   
                                                    @else         
                                                        <img src="{{ !empty($notification->data['actor_image'])
                                                            ? asset('upload/user_images/' . $notification->data['actor_image'])
                                                            : asset('upload/man.png') }}" class="img-fluid rounded-circle" alt="" />
                                                    @endif
                                               
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="notify-details">
                                                        @if( $notification->data['type'] === 'order' || $notification->data['type'] === 'order_cancelled')
                                                            {{ $notification->data['order_number'] ?? 'N/A' }}
                                                        @elseif($notification->data['type'] === 'contact_message')
                                                            {{ $notification->data['email'] ?? 'N/A' }}    
                                                        @else
                                                            {{ auth()->user()->name }}
                                                        @endif
                                                </p>
                                                <small class="text-muted">{{  $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-0 user-msg">
                                                <small class="fs-14">{{  $notification->data['message'] }}</small>
                                            </p>
                                        </a>
                                       @endforeach

                                    </div>
        
                                    <!-- All-->
                                    <a href="{{ route('admin.notifications') }}" class="dropdown-item text-center text-primary notify-item notify-all">
                                        View all
                                        <i class="fe-arrow-right"></i>
                                    </a>
        
                                </div>
                            </li>
         @php  

            $id = Auth::user()->id;
            $profileData  =  App\Models\User::find($id);

        @endphp
                            <li class="dropdown notification-list topbar-dropdown">
                                <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                     <img src="{{ !empty($profileData->image) ? url('upload/user_images/'. $profileData->image)
                                                : url('upload/man.png')  }}" alt="user-image" class="rounded-circle">
                                    <span class="pro-user-name ms-1">
                                        {{ $profileData->name }} <i class="mdi mdi-chevron-down"></i> 
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                                  
        
                                    <!-- item-->
                                    <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                                        <i class="mdi mdi-account-circle-outline fs-16 align-middle"></i>
                                        <span>Profile</span>
                                    </a>
        
                   
                                    <div class="dropdown-divider"></div>
        
                                    <!-- item-->
                                    <form action="{{ route('admin.logout' )}}" method="POST">
                                        @csrf
                                         <button  class="dropdown-item notify-item">
                                            <i class="mdi mdi-location-exit fs-16 align-middle"></i>
                                           <span>Logout</span>
                                        </button>
                                    </form> 
                                    
                                </div>
                            </li>
        
                        </ul>
                    </div>

                </div>
               
            </div> 