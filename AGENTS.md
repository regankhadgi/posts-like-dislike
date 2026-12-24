# Posts Like Dislike

Maintain the free WordPress plugin in this repository. GitHub `main` is the development source. The GitHub Actions release workflows publish to the WordPress.org plugin directory under the slug `posts-like-dislike`.

- [GitHub repository](https://github.com/regankhadgi/posts-like-dislike)
- [Plugin directory listing](https://wordpress.org/plugins/posts-like-dislike/)
- [WordPress.org SVN](https://plugins.svn.wordpress.org/posts-like-dislike/)
- [Release workflow instructions](.github/workflows/AGENTS.md)

## Code and distribution

- Save generated reports and project documentation in the `.agents/` directory at this repository root by default. This directory is excluded from release packages.
- `posts-like-dislike.php` loads the plugin and defines its version and asset paths.
- `inc/classes/` contains the activation, settings, hooks, AJAX, and enqueue code. `inc/cores/` and `inc/views/` handle rendering and templates.
- `css/`, `js/`, `fonts/`, `images/`, and `languages/` ship with the plugin. The directory banners, icons, and screenshots are in `.wordpress-org/` and deploy to SVN `assets/`.
- `readme.txt` drives the WordPress.org listing and changelog. Keep the plugin header version, `PLD_VERSION`, and the readme stable tag in sync. Keep `Requires at least` in sync between the plugin header and readme.
- Work directly with the committed PHP and assets. The plugin has no build step. Preserve compatibility with the WordPress versions declared in `readme.txt` and with existing settings, vote data, hooks, and the `[posts_like_dislike]` shortcode.
- Use WordPress APIs for input validation, sanitizing, escaping, nonces, and capability checks. Keep the `posts-like-dislike` text domain for translatable strings.

## Verification

For personal GitHub contribution credit, use `git var GIT_AUTHOR_IDENT` to check that your commit author email is linked to your GitHub account. Contributions from this repository appear after qualifying commits land on `main`.

Run these checks from the plugin root.

```sh
git ls-files -z -- '*.php' | xargs -0 -n 1 php -l
git diff --check
```

Before every release, verify on the minimum supported WordPress version (6.0) and the [latest stable WordPress release](https://api.wordpress.org/core/stable-check/1.0/). Check the Posts Like Dislike settings page, automatic button placement, the shortcode, and vote and undo behavior for signed-in and signed-out visitors. Check an upgrade from the currently published version with existing votes and settings.

After testing passes, set `Tested up to` in `readme.txt` to the latest stable major.minor version. Run `bash .github/check-tested-up-to.sh` before tagging or publishing metadata. Both deployment workflows enforce this check.

## Imported history

Git tags `1.0.0` through `1.1.6` record the exact file snapshots in SVN at revision `3886575`. SVN `tags/1.0.6` is empty and its Git tag intentionally has an empty tree. The import also synced SVN `trunk/` and moved its companion SVN `assets/` into `.wordpress-org/`. Keep imported tags intact and use new versions for future releases.
