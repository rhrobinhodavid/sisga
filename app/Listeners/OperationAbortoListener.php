<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Models\User;
use App\Notifications\OperationAborto;
use Illuminate\Support\Facades\Notification;


class OperationAbortoListener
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
        $userId = auth()->user()->id; 

        $eventObject = $event->item;

        # Enviara la notificacion a usuarios de la misma finca. 
        $id_finca = $eventObject->finca_id;

        User::join('sgfinca_user','users.id','=','sgfinca_user.user_id')
            ->select('users.id','sgfinca_user.user_id','sgfinca_user.id_finca')
            ->where([
                    ['sgfinca_user.id_finca','=',$id_finca],
                    ['users.id','<>',$userId]
                    ])
            ->get()
            ->each(function(User $userToNotify) use ($event) {
                Notification::send($userToNotify, new OperationAborto($event->item));
            });
    }
}
