<?php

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
    return view('welcome');
});

Route::get('/teachers', 'TeacherController@index')->middleware('auth:api');
Route::post('/teachers', 'TeacherController@store')->middleware('auth:api');
Route::get('/teachers/{teachers}', 'TeacherController@show')->middleware('auth:api');
Route::put('/teachers/{teachers}', 'TeacherController@update')->middleware('auth:api');
Route::patch('/teachers/{teachers}', 'TeacherController@update')->middleware('auth:api');
Route::delete('/teachers/{teachers}', 'TeacherController@destroy')->middleware('auth:api');

Route::get('/students', 'StudentController@index')->middleware('auth:api');
Route::post('/students', 'StudentController@store')->middleware('auth:api');
Route::get('/students/{students}', 'StudentController@show')->middleware('auth:api');
Route::put('/students/{students}', 'StudentController@update')->middleware('auth:api');
Route::patch('/students/{students}', 'StudentController@update')->middleware('auth:api');
Route::delete('/students/{students}', 'StudentController@destroy')->middleware('auth:api');

Route::get('/courses', 'CourseController@index')->middleware('auth:api');
Route::get('/courses/{courses}', 'CourseController@show')->middleware('auth:api');

Route::get('/teachers/{teachers}/courses', 'TeacherCourseController@index')->middleware('auth:api');
Route::post('/teachers/{teachers}/courses', 'TeacherCourseController@store')->middleware('auth:api');
Route::put('/teachers/{teachers}/courses/{courses}', 'TeacherCourseController@update')->middleware('auth:api');
Route::patch('/teachers/{teachers}/courses/{courses}', 'TeacherCourseController@update')->middleware('auth:api');
Route::delete('/teachers/{teachers}/courses/{courses}', 'TeacherCourseController@destroy')->middleware('auth:api');

Route::get('/courses/{courses}/students', 'CourseStudentController@index')->middleware('auth:api');
Route::post('/courses/{courses}/students/{students}', 'CourseStudentController@store')->middleware('auth:api');
Route::delete('/courses/{courses}/students/{students}', 'CourseStudentController@destroy')->middleware('auth:api');

Route::post('/oauth/access_token', function () {
    //return Response::json(Authorizer::issueAccessToken());
});
