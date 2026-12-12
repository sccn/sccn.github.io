<?php
/******************************************************************************
* The EEGLAB newsletter index moved to eeglab.org (sccn/sccn.github.io#61).
* This file replaces the old copy of the page on sccn.ucsd.edu so that only
* one copy is maintained. The issue PDFs and the pages under eeglab_news/
* stay on sccn.ucsd.edu: the eeglab.org page links to the PDFs.
*
* 302 (temporary) on purpose: unlike a 301, browsers do not keep it by
* default, so the old page can come back if needed. Change it to 301 once
* the per-issue links are settled.
******************************************************************************/

header('Location: https://eeglab.org/others/newsletter.html', true, 302);
exit;
