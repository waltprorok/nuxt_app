import type {
    Comment,
    CommentFormData,
    CommentFilters
} from '~/types/comment'

import type { PaginatedResponse } from '~/types/pagination'

export const useComments = () => {
    const config = useRuntimeConfig()
    const { api } = useApi()

    const getComments = (
        slug: string,
        filters: CommentFilters = {}
    ) => {
        return $fetch<PaginatedResponse<Comment>>(
            `${config.public.apiBase}/api/posts/${slug}/comments`,
            {
                query: filters,
                headers: {
                    Accept: 'application/json'
                }
            }
        )
    }

    const createComment = (
        slug: string,
        data: CommentFormData
    ) => {
        return api<{ data: Comment }>(
            `/api/posts/${slug}/comments`,
            {
                method: 'POST',
                body: data
            }
        )
    }

    const updateComment = (
        id: number,
        body: string
    ) => {
        return api<{ data: Comment }>(
            `/api/comments/${id}`,
            {
                method: 'PUT',
                body: { body }
            }
        )
    }

    const deleteComment = (id: number) => {
        return api<void>(
            `/api/comments/${id}`,
            {
                method: 'DELETE'
            }
        )
    }

    return {
        getComments,
        createComment,
        updateComment,
        deleteComment
    }
}
