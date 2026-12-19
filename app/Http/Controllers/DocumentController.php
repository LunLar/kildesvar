<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('documents/Index', [
            'documents' => $request->user()
                ->documents()
                ->latest()
                ->get(['id', 'title', 'source_url', 'created_at']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('documents/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'content' => ['required', 'string'],
        ]);

        $request->user()->documents()->create($validated);

        return to_route('documents.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document): void
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document): void
    {
        //
    }
}
