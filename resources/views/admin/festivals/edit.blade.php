@extends('layouts.admin')

@section('content')
<div style="max-width: 600px; margin-inline: auto;">
    <div class="mb-lg">
        <h1>Edit Festival: {{ $festival->name }}</h1>
        <p style="color: var(--text-secondary);">Update schedule, description, or temple associations.</p>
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
        <form action="{{ route('admin.festivals.update', $festival->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name" class="form-label">Festival Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $festival->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description / Significance</label>
                <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description', $festival->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="date" class="form-label">Date of Celebration</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ old('date', $festival->date->format('Y-m-d')) }}" required>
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
                            <option value="{{ $temple->id }}" {{ old('temple_id', $festival->temple_id) == $temple->id ? 'selected' : '' }}>{{ $temple->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Update Festival Image (Optional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.festivals.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
