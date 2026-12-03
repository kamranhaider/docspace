
@extends('layouts.app')

@section('title', $document->title . ' - DocSpace')

@section('styles')
<style>
    .document-editor {
        min-height: 500px;
        background: #fff;
        padding: 25px;
        outline: none;
        font-size: 16px;
        line-height: 1.7;
    }

    .document-editor .tiptap {
        min-height: 450px;
        outline: none;
    }

    .document-editor h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .document-editor h2 {
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .document-editor h3 {
        font-size: 1.3rem;
        font-weight: 600;
    }

    .document-editor ul,
    .document-editor ol {
        padding-left: 2rem;
    }

    .editor-toolbar {
        background: #f8f9fa;
        padding: 10px;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .editor-toolbar button {
        min-width: 38px;
    }

    .editor-toolbar button:hover {
        background: #e9ecef;
    }
</style>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>

        <h3 class="mt-2 mb-0">Document Editor</h3>
        <small class="text-muted">Edit and manage your document</small>
    </div>
<div class="d-flex gap-2">

    @if($permission === 'owner')
        <a href="{{ route('documents.share', $document) }}"
           class="btn btn-outline-primary">
            <i class="bi bi-people"></i> Share
        </a>
    @endif

    @if($permission !== 'view')
        <button type="submit"
                form="document-form"
                class="btn btn-primary">
            <i class="bi bi-save"></i> Save Document
        </button>
    @endif

</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <form id="document-form"
          action="{{ route('documents.update', $document) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card-header bg-white p-3">
            <input
    type="text"
    name="title"
    class="form-control form-control-lg border-0 fw-semibold"
    value="{{ old('title', $document->title) }}"
    required
    maxlength="255"
    {{ $permission === 'view' ? 'readonly' : '' }}
>
        </div>

        <input
            type="hidden"
            name="content"
            id="document-content"
            value="{{ old('content', $document->content) }}"
        >

        @if($permission !== 'view')
    <div class="editor-toolbar">

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="bold"><strong>B</strong></button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="italic"><em>I</em></button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="underline"><u>U</u></button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="h1">H1</button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="h2">H2</button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="h3">H3</button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="bullet">
            <i class="bi bi-list-ul"></i> Bullet List
        </button>

        <button type="button" class="btn btn-sm btn-outline-secondary"
                data-command="ordered">
            <i class="bi bi-list-ol"></i> Numbered List
        </button>

    </div>
@endif

        <div id="tiptap-editor"
     class="document-editor"
     data-editable="{{ $permission !== 'view' ? 'true' : 'false' }}">
</div>

    </form>
</div>

@endsection
