<?php

namespace Orchid\Crud\Commands;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;

#[AsCommand(name: 'orchid:resource')]
class ResourceCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'orchid:resource';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new resource class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Resource';

    /**
     * Get the stub file for the generator.
     */
    protected function getStub(): string
    {
        return __DIR__ . '/../../stubs/resource.stub';
    }

    /**
     * Get the default namespace for the class.
     *
     * @param string $rootNamespace
     */
    protected function getDefaultNamespace(mixed $rootNamespace): string
    {
        return $rootNamespace . '\Orchid\Resources';
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['model', 'm', InputOption::VALUE_REQUIRED, 'The model class being represented.'],
        ];
    }

    protected function detectModel(string $model): string
    {
        $class = $this->laravel->getNamespace() . 'Models\\' . $model;

        return class_exists($class) ? '\\' . $class . '::class' : "''";
    }

    public function detectModelForNameResource(): string
    {
        $name = Str::of($this->argument('name'));

        if ($name->endsWith('Resource')) {
            $name = $name->replaceLast('Resource', '');
        }

        return $this->detectModel($name);
    }

    /**
     * Build the class with the given name.
     *
     * @param string $name
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     *
     * @return string
     */
    protected function buildClass(mixed $name)
    {
        $option = $this->option('model');
        $model = $option === null
            ? $this->detectModelForNameResource()
            : $this->detectModel($option);

        return Str::of(parent::buildClass($name))->replace('{{ namespacedModel }}', $model);
    }
}
