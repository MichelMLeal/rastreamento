<?php

use App\Livewire\DashboardComponent;
use App\Livewire\HistoricoComponent;
use App\Livewire\RastreamentoComponent;
use Illuminate\Support\Facades\Route;

Route::view("/", "welcome");

Route::get("/rastreamento", RastreamentoComponent::class);
Route::get("/historico", HistoricoComponent::class);
Route::get("/dashboard", DashboardComponent::class)->middleware(["auth", "verified"]);

Route::view("dashboard", "dashboard")
    ->middleware(["auth", "verified"])
    ->name("dashboard");

Route::view("profile", "profile")
    ->middleware(["auth"])
    ->name("profile");

require __DIR__."/auth.php";
