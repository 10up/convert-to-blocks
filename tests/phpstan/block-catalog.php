<?php
/**
 * Declares the Block Catalog constant MigrationAgent reads, for PHPStan.
 *
 * The bulk migration's --catalog option filters posts by Block Catalog's
 * taxonomy (block-catalog.php defines it), and MigrationCommand::start()
 * refuses that option unless Block Catalog is active.
 *
 * @package convert-to-blocks
 */

define( 'BLOCK_CATALOG_TAXONOMY', 'block-catalog' );
