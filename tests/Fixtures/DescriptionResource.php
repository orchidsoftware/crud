<?php

namespace Orchid\Crud\Tests\Fixtures;

class DescriptionResource extends PostResource
{
    public static function description(): ?string
    {
        return 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.';
    }
}
