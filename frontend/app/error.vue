<script setup lang="ts">
import type { NuxtError } from '#app'

defineProps<{
    error: NuxtError
}>()

const handleError = () => {
    clearError({
        redirect: '/blog'
    })
}
</script>

<template>
    <UApp>

        <UContainer class="min-h-screen flex
                           items-center justify-center">

            <div class="text-center max-w-lg">

                <UIcon
                    name="i-lucide-circle-alert"
                    class="size-16 text-primary mb-6"
                />

                <h1 class="text-7xl font-bold text-primary">
                    {{ error.statusCode }}
                </h1>

                <h2 class="text-2xl font-semibold mt-4">
                    {{ error.statusCode === 404
                    ? 'Page Not Found'
                    : 'Something Went Wrong' }}
                </h2>

                <p class="text-muted mt-4">
                    {{ error.statusCode === 404
                    ? 'The page you are looking for could not be found.'
                    : 'An unexpected error occurred.' }}
                </p>

                <UButton
                    class="mt-8"
                    icon="i-lucide-arrow-left"
                    @click="handleError"
                >
                    Return to Blog
                </UButton>

            </div>

        </UContainer>

    </UApp>
</template>
