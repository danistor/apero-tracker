export interface AperoSuggestion {
  id: string;
  title: string;
  description: string;
  category: {
    value: string;
    label: string;
  };
  votes: number;
  status: string;
  suggested_by: string;
  fun_fact?: string;
  date: string;
  image?: {
    url: string;
    alt: string;
  };
}

export interface AperosResponse {
  entries: {
    data: AperoSuggestion[];
  };
}

export const useAperos = () => {
  const { query } = useGraphQL();
  const config = useRuntimeConfig();

  /**
   * Get all active apero suggestions
   * @returns Promise with array of active suggestions
   */
  const getAllAperos = async (): Promise<AperoSuggestion[]> => {
    const GET_APEROS = `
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
              status
              suggested_by
              fun_fact
              date
            }
          }
        }
      }
    `;

    const result = await query<AperosResponse>(GET_APEROS);
    // Filter active entries on client side
    return result.entries.data.filter((entry) => entry.status === 'active');
  };

  /**
   * Get apero suggestions by category
   * @param category - Category to filter by (drinks, snacks, theme, combo)
   * @returns Promise with array of filtered suggestions
   */
  const getAperosByCategory = async (category: string): Promise<AperoSuggestion[]> => {
    const GET_BY_CATEGORY = `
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
              status
              suggested_by
              fun_fact
              date
            }
          }
        }
      }
    `;

    const result = await query<AperosResponse>(GET_BY_CATEGORY);
    // Filter by category and status on client side
    return result.entries.data.filter(
      (entry) => entry.category.value === category && entry.status === 'active'
    );
  };

  /**
   * Get top voted apero suggestions
   * @param limit - Number of results to return (default: 5)
   * @returns Promise with array of top suggestions
   */
  const getTopAperos = async (limit: number = 5): Promise<AperoSuggestion[]> => {
    const GET_TOP = `
      query($limit: Int!) {
        entries(
          collection: "apero_suggestions",
          sort: "votes desc",
          limit: $limit
        ) {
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
              status
              suggested_by
              fun_fact
              date
            }
          }
        }
      }
    `;

    const result = await query<AperosResponse>(GET_TOP, { limit });
    return result.entries.data;
  };

  /**
   * Get past winner suggestions
   * @returns Promise with array of winner suggestions
   */
  const getWinners = async (): Promise<AperoSuggestion[]> => {
    const GET_WINNERS = `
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
              status
              suggested_by
              fun_fact
              date
            }
          }
        }
      }
    `;

    const result = await query<AperosResponse>(GET_WINNERS);
    // Filter winners on client side
    return result.entries.data.filter((entry) => entry.status === 'winner');
  };

  /**
   * Vote for an apero suggestion
   * Note: Uses REST API endpoint since Statamic doesn't support GraphQL mutations
   * @param id - Entry ID to vote for
   * @returns Promise with updated vote data
   */
  const voteForApero = async (id: string): Promise<{ success: boolean; data: any }> => {
    try {
      const response = await $fetch<{ success: boolean; data: any }>(
        `${config.public.apiUrl}/api/vote/${id}`,
        {
          method: 'POST',
        }
      );
      return response;
    } catch (error) {
      console.error('Voting Error:', error);
      throw error;
    }
  };

  return {
    getAllAperos,
    getAperosByCategory,
    getTopAperos,
    getWinners,
    voteForApero,
  };
};
