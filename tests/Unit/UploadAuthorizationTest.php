<?php

use App\Models\Upload;
use App\Models\User;
use App\Policies\UploadPolicy;

test('users with delete-own permission can delete their own uploads only', function () {
    $policy = new UploadPolicy;
    $owner = new class extends User
    {
        public function hasPermission(string $permission): bool
        {
            return $permission === 'media.delete_own';
        }
    };
    $owner->setAttribute('id', 7);

    $otherUser = new class extends User
    {
        public function hasPermission(string $permission): bool
        {
            return $permission === 'media.delete_own';
        }
    };
    $otherUser->setAttribute('id', 8);

    $upload = new Upload;
    $upload->user_id = 7;

    expect($policy->delete($owner, $upload))->toBeTrue()
        ->and($policy->delete($otherUser, $upload))->toBeFalse();
});
