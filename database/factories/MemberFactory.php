<?php

namespace Database\Factories;

use App\Models\Famille;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\Ville;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lastname'    => fake()->lastName(),
            'firstname'   => fake()->firstName(),
            'phone'       => fake()->numerify('06########'),
            'status'      => Member::STATUS_APPROVED,
            'ville_id'    => Ville::factory(),
            'famille_id'  => Famille::factory(),
            'category_id' => MemberCategory::factory(),
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => Member::STATUS_PENDING]);
    }

    public function withCategory(MemberCategory $category): static
    {
        return $this->state(['category_id' => $category->id]);
    }
}
