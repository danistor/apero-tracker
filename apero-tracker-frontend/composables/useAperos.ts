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
  const { query, mutate } = useGraphQL();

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

    const result = await query<AperosResponse>(GET_APEROS);
    // Filter only active entries
    return result.entries.data.filter((entry) => entry.suggestion_status.value === 'active');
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

    const result = await query<AperosResponse>(GET_BY_CATEGORY);
    // Filter by category and active status on client side
    return result.entries.data.filter(
      (entry) => entry.category.value === category && entry.suggestion_status.value === 'active'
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

    const result = await query<AperosResponse>(GET_TOP, { limit });
    // Filter only active entries
    return result.entries.data.filter((entry) => entry.suggestion_status.value === 'active');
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

    const result = await query<AperosResponse>(GET_WINNERS);
    // Filter only winner entries
    return result.entries.data.filter((entry) => entry.suggestion_status.value === 'winner');
  };

  /**
   * Vote for an apero suggestion using GraphQL mutation
   * @param id - Entry ID to vote for
   * @returns Promise with updated vote data
   */
  const voteForApero = async (id: string): Promise<{ id: string; title: string; votes: number }> => {
    const VOTE_MUTATION = `
      mutation VoteForApero($id: String!) {
        voteForApero(id: $id)
      }
    `;

    try {
      const result = await mutate<{ voteForApero: [string, string, string] }>(
        VOTE_MUTATION,
        { id }
      );

      // Parse the array response [id, title, votes]
      const [entryId, title, votesStr] = result.voteForApero;

      return {
        id: entryId,
        title,
        votes: parseInt(votesStr, 10),
      };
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
