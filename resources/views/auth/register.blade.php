@extends('frontend.main_master')
@section('user')


   <main class="main">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Register</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="login-page bg-image pt-8 pb-8 pt-md-12 pb-md-12 pt-lg-17 pb-lg-17" style="background-image: url('{{asset('frontend/assets/images/backgrounds/login-bg.jpg')}}')">
            	<div class="container">
            		<div class="form-box">
            			<div class="form-tab">
	            			<ul class="nav nav-pills nav-fill" role="tablist">
							    <li class="nav-item">
							        <a class="nav-link active" id="signin-tab-2" data-toggle="tab" href="#signin-2" role="tab" aria-controls="signin-2" aria-selected="false">Register</a>
							    </li>	
                                    <li class="nav-item">
							        <a class="nav-link" href="{{ route('login') }}" >Sign In</a>
							    </li>						  
							</ul>
							<div class="tab-content">
							    <div class="tab-pane fade show active" id="signin-2" role="tabpanel" aria-labelledby="signin-tab-2">
                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                         @if( session('error'))
                                           <span class="text-danger"> {{ session('error') }}</span>
                                        @endif
							    		<div class="form-group">
							    			<label for="name">Name *</label>
							    			<input type="text" id="name" type="text" name="name"  class="form-control @error('email')  is-invalid  @enderror" value="{{ old('name')}}" required>
                                            @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                             @enderror
							    		</div><!-- End .form-group -->
							    		<div class="form-group">
							    			<label for="email">email address *</label>
							    			<input type="text" id="email" type="email" name="email"  class="form-control @error('email')  is-invalid  @enderror" value="{{ old('email')}}" required>
                                            @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                             @enderror
							    		</div><!-- End .form-group -->

							    		<div class="form-group">
							    			<label for="password">Password *</label>
							    			<input type="password"  
                                             name="password" class="form-control @error('password')  is-invalid  @enderror" id="password" required>
                                             @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                            @enderror
							    		</div><!-- End .form-group -->
							    		<div class="form-group">
							    			<label for="password_confirmation">Password Confirmation*</label>
							    			<input type="password"  
                                              name="password_confirmation" class="form-control @error('password')  is-invalid  @enderror" id="password_confirmation" required>
                                             @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                            @enderror
							    		</div><!-- End .form-group -->

                                        

							    		<div class="form-footer">
							    			<button type="submit" class="btn btn-outline-primary-2">
			                					<span>REGISTER</span>
			            						<i class="icon-long-arrow-right"></i>
			                				</button>

                                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                                                {{ __('Already registered?') }}
                                            </a>
                                            

											<a href="{{ route('password.request') }}" class="forgot-link">Forgot Your Password?</a>
							    		</div><!-- End .form-footer -->
							    	</form>
							    	<div class="form-choice">
								    	<p class="text-center">or sign in with</p>
								    	<div class="row">
								    			<div class="col-sm-12">
								    			<a href="{{ url('auth/google') }}" class="btn btn-login btn-g">
								    				<i class="icon-google"></i>
								    				Login With Google
								    			</a>
								    		</div><!-- End .col-6 -->
								    	
								    	</div><!-- End .row -->
							    	</div><!-- End .form-choice -->
							    </div><!-- .End .tab-pane -->
							  
							</div><!-- End .tab-content -->
						</div><!-- End .form-tab -->
            		</div><!-- End .form-box -->
            	</div><!-- End .container -->
            </div><!-- End .login-page section-bg -->
        </main><!-- End .main -->



@endsection