<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SubcategoryController extends Controller
{
    public function SubCategory(){
        $subcategories = Subcategory::latest()->get();
        $categories = Category::latest()->get();
        return view('backend.subcategory.subcategory_view' , compact('subcategories' , 'categories')); 
    }


    public function SubCategoryAddStore(Request $request){
           $data = new Subcategory();
           $data->subcategory_name = $request->subcategory_name;
           $data->subcategory_slug = strtolower(str_replace(' ', '-' , $request->subcategory_name ));
           $data->category_id = strtolower(str_replace(' ', '-' , $request->category_id ));

         if($request->hasFile('image')){
            $image = $request->file('image');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
            $manager->read($image)
    ->resize(400, 600) // 👈 vertical (portrait)
    ->save(public_path('upload/subcategory/'.$unique));

            $save_url = 'upload/subcategory/'.$unique;
            $data->image = $save_url;
         }
         $data->save();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'subcategory is created'
         );

        return redirect()->back()->with($notification); 
    }

    public function SubCategoryEdit($id){
         $data = Subcategory::findOrFail($id);                  
         return response()->json($data);
    }

    public function SubCategoryEditStore(Request $request ){
         $data = Subcategory::findOrFail($request->subcat_id);
         $data->subcategory_name = $request->subcategory_name;
         $data->subcategory_slug = strtolower(str_replace(' ', '-' , $request->subcategory_name ));
         $data->category_id = $request->category_id;
         $oldImg = $data->image;

         if($request->hasFile('image')){
            $image = $request->file('image');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
            $manager->read($image)
            ->resize(400, 600) // 👈 vertical (portrait)
            ->save(public_path('upload/subcategory/'.$unique));

            $save_url = 'upload/subcategory/'.$unique;
            $data->image = $save_url;

            // unlinking image 
            if(file_exists($oldImg)){
              unlink($oldImg);
            }
         }

         $data->update();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'subcategory is updated'
         );

        return redirect()->back()->with($notification);
    }


    public function SubDeleteCategory($id){
         $data = Subcategory::findOrFail($id);
         $oldImg = $data->image;
         $data->delete();
 
        //  unlinking 
         if(file_exists($oldImg)){
            unlink($oldImg);
         }


         $notification = array(
            'alert-type' => 'success',
            'message'  => 'subcategory is deleted'
         );

        return redirect()->back()->with($notification);
    }
}
