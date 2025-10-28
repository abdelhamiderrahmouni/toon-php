<?php

declare(strict_types=1);

namespace Toon;

final class Constants
{
    // List markers
    public const string LIST_ITEM_MARKER = '-';

    public const string LIST_ITEM_PREFIX = '- ';

    // Structural characters
    public const string COMMA = ',';

    public const string COLON = ':';

    public const string SPACE = ' ';

    public const string PIPE = '|';

    // Brackets and braces
    public const string OPEN_BRACKET = '[';

    public const string CLOSE_BRACKET = ']';

    public const string OPEN_BRACE = '{';

    public const string CLOSE_BRACE = '}';

    // Literals
    public const string NULL_LITERAL = 'null';

    public const string TRUE_LITERAL = 'true';

    public const string FALSE_LITERAL = 'false';

    // Escape characters
    public const string BACKSLASH = '\\';

    public const string DOUBLE_QUOTE = '"';

    public const string NEWLINE = "\n";

    public const string CARRIAGE_RETURN = "\r";

    public const string TAB = "\t";

    // Delimiters
    public const array DELIMITERS = [
        'comma' => self::COMMA,
        'tab' => self::TAB,
        'pipe' => self::PIPE,
    ];

    public const string DEFAULT_DELIMITER = self::DELIMITERS['comma'];
}
