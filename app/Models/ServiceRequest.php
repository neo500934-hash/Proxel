<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'service_requests';

    protected $fillable = [
        'short_id',
        'sent_at',
        'brand',
        'type',
        'model_number',
        'serial_number',
        'problem_desc',
        'name',
        'address',
        'apartment',
        'city',
        'postal_code',
        'phone',
        'email',
        'media_path',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->sent_at)) {
                $model->sent_at = now();
            }

            // Ensure a temporary short_id is present so the DB (non-nullable column)
            // accepts the insert. It will be replaced after create with the
            // zero-padded sequential value.
            if (empty($model->short_id)) {
                // Use a short random temporary token (fits the 5-char column)
                // to avoid inserting a duplicate placeholder like '000'. This
                // value will be replaced in the `created` hook with the
                // sequential zero-padded id.
                $model->short_id = Str::upper(Str::random(5));
            }
        });

        // After create, assign a sequential, zero-padded short id (e.g. 001, 002)
        static::created(function ($model) {
            // If the temporary placeholder '000' was used (to satisfy a
            // non-nullable DB column) or the current value isn't a 3-digit
            // code, replace it with a zero-padded sequential code based on
            // the auto-increment `id` (e.g. 001, 002).
            if ($model->short_id === '000' || !preg_match('/^\d{3}$/', $model->short_id)) {
                $code = str_pad((string) $model->id, 3, '0', STR_PAD_LEFT);
                $model->short_id = $code;
                $model->saveQuietly();
            }
        });
    }
}
