<?php

use App\Http\Controllers\auth\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PredictionsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\auth\RegisterController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\settingController;
use App\Http\Controllers\SchoolManagement;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('login',[LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('Admin',[AdminController::class, 'Admin'])->name('Admin');

Route::view('/', 'home');
Route::get('homepage',function(){
    return view('homepage');
})->middleware('auth')->name('homepage');

Route::middleware(['auth'])->group(function () {
Route::get('dashboard-analysis',[StudentController::class, 'dashboard'])->name('dashboard-analysis');
Route::get('reports',[settingController::class, 'reports'])->name('reports');
Route::get('settings',[settingController::class, 'settings'])->name('settings');
Route::get('studentEdit',[RegisterController::class, 'editStudent'])->name('studentEdit');
Route::get('edit/{id}',[RegisterController::class, 'edit'])->name('edit');

Route::get('predictions',[StudentController::class, 'getPredictions'])->name('predictions');
Route::get('form_1_profile',[PredictionsController::class, 'form1Edit'])->name('form_1_profile');

Route::get('form_1',[ClassController::class,'form1'])->name('form_1');
Route::get('form_2',[ClassController::class,'form2'])->name('form_2');
Route::get('form_3',[ClassController::class,'form3'])->name('form_3');
Route::get('form_4',[ClassController::class,'form4'])->name('form_4');
Route::get('form_1_students/{candidate_no}',[ClassController::class,'view_form1'])->name('form_1_students');


Route::get('view_form1',[ClassController::class,'form_1_students'])->name('view_form1');
Route::get('view_form2',[ClassController::class,'form_2_students'])->name('view_form2');
Route::get('view_form3',[ClassController::class,'form_3_students'])->name('view_form3');
Route::get('view_form4',[ClassController::class,'form_4_students'])->name('view_form4');

Route::get('edit_form1/{id}',[ClassController::class,'edit_form1'])->name('edit_form1');
Route::get('edit_form4/{id}',[ClassController::class,'edit_form4'])->name('edit_form4');
Route::get('edit_form3/{id}',[ClassController::class,'edit_form3'])->name('edit_form3');
Route::get('edit_form2/{id}',[ClassController::class,'edit_form2'])->name('edit_form2');

Route::get('view_form1/{candidate_no}',[ClassController::class,'view_form1'])->name('student_profile');
Route::get('view_form2/{candidate_no}',[ClassController::class,'view_form2'])->name('view_form_2');
Route::get('view_form3/{candidate_no}',[ClassController::class,'view_form3'])->where('candidate_no', '.*')->name('view_form_3');
Route::get('view_form4/{candidate_no}',[ClassController::class,'view_form4'])->name('view_form_4');

Route::get('delete_form1/{id}',[ClassController::class,'delete_form1']);
Route::get('delete_form2/{id}',[ClassController::class,'delete_form2']);
Route::get('delete_form3/{id}',[ClassController::class,'delete_form3']);
Route::get('delete_form4/{id}',[ClassController::class,'delete_form4']);

Route::get('admin-dashboard',[AdminController::class, 'dashboard'])->name('admin-dashboard');

Route::get('upload',[AdminController::class, 'upload'])->name('upload');
Route::get('upload_2',[AdminController::class, 'upload_2'])->name('upload_2');
Route::get('upload_3',[AdminController::class, 'upload_3'])->name('upload_3');
Route::get('upload_4',[AdminController::class, 'upload_4'])->name('upload_4');
Route::get('/student/{candidate_no}', [PredictionsController::class, 'student'])
     ->where('candidate_no', '.*') // Accept all characters
     ->name('student_profile');
Route::get('/form_2/{candidate_no}', [PredictionsController::class, 'form_2'])
     ->where('candidate_no', '.*')
     ->name('student_profile2');
Route::get('/form_3/{candidate_no}', [PredictionsController::class, 'form_3'])
     ->where('candidate_no', '.*') // Accept all characters
     ->name('student_profile3');
Route::get('/form_4/{candidate_no}', [PredictionsController::class, 'form_4'])
     ->where('candidate_no', '.*') // Accept all characters
     ->name('student_profile4');

Route::get('form_1_profile/{prediction}', [PredictionsController::class, 'form1Edit'])->name('form_1_profile');

Route::get('form_1_id', [PredictionsController::class, 'form_1_id'])->name('form_1_id');

Route::get('form_2_id', [PredictionsController::class, 'form_2_id'])->name('form_2_id');
Route::get('form_3_id', [PredictionsController::class, 'form_3_id'])->name('form_3_id');

Route::get('select',[PredictionsController::class,'select'])->name('select');
Route::get('form_4_id', [PredictionsController::class, 'form_4_id'])->name('form_4_id');


});
Route::get('register',[RegisterController::class, 'showRegistrationForm'])->name('register');

Route::post('form_1_profile',[PredictionsController::class, 'store'])->name('form_1_profile');



Route::post('form_1',[ClassController::class,'store_1']);
Route::post('form_2',[ClassController::class,'store_2']);
Route::post('form_3',[ClassController::class,'store_3']);
Route::post('form_4',[ClassController::class,'store_4']);

Route::get('comments',[CommentController::class,'index'])->name('comments');
Route::post('comments',[CommentController::class,'comments']);

Route::post('edit_form1/{id}',[ClassController::class,'update_1']);
Route::post('edit_form2/{id}',[ClassController::class,'update_2']);
Route::post('edit_form3/{id}',[ClassController::class,'update_3']);
Route::post('edit_form4/{id}',[ClassController::class,'update_4']);


Route::post('upload_2',[AdminController::class, 'store_2']);
Route::post('upload_3',[AdminController::class, 'store_3']);
Route::post('upload_4',[AdminController::class, 'store_4']);
Route::post('upload',[AdminController::class, 'store']);
Route::get('store-data',[AdminController::class, 'upload_csv'])->name('store-data');


Route::post('register',[RegisterController::class, 'store']);
Route::post('edit/{id}',[RegisterController::class, 'update']);

#Route::get('/search', [RegisterController::class, 'search'])->name('search');
Route::post('form_1_id', [PredictionsController::class, 'store'])->name('form_1_id');


Route::post('form_2_id', [PredictionsController::class, 'store_2'])->name('form_2_id');


Route::post('form_3_id', [PredictionsController::class, 'store_3']);


Route::post('form_4_id', [PredictionsController::class, 'store_4']);
Route::get('popup',[settingController::class,'popup'])->name('popup');


Route::post('store',[settingController::class,'store'])->name('store')->where('role','admin');
Route::post('update',[settingController::class,'update'])->name('update')->where('role','admin');

Route::get('reports',[settingController::class,'report'])->name('reports');


Route::get('/edit/{id}/edit', [settingController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [settingController::class, 'update'])->name('update');


Route::get('logins',function(){
    $user=User::with(['login'])->get();
});


Route::get('AtRiskStudent',[settingController::class,'AtRiskStudent'])->name('AtRiskStudent');


Route::get('atRisk',[settingController::class,'atRisk'])->name('atRisk');
Route::get('high_score_students',[settingController::class,'high_score_students'])->name('high_score_students');





Route::get('/send-message', function () {
    event(new \App\Events\MessageSent('Hello, Pusher!'));
    return 'Message sent!';
});

use App\Http\Controllers\FeedbackController;

Route::get('/feedback', [FeedbackController::class, 'showForm'])->name('feedback.form');
Route::post('/feedback', [FeedbackController::class, 'submitFeedback'])->name('feedback.submit');



use App\Http\Controllers\MessageController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/messages', [MessageController::class, 'store']);
});


//School management routes
Route::get('STMS',[SchoolManagement::class,'index'])->name('STMS');
