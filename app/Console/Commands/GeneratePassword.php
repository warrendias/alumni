<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use App\Jobs\SendWelcomeEmailJob;

class GeneratePassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'student:generate-password';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will generate password and send welcome email to uploaded accounts from excel file.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::where('imported', 1)->limit(50)->get();
        foreach ($users as $user) {
            $password = Str::random(10);
            $user->password = bcrypt($password);
            $user->imported = false;
            $user->save();

            SendWelcomeEmailJob::dispatch($user, $password)->delay(now()->addSeconds(10));
        }
    }
}
