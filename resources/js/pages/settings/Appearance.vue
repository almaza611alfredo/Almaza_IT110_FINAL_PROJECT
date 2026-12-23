<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Monitor, Moon, Sun } from '@lucide/vue';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const options = [
    { value: 'light', label: 'Light', icon: Sun },
    { value: 'dark', label: 'Dark', icon: Moon },
    { value: 'system', label: 'System', icon: Monitor },
] as const;
</script>

<template>
    <Head title="Appearance settings" />

    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-medium text-neutral-900 dark:text-white">
                Appearance settings
            </h2>
            <p class="text-sm text-neutral-600 dark:text-neutral-400">
                Update your account's appearance settings.
            </p>
        </div>

        <div class="inline-flex gap-1 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800">
            <button
                v-for="option in options"
                :key="option.value"
                @click="updateAppearance(option.value)"
                type="button"
                :class="[
                    'flex items-center gap-2 rounded-md px-3.5 py-2 text-sm font-medium transition-colors',
                    appearance === option.value
                        ? 'bg-white text-neutral-900 shadow-sm dark:bg-neutral-950 dark:text-white'
                        : 'text-neutral-600 hover:bg-neutral-200/60 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-700/60 dark:hover:text-white',
                ]"
            >
                <component :is="option.icon" class="h-4 w-4" />
                <span>{{ option.label }}</span>
            </button>
        </div>
    </div>
</template>