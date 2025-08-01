<?php
namespace App\Services;

use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryService {
    protected $CategoryRepository;

    public function __construct(CategoryRepositoryInterface $CategoryRepository) {
        $this->CategoryRepository = $CategoryRepository;
    }

    public function getAll() {
        return $this->CategoryRepository->all();
    }

    public function getById($id) {
        return $this->CategoryRepository->find($id);
    }

    public function create(array $data) {
        return $this->CategoryRepository->create($data);
    }

    public function update($id, array $data) {
        return $this->CategoryRepository->update($id, $data);
    }

    public function delete($id) {
        return $this->CategoryRepository->delete($id);
    }
}
