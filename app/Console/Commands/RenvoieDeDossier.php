<?php

namespace App\Console\Commands;

use App\Mail\EmailDeRenvoie;
use App\Models\Renvoie;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class RenvoieDeDossier extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'renvoie:send-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer un emeil de renvoie de dossier la veille et le jour j du renvoie de dossier';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();
        $tomorow = Carbon::tomorrow()->toDateString();
        $renvois = Renvoie::where('date_renvoie',$tomorow)->orWhere('date_renvoie',$today)->get();

        $users = User::whereIn('groupe_id',[1,2,3,4])->get();
        
        // dd($users);
        if ($renvois->isNotEmpty()) {
            foreach ($renvois as $renvoi) {
                foreach ($users as $user) {
                    // dd($renvoi);
                    Mail::to($user->email)->send(new EmailDeRenvoie($renvoi));
                }
            }
        }
        return;
    }
}
