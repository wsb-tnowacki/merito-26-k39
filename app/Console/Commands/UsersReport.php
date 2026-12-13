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
    protected $signature = 'users:report 
    {--limit= : Maksymalna liczba wyświetlanych użytkowników} 
    {--sort=asc : Kierunek sortowania (asc lub desc)}
    {--by=id : Kolumna sortowania (id, name, email)}';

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
        if ($limit !== null &&
        (filter_var($limit, FILTER_VALIDATE_INT) === false || (int) $limit < 1)) {
        $this->error('Limit musi być dodatnią liczbą calkowitą!');
        return self::FAILURE;
    }
        $sort = strtolower($this->option('sort'));
        if (!in_array($sort, ['asc', 'desc'])){
            $this->error('Sortowanie musi mieć wartość asc lub desc!');
            return self::FAILURE;
        }
        $by = $this->option('by');

        if (!in_array($by, ['id', 'name', 'email'])) {
            $this->error('Nieprawidlowa kolumna sortowania!');
            return self::FAILURE;
        }

        $this->info('RAPORT UŻYTKOWNIKÓW');
        $this->line('Liczba użytkowników: '.User::count());
        $query = User::select('id','name','email')->orderBy($by, $sort);
        if ($limit !== null) {
            $query->limit((int) $limit);
        }
        $users = $query->get();
        $this->table(['ID','Imię Nazwisko','Email'],$users->toArray());
        return self::SUCCESS;
    }
}
