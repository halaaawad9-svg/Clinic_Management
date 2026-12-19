<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpcializationRequest;
use App\Http\Resources\SpecializationResource;
use App\Models\Specialization;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
$specializations=Specialization::all();
return response()->json(SpecializationResource::collection($specializations));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSpcializationRequest $request)
    {
        $data=$request->validated();
$specialization=Specialization::create($data);
return response()->json( new SpecializationResource($specialization));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    $specialization=Specialization::findOrFail($id);
    return response()->json( new SpecializationResource($specialization));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreSpcializationRequest $request, string $id)
    {
        $data= $request->validated();
          $specialization=Specialization::findOrFail($id);
           $specialization->update( $data);
           return response()->json( new SpecializationResource($specialization));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           $specialization=Specialization::findOrFail($id);
            $specialization->delete();
             return response()->json( ['message'=>'specialization deleted successfuly']);
    }
}
