<?php

namespace App\Repositories\Interfaces;

interface EmployeeRepositoryInterface
{
    public function getAll($search = null);

    public function getById($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}
