<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use Illuminate\Http\Request;

class CounterController extends Controller {
    public function update($action) {
        // Gets the first counter or creates it with ID 1
        $counter = Counter::firstOrCreate(['id' => 1]);

        if ($action === 'add') {
            $counter->increment('value');
        } else {
            $counter->decrement('value');
        }

        return response()->json([
            'message' => "Counter updated!",
            'current_value' => $counter->fresh()->value
        ]);
    }
}
