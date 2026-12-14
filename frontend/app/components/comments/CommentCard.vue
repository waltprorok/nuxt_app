<script setup lang="ts">
import type { Comment } from '~/types/comment'

const props = withDefaults(defineProps<{
    comment: Comment
    currentUserId?: number | null
    allowReply?: boolean
}>(), {
    currentUserId: null,
    allowReply: false
})

const emit = defineEmits<{
    reply: [comment: Comment]
    edit: [comment: Comment]
    delete: [comment: Comment]
}>()

const isOwner = computed(() => {
    return props.currentUserId === props.comment.author.id
})

function formatDate(date: string): string {
    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        timeZone: 'UTC'
    }).format(new Date(date))
}
</script>

<template>
    <div class="flex items-start gap-3">
        <UAvatar
            :alt="comment.author.name"
            size="md"
        />

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-semibold text-highlighted">
                    {{ comment.author.name }}
                </span>

                <span class="text-xs text-muted">
                    {{ formatDate(comment.created_at) }}
                </span>

                <span
                    v-if="comment.is_edited"
                    class="text-xs italic text-muted"
                >
                    (edited)
                </span>
            </div>

            <div class="mt-2 break-words">
                <BlogMarkdownContent
                    :content="comment.body"
                />
            </div>

            <div class="mt-2 flex flex-wrap items-center gap-1">
                <UButton
                    v-if="allowReply && currentUserId"
                    label="Reply"
                    icon="i-lucide-reply"
                    color="neutral"
                    variant="ghost"
                    size="xs"
                    @click="emit('reply', comment)"
                />

                <UButton
                    v-if="isOwner"
                    label="Edit"
                    icon="i-lucide-pencil"
                    color="neutral"
                    variant="ghost"
                    size="xs"
                    @click="emit('edit', comment)"
                />

                <UButton
                    v-if="isOwner"
                    label="Delete"
                    icon="i-lucide-trash-2"
                    color="error"
                    variant="ghost"
                    size="xs"
                    @click="emit('delete', comment)"
                />
            </div>
        </div>
    </div>
</template>
