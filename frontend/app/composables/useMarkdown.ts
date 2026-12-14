import MarkdownIt from 'markdown-it'
import hljs from 'highlight.js'

const markdown = new MarkdownIt({
    html: false,
    linkify: true,
    typographer: true,

    highlight(code: string, language: string): string {
        if (language && hljs.getLanguage(language)) {
            try {
                return hljs.highlight(code, {
                    language,
                    ignoreIllegals: true
                }).value
            } catch {
                return ''
            }
        }

        return ''
    }
})

export function useMarkdown() {
    const renderMarkdown = (content: string): string => {
        return markdown.render(content)
    }

    return {
        renderMarkdown
    }
}
