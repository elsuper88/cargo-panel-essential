# Changelog

All notable changes to `ralphjsmit/laravel-filament-record-finder` will be documented in this file.

## 2.0.0-beta3 - 2025-08-16

- Fix: renamed method in Filament V4.
- Table action compatibility.

## 2.0.0-beta2 - 2025-07-31

- Fix: macro binding to current object

## 1.3.7 - 2025-07-31

- Fix: macro binding to current object

## 2.0.0-beta1 - 2025-06-30

- Feat: Filament V4 support

**Known issues:**

- Action modals inside `RecordFinder` table (filament/filament#16549)

## 1.3.6 - 2025-05-26

- Feat: ability to pass custom required message to modal

## 1.3.5 - 2025-04-26

- Fix: use the `tableQuery()` to retrieve models to preserve relation scopes.

## 1.3.4 - 2025-04-22

- Fix: support for datepickers.

## 1.3.3 - 2025-03-20

- Fix: record selection by clicking on rows should disallow multiple

## 1.3.2 - 2025-03-19

- Feat: allow selecting records by clicking on the row instead of the checkbox.
- Feat: automatically resolve model label from resource if within a panel.
- Fix: prevent record finder modal from submitting when hitting enter in search box.
- Fix: disallow deleting items when disabled.

## 1.3.1 - 2025-03-19

- Fix: support `->extraHeaderAttributes()` with closure

## 1.3.0 - 2025-02-25

- Feat: Laravel 12 support

## 1.2.25 - 2025-02-10

- Fix: table pagination

## 1.2.24 - 2025-02-10

- Chore: add compatibility with Filament ^3.2.138 & Async Alpine V2

## 1.2.23 - 2025-02-08

- Add support for `->defaultState()` on record finder table actions.

## 1.2.22 - 2025-02-04

- Fix: integration with AutoTranslator

## 1.2.21 - 2025-02-04

- Feat: improve record finder by making the table also async.

## 1.2.20 - 2025-02-04

- Fix: cause tables not to be interactive anymore

## 1.2.19 - 2025-01-25

- Chore: extract render hook scopes definition to separate method.

## 1.2.18 - 2025-01-22

- Feat: add scope to render hooks.

## 1.2.17 - 2025-01-13

- Fix: automatic [AutoTranslator](https://filamentphp.com/plugins/ralphjsmit-auto-translator) support

## 1.2.16 - 2024-12-26

- Feat: ability to provide custom `RecordFinderTable` Livewire component data.

## 1.2.15 - 2024-12-18

- Chore: compatibility release with Filament `^3.2.131`.

## 1.2.14 - 2024-12-16

- Fix: compatibility with Filament ^3.2.130 after removal of Async Alpine for tables

## 1.2.13 - 2024-12-06

- Fix: improve handling of very long labels/sentences.

## 1.2.12 - 2024-11-28

- Refactor: do not use Tailwind CSS `size-` attribute to ensure pre-v3.4 compatibility.

## 1.2.11 - 2024-11-20

- Feat: add support for s`patie/laravel-translatable` in formatted attributes.

## 1.2.10 - 2024-11-14

- Feat: add `->recordUrl()` method to let selected records link to.

## 1.2.9 - 2024-11-09

- Feat: allow deleting items without opening record finder.
- Fix: filter modal closes on every Livewire request.

## 1.2.8 - 2024-10-26

- Feat: add record finder table render hooks (before + after).

## 1.2.7 - 2024-10-26

- Fix: console error "Livewire component not found in DOM" when opening modal for second time (in SPA mode).

## 1.2.6 - 2024-10-24

- Fix: preserve `x-ignore` on record finder table component

## 1.2.5 - 2024-10-24

- Feat: add Italian translations by David.
- Feat: table actions support `->recordFinderTableLivewireComponent()` method.
- Fix: do not lose HtmlString record labels when imploding.
- Fix: table action modals not being opened/lost.

## 1.2.4 - 2024-10-03

- Feat: add support for returning `HtmlString` from `getRecordLabelFromRecordUsing()` callback.
- Feat: improve stability of plugin in modals and slide-overs.

## 1.2.3 - 2024-09-27

- Fix: associate and attach action correctly handle view only relation managers.

## 1.2.2 - 2024-09-27

- Feat: ability to override Livewire RecordFinderTable component.

## 1.2.1 - 2024-09-23

- Fix: table filters with `indicateUsing()` provided by native Filament.

## 1.2.0 - 2024-09-12

- Feat: add support for affix actions (prefix & suffix actions).

## 1.1.0 - 2024-08-30

- Feat: add support for `->afterStateUpdated()`.
- Feat: add missing recordLabelAttribute() method.
- Feat: do not deselect records when searching.
- Fix: disable record finder button if form component is disabled.

## 1.0.0 - 2024-07-11

- Public release!

## 0.2.2 - 2024-07-04

- Feat: add table reset hook when closing modal.

## 0.2.1 - 2024-07-04

-Fix: undefined JS variable when emitting event with undefined property

## 0.2.0 - 2024-07-04

- Feat: implement associate & attach action.
- Refactor: reference updated AutoTranslator.

## 0.1.0 - 2024-06-11

- Initial release.
