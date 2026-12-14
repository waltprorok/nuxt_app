<script setup lang="ts">
import type {
    MarkdownAction,
    MarkdownEditorMode
} from '~/types/markdown'

const props = withDefaults(
    defineProps<{
        placeholder?: string
        minHeight?: number
        maxLength?: number
        defaultMode?: MarkdownEditorMode
    }>(),
    {
        placeholder: 'Write your article using Markdown...',
        minHeight: 450,
        maxLength: 100000,
        defaultMode: 'split'
    }
)

const content = defineModel<string>({
    required: true
})

const textarea = ref<HTMLTextAreaElement | null>(null)

const mode = ref<MarkdownEditorMode>(props.defaultMode)

const {
    wordCount,
    characterCount,
    applyAction,
    handleKeyboardShortcut
} = useMarkdownEditor(content, textarea)

const modes = [
    {
        label: 'Edit',
        value: 'edit',
        icon: 'i-lucide-pencil'
    },
    {
        label: 'Preview',
        value: 'preview',
        icon: 'i-lucide-eye'
    },
    {
        label: 'Split',
        value: 'split',
        icon: 'i-lucide-columns-2'
    }
] as const

const showEditor = computed(() => {
    return mode.value !== 'preview'
})

const showPreview = computed(() => {
    return mode.value !== 'edit'
})

const exceedsLimit = computed(() => {
    return characterCount.value > props.maxLength
})

function handleAction(action: MarkdownAction) {
    applyAction(action)
}
</script>

<template>
    <div class="border border-default rounded-xl overflow-hidden">

        <!-- Editor Header -->
        <div
            class="flex flex-wrap items-center justify-between
                   gap-3 px-4 py-3 bg-elevated
                   border-b border-default"
        >

            <div class="flex items-center gap-2">

                <UIcon
                    name="i-lucide-file-code"
                    class="size-5 text-primary"
                />

                <span class="text-sm font-semibold">
                    Markdown Editor
                </span>

            </div>

            <!-- View Modes -->
            <div class="flex items-center gap-1">

                <UButton
                    v-for="item in modes"
                    :key="item.value"
                    type="button"
                    :icon="item.icon"
                    :color="mode === item.value
                        ? 'primary'
                        : 'neutral'"
                    :variant="mode === item.value
                        ? 'soft'
                        : 'ghost'"
                    :aria-pressed="mode === item.value"
                    size="sm"
                    @click="mode = item.value"
                >
                    {{ item.label }}
                </UButton>

            </div>

        </div>

        <!-- Formatting Toolbar -->
        <div
            v-if="showEditor"
            class="px-3 py-2 border-b border-default"
        >

            <EditorMarkdownToolbar
                @action="handleAction"
            />

        </div>

        <!-- Editor and Preview -->
        <div
            class="grid grid-cols-1"
            :class="{
                'lg:grid-cols-2': mode === 'split'
            }"
        >

            <!-- Markdown Input -->
            <div
                v-if="showEditor"
                class="min-w-0"
            >

                <div
                    class="px-4 py-2 text-xs font-medium
                           uppercase tracking-wider
                           text-muted bg-elevated"
                >
                    Markdown
                </div>

                <textarea
                    ref="textarea"
                    v-model="content"
                    :placeholder="placeholder"
                    :style="{
                        minHeight: `${minHeight}px`
                    }"
                    aria-label="Article Markdown content"
                    :aria-invalid="exceedsLimit"
                    spellcheck="false"
                    class="block w-full p-5 resize-y
                           bg-default text-default
                           font-mono text-sm leading-7
                           outline-none
                           focus-visible:ring-2
                           focus-visible:ring-inset
                           focus-visible:ring-primary"
                    @keydown="handleKeyboardShortcut"
                />

            </div>

            <!-- Live Preview -->
            <div
                v-if="showPreview"
                class="min-w-0"
                :class="{
                    'border-t lg:border-t-0 lg:border-l border-default':
                        mode === 'split'
                }"
            >

                <div
                    class="px-4 py-2 text-xs font-medium
                           uppercase tracking-wider
                           text-muted bg-elevated"
                >
                    Preview
                </div>

                <div
                    class="p-5 overflow-auto"
                    :style="{
                        minHeight: `${minHeight}px`
                    }"
                >

                    <BlogMarkdownContent
                        v-if="content.trim()"
                        :content="content"
                    />

                    <div
                        v-else
                        class="flex flex-col items-center
                               justify-center py-24 text-muted"
                    >

                        <UIcon
                            name="i-lucide-file-text"
                            class="size-10 mb-3"
                        />

                        <p class="text-sm">
                            Your Markdown preview will appear here.
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- Editor Footer -->
        <div
            class="flex flex-wrap items-center justify-between
                   gap-3 px-4 py-3 border-t border-default
                   bg-elevated"
        >

            <div class="flex items-center gap-2 text-xs text-muted">

                <UIcon name="i-lucide-info" />

                Markdown formatting supported

            </div>

            <div class="flex items-center gap-4 text-xs">

                <span class="text-muted">
                    {{ wordCount.toLocaleString('en-US') }} words
                </span>

                <span
                    :class="exceedsLimit
                        ? 'text-error'
                        : 'text-muted'"
                >
                    {{ characterCount.toLocaleString('en-US') }}
                    /
                    {{ maxLength.toLocaleString('en-US') }}
                    characters
                </span>

            </div>

        </div>

        <div
            v-if="exceedsLimit"
            role="alert"
            class="px-4 py-2 text-sm text-error
                   border-t border-default"
        >
            Article content exceeds the maximum character limit.
        </div>

    </div>
</template>
