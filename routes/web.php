<?php

use App\Http\Controllers\Admin\AddUser;
use App\Http\Controllers\Admin\CoursesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\QuestionsController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\Trackcontroller;
use App\Http\Controllers\Admin\UserRequest;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\AllCoursesController;
use App\Http\Controllers\ResetPassword;
use App\Http\Middleware\owner;

use App\Http\Controllers\ChangePassword;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MycoursesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController as ControllersQuizController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TrackControllers as ControllersTrackController;
use App\Http\Controllers\UserProfileController as ControllersUserProfileController;
use App\Models\Quesions;

Route::get('/', function () {
    return view('welcome');
});

// Socialite package routes

Route::get('login/{provider}', [LoginController::class, 'redirectToProvider'])
    ->middleware('guest')
    ->name('social.redirect');

Route::get('login/{provider}/callback', [LoginController::class, 'handleProviderCallback'])
    ->middleware('guest')
    ->name('social.callback');


Route::get('/register', [RegisterController::class, 'create'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest')->name('register.perform');
Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');
Route::get('/reset-password', [ResetPassword::class, 'show'])->middleware('guest')->name('reset-password');
Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('guest')->name('reset.perform');
Route::get('/change-password', [ChangePassword::class, 'show'])->middleware('guest')->name('change-password');
Route::post('/change-password', [ChangePassword::class, 'update'])->middleware('guest')->name('change.perform');

Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware('auth');
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');


Route::group(['middleware' => 'auth'], function () {

   
    Route::get('/contact',[AllCoursesController::class, 'index']) ->name('allcourses');

    
    Route::get('/search',[SearchController::class,'index'])->name('search');
    
    Route::get('/profile2',[ProfileController::class,'index'])->name('profile.index');
    Route::post('/profile2',[ProfileController::class,'update'])->name('profile.edit');
    Route::post('/profile2/upload',[ProfileController::class,'update'])->name('profile.upload');




    Route::get('/virtual-reality', [PageController::class, 'vr'])->name('virtual-reality');
    Route::get('/rtl', [PageController::class, 'rtl'])->name('rtl');
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::get('/user-management', [UserProfileController::class, 'showusermanagement'])->name('profile2');
    Route::get('/profile-static', [PageController::class, 'profile'])->name('profile-static');
    Route::get('/sign-in-static', [PageController::class, 'signin'])->name('sign-in-static');
    Route::get('/sign-up-static', [PageController::class, 'signup'])->name('sign-up-static');



    //admins
    Route::middleware('owner')->group(function(){
    Route::get('/admin/create', [AddUser::class, 'createadmin'])->name('admin.create');
	Route::get('/admin/index',[AddUser::class,'index'])->name('admin.index');
    Route::post('/admins', [AddUser::class, 'store'])->name('admin.store');
    Route::get('/admins/{id}/edit', [AddUser::class, 'FindId'])->name('admin.edit');
    Route::put('/admins/{id}', [AddUser::class, 'update'])->name('admin.update');
    Route::delete('/admins/{id}', [AddUser::class, 'destroy'])->name('admin.destroy');



    // ✅ المستخدمين — قبل /{page}
    Route::get('/users/create', [UserProfileController::class, 'createuser'])->name('users.create');
	Route::get('/users/index',[UserProfileController::class,'index'])->name('users.index');
    Route::post('/users', [UserProfileController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserProfileController::class, 'FindId'])->name('users.edit');
    Route::put('/users/{id}', [UserProfileController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserProfileController::class, 'destroy'])->name('delete-user');

    // Tracks 

    Route::post('/tracks/store', [Trackcontroller::class, 'store'])->name('tracks.store');
	Route::get('/tracks/index',[Trackcontroller::class,'index'])->name('tracks.index');
	Route::get('/tracks/{id}/edit',[Trackcontroller::class,'FindId'])->name('tracks.edit');
    Route::put('/tracks/{id}',[Trackcontroller::class,'update'])->name('tracks.update');
    Route::delete('/tracks/{id}/destroy',[Trackcontroller::class,'destroy'])->name('tracks.destroy');
    Route::get('/tracks/{name}',[ControllersTrackController::class,'index'])->name('tracks');
    Route::get('/tracks/{track:name}', [ControllersTrackController::class, 'indexs'])->name('tracks.indexs');


    // Courses                                                                       
    Route::get('/Course/create', [CoursesController::class, 'create'])->name('courses.create');
    Route::get('/Course/show/{course}', [CoursesController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/videos/create', [CoursesController::class, 'createvideo'])->name('courses.createvideo');
    Route::get('/courses/{course}/quizzes/create', [CoursesController::class, 'createquiz'])->name('courses.createquiz');
    Route::post('/Course/store', [CoursesController::class, 'store'])->name('courses.store');
	Route::get('/Course/index',[CoursesController::class,'index'])->name('courses.index');
	Route::get('/Course/{course}/edit',[CoursesController::class,'edit'])->name('courses.edit');
    Route::patch('/Course/{course}',[CoursesController::class,'update'])->name('courses.update'); 
    Route::delete('/Course/{course}/destroy',[CoursesController::class,'destroy'])->name('courses.destroy');
    Route::get('/mycourses', [MycoursesController::class,'index'])->name('mycourse.index');
    Route::get('/courses/{slug}',[CourseController::class,'index'])->name('slug.index');
    Route::post('/course/{slug}/enroller',[CourseController::class,'enroller'])->name('slug.enroller');
    Route::get('/courses/{slug}/quizzes/{quiz}', [ControllersQuizController::class, 'index'])->name('quizzes.createquiz');
    Route::post('/courses/{slug}/quizzes/{quiz}/submit', [ControllersQuizController::class, 'sumbit']) ->name('quizzes.submit');
    Route::get('/allcourses',[AllCoursesController::class, 'index']) ->name('allcourses');


    // Videos         /courses/{{ $video->course->id }}                                                              
    Route::get('/Videos/create', [VideoController::class, 'create'])->name('videos.create');
    Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
    Route::post('/Videos/store', [VideoController::class, 'store'])->name('videos.store');
	Route::get('/Videos/index',[VideoController::class,'index'])->name('videos.index');
	Route::get('/Videos/{video}/edit',[VideoController::class,'edit'])->name('videos.edit');
    Route::patch('/Videos/{video}',[VideoController::class,'update'])->name('videos.update');
    Route::delete('/Videos/{video}/destroy',[VideoController::class,'destroy'])->name('videos.destroy');

    // Quizzes               /admin/quizzes/{{$quiz->id}}/questions/create                                           
	Route::get('/Quizzes/index',[QuizController::class,'index'])->name('quizzes.index');
    Route::get('/Quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::get('/Quizzes/show/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/Quizzes/store', [QuizController::class, 'store'])->name('quizzes.store');
	Route::get('/Quizzes/{quiz}/edit',[QuizController::class,'edit'])->name('quizzes.edit');
    Route::patch('/Quizzes/{quiz}',[QuizController::class,'update'])->name('quizzes.update');
    Route::delete('/Quizzes/{quiz}/destroy',[QuizController::class,'destroy'])->name('quizzes.destroy');
    Route::get('/course/quizzes/{quiz}/questions/create', [QuestionsController::class, 'createquestions'])->name('quizzes.createquestion');

     // Questions                                                                       
    Route::get('/Questions/create', [QuestionsController::class, 'create'])->name('questions.create');
    Route::get('/Questions/show', [QuestionsController::class, 'show'])->name('questions.show');
    Route::post('/Questions/store', [QuestionsController::class, 'store'])->name('questions.store');
	Route::get('/Questions/index',[QuestionsController::class,'index'])->name('questions.index');
	Route::get('/Questions/{question}/edit',[QuestionsController::class,'edit'])->name('questions.edit');
    Route::patch('/Questions/{question}',[QuestionsController::class,'update'])->name('questions.update');
    Route::delete('/Questions/{question}/destroy',[QuestionsController::class,'destroy'])->name('questions.destroy');
  

});




    // ✅ /{page} دايماً آخر شي
    Route::get('/{page}', [PageController::class, 'index'])->name('page');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});