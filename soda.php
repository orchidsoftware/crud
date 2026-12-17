<?php

declare(strict_types=1);

use Cosmira\Soda\Config\RuleCatalog;
use Cosmira\Soda\Config\Soda;
use Cosmira\Soda\Contracts\Check;
use Cosmira\Soda\Rules\Architecture\NoDependencyCycles;
use Cosmira\Soda\Rules\Complexity\MaxReturnStatements;
use Cosmira\Soda\Rules\Complexity\NoRedundantRethrow;
use Cosmira\Soda\Rules\Complexity\NoRepeatedStringLiterals;
use Cosmira\Soda\Rules\Documentation\MultilineConstantPhpDoc;
use Cosmira\Soda\Rules\Structure\MaxLineLength;
use Cosmira\Soda\Rules\Structure\MaxPublicMethods;
use Cosmira\Soda\Rules\Usage\NoUnusedParameters;
use Orchid\Crud\Resource;

$rules = collect(RuleCatalog::standard())->keyBy(fn (Check $rule) => $rule::class);

return Soda::configure()
    ->withPaths([__DIR__.'/src'])
    ->with([
        ...$rules->all(),
        NoDependencyCycles::class => new NoDependencyCycles(modules: ['Orchid']),
        MaxLineLength::class      => new MaxLineLength(110),
        // Resource exposes hooks for subclasses, including parameters unused by the defaults.
        MaxPublicMethods::class => (new MaxPublicMethods(20))->exclude([__DIR__.'/src/Resource.php']),
        NoUnusedParameters::class => new NoUnusedParameters(contracts: [
            Resource::class.'::rules',
            Resource::class.'::modelQuery',
            Resource::class.'::paginationQuery',
        ]),
        NoRepeatedStringLiterals::class => new NoRepeatedStringLiterals(ignoredStrings: ['platform.resource.list']),
        new MaxReturnStatements(4),
        new NoRedundantRethrow(),
        new MultilineConstantPhpDoc(['public', 'protected', 'private']),
    ]);
