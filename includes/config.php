<?php
// Local XAMPP defaults. Override using environment variables for deployment.
define("DB_HOST", getenv("PORTFOLIO_DB_HOST") ?: "127.0.0.1");
define("DB_PORT", getenv("PORTFOLIO_DB_PORT") ?: "3307");
define("DB_NAME", getenv("PORTFOLIO_DB_NAME") ?: "portfolio");
define("DB_USER", getenv("PORTFOLIO_DB_USER") ?: "root");
define("DB_PASS", getenv("PORTFOLIO_DB_PASS") ?: "");
define("BASE_URL", getenv("PORTFOLIO_BASE_URL") ?: "");
