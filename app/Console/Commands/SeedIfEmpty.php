<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SeedIfEmpty extends Command
{
    protected $signature = 'app:seed-if-empty';

    protected $description = 'Isi data awal hanya jika database belum memiliki user';

    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->info('Database sudah berisi data, seeding dilewati.');

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--force' => true]);

        return self::SUCCESS;
    }
}
