<?php

/**
 * Usertick for Matomo.
 *
 * @link https://usertick.com
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\Usertick;

/**
 * Reads a Usertick site ID from what a person pastes: the site ID itself, or the whole install code, whose script
 * address carries it (https://cdn.usertick.com/s/<site ID>.js). The ID comes back in lower case.
 */
class SiteId
{
    public const PATTERN = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

    /**
     * @param mixed $input
     * @return string|null The site ID, or null when the input holds none.
     */
    public static function fromInput($input)
    {
        if (!is_scalar($input)) {
            return null;
        }
        $value = strtolower(trim((string) $input));
        if (preg_match('~cdn\.usertick\.com/s/(' . self::PATTERN . ')\.js~', $value, $match)) {
            return $match[1];
        }
        if (preg_match('~^' . self::PATTERN . '$~', $value)) {
            return $value;
        }
        return null;
    }

    /**
     * A Tag Manager variable, such as {{SiteIdFromDataLayer}}, resolves on the page; the tag reads its value there.
     *
     * @param mixed $input
     */
    public static function isVariable($input)
    {
        return is_scalar($input) && strpos((string) $input, '{{') !== false;
    }
}
