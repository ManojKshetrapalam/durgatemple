@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Manage Pages</h1>
    <p style="color: var(--text-secondary);">Manage informational content, terms of service, and regulatory policy pages of the administration portal.</p>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Page Identifier</th>
                <th>Page Title</th>
                <th>Last Updated</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
                <tr>
                    <td style="font-family: monospace; font-weight: 700;">{{ $page->key }}</td>
                    <td>
                        <strong style="color: var(--color-accent);">{{ $page->title }}</strong>
                    </td>
                    <td>{{ $page->updated_at->format('d M, Y h:i A') }}</td>
                    <td>
                        <div style="display: flex; gap: var(--space-xs);">
                            <a href="{{ route('admin.pages.edit', $page->key) }}" class="btn btn-secondary" style="min-block-size: unset; padding: 0.25rem 0.75rem; font-size: 0.85rem;">Edit Content</a>
                            <a href="{{ route('pages.show', $page->key) }}" target="_blank" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.75rem; font-size: 0.85rem;">View Live &nearr;</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        No static pages initialized.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
