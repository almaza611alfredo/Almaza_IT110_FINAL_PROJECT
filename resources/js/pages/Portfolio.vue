<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, MapPin, Moon, Send, Sun } from 'lucide-vue-next';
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
    'Systems Analysis & Design (DFD, ERD)',
    'Database Management (SQL / MySQL)',
    'UI/UX Prototyping & Wireframing',
    'Business Process Modeling',
    'Data Analytics & Reporting',
    'IT Project Management (SDLC)',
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
    <Head title="Alfredo Almaza — Portfolio" />

    <div
        class="relative min-h-screen overflow-x-hidden bg-[#EEF1EA] text-[#0A0C09] transition-colors dark:bg-[#0A0C09] dark:text-[#E8EDE2]"
    >
        <!-- Animated Glass Backdrop -->
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden" aria-hidden="true">
            <div
                class="absolute inset-0 bg-[radial-gradient(#2D3F0E_1px,transparent_1px)] [background-size:28px_28px] opacity-15 dark:opacity-30"
            />
            <div
                class="animate-blob absolute -top-36 -left-36 h-[32rem] w-[32rem] rounded-full bg-[#8CB31D]/25 blur-[100px] dark:bg-[#2D3F0E]/80"
            />
            <div
                class="animate-blob animation-delay-2000 absolute top-1/3 -right-36 h-[28rem] w-[28rem] rounded-full bg-[#2D3F0E]/20 blur-[100px] dark:bg-[#8CB31D]/20"
            />
            <div
                class="animate-blob animation-delay-4000 absolute -bottom-32 left-1/3 h-[26rem] w-[26rem] rounded-full bg-[#8CB31D]/20 blur-[100px] dark:bg-[#2D3F0E]/65"
            />
        </div>

        <!-- Two-Column Sticky Split Layout -->
        <div class="relative z-10 mx-auto grid max-w-6xl gap-10 px-6 py-10 lg:grid-cols-12 lg:gap-12 lg:py-14">
            <!-- Left Sticky Profile Rail -->
            <aside class="lg:sticky lg:top-10 lg:col-span-4 lg:self-start">
                <div
                    class="flex flex-col gap-6 rounded-3xl border border-[#2D3F0E]/15 bg-white/50 p-7 shadow-[0_8px_32px_0_rgba(10,12,9,0.08)] backdrop-blur-xl dark:border-[#8CB31D]/20 dark:bg-[#1B1F1A]/50 dark:shadow-[0_8px_32px_0_rgba(0,0,0,0.45)]"
                >
                    <div class="flex items-start justify-between">
                        <div class="relative">
                            <div class="absolute -inset-2 rounded-full bg-[#8CB31D]/25 blur-xl" />
                            <div
                                class="relative flex h-24 w-24 items-center justify-center rounded-2xl border-2 border-[#8CB31D]/80 bg-[#059669] text-3xl font-bold text-white shadow-lg"
                            >
                                AA
                            </div>
                        </div>

                        <button
                            @click="toggleTheme"
                            type="button"
                            aria-label="Toggle light and dark mode"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-[#2D3F0E]/20 bg-white/55 px-2.5 py-1.5 text-xs font-medium text-[#0A0C09] backdrop-blur-md transition hover:border-[#8CB31D] dark:border-[#8CB31D]/25 dark:bg-[#0A0C09]/55 dark:text-[#E8EDE2]"
                        >
                            <Sun class="hidden h-3.5 w-3.5 text-[#8CB31D] dark:block" />
                            <Moon class="block h-3.5 w-3.5 text-[#2D3F0E] dark:hidden" />
                        </button>
                    </div>

                    <div class="space-y-2">
                        <h1 class="text-2xl font-bold tracking-tight text-[#0A0C09] dark:text-white">
                            Alfredo <span class="text-[#2D3F0E] dark:text-[#8CB31D]">Almaza</span>
                        </h1>
                        <p class="text-xs font-medium text-[#2D3F0E] dark:text-[#8CB31D]">
                            Information Systems Student • Aspiring Systems Analyst
                        </p>
                        <p class="flex items-center gap-1 text-xs text-[#3A4236] dark:text-[#A8B3A0]">
                            <MapPin class="h-3.5 w-3.5" />
                            Butuan City, Philippines
                        </p>
                        <p class="pt-2 text-sm leading-relaxed text-[#3A4236] dark:text-[#A8B3A0]">
                            I bridge business needs and technology by designing structured, data-driven information systems and streamlined digital workflows that turn complex processes into reliable, user-centered solutions.
                        </p>
                    </div>

                    <!-- Rail Navigation -->
                    <nav class="flex flex-col gap-1.5 border-y border-[#2D3F0E]/15 py-4 text-sm font-medium dark:border-[#8CB31D]/15">
                        <a href="#projects" class="rounded-xl px-3 py-1.5 text-[#3A4236] transition hover:bg-[#2D3F0E]/10 hover:text-[#2D3F0E] dark:text-[#A8B3A0] dark:hover:bg-[#2D3F0E]/45 dark:hover:text-[#8CB31D]">
                            Featured Projects
                        </a>
                        <a href="#skills" class="rounded-xl px-3 py-1.5 text-[#3A4236] transition hover:bg-[#2D3F0E]/10 hover:text-[#2D3F0E] dark:text-[#A8B3A0] dark:hover:bg-[#2D3F0E]/45 dark:hover:text-[#8CB31D]">
                            Skills & Stack
                        </a>
                        <a href="#contact" class="rounded-xl px-3 py-1.5 text-[#3A4236] transition hover:bg-[#2D3F0E]/10 hover:text-[#2D3F0E] dark:text-[#A8B3A0] dark:hover:bg-[#2D3F0E]/45 dark:hover:text-[#8CB31D]">
                            Contact
                        </a>
                    </nav>

                    <div class="flex flex-col gap-2">
                        <a
                            href="#contact"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#8CB31D] px-4 py-2.5 text-sm font-semibold text-[#0A0C09] shadow-[0_4px_16px_rgba(140,179,29,0.28)] transition hover:bg-[#9EC724]"
                        >
                            Get in Touch
                        </a>
                        <Link
                            href="/dashboard"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#2D3F0E]/20 bg-white/45 px-4 py-2 text-xs font-medium text-[#0A0C09] transition hover:border-[#8CB31D] dark:border-[#8CB31D]/25 dark:bg-[#0A0C09]/45 dark:text-[#E8EDE2]"
                        >
                            Admin Login
                        </Link>
                    </div>
                </div>
            </aside>

            <!-- Right Scrollable Showcase -->
            <main class="space-y-16 lg:col-span-8">
                <!-- Projects First -->
                <section id="projects" class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-[#0A0C09] dark:text-white">Featured Projects</h2>
                        <span
                            class="rounded-full border border-[#2D3F0E]/20 bg-white/50 px-3 py-1 text-xs font-medium text-[#2D3F0E] backdrop-blur-md dark:border-[#8CB31D]/25 dark:bg-[#1B1F1A]/55 dark:text-[#8CB31D]"
                        >
                            {{ projects.length }} saved
                        </span>
                    </div>

                    <div
                        v-if="projects.length === 0"
                        class="rounded-3xl border border-dashed border-[#2D3F0E]/30 bg-white/40 p-10 text-center text-[#3A4236] backdrop-blur-xl dark:border-[#8CB31D]/25 dark:bg-[#1B1F1A]/40 dark:text-[#A8B3A0]"
                    >
                        No projects have been published yet.
                    </div>

                    <div v-else class="grid gap-5 sm:grid-cols-2">
                        <article
                            v-for="project in projects"
                            :key="project.id"
                            class="flex flex-col justify-between rounded-3xl border border-[#2D3F0E]/15 bg-white/50 p-6 shadow-[0_8px_32px_0_rgba(10,12,9,0.06)] backdrop-blur-xl transition hover:border-[#8CB31D]/65 dark:border-[#8CB31D]/20 dark:bg-[#1B1F1A]/50 dark:shadow-[0_8px_32px_0_rgba(0,0,0,0.35)]"
                        >
                            <div class="space-y-3">
                                <span
                                    class="inline-block rounded-full border border-[#2D3F0E]/20 bg-[#2D3F0E]/10 px-2.5 py-0.5 text-[11px] font-medium text-[#2D3F0E] dark:border-[#8CB31D]/35 dark:bg-[#2D3F0E]/55 dark:text-[#8CB31D]"
                                >
                                    {{ project.category }}
                                </span>
                                <h3 class="text-lg font-semibold text-[#0A0C09] dark:text-white">
                                    {{ project.title }}
                                </h3>
                                <p class="text-sm leading-relaxed text-[#3A4236] dark:text-[#A8B3A0]">
                                    {{ project.description }}
                                </p>
                            </div>

                            <div v-if="project.project_url" class="mt-5 border-t border-[#2D3F0E]/15 pt-4 dark:border-[#8CB31D]/15">
                                <a
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 text-sm font-semibold text-[#2D3F0E] transition hover:text-[#8CB31D] dark:text-[#8CB31D]"
                                >
                                    View Project
                                    <ArrowUpRight class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    </div>
                </section>

                <!-- Skills -->
                <section id="skills" class="space-y-5">
                    <h2 class="text-2xl font-bold text-[#0A0C09] dark:text-white">Skills & Technologies</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="skill in skills"
                            :key="skill"
                            class="flex items-center gap-3 rounded-2xl border border-[#2D3F0E]/15 bg-white/50 px-4 py-3 text-sm font-medium text-[#1B1F1A] shadow-sm backdrop-blur-lg transition hover:border-[#8CB31D] dark:border-[#8CB31D]/20 dark:bg-[#1B1F1A]/50 dark:text-[#E8EDE2]"
                        >
                            <span class="h-2 w-2 rounded-full bg-[#8CB31D]" />
                            {{ skill }}
                        </div>
                    </div>
                </section>

                <!-- Contact Form -->
                <section id="contact" class="space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold text-[#0A0C09] dark:text-white">Send a Message</h2>
                        <p class="mt-1 text-sm text-[#3A4236] dark:text-[#A8B3A0]">
                            Have a project idea or question? Reach out directly.
                        </p>
                    </div>

                    <form
                        @submit.prevent="submitContact"
                        class="grid gap-4 rounded-3xl border border-[#2D3F0E]/15 bg-white/50 p-6 shadow-[0_8px_32px_0_rgba(10,12,9,0.08)] backdrop-blur-xl sm:grid-cols-2 dark:border-[#8CB31D]/20 dark:bg-[#1B1F1A]/50 dark:shadow-[0_8px_32px_0_rgba(0,0,0,0.4)]"
                    >
                        <div>
                            <label class="block text-xs font-medium text-[#1B1F1A] dark:text-[#C7D1BF]">Name</label>
                            <input
                                v-model="contactForm.name"
                                type="text"
                                class="mt-1.5 w-full rounded-xl border border-[#2D3F0E]/20 bg-white/60 px-3.5 py-2 text-sm text-[#0A0C09] placeholder:text-[#6E7868] focus:border-[#8CB31D] focus:outline-none dark:border-[#2D3F0E]/80 dark:bg-[#0A0C09]/55 dark:text-white"
                                placeholder="Your name"
                            />
                            <p v-if="contactForm.errors.name" class="mt-1 text-xs text-red-500">
                                {{ contactForm.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#1B1F1A] dark:text-[#C7D1BF]">Email</label>
                            <input
                                v-model="contactForm.email"
                                type="email"
                                class="mt-1.5 w-full rounded-xl border border-[#2D3F0E]/20 bg-white/60 px-3.5 py-2 text-sm text-[#0A0C09] placeholder:text-[#6E7868] focus:border-[#8CB31D] focus:outline-none dark:border-[#2D3F0E]/80 dark:bg-[#0A0C09]/55 dark:text-white"
                                placeholder="you@example.com"
                            />
                            <p v-if="contactForm.errors.email" class="mt-1 text-xs text-red-500">
                                {{ contactForm.errors.email }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-[#1B1F1A] dark:text-[#C7D1BF]">Message</label>
                            <textarea
                                v-model="contactForm.message"
                                rows="4"
                                class="mt-1.5 w-full rounded-xl border border-[#2D3F0E]/20 bg-white/60 px-3.5 py-2 text-sm text-[#0A0C09] placeholder:text-[#6E7868] focus:border-[#8CB31D] focus:outline-none dark:border-[#2D3F0E]/80 dark:bg-[#0A0C09]/55 dark:text-white"
                                placeholder="Write your message..."
                            ></textarea>
                            <p v-if="contactForm.errors.message" class="mt-1 text-xs text-red-500">
                                {{ contactForm.errors.message }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2">
                            <button
                                type="submit"
                                :disabled="contactForm.processing"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#8CB31D] px-6 py-2.5 text-sm font-semibold text-[#0A0C09] shadow-[0_4px_16px_rgba(140,179,29,0.28)] transition hover:bg-[#9EC724] disabled:opacity-50"
                            >
                                <Send class="h-4 w-4" />
                                {{ contactForm.processing ? 'Sending...' : 'Send Message' }}
                            </button>

                            <p
                                v-if="($page.props.flash as { success?: string })?.success"
                                class="text-sm font-medium text-[#2D3F0E] dark:text-[#8CB31D]"
                            >
                                {{ ($page.props.flash as { success?: string })?.success }}
                            </p>
                        </div>
                    </form>
                </section>

                <footer class="border-t border-[#2D3F0E]/15 pt-6 text-xs text-[#3A4236] dark:border-[#8CB31D]/15 dark:text-[#A8B3A0]">
                    © {{ new Date().getFullYear() }} Alfredo Almaza • Built with Laravel, Vue & Inertia
                </footer>
            </main>
        </div>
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