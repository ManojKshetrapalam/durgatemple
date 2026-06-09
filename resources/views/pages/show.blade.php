@extends('layouts.app')

@section('title', $page->title)

@section('content')
<div style="max-width: 800px; margin-inline: auto;">
    <article class="card card-glass" style="padding: var(--space-xl);">
        <h1 style="color: var(--color-accent); border-bottom: 2px solid var(--border-color); padding-bottom: var(--space-sm); margin-bottom: var(--space-lg);">
            {{ $page->title }}
        </h1>
        <div style="color: var(--text-secondary); line-height: 1.8; font-size: 1.05rem; white-space: pre-line;">
            {{ $page->content }}
        </div>
    </article>
</div>
@endsection
