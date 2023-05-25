<?php

namespace App\Http\Controllers;

use App\Events\ContactRequestEvent;
use App\Http\Requests\PropertyContactRequest;
use App\Http\Requests\SearchPropertiesRequest;
use App\Jobs\DemoJob;
use App\Mail\PropertyContactMail;
use App\Models\Property;
use App\Models\User;
use App\Notifications\ContactRequestNotification;
use Illuminate\Http\Request;

class PropertyController extends Controller
{

    public function index(SearchPropertiesRequest $request) {

        $query = Property::query()->orderBy('created_at', 'desc');
        if ( $price = $request->validated('price')) {
            $query = $query->where('price','<=', $price);
        }

        if ( $urface = $request->validated('surface')) {
            $query = $query->where('surface','>=', $urface);
        }

        if ( $rooms = $request->validated('rooms')) {
            $query = $query->where('rooms','>=', $rooms);
        }

        if ( $title = $request->validated('title')) {
            $query = $query->where('title','like', "%{$title}%");
        }

        return view('property.index', [
            'properties' => $query->paginate(16),
            'input' => $request->validated()

        ]);
    }

    public function show(string $slug, Property $property)
    {

        DemoJob::dispatch($property)->delay(now()->addSecond(10));
        /** @var  $user */
        $user = User::first();

        //dd($user->notifications());

        $expectedSlug = $property->getSlug();
        if ($slug !== $expectedSlug) {
            return redirect()->route('property.show', ['slug' => $expectedSlug, 'property' => $property]);
        }
        return view('property.show', [
            'property' => $property
        ]);
    }

    public function contact( Property $property, PropertyContactRequest $request)
    {
        //event(new ContactRequestEvent( $property, $request->validated()));
        /* \Mail::send(new PropertyContactMail($property, $request->validated()));*/
        /** @var  $user */
        $user = User::first();

        \Notification::route('mail','diarrisso49@gmail.com')->notify(new ContactRequestNotification( $property, $request->validated()));;
        //$user->notify(new ContactRequestNotification( $property, $request->validated()));
        return back()->with('success', 'Your contact request has been successfully sent.');
    }
}
