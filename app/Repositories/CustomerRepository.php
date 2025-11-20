<?php
    
namespace App\Repositories;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{
    public function __construct(Customer $model)
    {
        parent::__construct($model);
    }

    public function search(string $keyword)
    {
        return $this->model
            ->where('name', 'like', "%{$keyword}%")
            ->orWhere('customer_code', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('phone', 'like', "%{$keyword}%")
            ->paginate(15);
    }

    public function findByCustomerCode(string $code)
    {
        return $this->model->where('customer_code', $code)->first();
    }
}