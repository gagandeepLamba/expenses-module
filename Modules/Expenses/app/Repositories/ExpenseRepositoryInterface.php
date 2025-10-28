<?php

namespace Modules\Expenses\Repositories;

use Modules\Expenses\Models\Expense;
use Illuminate\Support\Collection;

interface ExpenseRepositoryInterface
{
    public function all(array $filters = []): Collection;
    public function find(string $id): ? Expense;
    public function create(array $data): Expense;
    public function update(string $id, array $data): ?Expense;
    public function delete(string $id): bool;
}
