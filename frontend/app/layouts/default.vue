<script setup lang="ts">
const { user, fetchUser, logout } = useAuth()

const route = useRoute()

const mobileMenuOpen = ref(false)
const loggingOut = ref(false)

onMounted(async () => {
    if (!user.value) {
        await fetchUser()
    }
})

watch(() => route.path, () => {
    mobileMenuOpen.value = false
})

async function handleLogout() {
    if (loggingOut.value) return

    loggingOut.value = true

    try {
        await logout()
        await navigateTo('/')
    } finally {
        loggingOut.value = false
    }
}
</script>

<template>
    <div class="min-h-screen flex flex-col">

        <!-- Header -->
        <header class="sticky top-0 z-50 border-b border-default
                       bg-default/95 backdrop-blur">

            <UContainer>

                <div class="flex h-18 items-center justify-between gap-6">

                    <!-- Logo and Brand -->
                    <NuxtLink
                        to="/"
                        class="flex items-center gap-3 shrink-0"
                    >
                        <div class="flex size-10 items-center justify-center
                                    rounded-xl bg-primary/10">

                            <UIcon
                                name="i-lucide-code-xml"
                                class="size-6 text-primary"
                            />

                        </div>

                        <div>
                            <span class="block text-lg font-bold text-highlighted">
                                DevKnowledge
                            </span>

                            <span class="block text-xs text-muted">
                                Developer Knowledge Base
                            </span>
                        </div>

                    </NuxtLink>

                    <!-- Desktop Navigation -->
                    <nav
                        aria-label="Main navigation"
                        class="hidden md:flex items-center gap-2 flex-1"
                    >

                        <UButton
                            to="/"
                            label="Home"
                            icon="i-lucide-house"
                            color="neutral"
                            variant="ghost"
                            active-color="primary"
                            active-variant="soft"
                            exact
                        />

                        <UButton
                            to="/blog"
                            label="Blog"
                            icon="i-lucide-book-open"
                            color="neutral"
                            variant="ghost"
                            active-color="primary"
                            active-variant="soft"
                        />

                        <UButton
                            v-if="user"
                            to="/dashboard"
                            label="Dashboard"
                            icon="i-lucide-layout-dashboard"
                            color="neutral"
                            variant="ghost"
                            active-color="primary"
                            active-variant="soft"
                        />

                    </nav>

                    <!-- Desktop Authentication -->
                    <div class="hidden md:flex items-center gap-3">

                        <UColorModeButton />

                        <div class="h-8 w-px bg-border" />

                        <template v-if="user">

                            <NuxtLink
                                to="/dashboard"
                                class="flex items-center gap-2"
                            >
                                <UAvatar
                                    :alt="user.name"
                                    size="sm"
                                />

                                <span class="hidden lg:block text-sm font-medium">
                                    {{ user.name }}
                                </span>
                            </NuxtLink>

                            <UButton
                                label="Logout"
                                icon="i-lucide-log-out"
                                color="neutral"
                                variant="outline"
                                :loading="loggingOut"
                                @click="handleLogout"
                            />

                        </template>

                        <template v-else>

                            <UButton
                                to="/login"
                                label="Sign In"
                                color="neutral"
                                variant="ghost"
                            />

                            <UButton
                                to="/register"
                                label="Get Started"
                                icon="i-lucide-arrow-right"
                                trailing
                            />

                        </template>

                    </div>

                    <!-- Mobile Controls -->
                    <div class="flex md:hidden items-center gap-2">

                        <UColorModeButton />

                        <UButton
                            :icon="mobileMenuOpen
                                ? 'i-lucide-x'
                                : 'i-lucide-menu'"
                            :aria-label="mobileMenuOpen
                                ? 'Close navigation'
                                : 'Open navigation'"
                            :aria-expanded="mobileMenuOpen"
                            aria-controls="mobile-navigation"
                            color="neutral"
                            variant="ghost"
                            size="lg"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                        />

                    </div>

                </div>

                <!-- Mobile Navigation -->
                <nav
                    v-if="mobileMenuOpen"
                    id="mobile-navigation"
                    aria-label="Mobile navigation"
                    class="md:hidden border-t border-default py-4
                           flex flex-col gap-2"
                >

                    <UButton
                        to="/"
                        label="Home"
                        icon="i-lucide-house"
                        color="neutral"
                        variant="ghost"
                        block
                        exact
                        class="justify-start"
                    />

                    <UButton
                        to="/blog"
                        label="Blog"
                        icon="i-lucide-book-open"
                        color="neutral"
                        variant="ghost"
                        block
                        class="justify-start"
                    />

                    <template v-if="user">

                        <UButton
                            to="/dashboard"
                            label="Dashboard"
                            icon="i-lucide-layout-dashboard"
                            color="neutral"
                            variant="ghost"
                            block
                            class="justify-start"
                        />

                        <UButton
                            to="/dashboard/favorites"
                            label="My Favorites"
                            icon="i-lucide-bookmark"
                            color="neutral"
                            variant="ghost"
                            block
                            class="justify-start"
                        />

                        <USeparator class="my-2" />

                        <div class="flex items-center gap-3 px-3 py-2">

                            <UAvatar
                                :alt="user.name"
                                size="md"
                            />

                            <span class="font-medium">
                                {{ user.name }}
                            </span>

                        </div>

                        <UButton
                            label="Logout"
                            icon="i-lucide-log-out"
                            color="neutral"
                            variant="outline"
                            block
                            :loading="loggingOut"
                            @click="handleLogout"
                        />

                    </template>

                    <template v-else>

                        <USeparator class="my-2" />

                        <UButton
                            to="/login"
                            label="Sign In"
                            color="neutral"
                            variant="outline"
                            block
                        />

                        <UButton
                            to="/register"
                            label="Get Started"
                            block
                        />

                    </template>

                </nav>

            </UContainer>

        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-default bg-elevated/30">

            <UContainer class="py-8">

                <div class="flex flex-col md:flex-row
                            items-center justify-between gap-5">

                    <!-- Footer Brand -->
                    <div class="flex items-center gap-2">

                        <UIcon
                            name="i-lucide-code-xml"
                            class="size-5 text-primary"
                        />

                        <span class="font-semibold text-highlighted">
                            DevKnowledge
                        </span>

                        <span class="text-sm text-muted">
                            &copy; {{ new Date().getFullYear() }}
                        </span>

                    </div>

                    <!-- Footer Navigation -->
                    <nav
                        aria-label="Footer navigation"
                        class="flex items-center gap-6 text-sm text-muted"
                    >

                        <NuxtLink
                            to="/"
                            class="hover:text-primary transition-colors"
                        >
                            Home
                        </NuxtLink>

                        <NuxtLink
                            to="/blog"
                            class="hover:text-primary transition-colors"
                        >
                            Blog
                        </NuxtLink>

                    </nav>

                    <!-- Technology Badges -->
                    <div class="flex items-center gap-2">

                        <UBadge
                            color="error"
                            variant="subtle"
                        >
                            Laravel 12
                        </UBadge>

                        <UBadge
                            color="success"
                            variant="subtle"
                        >
                            Nuxt 4
                        </UBadge>

                    </div>

                </div>

            </UContainer>

        </footer>

    </div>
</template>
