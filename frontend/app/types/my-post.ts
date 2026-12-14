import type { Post, PostStatus } from './post'

export interface MyPost extends Omit<Post, 'comments_count'> {
    category_id: number
    tag_ids: number[]
    comments_count?: number
}

export interface PostFormData {
    title: string
    category_id: number | undefined
    excerpt: string
    body: string
    status: PostStatus
    allow_comments: boolean
    tag_ids: number[]
}

export interface MyPostFilters {
    search?: string
    status?: PostStatus
    page?: number
    per_page?: number
}

export interface ValidationErrors {
    [key: string]: string[]
}
