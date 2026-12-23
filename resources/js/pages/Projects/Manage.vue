<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
    projects: Array<{
        id: number;
        title: string;
        description: string;
        category: string;
        project_url: string | null;
    }>;
}>();
</script>

<template>
    <Head title="Manage Projects" />
    <div class="p-4">
        <h1 class="text-xl font-semibold">Manage Projects</h1>
        <p>{{ projects.length }} project(s) saved.</p>
    </div>
</template>