<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Expense;

class CreateExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_list_expense()
    {
        $payload = [
            'title' => 'Business Lunch',
            'amount' => 40.50,
            'category' => 'food',
            'expense_date' => '2025-10-20',
            'notes' => 'Client meeting',
        ];

        $this->postJson('/api/expenses', $payload)
             ->assertStatus(201)
             ->assertJsonPath('data.title', 'Business Lunch');

        $this->getJson('/api/expenses')
             ->assertStatus(200)
             ->assertJsonStructure(['data' => [['id','title','amount','category','expense_date','notes']]]);

        $this->assertDatabaseHas('expenses', [
            'title' => 'Business Lunch',
            'category' => 'food',
        ]);
    }
}

