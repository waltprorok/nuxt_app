import type { Ref } from 'vue'
import type { MarkdownAction } from '~/types/markdown'

export function useMarkdownEditor(
    content: Ref<string>,
    textarea: Ref<HTMLTextAreaElement | null>
) {
    const wordCount = computed(() => {
        const text = content.value.trim()

        return text
            ? text.split(/\s+/).length
            : 0
    })

    const characterCount = computed(() => {
        return content.value.length
    })

    function insertMarkdown(
        prefix: string,
        suffix = '',
        placeholder = ''
    ) {
        const element = textarea.value

        if (!element) {
            return
        }

        const start = element.selectionStart
        const end = element.selectionEnd

        const selectedText = content.value.substring(start, end)

        const text = selectedText || placeholder

        const replacement = `${prefix}${text}${suffix}`

        content.value =
            content.value.substring(0, start) +
            replacement +
            content.value.substring(end)

        nextTick(() => {
            element.focus()

            element.setSelectionRange(
                start + prefix.length,
                start + prefix.length + text.length
            )
        })
    }

    function insertLinePrefix(
        prefix: string,
        placeholder = 'Text'
    ) {
        const element = textarea.value

        if (!element) {
            return
        }

        const start = element.selectionStart
        const end = element.selectionEnd

        const lineStart = content.value.lastIndexOf(
            '\n',
            start - 1
        ) + 1

        const selectedText = content.value.substring(
            lineStart,
            end
        )

        const text = selectedText || placeholder

        const replacement = text
            .split('\n')
            .map(line => `${prefix}${line}`)
            .join('\n')

        content.value =
            content.value.substring(0, lineStart) +
            replacement +
            content.value.substring(end)

        nextTick(() => {
            element.focus()

            element.setSelectionRange(
                lineStart,
                lineStart + replacement.length
            )
        })
    }

    function applyAction(action: MarkdownAction) {
        switch (action) {
            case 'heading':
                insertLinePrefix('## ', 'Heading')
                break

            case 'bold':
                insertMarkdown('**', '**', 'Bold text')
                break

            case 'italic':
                insertMarkdown('*', '*', 'Italic text')
                break

            case 'strikethrough':
                insertMarkdown('~~', '~~', 'Text')
                break

            case 'unordered-list':
                insertLinePrefix('- ', 'List item')
                break

            case 'ordered-list':
                insertLinePrefix('1. ', 'List item')
                break

            case 'blockquote':
                insertLinePrefix('> ', 'Quote')
                break

            case 'inline-code':
                insertMarkdown('`', '`', 'code')
                break

            case 'code-block':
                insertMarkdown(
                    '\n```php\n',
                    '\n```\n',
                    '// Your code here'
                )
                break

            case 'link':
                insertMarkdown(
                    '[',
                    '](https://example.com)',
                    'Link text'
                )
                break

            case 'image':
                insertMarkdown(
                    '![',
                    '](https://example.com/image.png)',
                    'Image description'
                )
                break

            case 'horizontal-rule':
                insertMarkdown('\n\n---\n\n')
                break
        }
    }

    function handleKeyboardShortcut(event: KeyboardEvent) {
        if (!event.ctrlKey && !event.metaKey) {
            return
        }

        switch (event.key.toLowerCase()) {
            case 'b':
                event.preventDefault()
                applyAction('bold')
                break

            case 'i':
                event.preventDefault()
                applyAction('italic')
                break

            case 'k':
                event.preventDefault()
                applyAction('link')
                break
        }
    }

    return {
        wordCount,
        characterCount,
        applyAction,
        handleKeyboardShortcut
    }
}
