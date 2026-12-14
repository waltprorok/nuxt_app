<script setup lang="ts">
import type { MyPost } from '~/types/my-post'

defineProps<{
    post: MyPost | null
    loading?: boolean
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
        title="Delete Article"
        description="Confirm that you want to delete this article."
        :dismissible="!loading"
    >

        <template #body>

            <UAlert
                color="error"
                variant="subtle"
                icon="i-lucide-triangle-alert"
                title="Delete this article?"
                :description="`You are about to delete '${post?.title ?? ''}'. It will no longer be available in your dashboard or the public blog.`"
            />

        </template>

        <template #footer>

            <div class="flex justify-end gap-3 w-full">

                <UButton
                    color="neutral"
                    variant="outline"
                    :disabled="loading"
                    @click="open = false"
                >
                    Cancel
                </UButton>

                <UButton
                    color="error"
                    icon="i-lucide-trash-2"
                    :loading="loading"
                    @click="emit('confirm')"
                >
                    Delete Article
                </UButton>

            </div>

        </template>

    </UModal>
</template>
