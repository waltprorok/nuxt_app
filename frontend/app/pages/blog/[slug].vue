<script setup lang="ts">
definePageMeta({
    key: route => route.path
})

const route = useRoute()

const slug = route.params.slug as string

const { getPost } = usePosts()

const { data, error } = await getPost(slug)

if (error.value) {
    throw createError({
        statusCode: error.value.statusCode || 500,
        statusMessage: error.value.statusCode === 404
            ? 'Article Not Found'
            : 'Unable to Load Article',
        fatal: true
    })
}

const post = computed(() => data.value?.data)

if (!post.value) {
    throw createError({
        statusCode: 404,
        statusMessage: 'Article Not Found',
        fatal: true
    })
}

function formatDate(date: string | null): string {
    if (!date) {
        return ''
    }

    return new Intl.DateTimeFormat('en-US', {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
        timeZone: 'UTC'
    }).format(new Date(date))
}

useSeoMeta({
    title: () => post.value?.title ?? 'Article',
    description: () => post.value?.excerpt ?? '',
    ogTitle: () => post.value?.title ?? '',
    ogDescription: () => post.value?.excerpt ?? '',
    ogType: 'article',
    twitterCard: 'summary'
})
</script>

<template>
    <UContainer class="py-10 lg:py-16">

        <article
            v-if="post"
            class="max-w-4xl mx-auto"
        >

            <!-- Back Navigation -->
            <UButton
                to="/blog"
                color="neutral"
                variant="ghost"
                icon="i-lucide-arrow-left"
                class="mb-8"
            >
                Back to Articles
            </UButton>

            <!-- Article Header -->
            <header class="mb-10">

                <UBadge
                    color="primary"
                    variant="subtle"
                    class="mb-5"
                >
                    {{ post.category.name }}
                </UBadge>

                <h1 class="text-3xl md:text-5xl font-bold
                           tracking-tight text-highlighted
                           leading-tight">
                    {{ post.title }}
                </h1>

                <p
                    v-if="post.excerpt"
                    class="mt-5 text-xl text-muted leading-relaxed"
                >
                    {{ post.excerpt }}
                </p>

                <!-- Author Information -->
                <div class="flex flex-wrap items-center
                            justify-between gap-4 mt-8">

                    <div class="flex items-center gap-3">

                        <UAvatar
                            :alt="post.author.name"
                            size="lg"
                        />

                        <div>
                            <p class="font-semibold">
                                {{ post.author.name }}
                            </p>

                            <p class="text-sm text-muted">
                                Published
                                {{ formatDate(post.published_at) }}
                            </p>
                        </div>

                    </div>

                    <BlogFavoriteButton
                        :key="post.id"
                        :post-id="post.id"
                    />

                    <div class="flex items-center gap-2 text-sm text-muted">

                        <UIcon name="i-lucide-message-circle" />

                        {{ post.comments_count }} comments

                    </div>

                </div>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mt-6">

                    <UBadge
                        v-for="tag in post.tags"
                        :key="tag.id"
                        color="neutral"
                        variant="outline"
                    >
                        {{ tag.name }}
                    </UBadge>

                </div>

            </header>

            <USeparator class="mb-10" />

            <!-- Article Content -->
            <BlogMarkdownContent
                :content="post.body ?? ''"
            />

            <CommentsCommentSection
                :key="post.slug"
                :slug="post.slug"
                :allow-comments="post.allow_comments"
            />

            <USeparator class="my-10" />

            <!-- Article Footer -->
            <footer class="flex items-center justify-between">

                <UButton
                    to="/blog"
                    color="neutral"
                    variant="outline"
                    icon="i-lucide-arrow-left"
                >
                    All Articles
                </UButton>

                <span class="text-sm text-muted">
                    {{ post.category.name }}
                </span>

            </footer>

        </article>

    </UContainer>
</template>
