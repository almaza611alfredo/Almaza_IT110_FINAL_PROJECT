<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Activity,
    ArrowUpRight,
    Compass,
    FolderKanban,
    Globe,
    Inbox,
    LayoutDashboard,
    Sparkles,
} from 'lucide-vue-next';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="relative flex h-full flex-1 flex-col gap-6 overflow-hidden bg-[#0A0C09] p-6 text-[#E8EDE2] lg:p-8"
    >
        <!-- Ambient Glass Orbs -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-28 right-1/4 h-80 w-80 rounded-full bg-[#2D3F0E]/65 blur-[110px]" />
            <div class="absolute bottom-0 -left-24 h-80 w-80 rounded-full bg-[#8CB31D]/15 blur-[110px]" />
            <div class="absolute top-1/2 -right-24 h-72 w-72 rounded-full bg-[#2D3F0E]/55 blur-[100px]" />
        </div>

        <!-- Minimal Top Bar (replaces heavy banner) -->
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 border-b border-[#8CB31D]/15 pb-4">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#8CB31D]/35 bg-[#2D3F0E]/55 text-[#8CB31D] backdrop-blur-md"
                >
                    <LayoutDashboard class="h-5 w-5" />
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white">Control Center</h1>
                    <p class="text-xs text-[#A8B3A0]">Workspace overview & quick navigation</p>
                </div>
            </div>

            <span
                class="inline-flex items-center gap-2 rounded-full border border-[#8CB31D]/30 bg-[#1B1F1A]/60 px-3 py-1 text-xs font-medium text-[#8CB31D] backdrop-blur-md"
            >
                <span class="h-2 w-2 rounded-full bg-[#8CB31D] shadow-[0_0_8px_#8CB31D]" />
                All systems ready
            </span>
        </div>

        <!-- Asymmetric Bento Grid Layout -->
        <div class="relative z-10 grid flex-1 gap-5 lg:grid-cols-12">
            <!-- Left Tall Hero Glass Panel -->
            <section
                class="relative flex flex-col justify-between overflow-hidden rounded-3xl border border-[#8CB31D]/25 bg-[#1B1F1A]/55 p-6 shadow-[0_8px_32px_0_rgba(0,0,0,0.45)] backdrop-blur-xl lg:col-span-5"
            >
                <PlaceholderPattern class="opacity-10" />
                <div class="relative z-10 space-y-4">
                    <div
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#8CB31D]/35 bg-[#2D3F0E]/55 px-3 py-1 text-[11px] font-medium text-[#8CB31D]"
                    >
                        <Sparkles class="h-3.5 w-3.5" />
                        Portfolio Command
                    </div>
                    <h2 class="text-2xl font-bold leading-snug text-white">
                        Everything you need to run your portfolio.
                    </h2>
                    <p class="text-sm leading-relaxed text-[#A8B3A0]">
                        Publish new work, keep your project catalog organized, and respond to visitor inquiries from one frosted workspace.
                    </p>
                </div>

                <div class="relative z-10 mt-8 flex flex-col gap-2.5">
                    <Link
                        href="/projects"
                        class="flex items-center justify-between rounded-2xl bg-[#8CB31D] px-4 py-3 text-sm font-semibold text-[#0A0C09] shadow-[0_4px_16px_rgba(140,179,29,0.28)] transition hover:bg-[#9EC724]"
                    >
                        <span class="inline-flex items-center gap-2">
                            <FolderKanban class="h-4 w-4" />
                            Manage Projects
                        </span>
                        <ArrowUpRight class="h-4 w-4" />
                    </Link>

                    <Link
                        href="/inbox"
                        class="flex items-center justify-between rounded-2xl border border-[#8CB31D]/25 bg-[#0A0C09]/50 px-4 py-3 text-sm font-medium text-[#E8EDE2] backdrop-blur-md transition hover:border-[#8CB31D]/60 hover:text-[#8CB31D]"
                    >
                        <span class="inline-flex items-center gap-2">
                            <Inbox class="h-4 w-4" />
                            Open Inbox
                        </span>
                        <ArrowUpRight class="h-4 w-4" />
                    </Link>
                </div>
            </section>

            <!-- Right Stacked Bento Modules -->
            <div class="grid gap-5 lg:col-span-7">
                <!-- Wide Live Site Banner -->
                <Link
                    href="/"
                    class="group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-[#8CB31D]/20 bg-[#1B1F1A]/50 p-6 shadow-[0_8px_32px_0_rgba(0,0,0,0.35)] backdrop-blur-xl transition hover:border-[#8CB31D]/60 sm:flex-row sm:items-center"
                >
                    <div class="space-y-1.5">
                        <div class="inline-flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-[#8CB31D]">
                            <Globe class="h-3.5 w-3.5" />
                            Live Site
                        </div>
                        <h3 class="text-lg font-semibold text-white">Public Portfolio Preview</h3>
                        <p class="text-xs text-[#A8B3A0]">See how visitors experience your projects, skills, and contact form.</p>
                    </div>
                    <div
                        class="mt-4 inline-flex shrink-0 items-center gap-1 rounded-xl border border-[#8CB31D]/30 bg-[#2D3F0E]/50 px-3.5 py-2 text-xs font-semibold text-[#8CB31D] backdrop-blur-md transition group-hover:bg-[#8CB31D] group-hover:text-[#0A0C09] sm:mt-0"
                    >
                        Visit site
                        <ArrowUpRight class="h-3.5 w-3.5" />
                    </div>
                </Link>

                <!-- Two Side-by-Side Workspace Cards -->
                <div class="grid gap-5 sm:grid-cols-2">
                    <Link
                        href="/projects"
                        class="group flex flex-col justify-between rounded-3xl border border-[#8CB31D]/20 bg-[#1B1F1A]/45 p-5 shadow-[0_8px_32px_0_rgba(0,0,0,0.35)] backdrop-blur-xl transition hover:border-[#8CB31D]/55"
                    >
                        <div class="flex items-center justify-between">
                            <span class="rounded-xl border border-[#8CB31D]/25 bg-[#2D3F0E]/45 p-2.5 text-[#8CB31D]">
                                <Compass class="h-4 w-4" />
                            </span>
                            <ArrowUpRight class="h-4 w-4 text-[#A8B3A0] transition group-hover:text-[#8CB31D]" />
                        </div>
                        <div class="mt-6">
                            <p class="text-xs font-medium uppercase tracking-wider text-[#A8B3A0]">Catalog</p>
                            <p class="mt-1 text-base font-semibold text-white">Featured Projects</p>
                        </div>
                    </Link>

                    <Link
                        href="/inbox"
                        class="group flex flex-col justify-between rounded-3xl border border-[#8CB31D]/20 bg-[#1B1F1A]/45 p-5 shadow-[0_8px_32px_0_rgba(0,0,0,0.35)] backdrop-blur-xl transition hover:border-[#8CB31D]/55"
                    >
                        <div class="flex items-center justify-between">
                            <span class="rounded-xl border border-[#8CB31D]/25 bg-[#2D3F0E]/45 p-2.5 text-[#8CB31D]">
                                <Activity class="h-4 w-4" />
                            </span>
                            <ArrowUpRight class="h-4 w-4 text-[#A8B3A0] transition group-hover:text-[#8CB31D]" />
                        </div>
                        <div class="mt-6">
                            <p class="text-xs font-medium uppercase tracking-wider text-[#A8B3A0]">Messages</p>
                            <p class="mt-1 text-base font-semibold text-white">Contact Inquiries</p>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>