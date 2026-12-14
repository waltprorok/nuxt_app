<script setup lang="ts">
import { watchDebounced } from '@vueuse/core'
import type { TableColumn } from '@nuxt/ui'
import type { MyPost } from '~/types/my-post'
import type { PostStatus } from '~/types/post'
import type { PaginatedResponse } from '~/types/pagination'

definePageMeta({
    middleware: 'auth',
    layout: 'dashboard'
})

const toast = useToast()

const {
    getPosts,
    deletePost
} = useMyPosts()

const response = ref<PaginatedResponse<MyPost> | null>(null)

const loading = ref(true)
const error = ref('')
const search = ref('')
const status = ref<PostStatus | 'all'>('all')
const page = ref(1)
const perPage = 15

const deleteModalOpen = ref(false)
const deleting = ref(false)
const selectedPost = ref<MyPost | null>(null)

let requestId = 0

const posts = computed(() => {
    return response.value?.data ?? []
})

const total = computed(() => {
    return response.value?.meta.total ?? 0
})

const statusOptions = [
    { label: 'All Statuses', value: 'all' },
    { label: 'Draft', value: 'draft' },
    { label: 'Published', value: 'published' },
    { label: 'Archived', value: 'archived' }
]

const columns: TableColumn<MyPost>[] = [
    {
        accessorKey: 'title',
        header: 'Article'
    },
    {
        accessorKey: 'category',
        header: 'Category'
    },
    {
        accessorKey: 'status',
        header: 'Status'
    },
    {
        accessorKey: 'updated_at',
        header: 'Updated'
    },
    {
        id: 'actions',
        header: 'Actions'
    }
]

async function loadPosts() {
    const currentRequest = ++requestId

    loading.value = true
    error.value = ''

    try {
        const result = await getPosts({
            search: search.value.trim() || undefined,
            status: status.value === 'all'
                ? undefined
                : status.value,
            page: page.value,
            per_page: perPage
        })

        if (currentRequest !== requestId) {
            return
        }

        response.value = result

        if (page.value > result.meta.last_page) {
            page.value = result.meta.last_page
        }
    } catch {
        if (currentRequest === requestId) {
            error.value = 'Unable to retrieve your articles.'
        }
    } finally {
        if (currentRequest === requestId) {
            loading.value = false
        }
    }
}

function reloadFromFirstPage() {
    if (page.value !== 1) {
        page.value = 1
    } else {
        void loadPosts()
    }
}

watchDebounced(
    search,
    reloadFromFirstPage,
    {
        debounce: 400
    }
)

watch(status, reloadFromFirstPage)

watch(page, loadPosts)

onMounted(loadPosts)

function formatDate(date: string) {
    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    }).format(new Date(date))
}

function confirmDelete(post: MyPost) {
    selectedPost.value = post
    deleteModalOpen.value = true
}

async function handleDelete() {
    if (!selectedPost.value || deleting.value) {
        return
    }

    deleting.value = true

    try {
        await deletePost(selectedPost.value.id)

        deleteModalOpen.value = false
        selectedPost.value = null

        toast.add({
            title: 'Article deleted',
            description: 'Your article was successfully deleted.',
            color: 'success'
        })

        await loadPosts()
    } catch {
        toast.add({
            title: 'Unable to delete article',
            description: 'Please try again.',
            color: 'error'
        })
    } finally {
        deleting.value = false
    }
}

useSeoMeta({
    title: 'My Articles'
})
</script>

<template>
    <div>

        <!-- Header -->
        <div class="flex flex-wrap items-center
                    justify-between gap-4 mb-8">

            <div>

                <h1 class="text-3xl font-bold text-highlighted">
                    My Articles
                </h1>

                <p class="text-muted mt-2">
                    Manage your contributions to the knowledge base.
                </p>

            </div>

            <UButton
                to="/dashboard/posts/create"
                icon="i-lucide-plus"
                size="lg"
            >
                Create Article
            </UButton>

        </div>

        <UCard>

            <!-- Filters -->
            <div class="flex flex-col sm:flex-row gap-4 mb-6">

                <UInput
                    v-model="search"
                    icon="i-lucide-search"
                    placeholder="Search your articles..."
                    aria-label="Search your articles"
                    class="flex-1"
                />

                <USelect
                    v-model="status"
                    :items="statusOptions"
                    aria-label="Filter by status"
                    class="w-full sm:w-48"
                />

            </div>

            <!-- Error -->
            <UAlert
                v-if="error"
                color="error"
                variant="subtle"
                icon="i-lucide-alert-circle"
                :title="error"
                class="mb-4"
            />

            <UButton
                v-if="error"
                variant="outline"
                class="mb-4"
                @click="loadPosts()"
            >
                Try Again
            </UButton>

            <!-- Articles Table -->
            <UTable
                v-else
                :data="posts"
                :columns="columns"
                :loading="loading"
            >

                <template #title-cell="{ row }">

                    <NuxtLink
                        :to="`/dashboard/posts/${row.original.id}/edit`"
                        class="font-semibold text-highlighted
                               hover:text-primary"
                    >
                        {{ row.original.title }}
                    </NuxtLink>

                </template>

                <template #category-cell="{ row }">

                    <span class="text-muted">
                        {{ row.original.category.name }}
                    </span>

                </template>

                <template #status-cell="{ row }">

                    <DashboardPostStatusBadge
                        :status="row.original.status"
                    />

                </template>

                <template #updated_at-cell="{ row }">

                    {{ formatDate(row.original.updated_at) }}

                </template>

                <template #actions-cell="{ row }">

                    <div class="flex items-center gap-1">

                        <UTooltip text="Edit Article">

                            <UButton
                                :to="`/dashboard/posts/${row.original.id}/edit`"
                                icon="i-lucide-pencil"
                                aria-label="Edit article"
                                color="neutral"
                                variant="ghost"
                                size="sm"
                            />

                        </UTooltip>

                        <UTooltip
                            v-if="row.original.status === 'published'"
                            text="View Article"
                        >

                            <UButton
                                :to="`/blog/${row.original.slug}`"
                                icon="i-lucide-external-link"
                                aria-label="View published article"
                                color="neutral"
                                variant="ghost"
                                size="sm"
                            />

                        </UTooltip>

                        <UTooltip text="Delete Article">

                            <UButton
                                icon="i-lucide-trash-2"
                                aria-label="Delete article"
                                color="error"
                                variant="ghost"
                                size="sm"
                                @click="confirmDelete(row.original)"
                            />

                        </UTooltip>

                    </div>

                </template>

                <template #empty>

                    <div class="text-center py-12">

                        <UIcon
                            name="i-lucide-file-text"
                            class="size-12 text-muted mb-4"
                        />

                        <h3 class="font-semibold">
                            No articles found
                        </h3>

                        <p class="text-muted mt-2 mb-5">
                            Create an article or adjust your filters.
                        </p>

                        <UButton
                            to="/dashboard/posts/create"
                            icon="i-lucide-plus"
                        >
                            Create Article
                        </UButton>

                    </div>

                </template>

            </UTable>

            <!-- Pagination -->
            <div class="flex flex-wrap items-center
                        justify-between gap-4 mt-6
                        pt-4 border-t border-default">

                <p class="text-sm text-muted">
                    {{ total }} articles
                </p>

                <UPagination
                    v-if="total > perPage"
                    v-model:page="page"
                    :total="total"
                    :items-per-page="perPage"
                />

            </div>

        </UCard>

        <DashboardDeletePostModal
            v-model="deleteModalOpen"
            :post="selectedPost"
            :loading="deleting"
            @confirm="handleDelete"
        />

    </div>
</template>
