<?php

namespace App\Repositories\Contracts;

interface CustomerRepositoryInterface extends BaseRepositoryInterface
{
    public function search(string $keyword);
    public function findByCustomerCode(string $code);
}