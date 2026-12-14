export type MarkdownEditorMode =
    | 'edit'
    | 'preview'
    | 'split'

export type MarkdownAction =
    | 'heading'
    | 'bold'
    | 'italic'
    | 'strikethrough'
    | 'unordered-list'
    | 'ordered-list'
    | 'blockquote'
    | 'inline-code'
    | 'code-block'
    | 'link'
    | 'image'
    | 'horizontal-rule'

export interface MarkdownToolbarItem {
    action: MarkdownAction
    label: string
    icon: string
    shortcut?: string
}
