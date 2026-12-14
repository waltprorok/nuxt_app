import type { NitroFetchOptions, NitroFetchRequest } from 'nitropack'

export function useApi() {
    const config = useRuntimeConfig()

    async function csrf() {
        await $fetch(
            `${config.public.apiBase}/sanctum/csrf-cookie`,
            {
                credentials: 'include'
            }
        )
    }

    async function api<T>(
        endpoint: string,
        options: NitroFetchOptions<NitroFetchRequest> = {}
    ): Promise<T> {
        const method = (options.method ?? 'GET').toUpperCase()

        const headers = new Headers(options.headers)

        headers.set('Accept', 'application/json')

        if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {
            await csrf()

            const token = useCookie('XSRF-TOKEN').value

            if (token) {
                headers.set('X-XSRF-TOKEN', token)
            }
        }

        return await $fetch<T>(
            `${config.public.apiBase}${endpoint}`,
            {
                ...options,
                credentials: 'include',
                headers
            }
        )
    }

    return {
        api,
        csrf
    }
}
