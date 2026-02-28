<?php

use App\Models\Mapel;
use Illuminate\Support\Str;

$mapels = Mapel::whereNull('kode_mapel')->orWhere('kode_mapel', '')->get();

foreach ($mapels as $m) {
    $m->kode_mapel = strtoupper(Str::random(6));
    $m->save();
    echo "Added code for mapel: " . $m->nama . " -> " . $m->kode_mapel . "\n";
}

echo "Done!" . PHP_EOL;
