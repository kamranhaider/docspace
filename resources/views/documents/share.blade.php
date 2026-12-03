
@extends('layouts.app')

@section('title', 'Share Document - DocSpace')

@section('styles')
<style>
    .share-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #e9efff;
        color: #3451b2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
    }

    .search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,.08);
        max-height: 300px;
        overflow-y: auto;
    }

    .search-result-item {
        padding: 12px 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .search-result-item:hover {
        background: #f8f9fa;
    }

    .user-row {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .user-row:last-child {
        border-bottom: 0;
    }
</style>
@endsection

@section('content')

<div class="share-container">

    <div class="mb-4">
        <a href="{{ route('documents.edit', $document) }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Back to Document
        </a>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <h3 class="mb-1">Share Document</h3>
                <p class="text-muted mb-0">
                    Manage who can access this document.
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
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

    <!-- Document Information -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div>
                    <h5 class="mb-1">{{ $document->title }}</h5>
                    <small class="text-muted">
                        Document owner: {{ auth()->user()->name }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Add People -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="mb-3">Add people</h5>

            <form action="{{ route('documents.share.store', $document) }}"
                  method="POST"
                  id="share-form">

                @csrf

                <input type="hidden"
                       name="user_id"
                       id="selected-user-id">

                <div class="position-relative mb-3">

                    <input type="text"
                           id="user-search"
                           class="form-control"
                           placeholder="Search by name or email..."
                           autocomplete="off">

                    <div id="search-results"
                         class="search-results d-none"></div>

                </div>

                <div id="selected-user"
                     class="alert alert-light border d-none">

                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar" id="selected-avatar"></div>

                        <div class="flex-grow-1">
                            <strong id="selected-name"></strong>
                            <div class="small text-muted"
                                 id="selected-email"></div>
                        </div>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                id="clear-selection">
                            Change
                        </button>
                    </div>
                </div>

                <div class="row align-items-end">

                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="form-label">Permission</label>

                        <select name="permission"
                                class="form-select"
                                required>
                            <option value="view">Viewer - Can view</option>
                            <option value="edit">Editor - Can edit</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <button type="submit"
                                class="btn btn-primary w-100"
                                id="share-button"
                                disabled>
                            <i class="bi bi-person-plus"></i>
                            Share Document
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>

    <!-- People With Access -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="mb-1">People with access</h5>

            <p class="text-muted small mb-3">
                Users who can access this document.
            </p>

            <!-- Owner -->
            <div class="d-flex align-items-center user-row">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="flex-grow-1 ms-3">
                    <strong>{{ auth()->user()->name }}</strong>
                    <div class="small text-muted">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <span class="badge bg-secondary">Owner</span>

            </div>

            @forelse($sharedUsers as $share)

                @if($share->user)

                    <div class="d-flex align-items-center user-row">

                        <div class="user-avatar">
                            {{ strtoupper(substr($share->user->name, 0, 1)) }}
                        </div>

                        <div class="flex-grow-1 ms-3">
                            <strong>{{ $share->user->name }}</strong>
                            <div class="small text-muted">
                                {{ $share->user->email }}
                            </div>
                        </div>

                        <span class="badge {{ $share->permission == 'edit' ? 'bg-primary' : 'bg-info' }} me-3">
                            {{ ucfirst($share->permission) }}
                        </span>

                        <form action="{{ route('documents.share.remove', [$document, $share->user]) }}"
                              method="POST"
                              onsubmit="return confirm('Remove this user\\'s access?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Remove access">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </div>

                @endif

            @empty

                <div class="text-center text-muted py-4">
                    <i class="bi bi-people fs-2"></i>
                    <p class="mb-0 mt-2">
                        This document has not been shared with anyone yet.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('user-search');
    const resultsBox = document.getElementById('search-results');
    const selectedUserId = document.getElementById('selected-user-id');
    const selectedBox = document.getElementById('selected-user');
    const shareButton = document.getElementById('share-button');

    let searchTimeout = null;

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        const query = this.value.trim();

        selectedUserId.value = '';
        selectedBox.classList.add('d-none');
        shareButton.disabled = true;

        if (query.length < 2) {
            resultsBox.classList.add('d-none');
            return;
        }

        resultsBox.innerHTML =
            '<div class="p-3 text-muted">Searching...</div>';

        resultsBox.classList.remove('d-none');

        searchTimeout = setTimeout(function () {

            fetch('{{ route("users.search") }}?q=' + encodeURIComponent(query), {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Search failed');
                }
                return response.json();
            })
            .then(users => {

                resultsBox.innerHTML = '';

                if (users.length === 0) {
                    resultsBox.innerHTML =
                        '<div class="p-3 text-muted">No users found.</div>';
                    return;
                }

                users.forEach(user => {

                    const item = document.createElement('div');
                    item.className = 'search-result-item';

                    const avatar = document.createElement('div');
                    avatar.className = 'user-avatar';
                    avatar.textContent = user.name.charAt(0).toUpperCase();

                    const details = document.createElement('div');

                    const name = document.createElement('strong');
                    name.textContent = user.name;

                    const email = document.createElement('div');
                    email.className = 'small text-muted';
                    email.textContent = user.email;

                    details.appendChild(name);
                    details.appendChild(email);

                    item.appendChild(avatar);
                    item.appendChild(details);

                    item.addEventListener('click', function () {
                        selectUser(user);
                    });

                    resultsBox.appendChild(item);
                });

            })
            .catch(() => {
                resultsBox.innerHTML =
                    '<div class="p-3 text-danger">Unable to search users. Please try again.</div>';
            });

        }, 300);

    });

    function selectUser(user) {

        selectedUserId.value = user.id;

        document.getElementById('selected-name').textContent = user.name;
        document.getElementById('selected-email').textContent = user.email;
        document.getElementById('selected-avatar').textContent =
            user.name.charAt(0).toUpperCase();

        selectedBox.classList.remove('d-none');
        resultsBox.classList.add('d-none');

        shareButton.disabled = false;
    }

    document.getElementById('clear-selection')
        .addEventListener('click', function () {

            selectedUserId.value = '';
            selectedBox.classList.add('d-none');
            searchInput.value = '';
            searchInput.focus();
            shareButton.disabled = true;

        });

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.position-relative')) {
            resultsBox.classList.add('d-none');
        }

    });

});
</script>
@endsection
