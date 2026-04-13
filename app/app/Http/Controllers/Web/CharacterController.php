<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCharacterRequest;
use App\Http\Requests\UpdateCharacterRequest;
use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $characters = Character::all();
        } else {
            $characters = Character::where('user_id', $user->id)->get();
        }

        return view('characters.index', compact('characters'));
    }

    public function show(Character $character)
    {
        $this->authorize('view', $character);

        return view('characters.show', [
            'character' => $character,
        ]);
    }

    public function create()
    {
        return view('characters.create');
    }

    public function store(StoreCharacterRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        Character::create($data);

        return redirect()->route('characters.index')->with('success', 'Character created successfully.');
    }

    public function edit(Character $character)
    {
        $this->authorize('update', $character);

        return view('characters.edit', [
            'character' => $character,
        ]);
    }

    public function update(UpdateCharacterRequest $request, Character $character)
    {
        $this->authorize('update', $character);

        $character->update($request->validated());

        return redirect()->route('characters.show', $character)->with('success', 'Character updated successfully.');
    }

    public function destroy(Character $character)
    {
        $this->authorize('delete', $character);

        $character->delete();

        return redirect()->route('characters.index')->with('success', 'Character deleted successfully.');
    }
}
