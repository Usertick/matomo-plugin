<?php

/**
 * Usertick for Matomo.
 *
 * @link https://usertick.com
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\Usertick\Template\Tag;

use Piwik\Piwik;
use Piwik\Plugins\TagManager\Template\Tag\BaseTag;
use Piwik\Plugins\Usertick\SiteId;
use Piwik\Settings\FieldConfig;
use Piwik\Validators\NotEmpty;

/**
 * Usertick: website surveys and feedback. On fire, the tag adds the site's Usertick file,
 * https://cdn.usertick.com/s/<site ID>.js, which carries the site's live surveys (UsertickTag.web.js).
 */
class UsertickTag extends BaseTag
{
    public function getName()
    {
        return Piwik::translate('Usertick_TagName');
    }

    public function getDescription()
    {
        return Piwik::translate('Usertick_TagDescription');
    }

    public function getHelp()
    {
        return Piwik::translate('Usertick_TagHelp');
    }

    public function getCategory()
    {
        return self::CATEGORY_ANALYTICS;
    }

    public function getIcon()
    {
        return 'plugins/Usertick/images/usertick.svg';
    }

    public function getParameters()
    {
        return array(
            $this->makeSetting('usertickSiteId', '', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
                $field->title = Piwik::translate('Usertick_SiteIdTitle');
                $field->description = Piwik::translate('Usertick_SiteIdDescription');
                $field->customFieldComponent = self::FIELD_VARIABLE_COMPONENT;
                $field->validators[] = new NotEmpty();
                // The field takes the site ID or the whole install code and keeps only the ID.
                $field->validate = function ($value) {
                    if (!SiteId::isVariable($value) && SiteId::fromInput($value) === null) {
                        throw new \Exception(Piwik::translate('Usertick_SiteIdInvalid'));
                    }
                };
                $field->transform = function ($value) {
                    $siteId = SiteId::fromInput($value);
                    return $siteId === null ? trim((string) $value) : $siteId;
                };
            }),
        );
    }
}
