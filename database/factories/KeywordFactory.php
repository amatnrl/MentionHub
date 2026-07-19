<?php

namespace Database\Factories;

use App\Models\Keyword;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Keyword>
 */
class KeywordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'term' => '@'.fake()->unique()->userName(),
            'match_type' => Keyword::MATCH_CONTAINS,
            'is_mention' => true,
            'context_before' => 3,
            'case_sensitive' => false,
            'is_active' => true,
        ];
    }

    public function mention(): static
    {
        return $this->state(fn () => [
            'term' => '@'.fake()->unique()->userName(),
            'is_mention' => true,
            'match_type' => Keyword::MATCH_CONTAINS,
        ]);
    }

    public function freeText(): static
    {
        return $this->state(fn () => [
            'term' => fake()->word(),
            'is_mention' => false,
            'match_type' => Keyword::MATCH_CONTAINS,
        ]);
    }

    public function withAutoReply(?string $tag = null, ?string $text = null): static
    {
        return $this->state(fn () => [
            'auto_reply_tag' => $tag,
            'auto_reply_text' => $text ?? 'siap wait om',
        ]);
    }
}
