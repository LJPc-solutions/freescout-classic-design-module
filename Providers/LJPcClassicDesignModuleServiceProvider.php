<?php

namespace Modules\LJPcClassicDesignModule\Providers;

use Eventy;
use Illuminate\Support\ServiceProvider;
use Module;

class LJPcClassicDesignModuleServiceProvider extends ServiceProvider
{
    const ALIAS = 'ljpcclassicdesignmodule';

    /** Stylesheets in public/css of FreeScout that this module replaces with its 1.8.254 copies (same file name). */
    const REPLACED_STYLESHEETS = ['fonts.css', 'bootstrap.css', 'magic-check.css', 'style.css', 'bootstrap-rtl.css', 'style-rtl.css'];

    /** Stylesheets in public/css of FreeScout that did not exist in 1.8.254 and are left out. */
    const DROPPED_STYLESHEETS = ['dark.css'];

    /** Default theme colour of 1.8.255 and the one of 1.8.254. */
    const THEME_COLOR_DARK = '#16181d';
    const THEME_COLOR_LIGHT = '#ffffff';

    protected $defer = false;

    /** @var bool|null Whether the public files of the module can be reached, see assetsAvailable(). */
    private static $assetsAvailable = null;

    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', self::ALIAS);
        $this->hooks();
    }

    public function hooks()
    {
        // The 1.8.254 stylesheets in place of the 1.8.255 ones, without dark.css.
        Eventy::addFilter('stylesheets', function ($styles) {
            return self::replaceStylesheets($styles);
        });

        // Puts the notifications bell back in front of the right-hand menu (see the file).
        Eventy::addFilter('javascripts', function ($javascripts) {
            if (!is_array($javascripts) || !self::assetsAvailable() || !self::hasMainScript($javascripts)) {
                return $javascripts;
            }
            $javascripts[] = Module::getPublicPath(self::ALIAS).'/js/classic-design.js';

            return $javascripts;
        });

        // The browser bar colour of 1.8.254. A colour set by another module stays.
        Eventy::addFilter('layout.theme_color', function ($color) {
            if (self::assetsAvailable() && strtolower(trim((string) $color)) === self::THEME_COLOR_DARK) {
                return self::THEME_COLOR_LIGHT;
            }

            return $color;
        });

        // No dark mode while the module is active. The server adds the dm class to <html> for "Dark",
        // and a script at the top of <head> adds it for "Match my device"; this runs after both, before
        // the page is drawn. data-fs-mode="light" stops main.js from switching it on again. The
        // fs_color_mode cookie is left alone, so the choice of the user comes back when the module is disabled.
        Eventy::addAction('layout.head', function () {
            if (!self::assetsAvailable()) {
                return;
            }
            echo '<script'.\Helper::cspNonceAttr().'>'
                .'document.documentElement.classList.remove("dm");'
                .'document.documentElement.setAttribute("data-fs-mode","light");'
                .'</script>';
        });

        // 1.8.255 hides the footer on the folder pages of a mailbox, 1.8.254 only on the mailbox page
        // itself. The layout has no hook inside #app, so the footer is printed after it and moved in.
        Eventy::addAction('layout.body_bottom', function () {
            if (!self::assetsAvailable()
                || \Route::currentRouteName() !== 'mailboxes.view.folder'
                || !empty(request()->x_embed)
                || !empty(app('view')->yieldContent('no_footer'))
            ) {
                return;
            }
            echo view(self::ALIAS.'::footer')->render();
        });

        // New Conversation and Mailbox Settings back in the bar below the folders (see the view).
        Eventy::addAction('mailbox.after_sidebar_buttons', function () {
            if (self::assetsAvailable()) {
                echo view(self::ALIAS.'::sidebar-buttons')->render();
            }
        });

        // Every rule in classic-design.css starts with body.classic-design.
        // Spaces around the class, as other modules echo their classes without one.
        Eventy::addAction('body.class', function () {
            if (self::assetsAvailable()) {
                echo ' classic-design ';
            }
        });
    }

    /**
     * Replaces the stylesheets of FreeScout with the 1.8.254 copies of this module, in place, so the order
     * stays the same and stylesheets added by other modules still come after them. Leaves out dark.css and
     * adds classic-design.css right after style.css. Other entries are kept as they are.
     *
     * @param array $styles paths relative to the public folder, e.g. /css/style.css
     *
     * @return array
     */
    public static function replaceStylesheets($styles)
    {
        if (!is_array($styles) || !self::assetsAvailable()) {
            return $styles;
        }

        $public_path = Module::getPublicPath(self::ALIAS);
        $result = [];

        foreach ($styles as $style) {
            $core_name = self::coreStylesheetName($style);

            if ($core_name !== null && in_array($core_name, self::DROPPED_STYLESHEETS, true)) {
                continue;
            }
            if ($core_name !== null && in_array($core_name, self::REPLACED_STYLESHEETS, true)) {
                $result[] = $public_path.'/'.$core_name;
                if ($core_name === 'style.css') {
                    $result[] = $public_path.'/classic-design.css';
                }
                continue;
            }
            $result[] = $style;
        }

        return $result;
    }

    /**
     * File name of a stylesheet in public/css of FreeScout ("/css/style.css" gives "style.css"),
     * or null for anything else, such as the stylesheets of modules.
     *
     * @param mixed $path
     *
     * @return string|null
     */
    private static function coreStylesheetName($path)
    {
        if (is_string($path) && preg_match('#^/css/([A-Za-z0-9._-]+\.css)$#', $path, $matches)) {
            return strtolower($matches[1]);
        }

        return null;
    }

    /**
     * Whether the list is the one of the main layout: other pages call the same filter for one extra file.
     *
     * @param array $javascripts
     *
     * @return bool
     */
    private static function hasMainScript(array $javascripts)
    {
        foreach ($javascripts as $javascript) {
            if ($javascript === '/js/main.js') {
                return true;
            }
        }

        return false;
    }

    /**
     * FreeScout creates the public/modules/ljpcclassicdesignmodule symlink when the module is activated.
     * Until it exists, the combined stylesheet can't be built from the module files, and FreeScout would
     * leave out all stylesheets. So nothing changes until the files can be found.
     *
     * @return bool
     */
    public static function assetsAvailable()
    {
        if (self::$assetsAvailable === null) {
            self::$assetsAvailable = file_exists(public_path().Module::getPublicPath(self::ALIAS).'/classic-design.css');
        }

        return self::$assetsAvailable;
    }

    public function register()
    {
        //
    }

    public function provides()
    {
        return [];
    }
}
