<?php

// ==================================================================================
// ==================================================================================
//                                      Routing
// ==================================================================================
// ==================================================================================

// php artisan route:list
// for overview 




Route::get('/greeting', function () {
    return 'Hello World';
});

Route::get('/users', function (Request $request) {
    // ...
});


Route::get('/user', [UserController::class, 'index']);

// in api
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// Of course, you are free to omit the (auth:sanctum) middleware on routes that should be publicly accessible.

Route::get($uri, $callback);
Route::post($uri, $callback);
Route::put($uri, $callback);
Route::patch($uri, $callback);
Route::delete($uri, $callback);
Route::options($uri, $callback);
Route::query($uri, $callback);
// POST, PUT, PATCH, or DELETE ----> @csrf

Route::match(['get', 'post'], '/', function () {
    // ...
});

Route::any('/', function () {
    // ...
});

// رايق فشخ
Route::redirect('/here', '/there');
// By default, [Route::redirect] returns a [302] status code.
Route::redirect('/here', '/there', 301);
    //  |
    //  |
    //  \/
// Or, you may use the [Route::permanentRedirect] method to return a [301] status code:
Route::permanentRedirect('/here', '/there');


Route::view('/welcome', 'welcome');
    //  |
    //  |
    //  \/
Route::get('/welcome', function () {
    return view('welcome');
});

Route::view('/welcome', 'welcome', ['name' => 'Taylor']);



// ==================================================================================
//                                 Route Parameters
// ==================================================================================

Route::get('/user/{id}', function (string $id) {
    return 'User '.$id;
});
// as many route parameters as required
Route::get('/posts/{post}/comments/{comment}', function (Request $request, string $postId, string $commentId) {
    // ...
});

// Optional Parameters [?]
Route::get('/user/{name?}', function (?string $name = null) {
    return $name;
});
Route::get('/user/{name?}', function (?string $name = 'John') {
    return $name;
});


// ==================================================================================
//                             تفاصيل وحوار عشان نحدد
// ==================================================================================


// where 
Route::get('/user/{name}', function (string $name) {
    // ...
})->where('name', '[A-Za-z]+');

Route::get('/user/{id}', function (string $id) {
    // ...
})->where('id', '[0-9]+');

Route::get('/user/{id}/{name}', function (string $id, string $name) {
    // ...
})->where(['id' => '[0-9]+', 'name' => '[a-z]+']);




// whereNumber, whereAlpha, whereAlphaNumeric, whereUuid, whereUlid, and whereIn
Route::get('/user/{id}/{name}', function (string $id, string $name) {
    // ...
})->whereNumber('id')->whereAlpha('name');

Route::get('/user/{name}', function (string $name) {
    // ...
})->whereAlphaNumeric('name');

Route::get('/user/{id}', function (string $id) {
    // ...
})->whereUuid('id');

Route::get('/user/{id}', function (string $id) {
    // ...
})->whereUlid('id');

Route::get('/category/{category}', function (string $category) {
    // ...
})->whereIn('category', ['movie', 'song', 'painting']);

Route::get('/category/{category}', function (string $category) {
    // ...
})->whereIn('category', CategoryEnum::cases());




// ==================================================================================
//                                      names
// ==================================================================================

// Named routes allow the convenient generation of URLs or redirects for specific routes. 
// You may specify a name for a route by chaining the [name] method onto the route definition
Route::get('/user/profile', function () {
    // ...
})->name('profile');

// Generating URLs...
$url = route('profile');

// Generating Redirects...

// return redirect()->route('profile');

// return to_route('profile');


// ==================================================================================
//                                 Route Groups
// ==================================================================================

// to not repeat [middleware]
Route::middleware(['first', 'second'])->group(function () {
    Route::get('/', function () {
        // Uses first & second middleware...
    });

    Route::get('/user/profile', function () {
        // Uses first & second middleware...
    });
});

// to not repeat [controller]
Route::controller(OrderController::class)->group(function () {
    Route::get('/orders/{id}', 'show');
    Route::post('/orders', 'store');
});

// wow!, for [sub domains]
Route::domain('{account}.example.com')->group(function () {
    Route::get('/user/{id}', function (string $account, string $id) {
        // ...
    });
});

// the normal group
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        // Matches The "/admin/users" URL
    });
});

// ==================================================================================
//                                 Route Model Binding
// ==================================================================================

use App\Models\User;
Route::get('/users/{user}', function (User $user) {
    return $user->email;
});

//////////////////////

// Route definition...
Route::get('/users/{user}', [UserController::class, 'show']);

// Controller method definition...
public function show(User $user)
{
    return view('user.profile', ['user' => $user]);
}


// Sometimes you may wish to resolve Eloquent models using a column other than [id].
//  To do so, you may specify the column in the route parameter definition:
Route::get('/posts/{post:slug}', function (Post $post) {
    return $post;
});


// If you would like model binding to always use a database column other than [id] when retrieving a given model class,
//  you may apply the [RouteKey] attribute to the Eloquent model:
// Model
#[RouteKey('slug')]
class Post extends Model
{
    // ...
}


// Typically, a 404 HTTP response will be generated if an implicitly bound model is not found.
//  However, you may customize this behavior by calling the missing method when defining your route.
//  The missing method accepts a closure that will be invoked if an implicitly bound model cannot be found:

Route::get('/locations/{location:slug}', [LocationsController::class, 'show'])
    ->name('locations.view')
    ->missing(function (Request $request) {
        return Redirect::route('locations.index');
    });



// ==================================================================================
//                               Fallback Routes  // insted of [404 | Not Found]
// ==================================================================================
// مهم فشح

Route::fallback(function () {
    // ...
});




// ==================================================================================
//                                  Rate Limiting
// ==================================================================================

// لا
