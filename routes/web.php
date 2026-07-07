<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Models\post;
use Illuminate\Support\Facades\DB;
Route::get('/', function () {
    return view('welcome');
});

// Route::get('post/index',function () {
//     return 'this is a index page';
// });
 


//  Route::get('post/show/{id}',[PostController::class, 'show']);

//  Route::get('contacte/{id}/{name}',[PostController::class,'view_contacte']);
  
//  Route::get('post',[PostController::class, 'index']);
//  Route::get('advance',[PostController::class,'advance']);

                                  //C R U D :-

// Route::get('/insert',function(){
//  // DB::insert('insert into posts(name,description) values(? , ?)',['post nsme',' post description']);


//   DB::table('posts')->insert([
//     'name'=>'this is second name',
//     'description'=>'this is second description',
//   ]);
//   return 'inser successfuly';
// });



// Route::get('read',function(){
//   $qurey=DB::select('select * from posts where id =4');
//   foreach ($qurey as $post){  
//     return $post->name;
//     }
// });

//   Route::get('update', function () {
//   $updated= DB::update('update posts set name= "update name" where id = 4');
//   return 'updated successfully' .$updated;
// });

// Route::get('delete', function () {
//   $deleted= DB::delete('delete from posts where id = 4');
//     return 'deleted successfully'.$deleted;
// });


// Route::get('/read', function () {
//   $posts=post::where('id' , 3)->orderBy('id','desc')->take(2)->get();

//   // foreach( $posts as $post ) {
//   //   return $post;
//   // }
// });

// Route::get('find', function () {
//   $posts=post::find(3);
//   return $posts;
// });


// Route::get('/create', function () {
//   $posts= new post ;

//   $posts->name= 'Laravel course by Rihan';
//   $posts->description= 'we fallow yuor course';
//   $posts->save();
});

// Route::get('Biscupdate', function () {
//   $posts= post::find(3);
//   $posts->name = 'Laravet cuorse updated';
//   $posts->description = 'we fallow your update cuorse';
// $posts->save();
// });
