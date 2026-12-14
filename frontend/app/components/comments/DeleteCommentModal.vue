<script setup lang="ts">
import type { Comment } from '~/types/comment'

defineProps<{
    comment: Comment | null
    loading: boolean
}>()

const open = defineModel<boolean>({
    required: true
})

const emit = defineEmits<{
    confirm: []
}>()
</script>

<template>
    <UModal
        v-model:open="open"
        title="Delete Comment"
        description="Are you sure you want to delete this comment?"
        :dismissible="!loading"
    >
        <template #body>
            <div class="space-y-4">
                <UAlert
                    color="error"
                    variant="soft"
                    icon="i-lucide-alert-triangle"
                    title="This action cannot be undone."
                    :description="
                        comment?.parent_id === null
                            ? 'This comment and its replies will be removed.'
                            : 'This reply will be removed.'
                    "
                />

                <p
                    v-if="comment"
                    class="line-clamp-3 text-sm text-muted"
                >
                    {{ comment.body }}
                </p>
            </div>
        </template>

        <template #footer>
            <div class="flex w-full justify-end gap-2">
                <UButton
                    label="Cancel"
                    color="neutral"
                    variant="outline"
                    :disabled="loading"
                    @click="open = false"
                />

                <UButton
                    label="Delete Comment"
                    icon="i-lucide-trash-2"
                    color="error"
                    :loading="loading"
                    @click="emit('confirm')"
                />
            </div>
        </template>
    </UModal>
</template>
