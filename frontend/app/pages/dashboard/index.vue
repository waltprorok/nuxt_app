<script setup lang="ts">
definePageMeta({
    middleware: 'auth',
    layout: 'dashboard'
})

const { user } = useAuth()

useSeoMeta({
    title: 'Dashboard'
})
</script>

<template>
    <div class="space-y-8">

        <!-- Welcome Header -->
        <div>
            <h1 class="text-3xl font-bold text-highlighted">
                Welcome, {{ user?.name }}
            </h1>

            <p class="mt-2 text-muted">
                Manage your articles, contributions and saved content.
            </p>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

            <!-- My Articles -->
            <UCard>
                <div class="space-y-4">

                    <div class="flex size-12 items-center justify-center
                                rounded-lg bg-primary/10">
                        <UIcon
                            name="i-lucide-file-text"
                            class="size-6 text-primary"
                        />
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-highlighted">
                            My Articles
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Manage, edit and publish your articles.
                        </p>
                    </div>

                    <UButton
                        to="/dashboard/posts"
                        label="View Articles"
                        trailing-icon="i-lucide-arrow-right"
                        variant="soft"
                        block
                    />

                </div>
            </UCard>

            <!-- Create Article -->
            <UCard>
                <div class="space-y-4">

                    <div class="flex size-12 items-center justify-center
                                rounded-lg bg-primary/10">
                        <UIcon
                            name="i-lucide-square-pen"
                            class="size-6 text-primary"
                        />
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-highlighted">
                            Create Article
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Share your knowledge and code examples.
                        </p>
                    </div>

                    <UButton
                        to="/dashboard/posts/create"
                        label="Create Article"
                        trailing-icon="i-lucide-arrow-right"
                        variant="soft"
                        block
                    />

                </div>
            </UCard>

            <!-- My Favorites -->
            <UCard>
                <div class="space-y-4">

                    <div class="flex size-12 items-center justify-center
                                rounded-lg bg-primary/10">
                        <UIcon
                            name="i-lucide-bookmark"
                            class="size-6 text-primary"
                        />
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-highlighted">
                            My Favorites
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Access your saved articles and tutorials.
                        </p>
                    </div>

                    <UButton
                        to="/dashboard/favorites"
                        label="View Favorites"
                        trailing-icon="i-lucide-arrow-right"
                        variant="soft"
                        block
                    />

                </div>
            </UCard>

        </div>

    </div>
</template>
