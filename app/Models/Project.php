<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Class Project
 *
 * @property int $id
 * @property string $nama_project
 * @property string $slug
 * @property string|null $tagline
 * @property string $deskripsi
 * @property string|null $tantangan
 * @property string|null $solusi
 * @property array|null $key_features
 * @property string|null $impact
 * @property string|null $link_github
 * @property string|null $link_project
 * @property string $jenis
 * @property string $status
 * @property array|null $tech_stack
 * @property int $tahun
 * @property string|null $duration
 * @property string $image
 * @property array|null $screenshots
 * @property string|null $kontribusi
 * @property array|null $team_members
 * @property string|null $konteks
 * @property string|null $client
 */
class Project extends Model
{
	use HasFactory;

	protected $table = 'projects';
	public $timestamps = true;

	protected $casts = [
		'tahun' => 'int',
		'is_visible' => 'boolean',
		'tech_stack' => 'array',
		'screenshots' => 'array',
		'key_features' => 'array',
		'team_members' => 'array',
	];

	protected $fillable = [
		'nama_project',
		'slug',
		'tagline',
		'deskripsi',
		'tantangan',
		'solusi',
		'key_features',
		'impact',
		'link_github',
		'link_project',
		'jenis',
		'status',
		'is_visible',
		'tech_stack',
		'tahun',
		'duration',
		'image',
		'screenshots',
		'kontribusi',
		'team_members',
		'konteks',
		'client',
	];

	public function scopeVisible($query)
	{
		return $query->where('is_visible', true);
	}

	public function getImageUrlAttribute()
	{
		if ($this->image && Str::startsWith($this->image, ['http://', 'https://'])) {
			return $this->image;
		}

		if ($this->image && file_exists(public_path('storage/' . $this->image))) {
			return asset('storage/' . $this->image);
		}

		return 'https://placehold.co/1200x800/f3f2ec/78716c?text=No+Preview';
	}

	public function getRouteKeyName()
	{
		return 'slug';
	}
}
