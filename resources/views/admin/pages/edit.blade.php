@extends('layouts.admin')

@section('content')
<div style="max-width: 800px; margin-inline: auto;">
    <div class="mb-lg">
        <h1>Edit Page Content: {{ $page->key }}</h1>
        <p style="color: var(--text-secondary);">Modify page titles and content text blocks. Supports markdown and multiline text.</p>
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
        <form action="{{ route('admin.pages.update', $page->key) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title" class="form-label">Page Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Page Content Body</label>
                <textarea id="content" name="content" class="form-control" rows="12" style="font-family: inherit; line-height: 1.6; resize: vertical;" required>{{ old('content', $page->content) }}</textarea>
            </div>

            <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
