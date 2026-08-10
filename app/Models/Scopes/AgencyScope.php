<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Restricts records to the agency of the logged-in user.
 *
 * Admins (and CLI contexts such as seeders/imports run from artisan) see everything.
 * Agency users only ever see rows belonging to their own agency.
 */
class AgencyScope implements Scope
{
    /**
     * @param  string  $column  Column on the model holding the agency id, or
     *                          'influencer_rate_id' style foreign key handled via $through.
     */
    public function __construct(
        private string $column = 'agency_id',
        private ?string $through = null,
    ) {}

    public static function currentAgencyId(): ?int
    {
        $user = Auth::user();

        if (! $user || ! $user->isAgency()) {
            return null;
        }

        return $user->agency_id;
    }

    public function apply(Builder $builder, Model $model): void
    {
        $agencyId = static::currentAgencyId();

        if ($agencyId === null) {
            // Agency user without an agency assigned sees nothing; admins see all.
            if (Auth::check() && Auth::user()->isAgency()) {
                $builder->whereRaw('1 = 0');
            }

            return;
        }

        if ($this->through) {
            $builder->whereIn($model->qualifyColumn($this->column), function ($query) use ($agencyId) {
                $query->select('id')->from($this->through)->where('agency_id', $agencyId);
            });

            return;
        }

        $builder->where($model->qualifyColumn($this->column), $agencyId);
    }
}
