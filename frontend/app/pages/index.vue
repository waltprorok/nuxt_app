<script setup>
const config = useRuntimeConfig();

// definePageMeta({
//     middleware: 'guest'
// })

const { data, pending, error } = await useFetch(
    `${config.public.apiBase}/test`
);
</script>

<template>
    <UContainer class="py-10">
        <UCard>
            <template #header>
                <h1 class="text-2xl font-bold">
                    Laravel + Nuxt
                </h1>
            </template>

            <p class="mb-4">
                Welcome to our application.
            </p>

            <div class="flex gap-3">
                <UButton
                    to="/login"
                    icon="i-lucide-log-in"
                >
                    Login
                </UButton>

                <UButton
                    to="/register"
                    color="neutral"
                    variant="outline"
                    icon="i-lucide-user-plus"
                >
                    Register
                </UButton>
            </div>
        </UCard>
    </UContainer>
</template>
