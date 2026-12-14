import type { Post } from '~/types/post'
import type { PaginatedResponse } from '~/types/pagination'

export function usePosts() {
    const config = useRuntimeConfig()

    const getPosts = () => {
        return useFetch<PaginatedResponse<Post>>(
            `${config.public.apiBase}/api/posts`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        )
    }

    const getPost = (slug: string) => {
        return useFetch<{ data: Post }>(
            `${config.public.apiBase}/api/posts/${encodeURIComponent(slug)}`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        )
    }

    return {
        getPosts,
        getPost
    }
}
