<?php

namespace App\Http\Controllers;

use App\Models\responses;
use Illuminate\Http\Request;

class ResponsesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(responses $responses)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(responses $responses)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, responses $responses)
    {
        $request->validate([
            'type' => 'required',
        ]);

        if ($request->type == 'Lunas') {
            $tax = NULL;
        }else {
            $tax = $request->shop_location;
        }
        Response::updateOrCreate(
            [
                'tax' => $pawnshop_id,
            ],
            [
                'type' => $request->type,
                'shop_location' => $loc,
            ]
        );

        return redirect()->route('petugas.data.status')->with('response', 'Success add response, please check!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(responses $responses)
    {
        //
    }
}
