<?php

namespace Orchid\Crud\Filters;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\CheckBox;

class WithTrashed extends Filter
{
    /**
     * @var array
     */
    public $parameters = [
        'withTrashed',
    ];

    public function name(): string
    {
        return 'Deleted entries';
    }

    public function run(Builder $builder): Builder
    {
        // @phpstan-ignore method.notFound (SoftDeletes supplies this builder macro.)
        return $builder->onlyTrashed();
    }

    /**
     * @return Field[]
     */
    public function display(): array
    {
        return [
            CheckBox::make('withTrashed')
                ->value($this->request->boolean('withTrashed'))
                ->placeholder(__('Show deleted entries')),
        ];
    }
}
