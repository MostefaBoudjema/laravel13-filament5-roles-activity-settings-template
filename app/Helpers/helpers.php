<?php

declare(strict_types=1);

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Dates & Formatting
|--------------------------------------------------------------------------
*/

if (!function_exists('birthday')) {
    /**
     * Parses a leading `dmy` prefix (e.g., Algerian national ID / legacy codes).
     */
    function birthday(?string $inputString): ?string
    {
        if ($inputString === null || strlen($inputString) < 6) {
            return null;
        }

        $dateString = substr($inputString, 0, 6);
        $date = DateTimeImmutable::createFromFormat('!dmy', $dateString);
        $errors = DateTimeImmutable::getLastErrors();

        if (!$date || ($errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date->format('d M Y');
    }
}

if (!function_exists('priceFormat')) {
    function priceFormat(int|float|string|null $number, int $decimals = 0, string $suffix = ''): string
    {
        if ($number === null || $number === '' || !is_numeric($number)) {
            return '0' . ($suffix !== '' ? ' ' . $suffix : '');
        }

        $formatted = number_format((float) $number, $decimals, '.', ' ');

        return $suffix !== '' ? $formatted . ' ' . $suffix : $formatted;
    }
}

if (!function_exists('dateFormat')) {
    function dateFormat(mixed $date, string $format = 'd M Y', ?string $timezone = null): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }

        try {
            $parsed = $date instanceof DateTimeInterface
                ? Carbon::instance($date)
                : Carbon::parse((string) $date);

            if ($timezone !== null) {
                $parsed = $parsed->setTimezone($timezone);
            }

            return $parsed->format($format);
        } catch (Throwable) {
            return null;
        }
    }
}

if (!function_exists('formatPriceMda')) {
    /**
     * Algerian market shorthand: "millions" (centimes) = DZD / 10,000.
     */
    function formatPriceMda(mixed $amount): ?string
    {
        if ($amount === null || $amount === '' || !is_numeric($amount)) {
            return null;
        }

        $millions = round((float) $amount / 10_000, 2);
        $formatted = rtrim(rtrim(number_format($millions, 2, '.', ' '), '0'), '.');

        return ($formatted === '-0' ? '0' : $formatted) . ' M DA';
    }
}
if (!function_exists('millions')) {

    function millions(int|float|string $amount): string
    {
        return number_format($amount / 10000, 4) . ' ' . __('Millions');
    }
}
if (!function_exists('timeAgo')) {
    function timeAgo(mixed $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }

        try {
            $parsed = $date instanceof DateTimeInterface
                ? Carbon::instance($date)
                : Carbon::parse((string) $date);

            return $parsed->diffForHumans();
        } catch (Throwable) {
            return null;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Strings & Security
|--------------------------------------------------------------------------
*/

if (!function_exists('maskEmail')) {
    function maskEmail(?string $email): ?string
    {
        if ($email === null || !str_contains($email, '@')) {
            return null;
        }

        [$local, $domain] = explode('@', $email, 2);
        $localLength = Str::length($local);
        $visibleLength = min(2, $localLength);
        $visible = Str::substr($local, 0, $visibleLength);

        return $visible . str_repeat('*', max(2, $localLength - $visibleLength)) . '@' . $domain;
    }
}

if (!function_exists('randomToken')) {
    function randomToken(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }
}

if (!function_exists('clientIp')) {
    function clientIp(): string
    {
        $ip = request()->ip();

        return is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP) !== false
            ? $ip
            : '0.0.0.0';
    }
}

if (!function_exists('formatBytes')) {
    function formatBytes(int|float $bytes, int $precision = 2): string
    {
        return Number::fileSize((int) max(0, $bytes), precision: $precision);
    }
}

/*
|--------------------------------------------------------------------------
| Auth & Filament
|--------------------------------------------------------------------------
*/

if (!function_exists('authUser')) {
    function authUser(?string $guard = null): User
    {
        $guardName = $guard ?? Filament::getCurrentPanel()?->getAuthGuard();
        $user = auth($guardName)->user();

        if (!$user instanceof User) {
            throw new AuthenticationException('Unauthenticated.');
        }

        return $user;
    }
}

if (!function_exists('notifyFilament')) {
    function notifyFilament(string $title, ?string $body = null, string $type = 'success'): void
    {
        $notification = Notification::make()->title($title);

        if ($body !== null) {
            $notification->body($body);
        }

        match ($type) {
            'warning' => $notification->warning(),
            'danger', 'error' => $notification->danger(),
            'info' => $notification->info(),
            default => $notification->success(),
        };

        $notification->send();
    }
}

if (!function_exists('isFilamentPanel')) {
    function isFilamentPanel(string $panelId): bool
    {
        return Filament::getCurrentPanel()?->getId() === $panelId;
    }
}

/*
|--------------------------------------------------------------------------
| Files
|--------------------------------------------------------------------------
*/

if (!function_exists('storeUpload')) {
    function storeUpload(UploadedFile $file, string $directory, ?string $disk = null): string
    {
        $diskName = $disk ?? config('filament.default_filesystem_disk', 'public');
        $path = $file->store($directory, $diskName);

        if (!is_string($path) || $path === '') {
            throw new RuntimeException("Upload failed: {$directory} on disk {$diskName}");
        }

        return $path;
    }
}

if (!function_exists('deleteUpload')) {
    function deleteUpload(?string $path, ?string $disk = null): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        $diskName = $disk ?? config('filament.default_filesystem_disk', 'public');
        $storage = Storage::disk($diskName);

        if (!$storage->exists($path)) {
            return false;
        }

        return $storage->delete($path);
    }
}

if (!function_exists('fileUrl')) {
    function fileUrl(?string $path, ?string $disk = null): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $diskName = $disk ?? config('filament.default_filesystem_disk', 'public');

        return Storage::disk($diskName)->url($path);
    }
}

/*
|--------------------------------------------------------------------------
| Models & Identifiers
|--------------------------------------------------------------------------
*/

if (!function_exists('uniqueSlug')) {
    /**
     * @param class-string<Model> $model
     */
    function uniqueSlug(string $model, string $value, string $column = 'slug', ?int $ignoreId = null): string
    {
        if (!is_subclass_of($model, Model::class)) {
            throw new InvalidArgumentException("Invalid Eloquent model class: {$model}");
        }

        $base = Str::slug($value);

        if ($base === '') {
            throw new InvalidArgumentException("Cannot build a slug from: {$value}");
        }

        $slug = $base;
        $suffix = 2;

        $query = $model::query()->withoutGlobalScopes();

        while (
            (clone $query)
                ->where($column, $slug)
                ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }
}

if (!function_exists('referenceCode')) {
    function referenceCode(string $prefix): string
    {
        return Str::upper($prefix) . '-' . now()->format('ymd') . '-' . Str::upper(Str::random(6));
    }
}

/*
|--------------------------------------------------------------------------
| People & Numbers
|--------------------------------------------------------------------------
*/

if (!function_exists('initials')) {
    function initials(string $name, int $limit = 2): string
    {
        return Str::of($name)
            ->squish()
            ->explode(' ')
            ->filter()
            ->take($limit)
            ->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');
    }
}

if (!function_exists('normalizeMobileDz')) {
    function normalizeMobileDz(string $phone): string
    {
        $clean = preg_replace('/[\s.\-()]/', '', $phone) ?? '';

        if (preg_match('/^(?:\+213|00213|0)([567]\d{8})$/', $clean, $matches) !== 1) {
            throw new InvalidArgumentException("Invalid Algerian mobile number: {$phone}");
        }

        return '+213' . $matches[1];
    }
}

if (!function_exists('percentage')) {
    function percentage(int|float $part, int|float $total, int $precision = 1): float
    {
        if ($total == 0) {
            throw new InvalidArgumentException('Total must not be zero.');
        }

        return round(($part / $total) * 100, $precision);
    }
}