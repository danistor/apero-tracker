const { GraphQLClient } = require('graphql-request');

const endpoint = process.argv[2] || 'http://laravel.test/graphql';
const client = new GraphQLClient(endpoint);

const query = `
  query {
    entries(collection: "apero_suggestions") {
      data {
        id
        title
        ... on Entry_AperoSuggestions_AperoSuggestions {
          votes
          status
        }
      }
    }
  }
`;

console.log('Testing GraphQL endpoint:', endpoint);

client.request(query)
  .then(data => {
    console.log('✓ Success!', data.entries.data.length, 'entries found');
    console.log('✓ Sample entry:', data.entries.data[0].title, '-', data.entries.data[0].votes, 'votes');
    process.exit(0);
  })
  .catch(error => {
    console.error('✗ Error:', error.message);
    if (error.response) console.error('Response:', error.response.errors);
    process.exit(1);
  });
