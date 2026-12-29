<?php

namespace NebuCli\AsciiArt\OneLineEmojis;

use NebuCli\AsciiArt\OneLineEmojis\EmojiCollection;
class Emoji
{
    public static function use(string $name): string{
        return EmojiCollection::$Emojis[$name] ?? '';
    }
}