<?php

use App\Http\Controllers\VendorController;
use App\Models\Vendor;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource("vendor", VendorController::class);
// Route:: get('/vendor', function(){
//     return Vendor::get();
// });
