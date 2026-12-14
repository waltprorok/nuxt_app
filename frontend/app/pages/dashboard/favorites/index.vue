<script setup lang="ts">
import type { Post } from '~/types/post'
import type { PaginatedResponse } from '~/types/pagination'

definePageMeta({
    middleware: 'auth',
    layout: 'dashboard'
})

useSeoMeta({
    title: 'My Favorites'
})

const {
    getFavorites,
    removeFavorite
} = useFavorites()

const toast = useToast()

const response = ref<PaginatedResponse<Post> | null>(null)

const loading = ref(true)
const error = ref('')

const page = ref(1)
const perPage = 12

const removingId = ref<number | null>(null)

const favorites = computed(() => {
    return response.value?.data ?? []
})

const total = computed(() => {
    return response.value?.meta.total ?? 0
})

let requestId = 0

async function loadFavorites() {
    const currentRequest = ++requestId

    loading.value = true
    error.value = ''

    try {
        const result = await getFavorites({
            page: page.value,
            per_page: perPage
        })

        if (currentRequest === requestId) {
            response.value = result
        }
    } catch {
        if (currentRequest === requestId) {
            error.value = 'Unable to load your favorite articles.'
        }
    } finally {
        if (currentRequest === requestId) {
            loading.value = false
        }
    }
}

async function handleRemove(post: Post) {
    if (removingId.value !== null) return

    removingId.value = post.id

    try {
        await removeFavorite(post.id)

        toast.add({
            title: 'Bookmark removed',
            color: 'success'
        })

        if (favorites.value.length === 1 && page.value > 1) {
            page.value--
        } else {
            await loadFavorites()
        }
    } catch {
        toast.add({
            title: 'Unable to remove bookmark',
            color: 'error'
        })
    } finally {
        removingId.value = null
    }
}

watch(page, loadFavorites)

onMounted(loadFavorites)
</script>

<template>
    <div class="space-y-6">

        <!-- Page Header -->

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-highlighted">
                    My Favorites
                </h1>

                <p class="mt-1 text-sm text-muted">
                    Your saved articles, tutorials and code examples.
                </p>
            </div>

            <UButton
                to="/blog"
                label="Browse Articles"
                icon="i-lucide-book-open"
                color="neutral"
                variant="outline"
            />
        </div>

        <!-- Loading -->

        <div
            v-if="loading"
            class="grid grid-cols-1 gap-5 lg:grid-cols-2"
        >
            <UCard v-for="i in 4" :key="i">
                <div class="space-y-4">
                    <USkeleton class="h-5 w-24" />
                    <USkeleton class="h-6 w-full" />
                    <USkeleton class="h-4 w-full" />
                    <USkeleton class="h-4 w-2/3" />
                    <USkeleton class="h-8 w-32" />
                </div>
            </UCard>
        </div>

        <!-- Error -->

        <UAlert
            v-else-if="error"
            color="error"
            variant="soft"
            icon="i-lucide-alert-circle"
            title="Unable to load favorites"
            :description="error"
            :actions="[
                {
                    label: 'Retry',
                    onClick: loadFavorites
                }
            ]"
        />

        <!-- Empty State -->

        <UCard v-else-if="favorites.length === 0">
            <div class="py-12 text-center">
                <UIcon
                    name="i-lucide-bookmark"
                    class="size-12 text-muted"
                />

                <h3 class="mt-4 text-lg font-semibold text-highlighted">
                    No bookmarks yet
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm text-muted">
                    Bookmark useful articles from the developer blog
                    and find them here whenever you need them.
                </p>

                <UButton
                    to="/blog"
                    label="Explore Articles"
                    icon="i-lucide-book-open"
                    class="mt-5"
                />
            </div>
        </UCard>

        <!-- Favorites -->

        <template v-else>
            <div class="flex items-center justify-between">
                <p class="text-sm text-muted">
                    {{ total }}
                    {{ total === 1 ? 'saved article' : 'saved articles' }}
                </p>

                <UBadge
                    color="primary"
                    variant="soft"
                    icon="i-lucide-bookmark"
                >
                    Favorites
                </UBadge>
            </div>

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div
                    v-for="post in favorites"
                    :key="post.id"
                    class="flex flex-col gap-2"
                >
                    <BlogPostCard
                        :post="post"
                        class="flex-1"
                    />

                    <UButton
                        label="Remove Bookmark"
                        icon="i-lucide-bookmark-minus"
                        color="neutral"
                        variant="ghost"
                        block
                        :loading="removingId === post.id"
                        :disabled="removingId !== null"
                        @click="handleRemove(post)"
                    />
                </div>
            </div>

            <!-- Pagination -->

            <div
                v-if="total > perPage"
                class="flex justify-center"
            >
                <UPagination
                    v-model:page="page"
                    :total="total"
                    :items-per-page="perPage"
                    :disabled="removingId !== null"
                />
            </div>
        </template>

    </div>
</template>
