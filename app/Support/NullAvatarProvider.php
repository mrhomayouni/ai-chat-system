<?php

namespace App\Support;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;

class NullAvatarProvider implements AvatarProvider
{
    public function get(Model | Authenticatable $record): string
    {
         return '';
    }
}
