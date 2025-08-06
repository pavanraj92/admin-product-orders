<?php

namespace admin\product_orders\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PublishOrdersModuleCommand extends Command
{
    protected $signature = 'product_orders:publish {--force : Force overwrite existing files}';
    protected $description = 'Publish Orders module files with proper namespace transformation';

    public function handle()
    {
        $this->info('Publishing Orders module files...');

        // Check if module directory exists
        $moduleDir = base_path('Modules/Orders');
        if (!File::exists($moduleDir)) {
            File::makeDirectory($moduleDir, 0755, true);
        }

        // Publish with namespace transformation
        $this->publishWithNamespaceTransformation();
        
        // Publish other files
        $this->call('vendor:publish', [
            '--tag' => 'product_order',
            '--force' => $this->option('force')
        ]);

        // Update composer autoload
        $this->updateComposerAutoload();

        $this->info('Orders module published successfully!');
        $this->info('Please run: composer dump-autoload');
    }

    protected function publishWithNamespaceTransformation()
    {
        $basePath = dirname(dirname(__DIR__)); // Go up to packages/admin/Orders/src
        
        $filesWithNamespaces = [
            // Controllers
            $basePath . '/Controllers/OrderManagerController.php' => base_path('Modules/Orders/app/Http/Controllers/Admin/OrderManagerController.php'),
            
            // Models
            $basePath . '/Models/Order.php' => base_path('Modules/Orders/app/Models/Order.php'),
            
            // Routes
            $basePath . '/routes/web.php' => base_path('Modules/Orders/routes/web.php'),
        ];

        foreach ($filesWithNamespaces as $source => $destination) {
            if (File::exists($source)) {
                File::ensureDirectoryExists(dirname($destination));
                
                $content = File::get($source);
                $content = $this->transformNamespaces($content, $source);
                
                File::put($destination, $content);
                $this->info("Published: " . basename($destination));
            } else {
                $this->warn("Source file not found: " . $source);
            }
        }
    }

    protected function transformNamespaces($content, $sourceFile)
    {
        // Define namespace mappings
        $namespaceTransforms = [
            // Main namespace transformations
            'namespace admin\\product_orders\\Controllers;' => 'namespace Modules\\Orders\\app\\Http\\Controllers\\Admin;',
            'namespace admin\\product_orders\\Models;' => 'namespace Modules\\Orders\\app\\Models;',
            'namespace admin\\product_orders\\Requests;' => 'namespace Modules\\Orders\\app\\Http\\Requests;',
            
            // Use statements transformations
            'use admin\\product_orders\\Controllers\\' => 'use Modules\\Orders\\app\\Http\\Controllers\\Admin\\',
            'use admin\\product_orders\\Models\\' => 'use Modules\\Orders\\app\\Models\\',
            'use admin\\product_orders\\Requests\\' => 'use Modules\\Orders\\app\\Http\\Requests\\',
            
            // Class references in routes
            'admin\\product_orders\\Controllers\\OrderManagerController' => 'Modules\\Orders\\app\\Http\\Controllers\\Admin\\OrderManagerController',
        ];

        // Apply transformations
        foreach ($namespaceTransforms as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }

        // Handle specific file types
        if (str_contains($sourceFile, 'Controllers')) {
            $content = str_replace('use admin\\product_orders\\Models\\Order;', 'use Modules\\Orders\\app\\Models\\Order;', $content);
        }

        return $content;
    }

    protected function updateComposerAutoload()
    {
        $composerFile = base_path('composer.json');
        $composer = json_decode(File::get($composerFile), true);

        // Add module namespace to autoload
        if (!isset($composer['autoload']['psr-4']['Modules\\Orders\\'])) {
            $composer['autoload']['psr-4']['Modules\\Orders\\'] = 'Modules/Orders/app/';
            
            File::put($composerFile, json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $this->info('Updated composer.json autoload');
        }
    }
}
