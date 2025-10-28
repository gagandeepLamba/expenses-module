<?php

namespace Modules\Expenses\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Expenses\Http\Requests\StoreExpenseRequest;
use Modules\Expenses\Http\Requests\UpdateExpenseRequest;
use Modules\Expenses\Http\Resources\ExpenseResource;
use Modules\Expenses\Http\Resources\ExpenseCollection;
use Modules\Expenses\Services\ExpenseService;

/**
 * @group Expense Management
 *
 * APIs for managing expenses
 */
class ExpensesController extends Controller
{
    public function __construct(private ExpenseService $service) {}

    /**
     * Get all expenses
     *
     * Retrieve a paginated list of all expenses with optional filters.
     *
     * @queryParam category string Optional category filter. Example: travel
     * @queryParam start_date date Optional start date for filter (YYYY-MM-DD). Example: 2025-01-01
     * @queryParam end_date date Optional end date for filter (YYYY-MM-DD). Example: 2025-12-31
     *
     * @response 200 {
     *  "data": [
     *    {
     *      "id": "uuid",
     *      "title": "Team Lunch",
     *      "amount": 250.00,
     *      "category": "food",
     *      "expense_date": "2025-10-25",
     *      "notes": "Client meeting"
     *    }
     *  ]
     * }
     */
    public function index(Request $request)
    {
        $filters = request()->only(['category','from','to']);
        $expenses = $this->service->list($filters);

        return response()->json(new ExpenseCollection($expenses), Response::HTTP_OK);
    }

    /**
     * Create a new expense
     *
     * @bodyParam title string required The title of the expense. Example: Flight to Dubai
     * @bodyParam amount decimal required The amount of the expense. Example: 450.50
     * @bodyParam category string required The category (enum). Example: travel
     * @bodyParam expense_date date required The date of the expense. Example: 2025-10-26
     * @bodyParam notes string optional Any notes about the expense. Example: Business trip
     *
     * @response 201 {
     *
     *      "id": "uuid",
     *      "title": "Flight to Dubai",
     *      "amount": 450.50,
     *      "category": "travel",
     *      "expense_date": "2025-10-26",
     *      "notes": "Business trip"
     *
     * }
     */
    public function store(StoreExpenseRequest $request)
    {
        $expense = $this->service->create($request->validated());

        return response()->json(new ExpenseResource($expense), Response::HTTP_CREATED);
    }

    /**
     * Show an expense
     *
     * @urlParam id string required The UUID of the expense. Example: 550e8400-e29b-41d4-a716-446655440000
     */
    public function show(string $id)
    {
        $expense = $this->service->find($id);
        if (!$expense) {
            return response()->json(['message' => 'Not Found'], Response::HTTP_NOT_FOUND);
        }
        return response()->json(new ExpenseResource($expense), Response::HTTP_OK);
    }

    /**
     * Update an expense
     *
     * @urlParam id string required Expense UUID.
     * @bodyParam title string optional
     * @bodyParam amount decimal optional
     * @bodyParam category string optional
     * @bodyParam expense_date date optional
     * @bodyParam notes string optional
     *
     * @response 200 {
     *  "data": {
     *      "id": "uuid",
     *      "title": "Updated Title",
     *      "amount": 500.00,
     *      "category": "travel"
     *  }
     * }
     */
    public function update(UpdateExpenseRequest $request, string $id)
    {
        $expense = $this->service->update($id, $request->validated());
        if (!$expense) {
            return response()->json(['message' => 'Not Found'], Response::HTTP_NOT_FOUND);
        }
        return response()->json(new ExpenseResource($expense), Response::HTTP_OK);
    }

    /**
     * Delete an expense
     *
     * @urlParam id string required Expense UUID.
     * @response 204 {}
     */
    public function destroy(string $id)
    {
        $deleted = $this->service->delete($id);
        if (!$deleted) {
            return response()->json(['message' => 'Not Found'], Response::HTTP_NOT_FOUND);
        }
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
