<?php

namespace Orchid\Crud;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;
use Orchid\Filters\Filterable;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Facades\Dashboard;

class Arbitrator
{
    /**
     * The registered resource names.
     *
     * @var Collection
     */
    protected $resources;

    /**
     * Arbitrator constructor.
     */
    public function __construct()
    {
        $this->resources = collect();
    }

    /**
     * Register the given resources.
     *
     * @param (class-string<Resource>|Resource)[] $resources
     */
    public function resources(array $resources): Arbitrator
    {
        $this->resources = $this->resources
            ->merge($resources)
            ->map(function (Resource|string $resource) {
                return is_string($resource) ? app($resource) : $resource;
            })
            ->map(function (Resource $resource) {
                return $this->checkResource($resource);
            });

        return $this;
    }

    public function checkResource(Resource $resource): Resource
    {
        $isEloquent = is_subclass_of($resource::$model, Model::class);

        abort_unless($isEloquent, 501, sprintf(
            'The resource "%s" must specify the Eloquent class to generate.', $resource::class
        ));

        $exist = collect(trait_uses_recursive($resource::$model))->has([
            Filterable::class,
        ]);

        abort_unless($exist, 501, sprintf(
            'The model "%s" must have the required orchid/platform traits.', $resource::$model
        ));

        return $resource;
    }

    /**
     * Registers all the resources
     */
    public function boot(): void
    {
        $this->resources
            ->sort(function (Resource $left, Resource $right) {
                return ($left::sort() <=> $right::sort()) ?: strnatcmp($left::label(), $right::label());
            })
            ->values()
            ->each(function (Resource $resource, int $key) {
                $this
                    ->registerPermission($resource)
                    ->registerMenu($resource, $key);
            });
    }

    /**
     * @return Resource|null
     */
    public function find(string $key): ?Resource
    {
        return $this->resources->filter(function (Resource $resource) use ($key) {
            return $resource::uriKey() === $key;
        })->first();
    }

    public function findOrFail(string $key): Resource
    {
        $resource = $this->find($key);

        abort_if($resource === null, 404);

        return $resource;
    }

    /**
     * @param Resource $resource
     */
    private function registerMenu(Resource $resource, int $key): Arbitrator
    {
        View::composer('platform::dashboard', function () use ($resource, $key) {
            if (! $resource::displayInNavigation()) {
                return;
            }

            $title = Menu::make()
                ->canSee($key === 0)
                ->title(__('Resources'))
                ->sort((int) $resource::sort());

            $menu = Menu::make($resource::label())
                ->icon($resource::icon())
                ->route('platform.resource.list', [$resource::uriKey()])
                ->active($this->activeMenu($resource))
                ->permission($resource::permission())
                ->sort((int) $resource::sort());

            Dashboard::registerMenuElement($title);
            Dashboard::registerMenuElement($menu);
        });

        return $this;
    }

    /**
     * @param Resource $resource
     */
    private function registerPermission(Resource $resource): Arbitrator
    {
        if ($resource::permission() === null) {
            return $this;
        }

        $exist = Dashboard::getPermission()->flatten(1)->pluck('slug')->contains($resource::permission());

        if ($exist === true) {
            return $this;
        }

        Dashboard::registerPermissions(
            ItemPermission::group('CRUD')
                ->addPermission($resource::permission(), $resource::label())
        );

        return $this;
    }

    /**
     * @param Resource $resource
     */
    private function activeMenu(Resource $resource): array
    {
        return [
            route('platform.resource.list', [
                'resource' => $resource::uriKey(),
            ]),
            route('platform.resource.list', [
                'resource' => $resource::uriKey() . '?*',
            ]),
            route('platform.resource.create', [
                'resource' => $resource::uriKey(),
            ]),
            route('platform.resource.view', [
                'resource' => $resource::uriKey(),
                'id'       => '*',
            ]),
            route('platform.resource.edit', [
                'resource' => $resource::uriKey(),
                'id'       => '*',
            ]),
        ];
    }
}
