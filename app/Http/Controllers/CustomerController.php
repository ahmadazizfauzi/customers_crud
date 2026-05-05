<?php
namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // GET /api/customers
    public function index(Request $request)
    {
        try {
            $limit = $request->query('limit');  
            $page  = $request->query('page', 1); 

            $query = Customer::orderBy('id', 'asc');

            if ($limit) {
                // With pagination
                $customers = $query->paginate($limit, ['*'], 'page', $page);

                // Add sequence number (seq) to each item based on page offset
                $start = ((int) $page - 1) * (int) $limit;
                $customers->getCollection()->transform(function ($item, $i) use ($start) {
                    // seq is the display index (1-based)
                    $item->seq = $start + $i + 1;
                    return $item;
                });
            } else {
                // Without pagination - get all data
                $customers = $query->get();

                $customers->transform(function ($item, $i) {
                    $item->seq = $i + 1;
                    return $item;
                });
            }

            return ApiResponse::success($customers, 'Customers data retrieved successfully', ApiResponse::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred on the server', ApiResponse::HTTP_SERVER_ERROR, $e->getMessage());
        }
    }

    // POST /api/customers
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'email'        => 'required|email|unique:customers,email',
                'phone_number' => 'required|string|max:20',
                'address'      => 'nullable|string|max:500',
            ]);

            // Find empty ID (gap) from deleted data
            $maxId = Customer::max('id') ?? 0;
            $gapId = null;

            for ($i = 1; $i <= $maxId; $i++) {
                if (! Customer::where('id', $i)->exists()) {
                    $gapId = $i;
                    break;
                }
            }

            if ($gapId) {
                $validated['id'] = $gapId;
                $customer        = Customer::forceCreate($validated);
            } else {
                $customer = Customer::create($validated);
            }

            return ApiResponse::created($customer, 'Customer added successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errors        = $e->errors();
            $errorMessages = [];
            foreach ($errors as $field => $messages) {
                $errorMessages[] = implode(', ', $messages);
            }
            $message = implode('\n', $errorMessages);

            return ApiResponse::validation($e->errors(), $message, ApiResponse::HTTP_UNPROCESSABLE);
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred on the server', ApiResponse::HTTP_SERVER_ERROR, $e->getMessage());
        }
    }

    // GET /api/customers/{id} 
    public function show(int $id)
    {
        try {
            $customer = Customer::findOrFail($id);

            return ApiResponse::success($customer, 'Customer data retrieved successfully', ApiResponse::HTTP_OK);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponse::notFound('Customer not found');
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred on the server', ApiResponse::HTTP_SERVER_ERROR, $e->getMessage());
        }
    }

    // PUT /api/customers/{id} 
    public function update(Request $request, int $id)
    {
        try {
            $customer = Customer::findOrFail($id);

            $validated = $request->validate([
                'name'         => 'sometimes|required|string|max:255',
                'email'        => 'sometimes|required|email|unique:customers,email,' . $id,
                'phone_number' => 'sometimes|required|string|max:20',
                'address'      => 'sometimes|nullable|string|max:500',
            ]);

            $customer->update($validated);

            return ApiResponse::success($customer, 'Customer updated successfully', ApiResponse::HTTP_OK);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponse::notFound('Customer not found');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Format error messages into a readable string
            $errors        = $e->errors();
            $errorMessages = [];
            foreach ($errors as $field => $messages) {
                $errorMessages[] = implode(', ', $messages);
            }
            $message = implode('\n', $errorMessages);

            return ApiResponse::validation($e->errors(), $message, ApiResponse::HTTP_UNPROCESSABLE);
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred on the server', ApiResponse::HTTP_SERVER_ERROR, $e->getMessage());
        }
    }

    // DELETE /api/customers/{id}
    public function destroy(int $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $customer->delete();

            return ApiResponse::success(null, 'Customer deleted successfully', ApiResponse::HTTP_OK);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponse::notFound('Customer not found');
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred on the server', ApiResponse::HTTP_SERVER_ERROR, $e->getMessage());
        }
    }
}
