<?php
use think\facade\Route;

// Login
Route::post('api/login', 'Auth/login');
Route::get('login', function(){ return view('login/index'); });
Route::get('logout', 'Auth/logout');

// Dashboard API
Route::group('api/dashboard', function(){
    Route::get('dept-stats', 'Dashboard/deptStats');
    Route::get('status-stats', 'Dashboard/statusStats');
    Route::get('type-stats', 'Dashboard/typeStats');
    Route::get('trend', 'Dashboard/trend');
})->middleware(\app\middleware\AuthMiddleware::class);

// Asset API
Route::group('api/asset', function(){
    Route::get('list', 'Asset/list');
    Route::post('save', 'Asset/save');
    Route::post('delete', 'Asset/delete');
    Route::post('assign', 'Asset/assign');
    Route::post('borrow', 'Asset/borrow');
    Route::post('return', 'Asset/returnAsset');
    Route::post('recover', 'Asset/recover');
    Route::get('my-list', 'Asset/myList');
})->middleware([\app\middleware\AuthMiddleware::class, \app\middleware\LogMiddleware::class]);

// Log API
Route::group('api/log', function(){
    Route::get('list', 'Log/list');
})->middleware(\app\middleware\AuthMiddleware::class);

// Base Data API
Route::group('api/base', function(){
    Route::get('list/:category', 'BaseData/list');
    Route::post('save/:category', 'BaseData/save');
    Route::post('delete/:category', 'BaseData/delete');
})->middleware(\app\middleware\AuthMiddleware::class);

// Common API
Route::group('api/common', function(){
    Route::get('types', 'Common/types');
    Route::get('brands', 'Common/brands');
    Route::get('locations', 'Common/locations');
    Route::get('statuses', 'Common/statuses');
    Route::get('departments', 'Common/departments');
})->middleware(\app\middleware\AuthMiddleware::class);

// User API
Route::group('api/user', function(){
    Route::get('list', 'User/list');
    Route::post('save', 'User/save');
    Route::post('delete', 'User/delete');
    Route::get('profile', 'User/profile');
    Route::post('update-profile', 'User/updateProfile');
})->middleware(\app\middleware\AuthMiddleware::class);

// Role API
Route::group('api/role', function(){
    Route::get('list', 'Role/list');
    Route::post('save', 'Role/save');
    Route::post('delete', 'Role/delete');
    Route::get('permissions', 'Role/getPermissions');
    Route::get('role-permissions', 'Role/getRolePermissions');
    Route::post('save-perms', 'Role/savePerms');
})->middleware(\app\middleware\AuthMiddleware::class);

// Department API
Route::group('api/department', function(){
    Route::get('list', 'Department/list');
    Route::post('save', 'Department/save');
    Route::post('delete', 'Department/delete');
})->middleware(\app\middleware\AuthMiddleware::class);

// System Config API
Route::group('api/system', function(){
    Route::get('config', 'System/config');
    Route::post('save-config', 'System/saveConfig');
})->middleware(\app\middleware\AuthMiddleware::class);

// View Routes
Route::group('', function(){
    Route::get('/', function(){ return redirect('/dashboard'); });
    Route::get('dashboard', function(){ return view('index/index'); });
    
    Route::group('asset', function(){
        Route::get('list', function(){ return view('asset/list'); });
        Route::get('add', function(){ return view('asset/form'); });
        Route::get('assign', function(){ return view('asset/assign'); });
        Route::get('borrow', function(){ return view('asset/borrow'); }); // Add these too
    });
    
    // Base Data
    Route::get('base/:category', 'BaseData/index');
    
    // Organization
    Route::group('role', function(){
        Route::get('list', function(){ return view('role/index'); });
        Route::get('perms', function(){ return view('role/permission', ['role_id' => request()->param('id')]); });
    });
    Route::get('user/list', function(){ return view('user/index'); }); // Need user/index view? I implemented user/index logic? 
    // Wait, I implemented UserService/Controller but maybe not view/user/index.html? 
    // Step 229 summary says: "User and Department management pages... Develop...". 
    // Step 228 only mentioned "layout/menu.html", "view/login/index.html", "layout/layout.html", "view/index/index.html", "view/asset/assign.html".
    // I probably missed creating user/index.html and department/index.html.
    // I will add the routes now, but views might be missing. I should check or create them.
    // Let's assume I need to create them.
    
    Route::get('department/list', function(){ return view('department/index'); });
    
    // Personal Center
    Route::get('user/profile', function(){ return view('user/profile'); });
    Route::get('user/my-assets', function(){ return view('user/my_assets'); });
    
    // System
    Route::get('system/config', function(){ return view('system/config'); });
    Route::get('system/log', function(){ return view('system/log'); });
    
})->middleware(\app\middleware\AuthMiddleware::class);
