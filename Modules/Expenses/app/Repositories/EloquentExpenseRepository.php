<?php

namespace Modules\Expenses\Repositories;

use Modules\Expenses\Models\Expense;
use Illuminate\Support\Collection;

class EloquentExpenseRepository implements ExpenseRepositoryInterface
{
    public function all(array $filters = []): Collection
    {
        $query = Expense::query();

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('expense_date', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('expense_date', '<=', $filters['to']);
        }

        return $query->orderBy('expense_date', 'desc')->get();
    }

    public function find(string $id): ?Expense
    {
        return Expense::find($id);
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }

    public function update(string $id, array $data): ?Expense
    {
        $expense = $this->find($id);
        if (!$expense) {
            return null;
        }
        $expense->fill($data);
        $expense->save();
        return $expense;
    }

    public function delete(string $id): bool
    {
        $expense = $this->find($id);
        if (!$expense) {
            return false;
        }
        return (bool) $expense->delete();
    }
}
