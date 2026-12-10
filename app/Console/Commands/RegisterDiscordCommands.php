<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\RainCommand;
use App\Queries\Discord;
use App\Queries\DiscordSilence;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('discord:register-commands')]
#[Description('Register the /rain, /snow, /dry and /silent slash commands with Discord')]
class RegisterDiscordCommands extends Command
{
    public function handle(Discord $discord): int
    {
        $discord->registerCommands();

        $this->info('Registered: '.implode(', ', [...array_map(fn (RainCommand $command): string => '/'.$command->value, RainCommand::cases()), '/'.DiscordSilence::COMMAND]).'.');

        return self::SUCCESS;
    }
}
