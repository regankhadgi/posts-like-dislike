# WordPress.org deployment

The workflows use the 10up WordPress.org deploy and asset update actions from the reference repository. The workflow pins each action to a commit. Review upstream changes when updating a pin.

- [Plugin Deploy action](https://github.com/10up/action-wordpress-plugin-deploy)
- [Readme and Assets Update action](https://github.com/10up/action-wordpress-plugin-asset-update)
- [Reference workflows](https://github.com/wpshuffle/frontend-post-submission-manager-lite/tree/main/.github/workflows)

## Set up SVN access

In GitHub repository settings, open **Secrets and variables → Actions** and add these repository secrets.

- `SVN_USERNAME` is a WordPress.org username with commit access to `posts-like-dislike`.
- `SVN_PASSWORD` is the SVN-specific password generated under **Account & Security → SVN credentials** in that account’s WordPress.org profile.

Store both values in GitHub Actions secrets and keep them out of source, workflow inputs, and logs. [WordPress.org SVN access documentation](https://make.wordpress.org/meta/handbook/tutorials-guides/svn-access/)

## Publish a plugin version

1. Update the version in the header of `posts-like-dislike.php`, the `PLD_VERSION` constant, and `Stable tag` in `readme.txt`. Add the changelog entry and update `Tested up to` after compatibility testing.
2. Run the checks in the [root AGENTS.md](../../AGENTS.md) and merge the release commit into `main`.
3. Fetch `origin`, tag the release commit with the matching numeric version, then push that tag. The following commands assume the `1.1.7` release commit is at the tip of `main`.

   ```sh
   git fetch origin main
   git tag -a 1.1.7 origin/main -m "Release 1.1.7"
   git push origin refs/tags/1.1.7
   ```

4. Watch [Deploy to WordPress.org](https://github.com/regankhadgi/posts-like-dislike/actions/workflows/deploy.yml). The workflow checks the version and PHP syntax, then deploys plugin files to SVN `trunk/` and `tags/<version>/`. It deploys directory assets to SVN `assets/`. Export exclusions are in `.gitattributes`.
5. If WordPress.org Release Confirmation is enabled, approve the pending release in the WordPress.org Release Management dashboard. Verify the version and download on the plugin directory page after WordPress.org updates it. [Release confirmation documentation](https://developer.wordpress.org/plugins/wordpress-org/release-confirmation-emails/)

If a run fails, check SVN before retrying. Rerun the job for the same tag if the SVN release tag is absent and the failure is resolved. If SVN already contains the tag, inspect the published or pending release and use a new version for code corrections.

## Update listing metadata

For readme edits and directory images for the current release, merge the edits into `main` and run [Update WordPress.org readme and assets](https://github.com/regankhadgi/posts-like-dislike/actions/workflows/wporg-assets-readme.yml) manually from `main`. Keep the stable tag on the current SVN release and review the readme and images for anything intended for an upcoming version.

The action copies `readme.txt` and `.wordpress-org/` only. It updates the readme in SVN trunk and can update the stable tag’s readme. WordPress.org can lock tagged readmes when Release Confirmation is enabled. If the directory rejects a tagged readme change, publish the readme with the next plugin version. Verify the listing after the run.

Both workflows share an SVN concurrency group. Let the active run finish before dispatching another update or pushing another release tag.

## Test a release without publishing

1. On a temporary branch based on `main`, scope the release workflow’s push trigger and job condition to that branch. Set `VERSION` to an unused version, use it in the preflight in place of `GITHUB_REF_NAME`, and match the branch’s plugin header, `PLD_VERSION`, and stable tag to it. In the preview preflight, check that `origin/main` is an ancestor of `HEAD`.
2. Check that `SVN_USERNAME` and `SVN_PASSWORD` are available in a separate runner step that reports presence only. In the deploy action step, set `dry-run: true` and `generate-zip: true` and pass placeholder SVN credentials. The pinned action checks for nonempty credential values even in dry-run mode.
3. Check the staged ZIP and compare the latest plugin SVN revision and stable tag before and after the run. Remove the temporary branch after the test. A dry run verifies packaging and SVN staging. Live SVN write access is verified when a release commits successfully.

The [December 23, 2026 dry run](https://github.com/regankhadgi/posts-like-dislike/actions/runs/51290300145) passed the secret presence, version, PHP syntax, SVN staging, and ZIP checks. SVN stayed at revision `3716341` with stable tag `1.1.6`.
