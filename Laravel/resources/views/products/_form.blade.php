@csrf
<p>
    <label>Назва<br>
        <input name="name" value="{{ old('name', $product->name ?? '') }}" required>
    </label>
</p>
<p>
    <label>Опис<br>
        <textarea name="description">{{ old('description', $product->description ?? '') }}</textarea>
    </label>
</p>
<p>
    <label>Ціна<br>
        <input name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}" required>
    </label>
</p>
