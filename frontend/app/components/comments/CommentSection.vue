<script setup lang="ts">
import type { Comment } from '~/types/comment'

const props = defineProps<{
    slug: string
    allowComments: boolean
}>()

const { user } = useAuth()

const {
    getComments,
    createComment,
    updateComment,
    deleteComment
} = useComments()

const toast = useToast()

// Pagination

const page = ref(1)
const perPage = 10

const {
    data,
    status,
    error,
    refresh
} = await useAsyncData(
    `comments-${props.slug}`,
    () => getComments(props.slug, {
        page: page.value,
        per_page: perPage
    }),
    {
        watch: [page]
    }
)

const comments = computed(() => {
    return data.value?.data ?? []
})

const totalComments = computed(() => {
    return data.value?.meta.total ?? 0
})

const currentUserId = computed(() => {
    return user.value?.id ?? null
})

// New comment

const newBody = ref('')
const creating = ref(false)
const createError = ref('')

// Reply and edit

const activeComment = ref<Comment | null>(null)

const formMode = ref<'reply' | 'edit' | null>(null)

const activeBody = ref('')
const activeError = ref('')
const saving = ref(false)

// Delete

const deleteOpen = ref(false)
const deleting = ref(false)
const selectedComment = ref<Comment | null>(null)

function getErrorMessage(
    error: unknown,
    fallback: string
): string {
    const response = error as {
        data?: {
            message?: string
            errors?: Record<string, string[]>
        }
    }

    return response.data?.errors?.body?.[0]
        ?? response.data?.errors?.parent_id?.[0]
        ?? response.data?.message
        ?? fallback
}

async function reloadComments() {
    await refresh()

    if (comments.value.length === 0 && page.value > 1) {
        page.value--
    }
}

// Create comment

async function handleCreate() {
    if (creating.value) return

    creating.value = true
    createError.value = ''

    try {
        await createComment(props.slug, {
            body: newBody.value
        })

        newBody.value = ''

        if (page.value !== 1) {
            page.value = 1
        } else {
            await reloadComments()
        }

        toast.add({
            title: 'Comment posted',
            color: 'success'
        })
    } catch (error) {
        createError.value = getErrorMessage(
            error,
            'Unable to post your comment.'
        )
    } finally {
        creating.value = false
    }
}

// Open reply form

function startReply(comment: Comment) {
    activeComment.value = comment
    formMode.value = 'reply'
    activeBody.value = ''
    activeError.value = ''
}

// Open edit form

function startEdit(comment: Comment) {
    activeComment.value = comment
    formMode.value = 'edit'
    activeBody.value = comment.body
    activeError.value = ''
}

function cancelActiveForm() {
    activeComment.value = null
    formMode.value = null
    activeBody.value = ''
    activeError.value = ''
}

// Save reply or edit

async function handleActiveSubmit() {
    if (!activeComment.value || saving.value) return

    saving.value = true
    activeError.value = ''

    try {
        if (formMode.value === 'reply') {
            await createComment(props.slug, {
                body: activeBody.value,
                parent_id: activeComment.value.id
            })

            toast.add({
                title: 'Reply posted',
                color: 'success'
            })
        } else if (formMode.value === 'edit') {
            await updateComment(
                activeComment.value.id,
                activeBody.value
            )

            toast.add({
                title: 'Comment updated',
                color: 'success'
            })
        }

        cancelActiveForm()

        await reloadComments()
    } catch (error) {
        activeError.value = getErrorMessage(
            error,
            'Unable to save your comment.'
        )
    } finally {
        saving.value = false
    }
}

// Delete comment

function confirmDelete(comment: Comment) {
    selectedComment.value = comment
    deleteOpen.value = true
}

async function handleDelete() {
    if (!selectedComment.value || deleting.value) return

    deleting.value = true

    try {
        await deleteComment(selectedComment.value.id)

        deleteOpen.value = false
        selectedComment.value = null

        cancelActiveForm()

        await reloadComments()

        toast.add({
            title: 'Comment deleted',
            color: 'success'
        })
    } catch (error) {
        toast.add({
            title: 'Unable to delete comment',
            description: getErrorMessage(
                error,
                'Please try again.'
            ),
            color: 'error'
        })
    } finally {
        deleting.value = false
    }
}
</script>

<template>
    <section
        id="comments"
        class="mt-12 space-y-6 border-t border-default pt-8"
    >
        <!-- Heading -->

        <div>
            <h2 class="text-2xl font-bold text-highlighted">
                Discussion

                <span class="text-muted">
                    ({{ totalComments }})
                </span>
            </h2>

            <p class="mt-1 text-sm text-muted">
                Share your thoughts, ask questions or contribute
                to the discussion.
            </p>
        </div>

        <!-- Create Comment -->

        <UCard v-if="allowComments && user">
            <div class="flex items-start gap-3">
                <UAvatar
                    :alt="user.name"
                    size="md"
                />

                <div class="min-w-0 flex-1">
                    <CommentsCommentForm
                        v-model="newBody"
                        :loading="creating"
                        :error="createError"
                        @submit="handleCreate"
                    />
                </div>
            </div>
        </UCard>

        <!-- Guest -->

        <UCard v-else-if="allowComments">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="font-semibold text-highlighted">
                        Join the discussion
                    </h3>

                    <p class="mt-1 text-sm text-muted">
                        Sign in or create an account to leave a comment.
                    </p>
                </div>

                <div class="flex gap-2">
                    <UButton
                        to="/login"
                        label="Sign In"
                        color="neutral"
                        variant="outline"
                    />

                    <UButton
                        to="/register"
                        label="Register"
                    />
                </div>
            </div>
        </UCard>

        <!-- Comments Disabled -->

        <UAlert
            v-else
            color="neutral"
            variant="soft"
            icon="i-lucide-message-square-off"
            title="Comments are closed"
            description="The author has disabled new comments on this article."
        />

        <!-- Loading -->

        <div
            v-if="status === 'pending'"
            class="space-y-4"
        >
            <UCard v-for="i in 3" :key="i">
                <div class="flex gap-3">
                    <USkeleton class="size-10 rounded-full" />

                    <div class="flex-1 space-y-3">
                        <USkeleton class="h-4 w-32" />
                        <USkeleton class="h-4 w-full" />
                        <USkeleton class="h-4 w-2/3" />
                    </div>
                </div>
            </UCard>
        </div>

        <!-- Error -->

        <UAlert
            v-else-if="error"
            color="error"
            variant="soft"
            title="Unable to load comments"
            description="Please try again."
            :actions="[
                {
                    label: 'Retry',
                    onClick: () => refresh()
                }
            ]"
        />

        <!-- Empty State -->

        <UCard v-else-if="comments.length === 0">
            <div class="py-6 text-center">
                <UIcon
                    name="i-lucide-messages-square"
                    class="size-10 text-muted"
                />

                <h3 class="mt-3 font-semibold text-highlighted">
                    No comments yet
                </h3>

                <p class="mt-1 text-sm text-muted">
                    {{
                        allowComments
                            ? 'Be the first to start the discussion.'
                            : 'There are no comments on this article.'
                    }}
                </p>
            </div>
        </UCard>

        <!-- Comments -->

        <div v-else class="space-y-4">
            <UCard
                v-for="comment in comments"
                :key="comment.id"
            >
                <div class="space-y-4">
                    <!-- Parent Comment -->

                    <CommentsCommentCard
                        :comment="comment"
                        :current-user-id="currentUserId"
                        :allow-reply="allowComments && !saving"
                        @reply="startReply"
                        @edit="startEdit"
                        @delete="confirmDelete"
                    />

                    <!-- Parent Reply/Edit Form -->

                    <div
                        v-if="activeComment?.id === comment.id"
                        class="ml-6 rounded-lg border border-default p-4"
                    >
                        <CommentsCommentForm
                            v-model="activeBody"
                            :loading="saving"
                            :error="activeError"
                            :submit-label="
                                formMode === 'reply'
                                    ? 'Post Reply'
                                    : 'Save Changes'
                            "
                            :placeholder="
                                formMode === 'reply'
                                    ? 'Write a reply...'
                                    : 'Edit your comment...'
                            "
                            show-cancel
                            @submit="handleActiveSubmit"
                            @cancel="cancelActiveForm"
                        />
                    </div>

                    <!-- Replies -->

                    <div
                        v-if="comment.replies?.length"
                        class="ml-4 space-y-5 border-l-2 border-default pl-4 sm:ml-10"
                    >
                        <div
                            v-for="reply in comment.replies"
                            :key="reply.id"
                            class="space-y-3"
                        >
                            <CommentsCommentCard
                                :comment="reply"
                                :current-user-id="currentUserId"
                                :allow-reply="false"
                                @edit="startEdit"
                                @delete="confirmDelete"
                            />

                            <!-- Edit Reply -->

                            <CommentsCommentForm
                                v-if="activeComment?.id === reply.id"
                                v-model="activeBody"
                                :loading="saving"
                                :error="activeError"
                                submit-label="Save Changes"
                                show-cancel
                                @submit="handleActiveSubmit"
                                @cancel="cancelActiveForm"
                            />
                        </div>
                    </div>
                </div>
            </UCard>
        </div>

        <!-- Pagination -->

        <div
            v-if="totalComments > perPage"
            class="flex justify-center"
        >
            <UPagination
                v-model:page="page"
                :total="totalComments"
                :items-per-page="perPage"
            />
        </div>

        <!-- Delete Modal -->

        <CommentsDeleteCommentModal
            v-model="deleteOpen"
            :comment="selectedComment"
            :loading="deleting"
            @confirm="handleDelete"
        />
    </section>
</template>
