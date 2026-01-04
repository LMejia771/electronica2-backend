<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Document newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Document newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Document query()
 * @method static \Illuminate\Database\Eloquent\Builder|Document whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Document whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Document whereUpdatedAt($value)
 */
	class Document extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $area
 * @property array $subjects
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre query()
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereSubjects($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semestre whereUpdatedAt($value)
 */
	class Semestre extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $stream_name
 * @property string|null $last_vod_name
 * @property string $area
 * @property string|null $semestre
 * @property string|null $ultima_grabacion
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $last_vod_duration
 * @property string|null $last_vod_date
 * @property int $has_vod
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SubjectRecording> $recordings
 * @property-read int|null $recordings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Subject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject query()
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereHasVod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereLastVodDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereLastVodDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereLastVodName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereSemestre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereStreamName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereUltimaGrabacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subject whereUpdatedAt($value)
 */
	class Subject extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Subject|null $subject
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording query()
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubjectRecording whereUpdatedAt($value)
 */
	class SubjectRecording extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property mixed $password
 * @property string $role
 * @property string $area
 * @property string|null $photo
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subject> $subjects
 * @property-read int|null $subjects_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress query()
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VodProgress whereUpdatedAt($value)
 */
	class VodProgress extends \Eloquent {}
}

