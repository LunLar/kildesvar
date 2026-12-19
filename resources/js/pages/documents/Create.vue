<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Nytt dokument" />

    <div class="mx-auto max-w-3xl p-6">
        <h1 class="text-2xl font-bold">Nytt dokument</h1>

        <Form
            action="/documents"
            method="post"
            #default="{ errors, processing }"
            class="mt-6 space-y-4"
        >
            <div>
                <label for="title" class="block text-sm font-medium">
                    Tittel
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
                    Innhold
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
                    Lagre
                </button>
                <Link href="/documents" class="text-sm underline">
                    Avbryt
                </Link>
            </div>
        </Form>
    </div>
</template>
