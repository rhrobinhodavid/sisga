<?php

namespace App\Listeners;

use App\Events\AvisoPrenezEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;


use App\Models\User;
use App\Notifications\AvisoPrenezNotification;
use Illuminate\Support\Facades\Notification;


class AvisoPrenezListener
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
     * @param  \App\Events\AvisoPrenezEvent  $event
     * @return void
     */
    public function handle(AvisoPrenezEvent $event)
    {
        $userId = 1; 

        User::all()
            ->except($userId)
            ->each(function(User $user) use ($event){
                //$user->notify(new BlockItemNotification($conteNotaNueva));
                Notification::send($user, new AvisoPrenezNotification($event->item));
            });
    }
}
