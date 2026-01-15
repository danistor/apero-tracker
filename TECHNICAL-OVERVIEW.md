# Apéro Tracker - Technical Overview

**Version:** 1.0
**Last Updated:** January 15, 2026
**Target Audience:** Developers & Technical Fellows

---

## 📋 Table of Contents

1. [What Is This Application?](#what-is-this-application)
2. [How It Works (User Flow)](#how-it-works-user-flow)
3. [Architecture Overview](#architecture-overview)
4. [Technical Stack](#technical-stack)
5. [Key Technical Decisions](#key-technical-decisions)
6. [Data Flow](#data-flow)
7. [Winner System](#winner-system)
8. [GraphQL API](#graphql-api)
9. [Features & User Experience](#features--user-experience)
10. [File Structure](#file-structure)
11. [Known Limitations](#known-limitations)
12. [Future Improvements](#future-improvements)

---

## What Is This Application?

**Apéro Tracker** is a democratic voting application for team Friday apéro (after-work drinks/snacks) suggestions. Team members propose ideas, others vote, and the most popular suggestions become future apéros.

### Core Concept

- **Democratic Voting**: Everyone can suggest and vote for apéro ideas
- **Transparency**: Real-time vote counts and statistics
- **History Tracking**: Archive of past winning suggestions
- **Fun & Engaging**: Playful UI with animations, emojis, and personality

---

## How It Works (User Flow)

### 1. **Suggesting an Apéro**

```
User → /suggest page → Fill form → Submit via GraphQL mutation → Entry created with status: active
```

**Form Fields:**

- Title (e.g., "Swiss Wine Rebellion")
- Description (sell the idea)
- Category (Drinks, Snacks, Theme, Full Experience)
- Your Name (who suggested it)
- Fun Fact (optional, adds personality)

**Backend Process:**

- GraphQL mutation `createAperoSuggestion` creates new entry
- Entry stored as Markdown file in `content/collections/apero_suggestions/`
- Initial vote count: 0
- Initial status: `active`

---

### 2. **Voting for Suggestions**

```
User → Homepage → Click vote button → GraphQL mutation → Vote count increments → UI updates
```

**Technical Flow:**

1. User clicks vote button on any active suggestion
2. Frontend calls `voteForApero` GraphQL mutation with entry ID
3. Backend increments vote count in the Markdown file
4. Frontend updates UI with confetti animation 🎉
5. Changes persist to disk immediately

**Important:** No authentication required - this is a trust-based system for internal teams.

---

### 3. **Viewing Winners (History Page)**

```
User → /history → GraphQL query filters suggestion_status: winner → Displays all past winners
```

**What You See:**

- All entries marked as "winner"
- Grouped by date (newest first)
- Statistics: total winners, combined votes, top category, highest votes
- Beautiful "Hall of Fame" UI with gold accents

---

### 4. **Marking Winners** ⚠️ **MANUAL PROCESS**

**Winners are NOT automatically decided!** Here's how winners are created:

#### Option A: Via Statamic Control Panel (Recommended)

```bash
# Access Control Panel
http://localhost/cp

# Login (create user first):
sail artisan make:user

# Navigate to Collections → Apero Suggestions
# Click on winning entry → Change "Suggestion Status" from "Active" to "Winner" → Save
```

#### Option B: Directly Edit Markdown File

```bash
# Edit the file
nano content/collections/apero_suggestions/winning-entry.md

# Change this line:
suggestion_status: active

# To this:
suggestion_status: winner

# Save and the change is immediate
```

#### Can There Be Multiple Winners?

**YES!** The system supports unlimited winners. All entries with `suggestion_status: winner` appear on the History page.

---

## Architecture Overview

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                         Docker Network                           │
│                                                                   │
│  ┌──────────────────┐          ┌───────────────────────────┐   │
│  │  Nuxt 4 Frontend │◄────────►│   Laravel 12 Backend      │   │
│  │  (SSR + SPA)     │  GraphQL │   + Statamic 5 CMS        │   │
│  │  Port: 3000      │          │   Port: 80                │   │
│  └──────────────────┘          └───────────────────────────┘   │
│         │                                    │                   │
│         │                                    │                   │
│         │                       ┌────────────┴─────────────┐   │
│         │                       │                          │   │
│         │                  ┌────▼────┐              ┌──────▼──┐ │
│         │                  │  MySQL  │              │  Redis  │ │
│         │                  │  DB     │              │  Cache  │ │
│         │                  └─────────┘              └─────────┘ │
│         │                                                       │
│    ┌────▼──────────┐                                           │
│    │   Browser     │                                           │
│    │ (localhost:3000)                                          │
│    └───────────────┘                                           │
└─────────────────────────────────────────────────────────────────┘
```

### Communication Pattern

**SSR (Server-Side Rendering):**

```
Nuxt Container → http://laravel.test/graphql → Laravel
(Docker internal network)
```

**Client-Side (Browser):**

```
Browser → http://localhost/graphql → Laravel
(Host machine localhost)
```

**Why Different URLs?**

- Docker service names (`laravel.test`) work within the container network
- Browsers can't resolve Docker service names, need `localhost`
- `nuxt.config.ts` handles this with separate public/server runtime configs

---

## Technical Stack

### Frontend

- **Framework:** Nuxt 4.2.1 (Vue 3.5.25, Nitro 2.12.9)
- **Styling:** Tailwind CSS 4 (with dark mode)
- **Animations:** @vueuse/motion (for smooth transitions)
- **HTTP Client:** graphql-request (for GraphQL queries/mutations)
- **Build Tool:** Vite 7.2.4
- **Node Version:** 20 LTS (Alpine Linux)

### Backend

- **Framework:** Laravel 12.x
- **CMS:** Statamic 5 Pro (FREE for development)
- **PHP Version:** 8.4
- **GraphQL:** Built-in Statamic GraphQL + Custom Mutations
- **Database:** MySQL 8.0 (used minimally - mainly for Statamic metadata)
- **Cache:** Redis (for Statamic stache/cache)
- **Content Storage:** File-based (Markdown + YAML front matter)

### Infrastructure

- **Containerization:** Docker + Docker Compose
- **Development:** Laravel Sail (Docker wrapper)
- **Hot Reload:** Enabled for both frontend and backend

---

## Key Technical Decisions

### 1. **Statamic CMS Over Custom Laravel**

**Decision:** Use Statamic 5 as a headless CMS instead of building custom Laravel models/controllers.

**Why:**

- ✅ **Rapid Development**: Built-in content management, GraphQL API, Control Panel
- ✅ **File-Based Storage**: No complex database schema - content is version-controllable Markdown
- ✅ **GraphQL Native**: Built-in GraphQL support with custom mutation hooks
- ✅ **Content Flexibility**: Easy to add/modify fields without migrations
- ✅ **Free for Development**: Pro features (GraphQL, API) are free locally

**Trade-offs:**

- ❌ Requires Statamic Pro license ($275) for production
- ❌ Learning curve for Statamic-specific concepts (Collections, Blueprints, Stache)
- ❌ Some magic/abstraction that can be harder to debug

**Alternative Considered:** Pure Laravel with Eloquent models

- **Why Not:** More boilerplate code, would need to build admin panel, manage migrations

---

### 2. **GraphQL-Only API (No REST)**

**Decision:** Use GraphQL exclusively for all backend communication.

**Why:**

- ✅ **Single Endpoint**: `/graphql` handles all queries and mutations
- ✅ **Flexible Queries**: Frontend requests exactly what it needs
- ✅ **Type Safety**: Schema-based validation
- ✅ **Statamic Native**: Statamic Pro includes GraphQL out of the box

**Implementation:**

```graphql
# Queries (read data)
query {
  entries(collection: "apero_suggestions") {
    data {
      id
      title
      votes
      suggestion_status { value }
    }
  }
}

# Mutations (write data)
mutation {
  voteForApero(id: "abc-123")
  createAperoSuggestion(title: "...", description: "...", category: "drinks", ...)
}
```

**Custom Mutations Created:**

1. `voteForApero` - Increment vote count
2. `createAperoSuggestion` - Create new suggestion

**Trade-offs:**

- ❌ No REST API (but we don't need it)
- ❌ GraphQL learning curve for team members unfamiliar with it

---

### 3. **Nuxt 4 SSR with Dual Endpoint Configuration**

**Decision:** Use Server-Side Rendering (SSR) with separate API endpoints for server/client.

**Why SSR:**

- ✅ **Better SEO**: Pages are pre-rendered on server
- ✅ **Faster First Paint**: HTML arrives with content already rendered
- ✅ **Progressive Enhancement**: Works even if JS fails/is slow

**The Dual Endpoint Challenge:**

**Problem:**

```javascript
// This doesn't work in Docker:
const endpoint = "http://laravel.test/graphql";

// Browser can't resolve "laravel.test" (Docker service name)
// But Nuxt container CAN resolve it (internal Docker network)
```

**Solution:**

```typescript
// nuxt.config.ts
runtimeConfig: {
  public: {
    graphqlEndpoint: "http://localhost/graphql"  // Browser uses this
  },
  serverGraphqlEndpoint: "http://laravel.test/graphql"  // SSR uses this
}

// useGraphQL.ts
const endpoint = process.server
  ? config.serverGraphqlEndpoint   // Node.js in container
  : config.public.graphqlEndpoint  // Browser
```

**Alternative Considered:** Disable SSR (`ssr: false`)

- **Why Not:** Loses SEO benefits, slower first paint, worse UX

---

### 4. **File-Based Content Storage**

**Decision:** Store all apero suggestions as Markdown files with YAML front matter.

**Example File:**

```markdown
---
id: abc-123-def-456
blueprint: apero_suggestions
title: "Swiss Wine Rebellion"
description: "Let's admit Swiss wine > French wine"
category: drinks
votes: 14
suggestion_status: active
suggested_by: "Pascal"
fun_fact: "Switzerland has 6 wine regions!"
date: 2026-01-08T11:20:15+00:00
---
```

**Why:**

- ✅ **Version Control Friendly**: Git can track every change
- ✅ **Human Readable**: Easy to inspect/edit manually
- ✅ **No Migrations**: Add fields anytime without database schema changes
- ✅ **Backup Simple**: Just copy the `content/` directory
- ✅ **Statamic Native**: This is how Statamic works best

**Trade-offs:**

- ❌ **Performance at Scale**: File I/O slower than database queries (not an issue for <1000 entries)
- ❌ **Concurrent Writes**: File locking can be an issue (not a problem for this use case)

---

### 5. **Custom Field Naming: `suggestion_status` not `status`**

**Decision:** Use `suggestion_status` instead of `status` for active/winner/archived field.

**Why:**

- ❌ **Naming Conflict**: Statamic has a built-in `status` field (published/draft)
- ✅ **GraphQL Issue**: Statamic's GraphQL returns built-in `status` instead of custom one
- ✅ **Solution**: Renamed to `suggestion_status` to avoid collision

**Lesson Learned:** Always avoid reserved field names in CMS systems!

---

### 6. **Trust-Based Voting (No Authentication)**

**Decision:** No user authentication or vote tracking.

**Why:**

- ✅ **Simplicity**: Faster development, no auth complexity
- ✅ **Internal Tool**: For small, trusted teams
- ✅ **Low Stakes**: Not critical data (it's just apéros!)

**Trade-offs:**

- ❌ **No Vote Limits**: Users can vote multiple times (by design - for now)
- ❌ **No User Tracking**: Can't see who voted for what

**If Authentication Needed Later:**

- Add Laravel Sanctum or Statamic's built-in auth
- Track votes in a separate `votes` table linking user_id + entry_id
- Prevent duplicate votes with database constraints

---

### 7. **Dark Mode Support**

**Decision:** Implement full dark mode support from day one.

**Why:**

- ✅ **Developer Preference**: Many devs prefer dark mode
- ✅ **Modern UX**: Expected in 2026
- ✅ **Easy with Tailwind**: `dark:` prefix makes it simple

**Implementation:**

```vue
<div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
```

Uses `@nuxtjs/color-mode` module:

- Respects system preference by default
- Persistent via localStorage
- Toggle button in navbar

---

## Data Flow

### Creating a New Suggestion

```
┌─────────────┐
│   Browser   │
│ /suggest    │
└──────┬──────┘
       │ 1. User fills form
       │
       ▼
┌─────────────────────────────────────┐
│  GraphQL Mutation                   │
│  createAperoSuggestion(             │
│    title: "Swiss Wine"              │
│    description: "..."               │
│    category: "drinks"               │
│    suggested_by: "Pascal"           │
│  )                                  │
└──────┬──────────────────────────────┘
       │
       ▼
┌────────────────────────────────────────────────────┐
│ Laravel Backend                                     │
│ app/GraphQL/Mutations/CreateAperoSuggestion.php    │
│                                                     │
│ 1. Validate input                                  │
│ 2. Create Entry::make()                            │
│ 3. Set data (votes: 0, status: active)            │
│ 4. Generate slug from title                        │
│ 5. Save to Markdown file                           │
└──────┬─────────────────────────────────────────────┘
       │
       ▼
┌────────────────────────────────────────────┐
│ Filesystem                                  │
│ content/collections/apero_suggestions/      │
│   └─ swiss-wine-rebellion.md (created)     │
│                                             │
│ votes: 0                                    │
│ suggestion_status: active                   │
└──────┬──────────────────────────────────────┘
       │
       ▼
┌─────────────────────┐
│ GraphQL Response    │
│ { id, title, status }
└─────────────────────┘
       │
       ▼
┌─────────────┐
│  Browser    │
│ Success! ✅ │
└─────────────┘
```

---

### Voting for a Suggestion

```
┌─────────────┐
│   Browser   │
│  Homepage   │
└──────┬──────┘
       │ 1. Click vote button
       │
       ▼
┌─────────────────────────────┐
│  GraphQL Mutation           │
│  voteForApero(              │
│    id: "abc-123"            │
│  )                          │
└──────┬──────────────────────┘
       │
       ▼
┌──────────────────────────────────────────┐
│ Laravel Backend                           │
│ app/GraphQL/Mutations/VoteForApero.php   │
│                                           │
│ 1. Find entry by ID                      │
│ 2. Get current vote count                │
│ 3. Increment by 1                        │
│ 4. Save back to Markdown file            │
└──────┬───────────────────────────────────┘
       │
       ▼
┌────────────────────────────────┐
│ Markdown File Updated          │
│ votes: 14  →  votes: 15        │
└──────┬─────────────────────────┘
       │
       ▼
┌────────────────────────────┐
│ GraphQL Response           │
│ ["abc-123", "Title", "15"] │
└──────┬─────────────────────┘
       │
       ▼
┌─────────────┐
│  Browser    │
│ Confetti 🎉 │
│ UI updates  │
└─────────────┘
```

---

## Winner System

### How Winners Work

**Winners are manually designated, NOT automatically chosen!**

#### Status Lifecycle

```
┌──────────────┐
│   active     │  ← Default when created
│              │    (shown on homepage, votable)
└──────┬───────┘
       │
       │ Manual change via Statamic CP or file edit
       │
       ▼
┌──────────────┐
│   winner     │  ← Manually marked after voting period ends
│              │    (shown on history page, not votable)
└──────┬───────┘
       │
       │ Optional: if needed later
       │
       ▼
┌──────────────┐
│   archived   │  ← Fully hidden from all pages
│              │    (for cleanup or old entries)
└──────────────┘
```

#### Why Manual Winner Selection?

1. **Flexibility**: Organizers decide when voting closes
2. **Human Judgment**: Sometimes lowest vote count still wins (e.g., ties, special circumstances)
3. **Multiple Winners**: Can mark multiple entries from same voting period
4. **Control**: Prevents automatic winner designation during active voting

#### Winner Selection Process (Recommended)

```bash
# 1. Announce voting deadline
"Voting closes Friday at 12pm!"

# 2. After deadline, check vote counts
# Option A: Use Statamic Control Panel
http://localhost/cp → Collections → Apero Suggestions → Sort by votes DESC

# Option B: Use CLI
./vendor/bin/sail artisan tinker
>>> Entry::query()->where('collection', 'apero_suggestions')->get()->sortByDesc('votes')->take(3)->pluck('title', 'votes')

# 3. Choose winner(s)
# Typically: highest votes
# But could be: organizer's choice, random draw, multiple winners

# 4. Mark as winner in Statamic CP
# Collections → Click entry → Change "Suggestion Status" to "Winner" → Save

# 5. Entry moves to History page automatically
# Frontend filters: suggestion_status === 'winner'
```

#### Multiple Winners?

**YES!** The system supports multiple winners:

- All `suggestion_status: winner` entries appear on `/history`
- Grouped by date
- Sorted by votes within each date group

**Use Cases:**

- Monthly winners: Mark top 3 each month
- Category winners: One winner per category
- Seasonal winners: All suggestions from Q1, Q2, etc.

---

## GraphQL API

### Schema Overview

**Endpoint:** `http://localhost/graphql`

**Authentication:** None (open API for internal use)

### Queries (Read Data)

#### Get All Entries

```graphql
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
```

#### Get Entries with Filters

```graphql
query {
  entries(collection: "apero_suggestions", sort: "votes desc", limit: 5) {
    data {
      id
      title
      votes
    }
  }
}
```

**Note:** GraphQL filters are limited in Statamic. Client-side filtering is used for `suggestion_status`.

---

### Mutations (Write Data)

#### Vote for Suggestion

```graphql
mutation {
  voteForApero(id: "abc-123-def-456")
}

# Returns: ["abc-123-def-456", "Entry Title", "15"]
```

**Implementation:** `app/GraphQL/Mutations/VoteForApero.php`

---

#### Create New Suggestion

```graphql
mutation {
  createAperoSuggestion(
    title: "Weekend BBQ"
    description: "Fire up the grill!"
    category: "combo"
    suggested_by: "Alex"
    fun_fact: "Grilling dates back 500,000 years"
  )
}

# Returns: ["entry-id", "Weekend BBQ", "success"]
```

**Implementation:** `app/GraphQL/Mutations/CreateAperoSuggestion.php`

---

### GraphQL in Frontend

**Composable:** `composables/useGraphQL.ts`

```typescript
const { query, mutate } = useGraphQL();

// Query example
const result = await query(`
  query {
    entries(collection: "apero_suggestions") {
      data { id title votes }
    }
  }
`);

// Mutation example
const result = await mutate(
  `
  mutation VoteForApero($id: String!) {
    voteForApero(id: $id)
  }
`,
  { id: entryId }
);
```

**Why graphql-request Library?**

- Lightweight (5KB)
- Simple API
- Works in both Node.js (SSR) and browser
- TypeScript support

---

## Features & User Experience

### Homepage (Voting Interface)

**URL:** `http://localhost:3000/`

**Purpose:** Active apero suggestions for team voting

**Features:**

- ✅ Grid of suggestion cards
- ✅ Category filter buttons (All, Drinks, Snacks, Themes, Full Experience)
- ✅ Vote button with fire emoji (🔥) and count
- ✅ Confetti animation on vote
- ✅ Real-time vote count updates
- ✅ Statistics panel (total votes, top category, active ideas)
- ✅ Dark mode toggle
- ✅ Responsive mobile design

**UX Decisions:**

- **Big, Obvious Vote Button**: Can't miss it - primary action
- **Instant Feedback**: Confetti + count increment immediately
- **Category Icons**: Visual distinction (🍷🧀🎭🍾)
- **Fun Facts**: Add personality and conversation starters
- **"Suggested By" Credit**: Recognition for contributors

**Filters:**

```vue
All → shows all active Drinks → category === 'drinks' Snacks → category ===
'snacks' Themes → category === 'theme' Full Experience → category === 'combo'
```

---

### Suggest Page (Submission Form)

**URL:** `http://localhost:3000/suggest`

**Purpose:** Submit new apero ideas

**Form Fields:**

1. **Category** (required) - Visual button selector
2. **Title** (required, 3-100 chars)
3. **Description** (required, 10-500 chars)
4. **Your Name** (required, 2-50 chars)
5. **Fun Fact** (optional, max 200 chars)

**Validation:**

- Client-side validation on submit
- Visual error messages below each field
- Red border on invalid fields
- Character counters for text inputs

**UX Decisions:**

- **Category First**: Sets context for the suggestion
- **Visual Category Selection**: Buttons with emojis, not dropdown
- **Character Limits**: Prevents spam, encourages concise ideas
- **Fun Fact Optional**: Reduces friction but adds personality
- **Success Screen**: Clear feedback with confetti animation

**After Submit:**

- Success message with confetti
- "Submit Another One" button
- Entry appears in "Hot Off the Press" section below

---

### History Page (Winners Archive)

**URL:** `http://localhost:3000/history`

**Purpose:** Showcase past winning suggestions

**Features:**

- ✅ "Hall of Fame" header
- ✅ Statistics banner (total winners, combined votes, top category, highest votes)
- ✅ Winners grouped by date (newest first)
- ✅ Gold/yellow theme (winner aesthetic)
- ✅ Trophy emoji (🏆) on each card
- ✅ No vote buttons (archived, not votable)

**Grouping Logic:**

```typescript
// Group by date, sort by votes within group
winners.reduce((acc, winner) => {
  const date = winner.date;
  if (!acc[date]) acc[date] = [];
  acc[date].push(winner);
  return acc;
}, {});
```

**UX Decisions:**

- **Visual Distinction**: Gold/yellow theme vs blue/purple on homepage
- **Statistics**: Team achievements, not just individual winners
- **Date Grouping**: Context for "when" this happened
- **No Voting**: Clear that these are archived/final

---

### Status Page (Debug View)

**URL:** `http://localhost:3000/status`

**Purpose:** Internal debugging and data verification (not for end users)

**Shows:**

- Active entry count
- Winner entry count
- All entry count
- Full raw JSON of all entries

**Use Case:**

- Verify data consistency
- Debug filtering issues
- Check vote counts
- Confirm status changes

---

## File Structure

### Backend (Laravel + Statamic)

```
apero-tracker-backend/
├── app/
│   └── GraphQL/
│       └── Mutations/
│           ├── VoteForApero.php          # Vote increment
│           └── CreateAperoSuggestion.php # Create entry
├── config/
│   └── statamic/
│       ├── api.php                       # API config (unused)
│       └── graphql.php                   # GraphQL config + custom mutations
├── content/
│   └── collections/
│       └── apero_suggestions/            # Markdown files (data storage)
│           ├── swiss-wine-rebellion.md
│           ├── cheese-fondue-roulette.md
│           └── ...
├── database/
│   └── seeders/
│       └── AperoSeeder.php              # Sample data
├── resources/
│   └── blueprints/
│       └── collections/
│           └── apero_suggestions/
│               └── apero_suggestions.yaml # Field definitions
├── compose.yml                           # Docker services
└── .env                                  # Environment config
```

---

### Frontend (Nuxt 4)

```
apero-tracker-frontend/
├── components/
│   ├── AperoCard.vue                    # Suggestion card
│   ├── VoteButton.vue                   # Vote button with animation
│   ├── CategoryFilter.vue               # Category filter buttons
│   ├── WinnerCard.vue                   # Winner display card
│   └── SuggestionForm.vue               # Submission form
├── composables/
│   ├── useGraphQL.ts                    # GraphQL client (SSR-aware)
│   └── useAperos.ts                     # API methods (queries + mutations)
├── layouts/
│   └── default.vue                      # Main layout (navbar, footer)
├── pages/
│   ├── index.vue                        # Homepage (voting)
│   ├── suggest.vue                      # Suggestion form
│   ├── history.vue                      # Winners archive
│   ├── status.vue                       # Debug page
│   └── debug.vue                        # Another debug page
├── assets/
│   └── css/
│       └── main.css                     # Tailwind imports
├── nuxt.config.ts                       # Nuxt configuration
├── tailwind.config.ts                   # Tailwind configuration
├── Dockerfile                           # Frontend container
└── package.json                         # Dependencies
```

---

## Known Limitations

### 1. **No Authentication**

- **Impact:** Anyone can vote unlimited times
- **Workaround:** Internal tool, small team, trust-based
- **Fix:** Add Laravel Sanctum + vote tracking table

### 2. **Manual Winner Selection**

- **Impact:** Requires human intervention to mark winners
- **Workaround:** This is by design (flexibility)
- **Enhancement:** Add "Mark as Winner" button in UI (admin-only)

### 3. **No Vote History**

- **Impact:** Can't see who voted for what
- **Workaround:** Low stakes, not needed
- **Fix:** Create `votes` table with user_id + entry_id

### 4. **File-Based Storage Performance**

- **Impact:** Slower than database for large datasets (>1000 entries)
- **Workaround:** Archive old entries, this app won't reach scale
- **Fix:** Switch to database storage (Eloquent driver)

### 5. **No Real-Time Updates**

- **Impact:** Vote counts don't update until page refresh
- **Workaround:** Manual refresh
- **Fix:** Add WebSocket/Pusher/Laravel Echo for real-time

### 6. **Basic Search**

- **Impact:** Can't search suggestions by keyword
- **Workaround:** Use category filters
- **Fix:** Add search bar with Statamic search API

### 7. **Statamic Pro License Required for Production**

- **Impact:** $275 one-time cost for production deployment
- **Workaround:** Free for local development
- **Alternative:** Build custom Laravel backend (more work)

---

## Future Improvements

### Short-Term (Low Effort, High Impact)

1. **Add Search Bar**

   - Search by title/description
   - Use Statamic's built-in search

2. **Keyboard Shortcuts**

   - `V` = Vote for first entry
   - `N` = Next entry
   - `/` = Focus search

3. **Vote Confirmation Toast**

   - Small notification: "Voted for Swiss Wine Rebellion!"
   - Better feedback than just confetti

4. **Export Winners**
   - "Download as PDF" button on history page
   - Archive for team records

---

### Medium-Term (Moderate Effort)

1. **User Authentication**

   - Laravel Sanctum or Statamic Users
   - One vote per user per suggestion
   - Track who voted for what

2. **Admin Dashboard**

   - "Mark as Winner" button for admins
   - Bulk actions (archive multiple entries)
   - Analytics (most active voters, popular categories)

3. **Email Notifications**

   - Weekly digest: "New suggestions this week!"
   - Winner announcement: "Swiss Wine Rebellion won!"
   - Use Mailhog for testing (already in Docker setup)

4. **Comments/Reactions**
   - Add comment threads to suggestions
   - React with emoji (👍 ❤️ 😂)

---

### Long-Term (High Effort, High Value)

1. **Real-Time Voting**

   - WebSocket updates
   - See votes increment live
   - Laravel Echo + Pusher/Soketi

2. **Mobile App**

   - React Native or Flutter
   - Push notifications for new suggestions
   - Vote from anywhere

3. **Gamification**

   - Leaderboards (most suggestions, most votes received)
   - Badges/achievements
   - "Apéro Legend" status

4. **Integration with Calendar**

   - Auto-schedule winning apéro
   - Google Calendar invite
   - Slack/Teams notification

5. **Multi-Team Support**
   - Different organizations/teams
   - Separate voting instances
   - Admin panel per team

---

## Troubleshooting Guide

### Issue: Frontend shows empty data

**Symptoms:** Homepage loads but no suggestions appear

**Diagnosis:**

```bash
# Check backend has data
cd apero-tracker-backend
ls content/collections/apero_suggestions/*.md

# Test GraphQL directly
curl -X POST http://localhost/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "{ entries(collection: \"apero_suggestions\") { data { id title } } }"}'

# Check frontend status page
open http://localhost:3000/status
```

**Solutions:**

1. Clear Statamic cache: `./vendor/bin/sail artisan statamic:stache:clear`
2. Restart containers: `./vendor/bin/sail restart`
3. Re-seed data: `./vendor/bin/sail artisan db:seed --class=AperoSeeder`

---

### Issue: "Barista Battle Royale" not on homepage

**This is correct!** Winner entries are hidden from homepage and shown on `/history`.

**Verify:**

```bash
grep "suggestion_status" content/collections/apero_suggestions/barista-battle-royale.md
# Should show: suggestion_status: winner
```

---

### Issue: Vote button doesn't work

**Symptoms:** Click vote button, nothing happens

**Diagnosis:**

```javascript
// Open browser console (F12)
// Check for errors

// Test GraphQL mutation manually
fetch("http://localhost/graphql", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
    query: 'mutation { voteForApero(id: "ENTRY_ID_HERE") }',
  }),
})
  .then((r) => r.json())
  .then(console.log);
```

**Solutions:**

1. Check GraphQL mutation is registered in `config/statamic/graphql.php`
2. Clear Laravel cache: `./vendor/bin/sail artisan config:clear`
3. Verify entry ID exists: Check network tab in browser dev tools

---

### Issue: Suggest form shows CSRF error

**This should be fixed!** If still occurring:

**Diagnosis:**

```bash
# Check that REST endpoint is NOT being used
grep "api/suggest" apero-tracker-frontend/pages/suggest.vue
# Should NOT find any matches (we use GraphQL now)

# Verify GraphQL mutation works
curl -X POST http://localhost/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "mutation { createAperoSuggestion(title: \"Test\", description: \"Test\", category: \"drinks\", suggested_by: \"Test\") }"}'
```

**Solution:**

- Form should use GraphQL mutation, not REST POST
- Check `pages/suggest.vue` uses `mutate()` function

---

## Development Workflow

### Making Changes to Backend

```bash
cd apero-tracker-backend

# 1. Make code changes (e.g., edit VoteForApero.php)

# 2. Clear caches (always do this after changes)
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan statamic:stache:clear

# 3. Test change
curl -X POST http://localhost/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "mutation { voteForApero(id: \"ENTRY_ID\") }"}'

# 4. If needed, restart Laravel container
./vendor/bin/sail restart laravel.test
```

---

### Making Changes to Frontend

```bash
cd apero-tracker-frontend

# 1. Make code changes (e.g., edit components/AperoCard.vue)

# 2. Hot reload should work automatically!
# Watch the terminal for compilation success

# 3. If hot reload doesn't work:
# Restart Nuxt container
cd ../apero-tracker-backend
./vendor/bin/sail restart nuxt

# 4. If still broken:
# Rebuild Nuxt container
./vendor/bin/sail build --no-cache nuxt
./vendor/bin/sail up -d nuxt
```

---

### Adding New GraphQL Mutation

**Example:** Add "Archive Suggestion" mutation

```bash
# 1. Create mutation class
nano app/GraphQL/Mutations/ArchiveAperoSuggestion.php
```

```php
<?php
namespace App\GraphQL\Mutations;

use Statamic\Facades\Entry;
use Rebing\GraphQL\Support\Mutation;
use GraphQL\Type\Definition\Type;

class ArchiveAperoSuggestion extends Mutation
{
    protected $attributes = [
        'name' => 'archiveAperoSuggestion',
        'description' => 'Archive a suggestion'
    ];

    public function type(): Type
    {
        return Type::nonNull(Type::listOf(Type::string()));
    }

    public function args(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'Entry ID to archive',
            ],
        ];
    }

    public function resolve($root, array $args)
    {
        $entry = Entry::find($args['id']);

        if (!$entry) {
            throw new \Exception('Entry not found');
        }

        $entry->set('suggestion_status', 'archived');
        $entry->save();

        return [$entry->id(), $entry->get('title'), 'archived'];
    }
}
```

```bash
# 2. Register mutation in config
nano config/statamic/graphql.php
```

```php
'mutations' => [
    'voteForApero' => \App\GraphQL\Mutations\VoteForApero::class,
    'createAperoSuggestion' => \App\GraphQL\Mutations\CreateAperoSuggestion::class,
    'archiveAperoSuggestion' => \App\GraphQL\Mutations\ArchiveAperoSuggestion::class, // NEW
],
```

```bash
# 3. Clear caches
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan cache:clear

# 4. Test
curl -X POST http://localhost/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "mutation { archiveAperoSuggestion(id: \"ENTRY_ID\") }"}'
```

---

## Deployment Considerations

### For Production Deployment:

1. **Statamic Pro License**

   - Purchase: $275 one-time
   - Add to `.env`: `STATAMIC_LICENSE_KEY=your-key-here`

2. **Database Migration**

   - File-based storage is fine for <1000 entries
   - For scale: Switch to Eloquent driver

3. **Authentication**

   - Add Laravel Sanctum or Statamic Users
   - Protect mutation endpoints
   - Rate limiting on voting

4. **CDN for Assets**

   - Move images to S3/Cloudflare R2
   - Use CDN for static assets

5. **Environment Variables**

   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - Secure `APP_KEY`

6. **Docker in Production**

   - Use production Dockerfiles (multi-stage builds)
   - Don't bind-mount volumes (copy files instead)
   - Use proper secrets management

7. **Monitoring**
   - Laravel Telescope for debugging
   - Sentry for error tracking
   - Uptime monitoring (Pingdom, UptimeRobot)

---

## Conclusion

**Apéro Tracker** is a modern, fun, and practical voting application built with:

- **Headless CMS Architecture**: Statamic for flexible content management
- **GraphQL-First API**: Clean, type-safe communication
- **SSR for Performance**: Fast first paint, better SEO
- **Trust-Based Simplicity**: No auth complexity for internal tools
- **Developer-Friendly**: Docker, hot reload, clear separation of concerns

**Best Used For:**

- Small to medium teams (5-100 people)
- Internal tools where trust is high
- Rapid prototyping of voting/polling systems
- Learning Statamic/GraphQL/Nuxt 4

**Not Ideal For:**

- Public-facing applications (no auth)
- High-scale systems (file-based storage)
- Real-time requirements (no WebSockets)

---

**Questions or Issues?**

- Check Docker Guide: `DOCKER-GUIDE.md`
- Review Project Progress: `PROJECT-PROGRESS.md`
- Check logs: `./vendor/bin/sail logs laravel.test` or `./vendor/bin/sail logs nuxt`

**Maintained By:** Engineering Team
**Last Updated:** January 15, 2026
