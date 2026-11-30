<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function (, ) {
    return (int) ->id === (int) ;
});

/*
|--------------------------------------------------------------------------
| Live Visitor Tracking Channels
|--------------------------------------------------------------------------
*/

// Admin live monitoring channel - restricted to authenticated admins only
Broadcast::channel('admin.live', function ( = null) {
    // Check if user is authenticated as super admin or default admin
    return auth('super_admin')->check() || auth()->check();
}, ['guards' => ['web', 'super_admin']]);

// Client session channel - open to anonymous users with matching SID
Broadcast::channel('client.{sid}', function (, ) {
    // Allow access if the SID matches the cookie
     = request()->cookie('visitor_sid');
    return  === ;
});
