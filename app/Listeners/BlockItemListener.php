<?php

namespace App\Listeners;


use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

use App\Models\User;
use App\Models\blocknotas as BlockNotas;
use App\Models\sgfinca as Finca;
use App\Notifications\BlockItemNotification;
use App\Events\BlockItemEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class BlockItemListener 
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(BlockItemEvent $event)
    {
       
        $userId = auth()->user()->id; 
                 
        User::all()
            ->except($userId)
            ->each(function(User $user) use ($event){
                //$user->notify(new BlockItemNotification($conteNotaNueva));
                Notification::send($user, new BlockItemNotification($event->item));
            });
    
    }
}
