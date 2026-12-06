/*
 * Usertick for Matomo.
 *
 * @link https://usertick.com
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

(function () {
  return function (parameters, TagManager) {
    this.fire = function () {
      // The site's own Usertick file carries its live surveys; a page that loads it already keeps that copy. A
      // variable can resolve to the site ID or to the whole install code, whose script address carries the ID.
      var siteId = String(parameters.get('usertickSiteId') || '').trim().toLowerCase();
      var inCode = siteId.match(/cdn\.usertick\.com\/s\/([0-9a-f-]{36})\.js/);
      if (inCode) {
        siteId = inCode[1];
      }
      if (!/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/.test(siteId)) {
        return;
      }
      if (document.querySelector('script[src*="cdn.usertick.com/s/"]')) {
        return;
      }
      var script = document.createElement('script');
      script.async = true;
      script.src = 'https://cdn.usertick.com/s/' + siteId + '.js';
      (document.head || document.documentElement).appendChild(script);
    };
  };
}());
