<?php

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('category model generates uuid and has fillable fields', function () {
    $category = Category::create([
        'name' => 'Sedan',
        'description' => 'Mobil mewah dan nyaman',
    ]);

    expect($category->id)->toBeString()
        ->and(strlen($category->id))->toBe(36)
        ->and($category->name)->toBe('Sedan')
        ->and($category->description)->toBe('Mobil mewah dan nyaman');
});

test('category seeder seeds at least 3 categories', function () {
    $this->seed(CategorySeeder::class);

    expect(Category::count())->toBeGreaterThanOrEqual(3);
});

test('categories index route renders inertia categories/Index component with categories prop', function () {
    Category::create([
        'name' => 'SUV',
        'description' => 'Sport Utility Vehicle',
    ]);

    $response = $this->get(route('categories.index'));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('categories/Index')
        ->has('categories', 1)
        ->where('categories.0.name', 'SUV')
        ->where('categories.0.description', 'Sport Utility Vehicle')
    );
});
