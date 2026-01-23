<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Category; 


Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $user = Auth::user();
   
    $token = $user->createToken('mobile')->accessToken;

    return response()->json([
        'token' => $token,
        'user' => $user->load('roles')
    ]);
});


Route::middleware('auth:api')->group(function () {
    
  
    Route::get('/me', function(Request $request){
        return $request->user()->load('roles.permissions');
    });

    
    Route::post('/products', function(Request $request){
     
        if ($request->user()->cannot('products.create')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        return response()->json(['message' => 'Product created successfully']);
    });

 
    Route::patch('/categories/{category}/status', function(Request $request, Category $category){
       
        if (!\Illuminate\Support\Facades\Gate::allows('updateStatus', $category)) {
            return response()->json(['message' => 'You are not assigned to this category'], 403);
        }

        $request->validate(['status' => 'required|string']);
        
        $category->update(['status' => $request->status]);

        return response()->json(['message' => 'Status updated successfully']);
    });
});