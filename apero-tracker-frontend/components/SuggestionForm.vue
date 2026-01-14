<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Category Selection -->
    <div>
      <label
        for="category"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3"
      >
        What kind of vibe are we talking? 🎭
      </label>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <button
          v-for="cat in categories"
          :key="cat.value"
          type="button"
          @click="formData.category = cat.value"
          :class="[
            'p-4 rounded-lg border-2 transition-all duration-300 transform hover:scale-105',
            formData.category === cat.value
              ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20 scale-105'
              : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-primary-300',
          ]"
        >
          <div class="text-3xl mb-2">{{ cat.emoji }}</div>
          <div
            class="text-sm font-medium"
            :class="
              formData.category === cat.value
                ? 'text-primary-700 dark:text-primary-300'
                : 'text-gray-700 dark:text-gray-300'
            "
          >
            {{ cat.label }}
          </div>
        </button>
      </div>
      <p
        v-if="errors.category"
        class="mt-2 text-sm text-red-600 dark:text-red-400"
      >
        {{ errors.category }}
      </p>
    </div>

    <!-- Title -->
    <div>
      <label
        for="title"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
      >
        Give it a catchy name 🎪
      </label>
      <input
        id="title"
        v-model="formData.title"
        type="text"
        maxlength="100"
        placeholder="e.g., Belgian Beer Bonanza"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
        :class="{ 'border-red-500': errors.title }"
      />
      <div class="flex justify-between items-center mt-2">
        <p v-if="errors.title" class="text-sm text-red-600 dark:text-red-400">
          {{ errors.title }}
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-400 ml-auto">
          {{ formData.title.length }}/100
        </p>
      </div>
    </div>

    <!-- Description -->
    <div>
      <label
        for="description"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
      >
        Sell us on it! 📣
      </label>
      <textarea
        id="description"
        v-model="formData.description"
        rows="4"
        maxlength="500"
        placeholder="What makes this apéro idea so amazing? Details matter!"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors resize-none"
        :class="{ 'border-red-500': errors.description }"
      ></textarea>
      <div class="flex justify-between items-center mt-2">
        <p
          v-if="errors.description"
          class="text-sm text-red-600 dark:text-red-400"
        >
          {{ errors.description }}
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-400 ml-auto">
          {{ formData.description.length }}/500
        </p>
      </div>
    </div>

    <!-- Suggested By -->
    <div>
      <label
        for="suggested_by"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
      >
        Who's the genius behind this? 🧠
      </label>
      <input
        id="suggested_by"
        v-model="formData.suggested_by"
        type="text"
        maxlength="50"
        placeholder="Your name"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
        :class="{ 'border-red-500': errors.suggested_by }"
      />
      <p
        v-if="errors.suggested_by"
        class="mt-2 text-sm text-red-600 dark:text-red-400"
      >
        {{ errors.suggested_by }}
      </p>
    </div>

    <!-- Fun Fact (Optional) -->
    <div>
      <label
        for="fun_fact"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
      >
        Fun fact (optional) 🤓
      </label>
      <input
        id="fun_fact"
        v-model="formData.fun_fact"
        type="text"
        maxlength="200"
        placeholder="e.g., Did you know Belgian monks invented strong ales?"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors"
      />
      <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
        {{ formData.fun_fact.length }}/200
      </p>
    </div>

    <!-- Error Message -->
    <div
      v-if="error"
      class="p-4 bg-red-50 dark:bg-red-900/20 border-2 border-red-500 rounded-lg"
    >
      <p class="text-red-800 dark:text-red-200 text-sm">{{ error }}</p>
    </div>

    <!-- Submit Button -->
    <div class="flex gap-4">
      <button
        type="submit"
        :disabled="isSubmitting"
        class="flex-1 px-8 py-4 rounded-lg font-bold text-white text-lg bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 transition-all duration-300 transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none focus:outline-none focus:ring-4 focus:ring-primary-500/50"
      >
        <span v-if="!isSubmitting" class="flex items-center justify-center gap-2">
          <span>Submit Suggestion</span>
          <span class="text-2xl">🚀</span>
        </span>
        <span v-else class="flex items-center justify-center gap-2">
          <span class="animate-spin">⏳</span>
          <span>Submitting...</span>
        </span>
      </button>
      <NuxtLink
        to="/"
        class="px-6 py-4 rounded-lg font-semibold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors"
      >
        Cancel
      </NuxtLink>
    </div>
  </form>
</template>

<script setup lang="ts">
const emit = defineEmits<{
  (e: 'submit', formData: any): void;
}>();

const props = defineProps<{
  isSubmitting: boolean;
  error: string | null;
}>();

const categories = [
  { value: 'drinks', label: 'Drinks', emoji: '🍷' },
  { value: 'snacks', label: 'Snacks', emoji: '🧀' },
  { value: 'theme', label: 'Theme', emoji: '🎭' },
  { value: 'combo', label: 'Full Experience', emoji: '🍾' },
];

const formData = reactive({
  category: '',
  title: '',
  description: '',
  suggested_by: '',
  fun_fact: '',
});

const errors = reactive({
  category: '',
  title: '',
  description: '',
  suggested_by: '',
});

const validateForm = (): boolean => {
  // Reset errors
  errors.category = '';
  errors.title = '';
  errors.description = '';
  errors.suggested_by = '';

  let isValid = true;

  if (!formData.category) {
    errors.category = 'Please select a category';
    isValid = false;
  }

  if (!formData.title.trim()) {
    errors.title = 'Title is required';
    isValid = false;
  } else if (formData.title.trim().length < 3) {
    errors.title = 'Title must be at least 3 characters';
    isValid = false;
  }

  if (!formData.description.trim()) {
    errors.description = 'Description is required';
    isValid = false;
  } else if (formData.description.trim().length < 10) {
    errors.description = 'Description must be at least 10 characters';
    isValid = false;
  }

  if (!formData.suggested_by.trim()) {
    errors.suggested_by = 'Your name is required';
    isValid = false;
  } else if (formData.suggested_by.trim().length < 2) {
    errors.suggested_by = 'Name must be at least 2 characters';
    isValid = false;
  }

  return isValid;
};

const handleSubmit = () => {
  if (!validateForm()) {
    return;
  }

  emit('submit', {
    category: formData.category,
    title: formData.title.trim(),
    description: formData.description.trim(),
    suggested_by: formData.suggested_by.trim(),
    fun_fact: formData.fun_fact.trim() || null,
  });
};

// Reset form when submission is successful
watch(
  () => props.isSubmitting,
  (newVal, oldVal) => {
    // If was submitting and now not submitting, and no error, reset form
    if (oldVal && !newVal && !props.error) {
      formData.category = '';
      formData.title = '';
      formData.description = '';
      formData.suggested_by = '';
      formData.fun_fact = '';
      errors.category = '';
      errors.title = '';
      errors.description = '';
      errors.suggested_by = '';
    }
  }
);
</script>
