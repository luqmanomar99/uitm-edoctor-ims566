<?php

namespace App\Support;

use App\Models\User;

/**
 * Shared display, image-discovery, and website statistics helpers
 * for Pusat Kesihatan UiTM e-Doctor Portal.
 */
class PortalHelper
{
    /**
     * Find an image inside public/images/ supporting jpg, jpeg, png, or webp.
     * Returns a public URL via asset(), or null if not yet saved.
     */
    public static function findAssetImage(string $baseName): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $relative = "images/{$baseName}.{$ext}";
            if (file_exists(public_path($relative))) {
                return asset($relative);
            }
        }

        return null;
    }

    /**
     * Return absolute filesystem path for DomPDF base64 image embedding.
     */
    public static function findAssetImagePath(string $baseName): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = public_path("images/{$baseName}.{$ext}");
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Build a base64 data URI for DomPDF so logo renders offline without HTTP calls.
     */
    public static function imageDataUri(string $baseName): ?string
    {
        $path = self::findAssetImagePath($baseName);
        if (!$path) {
            return null;
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };

        return "data:{$mime};base64," . base64_encode(file_get_contents($path));
    }

    public static function roleToService(string $role): string
    {
        return match ($role) {
            'counselor' => 'stress',
            'quit_consultant' => 'quit_smoking',
            default => 'doctor',
        };
    }

    public static function getServiceLabel(string $serviceType): string
    {
        return match ($serviceType) {
            'stress' => 'Stress & Mental Wellness',
            'quit_smoking' => 'Quit Smoking & Vape',
            default => 'Doctor Consultation',
        };
    }

    public static function getRoleLabel(string $role): string
    {
        return match ($role) {
            'doctor' => 'Medical Doctor',
            'counselor' => 'Stress Consultant',
            'quit_consultant' => 'Quit Smoking & Vape Consultant',
            default => 'Student',
        };
    }

    public static function getServiceBadgeClass(string $serviceType): string
    {
        return match ($serviceType) {
            'stress' => 'badge-service-stress',
            'quit_smoking' => 'badge-service-quit',
            default => 'badge-service-doctor',
        };
    }

    public static function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'Waiting' => 'bg-warning-subtle text-warning-emphasis',
            'Accepted' => 'bg-info-subtle text-info-emphasis',
            'In Progress' => 'bg-primary-subtle text-primary-emphasis',
            'Completed' => 'bg-success-subtle text-success-emphasis',
            'Cancelled' => 'bg-secondary-subtle text-secondary-emphasis',
            default => 'bg-light text-dark',
        };
    }

    public static function getClinicLocation(string $serviceType): string
    {
        return match ($serviceType) {
            'stress' => 'Wellness & Counseling Unit, Pusat Kesihatan UiTM',
            'quit_smoking' => 'Klinik Berhenti Merokok (mQuit), Pusat Kesihatan UiTM',
            default => 'Counter 2 (Pharmacy), Pusat Kesihatan UiTM',
        };
    }

    /**
     * Simple file-backed pageview counter for Footer Website Statistics.
     */
    public static function trackPageView(): array
    {
        $counterFile = storage_path('app/views.txt');
        $baseViews = 40314;

        if (!file_exists($counterFile)) {
            @file_put_contents($counterFile, (string) $baseViews);
        }

        $views = (int) (@file_get_contents($counterFile) ?: $baseViews);

        if (request()->isMethod('get')) {
            $views++;
            @file_put_contents($counterFile, (string) $views);
        }

        return [
            'sessions' => 7940 + (auth()->check() ? 4 : 1),
            'pageviews' => $views,
        ];
    }

    /**
     * Safe user count for Footer stats (avoids crashing before migration).
     */
    public static function totalUsersCount(): int
    {
        try {
            return User::count();
        } catch (\Throwable) {
            return 5;
        }
    }
}
