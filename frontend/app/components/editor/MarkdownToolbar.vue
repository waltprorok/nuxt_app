<script setup lang="ts">
import type {
    MarkdownAction,
    MarkdownToolbarItem
} from '~/types/markdown'

defineProps<{
    disabled?: boolean
}>()

const emit = defineEmits<{
    action: [action: MarkdownAction]
}>()

const groups: MarkdownToolbarItem[][] = [
    [
        {
            action: 'heading',
            label: 'Heading',
            icon: 'i-lucide-heading'
        },
        {
            action: 'bold',
            label: 'Bold',
            icon: 'i-lucide-bold',
            shortcut: 'Ctrl/Cmd+B'
        },
        {
            action: 'italic',
            label: 'Italic',
            icon: 'i-lucide-italic',
            shortcut: 'Ctrl/Cmd+I'
        },
        {
            action: 'strikethrough',
            label: 'Strikethrough',
            icon: 'i-lucide-strikethrough'
        }
    ],
    [
        {
            action: 'unordered-list',
            label: 'Bullet List',
            icon: 'i-lucide-list'
        },
        {
            action: 'ordered-list',
            label: 'Numbered List',
            icon: 'i-lucide-list-ordered'
        },
        {
            action: 'blockquote',
            label: 'Blockquote',
            icon: 'i-lucide-quote'
        }
    ],
    [
        {
            action: 'inline-code',
            label: 'Inline Code',
            icon: 'i-lucide-code'
        },
        {
            action: 'code-block',
            label: 'Code Block',
            icon: 'i-lucide-square-code'
        }
    ],
    [
        {
            action: 'link',
            label: 'Insert Link',
            icon: 'i-lucide-link',
            shortcut: 'Ctrl/Cmd+K'
        },
        {
            action: 'image',
            label: 'Insert Image',
            icon: 'i-lucide-image'
        },
        {
            action: 'horizontal-rule',
            label: 'Horizontal Rule',
            icon: 'i-lucide-minus'
        }
    ]
]
</script>

<template>
    <div
        class="flex flex-wrap items-center gap-2"
        role="group"
        aria-label="Markdown formatting"
    >

        <div
            v-for="(group, index) in groups"
            :key="index"
            class="flex items-center gap-1"
        >

            <UTooltip
                v-for="item in group"
                :key="item.action"
                :text="item.shortcut
                    ? `${item.label} (${item.shortcut})`
                    : item.label"
            >

                <UButton
                    type="button"
                    :icon="item.icon"
                    :aria-label="item.label"
                    :disabled="disabled"
                    color="neutral"
                    variant="ghost"
                    size="sm"
                    @mousedown.prevent
                    @click="emit('action', item.action)"
                />

            </UTooltip>

            <div
                v-if="index < groups.length - 1"
                class="h-6 w-px bg-default ml-2"
            />

        </div>

    </div>
</template>
