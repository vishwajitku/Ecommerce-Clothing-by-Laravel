<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;
use App\Models\Banner;
use App\Models\Testimonial;
use App\Models\GeneralMulltiimages;
use App\Models\GeneralPagesContent;
use App\Models\Faq;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Purifier;



class GerneralPagesController extends Controller
{
    public function GeneralPages(Request $request , $dynamic){
       
        $data = Pages::first();
        $banner = Banner::orderBy('order' , 'ASC')->get();      
       if($dynamic === 'home'){
              $slider_images =  GeneralMulltiimages::where('page_id' , $data->id)
              ->where('page_name' , 'home')->get();              
        }

        $footer_infos = GeneralPagesContent::where('page_name', 'home')
        ->whereIn('section', [
            'about',
            'useful_link',
            'customer_service',
            'myaccount',
        ])
        ->latest()
        ->get();


        return view('Backend.general.general_home' , compact('data' , 'slider_images' , 'banner' , 'footer_infos'));
    }


    public function GeneralPagesStore(Request $request , $dynamic){
        $data = Pages::first();   
        

        if($dynamic === 'home'){
            // header
            
            $data->phone = $request->phone;
            $data->instagram_link = $request->instagram_link;
            $data->facebook_link = $request->facebook_link;
            $data->other_link = $request->other_link;
            $data->youtube_link = $request->youtube_link;
            $data->twitter_link = $request->twitter_link;

          if($request->hasFile('logo')){
                $oldImage = $data->logo;
                $image = $request->file('logo');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(700, 400, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->logo = $save_url;

                if(file_exists($oldImage)){
                    unlink($oldImage);
                }
         }
         $data->save();

        
         // mullti image
       if($request->hasFile('home_slider')){
                  $oldMultiImages = GeneralMulltiimages::where('page_id' , $data->id)
                       ->where('page_name' , 'home')
                       ->where('section' , 'home_slider')
                       ->get();
                    
                     // unlink
                foreach($oldMultiImages as $img){
                      if(file_exists(public_path($img->image))){
                          unlink(public_path($img->image));
                      }
                  }
   
                GeneralMulltiimages::where('page_id', $data->id)
                    ->where('page_name', 'home')
                    ->where('section', 'home_slider')
                    ->delete();

               foreach( $request->file('home_slider') as $image){                                         
                      $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                      $manager =  new ImageManager( new Driver());      
                      $manager->read($image)
                                ->resize(1920, 600, function ($constraint) {
                                    $constraint->aspectRatio();   // keep ratio
                                    $constraint->upsize();        // prevent quality loss
                                })
                                ->crop(1920, 600)                // center crop
                                ->save(public_path('upload/PagesMultiImage/'.$unique));

                      $save_url = 'upload/PagesMultiImage/'.$unique;       
                         GeneralMulltiimages::insert([
                            'page_id'  => $data->id,
                            'image'    => $save_url,
                            'page_name' => 'home',
                            'section'   => 'home_slider'
                        ]);
                 }  // end foreach
     
          
              
        

      }                            


               
                

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Page has been updated'
         );
       return redirect()->back()->with($notification);
        }
    }






//  / BANNER SOTRE 
public function BannerAddStore(Request $request){
    $restrict =  Banner::count();
    if($restrict >= 5){
         $notification = array(
            'alert-type' => 'error',
            'message'  => 'Only 5 Banner is allowed'
         );
    
        return redirect()->back()->with($notification);
    }

     $request->validate([
        'title' => 'required',
        'subtitle' =>'required',
        'link' =>'required',
         'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', // 5120 KB = 5 MB
     ]);    

     $data =  new Banner();
     $data->title = $request->title;
     $data->subtitle = $request->subtitle;
     $data->link = $request->link;
       if($request->hasFile('image')){
                $oldImage = $data->image;
                $image = $request->file('image');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(656, 372, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->image = $save_url;

                if(file_exists($oldImage)){
                    unlink($oldImage);
                }
         }

      $data->save();
      

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Banner has been updated'
         );
      return redirect()->back()->with($notification);

}



public function BannerEdit(Request $request , $id){
      $data = Banner::findOrFail($id);
      return response()->json($data);
}


public function BannerEditStore(Request $request){
      $request->validate([
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:5120', // 5120 KB = 5 M
      ]);

     $data = Banner::findOrFail($request->id);

          $data->title = $request->title;
     $data->subtitle = $request->subtitle;
     $data->link = $request->link;
     $data->order = $request->order;
       if($request->hasFile('image')){
                $oldImage = $data->image;
                $image = $request->file('image');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(656, 372, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->image = $save_url;

                if(file_exists($oldImage)){
                    unlink($oldImage);
                }
         }

      $data->save();

             $notification = array(
            'alert-type' => 'success',
            'message'  => 'Banner has been updated'
         );
      return redirect()->back()->with($notification);

}



public function DeleteBanner($id){
       $data = Banner::findOrFail($id);
       $oldImage = $data->image;
       $data->delete();
         if(file_exists($oldImage)){
                    unlink($oldImage);
         }


        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Banner has been deleted'
         );
      return redirect()->back()->with($notification);       
}




// <---------------------- testimonail page------------------

public function TestimonialPage(){
   $testimonials = Testimonial::latest()->get();
    return view('Backend.general.general_testimonial' , compact('testimonials'));
}


public function TestimonialAddStore(Request $request){
     $request->validate([
        'title' => 'required',
        'name' => 'required',
        'position' => 'required',
        'content' => 'required',
        'image' => 'required'
     ]);

     $data =  new Testimonial();
     $data->title = $request->title;
     $data->name = $request->name;
     $data->position = $request->position;
     $data->content = $request->content;

           if($request->hasFile('image')){                
                $image = $request->file('image');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(80, 80, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->image = $save_url;

         }

     $data->save();
     
        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Testimonial has been created'
         );
      return redirect()->back()->with($notification);       

}


public function TestimonialEdit($id){
     $data = Testimonial::findOrFail($id);
      return response()->json($data);
}



public function TestimonialUpdate(Request $request){
     $data =  Testimonial::findOrFail($request->id);
     $data->title = $request->title;
     $data->name = $request->name;
     $data->position = $request->position;
     $data->content = $request->content;

           if($request->hasFile('image')){                
                $oldImage = $data->image;
                $image = $request->file('image');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(80, 80, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->image = $save_url;

                if(file_exists($oldImage)){
                    unlink($oldImage);
                }

         }

     $data->save();
     
        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Testimonial has been updated'
         );
      return redirect()->back()->with($notification);       

}




public function TestimonialDelete($id){
   $data = Testimonial::findOrFail($id);
       $oldImage = $data->image;
       $data->delete();
         if(file_exists($oldImage)){
                    unlink($oldImage);
         }


        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Testimonial has been deleted'
         );
      return redirect()->back()->with($notification);           
}


public function AdminAboutUs(){
    $data =  GeneralPagesContent::where('page_name' , 'about_us')->get();

       $banner_aboutus = null;
       foreach($data as $item){
        if($item->section == 'banner_for_aboutus'){
            $banner_for_aboutus = $item;            
        }

        if($item->section == 'our_vision'){
            $our_vision = $item;
        }

        if($item->section == 'our_mission'){
            $our_mission = $item;
        }

        if($item->section == 'who_we_are'){
            $who_we_are = $item;
        }

        if($item->section == 'our_team_one'){
            $our_team_one = $item;
        }
        if($item->section == 'our_team_two'){
            $our_team_two = $item;
        }
        if($item->section == 'our_team_three'){
            $our_team_three = $item;
        }
        if($item->section == 'our_owner'){
            $our_owner = $item;
        }
   }

   return view('Backend.general.general_aboutus' , 
   compact('data' , 'banner_aboutus' ,'our_vision' , 'our_mission'
       , 'who_we_are' , 'our_team_one' , 'our_team_two' , 'our_team_three' , 'our_owner'));    
}


public function AdminAboutUsStore(Request $request){
$sections =  $request->sections;
  foreach($sections as $item){
         
       $data =  GeneralPagesContent::where('page_name' , 'about_us')
       ->where('section' , $item['section'])->first();

       if($data){

               $data->page_name = 'about_us' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;
               $data->content = Purifier::clean($item['content'] ?? null);
               $data->link = $item['link'] ?? null;

                   $height = 50;
                   $width = 50;
               if($item['section'] === 'banner_for_aboutus'){
                   $height = 450;
                   $width = 1168;
               }elseif($item['section'] === 'who_we_are'){
                   $height = 330;
                   $width = 436;               
               }elseif(in_array($item['section'], ['our_team_one', 'our_team_two' , 'our_team_three'])){
                   $height = 500;
                   $width = 376;
               }elseif($item['section'] === 'our_owner'){
                    $height = 350;
                    $width = 350;               
               }
               
   
                 if(isset($item['image'])){                
                            $oldImage = $data->image;
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize($width , $height, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                       if(file_exists($oldImage)){
                                  unlink($oldImage);
                       }

                }
                $data->save();

       }else{

               $data =  new GeneralPagesContent();
               $data->page_name = 'about_us' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;
               $data->content = Purifier::clean($item['content'] ?? null);
               $data->link = $item['link'] ?? null;
               
                $height = 50;
                   $width = 50;
               if($item['section'] === 'banner_for_aboutus'){
                   $height = 450;
                   $width = 1168;
               }elseif($item['section'] === 'who_we_are'){
                   $height = 330;
                   $width = 436;               
               }elseif(in_array($item['section'], ['our_team_one', 'our_team_two' , 'our_team_three'])){
                   $height = 500;
                   $width = 376;
               }elseif($item['section'] === 'our_owner'){
                    $height = 350;
                    $width = 350;               
               }

                 if(isset($item['image'])){                
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize($width, $height, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                }
                $data->save();

       }

  }
        $notification = array(
            'alert-type' => 'success',
            'message'  => 'AboutUs has been updated'
         );
      return redirect()->back()->with($notification);           
}





public function AdminContactUs(){

        $data =  GeneralPagesContent::where('page_name' , 'contact_us')->get();

        $banner_aboutus = null;
        foreach($data as $item){
            if($item->section == 'banner_for_contact'){
                $banner_for_contact = $item;            
            }

            if($item->section == 'our_address'){
                $our_address = $item;
            }

            if($item->section == 'our_phone'){
                $our_phone = $item;
            }

            if($item->section == 'our_email'){
                $our_email = $item;
            }

            if($item->section == 'our_timing'){
                $our_timing = $item;
            }
            if($item->section == 'our_store_one'){
                $our_store_one = $item;
            }
            if($item->section == 'our_store_two'){
                $our_store_two = $item;
            }
            if($item->section == 'our_map'){
                $our_map = $item;
            }

    }

    return view('Backend.general.general_contact_us' , compact('banner_for_contact' 
    , 'our_address' , 'our_phone' , 'our_email' , 'our_timing' , 'our_store_one' , 'our_store_two'
    , 'our_map'));   
}





public function AdminContactStore(Request $request){ 
    $sections =  $request->sections;
     foreach($sections as $item){

        $data =  GeneralPagesContent::where('page_name' , 'contact_us')
         ->where('section' , $item['section'])->first();

      if($data){
               $data->page_name = 'contact_us' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;
               $data->content = Purifier::clean($item['content'] ?? null);
               $data->link = $item['link'] ?? null;

                 $height = 50;
                $width = 50;
               if($item['section'] === 'banner_for_contact'){
                   $height = 450;
                   $width = 1168;
               }elseif(in_array($item['section'], ['our_store_one', 'our_store_two'])){
                   $height = 320;
                   $width = 320;
               }
               
   
                 if(isset($item['image'])){                
                            $oldImage = $data->image;
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize($width , $height, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                       if(file_exists($oldImage)){
                                  unlink($oldImage);
                       }

                }
                $data->save();

       }else{

               $data =  new GeneralPagesContent();
               $data->page_name = 'contact_us' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;
               $data->content = Purifier::clean($item['content'] ?? null);
               $data->link = $item['link'] ?? null;
               
                $height = 50;
                $width = 50;
               if($item['section'] === 'banner_for_contact'){
                   $height = 450;
                   $width = 1168;
               }elseif(in_array($item['section'], ['our_store_one', 'our_store_two'])){
                   $height = 320;
                   $width = 320;
               }

                 if(isset($item['image'])){                
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize($width, $height, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                }
                $data->save();

       }


     }



       $notification = array(
            'alert-type' => 'success',
            'message'  => 'ContactUs has been updated'
         );
      return redirect()->back()->with($notification);           

}






public function FooterInfoStore(Request $request){

       $request->validate([
                'section' => 'required|in:about,useful_link,customer_service,myaccount'
            ]);

               $data =  new GeneralPagesContent();
               $data->page_name = 'home' ?? null;
               $data->section = $request->section;
               $data->title = $request->title;               
               $data->link = $request->link;               
       $data->save();
    
       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Footer has been updated'
         );
      return redirect()->back()->with($notification);           
    
  
}



public function FooterInfoDelete($id){
         $data = GeneralPagesContent::findOrFail($id);
         $data->delete(); 

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'Footer Info has been deleted'
         );
      return redirect()->back()->with($notification);           
}


public function AdminFAQ(){
     $faq = Faq::latest()->get();
     $section = GeneralPagesContent::where('page_name' , 'faq')->where('section' , 'our_faq')->latest()->get();
    return view('Backend.general.general_faq' , compact('faq' , 'section'));

}


public function AdminFaqStore(Request $request){
     $faq = new Faq();
     $faq->question = $request->question;
     $faq->answer = Purifier::clean($request->answer);
     $faq->section = $request->section;
     $faq->save();

        $notification = array(
            'alert-type' => 'success',
            'message'  => 'FAQ is created'
         );
      return redirect()->back()->with($notification);           

}



public function FaqDelete($id){
    $faq = Faq::findOrFail($id)->delete();

    $notification = array(
            'alert-type' => 'success',
            'message'  => 'FAQ has been deleted'
         );
      return redirect()->back()->with($notification);           
}


public function FaqAddSection(Request $request){

           $data =  new GeneralPagesContent();
               $data->page_name = 'faq' ?? null;
               $data->section = $request->section;               
               $data->title = $request->title;               
           $data->save();
    
       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Section is added'
         );

      return redirect()->back()->with($notification);           
    

}




public function SectionDelete($id){
       $data =  GeneralPagesContent::findOrFail($id)->delete();
       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Section has beed deleted'
         );

      return redirect()->back()->with($notification);           
}



public function TopBanner(){
         $data =  GeneralPagesContent::where(function($query){
          $query->where(function($q){
            $q->where('page_name' , 'shop')->where('section' , 'shop_banner');
           })  
          ->orWhere(function($q){
             $q->where('page_name' , 'search')->where('section' , 'search_banner');
           })
          ->orWhere(function($q){
             $q->where('page_name' , 'product')->where('section' , 'product_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'category')->where('section' , 'category_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'faq')->where('section' , 'faq_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'product_category')->where('section' , 'product_category_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'blog')->where('section' , 'blog_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'dashboard')->where('section' , 'dashboard_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'cart')->where('section' , 'cart_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'testimonial')->where('section' , 'testimonial_banner');
          })
          ->orWhere(function($q){
             $q->where('page_name' , 'checkout')->where('section' , 'checkout_banner');
          });

         })->get();
           
         return view('Backend.general.general_topBanner', compact('data'));
}


public function TopBannerStore(Request $request){
              $data =  new GeneralPagesContent();
              $data->page_name =  $request->page;

               if($request->page === 'shop'){
                    $data->section = 'shop_banner';               
               }
               
               if($request->page === 'search'){
                   $data->section = 'search_banner';               
               }
               
               if($request->page === 'category'){
                  $data->section = 'category_banner';               
               }
               
               if($request->page === 'product'){
                  $data->section = 'product_banner';               
               }
               
               if($request->page === 'faq'){
                  $data->section = 'faq_banner';               
               }

               if($request->page === 'product_category'){
                  $data->section = 'product_category_banner';               
               }
               if($request->page === 'blog'){
                  $data->section = 'blog_banner';               
               }
               if($request->page === 'dashboard'){
                  $data->section = 'dashboard_banner';               
               }
               if($request->page === 'cart'){
                  $data->section = 'cart_banner';               
               }
               if($request->page === 'testimonial'){
                  $data->section = 'testimonial_banner';               
               }
               if($request->page === 'checkout'){
                  $data->section = 'checkout_banner';               
               }


               $check = GeneralPagesContent::where('page_name' , $request->page)->where('section' , $data->section)->first();

               if($check){
                    $notification = array(
                                'alert-type' => 'error',
                                'message'  => 'banner is present'
                            );

                        return redirect()->back()->with($notification);                               
               }
               
               if($request->hasFile('image')){                
                $image = $request->file('image');
                $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                $manager =  new ImageManager( new Driver());
                    $manager->read($image)
                        ->resize(1351, 170, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->save(public_path('upload/general_pages/'.$unique));

                $save_url = 'upload/general_pages/'.$unique;
                $data->image = $save_url;

         }


               
           $data->save();
    


       $notification = array(
            'alert-type' => 'success',
            'message'  => 'banner is added'
         );

      return redirect()->back()->with($notification);           
        

}





public function TopBannerDelete($id){
            $data =  GeneralPagesContent::findOrFail($id);    

            $oldImage = $data->image;
            if(file_exists($oldImage)){
                    unlink($oldImage);       
            }

            $data->delete();

            
       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Topbanner has beed deleted'
         );

      return redirect()->back()->with($notification);               
}








// <-----------------------------------------popup----------------------------------------- 
public function PopupAmdin(){
           $data =  GeneralPagesContent::where('page_name' , 'popup')->first();
          return view('Backend.general.general_popup' , compact('data'));
}

public function PopupAmdinSubmit(Request $request){



    $sections =  $request->sections;
     foreach($sections as $item){

        $data =  GeneralPagesContent::where('page_name' , 'popup')
         ->where('section' , $item['section'])->first();

      if($data){
               $data->page_name = 'popup' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;
               
                 if(isset($item['image'])){                
                            $oldImage = $data->image;
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize(400 , 400, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                       if(file_exists($oldImage)){
                                  unlink($oldImage);
                       }

                }
                $data->save();

       }else{

               $data =  new GeneralPagesContent();
               $data->page_name = 'popup' ?? null;
               $data->section = $item['section'] ?? null;
               $data->title = $item['title'] ?? null;
               $data->subtitle = $item['subtitle'] ??  null;

                 if(isset($item['image'])){                
                            $image = $item['image'];
                            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                            $manager =  new ImageManager( new Driver());
                                $manager->read($image)
                                    ->resize(400, 400, function ($constraint) {
                                        $constraint->aspectRatio();
                                        $constraint->upsize();
                                    })->save(public_path('upload/general_pages/'.$unique));

                            $save_url = 'upload/general_pages/'.$unique;
                            $data->image = $save_url;

                }
                $data->save();

       }


     }


    $notification = [
        'alert-type'  => 'success',
        'message'  => 'popup info added'
    ]; 

    return redirect()->back()->with($notification);

}





}
