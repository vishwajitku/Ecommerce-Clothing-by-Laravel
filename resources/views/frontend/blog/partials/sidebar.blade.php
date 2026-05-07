   		<aside class="col-lg-3">
                			<div class="sidebar">
                				<div class="widget widget-search">
                                    <h3 class="widget-title">Search</h3><!-- End .widget-title -->

                                    <form action="{{ route('blog.search') }}" method="GET">
                                        <label for="ws" class="sr-only">Search in blog</label>
                                        <input type="search" class="form-control" name="q" id="ws" placeholder="Search in blog" required>
                                        <button type="submit" class="btn"><i class="icon-search"></i><span class="sr-only">Search</span></button>
                                    </form>
                				</div><!-- End .widget -->

                                <div class="widget widget-cats">
                                    <h3 class="widget-title">Categories</h3><!-- End .widget-title -->

                                    <ul>
                                        @foreach($blogcat as $item)
                                        <li><a href="{{ route('category.blog' , [ $item->category_slug , $item->id] ) }}">{{ $item->category_name }}<span>{{ $item->posts_count }}</span></a></li>
                                        @endforeach
                                    </ul>
                                </div><!-- End .widget -->

                                <div class="widget">
                                    <h3 class="widget-title"><a href="{{ route('custom.blog' , 'popular' ) }}" >Popular Posts</a></h3><!-- End .widget-title -->

                                    <ul class="posts-list">
                                        @foreach($most_popular as $item)
                                        <li>
                                            <figure>
                                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">
                                                    <img src="{{asset($item->thumbnail ?? '') }}" alt="post">
                                                </a>
                                            </figure>

                                            <div>                                                
                                                <h4><a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">{{ $item->post_title }}</a></h4>
                                            </div>
                                        </li>                              
                                        @endforeach
                                    </ul><!-- End .posts-list -->
                                </div><!-- End .widget -->

                                <div class="widget">
                                    <h3 class="widget-title"><a href="{{ route('custom.blog' , 'featured' ) }}" >Fetured Posts</a></h3><!-- End .widget-title -->

                                    <ul class="posts-list">
                                        @foreach($featured as $item)
                                          
                                        <li>
                                            <figure>
                                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">
                                                    <img src="{{asset($item->thumbnail ?? '') }}" alt="post">
                                                </a>
                                            </figure>

                                            <div>                                                
                                                <h4><a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">{{ $item->post_title }}</a></h4>
                                            </div>
                                        </li>                    
                                        
                                        @endforeach
                                    </ul><!-- End .posts-list -->
                                </div><!-- End .widget -->

                       
                                
                                
                			</div><!-- End .sidebar -->
                		</aside><!-- End .col-lg-3 -->