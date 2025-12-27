<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Categories;

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $user = $request->user();
    $token = $user->createToken('mobile')->accessToken;

    return response()->json(['token' => $token]);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/me', function(Request $request){
        return $request->user()->load('roles');
    });

    // Products create — only for manager/admin
    Route::post('/products', function(Request $request){
        $user = $request->user();
        abort_unless($user->can('products.create'), 403, 'Unauthorized');
        return response()->json(['message' => 'Product created']);
    });

    // Categories status update — only staff assigned
    Route::patch('/categories/{category}/status', function(Request $request, App\Models\Categories $category){
        $user = $request->user();
        $user->authorize('updateStatus', $category); // Policy check
        return response()->json(['message' => 'Status updated']);
    });
});
