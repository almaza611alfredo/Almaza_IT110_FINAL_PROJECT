<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Moon, Sun } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const toggleTheme = () => {
    const isCurrentlyDark =
        appearance.value === 'dark' ||
        (appearance.value === 'system' &&
            window.matchMedia('(prefers-color-scheme: dark)').matches);

    updateAppearance(isCurrentlyDark ? 'light' : 'dark');
};

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    created_at: string;
}

defineProps<{
    projects: Project[];
    ownerAvatar: string;
}>();

const skills = [
    'Laravel & PHP',
    'Vue.js & Inertia.js',
    'UI/UX Prototyping (Figma)',
    'HCI & WCAG Accessibility Audits',
    'Database Design (MySQL / SQLite)',
    'HTML, CSS & Tailwind CSS',
];

const contactForm = useForm({
    name: '',
    email: '',
    message: '',
});

const submitContact = () => {
    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => contactForm.reset(),
    });
};
</script>

<template>
    <Head title="Jhon Lee Angeles Emboy — Portfolio" />

    <div class="relative min-h-screen overflow-x-hidden bg-neutral-50 text-neutral-900 transition-colors dark:bg-neutral-950 dark:text-neutral-100">
        <!-- Animated Background (z-0 sits above bg-neutral-950, below content) -->
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden" aria-hidden="true">
            <!-- Subtle Dot Grid -->
            <div
                class="absolute inset-0 bg-[radial-gradient(#d4d4d4_1px,transparent_1px)] [background-size:24px_24px] opacity-50 dark:bg-[radial-gradient(#2a2a2a_1px,transparent_1px)] dark:opacity-70"
            />

            <!-- Drifting Emerald Glow Orb 1 -->
            <div
                class="animate-blob absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-emerald-400/25 blur-3xl dark:bg-emerald-500/25"
            />

            <!-- Drifting Teal Glow Orb 2 -->
            <div
                class="animate-blob animation-delay-2000 absolute top-1/3 -right-32 h-[26rem] w-[26rem] rounded-full bg-teal-400/20 blur-3xl dark:bg-teal-500/20"
            />

            <!-- Drifting Emerald Glow Orb 3 -->
            <div
                class="animate-blob animation-delay-4000 absolute -bottom-32 left-1/3 h-96 w-96 rounded-full bg-emerald-300/20 blur-3xl dark:bg-emerald-600/20"
            />
        </div>

        <!-- Navbar -->
        <header class="sticky top-0 z-20 border-b border-neutral-200/80 bg-white/75 backdrop-blur-md dark:border-neutral-800/80 dark:bg-neutral-950/75">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
                <a href="#top" class="text-lg font-semibold tracking-tight text-neutral-900 dark:text-white">
                    Jhon Lee Emboy
                </a>
                <nav class="flex items-center gap-4 sm:gap-6 text-sm text-neutral-600 dark:text-neutral-300">
                    <a href="#skills" class="hidden sm:inline hover:text-neutral-900 dark:hover:text-white transition">Skills</a>
                    <a href="#projects" class="hidden sm:inline hover:text-neutral-900 dark:hover:text-white transition">Projects</a>
                    <a href="#contact" class="hidden sm:inline hover:text-neutral-900 dark:hover:text-white transition">Contact</a>
                    <button
                        @click="toggleTheme"
                        type="button"
                        aria-label="Toggle light and dark mode"
                        class="inline-flex items-center gap-1.5 rounded-md border border-neutral-300 bg-white/80 px-2.5 py-1.5 text-xs font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900/80 dark:text-neutral-200 dark:hover:bg-neutral-800 transition cursor-pointer"
                    >
                        <Sun class="hidden h-3.5 w-3.5 text-amber-400 dark:block" />
                        <Moon class="block h-3.5 w-3.5 text-neutral-600 dark:hidden" />
                        <span class="hidden dark:inline">Light</span>
                        <span class="inline dark:hidden">Dark</span>
                    </button>
                    <Link
                        href="/dashboard"
                        class="rounded-md border border-neutral-300 bg-neutral-100/80 px-3 py-1.5 text-xs font-medium text-neutral-900 hover:bg-neutral-200 dark:border-neutral-700 dark:bg-transparent dark:text-white dark:hover:bg-neutral-800 transition"
                    >
                        Admin Login
                    </Link>
                </nav>
            </div>
        </header>

        <main id="top" class="relative z-10 mx-auto max-w-5xl px-6 py-16 space-y-24">
            <!-- Hero / Profile -->
            <section class="flex flex-col-reverse items-start gap-8 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-2xl space-y-4">
                    <p class="text-sm font-medium text-emerald-600 dark:text-emerald-400">
                        Information Systems Student • Caraga State University
                    </p>
                    <h1 class="text-4xl font-bold tracking-tight text-neutral-900 dark:text-white sm:text-5xl">
                        Hi, I'm Jhon Lee Angeles Emboy.
                    </h1>
                    <p class="text-base leading-relaxed text-neutral-600 dark:text-neutral-400">
                        Based in Butuan City, Philippines, I design and build clean, user-centered web applications,
                        transactional systems (POS), and decision-support tools with a focus on usability and accessibility.
                    </p>
                </div>

                <img
    :src="ownerAvatar"
    alt="Jhon Lee Angeles Emboy"
    class="h-40 w-40 sm:h-56 sm:w-56 shrink-0 rounded-full object-cover border-4 border-emerald-500/30 shadow-xl ring-4 ring-emerald-500/10"
/>
            </section>

            <!-- Skills -->
            <section id="skills" class="space-y-6">
                <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white">Skills & Technologies</h2>
                <div class="flex flex-wrap gap-3">
                    <span
                        v-for="skill in skills"
                        :key="skill"
                        class="rounded-full border border-neutral-200/80 bg-white/80 px-4 py-2 text-sm text-neutral-700 shadow-sm backdrop-blur-sm dark:border-neutral-800/80 dark:bg-neutral-900/70 dark:text-neutral-200"
                    >
                        {{ skill }}
                    </span>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="space-y-6">
                <div class="flex items-end justify-between">
                    <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white">Featured Projects</h2>
                    <span class="text-sm text-neutral-500 dark:text-neutral-400">{{ projects.length }} saved</span>
                </div>

                <div
                    v-if="projects.length === 0"
                    class="rounded-lg border border-dashed border-neutral-300 bg-white/70 p-8 text-center text-neutral-500 backdrop-blur-sm dark:border-neutral-800 dark:bg-neutral-900/40 dark:text-neutral-400"
                >
                    No projects have been published yet.
                </div>

                <div v-else class="grid gap-6 md:grid-cols-2">
                    <article
                        v-for="project in projects"
                        :key="project.id"
                        class="flex flex-col justify-between rounded-xl border border-neutral-200/80 bg-white/80 p-6 shadow-sm backdrop-blur-sm transition hover:border-neutral-300 dark:border-neutral-800/80 dark:bg-neutral-900/60 dark:hover:border-neutral-700"
                    >
                        <div class="space-y-3">
                            <span class="inline-block rounded bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-neutral-800 dark:text-emerald-400">
                                {{ project.category }}
                            </span>
                            <h3 class="text-xl font-semibold text-neutral-900 dark:text-white">
                                {{ project.title }}
                            </h3>
                            <p class="text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                                {{ project.description }}
                            </p>
                        </div>

                        <div v-if="project.project_url" class="mt-6 pt-4 border-t border-neutral-200 dark:border-neutral-800">
                            <a
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-sm font-medium text-emerald-600 hover:underline dark:text-emerald-400"
                            >
                                View Project →
                            </a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Contact Form (Bonus Module) -->
            <section id="contact" class="max-w-xl space-y-6">
                <div>
                    <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white">Get in Touch</h2>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                        Have a project idea or question? Send me a message directly.
                    </p>
                </div>

                <form
                    @submit.prevent="submitContact"
                    class="space-y-4 rounded-xl border border-neutral-200/80 bg-white/80 p-6 shadow-sm backdrop-blur-sm dark:border-neutral-800/80 dark:bg-neutral-900/60"
                >
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Name</label>
                        <input
                            v-model="contactForm.name"
                            type="text"
                            class="mt-1 w-full rounded-md border border-neutral-300 bg-white/90 px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-emerald-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950/90 dark:text-white dark:placeholder:text-neutral-500"
                            placeholder="Your name"
                        />
                        <p v-if="contactForm.errors.name" class="mt-1 text-xs text-red-600 dark:text-red-400">
                            {{ contactForm.errors.name }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Email</label>
                        <input
                            v-model="contactForm.email"
                            type="email"
                            class="mt-1 w-full rounded-md border border-neutral-300 bg-white/90 px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-emerald-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950/90 dark:text-white dark:placeholder:text-neutral-500"
                            placeholder="you@example.com"
                        />
                        <p v-if="contactForm.errors.email" class="mt-1 text-xs text-red-600 dark:text-red-400">
                            {{ contactForm.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Message</label>
                        <textarea
                            v-model="contactForm.message"
                            rows="4"
                            class="mt-1 w-full rounded-md border border-neutral-300 bg-white/90 px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-emerald-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950/90 dark:text-white dark:placeholder:text-neutral-500"
                            placeholder="Write your message..."
                        ></textarea>
                        <p v-if="contactForm.errors.message" class="mt-1 text-xs text-red-600 dark:text-red-400">
                            {{ contactForm.errors.message }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="contactForm.processing"
                        class="w-full rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-500 disabled:opacity-50 transition cursor-pointer"
                    >
                        {{ contactForm.processing ? 'Sending...' : 'Send Message' }}
                    </button>

                    <p
                        v-if="($page.props.flash as { success?: string })?.success"
                        class="text-sm text-emerald-600 dark:text-emerald-400"
                    >
                        {{ ($page.props.flash as { success?: string })?.success }}
                    </p>
                </form>
            </section>
        </main>

        <footer class="relative z-10 border-t border-neutral-200/80 py-8 text-center text-xs text-neutral-500 dark:border-neutral-800/80 dark:text-neutral-500">
            © {{ new Date().getFullYear() }} Jhon Lee Angeles Emboy • Built with Laravel, Vue & Inertia
        </footer>
    </div>
</template>

<style scoped>
@keyframes blob {
    0%,
    100% {
        transform: translate(0px, 0px) scale(1);
    }
    33% {
        transform: translate(35px, -40px) scale(1.08);
    }
    66% {
        transform: translate(-25px, 25px) scale(0.95);
    }
}

.animate-blob {
    animation: blob 18s ease-in-out infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}
</style>