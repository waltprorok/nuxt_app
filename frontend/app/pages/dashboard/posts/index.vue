<script setup lang="ts">
import type { MyPost } from '~/types/my-post'
import type { PaginatedResponse } from '~/types/pagination'
import { watchDebounced } from '@vueuse/core'

definePageMeta({
    middleware: 'auth',
    layout: 'dashboard'
})

useSeoMeta({
    title: 'My Articles'
})

const { getPosts, deletePost } = useMyPosts()
const toast = useToast()

const response = ref<PaginatedResponse<MyPost> | null>(null)
const loading = ref(false)
const error = ref('')

const search = ref('')
const status = ref('all')
const page = ref(1)
const perPage = 15

const deleteOpen = ref(false)
const deleting = ref(false)
const selectedPost = ref<MyPost | null>(null)

const posts = computed(() => response.value?.data ?? [])
const total = computed(() => response.value?.meta.total ?? 0)

const statusOptions = [
    { label: 'All Statuses', value: 'all' },
    { label: 'Draft', value: 'draft' },
    { label: 'Published', value: 'published' },
    { label: 'Archived', value: 'archived' }
]

let requestId = 0

async function loadPosts() {
    const currentRequest = ++requestId

    loading.value = true
    error.value = ''

    try {
        const result = await getPosts({
            search: search.value || undefined,
            status: status.value === 'all'
                ? undefined
                : status.value as MyPost['status'],
            page: page.value,
            per_page: perPage
        })

        if (currentRequest === requestId) {
            response.value = result
        }
    } catch {
        if (currentRequest === requestId) {
            error.value = 'Unable to load your articles.'
        }
    } finally {
        if (currentRequest === requestId) {
            loading.value = false
        }
    }
}

watchDebounced(search, () => {
    if (page.value !== 1) {
        page.value = 1
    } else {
        loadPosts()
    }
}, {
    debounce: 400
})

watch(status, () => {
    if (page.value !== 1) {
        page.value = 1
    } else {
        loadPosts()
    }
})

watch(page, loadPosts)

onMounted(loadPosts)

function confirmDelete(post: MyPost) {
    selectedPost.value = post
    deleteOpen.value = true
}

async function handleDelete() {
    if (!selectedPost.value || deleting.value) return

    deleting.value = true

    try {
        await deletePost(selectedPost.value.id)

        deleteOpen.value = false
        selectedPost.value = null

        toast.add({
            title: 'Article deleted',
            color: 'success'
        })

        if (posts.value.length === 1 && page.value > 1) {
            page.value--
        } else {
            await loadPosts()
        }
    } catch {
        toast.add({
            title: 'Unable to delete article',
            color: 'error'
        })
    } finally {
        deleting.value = false
    }
}

function formatDate(date: string | null): string {
    if (!date) return '—'

    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    }).format(new Date(date))
}
</script>

<template>
    <div class="space-y-6">

        <!-- Page Header -->

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-highlighted">
                    My Articles
                </h1>

                <p class="mt-1 text-sm text-muted">
                    Create, edit and manage your articles.
                </p>
            </div>

            <UButton
                to="/dashboard/posts/create"
                icon="i-lucide-plus"
                label="Create Article"
            />
        </div>

        <!-- Filters -->

        <UCard>
            <div class="flex flex-col gap-3 sm:flex-row">
                <UInput
                    v-model="search"
                    icon="i-lucide-search"
                    placeholder="Search articles..."
                    class="flex-1"
                />

                <USelect
                    v-model="status"
                    :items="statusOptions"
                    class="w-full sm:w-48"
                />
            </div>
        </UCard>

        <!-- Error -->

        <UAlert
            v-if="error"
            color="error"
            variant="soft"
            title="Unable to load articles"
            :description="error"
        />

        <!-- Loading -->

        <UCard v-else-if="loading">
            <div class="space-y-4">
                <USkeleton
                    v-for="i in 5"
                    :key="i"
                    class="h-12 w-full"
                />
            </div>
        </UCard>

        <!-- Empty State -->

        <UCard v-else-if="posts.length === 0">
            <div class="py-12 text-center">
                <UIcon
                    name="i-lucide-file-text"
                    class="size-12 text-muted"
                />

                <h3 class="mt-4 text-lg font-semibold">
                    No articles found
                </h3>

                <p class="mt-2 text-sm text-muted">
                    Create an article or adjust your search filters.
                </p>

                <UButton
                    to="/dashboard/posts/create"
                    label="Create Article"
                    icon="i-lucide-plus"
                    class="mt-5"
                />
            </div>
        </UCard>

        <!-- Articles Table -->

        <UCard v-else>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                    <tr class="border-b border-default text-muted">
                        <th class="p-3 font-medium">Title</th>
                        <th class="p-3 font-medium">Category</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 font-medium">Updated</th>
                        <th class="p-3 text-right font-medium">
                            Actions
                        </th>
                    </tr>
                    </thead>

                    <tbody>
                    <tr
                        v-for="post in posts"
                        :key="post.id"
                        class="border-b border-default last:border-0"
                    >
                        <td class="p-3">
                            <NuxtLink
                                :to="`/dashboard/posts/${post.id}/edit`"
                                class="font-medium text-highlighted hover:text-primary"
                            >
                                {{ post.title }}
                            </NuxtLink>
                        </td>

                        <td class="p-3 text-muted">
                            {{ post.category?.name ?? '—' }}
                        </td>

                        <td class="p-3">
                            <DashboardPostStatusBadge
                                :status="post.status"
                            />
                        </td>

                        <td class="whitespace-nowrap p-3 text-muted">
                            {{ formatDate(post.updated_at) }}
                        </td>

                        <td class="p-3">
                            <div class="flex justify-end gap-1">
                                <UTooltip text="View Article">
                                    <UButton
                                        v-if="post.status === 'published'"
                                        :to="`/blog/${post.slug}`"
                                        icon="i-lucide-eye"
                                        aria-label="View article"
                                        color="neutral"
                                        variant="ghost"
                                        size="sm"
                                    />
                                </UTooltip>

                                <UTooltip text="Edit Article">
                                    <UButton
                                        :to="`/dashboard/posts/${post.id}/edit`"
                                        icon="i-lucide-pencil"
                                        aria-label="Edit article"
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
                                        @click="confirmDelete(post)"
                                    />
                                </UTooltip>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <template #footer>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <span class="text-sm text-muted">
                        {{ total }} {{ total === 1 ? 'article' : 'articles' }}
                    </span>

                    <UPagination
                        v-if="total > perPage"
                        v-model:page="page"
                        :total="total"
                        :items-per-page="perPage"
                    />
                </div>
            </template>
        </UCard>

        <!-- Delete Confirmation -->

        <DashboardDeletePostModal
            v-model="deleteOpen"
            :post="selectedPost"
            :loading="deleting"
            @confirm="handleDelete"
        />

    </div>
</template>
