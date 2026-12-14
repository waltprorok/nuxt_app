import type { Author } from './author'
import type { Category } from './category'
import type { Tag } from './tag'

export type PostStatus = 'draft' | 'published' | 'archived'

export interface Post {
    id: number
    title: string
    slug: string
    excerpt: string | null
    body?: string
    featured_image: string | null
    status: PostStatus
    allow_comments: boolean
    author: Author
    category: Category
    tags: Tag[]
    comments_count: number
    published_at: string | null
    created_at: string
    updated_at: string
}

export interface PostFilters {
    search?: string
    category?: string
    tag?: string
    page?: number
    per_page?: number
}
