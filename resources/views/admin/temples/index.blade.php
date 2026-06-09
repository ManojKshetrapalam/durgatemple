@extends('layouts.admin')

@section('content')
<div class="mb-lg" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
    <div>
        <h1>Manage Temples</h1>
        <p style="color: var(--text-secondary);">Configure shrines, locations, hours, and customized deity color tints.</p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('admin.temples.create') }}" class="btn btn-primary">+ Add New Temple</a>
    @endif
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Temple Name</th>
                <th>Location</th>
                <th>Daily Timings</th>
                <th>Deity Theme Tint</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($temples as $temple)
                <tr>
                    <td>{{ $temple->id }}</td>
                    <td>
                        <strong style="color: var(--color-accent);">{{ $temple->name }}</strong>
                    </td>
                    <td>{{ $temple->location }}</td>
                    <td>{{ date('g:i A', strtotime($temple->opening_time)) }} - {{ date('g:i A', strtotime($temple->closing_time)) }}</td>
                    <td>
                        <span class="badge" style="background-color: var(--color-accent-light); color: var(--color-accent); border: 1px solid var(--color-accent);">
                            @if($temple->theme_tint === 'durga') 🧡 Durga (Saffron)
                            @elseif($temple->theme_tint === 'shiva') 💙 Shiva (Blue-Black)
                            @elseif($temple->theme_tint === 'vishnu') 💛 Vishnu (Gold-Yellow)
                            @elseif($temple->theme_tint === 'ganesha') ❤️ Ganesha (Red-Orange)
                            @else 💛 Default (Warm Gold)
                            @endif
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: var(--space-xs);">
                            <a href="{{ route('admin.temples.edit', $temple->id) }}" class="btn btn-secondary" style="min-block-size: unset; padding: 0.25rem 0.75rem; font-size: 0.85rem;">Edit</a>
                            
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('admin.temples.destroy', $temple->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this temple? All associated bookings and donations will be deleted.');" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="min-block-size: unset; padding: 0.25rem 0.75rem; font-size: 0.85rem;">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        No temples registered yet. Click "+ Add New Temple" to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
