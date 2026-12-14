<script setup lang="ts">
definePageMeta({
    middleware: 'guest'
})

const { login } = useAuth()

const form = reactive({
    email: '',
    password: ''
})

const errorMessage = ref('')
const loading = ref(false)
const showPassword = ref(false)

const submit = async () => {
    if (loading.value) return

    loading.value = true
    errorMessage.value = ''

    try {
        await login(form)

        await navigateTo('/dashboard')
    } catch (error: any) {
        errorMessage.value =
            error.data?.message ?? 'Unable to log in.'
    } finally {
        loading.value = false
    }
}

useSeoMeta({
    title: 'Login',
    robots: 'noindex, nofollow'
})
</script>

<template>
    <UContainer class="py-16 lg:py-24">

        <div class="w-full max-w-lg mx-auto">

            <!-- Welcome Header -->
            <div class="text-center mb-8">

                <div class="flex items-center justify-center
                            size-16 rounded-2xl bg-primary/10
                            mx-auto mb-5">

                    <UIcon
                        name="i-lucide-log-in"
                        class="size-8 text-primary"
                    />

                </div>

                <h1 class="text-3xl font-bold text-highlighted">
                    Welcome Back
                </h1>

                <p class="mt-3 text-base text-muted">
                    Sign in to your Developer Knowledge Base account.
                </p>

            </div>

            <!-- Login Card -->
            <UCard
                :ui="{
                    body: 'p-6 sm:p-10',
                    footer: 'p-6 sm:px-10'
                }"
            >

                <form
                    class="flex flex-col gap-6"
                    @submit.prevent="submit"
                >

                    <!-- Email -->
                    <UFormField
                        label="Email Address"
                        size="xl"
                        required
                        :ui="{ container: 'mt-2' }"
                    >
                        <UInput
                            v-model="form.email"
                            type="email"
                            icon="i-lucide-mail"
                            placeholder="you@example.com"
                            autocomplete="email"
                            size="xl"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <!-- Password -->
                    <UFormField
                        label="Password"
                        size="xl"
                        required
                        :ui="{ container: 'mt-2' }"
                    >
                        <UInput
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            icon="i-lucide-lock"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            size="xl"
                            class="w-full"
                            required
                        >

                            <template #trailing>
                                <UButton
                                    type="button"
                                    color="neutral"
                                    variant="ghost"
                                    size="sm"
                                    :icon="showPassword
                                        ? 'i-lucide-eye-off'
                                        : 'i-lucide-eye'"
                                    :aria-label="showPassword
                                        ? 'Hide password'
                                        : 'Show password'"
                                    @click="showPassword = !showPassword"
                                />
                            </template>

                        </UInput>
                    </UFormField>

                    <!-- Error Message -->
                    <UAlert
                        v-if="errorMessage"
                        color="error"
                        variant="soft"
                        icon="i-lucide-circle-alert"
                        title="Unable to sign in"
                        :description="errorMessage"
                    />

                    <!-- Submit Button -->
                    <UButton
                        type="submit"
                        size="xl"
                        block
                        class="mt-2 py-3"
                        trailing-icon="i-lucide-arrow-right"
                        :loading="loading"
                        :disabled="loading"
                    >
                        Sign In
                    </UButton>

                </form>

                <!-- Registration -->
                <template #footer>
                    <div class="text-center">

                        <p class="text-sm text-muted">
                            Don't have an account?
                        </p>

                        <UButton
                            to="/register"
                            label="Create an Account"
                            color="neutral"
                            variant="outline"
                            size="lg"
                            block
                            class="mt-4"
                        />

                    </div>
                </template>

            </UCard>

            <!-- Back to Homepage -->
            <div class="mt-8 text-center">

                <UButton
                    to="/"
                    label="Back to Home"
                    icon="i-lucide-arrow-left"
                    color="neutral"
                    variant="ghost"
                />

            </div>

        </div>

    </UContainer>
</template>
