<?php

/**
 * Usertick for Matomo.
 *
 * @link https://usertick.com
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\Usertick;

/**
 * Usertick's tag for Matomo Tag Manager (Template/Tag/UsertickTag.php), which Tag Manager finds in every active plugin.
 * The tag adds the site's Usertick file to the pages it fires on. The plugin adds no database table, no tracker code
 * and no request from Matomo to Usertick.
 */
class Usertick extends \Piwik\Plugin
{
    public function isTrackerPlugin()
    {
        return false;
    }
}
