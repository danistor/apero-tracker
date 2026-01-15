<template>
  <div class="p-8 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Debug Information</h1>

    <div class="space-y-6">
      <!-- Runtime Config -->
      <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded">
        <h2 class="text-xl font-bold mb-2">Runtime Config</h2>
        <pre class="text-sm overflow-auto">{{ JSON.stringify(config, null, 2) }}</pre>
      </div>

      <!-- Process Info -->
      <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded">
        <h2 class="text-xl font-bold mb-2">Environment</h2>
        <p><strong>Server:</strong> {{ isServer }}</p>
        <p><strong>Endpoint Used:</strong> {{ endpoint }}</p>
      </div>

      <!-- Raw GraphQL Response -->
      <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded">
        <h2 class="text-xl font-bold mb-2">Raw GraphQL Response</h2>
        <div v-if="rawPending">Loading...</div>
        <div v-else-if="rawError" class="text-red-600">
          <p><strong>Error:</strong></p>
          <pre class="text-sm overflow-auto">{{ rawError }}</pre>
        </div>
        <div v-else>
          <pre class="text-sm overflow-auto">{{ JSON.stringify(rawData, null, 2) }}</pre>
        </div>
      </div>

      <!-- Parsed Aperos -->
      <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded">
        <h2 class="text-xl font-bold mb-2">Parsed Aperos ({{ aperos?.length || 0 }})</h2>
        <div v-if="pending">Loading...</div>
        <div v-else-if="error" class="text-red-600">
          <p><strong>Error:</strong></p>
          <pre class="text-sm overflow-auto">{{ error }}</pre>
        </div>
        <div v-else>
          <pre class="text-sm overflow-auto">{{ JSON.stringify(aperos, null, 2) }}</pre>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const config = useRuntimeConfig();
const { query } = useGraphQL();
const { getAllAperos } = useAperos();

const isServer = process.server;
const endpoint = process.server
  ? config.serverGraphqlEndpoint
  : config.public.graphqlEndpoint;

// Raw GraphQL query
const RAW_QUERY = `
  query {
    entries(collection: "apero_suggestions") {
      data {
        id
        title
        ... on Entry_AperoSuggestions_AperoSuggestions {
          description
          category {
            value
            label
          }
          votes
          suggestion_status {
            value
            label
          }
          suggested_by
          fun_fact
          date
        }
      }
    }
  }
`;

const {
  data: rawData,
  pending: rawPending,
  error: rawError,
} = await useAsyncData('debug-raw', async () => {
  try {
    return await query(RAW_QUERY);
  } catch (e: any) {
    return { error: e.message, stack: e.stack };
  }
});

// Parsed aperos
const {
  data: aperos,
  pending,
  error,
} = await useAsyncData('debug-aperos', () => getAllAperos());
</script>
