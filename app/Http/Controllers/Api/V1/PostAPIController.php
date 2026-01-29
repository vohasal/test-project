<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostAPIRequest;
use App\Http\Requests\UpdatePostAPIRequest;
use App\Http\Resources\PostResource;
use App\Models\PostAPI;
use Illuminate\Http\Request;

class PostAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PostResource::collection(PostAPI::with('category')->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostAPIRequest $request)
    {
        return PostAPI::query()->create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {

        if ($id == 2) {
            return response()->json([
                'message' => 'forbiden'
            ], 403);
        }
        else{
            return PostAPI::query()->findOrFail($id);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostAPIRequest $request, PostAPI $postAPI)
    {
        $postAPI->update($request->all());
        return $postAPI;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostAPI $postAPI)
    {
        $postAPI->delete();
        return response()->json([
            'message'=>'category removed'
        ]);
    }
}
