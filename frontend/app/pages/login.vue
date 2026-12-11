<script setup lang="ts">
const { login } = useAuth()

const form = reactive({
    email: '',
    password: ''
})

const errorMessage = ref('')
const loading = ref(false)

const submit = async () => {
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
</script>

<template>
    <UContainer class="py-16">
        <div class="max-w-md mx-auto">

            <UCard>
                <template #header>
                    <h1 class="text-2xl font-bold">
                        Login
                    </h1>

                    <p class="text-sm text-muted mt-1">
                        Sign in to your account.
                    </p>
                </template>

                <form
                    class="space-y-5"
                    @submit.prevent="submit"
                >
                    <UFormField label="Email" required>
                        <UInput
                            v-model="form.email"
                            type="email"
                            icon="i-lucide-mail"
                            placeholder="Enter your email"
                            autocomplete="email"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <UFormField label="Password" required>
                        <UInput
                            v-model="form.password"
                            type="password"
                            icon="i-lucide-lock"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <UAlert
                        v-if="errorMessage"
                        color="error"
                        icon="i-lucide-circle-alert"
                        :description="errorMessage"
                    />

                    <UButton
                        type="submit"
                        size="lg"
                        block
                        :loading="loading"
                    >
                        Sign In
                    </UButton>
                </form>

                <template #footer>
                    <div class="text-center text-sm">
                        Don't have an account?

                        <NuxtLink
                            to="/register"
                            class="text-primary font-medium"
                        >
                            Register
                        </NuxtLink>
                    </div>
                </template>
            </UCard>

        </div>
    </UContainer>
</template>
