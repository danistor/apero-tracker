<?php

namespace App\GraphQL\Mutations;

use Statamic\Facades\Entry;
use Rebing\GraphQL\Support\Mutation;
use GraphQL\Type\Definition\Type;

class VoteForApero extends Mutation
{
    protected $attributes = [
        'name' => 'voteForApero',
        'description' => 'Vote for an apero suggestion by incrementing its vote count'
    ];

    public function type(): Type
    {
        return Type::nonNull(Type::listOf(Type::string()));
    }

    public function args(): array
    {
        return [
            'id' => [
                'name' => 'id',
                'type' => Type::nonNull(Type::string()),
                'description' => 'The ID of the apero suggestion entry',
                'rules' => ['required', 'string']
            ],
        ];
    }

    public function resolve($root, array $args)
    {
        $entryId = $args['id'];

        // Find the entry
        $entry = Entry::find($entryId);

        if (!$entry) {
            throw new \Exception("Apero suggestion with ID {$entryId} not found");
        }

        // Increment votes
        $currentVotes = (int) $entry->get('votes', 0);
        $newVotes = $currentVotes + 1;
        $entry->set('votes', $newVotes);
        $entry->save();

        // Return data in a simple format
        return [
            'id' => $entry->id(),
            'title' => $entry->get('title'),
            'votes' => $newVotes,
        ];
    }
}
