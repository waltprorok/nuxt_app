<script setup lang="ts">
import type { Post } from '~/types/post'

defineProps<{
    post: Post
}>()

function formatDate(date: string | null): string {
    if (!date) {
        return ''
    }

    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        timeZone: 'UTC'
    }).format(new Date(date))
}
</script>

<template>
    <UCard
        class="h-full flex flex-col hover:ring-primary transition-all"
        :ui="{
            body: 'flex-1',
            footer: 'mt-auto'
        }"
    >

        <!-- Category and Date -->
        <div class="flex items-center justify-between gap-3 mb-4">

            <NuxtLink
                :to="{
                    path: '/blog',
                    query: {
                        category: post.category.slug
                    }
                }"
            >
                <UBadge color="primary" variant="subtle">
                    {{ post.category.name }}
                </UBadge>
            </NuxtLink>

            <span class="text-xs text-muted">
                {{ formatDate(post.published_at) }}
            </span>

        </div>

        <!-- Article Title -->
        <h2 class="text-xl font-semibold mb-3">

            <NuxtLink
                :to="`/blog/${post.slug}`"
                class="text-highlighted hover:text-primary transition-colors"
            >
                {{ post.title }}
            </NuxtLink>

        </h2>

        <!-- Article Excerpt -->
        <p
            v-if="post.excerpt"
            class="text-sm text-muted leading-relaxed line-clamp-4 mb-4"
        >
            {{ post.excerpt }}
        </p>

        <!-- Tags -->
        <div class="flex flex-wrap gap-2 mb-4">

            <NuxtLink
                v-for="tag in post.tags"
                :key="tag.id"
                :to="{
                    path: '/blog',
                    query: {
                        tag: tag.slug
                    }
                }"
            >
                <UBadge
                    color="neutral"
                    variant="outline"
                    class="hover:text-primary transition-colors"
                >
                    {{ tag.name }}
                </UBadge>
            </NuxtLink>

        </div>

        <!-- Read Article -->
        <UButton
            :to="`/blog/${post.slug}`"
            color="primary"
            variant="link"
            trailing-icon="i-lucide-arrow-right"
            class="px-0"
        >
            Read Article
        </UButton>

        <!-- Footer -->
        <template #footer>

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-2">

                    <UAvatar
                        :alt="post.author.name"
                        size="sm"
                    />

                    <span class="text-sm font-medium">
                        {{ post.author.name }}
                    </span>

                </div>

                <div class="flex items-center gap-1 text-sm text-muted">

                    <UIcon name="i-lucide-message-circle" />

                    {{ post.comments_count }}

                </div>

            </div>

        </template>

    </UCard>
</template>
