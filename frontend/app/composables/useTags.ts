import type { Tag } from '~/types/tag'

export function useTags() {
    const config = useRuntimeConfig()

    const getTags = () => {
        return useFetch<{ data: Tag[] }>(
            `${config.public.apiBase}/api/tags`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        )
    }

    return {
        getTags
    }
}
