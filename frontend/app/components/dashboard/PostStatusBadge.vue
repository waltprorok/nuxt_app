<script setup lang="ts">
import type { PostStatus } from '~/types/post'

const props = defineProps<{
    status: PostStatus
}>()

const configuration = {
    draft: {
        label: 'Draft',
        color: 'warning',
        icon: 'i-lucide-file-pen'
    },
    published: {
        label: 'Published',
        color: 'success',
        icon: 'i-lucide-circle-check'
    },
    archived: {
        label: 'Archived',
        color: 'neutral',
        icon: 'i-lucide-archive'
    }
} as const

const badge = computed(() => {
    return configuration[props.status]
})
</script>

<template>
    <UBadge
        :color="badge.color"
        :icon="badge.icon"
        variant="subtle"
    >
        {{ badge.label }}
    </UBadge>
</template>
