import type { Category } from '~/types/category'

export function useCategories() {
    const config = useRuntimeConfig()

    const getCategories = () => {
        return useFetch<{ data: Category[] }>(
            `${config.public.apiBase}/api/categories`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        )
    }

    return {
        getCategories
    }
}
