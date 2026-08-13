<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

use App\Models\User;
use App\Notifications\OperationOutMilk;




class OperationOutMilkListener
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
        $id_finca = $eventObject->id_finca;

        User::join('sgfinca_user','users.id','=','sgfinca_user.user_id')
            ->select('users.id','sgfinca_user.user_id','sgfinca_user.id_finca')
            ->where([
                    ['sgfinca_user.id_finca','=',$id_finca],
                    ['users.id','<>',$userId]
                    ])
            ->get()
            ->each(function(User $userToNotify) use ($event) {
                Notification::send($userToNotify, new OperationOutMilk($event->item));
            });
            
        /*
        User::all()
            ->except($userId)
            ->each(function(User $user) use ($event){
                //$user->notify(new BlockItemNotification($conteNotaNueva));
                Notification::send($user, new OperationOutMilk($event->item));
            });
        */    
    }
}
