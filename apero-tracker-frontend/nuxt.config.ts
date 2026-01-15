export default defineNuxtConfig({
  ssr: true, // Re-enable SSR
  compatibilityDate: "2024-11-25",
  future: {
    compatibilityVersion: 4,
  },
  devtools: { enabled: true },

  modules: ["@nuxtjs/tailwindcss", "@nuxtjs/color-mode", "@vueuse/motion/nuxt"],

  css: ["~/assets/css/main.css"],

  runtimeConfig: {
    public: {
      // Client-side: browser needs localhost
      // SSR: Nuxt container needs Docker service name
      apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://localhost",
      graphqlEndpoint:
        process.env.NUXT_PUBLIC_GRAPHQL_ENDPOINT ||
        "http://localhost/graphql",
    },
    // Server-only config (not exposed to client)
    serverApiUrl: process.env.NUXT_SERVER_API_URL || "http://laravel.test",
    serverGraphqlEndpoint:
      process.env.NUXT_SERVER_GRAPHQL_ENDPOINT ||
      "http://laravel.test/graphql",
  },

  colorMode: {
    classSuffix: "",
    preference: "system",
    fallback: "light",
  },

  // IMPORTANT: Enable hot reload for Docker/Windows
  vite: {
    server: {
      watch: {
        usePolling: true,
      },
    },
  },

  app: {
    head: {
      title: "Apéro Tracker",
      meta: [
        {
          name: "description",
          content: "Because Friday apéros deserve proper democracy",
        },
        { name: "viewport", content: "width=device-width, initial-scale=1" },
      ],
    },
  },
});
