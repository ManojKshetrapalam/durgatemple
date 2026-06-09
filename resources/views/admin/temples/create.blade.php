@extends('layouts.admin')

@section('content')
<div style="max-width: 700px; margin-inline: auto;">
    <div class="mb-lg">
        <h1>Add New Temple</h1>
        <p style="color: var(--text-secondary);">Register a new sanctuary in the administration system.</p>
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

    <div class="card">
        <form action="{{ route('admin.temples.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Temple Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Durga Devi Temple" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Sanctuary Description & History</label>
                <textarea id="description" name="description" class="form-control" rows="5" placeholder="History, deity background, and guidelines for visiting..." required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="location" class="form-label">Location Address</label>
                <input type="text" id="location" name="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. Hilltop Town, Vindhyas" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                <div class="form-group">
                    <label for="opening_time" class="form-label">Opening Time</label>
                    <input type="time" id="opening_time" name="opening_time" class="form-control" value="{{ old('opening_time', '06:00') }}" required>
                </div>
                <div class="form-group">
                    <label for="closing_time" class="form-label">Closing Time</label>
                    <input type="time" id="closing_time" name="closing_time" class="form-control" value="{{ old('closing_time', '21:00') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="theme_tint" class="form-label">Deity Color Theme (Dynamic Styling)</label>
                <select id="theme_tint" name="theme_tint" class="form-control" required>
                    <option value="default" {{ old('theme_tint') === 'default' ? 'selected' : '' }}>Default (Warm Golden Saffron)</option>
                    <option value="durga" {{ old('theme_tint') === 'durga' ? 'selected' : '' }}>Durga (Saffron Crimson Tint)</option>
                    <option value="shiva" {{ old('theme_tint') === 'shiva' ? 'selected' : '' }}>Shiva (Cosmic Blue-Black Tint)</option>
                    <option value="vishnu" {{ old('theme_tint') === 'vishnu' ? 'selected' : '' }}>Vishnu (Royal Gold-Yellow Tint)</option>
                    <option value="ganesha" {{ old('theme_tint') === 'ganesha' ? 'selected' : '' }}>Ganesha (Marigold Red-Orange Tint)</option>
                </select>
                <small style="color: var(--text-muted);">This choice dynamically applies themed CSS accents to devotee pages when viewing this temple.</small>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Temple Banner Image (Optional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">Add Temple</button>
                <a href="{{ route('admin.temples.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
