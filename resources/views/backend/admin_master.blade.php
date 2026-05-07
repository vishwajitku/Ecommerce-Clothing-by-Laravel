<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8" />
        <title>Dashboard | Tapeli - Responsive Admin Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc."/>
        <meta name="author" content="Zoyothemes"/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="{{ asset('backend/shortcut icon') }}" href="assets/images/favicon.ico">
      
        <!-- Quill css -->
        <link href="{{ asset('backend/assets/libs/quill/quill.core.js') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('backend/assets/libs/quill/quill.snow.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('backend/assets/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />

        <!-- datatable css  -->
        @stack('datatable_css')
        
        <!-- App css -->
        <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

         <!-- custom css  -->
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/vishwa_style.css') }}">

        <!-- Icons -->
        <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- <--toaster-----> 
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >
    </head>

    <!-- body start -->
    <body data-menu-color="light" data-sidebar="default">

        <!-- Begin page -->
        <div id="app-layout">


            <!-- Topbar Start -->
             @include('backend.body.header')
            <!-- end Topbar -->

            <!-- Left Sidebar Start -->
             @include('backend.body.sidebar')
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                @yield('admin')

                <!-- Footer Start -->
             @include('backend.body.footer')
                <!-- end Footer -->
                
            </div>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>
        <!-- END wrapper -->

        <!-- Vendor -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script src="{{ asset('backend/assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/feather-icons/feather.min.js') }}"></script>
         
        <!-- for basic area chart -->
    

       
         <!-- <------------ sweat alert ------------->     
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script> 
       <script src="{{ asset('backend/assets/js/code.js') }}"></script>

       <!-- -------datatable-------->
        @stack('datatable_script')
       
        <!-- Quill Editor Js -->
        <script src="{{ asset('backend/assets/libs/quill/quill.core.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/quill/quill.min.js') }}"></script>

        <!-- Quill Demo Js -->
        <script src="{{ asset('backend/assets/js/pages/quilljs.init.js') }}"></script>
       
      
        <!-- App js-->
        <script src="{{ asset('backend/assets/js/app.js') }}"></script>

        
        <!-- <---toster ---  -->
       <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

            <script>
            @if(Session::has('message'))
            var type = "{{ Session::get('alert-type','info') }}"
            switch(type){
                case 'info':
                toastr.info(" {{ Session::get('message') }} ");
                break;

                case 'success':
                toastr.success(" {{ Session::get('message') }} ");
                break;

                case 'warning': 
                toastr.warning(" {{ Session::get('message') }} ");
                break;

                case 'error':
                toastr.error(" {{ Session::get('message') }} ");
                break; 
            }
            @endif 
            </script>

  <!-- <---------- show imahe  -->
   <script type="text/javascript">
      $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src' , e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        })
    })

</script>
   <script type="text/javascript">
      $(document).ready(function(){
        $('#imageEdit').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImageEdit').attr('src' , e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        })
    })

</script>

<script>
    document.addEventListener('change' , function(e){
    if (!e.target.classList.contains('generalChange')) return;
          const file = e.target.files[0];
           if (!file) return;

      const preview = e.target.closest('form').querySelector('.previewGeneralChange');
        preview.src = URL.createObjectURL(file);
    })
</script>

<!-- <------------------- Coupon -- hide the max discount if fixed ------>
 <script>
    document.addEventListener('DOMContentLoaded' , function(){
        const typeSelect = document.querySelector('select[name="type"]');
        const  max_discount = document.querySelector('input[name="max_discount"]').closest('.col-md-4');
        


        typeSelect.addEventListener('change' , function(){
    
              if(typeSelect.value === 'percent'){
                  max_discount.style.display = 'block';
              }else{
                 max_discount.style.display = 'none';
              } 
        })
    })
 </script>

       
    </body>
</html>