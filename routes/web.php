<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'site::home')->name('home');
Route::livewire('/about', 'site::about')->name('about');
Route::livewire('/upcoming', 'site::upcoming')->name('upcoming');
Route::livewire('/shownews', 'site::shownews')->name('shownews');
Route::livewire('/adults', 'site::adults')->name('adults');
Route::livewire('/dogg/{dog}', 'site::dogg')->name('dogg');
Route::livewire('/boys', 'site::boys')->name('boys');
Route::livewire('/girls', 'site::girls')->name('girls');
Route::livewire('/retired', 'site::retired')->name('retired');
Route::livewire('/show/{dog}', 'site::show')->name('show');
Route::livewire('/rb-boys', 'site::rb-boys')->name('rb-boys');
Route::livewire('/rb-girls', 'site::rb-girls')->name('rb-girls');
Route::livewire('/pedigree/{dog}', 'site::pedigree')->name('pedigree');

Route::livewire('/depos/prtlist', 'pages::depos.prt-list')->name('depos.prtlist');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';

Route::middleware('auth')->group(function () {
    Route::livewire('/imgs/create', 'pages::img.create')->name('img.create');
    Route::livewire('/imgs/{img}/edit', 'pages::img.edit')->name('img.edit');
    Route::livewire('/imgs', 'pages::img.index')->name('img.index');
    Route::livewire('/depos', 'pages::depos.index')->name('depos.index');
    Route::livewire('/depos/create', 'pages::depos.create')->name('depos.create');
    Route::livewire('/depos/{depos}/edit', 'pages::depos.edit')->name('depos.edit');
    Route::livewire('dogs', 'pages::dogs.index')->name('dogs.index');
    Route::livewire('dogs/create', 'pages::dogs.create')->name('dogs.create');
    Route::livewire('dogs/{dog}/edit', 'pages::dogs.edit')->name('dogs.edit');
});
