<?php

namespace App\Console\Commands;

use App\Mail\notifyemail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class notify extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Email for students';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //$users = User::select('email')->get(); //get all emails for all users

        //         يعيد مجموعة من الكائنات 
        //         [
        //     (object) ['email' => 'user1@example.com'],
        //     (object) ['email' => 'user2@example.com'],
        //     ...
        // ]

        // الاستخدام $users[0]->email;

        $emails = User::pluck('email')->toArray();
        //         يعيد مصفوفة بسيطة
        //         [
        //     'user1@example.com',
        //     'user2@example.com',
        //     ...
        // ]

        $data = ['tit' => 'prog', 'body' => 'php'];
        foreach ($emails as $email) {
            Mail::to($email)->send(new notifyemail($data));
        }
    }
}
