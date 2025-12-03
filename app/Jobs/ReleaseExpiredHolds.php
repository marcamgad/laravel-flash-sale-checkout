<?php

namespace App\Jobs;

use App\Models\Hold;

class ReleaseExpiredHolds extends Job {
    public function handle() {
        Hold::where('expires_at', '<=', now())
            ->where('used', false)
            ->delete();
    }
}
