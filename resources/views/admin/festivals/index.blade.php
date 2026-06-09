@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Manage Festivals</h1>
    <p style="color: var(--text-secondary);">Configure and schedule auspicious festivals across all temple sanctuaries.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin: 0; padding-left: var(--space-md);">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Grid Split: List on Left, Add Form on Right -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--space-xl); align-items: start;">
    
    <!-- Festivals Table -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Festival Name</th>
                    <th>Date</th>
                    <th>Celebrating Temple</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($festivals as $festival)
                    <tr>
                        <td>{{ $festival->id }}</td>
                        <td>
                            <strong style="color: var(--color-accent);">{{ $festival->name }}</strong>
                            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 2px;">{{ $festival->description }}</p>
                        </td>
                        <td>{{ $festival->date->format('d M, Y') }}</td>
                        <td>
                            @if($festival->temple)
                                <span class="badge" style="background-color: var(--color-accent-light); color: var(--color-accent);">
                                    {{ $festival->temple->name }}
                                </span>
                            @else
                                <span class="badge badge-pending">Global</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: var(--space-xs);">
                                <a href="{{ route('admin.festivals.edit', $festival->id) }}" class="btn btn-secondary" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">Edit</a>
                                
                                <form action="{{ route('admin.festivals.destroy', $festival->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this festival?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                            No festivals scheduled.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Add Festival Form Card -->
    <div class="card">
        <h3 style="color: var(--color-accent); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm); margin-bottom: var(--space-md);">Add Festival</h3>
        
        <form action="{{ route('admin.festivals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Festival Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Maha Navratri" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description / Significance</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe the ritual, celebrations..." required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="date" class="form-label">Date of Celebration</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ old('date') }}" required>
            </div>

            <div class="form-group">
                <label for="temple_id" class="form-label">Celebrating Temple Location</label>
                @if(auth()->user()->isManager())
                    <input type="hidden" name="temple_id" value="{{ auth()->user()->temple_id }}">
                    <input type="text" class="form-control" value="{{ auth()->user()->temple->name }}" readonly disabled>
                @else
                    <select id="temple_id" name="temple_id" class="form-control">
                        <option value="">-- Select Temple (Optional) --</option>
                        @foreach($temples as $temple)
                            <option value="{{ $temple->id }}" {{ old('temple_id') == $temple->id ? 'selected' : '' }}>{{ $temple->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Festival Image (Optional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary w-full">Schedule Festival</button>
        </form>
    </div>
</div>
@endsection
