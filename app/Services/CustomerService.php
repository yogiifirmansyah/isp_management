<?php

namespace App\Services;

use App\Repositories\Contracts\CustomerRepositoryInterface;
use Illuminate\Support\Facades\Validator;

class CustomerService
{
    protected $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function getAllCustomers()
    {
        return $this->customerRepository->paginate(15, ['*'], ['createdBy']);
    }

    public function searchCustomers(string $keyword)
    {
        return $this->customerRepository->search($keyword);
    }

    public function getCustomerById($id)
    {
        return $this->customerRepository->find($id, ['*'], ['createdBy', 'tickets']);
    }

    public function createCustomer(array $data)
    {
        $validator = $this->validateCustomerData($data);
        
        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        $data['created_by'] = auth()->id();
        return $this->customerRepository->create($data);
    }

    public function updateCustomer($id, array $data)
    {
        $validator = $this->validateCustomerData($data, $id);
        
        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        return $this->customerRepository->update($id, $data);
    }

    public function deleteCustomer($id)
    {
        return $this->customerRepository->delete($id);
    }

    private function validateCustomerData(array $data, $id = null)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'service_package' => 'required|string|max:255',
            'status' => 'sometimes|in:active,inactive,suspended'
        ];

        return Validator::make($data, $rules);
    }
}