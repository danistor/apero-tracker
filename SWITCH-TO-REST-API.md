# Switch from GraphQL to REST API (Free Alternative)

This guide shows how to use Statamic's FREE REST API instead of GraphQL (which requires Pro license).

---

## Overview

**Current:** GraphQL (requires $275 Statamic Pro license)
**Switch to:** REST API (completely FREE)

**Estimated time:** 1-2 hours
**Files to modify:** 3 files in frontend

---

## Changes Required

### Backend: No Changes Needed! ✅

The REST API is already enabled in your backend:
- File: `config/statamic/api.php`
- Endpoint: `http://your-backend.com/api/collections/apero_suggestions/entries`
- Mutations: Already have custom endpoints for voting and creating

**Backend endpoints available:**
```
GET    /api/collections/apero_suggestions/entries  (get all entries)
POST   /api/vote/{id}                              (vote for entry)
POST   /api/suggest                                (create new entry)
```

---

## Frontend Changes

### Step 1: Update `composables/useAperos.ts`

Replace GraphQL queries with REST API calls.

**Current (GraphQL):**
```typescript
const getAllAperos = async (): Promise<AperoSuggestion[]> => {
  const QUERY = `
    query {
      entries(collection: "apero_suggestions") {
        data {
          id
          title
          description
          category { value label }
          votes
          suggestion_status { value label }
          suggested_by
          fun_fact
          date
        }
      }
    }
  `;

  const result = await query<{ entries: { data: any[] } }>(QUERY);
  return result.entries.data.filter(
    (entry) => entry.suggestion_status.value === 'active'
  );
};
```

**New (REST API):**
```typescript
const getAllAperos = async (): Promise<AperoSuggestion[]> => {
  const config = useRuntimeConfig();
  const apiUrl = process.server
    ? config.serverApiUrl
    : config.public.apiUrl;

  const response = await $fetch<{ data: any[] }>(
    `${apiUrl}/api/collections/apero_suggestions/entries`
  );

  // Filter active entries
  return response.data.filter(
    (entry) => entry.suggestion_status?.value === 'active'
  );
};
```

**Full replacement for `composables/useAperos.ts`:**

```typescript
import type { Ref } from 'vue';

export interface AperoSuggestion {
  id: string;
  title: string;
  description: string;
  category: {
    value: string;
    label: string;
  };
  votes: number;
  suggestion_status: {
    value: string;
    label: string;
  };
  suggested_by: string;
  fun_fact?: string;
  date: string;
}

export const useAperos = () => {
  const config = useRuntimeConfig();

  // Get correct API URL based on environment
  const getApiUrl = () => {
    return process.server
      ? config.serverApiUrl
      : config.public.apiUrl;
  };

  /**
   * Get all active apero suggestions
   */
  const getAllAperos = async (): Promise<AperoSuggestion[]> => {
    const apiUrl = getApiUrl();

    const response = await $fetch<{ data: any[] }>(
      `${apiUrl}/api/collections/apero_suggestions/entries`
    );

    // Filter only active entries
    return response.data.filter(
      (entry) => entry.suggestion_status?.value === 'active'
    );
  };

  /**
   * Get aperos filtered by category
   */
  const getAperosByCategory = async (category: string): Promise<AperoSuggestion[]> => {
    const allAperos = await getAllAperos();

    if (category === 'all') {
      return allAperos;
    }

    return allAperos.filter(
      (apero) => apero.category.value === category
    );
  };

  /**
   * Get top voted aperos
   */
  const getTopAperos = async (limit: number = 5): Promise<AperoSuggestion[]> => {
    const allAperos = await getAllAperos();

    return allAperos
      .sort((a, b) => b.votes - a.votes)
      .slice(0, limit);
  };

  /**
   * Get past winners
   */
  const getWinners = async (): Promise<AperoSuggestion[]> => {
    const apiUrl = getApiUrl();

    const response = await $fetch<{ data: any[] }>(
      `${apiUrl}/api/collections/apero_suggestions/entries`
    );

    // Filter only winners
    return response.data.filter(
      (entry) => entry.suggestion_status?.value === 'winner'
    );
  };

  /**
   * Vote for an apero
   */
  const voteForApero = async (id: string): Promise<{ id: string; title: string; votes: number }> => {
    const apiUrl = getApiUrl();

    const result = await $fetch<{ success: boolean; data: { id: string; title: string; votes: number } }>(
      `${apiUrl}/api/vote/${id}`,
      { method: 'POST' }
    );

    return result.data;
  };

  /**
   * Create new apero suggestion
   */
  const createApero = async (data: {
    title: string;
    description: string;
    category: string;
    suggested_by: string;
    fun_fact?: string;
  }): Promise<any> => {
    const apiUrl = getApiUrl();

    const result = await $fetch(
      `${apiUrl}/api/suggest`,
      {
        method: 'POST',
        body: data,
      }
    );

    return result;
  };

  return {
    getAllAperos,
    getAperosByCategory,
    getTopAperos,
    getWinners,
    voteForApero,
    createApero,
  };
};
```

---

### Step 2: Update `nuxt.config.ts`

Update runtime config to use REST API instead of GraphQL.

**Current:**
```typescript
runtimeConfig: {
  public: {
    graphqlEndpoint: process.env.NUXT_PUBLIC_GRAPHQL_ENDPOINT || "http://localhost/graphql",
    apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://localhost",
  },
  serverGraphqlEndpoint: process.env.NUXT_SERVER_GRAPHQL_ENDPOINT || "http://laravel.test/graphql",
  serverApiUrl: process.env.NUXT_SERVER_API_URL || "http://laravel.test",
}
```

**New:**
```typescript
runtimeConfig: {
  public: {
    apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://localhost",
  },
  serverApiUrl: process.env.NUXT_SERVER_API_URL || "http://laravel.test",
}
```

---

### Step 3: Update `pages/suggest.vue`

Change form submission to use REST API.

**Find this code (around lines 93-120):**
```typescript
const handleSubmit = async (formData: any) => {
  isSubmitting.value = true;
  submitError.value = null;

  try {
    const CREATE_MUTATION = `...`; // GraphQL mutation

    const result = await mutate(CREATE_MUTATION, {
      title: formData.title,
      description: formData.description,
      category: formData.category,
      suggested_by: formData.suggested_by,
      fun_fact: formData.fun_fact || null,
    });

    showSuccess.value = true;
    await refresh();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error: any) {
    console.error('Submission error:', error);
    submitError.value = error?.message || 'Oops! Something went wrong. Try again?';
  } finally {
    isSubmitting.value = false;
  }
};
```

**Replace with:**
```typescript
const handleSubmit = async (formData: any) => {
  isSubmitting.value = true;
  submitError.value = null;

  try {
    const { createApero } = useAperos();

    await createApero({
      title: formData.title,
      description: formData.description,
      category: formData.category,
      suggested_by: formData.suggested_by,
      fun_fact: formData.fun_fact || null,
    });

    showSuccess.value = true;
    await refresh();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error: any) {
    console.error('Submission error:', error);
    submitError.value = error?.message || 'Oops! Something went wrong. Try again?';
  } finally {
    isSubmitting.value = false;
  }
};
```

**And remove this line from the top:**
```typescript
const { mutate } = useGraphQL(); // DELETE THIS LINE
```

---

### Step 4: Delete `composables/useGraphQL.ts`

This file is no longer needed.

```bash
rm apero-tracker-frontend/composables/useGraphQL.ts
```

---

### Step 5: Backend - Add REST API Endpoint for Creating Entries

**Create `routes/api.php` if it doesn't exist, or add this endpoint:**

```php
<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\Entry;
use Illuminate\Support\Str;

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Vote for apero (already exists)
Route::post('/vote/{id}', function ($id) {
    $entry = Entry::find($id);

    if (!$entry) {
        return response()->json([
            'success' => false,
            'message' => 'Entry not found'
        ], 404);
    }

    $currentVotes = (int) $entry->get('votes', 0);
    $newVotes = $currentVotes + 1;

    $entry->set('votes', $newVotes);
    $entry->save();

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $entry->id(),
            'title' => $entry->get('title'),
            'votes' => $newVotes,
        ]
    ]);
});

// Create new apero suggestion (NEW ENDPOINT)
Route::post('/suggest', function () {
    $validated = request()->validate([
        'title' => 'required|string|max:100',
        'description' => 'required|string|max:500',
        'category' => 'required|string|in:drinks,snacks,theme,combo',
        'suggested_by' => 'required|string|max:50',
        'fun_fact' => 'nullable|string|max:200',
    ]);

    $entry = Entry::make()
        ->collection('apero_suggestions')
        ->slug(Str::slug($validated['title']))
        ->data([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'votes' => 0,
            'suggestion_status' => 'active',
            'suggested_by' => $validated['suggested_by'],
            'fun_fact' => $validated['fun_fact'] ?? null,
            'date' => now()->toDateTimeString(),
        ]);

    $entry->save();

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $entry->id(),
            'title' => $entry->get('title'),
        ]
    ]);
});
```

---

## Environment Variables for Deployment

### Render (Backend)
```env
APP_NAME=Apéro Tracker
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:xxxxx
APP_URL=https://apero-tracker-backend.onrender.com

# Database (auto-filled by Render)
DB_CONNECTION=mysql
DB_HOST=<from Render database>
DB_PORT=3306
DB_DATABASE=apero_tracker
DB_USERNAME=<from Render>
DB_PASSWORD=<from Render>

# Cache/Session (file-based for free tier)
CACHE_DRIVER=file
SESSION_DRIVER=cookie

# Statamic (NO LICENSE NEEDED for REST API!)
STATAMIC_EDITION=solo
STATAMIC_GRAPHQL_ENABLED=false
STATAMIC_API_ENABLED=true

# CORS
FRONTEND_URL=https://apero-tracker.vercel.app
```

### Vercel (Frontend)
```env
NUXT_PUBLIC_API_URL=https://apero-tracker-backend.onrender.com
```

---

## Testing REST API

### Test backend REST API:
```bash
# Get all entries
curl https://apero-tracker-backend.onrender.com/api/collections/apero_suggestions/entries

# Vote
curl -X POST https://apero-tracker-backend.onrender.com/api/vote/{entry-id}

# Create entry
curl -X POST https://apero-tracker-backend.onrender.com/api/suggest \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test Suggestion",
    "description": "This is a test",
    "category": "drinks",
    "suggested_by": "Test User"
  }'
```

---

## Summary of Changes

| What | Change | Why |
|------|--------|-----|
| Backend | Enable REST API, disable GraphQL | No license needed |
| Frontend composable | Replace GraphQL queries with $fetch | Use REST endpoints |
| Frontend config | Remove GraphQL endpoint config | No longer needed |
| Frontend suggest page | Use REST API for form submission | Consistent with new approach |
| Backend routes | Add `/api/suggest` endpoint | Create new entries |

**Result:** 100% FREE deployment with full functionality! 🎉

---

## Quick Migration Commands

```bash
cd ~/lab/danistor/showcases/novu-hire

# 1. Update backend .env (disable GraphQL)
cd apero-tracker-backend
nano .env
# Set: STATAMIC_GRAPHQL_ENABLED=false
# Set: STATAMIC_API_ENABLED=true

# 2. Add REST endpoint to backend
nano routes/api.php
# (Add the /api/suggest endpoint from above)

# 3. Update frontend composable
cd ../apero-tracker-frontend
nano composables/useAperos.ts
# (Replace with REST API version from above)

# 4. Update nuxt.config.ts
nano nuxt.config.ts
# (Remove GraphQL config, keep only apiUrl)

# 5. Update suggest page
nano pages/suggest.vue
# (Replace GraphQL mutation with REST API call)

# 6. Delete GraphQL composable
rm composables/useGraphQL.ts

# 7. Test locally
cd ../apero-tracker-backend
sail up -d

# 8. Commit and deploy
git add .
git commit -m "Switch from GraphQL to REST API (free tier)"
git push

# Render will auto-deploy!
```

---

**Estimated time:** 1-2 hours
**Cost:** $0/month forever! 🎉

---

**Need help?** Let me know which step you're on and I'll guide you through it.
