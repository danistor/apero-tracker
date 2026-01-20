<template>
  <div>
    <!-- Header -->
    <div class="text-center mb-12">
      <h1
        v-motion
        :initial="{ opacity: 0, y: -20 }"
        :visible="{ opacity: 1, y: 0 }"
        class="text-5xl font-extrabold text-gray-900 dark:text-white mb-4"
      >
        Got an Idea? 💡
      </h1>
      <p class="text-xl text-gray-600 dark:text-gray-400">
        Share your brilliant (or slightly less brilliant) apéro suggestion!
      </p>
    </div>

    <!-- Success Message -->
    <div
      v-if="showSuccess"
      class="mb-8 p-6 bg-green-50 dark:bg-green-900/20 border-2 border-green-500 rounded-xl text-center"
      role="status"
      aria-live="polite"
    >
      <p class="text-3xl mb-2" aria-hidden="true">🎉</p>
      <p class="text-xl font-bold text-green-800 dark:text-green-200 mb-2">
        Suggestion Submitted!
      </p>
      <p class="text-green-700 dark:text-green-300 mb-4">
        Your idea is now in the running. May the votes be ever in your favor!
      </p>
      <button
        @click="resetForm"
        class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
      >
        Submit Another One
      </button>
    </div>

    <!-- Form -->
    <div v-else class="max-w-3xl mx-auto">
      <SuggestionForm
        @submit="handleSubmit"
        :is-submitting="isSubmitting"
        :error="submitError"
      />
    </div>

    <!-- Recent Suggestions -->
    <section
      v-if="recentSuggestions && recentSuggestions.length > 0"
      class="mt-16 max-w-5xl mx-auto"
      aria-labelledby="recent-heading"
    >
      <h2 id="recent-heading" class="text-3xl font-bold text-gray-900 dark:text-white mb-8 text-center">
        <span aria-hidden="true">🔥</span> Hot Off the Press
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <AperoCard
          v-for="apero in recentSuggestions"
          :key="apero.id"
          :suggestion="apero"
          @voted="handleVote(apero.id)"
        />
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
const { getAllAperos, voteForApero } = useAperos();
const { mutate } = useGraphQL();

const showSuccess = ref(false);
const isSubmitting = ref(false);
const submitError = ref<string | null>(null);

// Fetch recent suggestions for display
const { data: allAperos, refresh } = await useAsyncData(
  'recent-aperos',
  () => getAllAperos()
);

const recentSuggestions = computed(() => {
  if (!allAperos.value) return [];
  // Sort by date (newest first) and take top 6
  return [...allAperos.value]
    .sort((a, b) => new Date(b.date).getTime() - new Date(a.date).getTime())
    .slice(0, 6);
});

const handleSubmit = async (formData: any) => {
  isSubmitting.value = true;
  submitError.value = null;

  try {
    // Create GraphQL mutation
    const CREATE_MUTATION = `
      mutation CreateApero(
        $title: String!,
        $description: String!,
        $category: String!,
        $suggested_by: String!,
        $fun_fact: String
      ) {
        createAperoSuggestion(
          title: $title,
          description: $description,
          category: $category,
          suggested_by: $suggested_by,
          fun_fact: $fun_fact
        )
      }
    `;

    // Submit to GraphQL API
    const result = await mutate(CREATE_MUTATION, {
      title: formData.title,
      description: formData.description,
      category: formData.category,
      suggested_by: formData.suggested_by,
      fun_fact: formData.fun_fact || null,
    });

    // Show success message
    showSuccess.value = true;

    // Refresh recent suggestions
    await refresh();

    // Scroll to top to show success message
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error: any) {
    console.error('Submission error:', error);
    submitError.value =
      error?.message || 'Oops! Something went wrong. Try again?';
  } finally {
    isSubmitting.value = false;
  }
};

const resetForm = () => {
  showSuccess.value = false;
};

const handleVote = async (id: string) => {
  try {
    const apero = allAperos.value?.find((a) => a.id === id);
    if (apero) {
      apero.votes++;
    }
    await voteForApero(id);
    await refresh();
  } catch (error) {
    console.error('Vote error:', error);
    await refresh();
  }
};

useHead({
  title: 'Suggest an Apéro - Apéro Tracker',
  meta: [
    {
      name: 'description',
      content: 'Submit your Friday apéro suggestion',
    },
  ],
});
</script>
