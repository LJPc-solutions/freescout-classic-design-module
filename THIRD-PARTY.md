# Third-party files

## FreeScout

The stylesheets `Public/fonts.css`, `Public/bootstrap.css`, `Public/magic-check.css`, `Public/style.css`, `Public/bootstrap-rtl.css` and `Public/style-rtl.css` are copies of the files with the same name in `public/css` of [FreeScout](https://github.com/freescout-help-desk/freescout) 1.8.254. FreeScout is licensed under AGPL-3.0. They were changed on 2026-12-16: the path to the font files in `fonts.css` and `bootstrap.css`, and a comment at the top of each file.

`Resources/views/footer.blade.php` is the footer of `resources/views/layouts/app.blade.php` in FreeScout 1.8.254. The rules for the Spread the Word dialog at the end of `Public/classic-design.css` are taken from `public/css/style.css` of FreeScout 1.8.255.

`magic-check.css` holds the styles of the [magic-check](https://github.com/forsigner/magic-check) checkboxes (MIT license) as FreeScout ships them. FreeScout gives no separate origin for `bootstrap-rtl.css`.

## Bootstrap

`bootstrap.css` is Bootstrap 3.3.7 as adjusted by FreeScout. Its license:

```
The MIT License (MIT)

Copyright (c) 2011-2016 Twitter, Inc.

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
```

## Liberation Sans

`Public/fonts/liberation-sans`, version 2.00.1, copied from FreeScout 1.8.254. Digitized data copyright (c) 2010 Google Corporation with Reserved Font Arimo, Tinos and Cousine. Copyright (c) 2012 Red Hat, Inc. with Reserved Font Name Liberation. Licensed under the SIL Open Font License 1.1, see `Public/fonts/liberation-sans/LICENSE`.

## Glyphicons Halflings

`Public/fonts/glyphicons`, the icon font of Bootstrap 3, copied from FreeScout 1.8.254. Made by Jan Kovařík ([glyphicons.com](https://glyphicons.com)) and made available for Bootstrap free of cost, see `Public/fonts/glyphicons/README.md`.

## Yekan

Persian text uses the Yekan font. The module does not ship it: `fonts.css` loads it from `public/fonts/yekan` of FreeScout, which 1.8.255 still includes.
