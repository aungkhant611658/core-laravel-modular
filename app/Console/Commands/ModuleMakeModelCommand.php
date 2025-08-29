<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class ModuleMakeModelCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'module:make-model {name} {--m|migration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new model class and migration file for a specific module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');

        $modelName = class_basename($name);
        $modelNamespace = str_replace('/', '\\', $name);

        $this->call('make:model', [
            'name' => "App\\Modules\\{$modelNamespace}"
        ]);

        $this->info("Model [app/Modules/{$name}.php] created successfully.");

        if ($this->option('migration')) {
            $tableName = \Illuminate\Support\Str::snake(\Illuminate\Support\Str::plural($modelName));
            $moduleName = explode('/', $name)[0];
            $migrationName = "create_{$tableName}_table";
            $migrationPath = "app/Modules/{$moduleName}/Database/Migrations";

            $this->call('make:migration', [
                'name' => $migrationName,
                '--path' => $migrationPath,
                '--create' => $tableName
            ]);

            $this->info("Migration [/app/Modules/{$moduleName}/Database/Migrations/...] created successfully.");
        }

        return SymfonyCommand::SUCCESS;
    }
}
