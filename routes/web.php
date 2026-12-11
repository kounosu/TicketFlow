<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local') && config('preview.enabled')) {
    Route::view('/preview/SCR-001', 'preview.scr-001')->name('preview.scr-001');
    Route::view('/preview/SCR-002', 'preview.scr-002')->name('preview.scr-002');
    Route::view('/preview/SCR-003', 'preview.scr-003')->name('preview.scr-003');
    Route::view('/preview/SCR-004', 'preview.scr-004')->name('preview.scr-004');
    Route::view('/preview/SCR-005', 'preview.scr-005')->name('preview.scr-005');
    Route::view('/preview/SCR-006', 'preview.scr-006')->name('preview.scr-006');
    Route::view('/preview/SCR-007', 'preview.scr-007')->name('preview.scr-007');
    Route::view('/preview/SCR-008', 'preview.scr-008')->name('preview.scr-008');
    Route::view('/preview/SCR-009', 'preview.scr-009')->name('preview.scr-009');
    Route::view('/preview/SCR-010', 'preview.scr-010')->name('preview.scr-010');
    Route::view('/preview/SCR-011', 'preview.scr-011')->name('preview.scr-011');
    Route::view('/preview/SCR-012', 'preview.scr-012')->name('preview.scr-012');
    Route::view('/preview/SCR-013', 'preview.scr-013')->name('preview.scr-013');
    Route::view('/preview/SCR-014', 'preview.scr-014')->name('preview.scr-014');
    Route::view('/preview/SCR-015', 'preview.scr-015')->name('preview.scr-015');
    Route::view('/preview/SCR-016', 'preview.scr-016')->name('preview.scr-016');
    Route::view('/preview/SCR-017', 'preview.scr-017')->name('preview.scr-017');
    Route::view('/preview/SCR-018', 'preview.scr-018')->name('preview.scr-018');
}
