<script setup lang="ts">
import type { MyPost } from '~/types/my-post'

import type {
    PostFormData,
    ValidationErrors
} from '~/types/my-post'

definePageMeta({
    middleware: 'auth',
    layout: 'dashboard',
    key: route => route.path
})

const route = useRoute()
const toast = useToast()

const id = Number(route.params.id)

if (!Number.isSafeInteger(id) || id < 1) {
    throw createError({
        statusCode: 404,
        statusMessage: 'Article Not Found',
        fatal: true
    })
}

const {
    getPost,
    updatePost
} = useMyPosts()

const { getCategories } = useCategories()
const { getTags } = useTags()

const post = ref<MyPost | null>(null)

const loading = ref(true)
const saving = ref(false)
const loadError = ref('')
const errors = ref<ValidationErrors>({})

const form = ref<PostFormData>({
    title: '',
    category_id: undefined,
    excerpt: '',
    body: '',
    status: 'draft',
    allow_comments: true,
    tag_ids: []
})

const [
    categoriesResponse,
    tagsResponse
] = await Promise.all([
    getCategories(),
    getTags()
])

const categories = computed(() => {
    return categoriesResponse.data.value?.data ?? []
})

const tags = computed(() => {
    return tagsResponse.data.value?.data ?? []
})

const optionsError = computed(() => {
    return Boolean(
        categoriesResponse.error.value ||
        tagsResponse.error.value
    )
})

async function loadPost() {
    loading.value = true
    loadError.value = ''

    try {
        const response = await getPost(id)

        post.value = response.data

        form.value = {
            title: post.value.title,
            category_id: post.value.category_id,
            excerpt: post.value.excerpt ?? '',
            body: post.value.body ?? '',
            status: post.value.status,
            allow_comments: post.value.allow_comments,
            tag_ids: [...post.value.tag_ids]
        }
    } catch (error: unknown) {
        const apiError = error as {
            statusCode?: number
        }

        if (apiError.statusCode === 403) {
            loadError.value =
                'You do not have permission to edit this article.'
        } else if (apiError.statusCode === 404) {
            loadError.value = 'Article not found.'
        } else {
            loadError.value = 'Unable to retrieve the article.'
        }
    } finally {
        loading.value = false
    }
}

async function handleSubmit() {
    if (saving.value) {
        return
    }

    saving.value = true
    errors.value = {}

    try {
        await updatePost(id, form.value)

        toast.add({
            title: 'Article updated',
            description: 'Your changes have been saved.',
            color: 'success'
        })

        await navigateTo('/dashboard/posts')
    } catch (error: unknown) {
        const apiError = error as {
            statusCode?: number
            data?: {
                message?: string
                errors?: ValidationErrors
            }
        }

        if (apiError.statusCode === 422) {
            errors.value = apiError.data?.errors ?? {}
        }

        toast.add({
            title: 'Unable to update article',
            description: apiError.statusCode === 422
                ? 'Please review the highlighted fields.'
                : 'An unexpected error occurred.',
            color: 'error'
        })
    } finally {
        saving.value = false
    }
}

onMounted(loadPost)

useSeoMeta({
    title: () => post.value
        ? `Edit ${post.value.title}`
        : 'Edit Article'
})
</script>

<template>
    <div>

        <UButton
            to="/dashboard/posts"
            icon="i-lucide-arrow-left"
            color="neutral"
            variant="ghost"
            class="mb-6"
        >
            My Articles
        </UButton>

        <!-- Header -->
        <div class="flex flex-wrap items-center
                    justify-between gap-4 mb-8">

            <div>

                <h1 class="text-3xl font-bold text-highlighted">
                    Edit Article
                </h1>

                <p class="text-muted mt-2">
                    Update your article content and publishing settings.
                </p>

            </div>

            <UButton
                v-if="post?.status === 'published'"
                :to="`/blog/${post.slug}`"
                icon="i-lucide-external-link"
                color="neutral"
                variant="outline"
            >
                View Article
            </UButton>

        </div>

        <!-- Loading -->
        <div v-if="loading" class="space-y-6">

            <USkeleton class="h-48 w-full" />

            <USkeleton class="h-96 w-full" />

        </div>

        <!-- Error -->
        <UAlert
            v-else-if="loadError || optionsError"
            color="error"
            variant="subtle"
            icon="i-lucide-alert-circle"
            :title="loadError || 'Unable to load form options.'"
        />

        <!-- Article Form -->
        <DashboardPostForm
            v-else-if="post"
            v-model="form"
            :categories="categories"
            :tags="tags"
            :errors="errors"
            :loading="saving"
            editing
            @submit="handleSubmit"
        />

    </div>
</template>
