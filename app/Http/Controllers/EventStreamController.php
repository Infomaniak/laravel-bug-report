<?php

namespace App\Http\Controllers;

use Illuminate\Http\StreamedEvent;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventStreamController
{
    public function eventStream(): StreamedResponse
    {
        return response()->eventStream(
            function () {
                yield new StreamedEvent(
                    event: 'update',
                    data: []
                );

                throw new \Exception('error');
            }
        );
    }
}
