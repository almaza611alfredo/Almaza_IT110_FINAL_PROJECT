<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user as {
    name: string;
    email: string;
    avatar_url?: string;
    email_verified_at?: string | null;
});

const form = useForm({
    _method: 'patch',
    name: user.value.name,
    email: user.value.email,
    avatar: null as File | null,
});

const previewUrl = ref<string | null>(null);
const displayAvatar = computed(() => {
    return (
        previewUrl.value ||
        user.value.avatar_url ||
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value.name)}&background=059669&color=ffffff&size=256`
    );
});

const onFileChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    form.avatar = file;
    if (file) {
        previewUrl.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(ProfileController.update.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.avatar = null;
            previewUrl.value = null;
        },
    });
};
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <div class="flex flex-col space-y-6">
        <Heading
            variant="small"
            title="Profile"
            description="Update your profile photo, name, and email address"
        />

        <form @submit.prevent="submit" class="space-y-6">
            <!-- Profile Photo -->
            <div class="flex items-center gap-4">
                <img
                    :src="displayAvatar"
                    alt="Profile photo"
                    class="h-16 w-16 rounded-full object-cover border border-neutral-300 dark:border-neutral-700"
                />
                <div class="grid gap-1.5">
                    <Label for="avatar">Profile Photo</Label>
                    <input
                        id="avatar"
                        type="file"
                        accept="image/*"
                        @change="onFileChange"
                        class="block text-xs text-muted-foreground file:mr-3 file:rounded-md file:border-0 file:bg-neutral-200 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-neutral-800 hover:file:bg-neutral-300 dark:file:bg-neutral-800 dark:file:text-neutral-100 dark:hover:file:bg-neutral-700"
                    />
                    <InputError class="mt-1" :message="form.errors.avatar" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    class="mt-1 block w-full"
                    required
                    autocomplete="name"
                    placeholder="Full name"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="mt-1 block w-full"
                    required
                    autocomplete="username"
                    placeholder="Email address"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="page.props.mustVerifyEmail && !user.email_verified_at">
                <p class="-mt-4 text-sm text-muted-foreground">
                    Your email address is unverified.
                    <Link
                        :href="send()"
                        as="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <Button type="submit" :disabled="form.processing" data-test="update-profile-button">
                    {{ form.processing ? 'Saving...' : 'Save' }}
                </Button>
                <span v-if="form.recentlySuccessful" class="text-sm text-emerald-600 dark:text-emerald-400">
                    Saved.
                </span>
            </div>
        </form>
    </div>

    <DeleteUser />
</template>