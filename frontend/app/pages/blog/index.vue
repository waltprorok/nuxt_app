<script setup lang="ts">
const { getPosts } = usePosts()

const { data, status, error } = await getPosts()
</script>

<template>
    <UContainer class="py-10">
        <h1 class="text-3xl font-bold mb-6">
            Developer Blog
        </h1>

        <p>Status: {{ status }}</p>

        <pre v-if="error">{{ error }}</pre>

        <pre>{{ data }}</pre>
    </UContainer>
</template>
