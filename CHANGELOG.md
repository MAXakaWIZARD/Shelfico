# Changelog

All notable changes to this project will be documented in this file.
See [Conventional Commits](https://conventionalcommits.org) for commit guidelines.

## [1.7.1](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.7.0...v1.7.1) (2026-12-29)

### Bug Fixes

* add prop types for IntEntityTransformer ([89302e2](https://github.com/MAXakaWIZARD/Shelfico/commit/89302e2c9793702f95bd8de8cebf450c990df1e8))
* fix findOr404 signature (remove nullable return type) ([8bca5b9](https://github.com/MAXakaWIZARD/Shelfico/commit/8bca5b99c1525c79b07ed0e2f5a2ee8355f0255c))

## [1.7.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.6.0...v1.7.0) (2026-12-29)

### Features

* replace PHP_CodeSniffer with PhpStan + PHP_CS_Fixer ([2f82b87](https://github.com/MAXakaWIZARD/Shelfico/commit/2f82b87c4f55c47b00bb464bb148f092d5f4ebf0))

### Bug Fixes

* fix a lot of issues found by PHPStan ([bcca428](https://github.com/MAXakaWIZARD/Shelfico/commit/bcca428dddb033dc555edc103d2bbcbd83271eb3))
* fix all php cs fixer warnings ([30e2d96](https://github.com/MAXakaWIZARD/Shelfico/commit/30e2d96004ce8096d4efba5accf2080439841040))
* fix data transformers definitions mismatch ([51d10a0](https://github.com/MAXakaWIZARD/Shelfico/commit/51d10a0f512c0f741d3a2e1fedcb695acbc16867))
* fix property type mismatch for createdAt on all entities ([73a1591](https://github.com/MAXakaWIZARD/Shelfico/commit/73a15918b988e2452a1ef0c39be74246380090a6))
* remove unused code from AbstractForm ([495a5c0](https://github.com/MAXakaWIZARD/Shelfico/commit/495a5c0c959fa816fc59c4bd421412747751328f))

## [1.6.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.5.0...v1.6.0) (2026-12-23)

### Features

* improve money math ([1bc4a51](https://github.com/MAXakaWIZARD/Shelfico/commit/1bc4a5165e33a1b02ec8966bcd2315967569a9ea))

## [1.5.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.4.1...v1.5.0) (2026-12-23)

### Features

* enforce UTC timezone on both PHP and SQL connection ([8cd3edf](https://github.com/MAXakaWIZARD/Shelfico/commit/8cd3edf2b41d9bd5fde7d113eadf7707080f0bfd))
* migrate to proper decimal math ([98d14dc](https://github.com/MAXakaWIZARD/Shelfico/commit/98d14dca0e3de160bfd5be304c7b1e99b9c4094b))
* simplify entities mapping ([a348373](https://github.com/MAXakaWIZARD/Shelfico/commit/a3483735f974f9e36b3ae6526a010e8150d0387a))
* switch to DateTimeImmmutable and introduce TIMEZONE setting ([b4e0ec5](https://github.com/MAXakaWIZARD/Shelfico/commit/b4e0ec5f63dde7823ec828c460f1d13edc775ae4))

### Bug Fixes

* fix console app name ([09edb2b](https://github.com/MAXakaWIZARD/Shelfico/commit/09edb2ba1abe5bf6fe5e3868e62f9e8ab2ef1095))
* rename supplier URL field ([5437d4a](https://github.com/MAXakaWIZARD/Shelfico/commit/5437d4a206cf054b30c41e34a8fbb09f447ccb41))
* use different file name for stocks export in test env ([94d7153](https://github.com/MAXakaWIZARD/Shelfico/commit/94d71532f2b5d57dfe699c9e0840c7ea43e39500))

## [1.4.1](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.4.0...v1.4.1) (2026-12-21)

### Bug Fixes

* fix package name to comply with standards ([2d5abe1](https://github.com/MAXakaWIZARD/Shelfico/commit/2d5abe1aaf828b72188642f777fb5c31b3c7596e))

## [1.4.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.3.1...v1.4.0) (2026-11-21)

### Features

* add missing DB migrations ([34a18cb](https://github.com/MAXakaWIZARD/Shelfico/commit/34a18cb646a9f719c233bac1a343e9faa7f846b1))
* introduce Settings service with explicitly defined default values ([d6d5cc6](https://github.com/MAXakaWIZARD/Shelfico/commit/d6d5cc6f430eeddbb197745b841d9731515c570b))
* introduce Warehouse service with extracted profit and buy price calculation logic ([baa6d79](https://github.com/MAXakaWIZARD/Shelfico/commit/baa6d7925d4b9f658277e90a2a457216cdb855bd))
* refactor the codebase to use Settings and Warehouse services, remove constant-based settings ([4229fc9](https://github.com/MAXakaWIZARD/Shelfico/commit/4229fc9cebb877a32dc8869e892185aa16ee5467))
* rename price fields to exclude currency suffix ([43843d2](https://github.com/MAXakaWIZARD/Shelfico/commit/43843d2c26a172e89042d00a8e8097bc5ef55b2f))

### Bug Fixes

* enable strict types on all entities ([8b912d2](https://github.com/MAXakaWIZARD/Shelfico/commit/8b912d24be840e0f77654674ab212ecb157b73d4))
* fix stocks file saving ([e6c0252](https://github.com/MAXakaWIZARD/Shelfico/commit/e6c02527c78b8825b78f35f59226bbee29c81eb6))

## [1.3.1](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.3.0...v1.3.1) (2026-11-19)

### Bug Fixes

* fix project name in readme ([b5651e2](https://github.com/MAXakaWIZARD/Shelfico/commit/b5651e2c1b44f44b179ebca33d80ddd04c8e80e3))

## [1.3.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.2.3...v1.3.0) (2026-11-19)

### Features

* rename the project from Shelfpico to Shelfico ([f537e16](https://github.com/MAXakaWIZARD/Shelfico/commit/f537e1633a897495bdac72463587bcefbf35c4d8))

### Bug Fixes

* improve stocks file saving error handling ([a069bfc](https://github.com/MAXakaWIZARD/Shelfico/commit/a069bfc94d72c811c3a1f1d7388625fe59be9ca6))

## [1.2.3](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.2.2...v1.2.3) (2026-11-16)

### Bug Fixes

* update Github release action env version ([841d41b](https://github.com/MAXakaWIZARD/Shelfico/commit/841d41b9aa07a455256766fd5b7d02824097f3ef))

## [1.2.2](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.2.1...v1.2.2) (2026-11-16)

### Bug Fixes

* improve Github release action ([e44bfe6](https://github.com/MAXakaWIZARD/Shelfico/commit/e44bfe6b3cd813bd01082c8357619307c46e72de))

## [1.2.1](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.2.0...v1.2.1) (2026-11-16)

### Bug Fixes

* adjust Github action to add manual release run option ([252c128](https://github.com/MAXakaWIZARD/Shelfico/commit/252c128e20816209737c3f61a6a81e4d92a03408))

## [1.2.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.1.0...v1.2.0) (2026-11-16)

### Features

* add Github action for creating releases atomatically ([faaa160](https://github.com/MAXakaWIZARD/Shelfico/commit/faaa160f5a14b225403743183106cfa21d3a98e5))

## [1.1.0](https://github.com/MAXakaWIZARD/Shelfico/compare/v1.0.0...v1.1.0) (2026-11-16)

### Features

* add actions to set all suborders as paid or shipped from aggregated orders page ([718a3fd](https://github.com/MAXakaWIZARD/Shelfico/commit/718a3fd9f70b922f5af6d00f330f0dc1d44403b2))
* add link to customer orders on customer edit page ([07055c9](https://github.com/MAXakaWIZARD/Shelfico/commit/07055c9207191c61c3a44824743ac196ea573a56))
* integrate commit message linting and conventional commits spec ([942a270](https://github.com/MAXakaWIZARD/Shelfico/commit/942a2707394c201a0f0e9b0dd54103601327216f))
* show amount paid and amount due for incomplete orders ([d676085](https://github.com/MAXakaWIZARD/Shelfico/commit/d67608554e81a9c1c63b45e83bd7e7532f48abfa))

### Bug Fixes

* adjust orders list formatting ([2963359](https://github.com/MAXakaWIZARD/Shelfico/commit/296335966134fba5b62c188e8bfc53c103df31ba))
* improve profit column alignment ([b023133](https://github.com/MAXakaWIZARD/Shelfico/commit/b023133698b399496c50264f681acf62370374c4))
* use proper type for customer phone input field ([2d653f9](https://github.com/MAXakaWIZARD/Shelfico/commit/2d653f93721afd0b7a4cd9d70eb7dc43f01d1a21))

## [1.0.0](https://github.com/MAXakaWIZARD/Shelfico/compare/49e556e4e327f6f36a7312dfe7deaac6c94ea960...v1.0.0) (2026-08-08)

### Features

* initial public version ([49e556e](https://github.com/MAXakaWIZARD/Shelfico/commit/49e556e4e327f6f36a7312dfe7deaac6c94ea960))
