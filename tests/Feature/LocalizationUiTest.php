<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocalizationUiTest extends TestCase
{
    /**
     * Memastikan template partial penghapusan akun tidak menampilkan string bahasa Inggris mentah.
     */
    public function test_profile_delete_form_does_not_display_raw_english_strings(): void
    {
        $content = file_get_contents(resource_path('views/profile/partials/delete-user-form.blade.php'));

        $this->assertStringNotContainsString('Delete Account', $content);
        $this->assertStringNotContainsString('Once your account is deleted', $content);
        $this->assertStringContainsString('Hapus Akun', $content);
    }

    /**
     * Memastikan view konfirmasi password dan verifikasi email telah berbahasa Indonesia.
     */
    public function test_auth_views_do_not_contain_raw_english_strings(): void
    {
        $confirmPasswordContent = file_get_contents(resource_path('views/auth/confirm-password.blade.php'));
        $this->assertStringNotContainsString('This is a secure area of the application', $confirmPasswordContent);
        $this->assertStringContainsString('area aman aplikasi PlayRent', $confirmPasswordContent);
        $this->assertStringContainsString('Konfirmasi', $confirmPasswordContent);

        $verifyEmailContent = file_get_contents(resource_path('views/auth/verify-email.blade.php'));
        $this->assertStringNotContainsString('Thanks for signing up! Before getting started', $verifyEmailContent);
        $this->assertStringContainsString('Kirim Ulang Email Verifikasi', $verifyEmailContent);
    }
}
