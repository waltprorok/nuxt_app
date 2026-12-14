import type { Post } from '~/types/post'
import type { PaginatedResponse } from '~/types/pagination'
import type {
    FavoriteResponse,
    FavoriteFilters
} from '~/types/favorite'

export const useFavorites = () => {
    const { api } = useApi()

    const getFavorites = (filters: FavoriteFilters = {}) => {
        return api<PaginatedResponse<Post>>(
            '/api/favorites',
            {
                method: 'GET',
                query: filters
            }
        )
    }

    const checkFavorite = (postId: number) => {
        return api<FavoriteResponse>(
            `/api/favorites/${postId}`,
            {
                method: 'GET'
            }
        )
    }

    const addFavorite = (postId: number) => {
        return api<FavoriteResponse>(
            `/api/favorites/${postId}`,
            {
                method: 'POST'
            }
        )
    }

    const removeFavorite = (postId: number) => {
        return api<FavoriteResponse>(
            `/api/favorites/${postId}`,
            {
                method: 'DELETE'
            }
        )
    }

    return {
        getFavorites,
        checkFavorite,
        addFavorite,
        removeFavorite
    }
}
