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

## Record a successful deployment

After a successful run that creates a new SVN revision, the receipt job commits a record under `.github/wordpress-deployments/` on `main`. It links the SVN changeset, source commit, and Actions run. Releases and metadata updates both produce receipts. Failed deployments and successful runs with no SVN changes produce none.

GitHub Actions commits these records on behalf of `@regankhadgi` using the account’s GitHub-provided no-reply address as the author. The receipt job uses the repository’s `GITHUB_TOKEN` and is the only job with write access to GitHub contents. If it fails after SVN succeeds, rerun the failed receipt job from the original Actions run. Receipts are keyed by SVN revision.
