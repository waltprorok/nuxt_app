<script setup lang="ts">
const { getPosts } = usePosts()

const {
    data,
    status,
    error,
    refresh
} = await getPosts()

const posts = computed(() => data.value?.data ?? [])

const totalPosts = computed(() => data.value?.meta.total ?? 0)

useSeoMeta({
    title: 'Developer Blog',
    description: 'Explore programming tutorials, code examples, troubleshooting guides and development best practices.'
})
</script>

<template>
    <UContainer class="py-10 lg:py-16">

        <!-- Page Header -->
        <div class="mb-10">

            <UBadge
                color="primary"
                variant="subtle"
                class="mb-4"
            >
                Developer Knowledge Base
            </UBadge>

            <h1 class="text-4xl md:text-5xl font-bold
                       tracking-tight text-highlighted">
                Developer Blog
            </h1>

            <p class="mt-4 text-lg text-muted max-w-2xl">
                Explore programming tutorials, practical code examples,
                troubleshooting guides, and development best practices.
            </p>

        </div>

        <!-- Article Count -->
        <div class="flex items-center justify-between mb-6">

            <h2 class="text-xl font-semibold">
                Latest Articles
            </h2>

            <span class="text-sm text-muted">
                {{ totalPosts }} articles
            </span>

        </div>

        <!-- Loading State -->
        <div
            v-if="status === 'pending'"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
            <UCard v-for="index in 6" :key="index">
                <USkeleton class="h-5 w-24 mb-4" />
                <USkeleton class="h-7 w-full mb-3" />
                <USkeleton class="h-4 w-full mb-2" />
                <USkeleton class="h-4 w-3/4 mb-6" />
                <USkeleton class="h-8 w-32" />
            </UCard>
        </div>

        <!-- Error State -->
        <div v-else-if="error">

            <UAlert
                color="error"
                variant="subtle"
                icon="i-lucide-alert-circle"
                title="Unable to load articles"
                description="Something went wrong while retrieving the latest articles."
            />

            <UButton
                class="mt-4"
                color="neutral"
                variant="outline"
                icon="i-lucide-refresh-cw"
                @click="refresh()"
            >
                Try Again
            </UButton>

        </div>

        <!-- Empty State -->
        <UCard v-else-if="posts.length === 0">

            <div class="text-center py-12">

                <UIcon
                    name="i-lucide-book-open"
                    class="size-12 text-muted mb-4"
                />

                <h3 class="text-lg font-semibold">
                    No articles found
                </h3>

                <p class="text-muted mt-2">
                    Check back soon for new development articles.
                </p>

            </div>

        </UCard>

        <!-- Article Grid -->
        <div
            v-else
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
            <BlogPostCard
                v-for="post in posts"
                :key="post.id"
                :post="post"
            />
        </div>

    </UContainer>
</template>
