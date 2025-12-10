<?php
namespace App\Repositories;

interface LoanRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
}