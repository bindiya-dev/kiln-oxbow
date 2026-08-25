# Kiln Oxbow

A small PHP 8.3+ reservation engine implemented without a framework.

## Requirements

-   PHP 8.3 or newer
-   `ext-sqlite3`
-   Composer
-   PHPUnit for the test suite
-   No framework
-   SQLite3 is used for persistence
-   Events use the Kiln Envelope format, not JSON

## Project structure

``` text
src/
  Clock.php
  SystemClock.php
  Storage.php
  IdIssuer.php
  Priority.php
  Line.php
  Order.php
  Oxbow.php
  Engine.php
  ...
bin/
  oxbow
tests/
  ...
README.md
DESIGN.md
composer.json
```

The SQLite database is created at runtime and must not be committed to
Git.

## PHP setup

Check PHP:

``` bash
php -v
```

Check SQLite3:

``` bash
php -m | grep -i sqlite
```

On Windows PowerShell:

``` powershell
php -m | Select-String sqlite
```

If `sqlite3` is missing, enable/install the PHP SQLite3 extension for
the PHP installation being used.

## Install dependencies

``` bash
composer install
```

If the project already contains `vendor/`, this step can be skipped.

## Run tests

Linux/macOS:

``` bash
./vendor/bin/phpunit
```

Windows:

``` powershell
.\vendor\bin\phpunit
```

Individual test files can be run while developing, for example:

``` bash
./vendor/bin/phpunit tests/OxbowTest.php
./vendor/bin/phpunit tests/EnvelopeTest.php
```

## CLI

The application entry point is `bin/oxbow`.

The CLI must support these operations required by the brief:

``` text
seed
open
commit
abort
```

Run it with PHP:

``` bash
php bin/oxbow
```

Use the command help implemented by the CLI to see the exact arguments:

``` bash
php bin/oxbow --help
```

The database path should be supplied/configured by the CLI
implementation and created at runtime.

## Persistence

The storage layer uses the PHP `SQLite3` class.

The database is configured for WAL mode. Stock, held quantities,
thimbles, and reservation state are rebuilt from the event log when
replay is required.

The event log uses the Kiln Envelope:

``` text
KILN1
{TYPE}
{UNIX_SECONDS}
{N}
{PAYLOAD}
```

No JSON encoding, JSON decoding, PHP serialization, or `var_export()` is
used for events.

## Core behaviour

-   `openOxbow()` creates a reservation without decreasing on-hand
    stock.
-   Available stock is `on_hand - held`.
-   Normal priority is blocked during the 02:00:00 inclusive to 04:00:00
    exclusive quiet hour in Asia/Kolkata.
-   Ember priority bypasses the quiet hour but cannot oversell.
-   Commit decreases on-hand and held quantities.
-   Abort releases held quantities without changing on-hand.
-   Illegal terminal transitions throw `OxbowGone`.
-   Reservation IDs are strings, including the valid value `"0"`.
-   SKU values remain strings, so `"8"` and `"08"` are different
    products.
-   Concurrent opens use SQLite locking/transactions so two processes
    cannot oversell the same stock.
-   `replayKiln()` rebuilds state from the event stream and uses
    `Generator::throw()` for corrupt envelopes.

## Splice-8

Multiple lines are processed in the exact Splice-8 order defined by the
assessment. The sorter must not replace this with FIFO, FEFO, or
quantity-descending ordering.

The required worked-example order is:

``` text
MUG, JAR, CUP, PLATE, 8, BOWL, VASE, 08
```

## Testing checklist

Before submission, verify:

-   Splice-8 worked fixture
-   SKU `"8"` versus `"08"`
-   quiet-hour behaviour with a fake Clock
-   Ember during quiet hour
-   reservation ID `"0"`
-   commit/abort illegal transitions
-   corrupt envelope causes `Generator::throw()`
-   replay after a crash between event append and snapshot update
-   concurrent oversell using two PHP processes
-   CLI seed/open/commit/abort

## Git checklist

The repository must contain at least five commits.

The first commit message must be exactly:

``` text
chore: kiln oxbow skeleton
```

Do not commit:

-   runtime SQLite database files
-   `.idea/`
-   `node_modules/`
-   unrelated framework scaffolding
