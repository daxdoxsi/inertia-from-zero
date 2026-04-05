<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EventsController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('Event',
            ['event' => [
                'id',
                'title',
                'start_date',
                'description',
            ]]);
    }
}
