<script setup lang="ts">
const props = withDefaults(defineProps<{
    loading?: boolean
    error?: string
    placeholder?: string
    submitLabel?: string
    showCancel?: boolean
}>(), {
    loading: false,
    error: '',
    placeholder: 'Share your thoughts or ask a question...',
    submitLabel: 'Post Comment',
    showCancel: false
})

const body = defineModel<string>({
    required: true
})

const emit = defineEmits<{
    submit: []
    cancel: []
}>()

const preview = ref(false)

const maxLength = 10000

const canSubmit = computed(() => {
    return body.value.trim().length >= 2
        && body.value.length <= maxLength
        && !props.loading
})
</script>

<template>
    <form
        class="space-y-3"
        @submit.prevent="emit('submit')"
    >
        <div class="flex items-center justify-between">
            <div class="flex gap-1">
                <UButton
                    label="Write"
                    size="sm"
                    color="neutral"
                    type="button"
                    :variant="!preview ? 'soft' : 'ghost'"
                    @click="preview = false"
                />

                <UButton
                    label="Preview"
                    size="sm"
                    color="neutral"
                    type="button"
                    :variant="preview ? 'soft' : 'ghost'"
                    @click="preview = true"
                />
            </div>

            <span class="text-xs text-muted">
                Markdown supported
            </span>
        </div>

        <UTextarea
            v-if="!preview"
            v-model="body"
            :placeholder="placeholder"
            :rows="4"
            :maxlength="maxLength"
            :disabled="loading"
            class="w-full"
        />

        <div
            v-else
            class="min-h-32 rounded-lg border border-default p-4"
        >
            <BlogMarkdownContent
                v-if="body.trim()"
                :content="body"
            />

            <p v-else class="text-sm text-muted">
                Nothing to preview.
            </p>
        </div>

        <p
            v-if="error"
            class="text-sm text-error"
        >
            {{ error }}
        </p>

        <div class="flex items-center justify-between gap-3">
            <span class="text-xs text-muted">
                {{ body.length.toLocaleString() }}
                / {{ maxLength.toLocaleString() }}
            </span>

            <div class="flex gap-2">
                <UButton
                    v-if="showCancel"
                    label="Cancel"
                    color="neutral"
                    variant="ghost"
                    type="button"
                    :disabled="loading"
                    @click="emit('cancel')"
                />

                <UButton
                    :label="submitLabel"
                    icon="i-lucide-send"
                    type="submit"
                    :loading="loading"
                    :disabled="!canSubmit"
                />
            </div>
        </div>
    </form>
</template>
