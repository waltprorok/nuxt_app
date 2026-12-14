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

    return {
        getPosts
    }
}
