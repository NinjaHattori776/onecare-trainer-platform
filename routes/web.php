<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('homepage.homepage');
});



Route::view("homepage",'homepage.homepage');

Route::view("contact",'contactus.contact');

Route::view("trainer_register",'trainerf.trainer');

Route::view("welcomeback",'welcomebackf.welcomeback');

Route::view("trainerservices",'pages.trainerservices');

Route::view("whoweare",'pages.blog');

Route::view("trainerpage",'pages.about');

Route::view("booking",'booking-panel.booking-panel');

Route::view("choose",'choose.choose');

Route::view("clientregister",'clientregister.clientregister');





// admin routes



Route::view('customer-dashboard','customer.customer-dashboard');
Route::view('customer-invoice','customer.customer-invoice');
Route::view('customer-list','customer.customer-list');
Route::view('customer-profile','customer.customer-profile');
Route::view('customer-review','customer.customer-review');


Route::view('trainer-appointment','trainer.trainer-appointment');
Route::view('trainer-chat','trainer.trainer-chat');
Route::view('trainer-dashboard','trainer.trainer-dashboard');
Route::view('trainer-messages','trainer.trainer-messages');
Route::view('trainer-profile-setting','trainer.trainer-profile-setting');
Route::view('trainer-profile','trainer.trainer-profile');
Route::view('trainer-schedule','trainer.trainer-schedule');
Route::view('trainer-team-one','trainer.trainer-team-one');
Route::view('trainer-team-three','trainer.trainer-team-three');
Route::view('trainer-team-two','trainer.trainer-team-two');


Route::view('add-trainer','admin.add-trainer');
Route::view('appointment','admin.appointment');
Route::view('blog-detail','admin.blog-detail');
Route::view('blogs','admin.blogs');
Route::view('calendar','admin.calendar');
Route::view('chat','admin.chat');
Route::view('checkout','admin.checkout');
Route::view('components','admin.components');
Route::view('trainers','admin.trainer');
Route::view('dr-profile','admin.dr-profile');


Route::view('email','admin.email');
Route::view('error','admin.error');
Route::view('faqs','admin.faqs');
Route::view('forgot-password','admin.forgot-password');
Route::view('calendar','admin.calendar');
Route::view('index','admin.index');
Route::view('invoice-list','admin.invoice-list');
Route::view('invoice','admin.invoice');
Route::view('lock-screen','admin.lock-screen');
Route::view('login','admin.login');

Route::view('customers','admin.customer');
Route::view('privacy','admin.privacy');
Route::view('product-detail','admin.product-detail');
Route::view('shop','admin.shop');
Route::view('shopcart','admin.shopcart');
Route::view('signup','admin.signup');
Route::view('terms','admin.terms');
Route::view('thankyou','admin.thankyou');


// Route for fetch data for search
Route::post('searchs',[MainController::class, 'index']);
Route::view("searchbar",'searchfilter.searchbar');
Route::view("notfound",'searchfilter.recordnotfound');
Route::post('sort',[MainController::class, 'sort']);
// Register Users
Route::post('register_trainer',[MainController::class, 'register_trainer']);
Route::post('register_client',[MainController::class, 'register_client']);
// Login Users
Route::post('login',[MainController::class, 'loginUser']);







