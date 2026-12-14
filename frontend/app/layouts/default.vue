<script setup lang="ts">
const { user, fetchUser, logout } = useAuth()

onMounted(async () => {
    if (!user.value) {
        await fetchUser()
    }
})
</script>

<template>
    <div>
        <header>
            <nav>
                <NuxtLink to="/">
                    Home
                </NuxtLink>

                <NuxtLink
                    to="/blog"
                    class="text-sm font-medium hover:text-primary transition-colors"
                    active-class="text-primary"
                >
                    Blog
                </NuxtLink>

                <template v-if="user">
                    <NuxtLink to="/dashboard">
                        Dashboard
                    </NuxtLink>

                    <button @click="logout">
                        Logout
                    </button>
                </template>

                <template v-else>
                    <NuxtLink to="/login">
                        Login
                    </NuxtLink>

                    <NuxtLink to="/register">
                        Register
                    </NuxtLink>
                </template>

                <UColorModeButton />
            </nav>
        </header>

        <main>
            <slot />
        </main>

        <footer>
            Laravel + Nuxt Application
        </footer>
    </div>
</template>

<style scoped>
nav {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
}

main {
    padding: 20px;
}

footer {
    padding: 20px;
    border-top: 1px solid #ccc;
}
</style>
