<form method="POST" action="{{ route("$route.destroy", $item) }}" onsubmit="return confirm('Видалити запис?');">
    @csrf
    @method('DELETE')
    <button>Видалити</button>
</form>
