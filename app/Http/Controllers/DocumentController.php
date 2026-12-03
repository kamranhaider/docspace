<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = auth()->user()
            ->documents()
            ->latest('updated_at')
            ->get();

        $sharedDocuments = auth()->user()
            ->sharedDocuments()
            ->latest('documents.updated_at')
            ->get();

        return view('documents.index', compact(
            'documents',
            'sharedDocuments'
        ));
    }

    public function store(Request $request)
    {
        $document = auth()->user()->documents()->create([
            'title' => 'Untitled Document',
            'content' => null,
        ]);

        return redirect()->route('documents.edit', $document);
    }

    public function edit(Document $document)
    {
        $userId = auth()->id();

        $isOwner = $document->user_id == $userId;

        $share = $document->shares()
            ->where('user_id', $userId)
            ->first();

        abort_unless($isOwner || $share, 403);

        $permission = $isOwner ? 'owner' : $share->permission;

        return view('documents.edit', compact('document', 'permission'));
    }

    public function update(Request $request, Document $document)
    {
        $userId = auth()->id();

        $isOwner = $document->user_id == $userId;

        $share = $document->shares()
            ->where('user_id', $userId)
            ->first();

        $canEdit = $isOwner || ($share && $share->permission == 'edit');

        abort_unless($canEdit, 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $document->update($data);

        return redirect()
            ->route('documents.edit', $document)
            ->with('success', 'Document saved successfully.');
    }

    public function rename(Request $request, Document $document)
    {
        abort_unless($document->user_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $document->update(['title' => $data['title']]);

        return redirect()->route('dashboard')
            ->with('success', 'Document renamed successfully.');
    }


public function sharePage(Document $document)
{
    abort_unless($document->user_id == auth()->id(), 403);

    $sharedUsers = $document->shares()
        ->with('user')
        ->latest()
        ->get();

    return view('documents.share', compact(
        'document',
        'sharedUsers'
    ));
}


public function searchUsers(Request $request)
{
    $search = $request->get('q');

    if (!$search || strlen($search) < 2) {
        return response()->json([]);
    }

    $users = User::where('id', '!=', auth()->id())
        ->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
        })
        ->select('id', 'name', 'email')
        ->limit(10)
        ->get();

    return response()->json($users);
}


public function share(Request $request, Document $document)
{
    abort_unless($document->user_id == auth()->id(), 403);

    $data = $request->validate([
        'user_id' => 'required|exists:users,id',
        'permission' => 'required|in:view,edit',
    ]);

    if ($data['user_id'] == auth()->id()) {
        return back()->withErrors([
            'user_id' => 'You cannot share a document with yourself.'
        ]);
    }

    $document->shares()->updateOrCreate(
        ['user_id' => $data['user_id']],
        ['permission' => $data['permission']]
    );

    return back()->with('success', 'Document shared successfully.');
}


public function removeShare(Document $document, User $user)
{
    abort_unless($document->user_id == auth()->id(), 403);

    $document->shares()
        ->where('user_id', $user->id)
        ->delete();

    return back()->with('success', 'Access removed successfully.');
}


}
