import { GraphQLClient } from 'graphql-request';

export const useGraphQL = () => {
  const config = useRuntimeConfig();

  // Use different endpoints for SSR (server) vs Client (browser)
  // SSR: Use Docker service name (laravel.test) for container-to-container communication
  // Client: Use localhost for browser requests
  const endpoint = process.server
    ? config.serverGraphqlEndpoint
    : config.public.graphqlEndpoint;

  // Create GraphQL client with backend endpoint
  const client = new GraphQLClient(endpoint, {
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    },
  });

  /**
   * Execute a GraphQL query
   * @param query - GraphQL query string
   * @param variables - Optional query variables
   * @returns Promise with query result
   */
  const query = async <T = any>(query: string, variables?: any): Promise<T> => {
    try {
      const result = await client.request<T>(query, variables);
      return result;
    } catch (error) {
      console.error('GraphQL Error:', error);
      throw error;
    }
  };

  /**
   * Execute a GraphQL mutation
   * Note: Statamic doesn't support mutations by default,
   * so we'll use REST API for voting
   * @param mutation - GraphQL mutation string
   * @param variables - Optional mutation variables
   * @returns Promise with mutation result
   */
  const mutate = async <T = any>(mutation: string, variables?: any): Promise<T> => {
    try {
      const result = await client.request<T>(mutation, variables);
      return result;
    } catch (error) {
      console.error('GraphQL Mutation Error:', error);
      throw error;
    }
  };

  return {
    query,
    mutate,
    client,
  };
};
