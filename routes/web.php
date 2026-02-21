<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\CommunitiesController;

Route::get('/tag', [TagController::class,'index']);
Route::get('/gallery_image', [GalleryImageController::class,'index']);
Route::get('/gallery', [GalleryController::class,'index']);
Route::get('/communities', [CommunitiesController::class,'index']);
Route::get('/activities', [ActivitiesController::class,'index']);