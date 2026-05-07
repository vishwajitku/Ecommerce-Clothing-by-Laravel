<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class CategoryController extends Controller
{
    public function Category(){
        $categories = Category::latest()->get();
        return view('backend.category.category_view' , compact('categories')); 
    }


    public function CategoryAddStore(Request $request){
           $data = new Category();
           $data->category_name = $request->category_name;
           $data->category_slug = strtolower(str_replace(' ', '-' , $request->category_name ));

         if($request->hasFile('image')){
            $image = $request->file('image');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
            $manager->read($image)->resize(640,300)->save(public_path('upload/category/'.$unique));

            $save_url = 'upload/category/'.$unique;
            $data->image = $save_url;
         }
         $data->save();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'category is created'
         );

        return redirect()->back()->with($notification); 
    }

    public function CategoryEdit($id){
         $data = Category::findOrFail($id);                  
         return response()->json($data);
    }

    public function CategoryEditStore(Request $request ){
         $data = Category::findOrFail($request->cat_id);
         $data->category_name = $request->category_name;
         $data->category_slug = strtolower(str_replace(' ', '-' , $request->category_name ));
         $oldImg = $data->image;

         if($request->hasFile('image')){
            $image = $request->file('image');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
            $manager->read($image)->resize(640,300)->save(public_path('upload/category/'.$unique));


            $save_url = 'upload/category/'.$unique;
            $data->image = $save_url;

            // unlinking image 
            if(file_exists($oldImg)){
              unlink($oldImg);
            }
         }

         $data->update();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'category is updated'
         );

        return redirect()->back()->with($notification);
    }


    public function DeleteCategory($id){
         $data = Category::findOrFail($id);
         $oldImg = $data->image;
         $data->delete();
 
        //  unlinking 
         if(file_exists($oldImg)){
            unlink($oldImg);
         }


         $notification = array(
            'alert-type' => 'success',
            'message'  => 'category is deleted'
         );

        return redirect()->back()->with($notification);
    }
}
