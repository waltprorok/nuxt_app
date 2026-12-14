<script setup lang="ts">
const props = defineProps<{
    postId: number
}>()

const { user } = useAuth()

const {
    checkFavorite,
    addFavorite,
    removeFavorite
} = useFavorites()

const toast = useToast()

const isFavorite = ref(false)
const loading = ref(false)
const checking = ref(false)

let requestId = 0

async function loadFavoriteStatus() {
    const currentRequest = ++requestId

    isFavorite.value = false
    checking.value = false

    if (!user.value) return

    checking.value = true

    try {
        const response = await checkFavorite(props.postId)

        if (currentRequest === requestId) {
            isFavorite.value = response.is_favorite
        }
    } catch {
        if (currentRequest === requestId) {
            toast.add({
                title: 'Unable to check bookmark status',
                color: 'error'
            })
        }
    } finally {
        if (currentRequest === requestId) {
            checking.value = false
        }
    }
}

async function toggleFavorite() {
    if (!user.value || loading.value || checking.value) return

    const currentRequest = requestId

    loading.value = true

    try {
        const response = isFavorite.value
            ? await removeFavorite(props.postId)
            : await addFavorite(props.postId)

        if (currentRequest !== requestId) return

        isFavorite.value = response.is_favorite

        toast.add({
            title: isFavorite.value
                ? 'Article bookmarked'
                : 'Bookmark removed',
            color: 'success'
        })
    } catch {
        toast.add({
            title: 'Unable to update bookmark',
            color: 'error'
        })
    } finally {
        loading.value = false
    }
}

onMounted(loadFavoriteStatus)

watch(
    [() => props.postId, () => user.value?.id],
    () => {
        if (import.meta.client) {
            loadFavoriteStatus()
        }
    }
)
</script>

<template>
    <UButton
        v-if="user"
        :icon="
            isFavorite
                ? 'i-lucide-bookmark-check'
                : 'i-lucide-bookmark'
        "
        :label="isFavorite ? 'Bookmarked' : 'Bookmark'"
        :color="isFavorite ? 'primary' : 'neutral'"
        :variant="isFavorite ? 'soft' : 'outline'"
        :loading="loading || checking"
        :disabled="loading || checking"
        :aria-pressed="isFavorite"
        @click="toggleFavorite"
    />

    <UButton
        v-else
        to="/login"
        icon="i-lucide-bookmark"
        label="Bookmark"
        color="neutral"
        variant="outline"
    />
</template>
