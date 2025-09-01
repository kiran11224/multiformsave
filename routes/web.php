<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserForm;


Route::get('/',[UserForm::class ,'index'])->name('index');
Route::post('/step1',[UserForm::class , 'poststep1'])->name('form1');

Route::get('/step2',[UserForm::class , 'step2'])->name('step2');
Route::post('/step2',[UserForm::class , 'poststep2'])->name('form2');
 
Route::get('/step3',[UserForm::class , 'step3'])->name('step3');
Route::post('/step3',[UserForm::class , 'poststep3'])->name('form3');

Route::get('/step4',[UserForm::class , 'step4'])->name('step4');
Route::post('/step4',[UserForm::class , 'poststep4'])->name('form4');
?>