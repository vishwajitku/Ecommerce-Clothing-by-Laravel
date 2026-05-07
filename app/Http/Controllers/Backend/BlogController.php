<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\MultiImage;
use App\Models\BlogMultiImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class BlogController extends Controller
{
    // <------------------------------------------- BLOG ------------------------------------------------------------

// CATEGORY 
public function CategoryView(){
      $categories = BlogCategory::latest()->get();
      return view('backend.blog.category.category_view' , compact('categories'));   
}


public function CategoryAddStore(Request $request){
       BlogCategory::insert([
        'category_name' => $request->category_name,
        'category_slug' =>   strtolower(str_replace(' ' , '-' ,$request->category_name ))
       ]);

        $notification = array(
                        'message' => 'Category is created',
                        'alert-type' => 'success'
                    );
                                      
         return redirect()->back()->with($notification);
  
}



public function CategoryEdit($id){
    $category = BlogCategory::findOrFail($id);
    return response()->json($category);
}


public function CategoryEditSotre(Request $request){
        $id  = $request->cat_id;
       BlogCategory::findOrFail($id)->update([
        'category_name' => $request->category_name,
        'category_slug' =>   strtolower(str_replace(' ' , '-' ,$request->category_name ))
       ]);

        $notification = array(
                        'message' => 'Category is updated',
                        'alert-type' => 'success'
                    );
                                      
         return redirect()->back()->with($notification);
  

}


public function CategoryDelete($id){
     BlogCategory::findOrFail($id)->delete();

           $notification = array(
                        'message' => 'Category is deleted',
                        'alert-type' => 'success'
                    );
                                      
         return redirect()->back()->with($notification);
}

// <-----------------post 
public function PostView(){
         $posts = BlogPost::latest()->get();
      return view('backend.blog.post.post_view' , compact('posts'));   
}

public function PostAdd(){
      $categories = BlogCategory::latest()->get();   
      return view('backend.blog.post.post_add' ,  compact('categories'));   
}


public function PostAddStore(Request $request){

   $userId = auth()->id();
   $post = new BlogPost();
    
   $post->blog_category_id = $request->blog_category_id;
   $post->post_title = $request->post_title;
   $post->post_slug = strtolower(str_replace(' ' , '-' ,$request->post_title));
   $post->description = $request->description;
   $post->featured = $request->has('featured');
    $post->user_id = $userId;

                  // mullti image
              if($request->hasFile('multiimage')){
                        foreach( $request->file('multiimage') as $image){
                          
                              $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                              $manager =  new ImageManager( new Driver());      
                              $manager->read($image)->resize(1168,500)->save(public_path('upload/multiImageBlog/'.$unique));
                              $save_url = 'upload/multiImageBlog/'.$unique;       
                              $data_img = new BlogMultiImage();
                              $data_img->blog_id = $post->id;
                              $data_img->image = $save_url;
                              
                              $data_img->save();
                          } 
                            
              }                            
 

           //remove and unlinking multi image
            if($request->remove){              
               $images =  BlogMultiImage::whereIn('id' , $request->remove )->get();

                foreach($images as $img){
                      if(file_exists(public_path($img->image))){
                          unlink(public_path($img->image));
                      }
                  }

               BlogMultiImage::whereIn('id' , $request->remove )->delete();
              
            }


   if($request->hasFile('thumbnail')){
                         $image = $request->file('thumbnail');
                          $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                          $manager = new ImageManager( new Driver());
                          $manager->read($image)->resize(400,400)->save(public_path('upload/posts/'.$filename));
                          $save_url = 'upload/posts/'.$filename;

      $post->thumbnail  = $save_url;

      
   }

   $post->save();
   $notification = array(
                  'message' => 'Post has been created',
                  'alert-type' => 'success'
              );
                               
    return redirect()->route('post.view')->with($notification);

  
  }



  public function PostEdit($id){
       $multiImg = BlogMultiImage::where('blog_id' , $id )->get();
       $post = BlogPost::findOrFail($id);
       $categories = BlogCategory::latest()->get();   

      return view('backend.blog.post.post_edit' ,  compact('post' , 'categories' , 'multiImg'));   
      
  }



public function PostEditStore(Request $request , $id ){
   $userId = auth()->id();

   $post = BlogPost::findOrFail($id);
   $post->blog_category_id = $request->blog_category_id;
   $post->post_title = $request->post_title;
   $post->post_slug = strtolower(str_replace(' ' , '-' ,$request->post_title));
   $post->description = $request->description;
   $post->featured = $request->has('featured');
   $post->user_id = $userId;

   if($request->hasFile('thumbnail')){
                         $image = $request->file('thumbnail');
                          $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                          $manager = new ImageManager( new Driver());
                          $manager->read($image)->resize(400,400)->save(public_path('upload/posts/'.$filename));
                          $save_url = 'upload/posts/'.$filename;

          // unlinking old image     
                         if(file_exists(public_path($post->thumbnail))){
                           unlink($post->thumbnail);
                          }

      $post->thumbnail  = $save_url;
      
   }



                  // mullti image
              if($request->hasFile('multiimage')){
                        foreach( $request->file('multiimage') as $image){
                          
                              $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                              $manager =  new ImageManager( new Driver());      
                              $manager->read($image)->resize(1168,500)->save(public_path('upload/multiImageBlog/'.$unique));
                              $save_url = 'upload/multiImageBlog/'.$unique;       
                              $data_img = new BlogMultiImage();
                              $data_img->blog_id = $post->id;
                              $data_img->image = $save_url;
                              
                              $data_img->save();
                          } 
                            
              }                            
 

           //remove and unlinking multi image
            if($request->remove){              
               $images =  BlogMultiImage::whereIn('id' , $request->remove )->get();

                foreach($images as $img){
                      if(file_exists(public_path($img->image))){
                          unlink(public_path($img->image));
                      }
                  }

               BlogMultiImage::whereIn('id' , $request->remove )->delete();
              
            }


   $post->update();
   $notification = array(
                  'message' => 'Post is updated',
                  'alert-type' => 'success'
              );
                               
    return redirect()->route('post.view')->with($notification);
  

  }


public function PostDelete($id){
    $post = BlogPost::findOrFail($id);
    $post->delete();

              // unlinking old image     
                         if(file_exists(public_path($post->image))){
                           unlink($post->image);
                          }

       $notification = array(
                  'message' => 'Post is Deleted',
                  'alert-type' => 'success'
              );
                               
    return redirect()->back()->with($notification);
}




}
