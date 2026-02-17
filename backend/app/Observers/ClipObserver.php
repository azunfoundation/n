<?php

namespace App\Observers;

use App\Models\Clip;

class ClipObserver
{
    public function creating(Clip $clip)
    {
        if (empty($clip->public_url)) {
            $clip->public_url = url('storage/' . $clip->image_path);
        }

        if (empty($clip->coordinates)) {
            $clip->coordinates = ['x' => 0, 'y' => 0, 'w' => 0, 'h' => 0]; // Default dummy coordinates
        }
    }
}
