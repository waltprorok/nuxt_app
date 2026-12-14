import type { MaybeRefOrGetter } from 'vue'
import type { Post, PostFilters } from '~/types/post'
import type { PaginatedResponse } from '~/types/pagination'

export function usePosts() {
    const config = useRuntimeConfig()

    const getPosts = (
        filters: MaybeRefOrGetter<PostFilters> = {}
    ) => {
        return useFetch<PaginatedResponse<Post>>(
            `${config.public.apiBase}/api/posts`,
            {
                query: computed(() => toValue(filters)),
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
