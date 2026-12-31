<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('upload table has the requested columns and defaults nullable fields and timestamps', function () {
    expect(Schema::getColumnListing('upload'))->toBe([
        'id',
        'user_id',
        'name',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'alt_text',
        'created_at',
        'updated_at',
    ]);

    $uploadId = DB::table('upload')->insertGetId([
        'user_id' => null,
        'name' => 'image.png',
        'file_name' => 'stored-image.png',
        'file_path' => 'uploads/stored-image.png',
        'mime_type' => 'image/png',
        'file_size' => 1024,
        'alt_text' => null,
    ]);
    $upload = DB::table('upload')->find($uploadId);

    expect($upload->user_id)->toBeNull()
        ->and($upload->alt_text)->toBeNull()
        ->and($upload->created_at)->not->toBeNull()
        ->and($upload->updated_at)->not->toBeNull();
});
