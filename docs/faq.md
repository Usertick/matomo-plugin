## FAQ

__I don't see the Usertick tag in Tag Manager.__

The tag needs both plugins active: Tag Manager and Usertick. Go to **Administration → System → Plugins** and activate the ones that show as inactive. On a new Matomo, Tag Manager is often inactive until someone activates it.

__Where do I find the site ID?__

In Usertick, go to **Settings → Sites** and open **Install code**. The site ID is the part of the script address between `/s/` and `.js`. You can also paste the whole install code into the tag, and the tag keeps the site ID.

__Which trigger should the tag use?__

A **Pageview** trigger that fires on every page. Usertick decides which survey shows on which page, and when, from each survey's settings, so you don't need a trigger per survey.

__Does the plugin send data from Matomo to Usertick?__

No. The plugin adds no tracker code and no database table, and Matomo makes no request to Usertick. On your site, the tag loads Usertick's script, and the answers visitors give go to your Usertick account.

__My site already has Usertick's install code. Do I need the tag?__

No. Use one or the other. If both are on a page, the tag sees the existing script and doesn't add a second one.

__Usertick's site settings show the site as not connected yet.__

Usertick marks a site connected the first time its script loads on one of the site's pages. After you publish the container, open your site in a browser once.
