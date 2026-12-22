<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Nytt dokument" />

    <div class="mx-auto w-full max-w-3xl p-6">
        <h1 class="text-2xl font-bold">Nytt dokument</h1>

        <Form
            action="/documents"
            method="post"
            #default="{ errors, processing }"
            class="mt-6 space-y-6"
        >
            <div>
                <label for="file" class="block text-sm font-medium">
                    Last opp fil (.txt, .md eller .pdf, maks 2 MB)
                </label>
                <input
                    id="file"
                    name="file"
                    type="file"
                    accept=".txt,.md,.pdf"
                    class="mt-1 block w-full text-sm"
                />
                <p v-if="errors.file" class="text-sm text-red-600">
                    {{ errors.file }}
                </p>
                <p class="mt-1 text-sm opacity-70">
                    Eller skriv inn tittel og tekst under. Er en fil valgt,
                    brukes den.
                </p>
            </div>

            <div>
                <label for="title" class="block text-sm font-medium">
                    Tittel (valgfri ved filopplasting)
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    class="mt-1 w-full rounded border p-2"
                />
                <p v-if="errors.title" class="text-sm text-red-600">
                    {{ errors.title }}
                </p>
            </div>

            <div>
                <label for="source_url" class="block text-sm font-medium">
                    Kilde (valgfritt)
                </label>
                <input
                    id="source_url"
                    name="source_url"
                    type="text"
                    class="mt-1 w-full rounded border p-2"
                />
                <p v-if="errors.source_url" class="text-sm text-red-600">
                    {{ errors.source_url }}
                </p>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium">
                    Innhold (hvis du ikke laster opp fil)
                </label>
                <textarea
                    id="content"
                    name="content"
                    rows="10"
                    class="mt-1 w-full rounded border p-2"
                />
                <p v-if="errors.content" class="text-sm text-red-600">
                    {{ errors.content }}
                </p>
            </div>

            <div class="flex items-center gap-4">
                <button
                    type="submit"
                    :disabled="processing"
                    class="rounded border px-3 py-2"
                >
                    {{ processing ? 'Laster opp …' : 'Lagre' }}
                </button>
                <Link href="/documents" class="text-sm underline">
                    Avbryt
                </Link>
            </div>
        </Form>
    </div>
</template>
