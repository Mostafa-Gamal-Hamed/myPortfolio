<form method="post" action="{{ $action }}" onsubmit="return confirm('Delete permanently?')">
    @csrf
    @method('DELETE')
    <button class="btn secondary small">Delete</button>
</form>