<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold mb-4">GraphQL Test Page</h1>

    <div v-if="pending" class="text-gray-600">Loading...</div>

    <div v-else-if="error" class="text-red-600">
      <h2>Error:</h2>
      <pre>{{ error }}</pre>
    </div>

    <div v-else-if="aperos">
      <h2 class="text-xl font-bold mb-2">Success! Found {{ aperos.length }} aperos:</h2>
      <ul class="list-disc pl-5">
        <li v-for="apero in aperos" :key="apero.id" class="mb-2">
          <strong>{{ apero.title }}</strong> - {{ apero.votes }} votes ({{ apero.status }})
        </li>
      </ul>
    </div>

    <div v-else class="text-gray-600">
      No data loaded
    </div>
  </div>
</template>

<script setup lang="ts">
const { getAllAperos } = useAperos();

const {
  data: aperos,
  pending,
  error,
} = await useAsyncData('test-aperos', () => getAllAperos());
</script>
