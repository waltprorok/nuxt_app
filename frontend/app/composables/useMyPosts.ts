import type {
    MyPost,
    MyPostFilters,
    PostFormData
} from '~/types/my-post'

import type { PaginatedResponse } from '~/types/pagination'

export function useMyPosts() {
    const { api } = useApi()

    const getPosts = (filters: MyPostFilters = {}) => {
        return api<PaginatedResponse<MyPost>>(
            '/api/my-posts',
            {
                query: filters
            }
        )
    }

    const getPost = (id: number) => {
        return api<{ data: MyPost }>(
            `/api/my-posts/${id}`
        )
    }

    const createPost = (data: PostFormData) => {
        return api<{ data: MyPost }>(
            '/api/my-posts',
            {
                method: 'POST',
                body: data
            }
        )
    }

    const updatePost = (
        id: number,
        data: PostFormData
    ) => {
        return api<{ data: MyPost }>(
            `/api/my-posts/${id}`,
            {
                method: 'PUT',
                body: data
            }
        )
    }

    const deletePost = (id: number) => {
        return api<void>(
            `/api/my-posts/${id}`,
            {
                method: 'DELETE'
            }
        )
    }

    return {
        getPosts,
        getPost,
        createPost,
        updatePost,
        deletePost
    }
}
