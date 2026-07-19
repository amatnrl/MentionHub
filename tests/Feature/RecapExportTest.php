<?php

use App\Exports\RecapExport;
use App\Models\Capture;
use App\Models\TelegramGroup;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\LaravelPdf\Facades\Pdf;

test('tamu tidak bisa mengakses ekspor pdf', function () {
    $this->get(route('recap.export-pdf', ['periodType' => 'week', 'anchorDate' => now()->toDateString()]))
        ->assertRedirect(route('login'));
});

test('ekspor pdf merender tampilan rekap dengan data milik user yang benar', function () {
    Pdf::fake();

    $user = User::factory()->create();
    $group = TelegramGroup::factory()->create(['title' => 'Tim Operasional']);
    Capture::factory()->create([
        'user_id' => $user->id,
        'telegram_group_id' => $group->id,
        'matched_keywords' => ['@rina_ops'],
        'captured_at' => now(),
    ]);

    $this->actingAs($user)->get(route('recap.export-pdf', [
        'periodType' => 'week',
        'anchorDate' => now()->toDateString(),
    ]))->assertOk();

    Pdf::assertRespondedWithPdf(function ($pdf) {
        return $pdf->viewName === 'pdf.recap'
            && $pdf->viewData['summary']['per_group']->has('Tim Operasional');
    });
});

test('ekspor excel mengunduh dua sheet rekap', function () {
    Excel::fake();

    $user = User::factory()->create();

    $this->actingAs($user)->get(route('recap.export-excel', [
        'periodType' => 'week',
        'anchorDate' => now()->toDateString(),
    ]))->assertOk();

    Excel::assertDownloaded('rekap-'.now()->toDateString().'.xlsx', function (RecapExport $export) {
        return count($export->sheets()) === 2;
    });
});
