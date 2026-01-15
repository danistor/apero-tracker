<template>
  <div class="p-8 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">🔍 System Status</h1>

    <div class="space-y-4">
      <!-- Active Entries -->
      <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg border border-green-200 dark:border-green-800">
        <h2 class="text-xl font-bold mb-2">✅ Active Entries ({{ activeCount }})</h2>
        <ul class="space-y-1">
          <li v-for="entry in active" :key="entry.id" class="text-sm">
            • {{ entry.title }} - <strong>{{ entry.votes }} votes</strong> ({{ entry.category.label }})
          </li>
        </ul>
      </div>

      <!-- Winner Entries -->
      <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg border border-yellow-200 dark:border-yellow-800">
        <h2 class="text-xl font-bold mb-2">🏆 Winners ({{ winnerCount }})</h2>
        <ul class="space-y-1">
          <li v-for="entry in winners" :key="entry.id" class="text-sm">
            • {{ entry.title }} - <strong>{{ entry.votes }} votes</strong> ({{ entry.category.label }})
          </li>
        </ul>
        <p v-if="winnerCount === 0" class="text-sm text-gray-600">No winners yet</p>
      </div>

      <!-- All Entries Raw -->
      <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
        <h2 class="text-xl font-bold mb-2">📋 All Entries ({{ allCount }})</h2>
        <pre class="text-xs overflow-auto max-h-96">{{ JSON.stringify(allEntries, null, 2) }}</pre>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const { query } = useGraphQL();

const ALL_QUERY = `
  query {
    entries(collection: "apero_suggestions") {
      data {
        id
        title
        ... on Entry_AperoSuggestions_AperoSuggestions {
          votes
          suggestion_status {
            value
            label
          }
          category {
            value
            label
          }
        }
      }
    }
  }
`;

const { data: result } = await useAsyncData('status-all', async () => {
  const res = await query(ALL_QUERY);
  return res.entries.data;
});

const allEntries = computed(() => result.value || []);
const allCount = computed(() => allEntries.value.length);

const active = computed(() =>
  allEntries.value.filter((e: any) => e.suggestion_status.value === 'active')
);
const activeCount = computed(() => active.value.length);

const winners = computed(() =>
  allEntries.value.filter((e: any) => e.suggestion_status.value === 'winner')
);
const winnerCount = computed(() => winners.value.length);
</script>
