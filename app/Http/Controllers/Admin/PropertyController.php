<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyFormRequest;
use App\Models\Option;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;


class PropertyController extends Controller
{


    public function __construct()
    {
        $this->authorizeResource(Property::class, 'property');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('admin.property.index', [
            'properties' => Property::orderBy('created_at', 'desc')->paginate(2)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $property = new Property();

       /*$property->fill([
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
       ]);*/

       return view('admin.property.form', [
           'property' => $property,
           'options' => Option::pluck('name', 'id'),

       ]);
    }

    /**
     * Store a new property.
     *
     * @param PropertyFormRequest $request
     * @return RedirectResponse
     */
    public function store(PropertyFormRequest $request )
    {
        try {
            $property = Property::create($request->validated());
            $imagePath = $request->file('image_path')->store('images', 'public');
            $property->image_path = $imagePath;
            $property->options()->sync($request->validated('options'));
            $property->save();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return redirect()->route('admin.property.index')->with('success', 'The property has been successfully saved in the database');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        return view('admin.property.form' , [
            'property' => $property,
            'options' => Option::pluck('name', 'id'),
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyFormRequest $request, Property $property)
    {
        $data = $request->validated();
        /** @var UploadedFile| null $image */
        $image = $request->validated('image_path');

        if ($image !== null &&  !$image->getError()) {
            $data['image_path'] =  $image->store('images', 'public');
        }
        $property->options()->sync($request->validated('options'));
        $property->update($data);
        return to_route('admin.property.index')->with('success', 'The property has been successfully modified');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property  $property)
    {
        $property->delete();
        return to_route('admin.property.index')->with('success', 'The property has been deleted');

    }
}
