<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'App\Http\Controllers\Api', 'middleware' => []], function () {
    
    Route::group(['namespace' => 'Blogs', 'prefix' => 'blogs'], function () {
        /**
         * List of categories
         */
        Route::resource('categories', 'CategoriesApiController');
            // Route::patch('categories/{category}/status', 'BlogsCategoriesApiController@updateStatus');
        
        /**
         * List of news
         */
        Route::resource('news', 'NewsApiController');
        Route::patch('news/{news}/status', 'NewsApiController@updateStatus');
    });
});