# copy_to_server

Server-side files for the EEGLAB download flow and the newsletter redirect.
Not part of the Jekyll build (excluded in `_config.yml`); copy them manually
to the `sccn.ucsd.edu` web root.

```
cd /home/arno/www/html/eeglab
curl -O https://raw.githubusercontent.com/sccn/sccn.github.io/master/copy_to_server/downloadeeglab.php
curl -O https://raw.githubusercontent.com/sccn/sccn.github.io/master/copy_to_server/EEGLAB_Newsletter.php
```

## Flow

1. `https://eeglab.org/others/How_to_download_EEGLAB.html` — download form.
2. Form POSTs to `https://sccn.ucsd.edu/eeglab/downloadeeglab.php` (this file).
3. Handler logs the request, does optional mailing-list subscriptions, then
   303-redirects to `https://eeglab.org/others/Download_Success.html`.

## Install `downloadeeglab.php`

- Place in the `eeglab/` directory so it resolves to `https://sccn.ucsd.edu/eeglab/downloadeeglab.php`.
- Requires PHP with `mail()` configured (mailing-list subscriptions).
- Ensure `/var/local/eeglab/` exists and is writable by the web user
  (log file `eeglablog.txt`, kept outside the web root).

## Install `EEGLAB_Newsletter.php`

The newsletter index is maintained at `https://eeglab.org/others/newsletter.html`.
This file replaces the old copy at `https://sccn.ucsd.edu/eeglab/EEGLAB_Newsletter.php`
with a permanent (301) redirect to it, so there is only one page to update.

- Before copying, keep the old page outside the web root, for example
  `cp EEGLAB_Newsletter.php ~/EEGLAB_Newsletter.php.bak`.
- Leave the issue PDFs (`Issue1.pdf` to `Issue18.pdf`, `eeglab_news/*.pdf`) in
  place: the eeglab.org page links to them.
- Check with `curl -sI https://sccn.ucsd.edu/eeglab/EEGLAB_Newsletter.php`,
  which should show `301` and `Location: https://eeglab.org/others/newsletter.html`.

## EEGLAB files that must exist on `sccn.ucsd.edu`

The links on `Download_Success.html` point to these files/folders:

- `/eeglab/currentversion/eeglab_current.zip` — latest MATLAB release
- `/eeglab/download/daily/` — older releases archive
- `/eeglab/eeglab4.5b.teaching.tar.gz` — legacy version (MATLAB < 2014)
- `/eeglab/currentversion/eeglab_compiled_windows.exe` — compiled Windows
- `/eeglab/currentversion/eeglab_compiled_macos.zip` — compiled macOS
- `/eeglab/currentversion/eeglab_compiled_ubuntu.zip` — compiled Ubuntu (legacy)
- `/eeglab/download/daily/compiled` — older compiled versions
