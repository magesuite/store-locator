# MageSuite_StoreLocator

## Overview

- Module: `MageSuite_StoreLocator`
- Namespace: `MageSuite\StoreLocator`
- Package: `creativestyle/magesuite-store-locator` (replaces `creativestyle/magesuite-store-locator-graph-ql`)
- GitLab repo: `magesuite/store-locator`
- Project: reusable MageSuite module
- Depends on:
  - `Magento_InventoryInStorePickup`: sources as pickup locations, `Mapper`, `GetIsPickupLocationActive`
  - `Magento_Webapi`: the anonymous REST endpoints
  - `MageSuite_GoogleApi` (composer only, not in `module.xml`): Geocoding and Place Autocomplete resolvers, Maps script tag view model
  - `MageSuite_ThemeHelpers` (not declared): icon blocks in the page layout
  - theme-creativeshop: the store locator JS (`src/MageSuite_StoreLocator/web/js/store-locator/`), styles and consent overlay
- Admin config: MageSuite tab, section `store_locator`
- ACL: `MageSuite_StoreLocator::configuration`
- Config reader: `Helper/Configuration.php`
- Docs: Confluence page linked in `README.md`
- Coverage: written from branch `feat/MGS-5813/move-logic-from-graphql` (REST instead of GraphQL); the frontend JS in theme-creativeshop was not reviewed

## Summary

Provides the storefront store locator page (`/storelocator`) that shows MSI inventory sources of a stock as stores on a Google Map, with address search and autocomplete. Store data and Google geocoding/autocomplete are served by three anonymous REST endpoints (`/V1/store-locator/...`) that replaced the former GraphQL module, with store data cached in its own cache type. It also adds a `url` field to inventory sources and a CSV import entity "Sources (store locator)" for creating sources and linking them to stocks.

## Features

### 1. Store locator page

- Entry: route `storelocator` (`etc/frontend/routes.xml`) -> `Controller/Index/Index.php`; layout `view/frontend/layout/storelocator_index_index.xml`, template `view/frontend/templates/storelocator.phtml` with view models `MageSuite\GoogleApi\Model\ViewModel\ScriptTag` and `Model/ViewModel/RestEndpoints.php`; `etc/frontend/di.xml` adds the action to `ScriptTag::actionsWithScriptTag` so the Maps script loads
- Config: `store_locator/page/is_enabled` (default `1`), `meta_title`, `meta_description`
- Logic:
  - disabled page redirects to the store base URL
  - the template passes endpoint URLs as `data-pickup-locations-url`, `data-address-location-url` and the autocomplete `restUrl`; built as `<base url>rest/<store code>/V1/...`
  - containers `before.store.locator` / `after.store.locator` for CMS content; page type in `etc/frontend/page_types.xml`
- Gotchas:
  - `etc/csp_whitelist.xml` allows `maps.googleapis.com` for script, img and connect
  - the checked-out theme-creativeshop branch still calls `<base>graphql`; the REST-based JS is on the theme branch of the same ticket

### 2. REST endpoints (MGS-5813)

- Why: remove the GraphQL dependency from the store locator
- Entry: `etc/webapi.xml`, all `anonymous`:
  - `GET /V1/store-locator/pickup-locations` -> `Model/PickupLocationsManagement.php`
  - `POST /V1/store-locator/address-location` (`query`, `country`) -> `Model/AddressLocationManagement.php`
  - `POST /V1/store-locator/address-autocomplete` (`query`, `country`) -> `Model/AddressAutocompleteManagement.php`
- Logic:
  - output processors in `etc/webapi_rest/di.xml` (`Model/Webapi/*OutputProcessor.php`) emit camelCase keys (`contactName`, `pickupLocationCode`, ...) to keep the payload of the former GraphQL query
  - pickup locations without latitude/longitude are skipped and logged
  - geocoding returns the first result whose `types` does not contain `country`, else no coordinates
  - countries: request `country`, else `store_locator/configuration/country_id` (multiselect), resolved in `Service/CountryResolver.php`
    - autocomplete sends all of them as `country:XX|country:YY` components
    - geocoding sends `components` only for a single country, because Google Geocoding rejects repeated `country` filters; with several countries it skips results whose `address_components` country is not configured
  - Google statuses other than `OK`/`ZERO_RESULTS` are logged with the Google message and a generic error is returned (`Service/GoogleApiResponseValidator.php`)
- Gotchas:
  - geocoding/autocomplete were switched from GET to POST in MGS-5813 (reason not in the ticket)
  - the endpoints answer even when the page is disabled and have no rate limit, so they proxy Google API calls on the shop's key for anyone
  - `GetPickupLocationsByStockId::execute()` still accepts a `$query` (city prefix / exact postcode, accent-insensitive) from the GraphQL search; no production caller passes it

### 3. Stock and availability selection

- Entry: `Model/GetPickupLocationsByStockId.php`; `Model/PickupLocationsManagement::resolveStockId()`
- Config: `store_locator/configuration/stock_id` (empty = stock assigned to the current website), `store_locator/configuration/availability_mode` (default `show_enabled_only`, radio images via `Block/Adminhtml/Form/Field/AvailabilityMode.php` + `view/adminhtml/web/js/modes.js`)
- Logic:
  - only enabled sources, ordered by stock link priority
  - `show_enabled_only` also requires "Use as Pickup Location" (`GetIsPickupLocationActive`); `show_all` ignores it
  - source `frontend_name` falls back to the source name (`Model/PickupLocation/Mapper/PreProcessor/FrontendName.php`, `Mapper` `preProcessors` in `etc/di.xml`)

### 4. Pickup locations cache (MGS-5813)

- Entry: cache type `store_pickup_locations` (`etc/cache.xml`, `Model/Cache/Type/PickupLocations.php`), `Model/Cache/PickupLocationsCache.php`; key `store_locator_pickup_locations_<store id>_<stock id>`
- Logic: the whole cache type is flushed by
  - after plugins (global `etc/di.xml`): `SourceRepositoryInterface::save` (sortOrder 40), `StockSourceLinksSaveInterface::execute`, `StockSourceLinksDeleteInterface::execute`, `StockRepositoryInterface::deleteById`, `ReplaceSalesChannelsForStockInterface::execute`, `Model/Import/Source::importData` (all sortOrder 10)
  - `Observer/FlushPickupLocationsCacheOnConfigChange.php` on `admin_system_config_changed_section_store_locator` when `stock_id` or `availability_mode` changed
- Gotchas:
  - direct DB writes to `inventory_source` or stock links (other imports, scripts) leave stale data until the cache type is cleaned

### 5. Source URL attribute

- Entry: `etc/extension_attributes.xml` (`url` on `SourceInterface` and `PickupLocationInterface`); plugins on `SourceRepositoryInterface`: `afterGetList` (10), `afterGet` (20), `beforeSave` (30) copying between the extension attribute and the `url` column; admin field in `view/adminhtml/ui_component/inventory_source_form.xml` (`contact_info` fieldset)
- DB: `inventory_source.url` (`etc/db_schema.xml`)
- Logic: `Mapper` `map` item copies `extension_attributes.url` to the pickup location

### 6. Source import

- Entry: import entity `inventory_source` "Sources (store locator)" (`etc/import.xml`) -> `Model/Import/Source.php`; columns from the `validColumnNames` DI argument
- Logic:
  - columns: `source_code`, `name`, `description`, `latitude`, `longitude`, `country_id`, `city`, `street`, `postcode`, `url`, `stock_name`; required `source_code`, `name`, `country_id`, `postcode`
  - writes `inventory_source` with `insertOnDuplicate`; `stock_name` (matched by stock name) creates a `inventory_source_stock_link` with priority by row order
  - append and replace behave the same; delete does nothing
- Gotchas:
  - bypasses `SourceRepository`, so no source plugins or events run
  - columns missing from the CSV are written as NULL over existing values
  - `insertOnDuplicate` is against the coding standards (auto-increment burn); created/updated counters always count rows as updated

## Known inaccuracies

- `etc/module.xml` does not sequence `MageSuite_GoogleApi`, `Magento_ImportExport` or `MageSuite_ThemeHelpers`, although their classes are used
- `etc/adminhtml/system.xml` re-declares the `magesuite` tab

## Tests

- `Test/Integration/Api/PickupLocationsManagementTest.php`: REST payload shape, skipped locations without coordinates, website stock fallback, cache refresh after source save
- `Test/Integration/Model/GetPickupLocationsByStockIdTest.php`: availability modes, query matching
- `Test/Integration/Model/AddressLocationManagementTest.php`, `AddressAutocompleteManagementTest.php`, `Service/CountryResolverTest.php`: Google response handling (mocked), country components, error logging
- `Test/Integration/Model/Import/SourceTest.php`: import of `_files/import.csv`
- Run as in `mgs-cli` with `vendor/bin/phing tests:integration -Dfolder=vendor/creativestyle/magesuite-store-locator/Test/Integration/`
- Not covered: controller, config-change observer, other cache flush plugins, frontend JS
