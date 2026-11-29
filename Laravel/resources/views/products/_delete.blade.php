<form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display:inline" onsubmit="return confirm('Видалити запис?');">
    @csrf
    @method('DELETE')
    <button>Видалити</button>
</form>
