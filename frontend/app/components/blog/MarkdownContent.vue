<script setup lang="ts">
const props = defineProps<{
    content: string
}>()

const { renderMarkdown } = useMarkdown()

const renderedContent = computed(() => {
    return renderMarkdown(props.content)
})
</script>

<template>
    <div
        class="markdown-content"
        v-html="renderedContent"
    />
</template>
