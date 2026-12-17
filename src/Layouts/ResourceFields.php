<?php

namespace Orchid\Crud\Layouts;

use Orchid\Screen\Builder;
use Orchid\Screen\Contracts\Fieldable;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Repository;

class ResourceFields extends Rows
{
    /**
     * Request key containing the editable model attributes.
     */
    public const PREFIX = 'model';

    /**
     * ResourceFields constructor.
     *
     * @param Fieldable[] $fields
     */
    public function __construct(
        private readonly array $fields,
    )
    {
    }

    /**
     * Get the fields elements to be displayed.
     *
     * @return Fieldable[]
     */
    protected function fields(): array
    {
        return $this->fields;
    }

    /**
     * @throws \Throwable
     *
     * @return \Illuminate\View\View
     */
    public function build(Repository $repository)
    {
        $form = new Builder($this->fields(), $repository);

        return view($this->template, [
            'form'  => $form->setPrefix(self::PREFIX)->generateForm(),
            'title' => $this->title,
        ]);
    }
}
