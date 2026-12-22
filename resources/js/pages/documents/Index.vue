<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

defineProps<{
    documents: {
        id: number;
        title: string;
        source_url: string | null;
        created_at: string;
    }[];
}>();

const formatDate = (value: string) =>
    new Date(value).toLocaleDateString('nb-NO');

const destroy = (id: number) => {
    router.delete(`/documents/${id}`, {
        onBefore: () => confirm('Er du sikker på at du vil slette dokumentet?'),
    });
};
</script>

<template>
    <Head title="Dokumenter" />

    <div class="mx-auto max-w-3xl p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Dokumenter</h1>

            <Link
                href="/documents/create"
                class="rounded border px-3 py-2 text-sm"
            >
                Nytt dokument
            </Link>
        </div>

        <p v-if="documents.length === 0" class="mt-6 text-sm opacity-70">
            Du har ingen dokumenter ennå.
        </p>

        <ul v-else class="mt-6 divide-y">
            <li
                v-for="doc in documents"
                :key="doc.id"
                class="flex items-center justify-between gap-4 py-3"
            >
                <div>
                    <div class="font-medium">{{ doc.title }}</div>
                    <div class="text-sm opacity-70">
                        {{ formatDate(doc.created_at) }}
                        <span v-if="doc.source_url">
                            · {{ doc.source_url }}</span
                        >
                    </div>
                </div>
                <div class="flex gap-3 text-sm">
                    <Link :href="`/documents/${doc.id}/edit`" class="underline">
                        Rediger
                    </Link>
                    <button
                        type="button"
                        class="text-red-600 underline"
                        @click="destroy(doc.id)"
                    >
                        Slett
                    </button>
                </div>
            </li>
        </ul>
    </div>
</template>
