<?php

namespace AliDev\AdminClientControl\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-client-control:install
                            {--force : Overwrite existing files}
                            {--migrations : Publish migrations only}
                            {--config : Publish config only}
                            {--views : Publish views only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the Admin Client Control package';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Installing Admin Client Control Package...');
        $this->newLine();

        if ($this->option('migrations')) {
            $this->publishMigrations();
            return 0;
        }

        if ($this->option('config')) {
            $this->publishConfig();
            return 0;
        }

        if ($this->option('views')) {
            $this->publishViews();
            return 0;
        }

        // Full installation
        $this->publishConfig();
        $this->publishMigrations();
        $this->publishViews();
        
        $this->newLine();
        $this->displayPostInstallation();

        return 0;
    }

    /**
     * Publish configuration file
     */
    protected function publishConfig()
    {
        $this->info('📝 Publishing configuration...');
        
        $params = [
            '--tag' => 'admin-client-control-config',
            '--provider' => 'AliDev\AdminClientControl\AdminClientControlServiceProvider',
        ];

        if ($this->option('force')) {
            $params['--force'] = true;
        }

        $this->call('vendor:publish', $params);
        
        $this->comment('✅ Configuration published successfully!');
    }

    /**
     * Publish migration files
     */
    protected function publishMigrations()
    {
        $this->info('📊 Publishing migrations...');
        
        $params = [
            '--tag' => 'admin-client-control-migrations',
            '--provider' => 'AliDev\AdminClientControl\AdminClientControlServiceProvider',
        ];

        if ($this->option('force')) {
            $params['--force'] = true;
        }

        $this->call('vendor:publish', $params);
        
        $this->comment('✅ Migrations published successfully!');
        
        if ($this->confirm('Do you want to run migrations now?', true)) {
            $this->info('🔄 Running migrations...');
            $this->call('migrate');
            $this->comment('✅ Migrations completed!');
        }
    }

    /**
     * Publish view files
     */
    protected function publishViews()
    {
        $this->info('🎨 Publishing views...');
        
        $params = [
            '--tag' => 'admin-client-control-views',
            '--provider' => 'AliDev\AdminClientControl\AdminClientControlServiceProvider',
        ];

        if ($this->option('force')) {
            $params['--force'] = true;
        }

        $this->call('vendor:publish', $params);
        
        $this->comment('✅ Views published successfully!');
    }

    /**
     * Display post-installation instructions
     */
    protected function displayPostInstallation()
    {
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('🎉 Installation Completed Successfully!');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();
        
        $this->comment('📚 Next Steps:');
        $this->newLine();
        
        $this->line('1. Update your Client model to include fillable fields:');
        $this->line('   - card_approval_status');
        $this->line('   - card_rejection_reason');
        $this->line('   - reviewed_by');
        $this->line('   - reviewed_at');
        $this->line('   - admin_notes');
        $this->line('   - can_proceed');
        $this->newLine();
        
        $this->line('2. Configure the package in config/admin-client-control.php');
        $this->newLine();
        
        $this->line('3. Add authentication middleware if needed');
        $this->newLine();
        
        $this->line('4. Access the admin control panel at:');
        $this->line('   /clients/{id}/admin-control');
        $this->newLine();
        
        $this->info('📖 Documentation: See README.md for more details');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}
