<div>
    <label for="name">Name</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $item->name ?? '') }}"
        required
    >
</div>

<div>
    <label for="type">Type</label>
    <select id="type" name="type" required>
        <option value="weapon" {{ old('type', $item->type ?? '') === 'weapon' ? 'selected' : '' }}>weapon</option>
        <option value="armor" {{ old('type', $item->type ?? '') === 'armor' ? 'selected' : '' }}>armor</option>
        <option value="consumable" {{ old('type', $item->type ?? '') === 'consumable' ? 'selected' : '' }}>consumable</option>
    </select>
</div>

<div>
    <label for="slot">Slot</label>
    <select id="slot" name="slot">
        <option value="">None</option>
        <option value="head" {{ old('slot', $item->slot ?? '') === 'head' ? 'selected' : '' }}>head</option>
        <option value="body" {{ old('slot', $item->slot ?? '') === 'body' ? 'selected' : '' }}>body</option>
        <option value="weapon" {{ old('slot', $item->slot ?? '') === 'weapon' ? 'selected' : '' }}>weapon</option>
    </select>
</div>

<div>
    <label for="power">Power</label>
    <input
        id="power"
        type="number"
        name="power"
        min="1"
        value="{{ old('power', $item->power ?? '') }}"
        required
    >
</div>

<div>
    <label for="image">Image</label>
    <input
        id="image"
        type="file"
        name="image"
        accept="image/jpeg,image/png,image/webp"
    >
</div>

@if(isset($item) && $item->image)
    <div>
        <p>Current image:</p>
        <img
            src="{{ asset('storage/' . $item->image) }}"
            alt="{{ $item->name }}"
            width="120"
        >
    </div>
@endif

<div>
    <button type="submit" class="button">Save</button>
</div>
