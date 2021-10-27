<?php

namespace App\Listeners;

use App\Events\LogEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\LogEvent AS LogEventAction;
use Auth;
class SendEventLog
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
     * @param  LogEvent  $event
     * @return void
     */
    public function handle(LogEvent $event)
    {
       

        $data = new LogEventAction();

        $data->nama = $event->nama;

        $data->action = $event->action;

        $data->admin_id = Auth::user()->id;

        $data->save();

    }   
}
