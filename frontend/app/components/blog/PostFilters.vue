<script setup lang="ts">
import type { Category } from '~/types/category'
import type { Tag } from '~/types/tag'

const props = defineProps<{
    categories: Category[]
    tags: Tag[]
}>()

const emit = defineEmits<{
    reset: []
}>()

const search = defineModel<string>('search', {
    required: true
})

const category = defineModel<string>('category', {
    required: true
})

const tag = defineModel<string>('tag', {
    required: true
})

const selectedCategory = computed({
    get: () => category.value || 'all',
    set: (value: string) => {
        category.value = value === 'all' ? '' : value
    }
})

const selectedTag = computed({
    get: () => tag.value || 'all',
    set: (value: string) => {
        tag.value = value === 'all' ? '' : value
    }
})

const categoryOptions = computed(() => [
    {
        label: 'All Categories',
        value: 'all'
    },
    ...props.categories.map(category => ({
        label: `${category.name} (${category.posts_count ?? 0})`,
        value: category.slug
    }))
])

const tagOptions = computed(() => [
    {
        label: 'All Technologies',
        value: 'all'
    },
    ...props.tags.map(tag => ({
        label: `${tag.name} (${tag.posts_count ?? 0})`,
        value: tag.slug
    }))
])

const hasFilters = computed(() => {
    return Boolean(
        search.value ||
        category.value ||
        tag.value
    )
})
</script>

<template>
    <UCard class="mb-8">

        <div class="grid grid-cols-1 md:grid-cols-2
                    lg:grid-cols-4 gap-4 items-end">

            <!-- Search -->
            <UFormField
                label="Search Articles"
                class="lg:col-span-2"
            >
                <UInput
                    v-model="search"
                    icon="i-lucide-search"
                    placeholder="Search tutorials, code examples..."
                    size="lg"
                    class="w-full"
                />
            </UFormField>

            <!-- Category -->
            <UFormField label="Category">
                <USelect
                    v-model="selectedCategory"
                    :items="categoryOptions"
                    size="lg"
                    class="w-full"
                />
            </UFormField>

            <!-- Technology -->
            <UFormField label="Technology">
                <USelect
                    v-model="selectedTag"
                    :items="tagOptions"
                    size="lg"
                    class="w-full"
                />
            </UFormField>

        </div>

        <!-- Reset Filters -->
        <div
            v-if="hasFilters"
            class="flex justify-end mt-4"
        >
            <UButton
                color="neutral"
                variant="ghost"
                icon="i-lucide-x"
                size="sm"
                @click="emit('reset')"
            >
                Clear Filters
            </UButton>
        </div>

    </UCard>
</template>
