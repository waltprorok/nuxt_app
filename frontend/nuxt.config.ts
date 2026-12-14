// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
    compatibilityDate: '2025-07-15',

    devtools: {enabled: true},

    modules: [
        '@nuxt/ui'
    ],

    css: [
        '~/assets/css/main.css'
    ],

    runtimeConfig: {
        public: {
            apiBase: ''
        }
    },

    app: {
        head: {
            title: 'Developer Knowledge Base',
            titleTemplate: '%s | Developer Knowledge Base',
            htmlAttrs: {
                lang: 'en'
            },
            meta: [
                {
                    name: 'description',
                    content: 'Programming tutorials, code examples and development best practices.'
                }
            ]
        }
    }

})
