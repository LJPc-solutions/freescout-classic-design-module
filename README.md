# Classic design module for FreeScout

FreeScout 1.8.255 introduced a new design and a built-in dark mode. This module brings back the design of FreeScout 1.8.254 for everyone on the installation.

<a href="https://www.buymeacoffee.com/Lars-" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-orange.png" alt="Buy Me A Coffee" height="60" style="height: 60px !important;width: 217px !important;" ></a>

## What it changes

While the module is active, FreeScout loads the stylesheets of 1.8.254 instead of its own. Text is set in Liberation Sans again and the icons come from Glyphicons Halflings. FreeScout 1.8.255 no longer ships those two fonts, so they come with the module.

The top bar looks like it did in 1.8.254: the search icon with its dropdown, the notifications bell first, and no appearance menu, search box or company name. The conversation list has no initials next to the customer and no heading with the folder name above it. Empty Trash and Delete All are back in the bar above the list, the folder icons are the old ones and the footer shows on the folder pages again. In the Closed and Deleted folders you still see who closed or deleted a conversation, as a small grey line under the date on wider screens.

Changes 1.8.255 made to the content of a page stay. The dashboard footer has the Spread the Word link, and the totals below the conversation list leave out "0 active".

The dark mode built into FreeScout is off for every user while the module is active. If someone picked Dark or Match my device, that choice is kept and comes back when you disable the module. A separate dark mode module keeps working if you have one active.

The customer portal and the knowledge base get the stylesheets of 1.8.254 as well, the same as before 1.8.255. Error pages keep the font of 1.8.255, because FreeScout builds those without its stylesheets.

## Installation

1. Download `latest.zip` from the [latest release](https://github.com/LJPc-solutions/freescout-classic-design-module/releases/latest).
2. Unzip it in the `Modules` folder of FreeScout. This gives you `Modules/LJPcClassicDesignModule`.
3. Activate the module on the Modules page.

For development you can clone the repository instead. The folder has to be called `LJPcClassicDesignModule`:

```
cd /path/to/freescout/Modules
git clone https://github.com/LJPc-solutions/freescout-classic-design-module.git LJPcClassicDesignModule
```

## Updating

When there is a new version, FreeScout shows an update button for the module on the Modules page. You can also replace the `Modules/LJPcClassicDesignModule` folder with the one from a newer `latest.zip` and run `php artisan freescout:clear-cache`.

## Compatibility

The module needs FreeScout 1.8.255 or later. The stylesheets are a snapshot of 1.8.254, so whatever FreeScout adds to its pages after that has no styling in the old design. We cover those parts in `Public/classic-design.css` when they show up. If a page looks off, please open an issue with a screenshot and your FreeScout version.

Other modules that were made for the 1.8.255 design can look different with this module active.

## Disabling

Deactivate the module on the Modules page. FreeScout goes back to its own design, and everyone's appearance setting applies again.

## License

AGPL-3.0, the same as FreeScout. The stylesheets are copied from FreeScout 1.8.254. The fonts have their own licenses, see [THIRD-PARTY.md](THIRD-PARTY.md).

## Custom software

Interested in a custom FreeScout module or anything else? Please let us know via [info@ljpc.nl](mailto:info@ljpc.nl?subject=Classic%20design%20module) or [www.ljpc.solutions](https://ljpc.solutions).
