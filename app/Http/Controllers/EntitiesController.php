<?php

namespace App\Http\Controllers;

use App\Models\Entities;
use App\Http\Requests\StoreEntitiesRequest;
use App\Http\Requests\UpdateEntitiesRequest;

class EntitiesController extends Controller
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
    public function store(StoreEntitiesRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Entities $entities)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entities $entities)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEntitiesRequest $request, Entities $entities)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entities $entities)
    {
        //
    }
}
