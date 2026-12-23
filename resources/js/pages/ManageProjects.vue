<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { FormKit } from '@formkit/vue';
import {
    ExternalLink,
    FolderKanban,
    Pencil,
    Plus,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

const props = defineProps<{
    projects: Project[];
    errors: Record<string, string>;
}>();

const editingProject = ref<Project | null>(null);
const searchQuery = ref('');
const formValues = ref({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

const filteredProjects = computed(() => {
    if (!searchQuery.value.trim()) return props.projects;
    const q = searchQuery.value.toLowerCase();
    return props.projects.filter(
        (p) =>
            p.title.toLowerCase().includes(q) ||
            p.category.toLowerCase().includes(q) ||
            p.description.toLowerCase().includes(q)
    );
});

const startEdit = (project: Project) => {
    editingProject.value = project;
    formValues.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        project_url: project.project_url ?? '',
    };
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const cancelEdit = () => {
    editingProject.value = null;
    formValues.value = { title: '', description: '', category: '', project_url: '' };
};

const submitProject = (fields: typeof formValues.value) => {
    if (editingProject.value) {
        router.put(`/projects/${editingProject.value.id}`, fields, {
            preserveScroll: true,
            onSuccess: () => cancelEdit(),
        });
    } else {
        router.post('/projects', fields, {
            preserveScroll: true,
            onSuccess: () => cancelEdit(),
        });
    }
};

const deleteProject = (id: number) => {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`, { preserveScroll: true });
    }
};

const inputClasses =
    'w-full rounded-lg border border-neutral-300 bg-white px-3.5 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 dark:border-neutral-800 dark:bg-neutral-950/70 dark:text-white dark:placeholder:text-neutral-500 dark:focus:border-emerald-500/60';
const labelClasses =
    'mb-1.5 block text-xs font-medium text-neutral-700 dark:text-neutral-300';
</script>

<template>
    <Head title="Manage Projects" />

    <div class="mx-auto w-full max-w-6xl space-y-6 p-6 lg:p-8">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-neutral-900 dark:text-white">
                    Manage Projects
                </h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Add, edit, or delete projects displayed on your public portfolio.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs text-neutral-600 dark:text-neutral-400">
                <span
                    class="rounded-lg border border-neutral-200 bg-white px-3 py-1.5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900/60"
                >
                    Saved Projects:
                    <strong class="ml-1 text-neutral-900 dark:text-white">{{
                        projects.length
                    }}</strong>
                </span>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="grid items-start gap-6 lg:grid-cols-12">
            <!-- Left Column: FormKit Project Form -->
            <div
                :class="[
                    'rounded-2xl border p-6 shadow-sm transition lg:sticky lg:top-6 lg:col-span-5',
                    editingProject
                        ? 'border-emerald-500/50 bg-emerald-50/40 dark:border-emerald-500/40 dark:bg-neutral-900/80'
                        : 'border-neutral-200 bg-white dark:border-neutral-800/90 dark:bg-neutral-900/40',
                ]"
            >
                <div class="mb-5 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-600 ring-1 ring-inset ring-emerald-500/30 dark:text-emerald-400"
                        >
                            <Pencil v-if="editingProject" class="h-4 w-4" />
                            <Plus v-else class="h-4 w-4" />
                        </div>
                        <h2 class="text-base font-semibold text-neutral-900 dark:text-white">
                            {{ editingProject ? 'Edit Project' : 'Add New Project' }}
                        </h2>
                    </div>

                    <button
                        v-if="editingProject"
                        type="button"
                        @click="cancelEdit"
                        class="inline-flex items-center gap-1 rounded-lg border border-neutral-300 bg-neutral-100 px-2.5 py-1 text-xs font-medium text-neutral-700 transition hover:bg-neutral-200 dark:border-neutral-700 dark:bg-neutral-800/70 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white"
                    >
                        <X class="h-3.5 w-3.5" />
                        Cancel
                    </button>
                </div>

                <!-- Server-side validation error display -->
                <div
                    v-if="Object.keys(errors).length > 0"
                    class="mb-4 rounded-xl border border-red-300 bg-red-50 p-3 text-xs text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400"
                >
                    <ul class="list-disc space-y-1 pl-4">
                        <li v-for="(error, key) in errors" :key="key">{{ error }}</li>
                    </ul>
                </div>

                <FormKit
                    type="form"
                    v-model="formValues"
                    :submit-label="editingProject ? 'Update Project' : 'Save Project'"
                    @submit="submitProject"
                    :actions="true"
                    :submit-attrs="{
                        inputClass:
                            '!bg-emerald-600 hover:!bg-emerald-500 !text-white !w-full !rounded-lg !px-4 !py-2.5 !text-sm !font-medium !mt-5 !border-0 transition cursor-pointer',
                    }"
                >
                    <div class="space-y-4">
                        <FormKit
                            type="text"
                            name="title"
                            label="Project Title"
                            placeholder="e.g. Sales Forecasting System"
                            :label-class="labelClasses"
                            :input-class="inputClasses"
                        />

                        <FormKit
                            type="text"
                            name="category"
                            label="Category"
                            placeholder="e.g. Web System / UI/UX"
                            :label-class="labelClasses"
                            :input-class="inputClasses"
                        />

                        <FormKit
                            type="url"
                            name="project_url"
                            label="Project URL (Optional)"
                            placeholder="https://github.com/..."
                            :label-class="labelClasses"
                            :input-class="inputClasses"
                        />

                        <FormKit
                            type="textarea"
                            name="description"
                            label="Description"
                            rows="4"
                            placeholder="Briefly describe the project and your role..."
                            :label-class="labelClasses"
                            :input-class="inputClasses"
                        />
                    </div>
                </FormKit>
            </div>

            <!-- Right Column: Saved Projects List -->
            <div class="space-y-4 lg:col-span-7">
                <!-- Search Bar -->
                <div
                    v-if="projects.length > 0"
                    class="flex items-center justify-between gap-3 rounded-xl border border-neutral-200 bg-white p-3 shadow-sm dark:border-neutral-800/80 dark:bg-neutral-900/40"
                >
                    <div class="relative w-full">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-neutral-400 dark:text-neutral-500"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search projects by title, category, or description..."
                            class="w-full rounded-lg border border-neutral-300 bg-white py-1.5 pr-3 pl-9 text-sm text-neutral-900 placeholder:text-neutral-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 dark:border-neutral-800 dark:bg-neutral-950/70 dark:text-white dark:placeholder:text-neutral-500"
                        />
                    </div>
                </div>

                <!-- Empty State: No Projects -->
                <div
                    v-if="projects.length === 0"
                    class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-16 text-center dark:border-neutral-800 dark:bg-neutral-900/20"
                >
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-neutral-100 text-neutral-500 dark:bg-neutral-800/70 dark:text-neutral-400"
                    >
                        <FolderKanban class="h-6 w-6" />
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-neutral-900 dark:text-white">
                        No projects yet
                    </h3>
                    <p class="mt-1 max-w-sm text-xs text-neutral-500 dark:text-neutral-400">
                        Use the form on the left to add your first project to your portfolio.
                    </p>
                </div>

                <!-- Empty State: No Search Matches -->
                <div
                    v-else-if="filteredProjects.length === 0"
                    class="rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-12 text-center dark:border-neutral-800 dark:bg-neutral-900/20"
                >
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        No projects match "{{ searchQuery }}".
                    </p>
                    <button
                        type="button"
                        @click="searchQuery = ''"
                        class="mt-3 text-xs font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300"
                    >
                        Clear search
                    </button>
                </div>

                <!-- Projects Cards -->
                <div v-else class="space-y-4">
                    <article
                        v-for="project in filteredProjects"
                        :key="project.id"
                        :class="[
                            'rounded-2xl border p-5 shadow-sm transition',
                            editingProject?.id === project.id
                                ? 'border-emerald-500/50 bg-emerald-50/50 dark:bg-emerald-500/5'
                                : 'border-neutral-200 bg-white hover:border-neutral-300 dark:border-neutral-800/90 dark:bg-neutral-900/40 dark:hover:border-neutral-700',
                        ]"
                    >
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 ring-1 ring-inset ring-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-400 dark:ring-emerald-500/30"
                                    >
                                        {{ project.category }}
                                    </span>
                                    <span
                                        v-if="editingProject?.id === project.id"
                                        class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400"
                                    >
                                        • Editing
                                    </span>
                                </div>

                                <h3 class="text-base font-semibold text-neutral-900 dark:text-white">
                                    {{ project.title }}
                                </h3>
                            </div>

                            <!-- Actions -->
                            <div class="flex shrink-0 items-center gap-2">
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 rounded-lg border border-neutral-300 bg-neutral-50 px-2.5 py-1.5 text-xs font-medium text-neutral-700 transition hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800/70 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:hover:text-white"
                                    title="Open project link"
                                >
                                    <ExternalLink class="h-3.5 w-3.5" />
                                    Link
                                </a>

                                <button
                                    type="button"
                                    @click="startEdit(project)"
                                    class="inline-flex items-center gap-1 rounded-lg border border-neutral-300 bg-neutral-50 px-2.5 py-1.5 text-xs font-medium text-neutral-700 transition hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800/70 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:hover:text-white"
                                >
                                    <Pencil class="h-3.5 w-3.5" />
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    @click="deleteProject(project.id)"
                                    class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:hover:border-red-500/40 dark:hover:bg-red-500/20"
                                >
                                    <Trash2 class="h-3.5 w-3.5" />
                                    Delete
                                </button>
                            </div>
                        </div>

                        <p class="mt-3 text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                            {{ project.description }}
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </div>
</template>