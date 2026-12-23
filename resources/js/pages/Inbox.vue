<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Inbox as InboxIcon,
    Mail,
    MailOpen,
    Reply,
    Search,
    Trash2,
} from 'lucide-vue-next';

interface Message {
    id: number;
    name: string;
    email: string;
    message: string;
    is_read: boolean;
    created_at: string;
}

const props = defineProps<{
    messages: Message[];
}>();

const searchQuery = ref('');
const statusFilter = ref<'all' | 'unread' | 'read'>('all');

const unreadCount = computed(() => props.messages.filter((m) => !m.is_read).length);
const readCount = computed(() => props.messages.filter((m) => m.is_read).length);

const filteredMessages = computed(() => {
    return props.messages.filter((msg) => {
        if (statusFilter.value === 'unread' && msg.is_read) return false;
        if (statusFilter.value === 'read' && !msg.is_read) return false;

        if (!searchQuery.value.trim()) return true;
        const q = searchQuery.value.toLowerCase();
        return (
            msg.name.toLowerCase().includes(q) ||
            msg.email.toLowerCase().includes(q) ||
            msg.message.toLowerCase().includes(q)
        );
    });
});

const markAsRead = (id: number) => {
    router.patch(`/inbox/${id}/read`, {}, { preserveScroll: true });
};

const deleteMessage = (id: number) => {
    if (confirm('Are you sure you want to delete this message?')) {
        router.delete(`/inbox/${id}`, { preserveScroll: true });
    }
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};

const getInitial = (name: string) => name.trim().charAt(0).toUpperCase() || '?';
</script>

<template>
    <Head title="Inbox" />

    <div class="mx-auto w-full max-w-6xl space-y-6 p-6 lg:p-8">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-neutral-900 dark:text-white">
                    Inbox
                </h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Messages submitted from your public portfolio contact form.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs text-neutral-600 dark:text-neutral-400">
                <span
                    class="rounded-lg border border-neutral-200 bg-white px-3 py-1.5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900/60"
                >
                    Total:
                    <strong class="ml-1 text-neutral-900 dark:text-white">{{
                        messages.length
                    }}</strong>
                </span>
                <span
                    v-if="unreadCount > 0"
                    class="rounded-lg border border-emerald-500/30 bg-emerald-50 px-3 py-1.5 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400"
                >
                    Unread: <strong class="ml-1">{{ unreadCount }}</strong>
                </span>
                <span
                    v-else
                    class="rounded-lg border border-neutral-200 bg-white px-3 py-1.5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900/60"
                >
                    Read:
                    <strong class="ml-1 text-neutral-900 dark:text-white">{{ readCount }}</strong>
                </span>
            </div>
        </div>

        <!-- Filter Tabs & Search Bar -->
        <div
            class="flex flex-col gap-3 rounded-xl border border-neutral-200 bg-white p-3 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-neutral-800/80 dark:bg-neutral-900/40"
        >
            <!-- Filter Pills -->
            <div
                class="inline-flex rounded-lg border border-neutral-200 bg-neutral-100 p-1 dark:border-neutral-800 dark:bg-neutral-950/70"
            >
                <button
                    type="button"
                    @click="statusFilter = 'all'"
                    :class="[
                        'rounded-md px-3 py-1.5 text-xs font-medium transition cursor-pointer',
                        statusFilter === 'all'
                            ? 'bg-white text-neutral-900 shadow-sm dark:bg-neutral-800 dark:text-white'
                            : 'text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-200',
                    ]"
                >
                    All
                </button>
                <button
                    type="button"
                    @click="statusFilter = 'unread'"
                    :class="[
                        'rounded-md px-3 py-1.5 text-xs font-medium transition cursor-pointer',
                        statusFilter === 'unread'
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-200',
                    ]"
                >
                    Unread
                </button>
                <button
                    type="button"
                    @click="statusFilter = 'read'"
                    :class="[
                        'rounded-md px-3 py-1.5 text-xs font-medium transition cursor-pointer',
                        statusFilter === 'read'
                            ? 'bg-white text-neutral-900 shadow-sm dark:bg-neutral-800 dark:text-white'
                            : 'text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-200',
                    ]"
                >
                    Read
                </button>
            </div>

            <!-- Search Input -->
            <div class="relative w-full sm:max-w-xs">
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-neutral-400 dark:text-neutral-500"
                />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search name, email, or message..."
                    class="w-full rounded-lg border border-neutral-300 bg-white py-1.5 pr-3 pl-9 text-sm text-neutral-900 placeholder:text-neutral-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 dark:border-neutral-800 dark:bg-neutral-950/70 dark:text-white dark:placeholder:text-neutral-500"
                />
            </div>
        </div>

        <!-- Empty State: No Messages -->
        <div
            v-if="messages.length === 0"
            class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-16 text-center dark:border-neutral-800 dark:bg-neutral-900/20"
        >
            <div
                class="flex h-12 w-12 items-center justify-center rounded-full bg-neutral-100 text-neutral-500 dark:bg-neutral-800/70 dark:text-neutral-400"
            >
                <InboxIcon class="h-6 w-6" />
            </div>
            <h3 class="mt-4 text-sm font-semibold text-neutral-900 dark:text-white">
                No messages yet
            </h3>
            <p class="mt-1 max-w-sm text-xs text-neutral-500 dark:text-neutral-400">
                When visitors submit the contact form on your public portfolio, their messages will appear here.
            </p>
        </div>

        <!-- Empty State: No Search/Filter Matches -->
        <div
            v-else-if="filteredMessages.length === 0"
            class="rounded-2xl border border-dashed border-neutral-300 bg-white px-6 py-12 text-center dark:border-neutral-800 dark:bg-neutral-900/20"
        >
            <p class="text-sm text-neutral-600 dark:text-neutral-400">
                No messages match your current filter or search.
            </p>
            <button
                type="button"
                @click="
                    searchQuery = '';
                    statusFilter = 'all';
                "
                class="mt-3 text-xs font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300 cursor-pointer"
            >
                Reset filters
            </button>
        </div>

        <!-- Messages List -->
        <div v-else class="space-y-4">
            <article
                v-for="msg in filteredMessages"
                :key="msg.id"
                :class="[
                    'rounded-2xl border p-5 shadow-sm transition',
                    msg.is_read
                        ? 'border-neutral-200 bg-white hover:border-neutral-300 dark:border-neutral-800/90 dark:bg-neutral-900/40 dark:hover:border-neutral-700'
                        : 'border-emerald-500/40 bg-emerald-50/40 hover:border-emerald-500/60 dark:bg-emerald-500/5',
                ]"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <!-- Sender Info -->
                    <div class="flex min-w-0 items-start gap-3.5">
                        <div
                            :class="[
                                'flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold',
                                msg.is_read
                                    ? 'bg-neutral-100 text-neutral-700 ring-1 ring-inset ring-neutral-200 dark:bg-neutral-800 dark:text-neutral-200 dark:ring-neutral-700'
                                    : 'bg-emerald-500/15 text-emerald-700 ring-1 ring-inset ring-emerald-500/30 dark:text-emerald-400',
                            ]"
                        >
                            {{ getInitial(msg.name) }}
                        </div>

                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-semibold text-neutral-900 dark:text-white">
                                    {{ msg.name }}
                                </h3>
                                <span
                                    v-if="!msg.is_read"
                                    class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2 py-0.5 text-[11px] font-medium text-emerald-700 ring-1 ring-inset ring-emerald-500/30 dark:text-emerald-400"
                                >
                                    <Mail class="h-3 w-3" />
                                    New
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-neutral-500 dark:text-neutral-400">
                                <a
                                    :href="`mailto:${msg.email}`"
                                    class="inline-flex items-center gap-1 text-neutral-600 hover:text-emerald-600 dark:text-neutral-300 dark:hover:text-emerald-400"
                                >
                                    <MailOpen class="h-3 w-3" />
                                    {{ msg.email }}
                                </a>
                                <span>•</span>
                                <span>{{ formatDate(msg.created_at) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <button
                            v-if="!msg.is_read"
                            type="button"
                            @click="markAsRead(msg.id)"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/30 bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:hover:bg-emerald-500/20 cursor-pointer"
                        >
                            <CheckCircle2 class="h-3.5 w-3.5" />
                            Mark Read
                        </button>

                        <a
                            :href="`mailto:${msg.email}?subject=Re: Portfolio Inquiry`"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-neutral-300 bg-neutral-50 px-3 py-1.5 text-xs font-medium text-neutral-700 transition hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800/70 dark:text-neutral-200 dark:hover:bg-neutral-800 dark:hover:text-white"
                        >
                            <Reply class="h-3.5 w-3.5" />
                            Reply
                        </a>

                        <button
                            type="button"
                            @click="deleteMessage(msg.id)"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-100 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:hover:border-red-500/40 dark:hover:bg-red-500/20 cursor-pointer"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            Delete
                        </button>
                    </div>
                </div>

                <!-- Message Body -->
                <div
                    class="mt-4 rounded-xl border border-neutral-200 bg-neutral-50 p-4 text-sm leading-relaxed text-neutral-700 whitespace-pre-line dark:border-neutral-800/80 dark:bg-neutral-950/60 dark:text-neutral-300"
                >
                    {{ msg.message }}
                </div>
            </article>
        </div>
    </div>
</template>