# copy_to_server

Server-side files for the EEGLAB download flow and the newsletter redirect.
Not part of the Jekyll build (excluded in `_config.yml`); copy them manually
to `/home/arno/www/html/eeglab` on `sccn.ucsd.edu`.

Each file has its own install commands below. Run only those of the file you
update, so that installing one never replaces the other. The commands back up
the live file first (a new dated copy each time, so a second run cannot
overwrite the first backup) and stop if a step fails. `curl -f` refuses to
save an error page, for example a 404 when the file is not on `master` yet.

## Flow

1. `https://eeglab.org/others/How_to_download_EEGLAB.html` — download form.
2. Form POSTs to `https://sccn.ucsd.edu/eeglab/downloadeeglab.php` (this file).
3. Handler logs the request, does optional mailing-list subscriptions, then
   303-redirects to `https://eeglab.org/others/Download_Success.html`.

## Install `downloadeeglab.php`

The copy on `master` still turns `display_errors` on (the "Temporary
debugging" lines at the top). Compare it with the live file before replacing
it, which changes nothing on the server:

```
cd /home/arno/www/html/eeglab &&
curl -fsS https://raw.githubusercontent.com/sccn/sccn.github.io/master/copy_to_server/downloadeeglab.php | diff downloadeeglab.php -
```

Then install it:

```
cd /home/arno/www/html/eeglab &&
cp -p downloadeeglab.php ~/downloadeeglab.php.$(date +%Y%m%d-%H%M%S).bak &&
curl -fO https://raw.githubusercontent.com/sccn/sccn.github.io/master/copy_to_server/downloadeeglab.php
```

- Place in the `eeglab/` directory so it resolves to `https://sccn.ucsd.edu/eeglab/downloadeeglab.php`.
- Requires PHP with `mail()` configured (mailing-list subscriptions).
- Ensure `/var/local/eeglab/` exists and is writable by the web user
  (log file `eeglablog.txt`, kept outside the web root).

## Install `EEGLAB_Newsletter.php`

The newsletter index is maintained at `https://eeglab.org/others/newsletter.html`.
This file replaces the old copy at `https://sccn.ucsd.edu/eeglab/EEGLAB_Newsletter.php`
with a redirect to it, so there is only one page to update.

```
cd /home/arno/www/html/eeglab &&
cp -p EEGLAB_Newsletter.php ~/EEGLAB_Newsletter.php.$(date +%Y%m%d-%H%M%S).bak &&
curl -fO https://raw.githubusercontent.com/sccn/sccn.github.io/master/copy_to_server/EEGLAB_Newsletter.php
```

- The first backup (the oldest `~/EEGLAB_Newsletter.php.*.bak`) is the old
  page, with the per-issue Mailchimp, YouTube and article links. Keep it.
- The redirect is temporary (302) on purpose: unlike a 301, browsers do not
  keep it by default, so the old page can come back if needed. Change it to
  301 in the file once the per-issue links are settled (sccn/sccn.github.io#61).
- Leave the issue PDFs (`Issue1.pdf` to `Issue18.pdf`, `eeglab_news/*.pdf`) in
  place: the eeglab.org page links to them.
- Check with `curl -sI https://sccn.ucsd.edu/eeglab/EEGLAB_Newsletter.php`,
  which should show `302` and `Location: https://eeglab.org/others/newsletter.html`.

## EEGLAB files that must exist on `sccn.ucsd.edu`

The links on `Download_Success.html` point to these files/folders:

- `/eeglab/currentversion/eeglab_current.zip` — latest MATLAB release
- `/eeglab/download/daily/` — older releases archive
- `/eeglab/eeglab4.5b.teaching.tar.gz` — legacy version (MATLAB < 2014)
- `/eeglab/currentversion/eeglab_compiled_windows.exe` — compiled Windows
- `/eeglab/currentversion/eeglab_compiled_macos.zip` — compiled macOS
- `/eeglab/currentversion/eeglab_compiled_ubuntu.zip` — compiled Ubuntu (legacy)
- `/eeglab/download/daily/compiled` — older compiled versions
