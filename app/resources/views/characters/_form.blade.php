<div>
    <label for="name">Name</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $character->name ?? '') }}"
        required
    >
</div>

<div>
    <label for="level">Level</label>
    <input
        id="level"
        type="number"
        name="level"
        min="1"
        max="100"
        value="{{ old('level', $character->level ?? '') }}"
        required
    >
</div>

<div>
    <button type="submit" class="button">Save</button>
</div>
