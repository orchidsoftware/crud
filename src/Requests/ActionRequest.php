<?php

namespace Orchid\Crud\Requests;

use Closure;
use Illuminate\Support\Collection;
use Orchid\Crud\ResourceRequest;

class ActionRequest extends ResourceRequest
{
    /**
     * @return array
     */
    public function rules()
    {
        return  [
            '_action' => 'required',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @return void
     */
    public function withValidator()
    {
    }

    public function models(
        mixed $key = null,
        mixed $modelClass = null,
        ?Closure $callback = null
    ): Collection
    {
        if ($key !== null) {
            return parent::models($key, $modelClass, $callback);
        }

        $models = collect();

        if ($this->has('_models')) {
            $models = $this->getModelQuery()->findMany(
                $this->get('_models')
            );
        }

        $current = $this->findModel();

        if ($current !== null) {
            $models->push($current);
        }

        return $models;
    }
}
