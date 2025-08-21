<?php

namespace App\Jobs;

use App\Mail\InfoEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendInfoEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;
    public $name;
    public $qr_code;
    public $file_path;

    public function __construct($email, $name, $qr_code, $file_path)
    {
        $this->email = $email;
        $this->name = $name;
        $this->qr_code = $qr_code;
        $this->file_path = $file_path;
    }

    public function handle()
    {
        Mail::to($this->email)
            ->send(new InfoEmail($this->name, $this->qr_code, $this->file_path));
    }
}
