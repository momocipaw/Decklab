<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Models\Wheel;
use App\Models\Truck;
use App\Models\Griptape;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $deckCount = Deck::active()->count();
        $wheelCount = Wheel::active()->count();
        $truckCount = Truck::active()->count();
        $griptapeCount = Griptape::active()->count();

        return view('landing', compact(
            'deckCount',
            'wheelCount',
            'truckCount',
            'griptapeCount'
        ));
    }
}
