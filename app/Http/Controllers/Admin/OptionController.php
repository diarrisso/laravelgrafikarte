<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\optionFormRequest;
use App\Models\option;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class OptionController extends Controller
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

        return view('admin.option.index', [
            'options' => Option::paginate(2)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $option = new option();

       return view('admin.option.form', [
           'option' => $option

       ]);
    }

    /**
     * Store a new option.
     *
     * @param optionFormRequest $request
     * @return RedirectResponse
     */
    public function store(optionFormRequest $request )
    {
        try {
            option::create($request->validated());
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return redirect()->route('admin.option.index')->with('success', 'The option has been successfully saved in the database');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(option $option)
    {
        return view('admin.option.form' , [
            'option' => $option
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(optionFormRequest $request, option $option)
    {
        $option->update($request->validated());
        return to_route('admin.option.index')->with('success', 'The option has been successfully modified');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(option  $option)
    {
        $option->delete();
        return to_route('admin.option.index')->with('success', 'The option has been deleted');

    }
}
