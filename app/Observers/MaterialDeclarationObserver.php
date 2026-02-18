<?php

namespace App\Observers;

use App\Models\MaterialDeclaration;
use App\Models\User;
use App\Mail\MaterialDeclarationStatusMail;
use Illuminate\Support\Facades\Mail;
use App\Notifications\MaterialDeclarationStatusNotification;
use Illuminate\Support\Facades\Log;

class MaterialDeclarationObserver
{

    public function updating(MaterialDeclaration $declaration)
    {
        if ($declaration->isDirty('status') &&
            in_array($declaration->status, ['acceptée', 'refusée'])) {

            $technicien = User::find($declaration->user_id);

            if ($technicien) {
                Log::info('Observer déclenché pour declaration id: ' . $declaration->id . ', technicien: ' . $technicien->email);

                // 1. Envoyer la Notification
                $technicien->notify(new MaterialDeclarationStatusNotification($declaration));

                // 2. Envoyer le Mail direct
                Mail::to($technicien->email)->send(new MaterialDeclarationStatusMail($declaration));
            } else {
                Log::warning('Technicien introuvable pour declaration id: ' . $declaration->id);
            }
        }
    }




    /**
     * Handle the MaterialDeclaration "created" event.
     */
    public function created(MaterialDeclaration $materialDeclaration): void
    {
        //
    }

    /**
     * Handle the MaterialDeclaration "updated" event.
     */
    public function updated(MaterialDeclaration $materialDeclaration): void
    {
        //
    }

    /**
     * Handle the MaterialDeclaration "deleted" event.
     */
    public function deleted(MaterialDeclaration $materialDeclaration): void
    {
        //
    }

    /**
     * Handle the MaterialDeclaration "restored" event.
     */
    public function restored(MaterialDeclaration $materialDeclaration): void
    {
        //
    }

    /**
     * Handle the MaterialDeclaration "force deleted" event.
     */
    public function forceDeleted(MaterialDeclaration $materialDeclaration): void
    {
        //
    }
}
