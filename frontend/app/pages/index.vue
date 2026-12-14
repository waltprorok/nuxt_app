<script setup lang="ts">
const { user } = useAuth()
const { getPosts } = usePosts()

const { data, status, error } = await getPosts()

const latestPosts = computed(() => {
    return data.value?.data.slice(0, 3) ?? []
})

const features = [
    {
        icon: 'i-lucide-book-open',
        title: 'Programming Tutorials',
        description: 'Practical, step-by-step tutorials to help you learn new technologies and improve your development skills.'
    },
    {
        icon: 'i-lucide-code-xml',
        title: 'Code Examples',
        description: 'Real-world code examples and reusable solutions for everyday programming challenges.'
    },
    {
        icon: 'i-lucide-bug',
        title: 'Troubleshooting',
        description: 'Find solutions to common development problems, errors and unexpected application behavior.'
    },
    {
        icon: 'i-lucide-messages-square',
        title: 'Developer Community',
        description: 'Share your experience, contribute articles and participate in technical discussions.'
    }
]

const technologies = [
    { name: 'Laravel', slug: 'laravel', icon: 'i-simple-icons-laravel' },
    { name: 'PHP', slug: 'php', icon: 'i-simple-icons-php' },
    { name: 'Vue.js', slug: 'vuejs', icon: 'i-simple-icons-vuedotjs' },
    { name: 'Nuxt', slug: 'nuxt', icon: 'i-simple-icons-nuxt' },
    { name: 'JavaScript', slug: 'javascript', icon: 'i-simple-icons-javascript' },
    { name: 'TypeScript', slug: 'typescript', icon: 'i-simple-icons-typescript' },
    { name: 'MySQL', slug: 'mysql', icon: 'i-simple-icons-mysql' },
    { name: 'Git', slug: 'git', icon: 'i-simple-icons-git' }
]

useSeoMeta({
    title: 'Developer Knowledge Base',
    description: 'Explore programming tutorials, practical code examples, troubleshooting guides and development best practices.',
    ogTitle: 'DevKnowledge',
    ogDescription: 'Learn, build and share knowledge with other software developers.',
    ogType: 'website'
})
</script>

<template>
    <div>

        <!-- Hero Section -->
        <section class="relative overflow-hidden border-b border-default">

            <div class="absolute inset-0 bg-linear-to-b
                        from-primary/5 to-transparent
                        pointer-events-none" />

            <UContainer class="relative py-20 lg:py-32">

                <div class="max-w-4xl mx-auto text-center">

                    <UBadge
                        color="primary"
                        variant="subtle"
                        size="lg"
                        icon="i-lucide-code-xml"
                        class="mb-6"
                    >
                        Built for Developers
                    </UBadge>

                    <h1 class="text-4xl sm:text-5xl lg:text-7xl
                               font-bold tracking-tight text-highlighted
                               leading-tight">

                        Learn. Build.

                        <span class="text-primary">
                            Share Knowledge.
                        </span>

                    </h1>

                    <p class="max-w-2xl mx-auto mt-6
                              text-lg lg:text-xl text-muted
                              leading-relaxed">

                        A developer knowledge base for programming tutorials,
                        practical code examples, troubleshooting guides
                        and real-world development solutions.

                    </p>

                    <div class="flex flex-wrap items-center
                                justify-center gap-4 mt-10">

                        <UButton
                            to="/blog"
                            label="Explore Articles"
                            icon="i-lucide-book-open"
                            size="xl"
                            class="px-6 py-3"
                        />

                        <UButton
                            v-if="user"
                            to="/dashboard/posts/create"
                            label="Write an Article"
                            icon="i-lucide-square-pen"
                            color="neutral"
                            variant="outline"
                            size="xl"
                            class="px-6 py-3"
                        />

                        <UButton
                            v-else
                            to="/register"
                            label="Join the Community"
                            color="neutral"
                            variant="outline"
                            trailing-icon="i-lucide-arrow-right"
                            size="xl"
                            class="px-6 py-3"
                        />

                    </div>

                    <div class="flex flex-wrap items-center justify-center
                                gap-x-6 gap-y-3 mt-8 text-sm text-muted">

                        <span class="flex items-center gap-2">
                            <UIcon
                                name="i-lucide-check-circle"
                                class="text-primary size-4"
                            />
                            Free to explore
                        </span>

                        <span class="flex items-center gap-2">
                            <UIcon
                                name="i-lucide-check-circle"
                                class="text-primary size-4"
                            />
                            Practical examples
                        </span>

                        <span class="flex items-center gap-2">
                            <UIcon
                                name="i-lucide-check-circle"
                                class="text-primary size-4"
                            />
                            Community driven
                        </span>

                    </div>

                </div>

            </UContainer>

        </section>

        <!-- Technologies -->
        <section class="border-b border-default bg-elevated/30">

            <UContainer class="py-12">

                <p class="text-center text-sm font-semibold
                          uppercase tracking-widest text-muted mb-8">

                    Explore Your Favorite Technologies

                </p>

                <div class="grid grid-cols-2 sm:grid-cols-4
                            lg:grid-cols-8 gap-4">

                    <NuxtLink
                        v-for="technology in technologies"
                        :key="technology.slug"
                        :to="{
                            path: '/blog',
                            query: { tag: technology.slug }
                        }"
                        class="flex flex-col items-center justify-center
                               gap-3 rounded-xl p-5
                               border border-default bg-default
                               hover:border-primary hover:text-primary
                               transition-colors"
                    >

                        <UIcon
                            :name="technology.icon"
                            class="size-8"
                        />

                        <span class="text-sm font-medium">
                            {{ technology.name }}
                        </span>

                    </NuxtLink>

                </div>

            </UContainer>

        </section>

        <!-- Latest Articles -->
        <section>

            <UContainer class="py-16 lg:py-24">

                <div class="flex flex-wrap items-end
                            justify-between gap-5 mb-10">

                    <div>

                        <p class="text-sm font-semibold
                                  uppercase tracking-wider text-primary mb-3">

                            Knowledge Base

                        </p>

                        <h2 class="text-3xl lg:text-4xl
                                   font-bold text-highlighted">

                            Latest Articles

                        </h2>

                        <p class="mt-3 text-muted text-lg">

                            Explore the latest contributions from our developers.

                        </p>

                    </div>

                    <UButton
                        to="/blog"
                        label="View All Articles"
                        trailing-icon="i-lucide-arrow-right"
                        color="neutral"
                        variant="outline"
                        size="lg"
                    />

                </div>

                <!-- Loading -->
                <div
                    v-if="status === 'pending'"
                    class="grid grid-cols-1 md:grid-cols-2
                           lg:grid-cols-3 gap-6"
                >

                    <UCard v-for="i in 3" :key="i">

                        <div class="space-y-4">
                            <USkeleton class="h-5 w-24" />
                            <USkeleton class="h-7 w-full" />
                            <USkeleton class="h-4 w-full" />
                            <USkeleton class="h-4 w-3/4" />
                            <USkeleton class="h-10 w-32" />
                        </div>

                    </UCard>

                </div>

                <!-- Error -->
                <UAlert
                    v-else-if="error"
                    color="error"
                    variant="soft"
                    icon="i-lucide-circle-alert"
                    title="Unable to load articles"
                    description="Please visit the blog or try again later."
                />

                <!-- Articles -->
                <div
                    v-else-if="latestPosts.length"
                    class="grid grid-cols-1 md:grid-cols-2
                           lg:grid-cols-3 gap-6"
                >

                    <BlogPostCard
                        v-for="post in latestPosts"
                        :key="post.id"
                        :post="post"
                    />

                </div>

                <!-- Empty State -->
                <UCard v-else>

                    <div class="text-center py-10">

                        <UIcon
                            name="i-lucide-file-text"
                            class="size-12 text-muted"
                        />

                        <h3 class="mt-4 text-lg font-semibold">
                            Articles Coming Soon
                        </h3>

                        <p class="mt-2 text-muted">
                            Check back for new programming tutorials.
                        </p>

                    </div>

                </UCard>

            </UContainer>

        </section>

        <!-- Platform Features -->
        <section class="border-y border-default bg-elevated/30">

            <UContainer class="py-16 lg:py-24">

                <div class="max-w-2xl mx-auto text-center mb-12">

                    <p class="text-sm font-semibold uppercase
                              tracking-wider text-primary mb-3">

                        Learn Something New

                    </p>

                    <h2 class="text-3xl lg:text-4xl
                               font-bold text-highlighted">

                        Everything Developers Need

                    </h2>

                    <p class="mt-4 text-lg text-muted">

                        Practical knowledge for developers at every
                        stage of their career.

                    </p>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2
                            lg:grid-cols-4 gap-6">

                    <UCard
                        v-for="feature in features"
                        :key="feature.title"
                        class="h-full"
                    >

                        <div class="space-y-4">

                            <div class="flex items-center justify-center
                                        size-12 rounded-xl bg-primary/10">

                                <UIcon
                                    :name="feature.icon"
                                    class="size-6 text-primary"
                                />

                            </div>

                            <h3 class="text-lg font-semibold text-highlighted">

                                {{ feature.title }}

                            </h3>

                            <p class="text-sm leading-relaxed text-muted">

                                {{ feature.description }}

                            </p>

                        </div>

                    </UCard>

                </div>

            </UContainer>

        </section>

        <!-- Call to Action -->
        <section>

            <UContainer class="py-16 lg:py-24">

                <div class="rounded-3xl border border-default
                            bg-primary/5 px-6 py-14
                            lg:px-16 lg:py-20 text-center">

                    <UIcon
                        name="i-lucide-users"
                        class="size-12 text-primary mb-5"
                    />

                    <h2 class="text-3xl lg:text-4xl
                               font-bold text-highlighted">

                        Knowledge Is Better When Shared

                    </h2>

                    <p class="max-w-2xl mx-auto mt-5
                              text-lg text-muted leading-relaxed">

                        Share what you've learned, help other developers
                        solve problems, participate in discussions and
                        bookmark useful articles for future reference.

                    </p>

                    <div class="flex flex-wrap items-center
                                justify-center gap-4 mt-8">

                        <template v-if="user">

                            <UButton
                                to="/dashboard/posts/create"
                                label="Write an Article"
                                icon="i-lucide-square-pen"
                                size="xl"
                            />

                            <UButton
                                to="/dashboard/favorites"
                                label="My Favorites"
                                icon="i-lucide-bookmark"
                                color="neutral"
                                variant="outline"
                                size="xl"
                            />

                        </template>

                        <template v-else>

                            <UButton
                                to="/register"
                                label="Create a Free Account"
                                trailing-icon="i-lucide-arrow-right"
                                size="xl"
                            />

                            <UButton
                                to="/login"
                                label="Sign In"
                                color="neutral"
                                variant="outline"
                                size="xl"
                            />

                        </template>

                    </div>

                </div>

            </UContainer>

        </section>

    </div>
</template>
