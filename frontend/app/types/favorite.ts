export interface FavoriteResponse {
    is_favorite: boolean
    message?: string
}

export interface FavoriteFilters {
    page?: number
    per_page?: number
}
