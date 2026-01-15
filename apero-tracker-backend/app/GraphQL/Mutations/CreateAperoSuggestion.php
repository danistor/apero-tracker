<?php

namespace App\GraphQL\Mutations;

use Statamic\Facades\Entry;
use Rebing\GraphQL\Support\Mutation;
use GraphQL\Type\Definition\Type;
use Illuminate\Support\Str;

class CreateAperoSuggestion extends Mutation
{
    protected $attributes = [
        'name' => 'createAperoSuggestion',
        'description' => 'Create a new apero suggestion'
    ];

    public function type(): Type
    {
        return Type::nonNull(Type::listOf(Type::string()));
    }

    public function args(): array
    {
        return [
            'title' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The suggestion title',
            ],
            'description' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The suggestion description',
            ],
            'category' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The category (drinks, snacks, theme, combo)',
            ],
            'suggested_by' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'Who suggested this',
            ],
            'fun_fact' => [
                'type' => Type::string(),
                'description' => 'Optional fun fact',
            ],
        ];
    }

    public function resolve($root, array $args)
    {
        // Create new entry
        $entry = Entry::make()
            ->collection('apero_suggestions')
            ->slug(Str::slug($args['title']))
            ->data([
                'title' => $args['title'],
                'description' => $args['description'],
                'category' => $args['category'],
                'votes' => 0,
                'suggestion_status' => 'active',
                'suggested_by' => $args['suggested_by'],
                'fun_fact' => $args['fun_fact'] ?? null,
                'date' => now()->toDateTimeString(),
            ]);

        $entry->save();

        // Return the created entry data
        return [
            'id' => $entry->id(),
            'title' => $entry->get('title'),
            'status' => 'success',
        ];
    }
}
