<?php

namespace App\Console\Commands;

use App\Mail\SendSuggestionsMail;
use Illuminate\Console\Command;
use App\Models\Client\Suggestion;
use Illuminate\Support\Facades\Mail;

class SendSuggestions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'student:send-suggestion';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $suggestions = Suggestion::with('user')->where('is_sent', false)->get();
        foreach ($suggestions as $item) {
            Mail::to(config('mail.from.address'))->send(new SendSuggestionsMail($item));
            $item->is_sent = true;
            $item->save();
        }
    }
}
