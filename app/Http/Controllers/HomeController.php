<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index(): Renderable
    {
        $property = Property::available(true)->orderBy('created_at', 'desc')->limit(4)->get();
        //dd($property->first()->created_at);

        return view('home', ['properties' => $property]);
    }
}
