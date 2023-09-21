<?php

namespace App\Events;

use Illuminate\Support\Facades\DB;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class HourlyProductionUpdateSpecificHourEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $productionData;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(array $productionData)
    {
        $this->productionData = $productionData;

        DB::table('error')->insert(['msg'=> 'broadcasting specific time-'.date('Y-m-d H:i:s')]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new Channel('hourly-production-update');
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'specific-hour';
    }

    public function broadcastWith()
    {
        return $this->productionData;
    }
}
