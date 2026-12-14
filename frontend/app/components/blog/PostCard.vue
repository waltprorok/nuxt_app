<script setup lang="ts">
import type {Post} from '~/types/post'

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
    <UCard class="h-full hover:ring-primary transition-all">

        <!-- Category and Date -->
        <div class="flex items-center justify-between gap-2 mb-4">
            <UBadge
                color="primary"
                variant="subtle"
            >
                {{ post.category.name }}
            </UBadge>

            <span class="text-xs text-muted">
                {{ formatDate(post.published_at) }}
            </span>
        </div>

        <!-- Title -->
        <div class="flex flex-wrap gap-2">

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
                    class="cursor-pointer hover:text-primary
                   transition-colors"
                >
                    {{ tag.name }}
                </UBadge>

            </NuxtLink>

        </div>

        <!-- Excerpt -->
        <p class="text-sm text-muted leading-relaxed mb-5">
            {{ post.excerpt }}
        </p>

        <!-- Tags -->
        <div class="flex flex-wrap gap-2">
            <UBadge
                v-for="tag in post.tags"
                :key="tag.id"
                color="neutral"
                variant="outline"
            >
                {{ tag.name }}
            </UBadge>
        </div>

        <!-- Footer -->
        <template #footer>
            <div class="flex items-center justify-between gap-3">

                <div class="flex items-center gap-2">
                    <UAvatar
                        :alt="post.author.name"
                        size="sm"
                    />

                    <span class="text-sm font-medium">
                        {{ post.author.name }}
                    </span>
                </div>

                <div class="flex items-center gap-1 text-muted text-sm">
                    <UIcon name="i-lucide-message-circle"/>

                    {{ post.comments_count }}
                </div>

            </div>
        </template>

    </UCard>
</template>
