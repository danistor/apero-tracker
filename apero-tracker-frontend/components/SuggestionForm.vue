<template>
  <form @submit.prevent="handleSubmit" class="space-y-6" novalidate>
    <!-- Category Selection -->
    <fieldset>
      <legend
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3"
      >
        What kind of vibe are we talking? <span aria-hidden="true">🎭</span>
      </legend>
      <div
        class="grid grid-cols-2 md:grid-cols-4 gap-3"
        role="radiogroup"
        aria-required="true"
        :aria-describedby="errors.category ? 'category-error' : undefined"
      >
        <button
          v-for="cat in categories"
          :key="cat.value"
          type="button"
          @click="formData.category = cat.value"
          :class="[
            'p-4 rounded-lg border-2 transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2',
            formData.category === cat.value
              ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20 scale-105'
              : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-primary-300',
          ]"
          role="radio"
          :aria-checked="formData.category === cat.value"
          :aria-label="`Select ${cat.label} category`"
        >
          <div class="text-3xl mb-2" aria-hidden="true">{{ cat.emoji }}</div>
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
        id="category-error"
        class="mt-2 text-sm text-red-600 dark:text-red-400"
        role="alert"
      >
        {{ errors.category }}
      </p>
    </fieldset>

    <!-- Title -->
    <div>
      <label
        for="title"
        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
      >
        Give it a catchy name <span aria-hidden="true">🎪</span>
        <span class="text-red-500" aria-hidden="true">*</span>
        <span class="sr-only">(required)</span>
      </label>
      <input
        id="title"
        v-model="formData.title"
        type="text"
        maxlength="100"
        placeholder="e.g., Belgian Beer Bonanza"
        required
        aria-required="true"
        :aria-invalid="!!errors.title"
        :aria-describedby="errors.title ? 'title-error title-counter' : 'title-counter'"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors focus:outline-none"
        :class="{ 'border-red-500': errors.title }"
      />
      <div class="flex justify-between items-center mt-2">
        <p v-if="errors.title" id="title-error" class="text-sm text-red-600 dark:text-red-400" role="alert">
          {{ errors.title }}
        </p>
        <p id="title-counter" class="text-xs text-gray-500 dark:text-gray-400 ml-auto" aria-live="polite">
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
        Sell us on it! <span aria-hidden="true">📣</span>
        <span class="text-red-500" aria-hidden="true">*</span>
        <span class="sr-only">(required)</span>
      </label>
      <textarea
        id="description"
        v-model="formData.description"
        rows="4"
        maxlength="500"
        placeholder="What makes this apéro idea so amazing? Details matter!"
        required
        aria-required="true"
        :aria-invalid="!!errors.description"
        :aria-describedby="errors.description ? 'description-error description-counter' : 'description-counter'"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors resize-none focus:outline-none"
        :class="{ 'border-red-500': errors.description }"
      ></textarea>
      <div class="flex justify-between items-center mt-2">
        <p
          v-if="errors.description"
          id="description-error"
          class="text-sm text-red-600 dark:text-red-400"
          role="alert"
        >
          {{ errors.description }}
        </p>
        <p id="description-counter" class="text-xs text-gray-500 dark:text-gray-400 ml-auto" aria-live="polite">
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
        Who's the genius behind this? <span aria-hidden="true">🧠</span>
        <span class="text-red-500" aria-hidden="true">*</span>
        <span class="sr-only">(required)</span>
      </label>
      <input
        id="suggested_by"
        v-model="formData.suggested_by"
        type="text"
        maxlength="50"
        placeholder="Your name"
        required
        aria-required="true"
        :aria-invalid="!!errors.suggested_by"
        :aria-describedby="errors.suggested_by ? 'suggested-by-error' : undefined"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors focus:outline-none"
        :class="{ 'border-red-500': errors.suggested_by }"
      />
      <p
        v-if="errors.suggested_by"
        id="suggested-by-error"
        class="mt-2 text-sm text-red-600 dark:text-red-400"
        role="alert"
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
        Fun fact (optional) <span aria-hidden="true">🤓</span>
      </label>
      <input
        id="fun_fact"
        v-model="formData.fun_fact"
        type="text"
        maxlength="200"
        placeholder="e.g., Did you know Belgian monks invented strong ales?"
        aria-describedby="fun-fact-counter"
        class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition-colors focus:outline-none"
      />
      <p id="fun-fact-counter" class="mt-2 text-xs text-gray-500 dark:text-gray-400" aria-live="polite">
        {{ formData.fun_fact.length }}/200
      </p>
    </div>

    <!-- Error Message -->
    <div
      v-if="error"
      class="p-4 bg-red-50 dark:bg-red-900/20 border-2 border-red-500 rounded-lg"
      role="alert"
      aria-live="assertive"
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
