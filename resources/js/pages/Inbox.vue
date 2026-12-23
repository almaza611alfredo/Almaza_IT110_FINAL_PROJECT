<script setup lang="ts">
import { computed, ref, watch } from 'vue';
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
const selectedId = ref<number | null>(props.messages[0]?.id ?? null);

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

watch(filteredMessages, (list) => {
    if (!list.some((m) => m.id === selectedId.value)) {
        selectedId.value = list[0]?.id ?? null;
    }
});

const activeMessage = computed(
    () => filteredMessages.value.find((m) => m.id === selectedId.value) ?? filteredMessages.value[0] ?? null
);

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

    <div class="relative min-h-full overflow-hidden bg-[#0A0C09] text-[#E8EDE2]">
        <!-- Ambient Glass Orbs -->
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-28 right-0 h-96 w-96 rounded-full bg-[#2D3F0E]/55 blur-[110px]" />
            <div class="absolute bottom-0 -left-24 h-80 w-80 rounded-full bg-[#8CB31D]/15 blur-[110px]" />
        </div>

        <div class="relative z-10 mx-auto w-full max-w-6xl space-y-5 p-6 lg:p-8">
            <!-- Compact Top Strip -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white">Inbox</h1>
                    <p class="text-xs text-[#A8B3A0]">Select a conversation on the left to read and respond.</p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="rounded-full border border-[#8CB31D]/20 bg-[#1B1F1A]/55 px-3 py-1 backdrop-blur-md">
                        Total: <strong class="ml-1 text-white">{{ messages.length }}</strong>
                    </span>
                    <span
                        v-if="unreadCount > 0"
                        class="rounded-full border border-[#8CB31D]/45 bg-[#2D3F0E]/60 px-3 py-1 text-[#8CB31D] backdrop-blur-md"
                    >
                        Unread: <strong class="ml-1">{{ unreadCount }}</strong>
                    </span>
                    <span
                        v-else
                        class="rounded-full border border-[#8CB31D]/20 bg-[#1B1F1A]/55 px-3 py-1 text-[#A8B3A0] backdrop-blur-md"
                    >
                        Read: <strong class="ml-1 text-white">{{ readCount }}</strong>
                    </span>
                </div>
            </div>

            <!-- Split-Pane Reader -->
            <div
                class="grid overflow-hidden rounded-3xl border border-[#8CB31D]/20 bg-[#1B1F1A]/45 shadow-[0_8px_32px_0_rgba(0,0,0,0.45)] backdrop-blur-xl lg:grid-cols-12"
            >
                <!-- Left Pane: Search, Filters & Message List -->
                <aside class="flex flex-col border-b border-[#8CB31D]/15 lg:col-span-5 lg:border-r lg:border-b-0">
                    <div class="space-y-3 border-b border-[#8CB31D]/15 p-4">
                        <div class="relative">
                            <Search
                                class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-[#A8B3A0]"
                            />
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search messages..."
                                class="w-full rounded-xl border border-[#2D3F0E]/80 bg-[#0A0C09]/60 py-1.5 pr-3 pl-9 text-sm text-white placeholder:text-[#6E7868] outline-none transition focus:border-[#8CB31D]"
                            />
                        </div>

                        <div class="grid grid-cols-3 gap-1 rounded-xl border border-[#2D3F0E]/70 bg-[#0A0C09]/55 p-1">
                            <button
                                type="button"
                                @click="statusFilter = 'all'"
                                :class="[
                                    'cursor-pointer rounded-lg py-1 text-xs font-medium transition',
                                    statusFilter === 'all' ? 'bg-[#2D3F0E]/85 text-white' : 'text-[#A8B3A0] hover:text-white',
                                ]"
                            >
                                All
                            </button>
                            <button
                                type="button"
                                @click="statusFilter = 'unread'"
                                :class="[
                                    'cursor-pointer rounded-lg py-1 text-xs font-medium transition',
                                    statusFilter === 'unread' ? 'bg-[#8CB31D] font-semibold text-[#0A0C09]' : 'text-[#A8B3A0] hover:text-white',
                                ]"
                            >
                                Unread
                            </button>
                            <button
                                type="button"
                                @click="statusFilter = 'read'"
                                :class="[
                                    'cursor-pointer rounded-lg py-1 text-xs font-medium transition',
                                    statusFilter === 'read' ? 'bg-[#2D3F0E]/85 text-white' : 'text-[#A8B3A0] hover:text-white',
                                ]"
                            >
                                Read
                            </button>
                        </div>
                    </div>

                    <div class="max-h-[32rem] flex-1 divide-y divide-[#8CB31D]/10 overflow-y-auto">
                        <div v-if="filteredMessages.length === 0" class="px-4 py-10 text-center text-xs text-[#A8B3A0]">
                            No messages found.
                            <button
                                v-if="messages.length > 0"
                                type="button"
                                @click="
                                    searchQuery = '';
                                    statusFilter = 'all';
                                "
                                class="mt-2 block w-full cursor-pointer font-medium text-[#8CB31D] hover:underline"
                            >
                                Reset filters
                            </button>
                        </div>

                        <button
                            v-for="msg in filteredMessages"
                            :key="msg.id"
                            type="button"
                            @click="selectedId = msg.id"
                            :class="[
                                'flex w-full cursor-pointer items-start gap-3 p-4 text-left transition',
                                activeMessage?.id === msg.id
                                    ? 'bg-[#2D3F0E]/45 ring-1 ring-inset ring-[#8CB31D]/30'
                                    : 'hover:bg-[#0A0C09]/35',
                            ]"
                        >
                            <div
                                :class="[
                                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                    msg.is_read
                                        ? 'border border-[#8CB31D]/25 bg-[#0A0C09]/60 text-[#E8EDE2]'
                                        : 'bg-[#8CB31D] text-[#0A0C09]',
                                ]"
                            >
                                {{ getInitial(msg.name) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="truncate text-sm font-semibold text-white">{{ msg.name }}</span>
                                    <span
                                        v-if="!msg.is_read"
                                        class="h-2 w-2 shrink-0 rounded-full bg-[#8CB31D] shadow-[0_0_6px_#8CB31D]"
                                    />
                                </div>
                                <p class="truncate text-xs text-[#A8B3A0]">{{ msg.email }}</p>
                                <p class="mt-1 line-clamp-1 text-xs text-[#C7D1BF]">{{ msg.message }}</p>
                            </div>
                        </button>
                    </div>
                </aside>

                <!-- Right Pane: Active Message Reader -->
                <main class="flex flex-col justify-between p-6 lg:col-span-7">
                    <div
                        v-if="!activeMessage"
                        class="flex h-full min-h-[20rem] flex-col items-center justify-center text-center"
                    >
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full border border-[#8CB31D]/30 bg-[#0A0C09]/60 text-[#8CB31D]"
                        >
                            <InboxIcon class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-sm font-semibold text-white">No message selected</h3>
                        <p class="mt-1 max-w-xs text-xs text-[#A8B3A0]">
                            When visitors submit your contact form, their messages will appear in this reader.
                        </p>
                    </div>

                    <template v-else>
                        <div class="space-y-6">
                            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#8CB31D]/15 pb-5">
                                <div class="flex items-center gap-3.5">
                                    <div
                                        :class="[
                                            'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-base font-bold',
                                            activeMessage.is_read
                                                ? 'border border-[#8CB31D]/25 bg-[#0A0C09]/60 text-[#E8EDE2]'
                                                : 'bg-[#8CB31D] text-[#0A0C09] shadow-[0_0_16px_rgba(140,179,29,0.35)]',
                                        ]"
                                    >
                                        {{ getInitial(activeMessage.name) }}
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="text-lg font-bold text-white">{{ activeMessage.name }}</h2>
                                            <span
                                                v-if="!activeMessage.is_read"
                                                class="inline-flex items-center gap-1 rounded-full border border-[#8CB31D]/40 bg-[#2D3F0E]/60 px-2 py-0.5 text-[10px] font-medium text-[#8CB31D]"
                                            >
                                                <Mail class="h-3 w-3" /> New
                                            </span>
                                        </div>
                                        <a
                                            :href="`mailto:${activeMessage.email}`"
                                            class="inline-flex items-center gap-1 text-xs text-[#C7D1BF] hover:text-[#8CB31D]"
                                        >
                                            <MailOpen class="h-3 w-3" />
                                            {{ activeMessage.email }}
                                        </a>
                                    </div>
                                </div>

                                <span class="text-xs text-[#A8B3A0]">{{ formatDate(activeMessage.created_at) }}</span>
                            </div>

                            <div
                                class="min-h-[12rem] rounded-2xl border border-[#2D3F0E]/65 bg-[#0A0C09]/55 p-5 text-sm leading-relaxed text-[#D8E0D1] whitespace-pre-line backdrop-blur-md"
                            >
                                {{ activeMessage.message }}
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-end gap-2.5 border-t border-[#8CB31D]/15 pt-5">
                            <button
                                v-if="!activeMessage.is_read"
                                type="button"
                                @click="markAsRead(activeMessage.id)"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-[#8CB31D] px-4 py-2 text-xs font-semibold text-[#0A0C09] transition hover:bg-[#9EC724]"
                            >
                                <CheckCircle2 class="h-3.5 w-3.5" />
                                Mark Read
                            </button>

                            <a
                                :href="`mailto:${activeMessage.email}?subject=Re: Portfolio Inquiry`"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#8CB31D]/25 bg-[#0A0C09]/55 px-4 py-2 text-xs font-medium text-[#E8EDE2] transition hover:border-[#8CB31D]/60 hover:text-[#8CB31D]"
                            >
                                <Reply class="h-3.5 w-3.5" />
                                Reply via Email
                            </a>

                            <button
                                type="button"
                                @click="deleteMessage(activeMessage.id)"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-2 text-xs font-medium text-red-400 transition hover:border-red-500/50 hover:bg-red-500/20"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                Delete
                            </button>
                        </div>
                    </template>
                </main>
            </div>
        </div>
    </div>
</template>