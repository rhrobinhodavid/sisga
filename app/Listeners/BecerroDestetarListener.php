<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\BecerrosDestetar;

class BecerroDestetarListener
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
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
         User::all()
            //->except($userId)
            ->each(function(User $user) use ($event){
                //$user->notify(new BlockItemNotification($conteNotaNueva));
                Notification::send($user, new BecerrosDestetar($event->item));
            });
    }
}
