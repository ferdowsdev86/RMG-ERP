<?php

namespace App\Listeners;

use App\Events\FlushUsersRoleCache as FlashUsersRoleEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class FlushUsersRoleCache implements ShouldQueue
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
     * @param  FlashUsersRoleEvent  $event
     * @return void
     */
    public function handle(FlashUsersRoleEvent $event)
    {
        foreach ($event->users as $user) {
            flush_user_roles($user);
        }
    }
}
