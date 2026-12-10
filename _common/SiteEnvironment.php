<?php
  /*
   * Keyman is copyright (C) SIL Global. MIT License.
   *
   * Created by mcdurdin on 2026-12-09
   *
   * Define local environment variables; see documentation for each variable below. A Sentry DSN
   * looks like https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567
   */

  namespace Keyman\Site\Common;

  class SiteEnvironment {
    /**
     * Sentry DSN for error reporting for api.keyman.com, looks like
     * https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567
     */
    public static $SENTRY_DSN_API_KEYMAN_COM;
    /**
     * Sentry DSN for error reporting for help.keyman.com, looks like
     * https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567
     */
    public static $SENTRY_DSN_HELP_KEYMAN_COM;
    /**
     * Sentry DSN for error reporting for keyman.com, looks like
     * https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567
     */
    public static $SENTRY_DSN_KEYMAN_COM;
    /**
     * Sentry DSN for error reporting for keymanweb.com, looks like
     * https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567
     */
    public static $SENTRY_DSN_KEYMANWEB_COM;
    // note: status.keyman.com is Node.js, not PHP, so not included here
  }

  // Initialize with environment variables - (K8s deployment uses environment variables)

  function _getenv_siteenv($env) {
    $v = getenv($env);
    return $v === false ? '' : $v;
  }

  SiteEnvironment::$SENTRY_DSN_API_KEYMAN_COM = _getenv_siteenv('SENTRY_DSN_API_KEYMAN_COM');
  SiteEnvironment::$SENTRY_DSN_HELP_KEYMAN_COM = _getenv_siteenv('SENTRY_DSN_HELP_KEYMAN_COM');
  SiteEnvironment::$SENTRY_DSN_KEYMAN_COM = _getenv_siteenv('SENTRY_DSN_KEYMAN_COM');
  SiteEnvironment::$SENTRY_DSN_KEYMANWEB_COM = _getenv_siteenv('SENTRY_DSN_KEYMANWEB_COM');

  //
  // Optionally, for development, you can override environment variables in
  // /resources/env.inc.php, which is not stored in repository, so should
  // be copied into each of the relevant repositories:
  //
  // <?php
  //  // local definitions
  //  namespace Keyman\Site\Common;
  //  SiteEnvironment::$SENTRY_DSN_API_KEYMAN_COM = 'https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567';
  //  SiteEnvironment::$SENTRY_DSN_HELP_KEYMAN_COM = 'https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567';
  //  SiteEnvironment::$SENTRY_DSN_KEYMAN_COM = 'https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567';
  //  SiteEnvironment::$SENTRY_DSN_KEYMANWEB_COM = 'https://aabbccddeeffaabbccddeeff01234567@o1234567.ingest.sentry.io/1234567';
  //

  if(file_exists(__DIR__ . '/../resources/env.inc.php')) {
    require_once(__DIR__ . '/../resources/env.inc.php');
  }
