<script setup lang="ts">
import type {
    PostFormData,
    ValidationErrors
} from '~/types/my-post'

definePageMeta({
    middleware: 'auth',
    layout: 'dashboard'
})

const toast = useToast()

const { createPost } = useMyPosts()
const { getCategories } = useCategories()
const { getTags } = useTags()

const saving = ref(false)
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

async function handleSubmit() {
    if (saving.value) {
        return
    }

    saving.value = true
    errors.value = {}

    try {
        await createPost(form.value)

        toast.add({
            title: 'Article created',
            description: form.value.status === 'published'
                ? 'Your article is now published.'
                : 'Your article has been saved as a draft.',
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
            title: 'Unable to save article',
            description: apiError.statusCode === 422
                ? 'Please review the highlighted fields.'
                : 'An unexpected error occurred.',
            color: 'error'
        })
    } finally {
        saving.value = false
    }
}

useSeoMeta({
    title: 'Create Article'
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

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-highlighted">
                Create Article
            </h1>

            <p class="text-muted mt-2">
                Share your knowledge with the developer community.
            </p>

        </div>

        <UAlert
            v-if="optionsError"
            color="error"
            title="Unable to load categories or technologies"
            description="Refresh the page before creating an article."
        />

        <DashboardPostForm
            v-else
            v-model="form"
            :categories="categories"
            :tags="tags"
            :errors="errors"
            :loading="saving"
            @submit="handleSubmit"
        />

    </div>
</template>
