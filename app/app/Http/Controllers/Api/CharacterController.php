<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCharacterRequest;
use App\Http\Requests\UpdateCharacterRequest;
use App\Models\Character;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\MongoLog;

class CharacterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        return response()->json(Character::where('user_id', $user->id)->get());
    }

    public function show(Character $character)
    {
        $this->authorize('view', $character);
        return response()->json($character);
    }

    public function store(StoreCharacterRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $character = Character::create($data);

        MongoLog::create([
            'action' => 'character_created',
            'user_id' => $request->user()->id,
            'metadata' => [
                'character_id' => $character->id,
                'name' => $character->name,
            ],
            'created_at' => now(),
        ]);
        return response()->json($character, 201);
    }

    public function update(UpdateCharacterRequest $request, Character $character)
    {
        $character->update($request->validated());
        return response()->json($character);
    }

    public function destroy(Request $request, Character $character)
    {
        $this->authorize('delete', $character);
        $character->delete();
        return response()->noContent();
    }
}
