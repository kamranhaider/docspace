
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'DocSpace')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">
          @yield('styles')
</head>
<body class="bg-light">

<div class="d-flex min-vh-100">

    <aside class="bg-white border-end p-3" style="width:250px;">
        <h4 class="fw-bold mb-4">DocSpace</h4>

        <a href="{{ route('dashboard') }}"
           class="d-block text-decoration-none text-dark mb-3">
            <i class="bi bi-house-door me-2"></i> My Documents
        </a>

        <a href="{{ route('dashboard') }}#shared"
           class="d-block text-decoration-none text-dark mb-3">
            <i class="bi bi-people me-2"></i> Shared with Me
        </a>
        <form method="Post" action= "{{ route('logout') }}">@csrf
        <button type="submit"
           class="d-block text-decoration-none text-dark mb-3">
            <i class="bi bi-exit me-2"></i> Logout</button>
        </form>
    </aside>

    <main class="flex-grow-1">
        <nav class="navbar bg-white border-bottom px-4">
            <span class="fw-semibold">Workspace</span>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle"
                        data-bs-toggle="dropdown">
                    {{ auth()->user()->name ?? '' }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                    </li>
                </ul>

                <form id="logout-form" action="{{ route('logout') }}"
                      method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </nav>

        <div class="container-fluid p-4">
            @yield('content')
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ mix('js/app.js') }}"></script>
@yield('scripts')
<script>
    const editor = new Editor({
    element: editorElement,

    extensions: [
        StarterKit,
        Underline
    ],

    editable: editorElement.dataset.editable === 'true',

    content: initialContent || {
        type: 'doc',
        content: [
            {
                type: 'paragraph',
                content: []
            }
        ]
    },

    onUpdate: ({ editor }) => {
        contentInput.value = JSON.stringify(editor.getJSON());
    }
});
</script>
</body>
</html>
