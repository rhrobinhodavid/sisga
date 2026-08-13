<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Events\BlockItemEvent;
use App\Listeners\BlockItemListener;

use App\Events\BecerroDestetarEvent;
use App\Listeners\BecerroDestetarListener;

use App\Events\OperationEvent;
use App\Listeners\OperationListener;

use App\Events\OperationPrenezEvent;
use App\Listeners\OperationPrenezListener;

use App\Events\OperationPartoEvent;
use App\Listeners\OperationPartoListener;

use App\Events\OperationAbortoEvent;
use App\Listeners\OperationAbortoListener;

use App\Events\OperationMuerteEvent;
use App\Listeners\OperationMuerteListener;

use App\Events\OperationMilkEvent;
use App\Listeners\OperationMilkListener;

use App\Events\OperationOutMilkEvent;
use App\Listeners\OperationOutMilkListener;

use App\Events\OperationPesajeMilkEvent;
use App\Listeners\OperationPesajeMilkListener;

use App\Events\AjusteRemanenteOperationEvent;
use App\Listeners\AjusteRemanenteOperationListener;

use App\Events\AvisoPrenezEvent;
use App\Listeners\AvisoPrenezListener;


class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        BlockItemEvent::class => [
            BlockItemListener::class, 
        ],

        BecerroDestetarEvent::class => [
            BecerroDestetarListener::class, 
        ],

        OperationEvent::class => [
            OperationListener::class, 
        ],

        OperationPrenezEvent::class => [
            OperationPrenezListener::class, 
        ],

        OperationPartoEvent::class => [
            OperationPartoListener::class, 
        ],

        OperationAbortoEvent::class => [
            OperationAbortoListener::class, 
        ],

        OperationMuerteEvent::class => [
            OperationMuerteListener::class, 
        ],

        OperationMilkEvent::class => [
            OperationMilkListener::class, 
        ],

        OperationOutMilkEvent::class => [
            OperationOutMilkListener::class, 
        ],

        OperationPesajeMilkEvent::class => [
            OperationPesajeMilkListener::class, 
        ],
        
        AjusteRemanenteOperationEvent::class => [
            AjusteRemanenteOperationListener::class, 
        ],

        AvisoPrenezEvent::class => [
            AvisoPrenezListener::class, 
        ],

    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
