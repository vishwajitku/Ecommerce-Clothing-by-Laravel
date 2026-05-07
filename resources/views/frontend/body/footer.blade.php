        <footer class="footer">
            <div class="footer-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6 col-lg-3">
                            <div class="widget widget-about">
                                <h4 class="widget-title">about</h4><!-- End .widget-title -->
                                <p>
                                    @foreach($footer_infos as $item)
                                        @if($item->section === 'about')
                                          {{$item->title}}
                                        @endif
                                    @endforeach
                                </p>

                                @php
                                    $data =  App\Models\Pages::first();
                                    @endphp


                                <div class="social-icons">
                                    @if(isset($data->facebook_link))
                                    <a href="{{ $data->facebook_link }}" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                    @endif

                                    @if(isset($data->twitter_link))                                    
                                    <a href="{{ $data->twitter_link }}" class="social-icon" title="Twitter" target="_blank"><i class="bi bi-twitter-x"></i></a>
                                    @endif

                                    @if(isset($data->instagram_link))
                                    <a href="{{ $data->instagram_link }}" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                    @endif

                                    @if(isset($data->youtube_link))
                                    <a href="{{ $data->youtube_link }}" class="social-icon" title="Youtube" target="_blank"><i class="icon-youtube"></i></a>
                                    @endif
                                </div><!-- End .soial-icons -->
                            </div><!-- End .widget about-widget -->
                        </div><!-- End .col-sm-6 col-lg-3 -->

                        <div class="col-sm-6 col-lg-3">
                            <div class="widget">
                                <h4 class="widget-title">Useful Links</h4><!-- End .widget-title -->

                                <ul class="widget-list">
                                    @foreach($footer_infos as $item)
                                        @if($item->section === 'useful_link')
                                          <li><a href="{{ $item->link }}">{{ $item->title }}</a></li>
                                        @endif
                                    @endforeach                                    
                                </ul><!-- End .widget-list -->
                            </div><!-- End .widget -->
                        </div><!-- End .col-sm-6 col-lg-3 -->

                        <div class="col-sm-6 col-lg-3">
                            <div class="widget">
                                <h4 class="widget-title">Customer Service</h4><!-- End .widget-title -->

                                <ul class="widget-list">
                                    @foreach($footer_infos as $item)
                                        @if($item->section === 'customer_service')
                                          <li><a href="{{ $item->link }}">{{ $item->title }}</a></li>
                                        @endif
                                    @endforeach                                                                        

                                </ul><!-- End .widget-list -->
                            </div><!-- End .widget -->
                        </div><!-- End .col-sm-6 col-lg-3 -->

                        <div class="col-sm-6 col-lg-3">
                            <div class="widget">
                                <h4 class="widget-title">My Account</h4><!-- End .widget-title -->

                                <ul class="widget-list">
                                    @foreach($footer_infos as $item)
                                        @if($item->section === 'myaccount')
                                          <li><a href="{{ $item->link }}">{{ $item->title }}</a></li>
                                        @endif
                                    @endforeach                                                                    </ul><!-- End .widget-list -->
                            </div><!-- End .widget -->
                        </div><!-- End .col-sm-6 col-lg-3 -->
                    </div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .footer-middle -->

            <div class="footer-bottom">
                <div class="container">
                    <figure class="footer-payments">
                        <img src="{{ asset('frontend/assets/images/payments.png') }}" alt="Payment methods" width="272" height="20">
                    </figure><!-- End .footer-payments -->               
                </div><!-- End .container -->
            </div><!-- End .footer-bottom -->
        </footer><!-- End .footer -->