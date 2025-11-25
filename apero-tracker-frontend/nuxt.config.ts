export default defineNuxtConfig({
  compatibilityDate: "2024-11-25",
  future: {
    compatibilityVersion: 4,
  },
  devtools: { enabled: true },

  modules: ["@nuxtjs/tailwindcss", "@nuxtjs/color-mode", "@vueuse/motion/nuxt"],

  css: ["~/assets/css/main.css"],

  runtimeConfig: {
    public: {
      // IMPORTANT: Use Docker service names for container-to-container communication
      apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://laravel.test",
      graphqlEndpoint:
        process.env.NUXT_PUBLIC_GRAPHQL_ENDPOINT ||
        "http://laravel.test/graphql",
    },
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
