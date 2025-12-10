<?php
namespace App\Repositories\Eloquent;

use App\Models\LoanDetail;
use App\Repositories\LoanRepositoryInterface;

class LoanRepository implements LoanRepositoryInterface
{
    protected $model;
    public function __construct(LoanDetail $model) { $this->model = $model; }

    public function all() { return $this->model->orderBy('clientid')->get(); }
    public function find($id) { return $this->model->find($id); }
    public function create(array $data) { return $this->model->create($data); }
}