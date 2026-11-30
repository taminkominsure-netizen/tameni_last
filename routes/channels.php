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

// Admin live monitoring channel - restricted to authenticated super admins or users with dashboard access
Broadcast::channel('admin.live', function ( = null) {
    if (auth('super_admin')->check()) {
        return true;
    }
    if ( && method_exists(, 'can') && ->can('access-dashboard')) {
        return true;
    }
    return false;
}, ['guards' => ['super_admin', 'web']]);

// Client session channel - open to anonymous users with matching SID
Broadcast::channel('client.{sid}', function (, ) {
    // Allow access if the SID matches the cookie
     = request()->cookie('visitor_sid');
    return  === ;
});
