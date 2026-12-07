<?php

/*
|---------------------------------------------------------------------------
| AMOUR.COM — deployment safety shim
|---------------------------------------------------------------------------
|
| If the repository root is (mis)configured as the document root — e.g. the
| Git deployment cloned the repository straight into ~/public_html — there is
| no index file at the webroot and the site returns 403 Forbidden.
|
| This shim forwards the request into public_html/, whose front controller
| (public_html/index.php) resolves ../trustheart_app correctly in every
| layout. When the documented split-install is used (public_html/ IS the
| document root), this file sits above the webroot and is never executed.
|
*/

require __DIR__.'/public_html/index.php';
