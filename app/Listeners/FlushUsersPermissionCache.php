<?php

namespace App\Listeners;

use App\Events\FlushUsersPermissionCache as FlashUsersPermissionEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class FlushUsersPermissionCache implements ShouldQueue
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  FlashUsersPermissionEvent  $event
     * @return void
     */
    public function handle(FlashUsersPermissionEvent $event)
    {
        foreach ($event->users as $user) {
            flush_user_permissions($user);
        }
    }
}
