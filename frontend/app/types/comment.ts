import type { Author } from './author'

export interface Comment {
    id: number
    post_id: number
    parent_id: number | null
    body: string
    author: Author
    replies?: Comment[]
    replies_count?: number
    is_edited: boolean
    created_at: string
    updated_at: string
}

export interface CommentFormData {
    body: string
    parent_id?: number | null
}

export interface CommentFilters {
    page?: number
    per_page?: number
}
