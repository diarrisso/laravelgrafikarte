<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyFormRequest;
use App\Http\Requests\FormPostRequest;
use App\Models\Property;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PropertyController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.property.index', [

              'property' => Property::orderBy('created_at', 'desc')->paginate(25)
        ] );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $property = new Property();




       $property->fill([
           'surface'=> 2344,
           'rooms' => 3,
           'floor' => 1,
           'bedrooms' => 1,
           'city' => 'Montpelier',
           'zip_code' => '28755',
           'sold' => false,
           'description'=> 'masinnssssssnsnsnsnsnnsnss',
           'address' => 'am Becketale 80',
           'price' => 2333,
           'title' => 'maison de kankan'

       ]);



       return view('admin.property.form', [
           'property' => $property

       ]);
    }


    /**
     * Store a new property.
     *
     * @param PropertyFormRequest $request
     * @return RedirectResponse
     */
    public function store(Request $request )
    {
        dd($request);

        /*$validated = $request->validate([
            'title' => ['required'],
            'description' => ['required'],
            'surface' => ['required'],
            'rooms' => ['required'],
            'bedrooms' => ['required'],
            'floor' => ['required'],
            'price' => ['required'],
            'city' => ['required'],
            'address' => ['required'],
            'zip_code' => ['required'],
        ]);*/
        try {
            Property::create($validated);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        return redirect()->route('admin.property.index')->with('success', 'Le bien a été enregistré avec succès dans la base de données.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
