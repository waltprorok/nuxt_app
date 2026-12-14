<script setup lang="ts">
import type {Category} from '~/types/category'
import type {Tag} from '~/types/tag'
import type {PostStatus} from '~/types/post'

import type {
    PostFormData,
    ValidationErrors
} from '~/types/my-post'

const props = withDefaults(
    defineProps<{
        categories: Category[]
        tags: Tag[]
        errors?: ValidationErrors
        loading?: boolean
        editing?: boolean
    }>(),
    {
        errors: () => ({}),
        loading: false,
        editing: false
    }
)

const form = defineModel<PostFormData>({
    required: true
})

const emit = defineEmits<{
    submit: []
}>()

const categoryOptions = computed(() => {
    return props.categories.map(category => ({
        label: category.name,
        value: category.id
    }))
})

const tagOptions = computed(() => {
    return props.tags.map(tag => ({
        label: tag.name,
        value: tag.id
    }))
})

const statusOptions = computed(() => {
    const options: {
        label: string
        value: PostStatus
    }[] = [
        {
            label: 'Draft',
            value: 'draft'
        },
        {
            label: 'Published',
            value: 'published'
        }
    ]

    if (props.editing) {
        options.push({
            label: 'Archived',
            value: 'archived'
        })
    }

    return options
})

function fieldError(field: string) {
    return props.errors[field]?.[0]
}

const tagError = computed(() => {
    return fieldError('tag_ids') ??
        Object.entries(props.errors)
            .find(([key]) => key.startsWith('tag_ids.'))
            ?.[1]?.[0]
})
</script>

<template>
    <form
        class="space-y-6"
        @submit.prevent="emit('submit')"
    >

        <!-- Article Details -->
        <UCard>

            <template #header>

                <h2 class="text-lg font-semibold">
                    Article Details
                </h2>

            </template>

            <div class="space-y-6">

                <!-- Title -->
                <UFormField
                    label="Article Title"
                    name="title"
                    :error="fieldError('title')"
                    required
                >

                    <UInput
                        v-model="form.title"
                        placeholder="Understanding Laravel Service Classes"
                        size="lg"
                        :maxlength="255"
                        class="w-full"
                    />

                </UFormField>

                <!-- Excerpt -->
                <UFormField
                    label="Excerpt"
                    name="excerpt"
                    description="A short summary displayed on article cards."
                    :error="fieldError('excerpt')"
                >

                    <UTextarea
                        v-model="form.excerpt"
                        placeholder="Describe what readers will learn..."
                        :rows="3"
                        :maxlength="500"
                        class="w-full"
                    />

                    <template #hint>
                        {{ form.excerpt.length }} / 500
                    </template>

                </UFormField>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Category -->
                    <UFormField
                        label="Category"
                        name="category_id"
                        :error="fieldError('category_id')"
                        required
                    >

                        <USelect
                            v-model="form.category_id"
                            :items="categoryOptions"
                            placeholder="Select a category"
                            size="lg"
                            class="w-full"
                        />

                    </UFormField>

                    <!-- Tags -->
                    <UFormField
                        label="Technologies"
                        name="tag_ids"
                        description="Select up to 10 technologies."
                        :error="tagError"
                    >

                        <USelectMenu
                            v-model="form.tag_ids"
                            :items="tagOptions"
                            value-key="value"
                            placeholder="Select technologies"
                            multiple
                            size="lg"
                            class="w-full"
                        />

                    </UFormField>

                </div>

            </div>

        </UCard>

        <!-- Markdown Editor -->
        <UCard>

            <template #header>

                <h2 class="text-lg font-semibold">
                    Article Content
                </h2>

            </template>

            <UFormField
                name="body"
                :error="fieldError('body')"
                required
            >

                <EditorMarkdownEditor
                    v-model="form.body"
                    :min-height="500"
                    :max-length="100000"
                    default-mode="split"
                />

            </UFormField>

        </UCard>

        <!-- Publishing Settings -->
        <UCard>

            <template #header>

                <h2 class="text-lg font-semibold">
                    Publishing Settings
                </h2>

            </template>

            <div class="space-y-6">

                <UFormField
                    label="Article Status"
                    name="status"
                    :error="fieldError('status')"
                    required
                >

                    <USelect
                        v-model="form.status"
                        :items="statusOptions"
                        class="w-full sm:w-64"
                    />

                </UFormField>

                <UAlert
                    v-if="form.status === 'published'"
                    color="success"
                    variant="subtle"
                    icon="i-lucide-globe"
                    title="Public Article"
                    description="This article will be visible to everyone when saved."
                />

                <UAlert
                    v-else-if="form.status === 'draft'"
                    color="warning"
                    variant="subtle"
                    icon="i-lucide-file-pen"
                    title="Private Draft"
                    description="Only you can access this article."
                />

                <UAlert
                    v-else
                    color="neutral"
                    variant="subtle"
                    icon="i-lucide-archive"
                    title="Archived Article"
                    description="This article will be removed from the public blog."
                />

                <USeparator/>

                <USwitch
                    v-model="form.allow_comments"
                    label="Allow Comments"
                    description="Allow registered users to discuss this article."
                />

                <p
                    v-if="fieldError('allow_comments')"
                    class="text-sm text-error"
                >
                    {{ fieldError('allow_comments') }}
                </p>

            </div>

        </UCard>

        <!-- Form Actions -->
        <div class="flex flex-wrap justify-end gap-3">

            <UButton
                to="/dashboard/posts"
                color="neutral"
                variant="outline"
                :disabled="loading"
            >
                Cancel
            </UButton>

            <UButton
                type="submit"
                icon="i-lucide-save"
                size="lg"
                :loading="loading"
                :disabled="form.tag_ids.length > 10 ||
                           form.body.length > 100000"
            >
                {{
                    editing
                        ? 'Save Changes'
                        : form.status === 'published'
                            ? 'Publish Article'
                            : 'Save Draft'
                }}
            </UButton>

        </div>

    </form>
</template>
