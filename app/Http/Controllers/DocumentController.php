<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\TextExtractor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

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
    public function store(Request $request, TextExtractor $extractor): RedirectResponse
    {
        $request->user()->documents()->create(
            $this->validatedForStore($request, $extractor),
        );

        return to_route('documents.index');
    }

    /**
     * @return array{title: string, source_url: string|null, content: string}
     */
    private function validatedForStore(Request $request, TextExtractor $extractor): array
    {
        $input = $request->validate([
            'title' => ['nullable', 'string', 'max:255', 'required_without:file'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'content' => ['nullable', 'string', 'required_without:file'],
            'file' => ['nullable', 'file', 'max:2048', 'extensions:txt,md,pdf'],
        ]);

        $file = $request->file('file');
        $title = $input['title'] ?? null;

        if ($file === null) {
            $content = (string) $input['content'];
        } else {
            try {
                $content = $extractor->extract($file);
            } catch (RuntimeException $e) {
                throw ValidationException::withMessages(['file' => $e->getMessage()]);
            } catch (Throwable) {
                throw ValidationException::withMessages([
                    'file' => 'Kunne ikke lese filen. Er den ødelagt eller passordbeskyttet?',
                ]);
            }

            $title ??= pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        }

        return [
            'title' => mb_substr((string) $title, 0, 255),
            'source_url' => $input['source_url'] ?? null,
            'content' => $content,
        ];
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
    public function edit(Document $document): Response
    {
        Gate::authorize('update', $document);

        return Inertia::render('documents/Edit', [
            'document' => $document->only(['id', 'title', 'source_url', 'content']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document): RedirectResponse
    {

        Gate::authorize('update', $document);

        $document->update($this->validated($request));

        return to_route('documents.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        $document->delete();

        return to_route('documents.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'content' => ['required', 'string'],
        ]);
    }
}
