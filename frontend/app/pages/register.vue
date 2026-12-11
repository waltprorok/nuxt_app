<script setup lang="ts">
const { register } = useAuth()

definePageMeta({
    middleware: 'guest'
})

useSeoMeta({
    title: 'Register'
})

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})

const errors = ref<Record<string, string[]>>({})
const loading = ref(false)

const submit = async () => {
    loading.value = true
    errors.value = {}

    try {
        await register(form)

        await navigateTo('/dashboard')
    } catch (error: any) {
        errors.value = error.data?.errors ?? {
            general: ['Unable to register.']
        }
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <UContainer class="py-16">
        <div class="max-w-md mx-auto">

            <UCard>
                <!-- Card Header -->
                <template #header>
                    <h1 class="text-2xl font-bold">
                        Create an Account
                    </h1>

                    <p class="text-sm text-muted mt-1">
                        Enter your information to get started.
                    </p>
                </template>

                <!-- Registration Form -->
                <form
                    class="space-y-5"
                    @submit.prevent="submit"
                >
                    <UFormField
                        label="Full Name"
                        name="name"
                        :error="errors.name?.[0]"
                        required
                    >
                        <UInput
                            v-model="form.name"
                            type="text"
                            icon="i-lucide-user-round"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <UFormField
                        label="Email Address"
                        name="email"
                        :error="errors.email?.[0]"
                        required
                    >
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

                    <UFormField
                        label="Password"
                        name="password"
                        :error="errors.password?.[0]"
                        required
                    >
                        <UInput
                            v-model="form.password"
                            type="password"
                            icon="i-lucide-lock"
                            placeholder="Create a password"
                            autocomplete="new-password"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <UFormField
                        label="Confirm Password"
                        name="password_confirmation"
                        :error="errors.password_confirmation?.[0]"
                        required
                    >
                        <UInput
                            v-model="form.password_confirmation"
                            type="password"
                            icon="i-lucide-lock-keyhole"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            class="w-full"
                            required
                        />
                    </UFormField>

                    <!-- General Error -->
                    <UAlert
                        v-if="errors.general"
                        color="error"
                        variant="subtle"
                        icon="i-lucide-circle-alert"
                        :description="errors.general[0]"
                    />

                    <!-- Submit Button -->
                    <UButton
                        type="submit"
                        size="lg"
                        icon="i-lucide-user-plus"
                        block
                        :loading="loading"
                        :disabled="loading"
                    >
                        Create Account
                    </UButton>
                </form>

                <!-- Card Footer -->
                <template #footer>
                    <div class="text-center text-sm">
                        <span class="text-muted">
                            Already have an account?
                        </span>

                        <NuxtLink
                            to="/login"
                            class="text-primary font-medium ml-1 hover:underline"
                        >
                            Sign In
                        </NuxtLink>
                    </div>
                </template>
            </UCard>

        </div>
    </UContainer>
</template>
