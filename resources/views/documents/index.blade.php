
@extends('layouts.app')

@section('title', 'My Documents - DocSpace')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">My Documents</h3>
        <p class="text-muted mb-0">Create and manage your documents.</p>
    </div>

    <form action="{{ route('documents.store') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Document
    </button>
</form>
</div>

<div class="row g-3">

    @forelse($documents as $document)
        <div class="col-md-4 col-lg-3">

        <a href="{{ route('documents.edit', $document) }}"
           class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">
                    <i class="bi bi-file-earmark-text fs-2 text-primary"></i>

                    <h6 class="fw-semibold mt-3 mb-2">
                        {{ $document->title }}
                    </h6>

                    <small class="text-muted">
                        Updated {{ $document->updated_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        </a>
        </div>
    @empty
        <div class="col-12">
            <div class="bg-white rounded border p-5 text-center">
                <i class="bi bi-file-earmark-plus display-4 text-muted"></i>
                <h5 class="mt-3">No documents yet</h5>
                <p class="text-muted">Create your first document to get started.</p>
            </div>
        </div>
    @endforelse

</div>

<hr class="my-5" id="shared">

<h4 class="fw-bold mb-3">Shared with Me</h4>

<div class="row g-3">

    @forelse($sharedDocuments as $document)
    <a href="{{ route('documents.edit', $document) }}"
   class="text-decoration-none">
   
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-people fs-2 text-success"></i>

                    <h6 class="fw-semibold mt-3 mb-2">
                        {{ $document->title }}
                    </h6>

                    <small class="text-muted">
                        Owner: {{ $document->owner->name }}
                    </small>

                    <div class="mt-2">
                        <span class="badge bg-secondary">
                            {{ $document->pivot->permission }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
</a>
    @empty
        <p class="text-muted">No documents have been shared with you yet.</p>
    @endforelse

</div>

@endsection
