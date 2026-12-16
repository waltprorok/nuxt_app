interface User {
    id: number
    name: string
    email: string
}

interface AuthResponse {
    message: string
    user: User
}

export const useAuth = () => {
    const config = useRuntimeConfig()

    const user = useState<User | null>('auth-user', () => null)

    const csrf = async () => {
        await $fetch('/sanctum/csrf-cookie', {
            baseURL: config.public.apiBase,
            credentials: 'include'
        })
    }

    const csrfToken = () => {
        return useCookie<string | null>('XSRF-TOKEN').value ?? ''
    }

    const login = async (credentials: {
        email: string
        password: string
    }) => {
        await csrf()

        const response = await $fetch<AuthResponse>('/api/login', {
            baseURL: config.public.apiBase,
            method: 'POST',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-XSRF-TOKEN': csrfToken()
            },
            body: credentials
        })

        user.value = response.user

        return response
    }

    const register = async (credentials: {
        name: string
        email: string
        password: string
        password_confirmation: string
    }) => {
        await csrf()

        const response = await $fetch<AuthResponse>('/api/register', {
            baseURL: config.public.apiBase,
            method: 'POST',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-XSRF-TOKEN': csrfToken()
            },
            body: credentials
        })

        user.value = response.user

        return response
    }

    const fetchUser = async () => {
        try {
            user.value = await $fetch<User>('/api/user', {
                baseURL: config.public.apiBase,
                credentials: 'include',
                headers: {
                    Accept: 'application/json'
                }
            })
        } catch (error: any) {
            user.value = null

            if (error?.response?.status !== 401) {
                console.error('Failed to retrieve authenticated user:', error)
            }
        }

        return user.value
    }

    const logout = async () => {
        await csrf()

        await $fetch('/api/logout', {
            baseURL: config.public.apiBase,
            method: 'POST',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-XSRF-TOKEN': csrfToken()
            }
        })

        user.value = null

        await navigateTo('/login')
    }

    return {
        user,
        login,
        register,
        fetchUser,
        logout
    }
}
