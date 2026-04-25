<?php

use App\Http\Controllers\ExcelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix("excel")->controller(ExcelController::class)->group(function(){
    Route::view("/1","Excel.home");
    Route::get("/getData","index");
    Route::get("/data","create");

});
