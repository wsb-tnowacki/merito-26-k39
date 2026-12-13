<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UsersReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:report {--limit= : Maksymalna liczba wyświetlanych użytkowników} {--sort=asc : Kierunek sortowania (asc lub desc)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Lista uzytkowników w konsoli';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = $this->option('limit');
        $sort = strtolower($this->option('sort'));
        if (!in_array($sort, ['asc', 'desc'])){
            $this->error('Sortowanie musi mieć wartość asc lub desc!');
            return self::FAILURE;
        }
        $this->info('RAPORT UŻYTKOWNIKÓW');
        $this->line('Liczba użytkowników: '.User::count());
        $query = User::select('id','name','email')->orderBy('id', $sort);
        if ($limit !== null) {
            $query->limit((int) $limit);
        }
        $users = $query->get();
        $this->table(['ID','Imię Nazwisko','Email'],$users->toArray());
        return self::SUCCESS;
    }
}
