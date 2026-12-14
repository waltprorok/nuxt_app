<script setup lang="ts">
import { watchDebounced } from '@vueuse/core'
import type { PostFilters } from '~/types/post'

const route = useRoute()
const router = useRouter()

const { getPosts } = usePosts()
const { getCategories } = useCategories()
const { getTags } = useTags()

function queryString(value: unknown): string {
    return typeof value === 'string' ? value : ''
}

function queryPage(value: unknown): number {
    const page = Number(value)

    return Number.isInteger(page) && page > 0
        ? page
        : 1
}

// Filter State
const search = ref(queryString(route.query.search))
const category = ref(queryString(route.query.category))
const tag = ref(queryString(route.query.tag))
const page = ref(queryPage(route.query.page))

const perPage = 12

// Debounced Search State
const debouncedSearch = ref(search.value)

// Update the URL
function updateQuery() {
    return router.replace({
        query: {
            ...route.query,
            search: debouncedSearch.value || undefined,
            category: category.value || undefined,
            tag: tag.value || undefined,
            page: page.value > 1
                ? String(page.value)
                : undefined
        }
    })
}

// Search Watcher
watchDebounced(
    search,
    (value) => {
        const normalized = value.trim()

        if (normalized === debouncedSearch.value) {
            return
        }

        debouncedSearch.value = normalized
        page.value = 1

        void updateQuery()
    },
    {
        debounce: 400,
        maxWait: 1500
    }
)

// Category and Tag Watcher
watch([category, tag], () => {
    page.value = 1

    void updateQuery()
})

// Pagination Watcher
watch(page, () => {
    void updateQuery()
})

// Synchronize URL changes, including browser navigation
watch(
    () => route.query,
    (query) => {
        search.value = queryString(query.search)
        debouncedSearch.value = search.value
        category.value = queryString(query.category)
        tag.value = queryString(query.tag)
        page.value = queryPage(query.page)
    },
    {
        flush: 'sync'
    }
)

// Reactive API Parameters
const filters = computed<PostFilters>(() => ({
    search: debouncedSearch.value || undefined,
    category: category.value || undefined,
    tag: tag.value || undefined,
    page: page.value,
    per_page: perPage
}))

// Retrieve Data
const [
    postsResponse,
    categoriesResponse,
    tagsResponse
] = await Promise.all([
    getPosts(filters),
    getCategories(),
    getTags()
])

const {
    data,
    status,
    error,
    refresh
} = postsResponse

// Computed Data
const posts = computed(() => data.value?.data ?? [])

const categories = computed(() => {
    return categoriesResponse.data.value?.data ?? []
})

const tags = computed(() => {
    return tagsResponse.data.value?.data ?? []
})

const totalPosts = computed(() => {
    return data.value?.meta.total ?? 0
})

const lastPage = computed(() => {
    return data.value?.meta.last_page ?? 1
})

const hasFilters = computed(() => {
    return Boolean(
        search.value ||
        category.value ||
        tag.value
    )
})

// Reset Filters
function resetFilters() {
    search.value = ''
    debouncedSearch.value = ''
    category.value = ''
    tag.value = ''
    page.value = 1

    void updateQuery()
}

// SEO
useSeoMeta({
    title: 'Developer Blog',
    description: 'Search programming tutorials, code examples, troubleshooting guides and development best practices.'
})
</script>

<template>
    <UContainer class="py-10 lg:py-16">

        <!-- Page Header -->
        <div class="mb-10">

            <UBadge
                color="primary"
                variant="subtle"
                class="mb-4"
            >
                Developer Knowledge Base
            </UBadge>

            <h1 class="text-4xl md:text-5xl font-bold
                       tracking-tight text-highlighted">
                Developer Blog
            </h1>

            <p class="mt-4 text-lg text-muted max-w-2xl">
                Explore programming tutorials, practical code examples,
                troubleshooting guides, and development best practices.
            </p>

        </div>

        <!-- Filters -->
        <BlogPostFilters
            v-model:search="search"
            v-model:category="category"
            v-model:tag="tag"
            :categories="categories"
            :tags="tags"
            @reset="resetFilters"
        />

        <!-- Article Count -->
        <div class="flex items-center justify-between mb-6">

            <h2 class="text-xl font-semibold">

                {{ hasFilters
                ? 'Search Results'
                : 'Latest Articles' }}

            </h2>

            <span class="text-sm text-muted">
                {{ totalPosts }}
                {{ totalPosts === 1 ? 'article' : 'articles' }}
            </span>

        </div>

        <!-- Loading State -->
        <div
            v-if="status === 'pending'"
            class="grid grid-cols-1 md:grid-cols-2
                   lg:grid-cols-3 gap-6"
        >

            <UCard v-for="index in 6" :key="index">

                <USkeleton class="h-5 w-24 mb-4" />
                <USkeleton class="h-7 w-full mb-3" />
                <USkeleton class="h-4 w-full mb-2" />
                <USkeleton class="h-4 w-3/4 mb-6" />
                <USkeleton class="h-8 w-32" />

            </UCard>

        </div>

        <!-- Error State -->
        <div v-else-if="error">

            <UAlert
                color="error"
                variant="subtle"
                icon="i-lucide-alert-circle"
                title="Unable to load articles"
                description="Something went wrong while retrieving articles."
            />

            <UButton
                class="mt-4"
                color="neutral"
                variant="outline"
                icon="i-lucide-refresh-cw"
                @click="refresh()"
            >
                Try Again
            </UButton>

        </div>

        <!-- Empty State -->
        <UCard v-else-if="posts.length === 0">

            <div class="text-center py-12">

                <UIcon
                    name="i-lucide-search-x"
                    class="size-12 text-muted mb-4"
                />

                <h3 class="text-lg font-semibold">
                    No articles found
                </h3>

                <p class="text-muted mt-2">
                    {{ hasFilters
                    ? 'Try adjusting your search or filters.'
                    : 'Check back soon for new articles.' }}
                </p>

                <UButton
                    v-if="hasFilters || page > 1"
                    class="mt-5"
                    color="neutral"
                    variant="outline"
                    @click="resetFilters"
                >
                    Reset Filters
                </UButton>

            </div>

        </UCard>

        <!-- Article Grid -->
        <div
            v-else
            class="grid grid-cols-1 md:grid-cols-2
                   lg:grid-cols-3 gap-6"
        >

            <BlogPostCard
                v-for="post in posts"
                :key="post.id"
                :post="post"
            />

        </div>

        <!-- Pagination -->
        <div
            v-if="lastPage > 1 && status === 'success'"
            class="flex flex-col sm:flex-row items-center
                   justify-between gap-4 mt-10"
        >

            <p class="text-sm text-muted">

                Showing {{ data?.meta.from }}
                to {{ data?.meta.to }}
                of {{ totalPosts }} articles

            </p>

            <UPagination
                v-model:page="page"
                :total="totalPosts"
                :items-per-page="perPage"
                :sibling-count="1"
                show-edges
            />

        </div>

    </UContainer>
</template>
