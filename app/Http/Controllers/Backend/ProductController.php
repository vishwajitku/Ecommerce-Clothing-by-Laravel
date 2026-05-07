<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\MultiImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Mews\Purifier\Facades\Purifier;

class ProductController extends Controller
{
    public function ProductShow(){
        $products = Product::latest()->get();
        return view('backend.product.product_view', compact('products'));
    }

    public function ProductAdd(){
                $categories = Category::latest()->get();
                $subcategories = Subcategory::latest()->get();

        return view('backend.product.add_product' , compact('categories' , 'subcategories'));
    }

    public function ProductAddStore(Request $request){ 
        
        $request->validate([
            'thumbnail' => 'required|max:2048',
             'price' => 'required|numeric|min:0.01',
             'discount_price' => 'required|numeric|min:0.01',
             'stock' => 'required|numeric|min:0.01'
        ]);
        
        

         $data = new Product();
         $data->name = $request->name; 
         $data->category_id = $request->category_id; 
         $data->subcategory_id = $request->subcategory_id; 
         $data->slug = strtolower(str_replace(' ', '-',$request->name)).'-'. time(); 
         $data->price = $request->price; 
         $data->discount_price = $request->discount_price; 
         $data->sku = 'SKU-' . strtoupper(uniqid());
         $data->stock = $request->stock; 
         $data->short_description = $request->short_description; 
         $data->long_description = Purifier::clean($request->description);
         $data->additional_information = Purifier::clean($request->additional_information);
         $data->shipping_and_returns = Purifier::clean($request->shipping_and_returns);
         

         $data->badges = $request->badges ?? []; 
        
        if($request->hasFile('thumbnail')){
            $image = $request->file('thumbnail');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
         
           $manager->read($image)
    ->resize(400, 600, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    })
    ->crop(400, 600)
    ->save(public_path('upload/product/'.$unique));

            $save_url = 'upload/product/'.$unique;
            $data->thumbnail = $save_url;
         }
       $data->save();

       // mullti image
       if($request->hasFile('multiimage')){
                 foreach( $request->file('multiimage') as $image){
                  
                      $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                      $manager =  new ImageManager( new Driver());      
                      $manager->read($image)
                      ->cover(1000, 1200)
                      ->save(public_path('upload/multiImage/'.$unique), 80);
                      $save_url = 'upload/multiImage/'.$unique;       
                      $data_img = new MultiImage();
                      $data_img->product_id = $data->id;
                      $data_img->image = $save_url;
                      
                      $data_img->save();
                      
                   } 
                    
       }                            
        
         $notification = array(
            'alert-type' => 'success',
            'message'  => 'Product is created'
         );

        return redirect()->route('product.show')->with($notification);   
         
    }


  public function ProductEdit($id){
       $data = Product::findOrFail($id);
       $categories = Category::latest()->get();
       $subcategories = Subcategory::latest()->get();
       $multiImg = MultiImage::where('product_id' , $id )->get();
       
       return view('backend.product.edit_product' , compact('data' , 'categories', 'subcategories' , 'multiImg'));
  }
  
  public function ProductEditStore(Request $request , $id ){
       
         $request->validate([
            'thumbnail' => 'max:2048',
             'price' => 'required|numeric|min:0.01',
             'discount_price' => 'required|numeric|min:0.01',
             'stock' => 'required|numeric|min:0.01'
        ]); 
            
        
         $data = Product::findOrFail($id);
         $oldImg = $data->thumbnail;
         $data->name = $request->name; 
         $data->category_id = $request->category_id; 
         $data->subcategory_id = $request->subcategory_id; 
         $data->slug = strtolower(str_replace(' ', '-',$request->name)); 
         $data->price = $request->price; 
         $data->discount_price = $request->discount_price; 
         $data->stock = $request->stock; 
         $data->short_description = $request->short_description; 
         $data->long_description = Purifier::clean($request->description);
         $data->additional_information = Purifier::clean($request->additional_information);
         $data->shipping_and_returns = Purifier::clean($request->shipping_and_returns);


         $data->badges = $request->badges ?? []; 
        
        if($request->hasFile('thumbnail')){
            $image = $request->file('thumbnail');
            $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $manager =  new ImageManager( new Driver());
                $manager->read($image)
                    ->resize(400, 600, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
                    ->crop(400, 600)
                    ->save(public_path('upload/product/'.$unique));

            $save_url = 'upload/product/'.$unique;
            $data->thumbnail = $save_url;

            // unlinking image 
            if(file_exists($oldImg)){
              unlink($oldImg);
            }          
         }

               // mullti image
              if($request->hasFile('multiimage')){
                        foreach( $request->file('multiimage') as $image){
                          
                              $unique = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                              $manager =  new ImageManager( new Driver());      
                              $manager->read($image)
    ->cover(1000, 1200)
    ->save(public_path('upload/multiImage/'.$unique), 80);
                              $save_url = 'upload/multiImage/'.$unique;       
                              $data_img = new MultiImage();
                              $data_img->product_id = $data->id;
                              $data_img->image = $save_url;
                              
                              $data_img->save();
                          } 
                            
              }                            
 

           //remove and unlinking multi image
            if($request->remove){              
               $images =  MultiImage::whereIn('id' , $request->remove )->get();

                foreach($images as $img){
                      if(file_exists(public_path($img->image))){
                          unlink(public_path($img->image));
                      }
                  }

               MultiImage::whereIn('id' , $request->remove )->delete();
              
            }
 

       $data->update();

         $notification = array(
            'alert-type' => 'success',
            'message'  => 'Product is updated'
         );

        return redirect()->route('product.show')->with($notification);   
         
 
   }


   public function ProductDetails($id){

       $data = Product::findOrFail($id);
       $multiImg = MultiImage::where('product_id' , $id )->get();
       return view('backend.product.details_product' , compact('data' , 'multiImg'));


   }

 public function ProductDelete($id){
     $data = Product::findOrFail($id);
     $oldImg = $data->thumbnail;
         $data->delete();
 
        //  unlinking 
         if(file_exists($oldImg)){
            unlink($oldImg);
         }


        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Product is deleted'
         );

        return redirect()->back()->with($notification);   
 }  


//  --------------------------  active and inactive------------------------- 
public function Switch($id){
  $data = Product::findOrFail($id);
  
  if($data->status == 'active'){
      $data->status = 'inactive';
      $data->update();

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Product is Inactive'
         );

        return redirect()->route('product.show')->with($notification);   

  }else{

      $data->status = 'active';
      $data->update();

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Product is Active'
         );

        return redirect()->route('product.show')->with($notification);   
  }

} 

}
