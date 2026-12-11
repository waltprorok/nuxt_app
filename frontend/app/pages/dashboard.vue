<script setup lang="ts">
definePageMeta({
    middleware: 'auth'
})

useSeoMeta({
    title: 'Dashboard'
})

const { user, logout } = useAuth()
</script>

<template>
    <UContainer v-if="user" class="py-10">

        <!-- Page Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-highlighted">
                    Dashboard
                </h1>

                <p class="text-muted mt-1">
                    Manage your account and application.
                </p>
            </div>

            <UButton
                color="neutral"
                variant="outline"
                icon="i-lucide-log-out"
                @click="logout"
            >
                Logout
            </UButton>
        </div>

        <!-- Welcome Banner -->
        <div class="rounded-xl bg-primary/10 border border-primary/20 p-8 mb-8">
            <div class="flex items-center gap-5">
                <UAvatar
                    :alt="user.name"
                    size="3xl"
                />

                <div>
                    <h2 class="text-2xl font-semibold">
                        Welcome back, {{ user.name }}!
                    </h2>

                    <p class="text-muted mt-1">
                        You are successfully logged in to your account.
                    </p>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Account Name -->
            <UCard>
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-lg bg-blue-500/10">
                        <UIcon
                            name="i-lucide-user-round"
                            class="size-6 text-blue-500"
                        />
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm text-muted">
                            Account Name
                        </p>

                        <p class="text-lg font-semibold truncate">
                            {{ user.name }}
                        </p>
                    </div>
                </div>
            </UCard>

            <!-- Email Address -->
            <UCard>
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-lg bg-violet-500/10">
                        <UIcon
                            name="i-lucide-mail"
                            class="size-6 text-violet-500"
                        />
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm text-muted">
                            Email Address
                        </p>

                        <p class="font-semibold break-all">
                            {{ user.email }}
                        </p>
                    </div>
                </div>
            </UCard>

            <!-- Session Status -->
            <UCard>
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-lg bg-green-500/10">
                        <UIcon
                            name="i-lucide-shield-check"
                            class="size-6 text-green-500"
                        />
                    </div>

                    <div>
                        <p class="text-sm text-muted mb-1">
                            Session Status
                        </p>

                        <UBadge
                            color="success"
                            variant="subtle"
                        >
                            Authenticated
                        </UBadge>
                    </div>
                </div>
            </UCard>

        </div>

        <!-- Account Information -->
        <UCard class="mt-8">
            <template #header>
                <div class="flex items-center gap-2">
                    <UIcon
                        name="i-lucide-settings"
                        class="size-5 text-muted"
                    />

                    <h2 class="text-lg font-semibold">
                        Account Information
                    </h2>
                </div>
            </template>

            <div class="divide-y divide-default">
                <div class="flex justify-between py-4">
                    <span class="text-muted">User ID</span>
                    <span class="font-medium">#{{ user.id }}</span>
                </div>

                <div class="flex justify-between py-4">
                    <span class="text-muted">Full Name</span>
                    <span class="font-medium">{{ user.name }}</span>
                </div>

                <div class="flex flex-wrap justify-between gap-2 py-4">
                    <span class="text-muted">Email Address</span>
                    <span class="font-medium">{{ user.email }}</span>
                </div>

                <div class="flex justify-between py-4">
                    <span class="text-muted">Authentication</span>

                    <UBadge color="success" variant="subtle">
                        Laravel Sanctum
                    </UBadge>
                </div>
            </div>
        </UCard>

    </UContainer>
</template>
