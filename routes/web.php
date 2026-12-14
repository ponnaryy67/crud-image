<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::prefix("products")
    ->name('products.')
    ->controller(ProductController::class)
    ->group(function () {

        // index
        Route::get('/', 'index')->name('index');

        // show
        Route::get('/show/{id}', 'show')->name('show');

        // create
        Route::get('/create', 'create')->name('create');

        // store
        Route::post('/store', 'store')->name('store');

        // edit
        Route::get('/edit/{id}', 'edit')->name('edit');

        // update
        Route::put('/update/{id}', 'update')->name('update');

        // delete (confirmation page)
        Route::get('/delete/{id}', 'delete')->name('delete');

        // destroy (actually deletes)
        Route::delete('/delete/{id}', 'destroy')->name('destroy');

    });


    