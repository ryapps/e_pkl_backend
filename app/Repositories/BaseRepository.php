<?php

namespace App\Repositories;

use App\Interfaces\BaseInterface;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseInterface
{
    /** 
     * Handle model initialization
     * 
     * @var Model $model
     */

    public Model $model;

    /**
     * 
     * @return mixed
     */
    public function get(): mixed
    {
        return $this->model->query()->get();
    }

    /**
     * 
     * @param array $data
     * 
     * @return mixed
     */
    public function store(array $data): mixed
    {
        return $this->model->query()->create($data);
    }

    /**
     * 
     * @param mixed $id
     * @param array $data
     * 
     * @return mixed
     */
    public function update(mixed $id, array $data): mixed
    {
        return $this->show($id)->update($data);
    }

    /**
     * 
     * @param $id
     * 
     * @return mixed
     */
    public function show(mixed $id): mixed
    {
        return $this->model->query()->find($id);
    }

    /**
     * 
     * @param mixed $id
     * 
     * @return mixed
     */
    public function delete(mixed $id): mixed
    {
        $data = $this->show($id);
        return $data->delete();
    }
}
