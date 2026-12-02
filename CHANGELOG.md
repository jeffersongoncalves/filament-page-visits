# Changelog

All notable changes to this project will be documented in this file.

## 3.3.0 - 2026-12-02

### Changed

- Metrics page: the nine charts are drawn with ApexCharts (leandrocfe/filament-apex-charts) instead of Chart.js, through a new `PageVisitsChart` base that turns each widget's `getData()` into ApexCharts options. Doughnuts become donuts, the traffic trends area charts; status codes get one color per bar.
- The plugin registers `FilamentApexChartsPlugin` on the panel when it is not there yet.

Requires `leandrocfe/filament-apex-charts` ^5.1 (Filament 5).

## [Unreleased]
