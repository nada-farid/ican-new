<?php

namespace App\Models;

use App\Models\ImConversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImMessage extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['body', 'user_id'];

    protected $touches = ['conversation'];

    public function conversation()
    {
        return $this->belongsTo(ImConversation::class, 'conversation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Messages sent by dashboard team (admin/staff) in conversations that include this user.
     */
    public function scopeFromDashboardTeamToUser($query, User $recipient)
    {
        return $query
            ->whereHas('conversation', function ($q) use ($recipient) {
                $q->whereHas('recipients', fn ($r) => $r->where('users.id', $recipient->id));
            })
            ->where('im_messages.user_id', '!=', $recipient->id)
            ->whereHas('user', function ($q) {
                $q->where(function ($q2) {
                    $q2->whereIn('users.user_type', [User::TYPE_ADMIN, User::TYPE_STAFF])
                        ->orWhereHas('roles', fn ($r) => $r->where('roles.title', 'Admin'));
                });
            });
    }
}
