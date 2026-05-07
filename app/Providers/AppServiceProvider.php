<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Product;
use App\Models\Pages;
use App\Models\CartItem;
use App\Models\GeneralPagesContent;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {


        

        view::composer('frontend.body.header' , function($view){
                $categories = Category::with('subcategories')->limit(2)->get();

                 $featured = Product::where('status', 'active')
                ->whereJsonContains('badges', 'featured')
                ->latest()
                ->limit(6)
                ->get();

                 $new = Product::where('status', 'active')                
                ->latest()
                ->limit(6)
                ->get();

                 $sale = Product::where('status', 'active')
                ->whereJsonContains('badges', 'sale')
                ->latest()
                ->limit(6)
                ->get();


                // $cartItems = CartItem::where();
                // $count = $cartItems->count();

     
                $view->with([
                    'categories' =>  $categories,
                     'featured'  => $featured,
                     'new'  => $new,
                     'sale'  => $sale

                    ]);   
        });


        view::composer('frontend.body.mobile_menu' , function($view){
                $categories = Category::with('subcategories')->limit(2)->get();

                $data = Pages::first();

                 $featured = Product::where('status', 'active')
                ->whereJsonContains('badges', 'featured')
                ->latest()
                ->limit(6)
                ->get();

                 $new = Product::where('status', 'active')                
                ->latest()
                ->limit(6)
                ->get();

                 $sale = Product::where('status', 'active')
                ->whereJsonContains('badges', 'sale')
                ->latest()
                ->limit(6)
                ->get();

                    $cartItems = CartItem::get();
                    $count = $cartItems->count();

     
                $view->with([
                    'data'   => $data,
                    'categories' =>  $categories,
                     'featured'  => $featured,
                     'new'  => $new,
                     'sale'  => $sale,
                     'count' => $count
                    ]);   
        });


        View::composer('frontend.body.popup' , function($view){
            $data =  GeneralPagesContent::where('page_name' , 'popup')->first();
            $logo = Pages::first();
            $view->with([
                   'data' => $data,
                   'logo' => $logo   
            ]);
        });



        View::composer('frontend.body.footer' , function($view){
            $footer_infos = GeneralPagesContent::where('page_name', 'home')
                ->whereIn('section', [
                    'about',
                    'useful_link',
                    'customer_service',
                    'myaccount',
                ])
                ->latest()                
                ->get();

             

             

                $view->with([
                    'footer_infos' =>  $footer_infos
                    ]);   

        });
    }
}
