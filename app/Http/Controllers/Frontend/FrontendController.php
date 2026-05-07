<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Testimonial;
use App\Models\Review;
use App\Models\AttributeValue;
use App\Models\GeneralPagesContent;
use App\Models\Order;
use App\Models\ContactUs;
use App\Models\Faq;
use App\Models\BlogCategory;
use App\Models\BlogMultiImage;
use App\Models\Comment;
use App\Models\LikeOrDislike;
use App\Models\User;
use App\Notifications\ContactMessageNotification;

class FrontendController extends Controller
{

  
    public function HomePage(){

    // banner
        $banners  = Banner::orderBy('order' , 'ASC')->get();
     
      $baseProductQuery = Product::with('category')
       ->withAvg('reviews', 'review')
       ->withCount('reviews')
       ->where('status', 'active');

    


        $featuredByCategory = (clone $baseProductQuery)
    ->whereJsonContains('badges', 'featured')
    ->latest()
    ->with('category')
    ->get()
    ->groupBy('category_id')
    ->sortBy(function ($items) {
        return $items->first()->category->category_name;
    })
    ->map(fn ($items) => $items->take(6));


   
        $newArrivalByCategory = (clone $baseProductQuery)        
        ->latest()
        ->get()
        ->groupBy('category_id')
         ->sortBy(function ($items) {
        return $items->first()->category->category_name;
    })
        ->map(fn ($items) => $items->take(15));
        

         // post
         $posts =  BlogPost::withCount('comments')->latest()->limit(4)->get();

         // testimonaials
         $testimonials  =  Testimonial::latest()->limit(3)->get();
         
    
        return view('frontend.index' ,  compact( 'featuredByCategory' ,'newArrivalByCategory', 'banners' , 'posts' , 'testimonials'));  
    }


//    <-----------------details page ---------------------- 
public function DetailsPage($id , $slug){
    
    
    $product = Product::with([
            'category',
           'multiImage',
           'variations.variationValues.attributeValue.attribute',
        ])
        ->withCount('reviews')
        ->withAvg('reviews' , 'review')
        ->findOrFail($id);

        //popularity increment
        Product::where('id' , $id)->increment('popular');    

    $relatedProducts = Product::with('category')
    ->where('id', '!=', $product->id)
    ->where('category_id', $product->category_id)
    ->latest()
    ->limit(5)
    ->get();

    $prev = Product::where('id' , '<' , $id)
    ->orderBy('id', 'desc')
    ->select('id','name','slug')->first();
   
    $next = Product::where('id' , '>' , $id)
    ->orderBy('id', 'asc')
    ->select('id','name','slug')->first();



    // $reviews =  Review::where('product_id' , $product->id)->paginate(1);

    return view('frontend.details_page.product_details' , compact('product' , 'relatedProducts'  , 'prev', 'next'));
}



public function getVariation(Request $request){
    $product = Product::with([
        'variations.variationValues.attributeValue.attribute'
    ])->findOrFail($request->product_id);

    $selectedAttributes = $request->input('attributes', []);

    foreach ($product->variations as $variation) {

        $matched = true;

        foreach ($variation->variationValues as $variationVal) {

            $attr = $variationVal->attributeValue;
            // if (!$attr || !$attr->attribute) {
            //     $matched = false;
            //     break;
            // }

            $attrName = $attr->attribute->name;
            $attrId   = $attr->id;

            if (
                !isset($selectedAttributes[$attrName]) ||
                $selectedAttributes[$attrName] != $attrId
            ) {
                $matched = false;
                break;
            }
        }

        // ✅ MATCH FOUND
        if ($matched) {
            return response()->json([
                'success' => true,
                'variation_id' => $variation->id,
                'price' => $variation->price,
                'stock' => $variation->stock,               
            ]);
        }
    }

    // ❌ NO MATCH
    return response()->json([
        'success' => false,
        'message' => 'No matching variation found'
    ], 200);
}

// <------------------------ about us page--------------------------------------- 

 public function AboutUs(){    
    $data =  GeneralPagesContent::where('page_name' , 'about_us')->get();

     $banner_aboutus = null;
       foreach($data as $item){
        if($item->section == 'banner_for_aboutus'){
            $banner_aboutus = $item;            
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


       // testimonaials
   $testimonials  =  Testimonial::latest()->limit(3)->get();

   return view('frontend.pages.AboutUs' , 
   compact('data' , 'banner_aboutus' ,'our_vision' , 'our_mission'
       , 'who_we_are' , 'our_team_one' , 'our_team_two' , 'our_team_three' , 'testimonials' , 'our_owner'));    


 }

// <------------------------ contact us page--------------------------------------- 

 public function ContactUs(){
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

    return view('frontend.pages.contact_us' , compact('banner_for_contact' 
    , 'our_address' , 'our_phone' , 'our_email' , 
    'our_timing' , 'our_store_one' , 'our_store_two' , 'our_map'));   

 }



 public function ContactMessageStore(Request $request){

     $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'phone'   => 'nullable|string|max:20',
        'message' => 'required|string',
    ]);


         $data  = new ContactUs();
         $data->name = $request->name;
         $data->email = $request->email;
         $data->phone = $request->phone;
         $data->message = $request->message;
           $data->save();

        $admins = User::where('role' , 'admin')->get();
        foreach($admins as $admin){
            $admin->notify(new ContactMessageNotification($data));
        }   

        return redirect()->back()->with([
            'message' => 'Message sent successfully!',
            'alert-type' => 'success'
        ]);

    
 }


//  <----------------------------------search bar------------------------------------------
public function Searchbar(Request $request){

    $query = $request->get('query');
    $result = Product::where('name' , 'like' , "%{$query}%")->get();
    return response()->json($result);

}

 public function SearchView(Request $request){

    $search   = $request->q;
    $category = $request->category;
    $minPrice  = $request->min_price;   
    $maxPrice  = $request->max_price;
    $badges    = $request->badge; // NEW: badge filter
    

    $query = Product::
    withAvg('reviews', 'review')
    ->withCount('reviews')
    ->where('status', 'active');
    

    if($search){
        $query->where('name' , 'like' , "%{$search}%");
    }
        
    if($category){
        $query->where('category_id' , $category);
    }
        
    if($minPrice !== null){
        $query->where('price' , '>=' ,$minPrice);
    }

    if($maxPrice !==  null){
        $query->where('price', '<=', $maxPrice);
    }

 
 if (!empty($badges)) {
    $query->where(function ($q) use ($badges) {
        foreach ($badges as $badge) {
            $q->orWhereJsonContains('badges', $badge);
        }
    });
}


     

    $products = $query->latest()->paginate(5);
    $categories  =  Category::withCount('products')->orderBy('category_name')->get();

    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');
    

     $search_banner = GeneralPagesContent::where('page_name' , 'search')->where('section' , 'search_banner')->first();                   

    return view('frontend.search.search_view' , compact(
        'products' , 'search' , 'category','categories' , 'minPrice', 'maxPrice' , 'badges' , 'attributes' , 'search_banner'));
}


public function loadMore(Request $request){
    $search   = $request->q;
    $category = $request->category;
    $minPrice  = $request->min_price;   
    $maxPrice  = $request->max_price;
    $badges = $request->badge
    ? explode(',', $request->badge)
    : [];


    $query = Product::
    withAvg('reviews', 'review')
    ->withCount('reviews')
    ->where('status', 'active');

    

    if($search){
        $query->where('name' , 'like' , "%{$search}%");
    }
        
    if($category){
        $query->where('category_id' , $category);
    }
        
    if($minPrice !== null){
        $query->where('price' , '>=' ,$minPrice);
    }

    if($maxPrice !==  null){
        $query->where('price', '<=', $maxPrice);
    }

    if (!empty($badges)) {
    $query->where(function ($q) use ($badges) {
        foreach ($badges as $badge) {
            $q->orWhereJsonContains('badges', $badge);
        }
    });
} 


    $products = $query->latest()->paginate(4);

    
    $html = '';

    foreach ($products as $item) {
        $html .= view(
            'frontend.partials.product-card',
            compact('item')
        )->render();        
    }


      return $html;

}



// <-------- filetr with ajax 
public function ajaxSearch(Request $request){
    $search   = $request->q;
    

    if($search  || $request->type_p === 'product_page'){
            // for shop page    
       $product_shop = 'frontend.partials.product-card';            
    }else{                
          // for shop page    
       $product_shop = 'frontend.partials.product-shop';            
    }
    
     
    // the category we received as string  
    $category = $request->category;
    if(is_string($category)){
        $category = explode(',',$category);
    }


   $attributes = $request->input('attributes' , []);
      if (is_string($attributes)) {
        $attributes = explode(',', $attributes);
      }

    $minPrice  = $request->min_price;   
    $maxPrice  = $request->max_price;
    

    $badges = $request->badges
    ? explode(',', $request->badges)
    : [];

    $sort = $request->sort;

    $query = Product::
    withAvg('reviews', 'review')
    ->withCount('reviews')
    ->where('status', 'active');

    if($search){
        $query->where('name' , 'like' , "%{$search}%");
    }
        
    if (!empty($category)) {
        $query->whereIn('category_id', $category);
    }

    if($attributes){
        foreach ($attributes as $attr) {
            $query->whereHas('variations.variationValues.attributeValue', function($q) use ($attr) {
                $q->where('attribute_value_id', $attr);
            });
        }
    }

if ($minPrice !== null) {
    $query->where(function ($q) use ($minPrice) {

        // Case 1: discounted products
        $q->where(function ($q) use ($minPrice) {
            $q->whereNotNull('discount_price')
              ->where('discount_price', '>=', $minPrice);
        })

        // OR
        ->orWhere(function ($q) use ($minPrice) {
            $q->whereNull('discount_price')
              ->where('price', '>=', $minPrice);
        });

    });
}

    if($maxPrice !==  null){
        $query->where( function ($q) use ($maxPrice){

       // Case 1: discounted products
        $q->where(function ($q) use ($maxPrice) {
            $q->whereNotNull('discount_price')
              ->where('discount_price', '<=', $maxPrice);
        })

        // OR
        ->orWhere(function ($q) use ($maxPrice) {
            $q->whereNull('discount_price')
              ->where('price', '<=', $maxPrice);
        });


        });
    }

    if (!empty($badges)) {
    $query->where(function ($q) use ($badges) {
        foreach ($badges as $badge) {
            $q->orWhereJsonContains('badges', $badge);
        }
    });
  }
  
  
    if($sort === 'popular'){
        $query->orderby('popular' , 'desc');
    }elseif($sort === 'latest'){
        $query->orderby('id' , 'desc');
    }elseif($sort === 'oldest'){
        $query->orderby('id' , 'asc');
    }



    $totalCount = (clone $query)->count();
    

    if($search  || $request->type_p === 'product_page'){
            // for shop page    
          $products = $query->latest()->paginate(5);
    }else{                
          // for shop page    
          $products = $query->latest()->paginate(12);
    }

    // for shop page
    
    

    $html = '';
    foreach ($products as $item) {
        $html .= view(
            $product_shop,
            compact('item')
        )->render();        
    }


     return response()->json([
        'html'  => $html,
        'currentPage' => $products->currentPage(),
        'hasMorePages' => $products->hasMorePages(),
        'perPage'     => $products->perPage(),
        'total' => $totalCount
    ]);

}





// <------------------------------------- shop Page--------------------------------------------
public function Shop(){
   
    $products = Product::
    withAvg('reviews', 'review')
    ->withCount('reviews')
    ->where('status' , 'active')->latest()->paginate(12);

    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');
    
     $shop_banner = GeneralPagesContent::where('page_name' , 'shop')->where('section' , 'shop_banner')->first();            
   

   return view('frontend.shop.shop_view' , compact('products', 'categories' , 'attributes' , 'shop_banner'));
}




public function ShopView($name){

   if($name === 'featured' || $name === 'new' || $name === 'sale' ||  $name === 'limited_edition'){
    $products = Product::where('status' , 'active')->whereJsonContains('badges' , $name)->latest()->paginate(4);
   }else{
      $products = Product::where('status' , 'active')->latest()->paginate(4);
   }
    

    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');
    

   return view('frontend.shop.shop_view' , compact('products', 'categories' , 'attributes'));
}

 
// <---------------------------------------- category like shop page------------------------------ 
public function ShopCategory($name , $id){

      $products = Product::where('status' , 'active')->where('category_id' , $id )->latest()->paginate(2);
   
    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');

    $category_banner = GeneralPagesContent::where('page_name' , 'category')->where('section' , 'category_banner')->first();                   
       
    
   return view('frontend.shop.category_view' , compact('products', 'categories' , 'attributes' , 'category_banner' ));
}

// <------------------------------------------subcategoty page like shop  page------------------- 
public function ShopSubcategory($name , $id){

      $products = Product::where('status' , 'active')->where('subcategory_id' , $id )->latest()->paginate(2);
   
    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');
    
   $category_banner = GeneralPagesContent::where('page_name' , 'category')->where('section' , 'category_banner')->first();                   
   
   $subcategory_check = $name;

   return view('frontend.shop.category_view' , compact('products', 'categories' , 'attributes' , 'category_banner' , 'subcategory_check'));
}



// <------------------------------------------- blog ----------------------
public function Blog(){
                 $posts = BlogPost::with('blog')->withCount('comments')->latest()->paginate(10);
                 $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     
                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 

                 $blog_banner = GeneralPagesContent::where('page_name' , 'blog')->where('section' , 'blog_banner')->first();            

                
                 return view('frontend.blog.blog' , compact('posts' , 'blogcat' , 'most_popular' ,'featured' , 'blog_banner'));
    }


public function CategoryBlog(Request $request , $name , $id){

               $posts = BlogPost::with('blog')->withCount('comments')->where('blog_category_id' , $id)->latest()->paginate(6);
               $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     
                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 

                 $blog_banner = GeneralPagesContent::where('page_name' , 'blog')->where('section' , 'blog_banner')->first();            
             return view('frontend.blog.category_blog' , compact('posts' , 'blogcat' , 'most_popular' , 'featured' , 'blog_banner'));
}    

public function CustomBlog(Request $request , $name){

               if($name === 'popular'){
                 $posts = BlogPost::with('blog')->withCount('comments')->orderBy('most_popular' , 'DESC')->latest()->paginate(6);
               }
               if($name === 'featured'){
                  $posts = BlogPost::with('blog')->withCount('comments')->where('featured' , 1 )->latest()->paginate(6);
               }
               
               $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     
                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 

                 $blog_banner = GeneralPagesContent::where('page_name' , 'blog')->where('section' , 'blog_banner')->first();            
             return view('frontend.blog.custom_blog' , compact('posts' ,'name', 'blogcat' , 'most_popular' , 'featured' , 'blog_banner'));
}    




public function search(Request $request){
    $query = $request->q;

    $posts = BlogPost::withCount('comments')->when($query, function ($q) use ($query) {
            $q->where('post_title', 'LIKE', "%{$query}%")
              ->orWhere('description', 'LIKE', "%{$query}%");
        })
        ->latest()
        ->paginate(6);

                 $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     
                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
$blog_banner = GeneralPagesContent::where('page_name' , 'blog')->where('section' , 'blog_banner')->first();            

    return view('frontend.blog.search_view', compact('posts', 'query' , 'blogcat' , 'most_popular' , 'featured' , 'blog_banner'));
}




public function BlogAuthor($name,$id){
                 $posts = BlogPost::with('blog')->withCount('comments')->where('user_id' , $id)->latest()->paginate(6);
                 $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     
                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 

                $blog_banner = GeneralPagesContent::where('page_name' , 'blog')->where('section' , 'blog_banner')->first();            
    // Now you have $id
    $author = User::select('id', 'name')->findOrFail($id);


                 return view('frontend.blog.blog' , compact('posts' , 'blogcat' , 'most_popular' ,'featured' , 'blog_banner' , 'author'));
}


    public function BlogDetails($slug ,$id){
                
                 $multiImg = BlogMultiImage::where('blog_id' , $id )->limit(3)->get();
                 $post = BlogPost::with('user')->where('id', $id)->firstOrFail();                 
                 $post->increment('most_popular');            
                 

                 $most_popular  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $featured  = BlogPost::orderBy('most_popular' , 'DESC')->limit(5)->get(); 
                 $blogcat  = BlogCategory::latest()->withCount('posts')->limit(10)->get();                                     

                 $cat_id = $post->blog_category_id; 
                 $related_post = BlogPost::where('blog_category_id', $cat_id)
                    ->where('id', '!=', $id)
                    ->latest()
                    ->take(3)
                    ->get();
                  
                $comments =  Comment::with('user')->where('blog_id', $id)->latest()->paginate(3);    
                $comments_total = $comments->total();


                    // Next blog by ID
                    $nextBlog = BlogPost::where('id', '>', $id)->orderBy('id', 'asc')->first();

                    // Previous blog by ID
                    $prevBlog = BlogPost::where('id', '<', $id)->orderBy('id', 'desc')->first();
                    
                 return view('frontend.blog.blog_details' , compact('post' , 'blogcat' , 'most_popular' 
                 , 'multiImg' , 'featured' , 'related_post' , 'comments' , 'comments_total' , 'nextBlog' , 'prevBlog'));                 
    }



    public function CommentLoadMore(Request $request){
                 $id = $request->get('post_id');
                 
                $comments =  Comment::with('user')->where('blog_id', $id)->latest()->paginate(5)
                ->through( function ($comment){
                    return [
                         'id' => $comment->id,
                        'name' => $comment->user->name,
                        'image' => $comment->user->image,
                        'comment' => $comment->comment,
                        'created_at' => $comment->created_at->format('d M Y'),
                    ];
                });    
                
                return response()->json([
                    'comments' => $comments
                ]);

    }



    public function CommentSave(Request $request){                                
             $data = new Comment();
             $data->user_id = auth()->id();
             $data->blog_id = $request->blog_id;
             $data->comment = $request->comment;
                                      
             $data->save();

             $user = auth()->user();
             $created_at  = $data->created_at->format('d M Y');
             return response()->json([
                'comment' => $data,
                'user'  => $user,
                'created_at' => $created_at
             ]);
        }





// <--------------------------------------------- review-------------------------------------------------- 

public function ReviewSave(Request $request){
      $data = new Review();
      
      if(!auth()->id()){
        return response()->json('please login first');
      }

      $data->user_id = auth()->id();
      $data->product_id = $request->product_id;
      $data->review = $request->rating;
      $data->content = $request->review_text;
      


       $data->save();

    // ✅ reload SAME review with user relation
      $data->load('user')
     ->loadCount(['checkedlike', 'checkeddislike']);


    // ✅ format single model (NO map)
    $review = [
        'id'         => $data->id,
        'content'    => $data->content,
        'rating'     => $data->review,
        'user'       => $data->user,
        'created_at' => $data->created_at->diffForHumans(),
        'checkedlike'   =>   $data->checkedlike_count,
        'checkeddislike' =>  $data->checkeddislike_count

    ];
    
    return response()->json([
           'review' => $review 
       ]);

}



public function ReviewShow(Request $request , $id){

    $reviews = Review::with('user')
    ->withCount([ 'checkedlike' , 'checkeddislike'])
    ->where('product_id' ,  $id)
    ->where('status' , 1)
    ->latest()->paginate(1)
    ->through(function($review){
        return[
             'id' => $review->id,
             'content' => $review->content,
             'rating' => $review->review,
             'user' =>$review->user,

             'checkedlike' => $review->checkedlike_count,
             'checkeddislike' => $review->checkeddislike_count,
             'created_at' => $review->created_at->diffForHumans(),
        ];
    });
     
    return response()->json([
           'reviews' => $reviews,
           'has_more_pages' => $reviews->hasMorePages(),
           'current_page' => $reviews->currentPage()
       ]);
}



//like dislike
public function LikeOrDislike($variable,$id){
    $user =  auth()->user();

    if(!$user){
        return response()->json([
            'status' => 'login'
        ]);
    };


    // updating like on frontend
         $review = new Review();



    //i want to user can do one like or dislike for  one review
    //user can do once    
     $data = new LikeOrDislike();
     $present =  $data->where('review_id' , $id)->where('user_id', $user->id)->first();

     // update from like to dislike
     if($present){
        if($variable === 'helpful'){
                           if($present->like !== null && $present->dislike === null){
                                  return response()->json([
                                        'status' => 'exists',
                                    ]);                
                           }else{
                                  
                                    $present->like = 1;
                                    $present->dislike = null;
                                    $present->save();
                           }                        
        }

        
        if($variable === 'unhelpful'){
                            if($present->dislike !== null && $present->ike === null){
                                  return response()->json([
                                        'status' => 'exists',
                                    ]);                
                           }else{
                                  
                                    $present->dislike = 1;
                                    $present->like = null;
                                    $present->save();
                           }           
        }         




 
 
 
        // updating like on frontend
         $review = $review->withCount([ 'checkedlike' , 'checkeddislike'])
        ->where('id' , $id)->first();

                       
        return response()->json([
        'status' => 'changed',
        'checkedlike_count' => $review->checkedlike_count,
        'checkeddislike_count' => $review->checkeddislike_count
        ]);

     }




     $data->review_id = $id;
     $data->user_id = $user->id;
     if($variable === 'helpful'){
        $data->like = 1;
    }
    if($variable === 'unhelpful'){
        $data->dislike =  1;
    }
    $data->save();


    
        // updating like on frontend
        // updating like on frontend
         $review = $review->withCount([ 'checkedlike' , 'checkeddislike'])
        ->where('id' , $id)->first();

    return response()->json([
        'status' => 'added',
        'checkedlike_count' => $review->checkedlike_count,
        'checkeddislike_count' => $review->checkeddislike_count
    ]);

}






public function ReviewAjaxLoad(Request $request){
      $product_id  =  $request->get('product_id');

    $reviews = Review::with('user')
    ->where('product_id' , $request->product_id)
    ->where('status' , 1)
    ->withCount([ 'checkedlike' , 'checkeddislike']) 
    ->latest()->paginate(1)
    ->through(function($review){
        return[
             'id' => $review->id,
             'content' => $review->content,
             'rating' => $review->review,
             'user' =>$review->user,
             'checkedlike' => $review->checkedlike_count,
             'checkeddislike' => $review->checkeddislike_count,
             'created_at' => $review->created_at->diffForHumans(),
   
        ];
    });
     
    return response()->json([
           'reviews' => $reviews,
           'has_more_pages' => $reviews->hasMorePages(),
           'current_page' => $reviews->currentPage()
       ]);

}




// <----------------------------------------- faq page-------------------------------------------------- 

public function FAQ(){
    $faqs = Faq::latest()->get()->groupBy('section');
       return view('frontend.pages.faq' , compact('faqs')); 
}



// <-------------------------------------------- testimonials page-------------------------------------------- 

public function Testimonials(){
       $reviews = Review::with('user')->where('status',1)->latest()->paginate(15);
       $testimonial_banner = GeneralPagesContent::where('page_name' , 'testimonial')->where('section' , 'testimonial_banner')->first();                   

       return view('frontend.pages.testimonials' , compact('reviews' , 'testimonial_banner')); 
}



// <------------------------------------------------ product like shop page--------------------------------------- 
public function ProductView(){

      $baseProductQuery = Product::with('category')
       ->withAvg('reviews', 'review')
       ->withCount('reviews')
       ->where('status', 'active');

    


        $featured = (clone $baseProductQuery)
        ->whereJsonContains('badges', 'featured')
        ->latest()
        ->paginate(5);
 
        $sale = (clone $baseProductQuery)
        ->whereJsonContains('badges', 'sale')
        ->latest()
        ->paginate(5);
 

        $newArrival = (clone $baseProductQuery)
         ->latest()
        ->paginate(5);
        



    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $attributes  =  AttributeValue::with('attribute')
            ->get()
            ->groupBy('attribute_id');
    
     $shop_banner = GeneralPagesContent::where('page_name' , 'shop')->where('section' , 'shop_banner')->first();            
   

   return view('frontend.shop.product_view' , compact('featured', 'sale', 'newArrival' ,'categories' , 'attributes' , 'shop_banner'));

}



// <------------------------------------------ category page for all categories------------------------------------------ 

public function CategoriesView(){
    $categories  =  Category::withCount('products')->orderBy('category_name')->get();
    $subcategories  = Subcategory::with('category')
    ->withCount('products')
    ->orderBy('category_id')    
    ->get()
    ->groupBy('category_id');

     $product_category_banner = GeneralPagesContent::where('page_name' , 'product_category')->where('section' , 'product_category_banner')->first();            

    return view('frontend.category.show_all_categories' , compact('categories' , 'subcategories' , 'product_category_banner'));
}






}


