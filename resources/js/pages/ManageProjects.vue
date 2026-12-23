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
const showForm = ref(false);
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

const openCreate = () => {
    editingProject.value = null;
    formValues.value = { title: '', description: '', category: '', project_url: '' };
    showForm.value = true;
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const startEdit = (project: Project) => {
    editingProject.value = project;
    formValues.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        project_url: project.project_url ?? '',
    };
    showForm.value = true;
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const cancelEdit = () => {
    editingProject.value = null;
    formValues.value = { title: '', description: '', category: '', project_url: '' };
    showForm.value = false;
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
    'w-full rounded-xl border border-[#2D3F0E]/80 bg-[#0A0C09]/55 px-3.5 py-2 text-sm text-white placeholder:text-[#6E7868] outline-none backdrop-blur-md transition focus:border-[#8CB31D] focus:ring-2 focus:ring-[#8CB31D]/20';
const labelClasses =
    'mb-1.5 block text-xs font-medium text-[#C7D1BF]';
</script>

<template>
    <Head title="Manage Projects" />

    <div class="relative min-h-full overflow-hidden bg-[#0A0C09] text-[#E8EDE2]">
        <!-- Ambient Glass Orbs -->
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-24 left-1/3 h-80 w-80 rounded-full bg-[#2D3F0E]/55 blur-[110px]" />
            <div class="absolute bottom-0 -right-24 h-80 w-80 rounded-full bg-[#8CB31D]/15 blur-[110px]" />
        </div>

        <div class="relative z-10 mx-auto w-full max-w-6xl space-y-6 p-6 lg:p-8">
            <!-- Full-Width Glass Toolbar -->
            <div
                class="flex flex-col gap-4 rounded-2xl border border-[#8CB31D]/20 bg-[#1B1F1A]/55 p-4 shadow-[0_8px_32px_0_rgba(0,0,0,0.4)] backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#8CB31D]/35 bg-[#2D3F0E]/55 text-[#8CB31D]"
                    >
                        <FolderKanban class="h-5 w-5" />
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-white">Projects</h1>
                        <p class="text-xs text-[#A8B3A0]">
                            {{ projects.length }} total saved
                        </p>
                    </div>
                </div>

                <div class="flex flex-1 flex-wrap items-center justify-end gap-3">
                    <div class="relative w-full sm:max-w-xs">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-[#A8B3A0]"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Filter projects..."
                            class="w-full rounded-xl border border-[#2D3F0E]/80 bg-[#0A0C09]/55 py-1.5 pr-3 pl-9 text-sm text-white placeholder:text-[#6E7868] outline-none transition focus:border-[#8CB31D]"
                        />
                    </div>

                    <button
                        type="button"
                        @click="showForm && !editingProject ? cancelEdit() : openCreate()"
                        class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl bg-[#8CB31D] px-4 py-2 text-xs font-semibold text-[#0A0C09] shadow-[0_4px_16px_rgba(140,179,29,0.28)] transition hover:bg-[#9EC724]"
                    >
                        <Plus class="h-4 w-4" />
                        New Project
                    </button>
                </div>
            </div>

            <!-- Collapsible Wide Top Editor Drawer -->
            <div
                v-if="showForm || Object.keys(errors).length > 0"
                class="rounded-3xl border border-[#8CB31D]/45 bg-[#1B1F1A]/65 p-6 shadow-[0_8px_32px_0_rgba(0,0,0,0.45)] ring-1 ring-inset ring-[#8CB31D]/20 backdrop-blur-xl"
            >
                <div class="mb-5 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#8CB31D]/40 bg-[#2D3F0E]/60 text-[#8CB31D]"
                        >
                            <Pencil v-if="editingProject" class="h-4 w-4" />
                            <Plus v-else class="h-4 w-4" />
                        </div>
                        <h2 class="text-base font-semibold text-white">
                            {{ editingProject ? `Edit: ${editingProject.title}` : 'Create New Project' }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        @click="cancelEdit"
                        class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-[#8CB31D]/25 bg-[#0A0C09]/55 px-3 py-1 text-xs font-medium text-[#E8EDE2] transition hover:border-[#8CB31D]/60 hover:text-[#8CB31D]"
                    >
                        <X class="h-3.5 w-3.5" />
                        Close
                    </button>
                </div>

                <div
                    v-if="Object.keys(errors).length > 0"
                    class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-3 text-xs text-red-400"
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
                            '!bg-[#8CB31D] hover:!bg-[#9EC724] !text-[#0A0C09] !rounded-xl !px-6 !py-2.5 !text-sm !font-semibold !mt-5 !border-0 shadow-[0_4px_16px_rgba(140,179,29,0.28)] transition cursor-pointer',
                    }"
                >
                    <div class="grid gap-4 md:grid-cols-3">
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
                        <div class="md:col-span-3">
                            <FormKit
                                type="textarea"
                                name="description"
                                label="Description"
                                rows="3"
                                placeholder="Briefly describe the project and your role..."
                                :label-class="labelClasses"
                                :input-class="inputClasses"
                            />
                        </div>
                    </div>
                </FormKit>
            </div>

            <!-- Empty State -->
            <div
                v-if="projects.length === 0"
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-[#8CB31D]/25 bg-[#1B1F1A]/40 px-6 py-20 text-center backdrop-blur-xl"
            >
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-full border border-[#8CB31D]/30 bg-[#0A0C09]/60 text-[#8CB31D]"
                >
                    <FolderKanban class="h-6 w-6" />
                </div>
                <h3 class="mt-4 text-sm font-semibold text-white">No projects yet</h3>
                <p class="mt-1 max-w-sm text-xs text-[#A8B3A0]">
                    Click "New Project" in the toolbar above to add your first portfolio item.
                </p>
            </div>

            <div
                v-else-if="filteredProjects.length === 0"
                class="rounded-3xl border border-dashed border-[#8CB31D]/25 bg-[#1B1F1A]/40 px-6 py-14 text-center backdrop-blur-xl"
            >
                <p class="text-sm text-[#A8B3A0]">No projects match "{{ searchQuery }}".</p>
                <button
                    type="button"
                    @click="searchQuery = ''"
                    class="mt-3 cursor-pointer text-xs font-medium text-[#8CB31D] hover:underline"
                >
                    Clear search
                </button>
            </div>

            <!-- Responsive Multi-Column Project Card Grid -->
            <div v-else class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="project in filteredProjects"
                    :key="project.id"
                    :class="[
                        'flex flex-col justify-between rounded-3xl border p-5 shadow-[0_8px_32px_0_rgba(0,0,0,0.35)] backdrop-blur-xl transition',
                        editingProject?.id === project.id
                            ? 'border-[#8CB31D]/60 bg-[#2D3F0E]/35'
                            : 'border-[#8CB31D]/20 bg-[#1B1F1A]/50 hover:border-[#8CB31D]/50',
                    ]"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="inline-flex items-center rounded-full border border-[#8CB31D]/35 bg-[#2D3F0E]/60 px-2.5 py-0.5 text-[11px] font-medium text-[#8CB31D]"
                            >
                                {{ project.category }}
                            </span>
                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="rounded-lg border border-[#8CB31D]/20 bg-[#0A0C09]/50 p-1.5 text-[#E8EDE2] transition hover:border-[#8CB31D]/60 hover:text-[#8CB31D]"
                                title="Open project link"
                            >
                                <ExternalLink class="h-3.5 w-3.5" />
                            </a>
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-white">{{ project.title }}</h3>
                        <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-[#A8B3A0]">
                            {{ project.description }}
                        </p>
                    </div>

                    <div class="mt-5 flex items-center gap-2 border-t border-[#8CB31D]/15 pt-4">
                        <button
                            type="button"
                            @click="startEdit(project)"
                            class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1 rounded-xl border border-[#8CB31D]/25 bg-[#0A0C09]/50 py-1.5 text-xs font-medium text-[#E8EDE2] transition hover:border-[#8CB31D]/60 hover:text-[#8CB31D]"
                        >
                            <Pencil class="h-3.5 w-3.5" />
                            Edit
                        </button>

                        <button
                            type="button"
                            @click="deleteProject(project.id)"
                            class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1 rounded-xl border border-red-500/30 bg-red-500/10 py-1.5 text-xs font-medium text-red-400 transition hover:border-red-500/50 hover:bg-red-500/20"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            Delete
                        </button>
                    </div>
                </article>
            </div>
        </div>
    </div>
</template>