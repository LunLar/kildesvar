<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    brukere: { id: number; name: string; email: string }[];
}>();

const sok = ref('');

const filtrerte = computed(() =>
    props.brukere.filter((b) =>
        b.name.toLowerCase().includes(sok.value.toLowerCase()),
    ),
);
</script>

<template>
    <Head title="Hei" />

    <div class="p-6">
        <h1 class="text-2xl font-bold">Brukere ({{ filtrerte.length }})</h1>

        <input
            v-model="sok"
            type="text"
            placeholder="Søk på navn"
            class="mt-4 rounded border p-2"
        />

        <ul class="mt-4">
            <li v-for="bruker in filtrerte" :key="bruker.id">
                {{ bruker.name }} ({{ bruker.email }})
            </li>
        </ul>
    </div>
</template>
