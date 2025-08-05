<?php

use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (Request $request) {
    $sponsors = Sponsor::query()
        ->when($request->input('organization'), function ($query, $organization) {
            return $query->where('organization', 'like', '%' . $organization . '%');
        })
        ->when($request->input('town_or_city'), function ($query, $town_or_city) {
            return $query->where('town_or_city', 'like', '%' . $town_or_city . '%');
        })
        ->when($request->input('type_or_rating'), function ($query, $type_or_rating) {
            return $query->where('type_or_rating', 'like', '%' . $type_or_rating . '%');
        })
        ->when($request->input('route'), function ($query, $route) {
            return $query->where('route', 'like', '%' . $route . '%');
        })
        ->orderBy('organization')
        ->paginate(10);


    return Inertia::render('welcome', [
        'paginatedSponsors' => $sponsors,
    ]);
})->name('home');


require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
