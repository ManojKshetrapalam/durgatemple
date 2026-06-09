@extends('layouts.admin')

@section('content')
<div style="max-width: 700px; margin-inline: auto;">
    <div class="mb-lg">
        <h1>Edit Temple: {{ $temple->name }}</h1>
        <p style="color: var(--text-secondary);">Update details or modify deity styling configurations.</p>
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
        <form action="{{ route('admin.temples.update', $temple->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name" class="form-label">Temple Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $temple->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Sanctuary Description & History</label>
                <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description', $temple->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="location" class="form-label">Location Address</label>
                <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $temple->location) }}" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md);">
                <div class="form-group">
                    <label for="opening_time" class="form-label">Opening Time</label>
                    <input type="time" id="opening_time" name="opening_time" class="form-control" value="{{ old('opening_time', substr($temple->opening_time, 0, 5)) }}" required>
                </div>
                <div class="form-group">
                    <label for="closing_time" class="form-label">Closing Time</label>
                    <input type="time" id="closing_time" name="closing_time" class="form-control" value="{{ old('closing_time', substr($temple->closing_time, 0, 5)) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="theme_tint" class="form-label">Deity Color Theme (Dynamic Styling)</label>
                <select id="theme_tint" name="theme_tint" class="form-control" required>
                    <option value="default" {{ old('theme_tint', $temple->theme_tint) === 'default' ? 'selected' : '' }}>Default (Warm Golden Saffron)</option>
                    <option value="durga" {{ old('theme_tint', $temple->theme_tint) === 'durga' ? 'selected' : '' }}>Durga (Saffron Crimson Tint)</option>
                    <option value="shiva" {{ old('theme_tint', $temple->theme_tint) === 'shiva' ? 'selected' : '' }}>Shiva (Cosmic Blue-Black Tint)</option>
                    <option value="vishnu" {{ old('theme_tint', $temple->theme_tint) === 'vishnu' ? 'selected' : '' }}>Vishnu (Royal Gold-Yellow Tint)</option>
                    <option value="ganesha" {{ old('theme_tint', $temple->theme_tint) === 'ganesha' ? 'selected' : '' }}>Ganesha (Marigold Red-Orange Tint)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Update Temple Banner Image (Optional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                @if($temple->image_path)
                    <p style="margin-top: var(--space-xs); font-size: 0.85rem; color: var(--text-secondary);">Current Image: <code>{{ $temple->image_path }}</code></p>
                @endif
            </div>

            <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.temples.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
