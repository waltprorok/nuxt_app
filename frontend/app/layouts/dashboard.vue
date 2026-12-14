<script setup lang="ts">
useSeoMeta({
    robots: 'noindex, nofollow'
})

const route = useRoute()

const navigation = [
    {
        label: 'Overview',
        icon: 'i-lucide-layout-dashboard',
        to: '/dashboard'
    },
    {
        label: 'My Articles',
        icon: 'i-lucide-file-text',
        to: '/dashboard/posts'
    },
    {
        label: 'Create Article',
        icon: 'i-lucide-square-pen',
        to: '/dashboard/posts/create'
    }
]

function isActive(path: string) {
    if (path === '/dashboard') {
        return route.path === path
    }

    if (path === '/dashboard/posts') {
        return route.path === path ||
            (
                route.path.startsWith(`${path}/`) &&
                route.path !== '/dashboard/posts/create'
            )
    }

    return route.path === path
}
</script>

<template>
    <NuxtLayout name="default">

        <UContainer class="py-8">

            <div class="grid grid-cols-1
                        lg:grid-cols-[220px_minmax(0,1fr)]
                        gap-8">

                <!-- Dashboard Sidebar -->
                <aside>
                    <div class="mb-4 px-3">
                        <p class="text-xs font-semibold
                                  uppercase tracking-wider
                                  text-muted">
                            Workspace
                        </p>
                    </div>

                    <nav
                        class="flex flex-col gap-1"
                        aria-label="Dashboard navigation"
                    >

                        <UButton
                            v-for="item in navigation"
                            :key="item.to"
                            :to="item.to"
                            :icon="item.icon"
                            :color="isActive(item.to)
                                ? 'primary'
                                : 'neutral'"
                            :variant="isActive(item.to)
                                ? 'soft'
                                : 'ghost'"
                            :aria-current="isActive(item.to)
                                ? 'page'
                                : undefined"
                            class="justify-start"
                            block
                        >
                            {{ item.label }}
                        </UButton>

                    </nav>

                    <USeparator class="my-6" />

                    <UButton
                        to="/blog"
                        icon="i-lucide-external-link"
                        color="neutral"
                        variant="ghost"
                        block
                        class="justify-start"
                    >
                        View Public Blog
                    </UButton>

                </aside>

                <!-- Dashboard Content -->
                <main class="min-w-0">
                    <slot />
                </main>

            </div>

        </UContainer>

    </NuxtLayout>
</template>
