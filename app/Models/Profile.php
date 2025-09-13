<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'gender',
        'profile_ph',
        'description',
        'nickname',
        'cyclist_type',
        'busy_routes',
        'achievements',
        'user_id',
        'interest_place_id',
        'configuration_id',
    ];

    protected $allowIncluded = ['user', 'interestPlaces', 'configuration', 'personalization'];
    protected $allowFilter = ['id', 'nickname', 'cyclist_type'];
    protected $allowSort = ['id', 'nickname', 'cyclist_type'];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function interestPlaces()
    {
        return $this->belongsToMany(InterestPlace::class, 'interest_place_profile')->withTimestamps();
    }

    public function configuration()
    {
        return $this->belongsTo(Configuration::class);
    }

    public function personalization()
    {
        return $this->hasOne(Personalization::class);
    }
    

    // Inclusión de relaciones
    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) return;

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relation) {
            if (!$allowIncluded->contains($relation)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    // Filtros
    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) return;

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    // Ordenamiento
    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) return;

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';

            if (substr($sortField, 0, 1) === '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }

            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    // Obtener o paginar
    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));
            if ($perPage > 0) {
                return $query->paginate($perPage);
            }
        }

        return $query->get();
    }
}
