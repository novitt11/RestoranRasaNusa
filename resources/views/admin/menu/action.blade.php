<a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-warning btn-sm">Edit</a>
<form action="{{ route('admin.menus.delete', $menu->id) }}" method="POST" style="display: inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
</form>
